@extends('frontend.master')
@section('title', 'Shop Card')
@section('content')


<main class="main">
    <div class="page-header breadcrumb-wrap">
        <div class="container">
            <div class="breadcrumb">
                <a href="index.html" rel="nofollow">Home</a>
                <span></span> Shop
                <span></span> Your Cart
            </div>
        </div>
    </div>
    <section class="mt-50 mb-50">
        <div class="container">
            <div class="row">
                <div class="col-12">
                    <div class="table-responsive">
                        <table class="table shopping-summery text-center clean">
                            <thead>
                                <tr class="main-heading">
                                    <th scope="col">Image</th>
                                    <th scope="col">Name</th>
                                    <th scope="col">Price</th>
                                    <th scope="col">Quantity</th>
                                    <th scope="col">Subtotal</th>
                                    <th scope="col">Remove</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($cartItems as $item)
                                @php($product = $item['product'])
                                <tr>
                                    <td class="image product-thumbnail"><img src="{{ asset($product->image_url ?? 'assets/imgs/shop/product-1-1.jpg') }}" alt="{{ $product->name }}"></td>
                                    <td class="product-des product-name">
                                        <h5 class="product-name"><a href="{{ route('shop-product.show', $product) }}">{{ $product->name }}</a></h5>
                                        <p class="font-xs">{{ $product->description }}</p>
                                    </td>
                                    <td class="price" data-title="Price"><span>${{ number_format($product->price, 2) }}</span></td>
                                    <td class="text-center" data-title="Quantity">
                                        <form action="{{ route('cart.update', $product) }}" method="POST" class="cart-quantity-form">
                                            @csrf
                                            @method('PATCH')
                                            <div class="quantity-control">
                                                <button type="button" class="quantity-control__button" data-quantity-action="decrease" aria-label="Decrease quantity">−</button>
                                                <input type="number" name="quantity" value="{{ $item['quantity'] }}" min="1" max="{{ max(1, $product->stock) }}" class="quantity-control__input" aria-label="Quantity">
                                                <button type="button" class="quantity-control__button" data-quantity-action="increase" aria-label="Increase quantity">+</button>
                                            </div>
                                            <button type="submit" class="btn btn-sm cart-update-button">Update</button>
                                        </form>
                                    </td>
                                    <td class="text-right" data-title="Cart"><span>${{ number_format($item['subtotal'], 2) }}</span></td>
                                    <td class="action" data-title="Remove">
                                        <form action="{{ route('cart.destroy', $product) }}" method="POST">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="text-muted border-0 bg-transparent"><i class="fi-rs-trash"></i></button>
                                        </form>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="6" class="py-5">Your cart is empty.</td>
                                </tr>
                                @endforelse
                                @if($cartItems->isNotEmpty())
                                <tr>
                                    <td colspan="6" class="text-end">
                                        <form action="{{ route('cart.clear') }}" method="POST">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="text-muted border-0 bg-transparent"><i class="fi-rs-cross-small"></i> Clear Cart</button>
                                        </form>
                                    </td>
                                </tr>
                                @endif
                            </tbody>
                        </table>
                    </div>
                    <div class="cart-action text-end">
                        <!-- <a class="btn  mr-10 mb-sm-15"><i class="fi-rs-shuffle mr-10"></i>Update Cart</a> -->
                        <!-- <a class="btn" href="{{ url('/shop') }}"><i class="fi-rs-shopping-bag mr-10"></i>Continue Shopping</a> -->
                        <a href="{{url('/shop-checkout')}}" class="btn "> <i class="fi-rs-box-alt mr-10"></i> Proceed To CheckOut</a>

                    </div>
                    <div class="divider center_icon mt-50 mb-50"><i class="fi-rs-fingerprint"></i></div>
                    <!-- <div class="row mb-50">
                        <div class="col-lg-6 col-md-12">
                            <div class="border p-md-4 p-30 border-radius cart-totals">
                                <div class="heading_s1 mb-3">
                                    <h4>Cart Totals</h4>
                                </div>
                                <div class="table-responsive">
                                    <table class="table">
                                        <tbody>
                                            <tr>
                                                <td class="cart_total_label">Cart Subtotal</td>
                                                <td class="cart_total_amount"><span class="font-lg fw-900 text-brand">${{ number_format($total, 2) }}</span></td>
                                            </tr>
                                            <tr>
                                                <td class="cart_total_label">Shipping</td>
                                                <td class="cart_total_amount"> <i class="ti-gift mr-5"></i> Free Shipping</td>
                                            </tr>
                                            <tr>
                                                <td class="cart_total_label">Total</td>
                                                <td class="cart_total_amount"><strong><span class="font-xl fw-900 text-brand">${{ number_format($total, 2) }}</span></strong></td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>
                                <a href="{{url('/shop-checkout')}}" class="btn "> <i class="fi-rs-box-alt mr-10"></i> Proceed To CheckOut</a>
                            </div>
                        </div>
                    </div> -->
                </div>
            </div>
        </div>
    </section>
</main>


@endsection