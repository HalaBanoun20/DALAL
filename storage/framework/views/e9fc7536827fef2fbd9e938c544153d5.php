<?php $attributes ??= new \Illuminate\View\ComponentAttributeBag;

$__newAttributes = [];
$__propNames = \Illuminate\View\ComponentAttributeBag::extractPropNames((['brand']));

foreach ($attributes->all() as $__key => $__value) {
    if (in_array($__key, $__propNames)) {
        $$__key = $$__key ?? $__value;
    } else {
        $__newAttributes[$__key] = $__value;
    }
}

$attributes = new \Illuminate\View\ComponentAttributeBag($__newAttributes);

unset($__propNames);
unset($__newAttributes);

foreach (array_filter((['brand']), 'is_string', ARRAY_FILTER_USE_KEY) as $__key => $__value) {
    $$__key = $$__key ?? $__value;
}

$__defined_vars = get_defined_vars();

foreach ($attributes->all() as $__key => $__value) {
    if (array_key_exists($__key, $__defined_vars)) unset($$__key);
}

unset($__defined_vars, $__key, $__value); ?>

<?php
    $brandImage = $brand->logo
        ? asset('storage/' . $brand->logo)
        : (file_exists(public_path('images/brands/brand' . $brand->id . '.jpg'))
            ? asset('images/brands/brand' . $brand->id . '.jpg')
            : asset('images/placeholder-brand.png'));
?>

<a href="<?php echo e(route('brands.show', $brand->slug ?? $brand->id)); ?>" class="brand-card">
    <div class="brand-card-logo">
        <img src="<?php echo e($brandImage); ?>"
             alt="<?php echo e($brand->name); ?>"
             loading="lazy">
    </div>
    <h3 class="brand-card-name"><?php echo e($brand->name); ?></h3>
    <?php if($brand->perfumes_count ?? false): ?>
        <span class="brand-card-count"><?php echo e($brand->perfumes_count); ?> <?php echo e(Str::plural('Fragrance', $brand->perfumes_count)); ?></span>
    <?php endif; ?>
</a>
<?php /**PATH C:\xampp8\htdocs\DALAL\resources\views/components/brand-card.blade.php ENDPATH**/ ?>