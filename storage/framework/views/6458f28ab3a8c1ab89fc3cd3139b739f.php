<?php $attributes ??= new \Illuminate\View\ComponentAttributeBag;

$__newAttributes = [];
$__propNames = \Illuminate\View\ComponentAttributeBag::extractPropNames((['perfume']));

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

foreach (array_filter((['perfume']), 'is_string', ARRAY_FILTER_USE_KEY) as $__key => $__value) {
    $$__key = $$__key ?? $__value;
}

$__defined_vars = get_defined_vars();

foreach ($attributes->all() as $__key => $__value) {
    if (array_key_exists($__key, $__defined_vars)) unset($$__key);
}

unset($__defined_vars, $__key, $__value); ?>

<div class="product-card">
    <div class="product-card-image">
        <a href="<?php echo e(route('shop.show', $perfume->slug ?? $perfume->id)); ?>">
            <img src="<?php echo e($perfume->image_url); ?>"
                 alt="<?php echo e($perfume->name); ?>"
                 loading="lazy">
        </a>
        <div class="product-card-overlay">
            <a href="<?php echo e(route('shop.show', $perfume->slug ?? $perfume->id)); ?>" class="overlay-btn">
                <i class="fas fa-eye"></i> Quick View
            </a>
        </div>
        <?php if($perfume->gender): ?>
            <span class="product-card-gender"><?php echo e($perfume->gender); ?></span>
        <?php endif; ?>
        <?php if($perfume->is_featured): ?>
            <span class="product-card-badge">Featured</span>
        <?php endif; ?>
    </div>
    <div class="product-card-body">
        <?php if($perfume->brand): ?>
            <p class="product-card-brand">
                <a href="<?php echo e(route('brands.show', $perfume->brand->slug ?? $perfume->brand->id)); ?>"><?php echo e($perfume->brand->name); ?></a>
            </p>
        <?php endif; ?>
        <h3 class="product-card-name">
            <a href="<?php echo e(route('shop.show', $perfume->slug ?? $perfume->id)); ?>"><?php echo e($perfume->name); ?></a>
        </h3>
        <div class="product-card-pricing">
            <span class="product-card-price">$<?php echo e(number_format($perfume->price, 2)); ?></span>
        </div>
        <div class="product-card-actions">
            <?php if(auth()->guard()->check()): ?>
                <form action="<?php echo e(route('cart.add')); ?>" method="POST" class="add-to-cart-form">
                    <?php echo csrf_field(); ?>
                    <input type="hidden" name="perfume_id" value="<?php echo e($perfume->id); ?>">
                    <input type="hidden" name="quantity" value="1">
                    <button type="submit" class="btn btn-gold btn-sm btn-block">
                        <i class="fas fa-shopping-bag"></i> Add to Cart
                    </button>
                </form>
            <?php else: ?>
                <a href="<?php echo e(route('login')); ?>" class="btn btn-outline btn-sm btn-block">
                    <i class="fas fa-shopping-bag"></i> Add to Cart
                </a>
            <?php endif; ?>
        </div>
    </div>
</div>
<?php /**PATH C:\xampp8\htdocs\DALAL\resources\views/components/product-card.blade.php ENDPATH**/ ?>