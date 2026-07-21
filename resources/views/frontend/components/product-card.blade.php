<div class="{{ $columnClass ?? 'col-lg-3 col-md-4 col-12 col-sm-6' }}">
    <div class="product-cart-wrap mb-30">
        <div class="product-img-action-wrap">
            <div class="product-img product-img-zoom">
                <a href="{{ route('shop-product.show', $product) }}">
                    <img class="default-img" src="{{ asset($product->image_url ?? 'assets/imgs/shop/product-1-1.jpg') }}" alt="{{ $product->name }}">
                    <img class="hover-img" src="{{ asset($product->hover_image_url ?? $product->image_url ?? 'assets/imgs/shop/product-1-2.jpg') }}" alt="{{ $product->name }}">
                </a>
            </div>
            <!-- <div class="product-action-1">
                <a aria-label="Quick view" class="action-btn hover-up" data-bs-toggle="modal" data-bs-target="#quickViewModal"><i class="fi-rs-eye"></i></a>
                <a aria-label="Add To Wishlist" class="action-btn hover-up" href="shop-wishlist.html"><i class="fi-rs-heart"></i></a>
                <a aria-label="Compare" class="action-btn hover-up" href="shop-compare.html"><i class="fi-rs-shuffle"></i></a>
            </div> -->
            @if(!empty($product->badge))
                <div class="product-badges product-badges-position product-badges-mrg">
                    <span class="{{ $product->badge === 'New' ? 'new' : ($product->badge === 'Best Sell' ? 'best' : ($product->badge === 'Sale' ? 'sale' : 'hot')) }}">{{ $product->badge }}</span>
                </div>
            @endif
        </div>
        <div class="product-content-wrap">
            <div class="product-category"><a href="{{ url('/shop') }}">{{ $product->category ?? 'Products' }}</a></div>
            <h2><a href="{{ route('shop-product.show', $product) }}">{{ $product->name }}</a></h2>
            <div class="rating-result" title="{{ $product->rating ?? 0 }}%"><span><span>{{ $product->rating ?? 0 }}%</span></span></div>
            <div class="product-price">
                <span>${{ number_format($product->price, 2) }}</span>
                @if(!empty($product->old_price))
                    <span class="old-price">${{ number_format($product->old_price, 2) }}</span>
                @endif
            </div>
            <div class="product-action-1 show">
                <form action="{{ route('cart.store', $product) }}" method="POST">
                    @csrf
                    <button type="submit" aria-label="Add To Cart" class="action-btn cart-add-button hover-up"><i class="fi-rs-shopping-bag-add"></i></button>
                </form>
            </div>
        </div>
    </div>
</div>
