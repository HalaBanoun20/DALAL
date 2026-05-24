@props(['category'])

<a href="{{ route('shop', ['category' => $category->slug ?? $category->id]) }}" class="category-card">
    <div class="category-card-image">
        <img src="{{ $category->image ? asset('storage/' . $category->image) : asset('images/placeholder-category.jpg') }}"
             alt="{{ $category->name }}"
             loading="lazy">
        <div class="category-card-overlay">
            <h3 class="category-card-name">{{ $category->name }}</h3>
            @if($category->perfumes_count ?? false)
                <span class="category-card-count">{{ $category->perfumes_count }} {{ Str::plural('Fragrance', $category->perfumes_count) }}</span>
            @endif
        </div>
    </div>
</a>
