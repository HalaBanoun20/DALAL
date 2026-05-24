<?php $attributes ??= new \Illuminate\View\ComponentAttributeBag;

$__newAttributes = [];
$__propNames = \Illuminate\View\ComponentAttributeBag::extractPropNames((['title', 'subtitle' => null, 'align' => 'center']));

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

foreach (array_filter((['title', 'subtitle' => null, 'align' => 'center']), 'is_string', ARRAY_FILTER_USE_KEY) as $__key => $__value) {
    $$__key = $$__key ?? $__value;
}

$__defined_vars = get_defined_vars();

foreach ($attributes->all() as $__key => $__value) {
    if (array_key_exists($__key, $__defined_vars)) unset($$__key);
}

unset($__defined_vars, $__key, $__value); ?>

<div class="section-title section-title--<?php echo e($align); ?>" <?php echo e($attributes); ?>>
    <?php if($subtitle): ?>
        <span class="section-title-subtitle"><?php echo e($subtitle); ?></span>
    <?php endif; ?>
    <h2 class="section-title-heading"><?php echo e($title); ?></h2>
    <div class="section-title-divider">
        <span></span><i class="fas fa-spa"></i><span></span>
    </div>
</div>
<?php /**PATH C:\xampp8\htdocs\DALAL\resources\views/components/section-title.blade.php ENDPATH**/ ?>