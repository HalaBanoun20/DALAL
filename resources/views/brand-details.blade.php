@extends('layouts.app')

@section('title', $brand->name . ' - Dalal23')

@section('meta_description', 'Explore ' . $brand->name . ' perfumes collection at Dalal23. Discover luxury fragrances from ' . $brand->name . '.')

@section('content')
<section class="page-header page-header--sm">
    <div class="page-header-overlay"></div>
    <div class="page-header-content">
        <nav class="breadcrumbs" aria-label="Breadcrumb">
            <ol class="breadcrumbs-list">
                <li><a href="{{ route('home') }}">Home</a></li>
                <li><a href="{{ route('brands') }}">Brands</a></li>
                <li><span aria-current="page">{{ $brand->name }}</span></li>
            </ol>
        </nav>
        <h1 class="page-header-title">{{ $brand->name }}</h1>
        @if($brand->description)
            <p class="page-header-text">{{ $brand->description }}</p>
        @endif
    </div>
</section>

<section class="section">
    <div class="container">
        @if($perfumes->count() > 0)
            <div class="grid grid-3">
                @foreach($perfumes as $perfume)
                    <x-product-card :perfume="$perfume" />
                @endforeach
            </div>
            <div class="mt-2">
                {{ $perfumes->links() }}
            </div>
        @else
            <div class="cart-empty">
                <div class="cart-empty-icon">
                    <i class="fas fa-spray-can"></i>
                </div>
                <h2 class="cart-empty-title">No Perfumes Available</h2>
                <p class="cart-empty-text">This brand currently has no perfumes in our collection. Check back soon.</p>
                <a href="{{ route('shop') }}" class="btn btn-gold">
                    <i class="fas fa-arrow-left"></i> Browse All Perfumes
                </a>
            </div>
        @endif
    </div>
</section>
@endsection
