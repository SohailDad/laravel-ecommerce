<?php

namespace App\Http\Controllers;

use App\Mail\OrderConfirmation;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Stripe\Exception\SignatureVerificationException;
use Stripe\StripeClient;
use Stripe\Webhook;
use UnexpectedValueException;

class CheckoutController extends Controller
{
    public function index(Request $request)
    {
        [$cartItems, $subtotal] = $this->cartDetails($request);

        if ($cartItems->isEmpty()) {
            return redirect()->route('cart.index')->with('error', 'Your cart is empty.');
        }

        return view('frontend.pages.shop-checkout', compact('cartItems', 'subtotal'));
    }

    public function store(Request $request)
    {
        $rules = [
            'customer_name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255'],
            'phone' => ['required', 'string', 'max:30'],
            'address' => ['required', 'string', 'max:500'],
            'city' => ['required', 'string', 'max:100'],
            'state' => ['required', 'string', 'max:100'],
            'postal_code' => ['required', 'string', 'max:20'],
            'payment_method' => ['required', 'in:cod,stripe'],
            'notes' => ['nullable', 'string', 'max:1000'],
        ];

        if (! $request->user()) {
            $rules['email'][] = Rule::unique('users', 'email');
            $rules['password'] = ['required', 'string', 'min:8', 'confirmed'];
        }

        $validated = $request->validate($rules, [
            'email.unique' => 'An account already uses this email. Please log in before placing the order.',
        ]);

        [$cartItems, $subtotal] = $this->cartDetails($request);

        if ($cartItems->isEmpty()) {
            return redirect()->route('cart.index')->with('error', 'Your cart is empty.');
        }

        [$order, $orderUser] = DB::transaction(function () use ($request, $validated, $cartItems, $subtotal) {
            foreach ($cartItems as $item) {
                $product = Product::lockForUpdate()->find($item['product']->id);
                if (!$product || $product->stock < $item['quantity']) {
                    throw ValidationException::withMessages([
                        'cart' => ($product?->name ?? 'A product').' does not have enough stock.',
                    ]);
                }
            }

            $orderUser = $request->user();

            if (! $orderUser) {
                $orderUser = User::create([
                    'name' => $validated['customer_name'],
                    'email' => $validated['email'],
                    'password' => Hash::make($validated['password']),
                ]);
            }

            $shippingAddress = implode(', ', [
                $validated['address'],
                $validated['city'],
                $validated['state'],
                $validated['postal_code'],
            ]);

            $order = Order::create([
                'user_id' => $orderUser->id,
                'order_number' => 'ORD-'.strtoupper(substr(bin2hex(random_bytes(4)), 0, 6)),
                'customer_name' => $validated['customer_name'],
                'email' => $validated['email'],
                'phone' => $validated['phone'],
                'shipping_address' => $shippingAddress,
                'subtotal' => $subtotal,
                'shipping_cost' => 0,
                'total' => $subtotal,
                'payment_method' => $validated['payment_method'],
                'payment_status' => 'pending',
                'status' => 'pending',
                'notes' => $validated['notes'] ?? null,
            ]);

            foreach ($cartItems as $item) {
                $product = Product::lockForUpdate()->findOrFail($item['product']->id);
                $order->items()->create([
                    'product_id' => $product->id,
                    'product_name' => $product->name,
                    'price' => $product->price,
                    'quantity' => $item['quantity'],
                    'subtotal' => $item['subtotal'],
                ]);
                $product->decrement('stock', $item['quantity']);
            }

            return [$order, $orderUser];
        });

        if (! Auth::check()) {
            Auth::login($orderUser);
            $request->session()->regenerate();
        }

        if ($validated['payment_method'] === 'stripe') {
            try {
                $session = $this->createStripeCheckoutSession($order);
                $order->update(['stripe_checkout_session_id' => $session->id]);

                return redirect()->away($session->url);
            } catch (\Throwable $exception) {
                report($exception);
                $this->cancelPendingStripeOrder($order);

                return redirect()->route('checkout.index')
                    ->withInput()
                    ->with('error', 'Stripe payment could not be started. Please try again.');
            }
        }

        $request->session()->forget('cart');
        $this->sendOrderConfirmation($order);

        return redirect()->route('checkout.success', $order)->with('success', 'Your order has been placed successfully.');
    }

    public function success(Order $order)
    {
        abort_unless(Auth::check() && Auth::id() === $order->user_id, 403);

        if ($order->payment_method === 'stripe') {
            $sessionId = request()->query('session_id');

            if (
                is_string($sessionId)
                && $sessionId !== ''
                && hash_equals((string) $order->stripe_checkout_session_id, $sessionId)
            ) {
                try {
                    $session = $this->stripe()->checkout->sessions->retrieve($sessionId);

                    if (
                        $session->payment_status === 'paid'
                        && (string) ($session->metadata->order_id ?? '') === (string) $order->id
                    ) {
                        $order->update([
                            'payment_status' => 'paid',
                            'status' => 'processing',
                            'stripe_payment_intent_id' => $session->payment_intent,
                        ]);
                        $order->refresh();
                    }
                } catch (\Throwable $exception) {
                    report($exception);

                    return redirect()->route('checkout.index')
                        ->with('error', 'Stripe payment could not be verified.');
                }
            }

            request()->session()->forget('cart');
            $this->sendOrderConfirmation($order);
        }

        return view('frontend.pages.checkout-success', compact('order'));
    }

    public function cancelStripe(Order $order)
    {
        abort_unless(Auth::check() && Auth::id() === $order->user_id, 403);

        if ($order->payment_method === 'stripe' && $order->payment_status === 'pending') {
            if ($order->stripe_checkout_session_id) {
                try {
                    $this->stripe()->checkout->sessions->expire($order->stripe_checkout_session_id);
                } catch (\Throwable $exception) {
                    report($exception);
                }
            }

            $this->cancelPendingStripeOrder($order);
        }

        return redirect()->route('checkout.index')->with('error', 'Stripe payment was cancelled.');
    }

    public function stripeWebhook(Request $request)
    {
        try {
            $event = Webhook::constructEvent(
                $request->getContent(),
                (string) $request->header('Stripe-Signature'),
                (string) config('services.stripe.webhook_secret'),
            );
        } catch (UnexpectedValueException|SignatureVerificationException) {
            return response('Invalid webhook.', 400);
        }

        if (in_array($event->type, ['checkout.session.completed', 'checkout.session.async_payment_succeeded'], true)) {
            $session = $event->data->object;

            if ($session->payment_status === 'paid') {
                Order::where('stripe_checkout_session_id', $session->id)
                    ->where('payment_status', 'pending')
                    ->update([
                        'payment_status' => 'paid',
                        'status' => 'processing',
                        'stripe_payment_intent_id' => $session->payment_intent,
                    ]);

                $paidOrder = Order::where('stripe_checkout_session_id', $session->id)->first();
                if ($paidOrder) {
                    $this->sendOrderConfirmation($paidOrder);
                }
            }
        }

        return response('Webhook handled.', 200);
    }

    private function createStripeCheckoutSession(Order $order)
    {
        if (! config('services.stripe.secret')) {
            throw new \RuntimeException('STRIPE_SECRET is not configured.');
        }

        return $this->stripe()->checkout->sessions->create([
            'mode' => 'payment',
            'customer_email' => $order->email,
            'line_items' => $order->items->map(fn ($item) => [
                'price_data' => [
                    'currency' => strtolower((string) config('services.stripe.currency', 'usd')),
                    'unit_amount' => (int) round(((float) $item->price) * 100),
                    'product_data' => ['name' => $item->product_name],
                ],
                'quantity' => $item->quantity,
            ])->all(),
            'metadata' => [
                'order_id' => (string) $order->id,
                'order_number' => $order->order_number,
            ],
            'success_url' => route('checkout.success', $order).'?session_id={CHECKOUT_SESSION_ID}',
            'cancel_url' => route('checkout.stripe.cancel', $order),
        ]);
    }

    private function cancelPendingStripeOrder(Order $order): void
    {
        DB::transaction(function () use ($order) {
            $lockedOrder = Order::lockForUpdate()->find($order->id);

            if (! $lockedOrder || $lockedOrder->payment_status !== 'pending' || $lockedOrder->status === 'cancelled') {
                return;
            }

            $lockedOrder->load('items');
            foreach ($lockedOrder->items as $item) {
                Product::whereKey($item->product_id)->increment('stock', $item->quantity);
            }

            $lockedOrder->update(['status' => 'cancelled']);
        });
    }

    private function stripe(): StripeClient
    {
        return new StripeClient((string) config('services.stripe.secret'));
    }

    private function sendOrderConfirmation(Order $order): void
    {
        if ($order->payment_method !== 'cod' && $order->payment_status !== 'paid') {
            return;
        }

        $markedForSending = Order::whereKey($order->id)
            ->whereNull('order_confirmation_sent_at')
            ->update(['order_confirmation_sent_at' => now()]);

        if (! $markedForSending) {
            return;
        }

        try {
            $order->loadMissing('items');
            Mail::to($order->email)->send(new OrderConfirmation($order));
        } catch (\Throwable $exception) {
            Order::whereKey($order->id)->update(['order_confirmation_sent_at' => null]);
            report($exception);
        }
    }

    private function cartDetails(Request $request): array
    {
        $cart = $request->session()->get('cart', []);
        $products = Product::whereIn('id', array_keys($cart))->get()->keyBy('id');
        $cartItems = collect($cart)->map(function ($quantity, $productId) use ($products) {
            $product = $products->get($productId);
            if (!$product) {
                return null;
            }

            $quantity = (int) $quantity;
            return [
                'product' => $product,
                'quantity' => $quantity,
                'subtotal' => (float) $product->price * $quantity,
            ];
        })->filter()->values();

        return [$cartItems, $cartItems->sum('subtotal')];
    }
}
