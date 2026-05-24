<?php $__env->startSection('title', 'Our Brands - Dalal23'); ?>

<?php $__env->startSection('meta_description', 'Explore world-renowned perfume brands available at Dalal23. Discover luxury fragrances from the finest fragrance houses.'); ?>

<?php $__env->startSection('content'); ?>
    <section class="page-header">
        <div class="page-header-bg" style="background-image: url('<?php echo e(asset('images/brands-header-bg.jpg')); ?>');"></div>
        <div class="page-header-overlay"></div>
        <div class="page-header-content">
            <h1 class="page-header-title">Our Brands</h1>
            <p class="page-header-text">Discover the world's most prestigious fragrance houses</p>
            <nav class="breadcrumbs" aria-label="Breadcrumb">
                <ol class="breadcrumbs-list">
                    <li><a href="<?php echo e(route('home')); ?>">Home</a></li>
                    <li><span aria-current="page">Brands</span></li>
                </ol>
            </nav>
        </div>
    </section>

    <section class="section section-brands">
        <div class="container">
            <?php if(isset($brands) && $brands->count() > 0): ?>
                <div class="grid grid-brands">
                    <?php $__currentLoopData = $brands; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $brand): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <?php if (isset($component)) { $__componentOriginal67ecad25c868e51decf46ba640986b55 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal67ecad25c868e51decf46ba640986b55 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.brand-card','data' => ['brand' => $brand]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('brand-card'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['brand' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($brand)]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal67ecad25c868e51decf46ba640986b55)): ?>
<?php $attributes = $__attributesOriginal67ecad25c868e51decf46ba640986b55; ?>
<?php unset($__attributesOriginal67ecad25c868e51decf46ba640986b55); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal67ecad25c868e51decf46ba640986b55)): ?>
<?php $component = $__componentOriginal67ecad25c868e51decf46ba640986b55; ?>
<?php unset($__componentOriginal67ecad25c868e51decf46ba640986b55); ?>
<?php endif; ?>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </div>

                <?php if(method_exists($brands, 'links')): ?>
                    <div class="pagination-wrapper">
                        <?php echo e($brands->links('vendor.pagination.bootstrap-5')); ?>

                    </div>
                <?php endif; ?>
            <?php else: ?>
                <div class="empty-state">
                    <div class="empty-state-icon">
                        <i class="fas fa-tag"></i>
                    </div>
                    <h2 class="empty-state-title">No Brands Available</h2>
                    <p class="empty-state-text">Our brand collection is being curated. Please check back soon for updates.</p>
                    <a href="<?php echo e(route('shop')); ?>" class="btn btn-gold">Browse Perfumes</a>
                </div>
            <?php endif; ?>
        </div>
    </section>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp8\htdocs\DALAL\resources\views/brands.blade.php ENDPATH**/ ?>