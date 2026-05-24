@props(['perfume'])

<div class="product-card">
    <div class="product-card-image">
        <a href="{{ route('shop.show', $perfume->slug ?? $perfume->id) }}">
            <img src="{{ $perfume->image_url }}"
                 alt="{{ $perfume->name }}"
                 loading="lazy">
        </a>
        <div class="product-card-overlay">
            <a href="{{ route('shop.show', $perfume->slug ?? $perfume->id) }}" class="overlay-btn">
                <i class="fas fa-eye"></i> Quick View
            </a>
        </div>
        @if($perfume->gender)
            <span class="product-card-gender">{{ $perfume->gender }}</span>
        @endif
        @if($perfume->is_featured)
            <span class="product-card-badge">Featured</span>
        @endif
    </div>
    <div class="product-card-body">
        @if($perfume->brand)
            <p class="product-card-brand">
                <a href="{{ route('brands.show', $perfume->brand->slug ?? $perfume->brand->id) }}">{{ $perfume->brand->name }}</a>
            </p>
        @endif
        <h3 class="product-card-name">
            <a href="{{ route('shop.show', $perfume->slug ?? $perfume->id) }}">{{ $perfume->name }}</a>
        </h3>
        <div class="product-card-pricing">
            <span class="product-card-price">${{ number_format($perfume->price, 2) }}</span>
        </div>
        <div class="product-card-actions">
            @auth
                <form action="{{ route('cart.add') }}" method="POST" class="add-to-cart-form">
                    @csrf
                    <input type="hidden" name="perfume_id" value="{{ $perfume->id }}">
                    <input type="hidden" name="quantity" value="1">
                    <button type="submit" class="btn btn-gold btn-sm btn-block">
                        <i class="fas fa-shopping-bag"></i> Add to Cart
                    </button>
                </form>
            @else
                <a href="{{ route('login') }}" class="btn btn-outline btn-sm btn-block">
                    <i class="fas fa-shopping-bag"></i> Add to Cart
                </a>
            @endauth
        </div>
    </div>
</div>
