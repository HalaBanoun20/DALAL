@extends('layouts.app')

@section('title', 'Our Collection - Dalal23')

@section('meta_description', 'Browse our curated collection of luxury perfumes. Filter by brand, category, gender, and price to find your perfect fragrance.')

@section('content')
    {{-- Page Header --}}
    <section class="page-header">
        <div class="page-header-bg" style="background-image: url('{{ asset('images/shop-header-bg.jpg') }}');"></div>
        <div class="page-header-overlay"></div>
        <div class="page-header-content">
            <h1 class="page-header-title">Our Collection</h1>
            <nav class="breadcrumbs" aria-label="Breadcrumb">
                <ol class="breadcrumbs-list">
                    <li><a href="{{ route('home') }}">Home</a></li>
                    <li><span aria-current="page">Shop</span></li>
                </ol>
            </nav>
        </div>
    </section>

    {{-- Shop Content --}}
    <section class="section section-shop">
        <div class="container">
            <div class="shop-layout">
                {{-- Filters Sidebar --}}
                <aside class="shop-sidebar" id="shopSidebar">
                    <div class="sidebar-header">
                        <h3 class="sidebar-title">Filters</h3>
                        <button class="sidebar-close" id="sidebarClose"><i class="fas fa-times"></i></button>
                    </div>

                    <form action="{{ route('shop') }}" method="GET" class="sidebar-form" id="filterForm">
                        {{-- Search --}}
                        <div class="filter-group">
                            <label class="filter-label">Search</label>
                            <div class="filter-search">
                                <i class="fas fa-search"></i>
                                <input type="text" name="search" class="filter-input" placeholder="Search perfumes..." value="{{ request('search') }}">
                            </div>
                        </div>

                        {{-- Categories --}}
                        <div class="filter-group">
                            <label class="filter-label">Categories</label>
                            <div class="filter-options">
                                @if(isset($categories) && $categories->count() > 0)
                                    @foreach($categories as $cat)
                                        <label class="filter-checkbox">
                                            <input type="checkbox" name="categories[]" value="{{ $cat->slug ?? $cat->id }}"
                                                {{ in_array(($cat->slug ?? $cat->id), (array) request('categories', [])) ? 'checked' : '' }}>
                                            <span class="checkmark"></span>
                                            <span class="filter-option-text">{{ $cat->name }}</span>
                                        </label>
                                    @endforeach
                                @else
                                    <p class="filter-empty">No categories available</p>
                                @endif
                            </div>
                        </div>

                        {{-- Brands --}}
                        <div class="filter-group">
                            <label class="filter-label">Brands</label>
                            <div class="filter-options">
                                @if(isset($brandsList) && $brandsList->count() > 0)
                                    @foreach($brandsList as $brand)
                                        <label class="filter-checkbox">
                                            <input type="checkbox" name="brands[]" value="{{ $brand->slug ?? $brand->id }}"
                                                {{ in_array(($brand->slug ?? $brand->id), (array) request('brands', [])) ? 'checked' : '' }}>
                                            <span class="checkmark"></span>
                                            <span class="filter-option-text">{{ $brand->name }}</span>
                                        </label>
                                    @endforeach
                                @else
                                    <p class="filter-empty">No brands available</p>
                                @endif
                            </div>
                        </div>

                        {{-- Gender --}}
                        <div class="filter-group">
                            <label class="filter-label">Gender</label>
                            <div class="filter-buttons">
                                <button type="button" class="filter-btn {{ !request('gender') || request('gender') === '' ? 'active' : '' }}" data-value="">All</button>
                                <button type="button" class="filter-btn {{ request('gender') === 'Men' ? 'active' : '' }}" data-value="Men">Men</button>
                                <button type="button" class="filter-btn {{ request('gender') === 'Women' ? 'active' : '' }}" data-value="Women">Women</button>
                                <button type="button" class="filter-btn {{ request('gender') === 'Unisex' ? 'active' : '' }}" data-value="Unisex">Unisex</button>
                            </div>
                            <input type="hidden" name="gender" id="genderInput" value="{{ request('gender') }}">
                        </div>

                        {{-- Price Range --}}
                        <div class="filter-group">
                            <label class="filter-label">Price Range</label>
                            <div class="filter-price">
                                <div class="price-inputs">
                                    <div class="price-field">
                                        <label for="minPrice">Min</label>
                                        <input type="number" name="min_price" id="minPrice" class="filter-input" placeholder="0" value="{{ request('min_price') }}" min="0">
                                    </div>
                                    <span class="price-separator">—</span>
                                    <div class="price-field">
                                        <label for="maxPrice">Max</label>
                                        <input type="number" name="max_price" id="maxPrice" class="filter-input" placeholder="9999" value="{{ request('max_price') }}" min="0">
                                    </div>
                                </div>
                            </div>
                        </div>

                        {{-- Sort --}}
                        <div class="filter-group">
                            <label class="filter-label">Sort By</label>
                            <select name="sort" class="filter-select">
                                <option value="newest" {{ request('sort', 'newest') === 'newest' ? 'selected' : '' }}>Newest</option>
                                <option value="price_asc" {{ request('sort') === 'price_asc' ? 'selected' : '' }}>Price: Low to High</option>
                                <option value="price_desc" {{ request('sort') === 'price_desc' ? 'selected' : '' }}>Price: High to Low</option>
                                <option value="name_asc" {{ request('sort') === 'name_asc' ? 'selected' : '' }}>Name: A to Z</option>
                            </select>
                        </div>

                        <div class="filter-actions">
                            <button type="submit" class="btn btn-gold btn-sm">Apply Filters</button>
                            <a href="{{ route('shop') }}" class="btn btn-outline btn-sm">Reset</a>
                        </div>
                    </form>
                </aside>

                {{-- Products Grid --}}
                <div class="shop-main">
                    <div class="shop-toolbar">
                        <button class="btn btn-outline btn-sm filter-toggle" id="filterToggle">
                            <i class="fas fa-sliders-h"></i> Filters
                        </button>
                        <div class="shop-toolbar-info">
                            @if(isset($perfumes) && $perfumes->count() > 0)
                                <span class="shop-results">
                                    Showing {{ $perfumes->firstItem() }} to {{ $perfumes->lastItem() }} of {{ $perfumes->total() }} results
                                </span>
                            @endif
                        </div>
                        <div class="shop-view-options">
                            <button class="view-btn active" data-view="grid"><i class="fas fa-th"></i></button>
                            <button class="view-btn" data-view="list"><i class="fas fa-list"></i></button>
                        </div>
                    </div>

                    <div class="shop-products">
                        @if(isset($perfumes) && $perfumes->count() > 0)
                            <div class="grid grid-products" id="productsGrid">
                                @foreach($perfumes as $perfume)
                                    <x-product-card :perfume="$perfume" />
                                @endforeach
                            </div>

                            <div class="pagination-wrapper">
                                {{ $perfumes->appends(request()->except('page'))->links('vendor.pagination.bootstrap-5') }}
                            </div>
                        @else
                            <div class="empty-state">
                                <i class="fas fa-search"></i>
                                <h3>No perfumes found</h3>
                                <p>Try adjusting your filters or browse our full collection.</p>
                                <a href="{{ route('shop') }}" class="btn btn-gold">Clear All Filters</a>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection

@push('scripts')
    <script>
        $(document).ready(function () {
            $('#filterToggle').on('click', function () {
                $('#shopSidebar').toggleClass('active');
                $('body').toggleClass('sidebar-open');
            });

            $('#sidebarClose').on('click', function () {
                $('#shopSidebar').removeClass('active');
                $('body').removeClass('sidebar-open');
            });

            $('.filter-btn').on('click', function () {
                $('.filter-btn').removeClass('active');
                $(this).addClass('active');
                $('#genderInput').val($(this).data('value'));
            });

            $('.view-btn').on('click', function () {
                $('.view-btn').removeClass('active');
                $(this).addClass('active');
                if ($(this).data('view') === 'list') {
                    $('#productsGrid').addClass('grid-list');
                } else {
                    $('#productsGrid').removeClass('grid-list');
                }
            });

            var filterForm = $('#filterForm');
            var timeout = null;

            $('.filter-checkbox input, .filter-select, .filter-input').on('change', function () {
                clearTimeout(timeout);
                timeout = setTimeout(function () {
                    filterForm.submit();
                }, 800);
            });

            $('#minPrice, #maxPrice').on('keyup', function (e) {
                if (e.keyCode === 13) {
                    filterForm.submit();
                }
            });
        });
    </script>
@endpush
