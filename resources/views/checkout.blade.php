@extends('layouts.app')

@section('title', 'Checkout - Dalal23')

@section('meta_description', 'Complete your order at Dalal23. Review your items and provide shipping details to place your order.')

@section('content')
    <section class="page-header page-header--sm">
        <div class="page-header-overlay"></div>
        <div class="page-header-content">
            <h1 class="page-header-title">Checkout</h1>
            <nav class="breadcrumbs" aria-label="Breadcrumb">
                <ol class="breadcrumbs-list">
                    <li><a href="{{ route('home') }}">Home</a></li>
                    <li><a href="{{ route('cart') }}">Cart</a></li>
                    <li><span aria-current="page">Checkout</span></li>
                </ol>
            </nav>
        </div>
    </section>

    <section class="section section-checkout">
        <div class="container">
            @if(session('error'))
                <div class="alert alert-danger">{{ session('error') }}</div>
            @endif

            <form action="{{ route('checkout.place') }}" method="POST" class="checkout-form">
                @csrf

                <div class="checkout-layout">
                    <div class="checkout-main">
                        <div class="checkout-card">
                            <h3 class="checkout-card-title">
                                <i class="fas fa-map-marker-alt"></i> Shipping Address
                            </h3>
                            <div class="form-group">
                                <textarea name="shipping_address" id="shipping_address" rows="4"
                                          class="form-control @error('shipping_address') is-invalid @enderror"
                                          placeholder="Street, city, postal code, country" required>{{ old('shipping_address') }}</textarea>
                                @error('shipping_address')
                                    <span class="form-error">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>

                        <div class="checkout-card">
                            <h3 class="checkout-card-title">
                                <i class="fas fa-credit-card"></i> Payment Method
                            </h3>
                            <div class="form-group">
                                <select name="payment_method" id="payment_method"
                                        class="form-control @error('payment_method') is-invalid @enderror" required>
                                    <option value="" disabled {{ !old('payment_method') ? 'selected' : '' }}>Select payment method</option>
                                    <option value="credit_card" {{ old('payment_method') === 'credit_card' ? 'selected' : '' }}>Credit Card</option>
                                    <option value="paypal" {{ old('payment_method') === 'paypal' ? 'selected' : '' }}>PayPal</option>
                                    <option value="bank_transfer" {{ old('payment_method') === 'bank_transfer' ? 'selected' : '' }}>Bank Transfer</option>
                                </select>
                                @error('payment_method')
                                    <span class="form-error">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>

                        <div class="checkout-card">
                            <h3 class="checkout-card-title">
                                <i class="fas fa-sticky-note"></i> Order Notes
                            </h3>
                            <div class="form-group">
                                <textarea name="notes" id="notes" rows="3"
                                          class="form-control @error('notes') is-invalid @enderror"
                                          placeholder="Special instructions or delivery notes (optional)">{{ old('notes') }}</textarea>
                                @error('notes')
                                    <span class="form-error">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>

                        <div class="checkout-actions">
                            <a href="{{ route('cart') }}" class="btn btn-outline">
                                <i class="fas fa-arrow-left"></i> Back to Cart
                            </a>
                        </div>
                    </div>

                    <aside class="checkout-summary">
                        <div class="summary-card">
                            <h3 class="summary-title">Order Summary</h3>

                            @if(isset($cartItems) && $cartItems->count() > 0)
                                <div class="summary-items">
                                    @foreach($cartItems as $item)
                                        @php $perfume = $item->perfume; @endphp
                                        <div class="summary-item">
                                            <div class="summary-item-info">
                                                <span class="summary-item-name">{{ $perfume->name }}</span>
                                                <span class="summary-item-qty">x{{ $item->quantity }}</span>
                                            </div>
                                            @php $itemTotal = $perfume->price * $item->quantity; @endphp
                                            <span class="summary-item-price">${{ number_format($itemTotal, 2) }}</span>
                                        </div>
                                    @endforeach
                                </div>

                                @php $cartSubtotal = $cartItems->sum(fn($i) => $i->perfume->price * $i->quantity); @endphp

                                <div class="summary-divider"></div>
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
                            @else
                                <div class="summary-empty">
                                    <p>Your cart is empty.</p>
                                    <a href="{{ route('shop') }}" class="btn btn-gold btn-sm">Start Shopping</a>
                                </div>
                            @endif

                            <button type="submit" class="btn btn-gold btn-block" {{ isset($cartItems) && $cartItems->count() > 0 ? '' : 'disabled' }}>
                                <i class="fas fa-check"></i> Place Order
                            </button>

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
            </form>
        </div>
    </section>
@endsection
