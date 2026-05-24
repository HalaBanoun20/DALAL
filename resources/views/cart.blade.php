@extends('layouts.app')

@section('title', 'Shopping Cart - Dalal23')

@section('meta_description', 'Review your shopping cart at Dalal23. Proceed to checkout when you are ready.')

@section('content')
    {{-- Page Header --}}
    <section class="page-header page-header--sm">
        <div class="page-header-overlay"></div>
        <div class="page-header-content">
            <h1 class="page-header-title">Shopping Cart</h1>
            <nav class="breadcrumbs" aria-label="Breadcrumb">
                <ol class="breadcrumbs-list">
                    <li><a href="{{ route('home') }}">Home</a></li>
                    <li><span aria-current="page">Cart</span></li>
                </ol>
            </nav>
        </div>
    </section>

    {{-- Cart Content --}}
    <section class="section section-cart">
        <div class="container">
            @if(isset($cartItems) && $cartItems->count() > 0)
                <div class="cart-layout">
                    {{-- Cart Items --}}
                    <div class="cart-items">
                        <div class="cart-header">
                            <span class="cart-count">{{ $cartItems->count() }} {{ Str::plural('item', $cartItems->count()) }} in your cart</span>
                        </div>

                        {{-- Desktop Table --}}
                        <table class="cart-table">
                            <thead>
                                <tr>
                                    <th class="th-product">Product</th>
                                    <th class="th-price">Price</th>
                                    <th class="th-quantity">Quantity</th>
                                    <th class="th-subtotal">Subtotal</th>
                                    <th class="th-remove"></th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($cartItems as $item)
                                    @php $perfume = $item->perfume; @endphp
                                    <tr class="cart-item" data-id="{{ $item->id }}">
                                        <td class="cart-item-product">
                                            <div class="cart-product-info">
                                                <a href="{{ route('shop.show', $perfume->slug ?? $perfume->id) }}" class="cart-item-image">
                                                    <img src="{{ $perfume->image ? asset('storage/' . $perfume->image) : asset('images/placeholder-perfume.jpg') }}"
                                                         alt="{{ $perfume->name }}"
                                                         loading="lazy">
                                                </a>
                                                <div class="cart-item-details">
                                                    <h3 class="cart-item-name">
                                                        <a href="{{ route('shop.show', $perfume->slug ?? $perfume->id) }}">{{ $perfume->name }}</a>
                                                    </h3>
                                                    @if($perfume->brand ?? false)
                                                        <p class="cart-item-brand">{{ $perfume->brand->name }}</p>
                                                    @endif
                                                </div>
                                            </div>
                                        </td>
                                        <td class="cart-item-price">
                                            <span class="price-current">${{ number_format($perfume->price, 2) }}</span>
                                        </td>
                                        <td class="cart-item-qty">
                                            <form action="{{ route('cart.update', $item->id) }}" method="POST" class="qty-update-form">
                                                @csrf
                                                @method('PATCH')
                                                <div class="quantity-selector">
                                                    <button type="button" class="qty-btn qty-minus" aria-label="Decrease">
                                                        <i class="fas fa-minus"></i>
                                                    </button>
                                                    <input type="number" name="quantity" class="qty-input" value="{{ $item->quantity }}"
                                                           min="1" max="{{ $perfume->stock ?? 99 }}" readonly>
                                                    <button type="button" class="qty-btn qty-plus" aria-label="Increase">
                                                        <i class="fas fa-plus"></i>
                                                    </button>
                                                </div>
                                            </form>
                                        </td>
                                        <td class="cart-item-subtotal">
                                            @php $subtotal = $perfume->price * $item->quantity; @endphp
                                            <span class="subtotal-amount">${{ number_format($subtotal, 2) }}</span>
                                        </td>
                                        <td class="cart-item-remove">
                                            <form action="{{ route('cart.remove', $item->id) }}" method="POST">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn-remove" aria-label="Remove item">
                                                    <i class="fas fa-times"></i>
                                                </button>
                                            </form>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>

                        {{-- Mobile Cards --}}
                        <div class="cart-mobile-items">
                            @foreach($cartItems as $item)
                                @php $perfume = $item->perfume; @endphp
                                <div class="cart-mobile-item" data-id="{{ $item->id }}">
                                    <div class="cart-mobile-header">
                                        <a href="{{ route('shop.show', $perfume->slug ?? $perfume->id) }}" class="cart-mobile-image">
                                            <img src="{{ $perfume->image ? asset('storage/' . $perfume->image) : asset('images/placeholder-perfume.jpg') }}"
                                                 alt="{{ $perfume->name }}"
                                                 loading="lazy">
                                        </a>
                                        <div class="cart-mobile-info">
                                            <h3 class="cart-item-name">
                                                <a href="{{ route('shop.show', $perfume->slug ?? $perfume->id) }}">{{ $perfume->name }}</a>
                                            </h3>
                                            @if($perfume->brand ?? false)
                                                <p class="cart-item-brand">{{ $perfume->brand->name }}</p>
                                            @endif
                                            <div class="cart-mobile-price">
                                                <span class="price-current">${{ number_format($perfume->price, 2) }}</span>
                                            </div>
                                        </div>
                                        <form action="{{ route('cart.remove', $item->id) }}" method="POST">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn-remove" aria-label="Remove item">
                                                <i class="fas fa-times"></i>
                                            </button>
                                        </form>
                                    </div>
                                    <div class="cart-mobile-footer">
                                        <form action="{{ route('cart.update', $item->id) }}" method="POST" class="qty-update-form">
                                            @csrf
                                            @method('PATCH')
                                            <div class="quantity-selector">
                                                <button type="button" class="qty-btn qty-minus" aria-label="Decrease">
                                                    <i class="fas fa-minus"></i>
                                                </button>
                                                <input type="number" name="quantity" class="qty-input" value="{{ $item->quantity }}"
                                                       min="1" max="{{ $perfume->stock ?? 99 }}" readonly>
                                                <button type="button" class="qty-btn qty-plus" aria-label="Increase">
                                                    <i class="fas fa-plus"></i>
                                                </button>
                                            </div>
                                        </form>
                                        @php $subtotal = $perfume->price * $item->quantity; @endphp
                                        <span class="cart-mobile-subtotal">${{ number_format($subtotal, 2) }}</span>
                                    </div>
                                </div>
                            @endforeach
                        </div>

                        <div class="cart-actions">
                            <a href="{{ route('shop') }}" class="btn btn-outline">
                                <i class="fas fa-arrow-left"></i> Continue Shopping
                            </a>
                        </div>
                    </div>

                    {{-- Cart Totals --}}
                    <aside class="cart-summary">
                        <div class="summary-card">
                            <h3 class="summary-title">Order Summary</h3>

                            @php $cartSubtotal = $cartItems->sum(fn($i) => $i->perfume->price * $i->quantity); @endphp

                            <div class="summary-row">
                                <span class="summary-label">Subtotal</span>
                                <span class="summary-value">${{ number_format($cartSubtotal, 2) }}</span>
                            </div>
                            <div class="summary-row">
                                <span class="summary-label">Shipping</span>
                                <span class="summary-value free">Free</span>
                            </div>
                            <div class="summary-divider"></div>
                            <div class="summary-row summary-total">
                                <span class="summary-label">Total</span>
                                <span class="summary-value">${{ number_format($cartSubtotal, 2) }}</span>
                            </div>

                            <a href="{{ route('checkout') }}" class="btn btn-gold btn-block">
                                Proceed to Checkout <i class="fas fa-arrow-right"></i>
                            </a>

                            <div class="summary-payments">
                                <p class="summary-payments-text">We accept</p>
                                <div class="payment-icons">
                                    <i class="fab fa-cc-visa"></i>
                                    <i class="fab fa-cc-mastercard"></i>
                                    <i class="fab fa-cc-amex"></i>
                                    <i class="fab fa-cc-paypal"></i>
                                </div>
                            </div>
                        </div>
                    </aside>
                </div>
            @else
                {{-- Empty Cart --}}
                <div class="cart-empty">
                    <div class="cart-empty-icon">
                        <i class="fas fa-shopping-bag"></i>
                    </div>
                    <h2 class="cart-empty-title">Your Cart is Empty</h2>
                    <p class="cart-empty-text">It looks like you haven't added any fragrances to your cart yet. Explore our collection and find your signature scent.</p>
                    <a href="{{ route('shop') }}" class="btn btn-gold">
                        <i class="fas fa-arrow-left"></i> Start Shopping
                    </a>
                </div>
            @endif
        </div>
    </section>
@endsection

@push('scripts')
    <script>
        $(document).ready(function () {
            function debounce(func, wait) {
                var timeout;
                return function () {
                    var context = this, args = arguments;
                    clearTimeout(timeout);
                    timeout = setTimeout(function () {
                        func.apply(context, args);
                    }, wait);
                };
            }

            $('.qty-plus, .qty-minus').on('click', function () {
                var btn = $(this);
                var container = btn.closest('.quantity-selector');
                var input = container.find('.qty-input');
                var val = parseInt(input.val());
                var max = parseInt(input.attr('max')) || 99;

                if (btn.hasClass('qty-plus') && val < max) {
                    input.val(val + 1);
                } else if (btn.hasClass('qty-minus') && val > 1) {
                    input.val(val - 1);
                } else {
                    return;
                }

                var form = btn.closest('.qty-update-form');
                var submitForm = debounce(function (f) {
                    f.submit();
                }, 600);
                submitForm(form);
            });

            $('.cart-clear-form').on('submit', function (e) {
                if (!confirm('Are you sure you want to clear your cart?')) {
                    e.preventDefault();
                }
            });
        });
    </script>
@endpush
