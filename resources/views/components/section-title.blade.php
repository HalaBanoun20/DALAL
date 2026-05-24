@props(['title', 'subtitle' => null, 'align' => 'center'])

<div class="section-title section-title--{{ $align }}" {{ $attributes }}>
    @if($subtitle)
        <span class="section-title-subtitle">{{ $subtitle }}</span>
    @endif
    <h2 class="section-title-heading">{{ $title }}</h2>
    <div class="section-title-divider">
        <span></span><i class="fas fa-spa"></i><span></span>
    </div>
</div>
