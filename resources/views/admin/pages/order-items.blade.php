@extends('admin.master')

@section('title', 'Order Items')

@section('content')
<div class="app-wrapper">
    <div class="container">
        <div class="app-page-head">
            <h1 class="app-page-title">Order Items</h1>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb mb-0">
                    <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
                    <li class="breadcrumb-item"><a href="{{ route('admin.orders.index') }}">Orders</a></li>
                    <li class="breadcrumb-item active">Order Items</li>
                </ol>
            </nav>
        </div>

        <div class="card overflow-hidden">
            <div class="card-header border-0 pb-0">
                <h6 class="card-title mb-0">All Order Items</h6>
            </div>
            <div class="card-body p-2">
                <div class="table-responsive">
                    <table class="table table-row-rounded align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>Item ID</th>
                                <th>Order</th>
                                <th>Product</th>
                                <th>Customer</th>
                                <th>Unit Price</th>
                                <th>Quantity</th>
                                <th>Subtotal</th>
                                <th>Date</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($orderItems as $item)
                                <tr>
                                    <td>#{{ $item->id }}</td>
                                    <td>
                                        <a >
                                            {{ $item->order?->order_number ?? 'Order deleted' }}
                                        </a>
                                    </td>
                                    <td>
                                        <div class="d-flex align-items-center gap-2">
                                            @if ($item->product?->image_url)
                                                <img src="{{ asset($item->product->image_url) }}" alt="{{ $item->product_name }}" class="rounded" width="42" height="42" style="object-fit: cover;">
                                            @endif
                                            <div>
                                                <strong>{{ $item->product_name }}</strong>
                                                <small class="text-muted d-block">Product ID: {{ $item->product_id ?? 'Deleted' }}</small>
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        <div>{{ $item->order?->customer_name ?? '-' }}</div>
                                        <small class="text-muted">{{ $item->order?->email }}</small>
                                    </td>
                                    <td>${{ number_format($item->price, 2) }}</td>
                                    <td>{{ $item->quantity }}</td>
                                    <td><strong>${{ number_format($item->subtotal, 2) }}</strong></td>
                                    <td>{{ $item->created_at?->format('d M Y, h:i A') ?? '-' }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="8" class="text-center py-4 text-muted">No order items found.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection