<?php $__env->startSection('title', 'Dalal23 - Luxury Perfumes'); ?>

<?php $__env->startSection('meta_description', 'Discover luxury perfumes at Dalal23. Premium fragrances for men, women, and unisex from world-renowned brands.'); ?>

<?php $__env->startSection('content'); ?>
    
    <section class="hero" id="hero">
        <div class="hero-overlay"></div>
        <div class="hero-bg" style="background-image: url('<?php echo e(asset('images/hero-bg.jpg')); ?>');"></div>
        <div class="hero-content">
            <div class="hero-animate">
                <span class="hero-subtitle">Luxury Fragrance House</span>
                <h1 class="hero-title">Discover Your Signature Scent</h1>
                <p class="hero-text">Explore our curated collection of the world's finest perfumes. Each bottle tells a story of elegance, passion, and timeless sophistication.</p>
                <div class="hero-buttons">
                    <a href="<?php echo e(route('shop')); ?>" class="btn btn-gold">Shop Collection</a>
                    <a href="<?php echo e(route('brands')); ?>" class="btn btn-outline">Explore Brands</a>
                </div>
            </div>
        </div>
        <div class="hero-scroll">
            <span>Scroll Down</span>
            <i class="fas fa-chevron-down"></i>
        </div>
    </section>

    
    <section class="stats-bar">
        <div class="stats-container">
            <div class="stat-item">
                <i class="fas fa-spray-can-sparkle"></i>
                <div class="stat-info">
                    <span class="stat-number">200+</span>
                    <span class="stat-label">Fragrances</span>
                </div>
            </div>
            <div class="stat-item">
                <i class="fas fa-tag"></i>
                <div class="stat-info">
                    <span class="stat-number">50+</span>
                    <span class="stat-label">Brands</span>
                </div>
            </div>
            <div class="stat-item">
                <i class="fas fa-heart"></i>
                <div class="stat-info">
                    <span class="stat-number">1000+</span>
                    <span class="stat-label">Happy Customers</span>
                </div>
            </div>
            <div class="stat-item">
                <i class="fas fa-truck"></i>
                <div class="stat-info">
                    <span class="stat-number">Free</span>
                    <span class="stat-label">Shipping</span>
                </div>
            </div>
        </div>
    </section>

    
    <section class="section section-categories">
        <div class="container">
            <?php if (isset($component)) { $__componentOriginal6a0a1523cc2edf33c83fe20a5d1f7f78 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal6a0a1523cc2edf33c83fe20a5d1f7f78 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.section-title','data' => ['title' => 'Categories','subtitle' => 'Explore our fragrance collections']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('section-title'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['title' => 'Categories','subtitle' => 'Explore our fragrance collections']); ?>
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

            <?php if(isset($categories) && $categories->count() > 0): ?>
                <div class="grid grid-categories">
                    <?php $__currentLoopData = $categories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $category): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <?php if (isset($component)) { $__componentOriginal77343b4405a3e8bf66a7a88cb0d29606 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal77343b4405a3e8bf66a7a88cb0d29606 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.category-card','data' => ['category' => $category]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('category-card'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['category' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($category)]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal77343b4405a3e8bf66a7a88cb0d29606)): ?>
<?php $attributes = $__attributesOriginal77343b4405a3e8bf66a7a88cb0d29606; ?>
<?php unset($__attributesOriginal77343b4405a3e8bf66a7a88cb0d29606); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal77343b4405a3e8bf66a7a88cb0d29606)): ?>
<?php $component = $__componentOriginal77343b4405a3e8bf66a7a88cb0d29606; ?>
<?php unset($__componentOriginal77343b4405a3e8bf66a7a88cb0d29606); ?>
<?php endif; ?>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </div>
            <?php else: ?>
                <div class="empty-state">
                    <i class="fas fa-folder-open"></i>
                    <p>No categories available yet.</p>
                </div>
            <?php endif; ?>
        </div>
    </section>

    
    <section class="section section-featured">
        <div class="container">
            <?php if (isset($component)) { $__componentOriginal6a0a1523cc2edf33c83fe20a5d1f7f78 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal6a0a1523cc2edf33c83fe20a5d1f7f78 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.section-title','data' => ['title' => 'Featured Fragrances','subtitle' => 'Curated just for you']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('section-title'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['title' => 'Featured Fragrances','subtitle' => 'Curated just for you']); ?>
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

            <?php if(isset($featuredPerfumes) && $featuredPerfumes->count() > 0): ?>
                <div class="grid grid-products">
                    <?php $__currentLoopData = $featuredPerfumes; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $perfume): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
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
                <div class="section-footer">
                    <a href="<?php echo e(route('shop')); ?>" class="btn btn-gold">View All Fragrances</a>
                </div>
            <?php else: ?>
                <div class="empty-state">
                    <i class="fas fa-spray-can"></i>
                    <p>No featured fragrances available yet.</p>
                </div>
            <?php endif; ?>
        </div>
    </section>

    
    <section class="section section-brands">
        <div class="container">
            <?php if (isset($component)) { $__componentOriginal6a0a1523cc2edf33c83fe20a5d1f7f78 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal6a0a1523cc2edf33c83fe20a5d1f7f78 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.section-title','data' => ['title' => 'Our Brands','subtitle' => 'World-renowned fragrance houses']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('section-title'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['title' => 'Our Brands','subtitle' => 'World-renowned fragrance houses']); ?>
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
                <div class="section-footer">
                    <a href="<?php echo e(route('brands')); ?>" class="btn btn-outline">Explore All Brands</a>
                </div>
            <?php else: ?>
                <div class="empty-state">
                    <i class="fas fa-tag"></i>
                    <p>No brands available yet.</p>
                </div>
            <?php endif; ?>
        </div>
    </section>

    
    <section class="section section-new-arrivals">
        <div class="container">
            <?php if (isset($component)) { $__componentOriginal6a0a1523cc2edf33c83fe20a5d1f7f78 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal6a0a1523cc2edf33c83fe20a5d1f7f78 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.section-title','data' => ['title' => 'New Arrivals','subtitle' => 'The latest additions to our collection']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('section-title'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['title' => 'New Arrivals','subtitle' => 'The latest additions to our collection']); ?>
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

            <?php if(isset($newArrivals) && $newArrivals->count() > 0): ?>
                <div class="grid grid-products">
                    <?php $__currentLoopData = $newArrivals; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $perfume): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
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
            <?php else: ?>
                <div class="empty-state">
                    <i class="fas fa-clock"></i>
                    <p>No new arrivals yet. Check back soon!</p>
                </div>
            <?php endif; ?>
        </div>
    </section>

    
    <section class="section section-newsletter">
        <div class="container">
            <div class="newsletter-wrapper">
                <div class="newsletter-content">
                    <span class="newsletter-subtitle">Stay Informed</span>
                    <h2 class="newsletter-title">Join Our Fragrance Community</h2>
                    <p class="newsletter-text">Subscribe to receive exclusive offers, new arrivals, and fragrance insights delivered to your inbox.</p>
                    <form class="newsletter-form" method="POST" action="#">
                        <?php echo csrf_field(); ?>
                        <div class="newsletter-input-group">
                            <input type="email" name="email" class="newsletter-input" placeholder="Your email address" required>
                            <button type="submit" class="btn btn-gold newsletter-btn">Subscribe</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </section>
<?php $__env->stopSection(); ?>

<?php $__env->startPush('scripts'); ?>
    <script>
        $(document).ready(function () {
            var hero = $('#hero');
            var heroContent = hero.find('.hero-animate');

            setTimeout(function () {
                heroContent.addClass('visible');
            }, 300);

            $(window).on('scroll', function () {
                var scroll = $(this).scrollTop();
                var heroBg = hero.find('.hero-bg');
                heroBg.css('transform', 'translateY(' + scroll * 0.4 + 'px)');
            });

            $('.hero-scroll').on('click', function () {
                $('html, body').animate({
                    scrollTop: $('.stats-bar').offset().top - 80
                }, 800);
            });
        });
    </script>
<?php $__env->stopPush(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp8\htdocs\DALAL\resources\views/home.blade.php ENDPATH**/ ?>