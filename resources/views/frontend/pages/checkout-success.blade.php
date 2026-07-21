@extends('frontend.master')
@section('title', 'Order Confirmed')
@section('content')
<main class="main">
    <section class="mt-50 mb-50">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-7 text-center">
                    <div class="border p-40 border-radius">
                        <i class="fi-rs-check text-brand" style="font-size: 64px;"></i>
                        <h2 class="mt-20">Thank you for your order</h2>
                        <p class="mt-15">Your order <strong>{{ $order->order_number }}</strong> has been received.</p>
                        <p class="text-muted">We will contact you at {{ $order->email }} with order updates.</p>
                        <a href="{{ route('account') }}" class="btn mt-20 me-2">View My Account</a>
                        <a href="{{ url('/shop') }}" class="btn mt-20">Continue Shopping</a>
                    </div>
                </div>
            </div>
        </div>
    </section>
</main>
@endsection