<x-mail::message>
# Order confirmed

Hello {{ $order->customer_name }},

Thank you for your order. We have received order **{{ $order->order_number }}**.

<x-mail::table>
| Product | Qty | Price |
| :-- | --: | --: |
@foreach ($order->items as $item)
| {{ $item->product_name }} | {{ $item->quantity }} | ${{ number_format((float) $item->subtotal, 2) }} |
@endforeach
</x-mail::table>

**Total:** ${{ number_format((float) $order->total, 2) }}  
**Payment:** {{ str($order->payment_method)->replace('_', ' ')->title() }}  
**Payment status:** {{ ucfirst($order->payment_status) }}  
**Order status:** {{ ucfirst($order->status) }}

**Shipping address**  
{{ $order->customer_name }}  
{{ $order->shipping_address }}  
{{ $order->phone }}

<x-mail::button :url="route('account')">
View Your Orders
</x-mail::button>

Thanks,<br>
{{ config('app.name') }}
</x-mail::message>
