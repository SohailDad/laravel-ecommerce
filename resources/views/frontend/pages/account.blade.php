@extends('frontend.master')
@section('title', 'My Account')
@section('content')
<main class="main">
    <style>
        .orders-scroll-area {
            max-height: 680px;
            overflow-y: auto;
            overscroll-behavior: contain;
            scrollbar-width: thin;
            scrollbar-color: #088178 #eef1f4;
        }
        .orders-scroll-area::-webkit-scrollbar { width: 8px; }
        .orders-scroll-area::-webkit-scrollbar-track { background: #eef1f4; border-radius: 10px; }
        .orders-scroll-area::-webkit-scrollbar-thumb { background: #088178; border-radius: 10px; }
        @media (max-width: 767px) {
            .orders-scroll-area { max-height: 560px; }
        }
    </style>
    <div class="page-header breadcrumb-wrap">
        <div class="container">
            <div class="breadcrumb">
                <a href="{{ route('home') }}" rel="nofollow">Home</a><span></span> My Account
            </div>
        </div>
    </div>
    <section class="pt-100 pb-100">
        <div class="container">
            <div class="row">
                <div class="col-lg-11 m-auto">
                    @if(session('success'))
                        <div class="alert alert-success">{{ session('success') }}</div>
                    @endif
                    <div class="row">
                        <div class="col-md-3">
                            <div class="dashboard-menu">
                                <ul class="nav flex-column" role="tablist">
                                    <li class="nav-item"><a class="nav-link active" data-bs-toggle="tab" href="#dashboard"><i class="fi-rs-settings-sliders mr-10"></i>Dashboard</a></li>
                                    <li class="nav-item"><a class="nav-link" data-bs-toggle="tab" href="#orders"><i class="fi-rs-shopping-bag mr-10"></i>Orders <span class="badge bg-primary ms-1">{{ $orders->count() }}</span></a></li>
                                    <li class="nav-item"><a class="nav-link" data-bs-toggle="tab" href="#address"><i class="fi-rs-marker mr-10"></i>Shipping Address</a></li>
                                    <li class="nav-item"><a class="nav-link" data-bs-toggle="tab" href="#account-detail"><i class="fi-rs-user mr-10"></i>Account Details</a></li>
                                    <li class="nav-item">
                                        <form id="logout-form" action="{{ route('logout') }}" method="POST">@csrf</form>
                                        <a href="#" class="nav-link" onclick="event.preventDefault(); document.getElementById('logout-form').submit();"><i class="fi-rs-sign-out mr-10"></i>Logout</a>
                                    </li>
                                </ul>
                            </div>
                        </div>
                        <div class="col-md-9">
                            <div class="tab-content dashboard-content">
                                <div class="tab-pane fade active show" id="dashboard">
                                    <div class="card">
                                        <div class="card-header"><h5 class="mb-0">Hello, {{ $user->name }}!</h5></div>
                                        <div class="card-body">
                                            <p>Welcome to your account. You can review your orders, delivery information, payment status, and account details here.</p>
                                            <div class="row mt-4">
                                                <div class="col-sm-6 mb-3"><div class="border rounded p-3"><small class="text-muted">Total orders</small><h3 class="mb-0">{{ $orders->count() }}</h3></div></div>
                                                <div class="col-sm-6 mb-3"><div class="border rounded p-3"><small class="text-muted">Total spent</small><h3 class="mb-0">${{ number_format($orders->sum(fn ($order) => (float) $order->total), 2) }}</h3></div></div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="tab-pane fade" id="orders">
                                    <div class="card">
                                        <div class="card-header"><h5 class="mb-0">Your Orders</h5></div>
                                        <div class="card-body orders-scroll-area">
                                            @forelse($orders as $order)
                                                <div class="border rounded mb-4 overflow-hidden">
                                                    <div class="p-3 bg-light d-flex flex-wrap justify-content-between align-items-center gap-2">
                                                        <div><strong>{{ $order->order_number }}</strong><br><small>{{ $order->created_at->format('M d, Y \a\t h:i A') }}</small></div>
                                                        <div><span class="badge {{ $order->status === 'completed' ? 'bg-success' : ($order->status === 'cancelled' ? 'bg-danger' : 'bg-warning text-dark') }}">{{ ucfirst($order->status) }}</span></div>
                                                        <div class="text-end"><strong>${{ number_format((float) $order->total, 2) }}</strong><br><small>{{ $order->items->sum('quantity') }} item(s)</small></div>
                                                    </div>
                                                    <div class="p-3">
                                                        @foreach($order->items as $item)
                                                            <div class="d-flex align-items-center border-bottom py-2">
                                                                @if($item->product?->image_url)
                                                                    <img src="{{ asset($item->product->image_url) }}" alt="{{ $item->product_name }}" width="64" height="64" class="rounded me-3" style="object-fit:cover">
                                                                @endif
                                                                <div class="flex-grow-1"><strong>{{ $item->product_name }}</strong><br><small class="text-muted">${{ number_format((float) $item->price, 2) }} Ã— {{ $item->quantity }}</small></div>
                                                                <strong>${{ number_format((float) $item->subtotal, 2) }}</strong>
                                                            </div>
                                                        @endforeach
                                                        <div class="row mt-3 small">
                                                            <div class="col-md-7 mb-2"><strong>Ship to:</strong><br>{{ $order->customer_name }}<br>{{ $order->shipping_address }}<br>{{ $order->phone }}</div>
                                                            <div class="col-md-5">
                                                                <div class="d-flex justify-content-between"><span>Subtotal:</span><span>${{ number_format((float) $order->subtotal, 2) }}</span></div>
                                                                <div class="d-flex justify-content-between"><span>Shipping:</span><span>${{ number_format((float) $order->shipping_cost, 2) }}</span></div>
                                                                <div class="d-flex justify-content-between"><span>Payment:</span><span>{{ str($order->payment_method)->replace('_', ' ')->title() }}</span></div>
                                                                <div class="d-flex justify-content-between"><span>Payment status:</span><span>{{ ucfirst($order->payment_status) }}</span></div>
                                                                <div class="d-flex justify-content-between border-top mt-2 pt-2"><strong>Total:</strong><strong>${{ number_format((float) $order->total, 2) }}</strong></div>
                                                            </div>
                                                        </div>
                                                        @if($order->notes)<div class="alert alert-light mt-3 mb-0"><strong>Order note:</strong> {{ $order->notes }}</div>@endif
                                                    </div>
                                                </div>
                                            @empty
                                                <div class="text-center py-5"><h5>You have not placed any orders yet.</h5><a href="{{ url('/shop') }}" class="btn mt-3">Start Shopping</a></div>
                                            @endforelse
                                        </div>
                                    </div>
                                </div>
                                <div class="tab-pane fade" id="address">
                                    <div class="card">
                                        <div class="card-header"><h5 class="mb-0">Latest Shipping Address</h5></div>
                                        <div class="card-body">
                                            @if($latestOrder)
                                                <address class="mb-0"><strong>{{ $latestOrder->customer_name }}</strong><br>{{ $latestOrder->shipping_address }}<br>Phone: {{ $latestOrder->phone }}<br>Email: {{ $latestOrder->email }}</address>
                                            @else
                                                <p class="mb-0">Your shipping address will appear here after your first order.</p>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                                <div class="tab-pane fade" id="account-detail">
                                    <div class="card">
                                        <div class="card-header"><h5 class="mb-0">Account Details</h5></div>
                                        <div class="card-body">
                                            <div class="row mb-4">
                                                <div class="col-md-6 mb-3"><label class="form-label">Name</label><input class="form-control" value="{{ $user->name }}" readonly></div>
                                                <div class="col-md-6 mb-3"><label class="form-label">Email Address</label><input class="form-control" value="{{ $user->email }}" readonly></div>
                                            </div>
                                            <hr>
                                            <h5 class="mt-4 mb-3">Change Password</h5>
                                            @if ($errors->passwordUpdate->any())
                                                <div class="alert alert-danger"><strong>Please correct the password errors below.</strong></div>
                                            @endif
                                            <style>
                                                .password-form { max-width: 520px; }
                                                .password-form .form-label { font-size: 13px; font-weight: 600; margin-bottom: 5px; }
                                                .password-field { position: relative; }
                                                .password-field .form-control { height: 42px; padding: 8px 42px 8px 12px; font-size: 14px; }
                                                .password-toggle { position: absolute; right: 5px; top: 50%; transform: translateY(-50%); width: 34px; height: 34px; padding: 0; border: 0; background: transparent; color: #777; cursor: pointer; }
                                                .password-toggle:hover { color: #088178; }
                                                .password-toggle.is-visible::after { content: ''; position: absolute; width: 18px; height: 1px; background: currentColor; left: 8px; top: 17px; transform: rotate(-45deg); }
                                                .password-form .btn { padding: 10px 20px; font-size: 14px; }
                                                #account-detail .form-control[readonly] { height: 42px; padding: 8px 12px; font-size: 14px; background: #f7f8f9; }
                                            </style>
                                            <form action="{{ route('account.password.update') }}" method="POST" class="password-form">
                                                @csrf
                                                @method('PATCH')
                                                <div class="mb-3">
                                                    <label for="current_password" class="form-label">Current Password</label>
                                                    <div class="password-field">
                                                        <input id="current_password" type="password" name="current_password" class="form-control @error('current_password', 'passwordUpdate') is-invalid @enderror" placeholder="Enter current password" required autocomplete="current-password">
                                                        <button type="button" class="password-toggle" data-password-target="current_password" aria-label="Show current password"><i class="fi-rs-eye"></i></button>
                                                    </div>
                                                    @error('current_password', 'passwordUpdate')<div class="text-danger font-sm mt-1">{{ $message }}</div>@enderror
                                                </div>
                                                <div class="mb-3">
                                                    <label for="new_password" class="form-label">New Password</label>
                                                    <div class="password-field">
                                                        <input id="new_password" type="password" name="new_password" class="form-control @error('new_password', 'passwordUpdate') is-invalid @enderror" placeholder="At least 8 characters" required minlength="8" autocomplete="new-password">
                                                        <button type="button" class="password-toggle" data-password-target="new_password" aria-label="Show new password"><i class="fi-rs-eye"></i></button>
                                                    </div>
                                                    @error('new_password', 'passwordUpdate')<div class="text-danger font-sm mt-1">{{ $message }}</div>@enderror
                                                </div>
                                                <div class="mb-3">
                                                    <label for="new_password_confirmation" class="form-label">Confirm New Password</label>
                                                    <div class="password-field">
                                                        <input id="new_password_confirmation" type="password" name="new_password_confirmation" class="form-control" placeholder="Repeat new password" required minlength="8" autocomplete="new-password">
                                                        <button type="button" class="password-toggle" data-password-target="new_password_confirmation" aria-label="Show password confirmation"><i class="fi-rs-eye"></i></button>
                                                    </div>
                                                </div>
                                                <button type="submit" class="btn btn-fill-out">Change Password</button>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
</main>
<script>
    document.addEventListener('DOMContentLoaded', () => {
        document.querySelectorAll('[data-password-target]').forEach((button) => {
            button.addEventListener('click', () => {
                const input = document.getElementById(button.dataset.passwordTarget);
                const showing = input.type === 'text';
                input.type = showing ? 'password' : 'text';
                button.classList.toggle('is-visible', !showing);
                button.setAttribute('aria-label', showing ? 'Show password' : 'Hide password');
            });
        });
    });
</script>
@if ($errors->passwordUpdate->any() || session('password_updated'))
<script>
    document.addEventListener('DOMContentLoaded', () => {
        bootstrap.Tab.getOrCreateInstance(document.querySelector('[href="#account-detail"]')).show();
    });
</script>
@endif
@endsection

