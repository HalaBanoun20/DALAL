@extends('layouts.app')

@section('title', ($perfume->name ?? 'Product') . ' - Dalal23')

@section('meta_description', Str::limit(strip_tags($perfume->description ?? 'Discover the exquisite fragrance.'), 160))

@section('content')
    <section class="breadcrumb-section">
        <div class="container">
            <nav class="breadcrumbs" aria-label="Breadcrumb">
                <ol class="breadcrumbs-list">
                    <li><a href="{{ route('home') }}">Home</a></li>
                    <li><a href="{{ route('shop') }}">Shop</a></li>
                    <li><span aria-current="page">{{ $perfume->name ?? 'Product' }}</span></li>
                </ol>
            </nav>
        </div>
    </section>

    <section class="section section-product-details">
        <div class="container">
            <div class="product-details-layout">
                <div class="product-gallery">
                    <div class="product-gallery-main">
                        <img src="{{ $perfume->image_url }}" alt="{{ $perfume->name ?? 'Perfume' }}">
                        @if($perfume->is_featured)
                            <span class="badge badge-featured">Featured</span>
                        @endif
                    </div>
                </div>

                <div class="product-info">
                    @if($perfume->brand ?? false)
                        <p class="product-brand">
                            <a href="{{ route('brands.show', $perfume->brand->slug ?? $perfume->brand->id) }}">{{ $perfume->brand->name }}</a>
                        </p>
                    @endif

                    <h1 class="product-name">{{ $perfume->name ?? 'Product Name' }}</h1>

                    <div class="product-pricing">
                        <span class="product-price current">${{ number_format($perfume->price ?? 0, 2) }}</span>
                    </div>

                    <div class="product-description">
                        <p>{{ $perfume->description ?? 'No description available for this fragrance.' }}</p>
                    </div>

                    <div class="product-meta">
                        @if($perfume->gender ?? false)
                            <div class="meta-item">
                                <span class="meta-label">Gender</span>
                                <span class="meta-value">{{ $perfume->gender }}</span>
                            </div>
                        @endif

                        <div class="meta-item">
                            <span class="meta-label">Availability</span>
                            <span class="meta-value">
                                @if(($perfume->stock ?? 0) > 0)
                                    <i class="fas fa-check-circle" style="color: #2ecc71;"></i> In Stock ({{ $perfume->stock }})
                                @else
                                    <i class="fas fa-times-circle" style="color: #e74c3c;"></i> Out of Stock
                                @endif
                            </span>
                        </div>
                    </div>

                    @if(($perfume->stock ?? 0) > 0)
                        <div class="product-actions">
                            <form action="{{ route('cart.add') }}" method="POST">
                                @csrf
                                <input type="hidden" name="perfume_id" value="{{ $perfume->id }}">
                                <div class="qty-selector">
                                    <button type="button" class="qty-minus">-</button>
                                    <input type="number" name="quantity" class="qty-input" value="1" min="1" max="{{ $perfume->stock }}" readonly>
                                    <button type="button" class="qty-plus">+</button>
                                </div>
                                <button type="submit" class="btn btn-gold btn-lg" style="margin-top: 1rem;">
                                    <i class="fas fa-shopping-bag"></i> Add to Cart
                                </button>
                            </form>
                        </div>
                    @else
                        <div class="product-out-of-stock">
                            <button class="btn btn-outline btn-lg" disabled>Out of Stock</button>
                        </div>
                    @endif
                </div>
            </div>

            <div class="product-tabs" style="margin-top: 4rem;">
                <div class="tabs-nav">
                    <button class="tab-btn active" data-tab="description">About This Fragrance</button>
                    <button class="tab-btn" data-tab="notes">Fragrance Notes</button>
                </div>

                <div class="tabs-content" style="margin-top: 2rem;">
                    <div class="tab-panel active" id="tab-description">
                        <p>{{ $perfume->description ?? 'A captivating fragrance that embodies elegance and sophistication.' }}</p>
                    </div>

                    <div class="tab-panel" id="tab-notes" style="display:none;">
                        <div class="notes-grid" style="display:grid;grid-template-columns:repeat(3,1fr);gap:2rem;">
                            <div class="note-group">
                                <h4>Top Notes</h4>
                                <p style="color: var(--gray);">Bergamot, Mandarin, Pink Pepper</p>
                            </div>
                            <div class="note-group">
                                <h4>Heart Notes</h4>
                                <p style="color: var(--gray);">Rose, Jasmine, Iris</p>
                            </div>
                            <div class="note-group">
                                <h4>Base Notes</h4>
                                <p style="color: var(--gray);">Musk, Amber, Sandalwood</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    @if(isset($relatedPerfumes) && $relatedPerfumes->count() > 0)
        <section class="section section-related">
            <div class="container">
                <x-section-title title="Complete Your Collection" subtitle="You might also like" />
                <div class="grid grid-3">
                    @foreach($relatedPerfumes as $related)
                        <x-product-card :perfume="$related" />
                    @endforeach
                </div>
            </div>
        </section>
    @endif
@endsection

@push('scripts')
<script>
    $(document).ready(function () {
        $('.qty-plus').on('click', function () {
            var input = $(this).closest('.qty-selector').find('.qty-input');
            var val = parseInt(input.val());
            var max = parseInt(input.attr('max')) || 99;
            if (val < max) input.val(val + 1);
        });
        $('.qty-minus').on('click', function () {
            var input = $(this).closest('.qty-selector').find('.qty-input');
            var val = parseInt(input.val());
            if (val > 1) input.val(val - 1);
        });
        $('.tab-btn').on('click', function () {
            $('.tab-btn').removeClass('active');
            $(this).addClass('active');
            $('.tab-panel').hide().removeClass('active');
            var tab = $(this).data('tab');
            $('#tab-' + tab).show().addClass('active');
        });
    });
</script>
@endpush
