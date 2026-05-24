<?php $__env->startSection('title', $brand->name . ' - Dalal23'); ?>

<?php $__env->startSection('meta_description', 'Explore ' . $brand->name . ' perfumes collection at Dalal23. Discover luxury fragrances from ' . $brand->name . '.'); ?>

<?php $__env->startSection('content'); ?>
<section class="page-header page-header--sm">
    <div class="page-header-overlay"></div>
    <div class="page-header-content">
        <nav class="breadcrumbs" aria-label="Breadcrumb">
            <ol class="breadcrumbs-list">
                <li><a href="<?php echo e(route('home')); ?>">Home</a></li>
                <li><a href="<?php echo e(route('brands')); ?>">Brands</a></li>
                <li><span aria-current="page"><?php echo e($brand->name); ?></span></li>
            </ol>
        </nav>
        <h1 class="page-header-title"><?php echo e($brand->name); ?></h1>
        <?php if($brand->description): ?>
            <p class="page-header-text"><?php echo e($brand->description); ?></p>
        <?php endif; ?>
    </div>
</section>

<section class="section">
    <div class="container">
        <?php if($perfumes->count() > 0): ?>
            <div class="grid grid-3">
                <?php $__currentLoopData = $perfumes; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $perfume): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <?php if (isset($component)) { $__componentOriginal3fd2897c1d6a149cdb97b41db9ff827a = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal3fd2897c1d6a149cdb97b41db9ff827a = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.product-card','data' => ['perfume' => $perfume]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('product-card'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['perfume' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($perfume)]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal3fd2897c1d6a149cdb97b41db9ff827a)): ?>
<?php $attributes = $__attributesOriginal3fd2897c1d6a149cdb97b41db9ff827a; ?>
<?php unset($__attributesOriginal3fd2897c1d6a149cdb97b41db9ff827a); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal3fd2897c1d6a149cdb97b41db9ff827a)): ?>
<?php $component = $__componentOriginal3fd2897c1d6a149cdb97b41db9ff827a; ?>
<?php unset($__componentOriginal3fd2897c1d6a149cdb97b41db9ff827a); ?>
<?php endif; ?>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </div>
            <div class="mt-2">
                <?php echo e($perfumes->links()); ?>

            </div>
        <?php else: ?>
            <div class="cart-empty">
                <div class="cart-empty-icon">
                    <i class="fas fa-spray-can"></i>
                </div>
                <h2 class="cart-empty-title">No Perfumes Available</h2>
                <p class="cart-empty-text">This brand currently has no perfumes in our collection. Check back soon.</p>
                <a href="<?php echo e(route('shop')); ?>" class="btn btn-gold">
                    <i class="fas fa-arrow-left"></i> Browse All Perfumes
                </a>
            </div>
        <?php endif; ?>
    </div>
</section>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp8\htdocs\DALAL\resources\views/brand-details.blade.php ENDPATH**/ ?>