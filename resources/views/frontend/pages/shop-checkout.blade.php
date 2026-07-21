@extends('frontend.master')
@section('title', 'Checkout')
@section('content')
<main class="main">
    <div class="page-header breadcrumb-wrap">
        <div class="container">
            <div class="breadcrumb">
                <a href="{{ route('home') }}" rel="nofollow">Home</a>
                <span></span> Cart
                <span></span> Checkout
            </div>
        </div>
    </div>

    <section class="mt-50 mb-50">
        <div class="container">
            <form action="{{ route('checkout.store') }}" method="POST">
                @csrf
                <div class="row">
                    <div class="col-lg-7">
                        <div class="mb-25">
                            <h4>Shipping details</h4>
                            <p class="text-muted mt-5">Fields marked with * are required to deliver your order.</p>
                        </div>

                        @if ($errors->any())
                            <div class="alert alert-danger mb-25">
                                <ul class="mb-0 ps-3">
                                    @foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach
                                </ul>
                            </div>
                        @endif

                        <div class="form-group">
                            <label for="customer_name">Full name *</label>
                            <input id="customer_name" type="text" name="customer_name" value="{{ old('customer_name', auth()->user()?->name) }}" required autocomplete="name" placeholder="Enter your full name">
                        </div>
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="email">Email address *</label>
                                    <input id="email" type="email" name="email" value="{{ old('email', auth()->user()?->email) }}" required autocomplete="email" placeholder="you@example.com">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="phone">Phone number *</label>
                                    <input id="phone" type="tel" name="phone" value="{{ old('phone') }}" required autocomplete="tel" placeholder="e.g. 0300 1234567">
                                </div>
                            </div>
                        </div>
                        <div class="form-group">
                            <label for="address">Street address *</label>
                            <input id="address" type="text" name="address" value="{{ old('address') }}" required autocomplete="street-address" placeholder="House number, street and area">
                        </div>
                        <div class="row">
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="city">City *</label>
                                    <input id="city" type="text" name="city" value="{{ old('city') }}" required autocomplete="address-level2" placeholder="City">
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="state">Province / State *</label>
                                    <input id="state" type="text" name="state" value="{{ old('state') }}" required autocomplete="address-level1" placeholder="Province or state">
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="postal_code">Postal code *</label>
                                    <input id="postal_code" type="text" name="postal_code" value="{{ old('postal_code') }}" required autocomplete="postal-code" placeholder="Postal code">
                                </div>
                            </div>
                        </div>
                        @guest
                            <div class="border rounded p-3 mb-25">
                                <h5 class="mb-10">Create your account</h5>
                                <p class="text-muted mb-15">Your checkout email will be your login email. Choose a password to view this order later.</p>
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="form-group mb-0">
                                            <label for="password">Password *</label>
                                            <input id="password" type="password" name="password" required minlength="8" autocomplete="new-password" placeholder="At least 8 characters">
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group mb-0">
                                            <label for="password_confirmation">Confirm password *</label>
                                            <input id="password_confirmation" type="password" name="password_confirmation" required minlength="8" autocomplete="new-password" placeholder="Repeat your password">
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endguest
                        <div class="form-group mb-30">
                            <label for="notes">Order notes <span class="text-muted">(optional)</span></label>
                            <textarea id="notes" name="notes" rows="4" placeholder="Delivery instructions or other notes">{{ old('notes') }}</textarea>
                        </div>
                    </div>

                    <div class="col-lg-5">
                        <div class="order_review">
                            <div class="mb-20"><h4>Your order</h4></div>
                            <div class="table-responsive order_table">
                                <table class="table">
                                    <thead><tr><th>Product</th><th class="text-end">Total</th></tr></thead>
                                    <tbody>
                                        @foreach ($cartItems as $item)
                                            <tr>
                                                <td>
                                                    <div class="d-flex align-items-center">
                                                        <img src="{{ asset($item['product']->image_url ?? 'assets/imgs/shop/product-1-1.jpg') }}" alt="{{ $item['product']->name }}" width="55" class="me-3 rounded">
                                                        <div><strong>{{ $item['product']->name }}</strong><br><small class="text-muted">Qty: {{ $item['quantity'] }}</small></div>
                                                    </div>
                                                </td>
                                                <td class="text-end">${{ number_format($item['subtotal'], 2) }}</td>
                                            </tr>
                                        @endforeach
                                        <tr><th>Subtotal</th><td class="text-end">${{ number_format($subtotal, 2) }}</td></tr>
                                        <tr><th>Shipping</th><td class="text-end"><em>Free</em></td></tr>
                                        <tr><th>Total</th><td class="text-end"><span class="font-xl text-brand fw-900">${{ number_format($subtotal, 2) }}</span></td></tr>
                                    </tbody>
                                </table>
                            </div>

                            <div class="bt-1 border-color-1 mt-30 mb-25"></div>
                            <div class="payment_method">
                                <h5 class="mb-20">Payment method *</h5>
                                <div class="custome-radio mb-15">
                                    <input class="form-check-input" type="radio" name="payment_method" value="cod" id="payment_cod" {{ old('payment_method', 'cod') === 'cod' ? 'checked' : '' }} required>
                                    <label class="form-check-label" for="payment_cod">Cash on delivery</label>
                                    <p class="text-muted mt-5 ms-4">Pay when your order arrives.</p>
                                </div>
                                <div class="custome-radio">
                                    <input class="form-check-input" type="radio" name="payment_method" value="stripe" id="payment_stripe" {{ old('payment_method') === 'stripe' ? 'checked' : '' }}>
                                    <label class="form-check-label" for="payment_stripe">Pay online with Stripe</label>
                                    <p class="text-muted mt-5 ms-4">You will be redirected to Stripe's secure payment page.</p>
                                </div>
                            </div>

                            <button type="submit" class="btn btn-fill-out btn-block w-100 mt-30">
                                <i class="fi-rs-box-alt mr-10"></i> Place Order
                            </button>
                            <p class="text-muted font-xs text-center mt-15">Your contact details are used only to process and deliver this order.</p>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </section>
</main>
@endsection
