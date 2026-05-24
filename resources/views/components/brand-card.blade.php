@props(['brand'])

@php
    $brandImage = $brand->logo
        ? asset('storage/' . $brand->logo)
        : (file_exists(public_path('images/brands/brand' . $brand->id . '.jpg'))
            ? asset('images/brands/brand' . $brand->id . '.jpg')
            : asset('images/placeholder-brand.png'));
@endphp

<a href="{{ route('brands.show', $brand->slug ?? $brand->id) }}" class="brand-card">
    <div class="brand-card-logo">
        <img src="{{ $brandImage }}"
             alt="{{ $brand->name }}"
             loading="lazy">
    </div>
    <h3 class="brand-card-name">{{ $brand->name }}</h3>
    @if($brand->perfumes_count ?? false)
        <span class="brand-card-count">{{ $brand->perfumes_count }} {{ Str::plural('Fragrance', $brand->perfumes_count) }}</span>
    @endif
</a>
