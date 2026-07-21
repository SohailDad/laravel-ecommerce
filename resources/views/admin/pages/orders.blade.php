@extends('admin.master')

@section('title', 'Orders')

@section('content')
<div class="app-wrapper">
    <div class="container">
        <div class="app-page-head">
            <h1 class="app-page-title">Orders</h1>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb mb-0">
                    <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
                    <li class="breadcrumb-item active">Orders</li>
                </ol>
            </nav>
        </div>

        @if (session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        <div class="card overflow-hidden">
            <div class="card-header border-0 pb-0">
                <h6 class="card-title mb-0">All Orders</h6>
            </div>
            <div class="card-body p-2">
                <div class="table-responsive">
                    <table class="table table-row-rounded align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>Order</th>
                                <th>Customer</th>
                                <th>Items</th>
                                <th>Total</th>
                                <th>Payment</th>
                                <th>Status</th>
                                <th>Date</th>
                                <th class="text-end">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($orders as $order)
                                <tr>
                                    <td><strong>{{ $order->order_number }}</strong></td>
                                    <td>
                                        <div>{{ $order->customer_name }}</div>
                                        <small class="text-muted">{{ $order->email }}</small>
                                    </td>
                                    <td>
                                        {{ $order->items->sum('quantity') }}
                                        <small class="text-muted">({{ $order->items->count() }} products)</small>
                                    </td>
                                    <td>${{ number_format($order->total, 2) }}</td>
                                    <td>
                                        @php
                                            $paymentClass = match ($order->payment_status) {
                                                'paid' => 'success',
                                                'failed', 'refunded' => 'danger',
                                                default => 'warning',
                                            };
                                        @endphp
                                        <span class="badge bg-{{ $paymentClass }}">{{ ucfirst($order->payment_status) }}</span>
                                    </td>
                                    <td>
                                        @php
                                            $statusClass = match ($order->status) {
                                                'completed' => 'success',
                                                'processing' => 'warning',
                                                default => 'secondary',
                                            };
                                        @endphp
                                        <div class="dropdown">
                                            <button class="btn btn-sm btn-{{ $statusClass }} dropdown-toggle text-capitalize" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                                                {{ $order->status }}
                                            </button>
                                            <ul class="dropdown-menu dropdown-menu-end shadow-sm">
                                                @foreach (['pending' => 'Pending', 'processing' => 'Processing', 'completed' => 'Completed'] as $statusValue => $statusLabel)
                                                    <li>
                                                        <form action="{{ route('admin.orders.status.update', $order) }}" method="POST">
                                                            @csrf
                                                            @method('PATCH')
                                                            <input type="hidden" name="status" value="{{ $statusValue }}">
                                                            <button type="submit" class="dropdown-item d-flex align-items-center justify-content-between {{ $order->status === $statusValue ? 'active' : '' }}" {{ $order->status === $statusValue ? 'disabled' : '' }}>
                                                                {{ $statusLabel }}
                                                                @if ($order->status === $statusValue)
                                                                    <span aria-hidden="true">✓</span>
                                                                @endif
                                                            </button>
                                                        </form>
                                                    </li>
                                                @endforeach
                                            </ul>
                                        </div>
                                    </td>
                                    <td>{{ $order->created_at?->format('d M Y, h:i A') ?? '-' }}</td>
                                    <td class="text-end">
                                        <button type="button" class="btn btn-sm btn-white btn-shadow" data-bs-toggle="collapse" data-bs-target="#order-items-{{ $order->id }}" aria-expanded="false" aria-controls="order-items-{{ $order->id }}">
                                            <i class="fi fi-rr-eye me-1"></i> View Items
                                        </button>
                                    </td>
                                </tr>
                                <tr>
                                    <td colspan="8" class="p-0 border-0">
                                        <div class="collapse" id="order-items-{{ $order->id }}">
                                            <div class="p-3 bg-light-subtle border-top border-bottom">
                                                <div class="row g-3 mb-3">
                                                    <div class="col-md-4">
                                                        <strong>Phone:</strong> {{ $order->phone }}<br>
                                                        <strong>Address:</strong> {{ $order->shipping_address }}
                                                    </div>
                                                    <div class="col-md-4">
                                                        <strong>Payment method:</strong> {{ ucwords(str_replace('_', ' ', $order->payment_method)) }}<br>
                                                        <strong>Shipping:</strong> ${{ number_format($order->shipping_cost, 2) }}
                                                    </div>
                                                    <div class="col-md-4">
                                                        <strong>Notes:</strong> {{ $order->notes ?: 'No notes' }}
                                                    </div>
                                                </div>

                                                <h6 class="mb-2">Order Items</h6>
                                                <div class="table-responsive">
                                                    <table class="table table-sm table-bordered bg-body mb-0">
                                                        <thead class="table-light">
                                                            <tr>
                                                                <th>Product</th>
                                                                <th>Unit Price</th>
                                                                <th>Quantity</th>
                                                                <th class="text-end">Subtotal</th>
                                                            </tr>
                                                        </thead>
                                                        <tbody>
                                                            @forelse ($order->items as $item)
                                                                <tr>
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
                                                                    <td>${{ number_format($item->price, 2) }}</td>
                                                                    <td>{{ $item->quantity }}</td>
                                                                    <td class="text-end"><strong>${{ number_format($item->subtotal, 2) }}</strong></td>
                                                                </tr>
                                                            @empty
                                                                <tr>
                                                                    <td colspan="4" class="text-center py-3 text-muted">No order items found for this order.</td>
                                                                </tr>
                                                            @endforelse
                                                        </tbody>
                                                        <tfoot>
                                                            <tr>
                                                                <th colspan="3" class="text-end">Order Total</th>
                                                                <th class="text-end">${{ number_format($order->total, 2) }}</th>
                                                            </tr>
                                                        </tfoot>
                                                    </table>
                                                </div>
                                            </div>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr><td colspan="8" class="text-center py-4 text-muted">No orders found.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

