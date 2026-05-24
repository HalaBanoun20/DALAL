@extends('layouts.app')

@section('title', 'Dalal23 - Luxury Perfumes')

@section('meta_description', 'Discover luxury perfumes at Dalal23. Premium fragrances for men, women, and unisex from world-renowned brands.')

@section('content')
    {{-- Hero Section --}}
    <section class="hero" id="hero">
        <div class="hero-overlay"></div>
        <div class="hero-bg" style="background-image: url('{{ asset('images/hero-bg.jpg') }}');"></div>
        <div class="hero-content">
            <div class="hero-animate">
                <span class="hero-subtitle">Luxury Fragrance House</span>
                <h1 class="hero-title">Discover Your Signature Scent</h1>
                <p class="hero-text">Explore our curated collection of the world's finest perfumes. Each bottle tells a story of elegance, passion, and timeless sophistication.</p>
                <div class="hero-buttons">
                    <a href="{{ route('shop') }}" class="btn btn-gold">Shop Collection</a>
                    <a href="{{ route('brands') }}" class="btn btn-outline">Explore Brands</a>
                </div>
            </div>
        </div>
        <div class="hero-scroll">
            <span>Scroll Down</span>
            <i class="fas fa-chevron-down"></i>
        </div>
    </section>

    {{-- Stats Bar --}}
    <section class="stats-bar">
        <div class="stats-container">
            <div class="stat-item">
                <i class="fas fa-spray-can-sparkle"></i>
                <div class="stat-info">
                    <span class="stat-number">200+</span>
                    <span class="stat-label">Fragrances</span>
                </div>
            </div>
            <div class="stat-item">
                <i class="fas fa-tag"></i>
                <div class="stat-info">
                    <span class="stat-number">50+</span>
                    <span class="stat-label">Brands</span>
                </div>
            </div>
            <div class="stat-item">
                <i class="fas fa-heart"></i>
                <div class="stat-info">
                    <span class="stat-number">1000+</span>
                    <span class="stat-label">Happy Customers</span>
                </div>
            </div>
            <div class="stat-item">
                <i class="fas fa-truck"></i>
                <div class="stat-info">
                    <span class="stat-number">Free</span>
                    <span class="stat-label">Shipping</span>
                </div>
            </div>
        </div>
    </section>

    {{-- Categories Section --}}
    <section class="section section-categories">
        <div class="container">
            <x-section-title title="Categories" subtitle="Explore our fragrance collections" />

            @if(isset($categories) && $categories->count() > 0)
                <div class="grid grid-categories">
                    @foreach($categories as $category)
                        <x-category-card :category="$category" />
                    @endforeach
                </div>
            @else
                <div class="empty-state">
                    <i class="fas fa-folder-open"></i>
                    <p>No categories available yet.</p>
                </div>
            @endif
        </div>
    </section>

    {{-- Featured Perfumes Section --}}
    <section class="section section-featured">
        <div class="container">
            <x-section-title title="Featured Fragrances" subtitle="Curated just for you" />

            @if(isset($featuredPerfumes) && $featuredPerfumes->count() > 0)
                <div class="grid grid-products">
                    @foreach($featuredPerfumes as $perfume)
                        <x-product-card :perfume="$perfume" />
                    @endforeach
                </div>
                <div class="section-footer">
                    <a href="{{ route('shop') }}" class="btn btn-gold">View All Fragrances</a>
                </div>
            @else
                <div class="empty-state">
                    <i class="fas fa-spray-can"></i>
                    <p>No featured fragrances available yet.</p>
                </div>
            @endif
        </div>
    </section>

    {{-- Brands Section --}}
    <section class="section section-brands">
        <div class="container">
            <x-section-title title="Our Brands" subtitle="World-renowned fragrance houses" />

            @if(isset($brands) && $brands->count() > 0)
                <div class="grid grid-brands">
                    @foreach($brands as $brand)
                        <x-brand-card :brand="$brand" />
                    @endforeach
                </div>
                <div class="section-footer">
                    <a href="{{ route('brands') }}" class="btn btn-outline">Explore All Brands</a>
                </div>
            @else
                <div class="empty-state">
                    <i class="fas fa-tag"></i>
                    <p>No brands available yet.</p>
                </div>
            @endif
        </div>
    </section>

    {{-- New Arrivals Section --}}
    <section class="section section-new-arrivals">
        <div class="container">
            <x-section-title title="New Arrivals" subtitle="The latest additions to our collection" />

            @if(isset($newArrivals) && $newArrivals->count() > 0)
                <div class="grid grid-products">
                    @foreach($newArrivals as $perfume)
                        <x-product-card :perfume="$perfume" />
                    @endforeach
                </div>
            @else
                <div class="empty-state">
                    <i class="fas fa-clock"></i>
                    <p>No new arrivals yet. Check back soon!</p>
                </div>
            @endif
        </div>
    </section>

    {{-- Newsletter Section --}}
    <section class="section section-newsletter">
        <div class="container">
            <div class="newsletter-wrapper">
                <div class="newsletter-content">
                    <span class="newsletter-subtitle">Stay Informed</span>
                    <h2 class="newsletter-title">Join Our Fragrance Community</h2>
                    <p class="newsletter-text">Subscribe to receive exclusive offers, new arrivals, and fragrance insights delivered to your inbox.</p>
                    <form class="newsletter-form" method="POST" action="#">
                        @csrf
                        <div class="newsletter-input-group">
                            <input type="email" name="email" class="newsletter-input" placeholder="Your email address" required>
                            <button type="submit" class="btn btn-gold newsletter-btn">Subscribe</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </section>
@endsection

@push('scripts')
    <script>
        $(document).ready(function () {
            var hero = $('#hero');
            var heroContent = hero.find('.hero-animate');

            setTimeout(function () {
                heroContent.addClass('visible');
            }, 300);

            $(window).on('scroll', function () {
                var scroll = $(this).scrollTop();
                var heroBg = hero.find('.hero-bg');
                heroBg.css('transform', 'translateY(' + scroll * 0.4 + 'px)');
            });

            $('.hero-scroll').on('click', function () {
                $('html, body').animate({
                    scrollTop: $('.stats-bar').offset().top - 80
                }, 800);
            });
        });
    </script>
@endpush
