<?php $__env->startSection('title', ($perfume->name ?? 'Product') . ' - Dalal23'); ?>

<?php $__env->startSection('meta_description', Str::limit(strip_tags($perfume->description ?? 'Discover the exquisite fragrance.'), 160)); ?>

<?php $__env->startSection('content'); ?>
    <section class="breadcrumb-section">
        <div class="container">
            <nav class="breadcrumbs" aria-label="Breadcrumb">
                <ol class="breadcrumbs-list">
                    <li><a href="<?php echo e(route('home')); ?>">Home</a></li>
                    <li><a href="<?php echo e(route('shop')); ?>">Shop</a></li>
                    <li><span aria-current="page"><?php echo e($perfume->name ?? 'Product'); ?></span></li>
                </ol>
            </nav>
        </div>
    </section>

    <section class="section section-product-details">
        <div class="container">
            <div class="product-details-layout">
                <div class="product-gallery">
                    <div class="product-gallery-main">
                        <img src="<?php echo e($perfume->image_url); ?>" alt="<?php echo e($perfume->name ?? 'Perfume'); ?>">
                        <?php if($perfume->is_featured): ?>
                            <span class="badge badge-featured">Featured</span>
                        <?php endif; ?>
                    </div>
                </div>

                <div class="product-info">
                    <?php if($perfume->brand ?? false): ?>
                        <p class="product-brand">
                            <a href="<?php echo e(route('brands.show', $perfume->brand->slug ?? $perfume->brand->id)); ?>"><?php echo e($perfume->brand->name); ?></a>
                        </p>
                    <?php endif; ?>

                    <h1 class="product-name"><?php echo e($perfume->name ?? 'Product Name'); ?></h1>

                    <div class="product-pricing">
                        <span class="product-price current">$<?php echo e(number_format($perfume->price ?? 0, 2)); ?></span>
                    </div>

                    <div class="product-description">
                        <p><?php echo e($perfume->description ?? 'No description available for this fragrance.'); ?></p>
                    </div>

                    <div class="product-meta">
                        <?php if($perfume->gender ?? false): ?>
                            <div class="meta-item">
                                <span class="meta-label">Gender</span>
                                <span class="meta-value"><?php echo e($perfume->gender); ?></span>
                            </div>
                        <?php endif; ?>

                        <div class="meta-item">
                            <span class="meta-label">Availability</span>
                            <span class="meta-value">
                                <?php if(($perfume->stock ?? 0) > 0): ?>
                                    <i class="fas fa-check-circle" style="color: #2ecc71;"></i> In Stock (<?php echo e($perfume->stock); ?>)
                                <?php else: ?>
                                    <i class="fas fa-times-circle" style="color: #e74c3c;"></i> Out of Stock
                                <?php endif; ?>
                            </span>
                        </div>
                    </div>

                    <?php if(($perfume->stock ?? 0) > 0): ?>
                        <div class="product-actions">
                            <form action="<?php echo e(route('cart.add')); ?>" method="POST">
                                <?php echo csrf_field(); ?>
                                <input type="hidden" name="perfume_id" value="<?php echo e($perfume->id); ?>">
                                <div class="qty-selector">
                                    <button type="button" class="qty-minus">-</button>
                                    <input type="number" name="quantity" class="qty-input" value="1" min="1" max="<?php echo e($perfume->stock); ?>" readonly>
                                    <button type="button" class="qty-plus">+</button>
                                </div>
                                <button type="submit" class="btn btn-gold btn-lg" style="margin-top: 1rem;">
                                    <i class="fas fa-shopping-bag"></i> Add to Cart
                                </button>
                            </form>
                        </div>
                    <?php else: ?>
                        <div class="product-out-of-stock">
                            <button class="btn btn-outline btn-lg" disabled>Out of Stock</button>
                        </div>
                    <?php endif; ?>
                </div>
            </div>

            <div class="product-tabs" style="margin-top: 4rem;">
                <div class="tabs-nav">
                    <button class="tab-btn active" data-tab="description">About This Fragrance</button>
                    <button class="tab-btn" data-tab="notes">Fragrance Notes</button>
                </div>

                <div class="tabs-content" style="margin-top: 2rem;">
                    <div class="tab-panel active" id="tab-description">
                        <p><?php echo e($perfume->description ?? 'A captivating fragrance that embodies elegance and sophistication.'); ?></p>
                    </div>

                    <div class="tab-panel" id="tab-notes" style="display:none;">
                        <div class="notes-grid" style="display:grid;grid-template-columns:repeat(3,1fr);gap:2rem;">
                            <div class="note-group">
                                <h4>Top Notes</h4>
                                <p style="color: var(--gray);">Bergamot, Mandarin, Pink Pepper</p>
                            </div>
                            <div class="note-group">
                                <h4>Heart Notes</h4>
                                <p style="color: var(--gray);">Rose, Jasmine, Iris</p>
                            </div>
                            <div class="note-group">
                                <h4>Base Notes</h4>
                                <p style="color: var(--gray);">Musk, Amber, Sandalwood</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <?php if(isset($relatedPerfumes) && $relatedPerfumes->count() > 0): ?>
        <section class="section section-related">
            <div class="container">
                <?php if (isset($component)) { $__componentOriginal6a0a1523cc2edf33c83fe20a5d1f7f78 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal6a0a1523cc2edf33c83fe20a5d1f7f78 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.section-title','data' => ['title' => 'Complete Your Collection','subtitle' => 'You might also like']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('section-title'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['title' => 'Complete Your Collection','subtitle' => 'You might also like']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal6a0a1523cc2edf33c83fe20a5d1f7f78)): ?>
<?php $attributes = $__attributesOriginal6a0a1523cc2edf33c83fe20a5d1f7f78; ?>
<?php unset($__attributesOriginal6a0a1523cc2edf33c83fe20a5d1f7f78); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal6a0a1523cc2edf33c83fe20a5d1f7f78)): ?>
<?php $component = $__componentOriginal6a0a1523cc2edf33c83fe20a5d1f7f78; ?>
<?php unset($__componentOriginal6a0a1523cc2edf33c83fe20a5d1f7f78); ?>
<?php endif; ?>
                <div class="grid grid-3">
                    <?php $__currentLoopData = $relatedPerfumes; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $related): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <?php if (isset($component)) { $__componentOriginal3fd2897c1d6a149cdb97b41db9ff827a = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal3fd2897c1d6a149cdb97b41db9ff827a = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.product-card','data' => ['perfume' => $related]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('product-card'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['perfume' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($related)]); ?>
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
            </div>
        </section>
    <?php endif; ?>
<?php $__env->stopSection(); ?>

<?php $__env->startPush('scripts'); ?>
<script>
    $(document).ready(function () {
        $('.qty-plus').on('click', function () {
            var input = $(this).closest('.qty-selector').find('.qty-input');
            var val = parseInt(input.val());
            var max = parseInt(input.attr('max')) || 99;
            if (val < max) input.val(val + 1);
        });
        $('.qty-minus').on('click', function () {
            var input = $(this).closest('.qty-selector').find('.qty-input');
            var val = parseInt(input.val());
            if (val > 1) input.val(val - 1);
        });
        $('.tab-btn').on('click', function () {
            $('.tab-btn').removeClass('active');
            $(this).addClass('active');
            $('.tab-panel').hide().removeClass('active');
            var tab = $(this).data('tab');
            $('#tab-' + tab).show().addClass('active');
        });
    });
</script>
<?php $__env->stopPush(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp8\htdocs\DALAL\resources\views/product-details.blade.php ENDPATH**/ ?>