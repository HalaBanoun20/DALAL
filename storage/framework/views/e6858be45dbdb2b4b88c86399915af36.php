<?php $attributes ??= new \Illuminate\View\ComponentAttributeBag;

$__newAttributes = [];
$__propNames = \Illuminate\View\ComponentAttributeBag::extractPropNames((['category']));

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

foreach (array_filter((['category']), 'is_string', ARRAY_FILTER_USE_KEY) as $__key => $__value) {
    $$__key = $$__key ?? $__value;
}

$__defined_vars = get_defined_vars();

foreach ($attributes->all() as $__key => $__value) {
    if (array_key_exists($__key, $__defined_vars)) unset($$__key);
}

unset($__defined_vars, $__key, $__value); ?>

<a href="<?php echo e(route('shop', ['category' => $category->slug ?? $category->id])); ?>" class="category-card">
    <div class="category-card-image">
        <img src="<?php echo e($category->image ? asset('storage/' . $category->image) : asset('images/placeholder-category.jpg')); ?>"
             alt="<?php echo e($category->name); ?>"
             loading="lazy">
        <div class="category-card-overlay">
            <h3 class="category-card-name"><?php echo e($category->name); ?></h3>
            <?php if($category->perfumes_count ?? false): ?>
                <span class="category-card-count"><?php echo e($category->perfumes_count); ?> <?php echo e(Str::plural('Fragrance', $category->perfumes_count)); ?></span>
            <?php endif; ?>
        </div>
    </div>
</a>
<?php /**PATH C:\xampp8\htdocs\DALAL\resources\views/components/category-card.blade.php ENDPATH**/ ?>