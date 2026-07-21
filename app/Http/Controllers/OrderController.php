<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\OrderItem;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    public function adminOrders()
    {
        $orders = Order::with(['user', 'items.product'])->latest()->get();

        return view('admin.pages.orders', compact('orders'));
    }

    public function orderItems()
    {
        $orderItems = OrderItem::with(['order', 'product'])->latest()->get();

        return view('admin.pages.order-items', compact('orderItems'));
    }

    public function updateStatus(Request $request, Order $order)
    {
        $validated = $request->validate([
            'status' => ['required', 'in:pending,processing,completed'],
        ]);

        $order->update(['status' => $validated['status']]);

        return back()->with('success', 'Order status updated successfully.');
    }
}
