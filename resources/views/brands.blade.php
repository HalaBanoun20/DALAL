@extends('layouts.app')

@section('title', 'Our Brands - Dalal23')

@section('meta_description', 'Explore world-renowned perfume brands available at Dalal23. Discover luxury fragrances from the finest fragrance houses.')

@section('content')
    <section class="page-header">
        <div class="page-header-bg" style="background-image: url('{{ asset('images/brands-header-bg.jpg') }}');"></div>
        <div class="page-header-overlay"></div>
        <div class="page-header-content">
            <h1 class="page-header-title">Our Brands</h1>
            <p class="page-header-text">Discover the world's most prestigious fragrance houses</p>
            <nav class="breadcrumbs" aria-label="Breadcrumb">
                <ol class="breadcrumbs-list">
                    <li><a href="{{ route('home') }}">Home</a></li>
                    <li><span aria-current="page">Brands</span></li>
                </ol>
            </nav>
        </div>
    </section>

    <section class="section section-brands">
        <div class="container">
            @if(isset($brands) && $brands->count() > 0)
                <div class="grid grid-brands">
                    @foreach($brands as $brand)
                        <x-brand-card :brand="$brand" />
                    @endforeach
                </div>

                @if(method_exists($brands, 'links'))
                    <div class="pagination-wrapper">
                        {{ $brands->links('vendor.pagination.bootstrap-5') }}
                    </div>
                @endif
            @else
                <div class="empty-state">
                    <div class="empty-state-icon">
                        <i class="fas fa-tag"></i>
                    </div>
                    <h2 class="empty-state-title">No Brands Available</h2>
                    <p class="empty-state-text">Our brand collection is being curated. Please check back soon for updates.</p>
                    <a href="{{ route('shop') }}" class="btn btn-gold">Browse Perfumes</a>
                </div>
            @endif
        </div>
    </section>
@endsection
