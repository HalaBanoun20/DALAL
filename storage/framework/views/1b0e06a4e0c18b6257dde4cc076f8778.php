<?php $__env->startSection('title', 'About Us - Dalal23'); ?>

<?php $__env->startSection('meta_description', 'Learn about Dalal23, our passion for luxury fragrances, our mission, and our story.'); ?>

<?php $__env->startSection('content'); ?>
    
    <section class="page-header page-header--about">
        <div class="page-header-bg" style="background-image: url('<?php echo e(asset('images/about-hero-bg.jpg')); ?>');"></div>
        <div class="page-header-overlay"></div>
        <div class="page-header-content">
            <span class="page-header-subtitle">Since 2023</span>
            <h1 class="page-header-title">Our Story</h1>
            <p class="page-header-text">A journey through the world of luxury fragrances, where every scent tells a story.</p>
        </div>
    </section>

    
    <section class="section section-about">
        <div class="container">
            <div class="about-intro">
                <div class="about-intro-content">
                    <span class="about-tag">Who We Are</span>
                    <h2 class="about-heading">Passionate About <span class="text-gold">Luxury Fragrances</span></h2>
                    <div class="about-divider">
                        <span></span><i class="fas fa-spa"></i><span></span>
                    </div>
                    <div class="about-text">
                        <p>Dalal23 was born from a deep appreciation for the art of perfumery. We believe that a fragrance is more than just a scent—it is an expression of identity, a memory captured in a bottle, and a journey of self-discovery.</p>
                        <p>Our curated collection brings together the world's most prestigious fragrance houses alongside emerging artisanal brands, each selected for their exceptional craftsmanship, quality ingredients, and unique olfactory stories.</p>
                        <p>Whether you are drawn to the bold sophistication of woody orientals, the fresh elegance of citrus florals, or the enigmatic allure of amber gourmands, Dalal23 offers a carefully curated selection to help you discover the scent that truly speaks to you.</p>
                    </div>
                </div>
                <div class="about-intro-image">
                    <img src="<?php echo e(asset('images/about-perfume.jpg')); ?>" alt="Luxury perfume collection" loading="lazy">
                    <div class="about-image-frame"></div>
                </div>
            </div>
        </div>
    </section>

    
    <section class="section section-mission">
        <div class="container">
            <div class="mission-grid">
                <div class="mission-card">
                    <div class="mission-icon">
                        <i class="fas fa-bullseye"></i>
                    </div>
                    <h3 class="mission-title">Our Mission</h3>
                    <p class="mission-text">To democratize luxury fragrances by making world-class perfumes accessible to all who appreciate fine craftsmanship. We strive to educate and inspire through scent, building a community of fragrance enthusiasts.</p>
                </div>
                <div class="mission-card">
                    <div class="mission-icon">
                        <i class="fas fa-eye"></i>
                    </div>
                    <h3 class="mission-title">Our Vision</h3>
                    <p class="mission-text">To be the premier destination for luxury fragrances in the region, recognized for our exceptional curation, authentic products, and unwavering commitment to customer satisfaction and fragrance education.</p>
                </div>
                <div class="mission-card">
                    <div class="mission-icon">
                        <i class="fas fa-gem"></i>
                    </div>
                    <h3 class="mission-title">Our Promise</h3>
                    <p class="mission-text">Every product on Dalal23 is 100% authentic. We source directly from manufacturers and authorized distributors, ensuring that every bottle you receive is genuine and of the highest quality.</p>
                </div>
            </div>
        </div>
    </section>

    
    <section class="section section-values">
        <div class="container">
            <?php if (isset($component)) { $__componentOriginal6a0a1523cc2edf33c83fe20a5d1f7f78 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal6a0a1523cc2edf33c83fe20a5d1f7f78 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.section-title','data' => ['title' => 'What We Stand For','subtitle' => 'Our core values']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('section-title'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['title' => 'What We Stand For','subtitle' => 'Our core values']); ?>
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

            <div class="values-grid">
                <div class="value-item">
                    <div class="value-icon">
                        <i class="fas fa-hand-holding-heart"></i>
                    </div>
                    <h4 class="value-title">Authenticity</h4>
                    <p class="value-text">We guarantee every product is genuine. No replicas, no compromises.</p>
                </div>
                <div class="value-item">
                    <div class="value-icon">
                        <i class="fas fa-star"></i>
                    </div>
                    <h4 class="value-title">Excellence</h4>
                    <p class="value-text">We curate only the finest fragrances from the most respected houses.</p>
                </div>
                <div class="value-item">
                    <div class="value-icon">
                        <i class="fas fa-users"></i>
                    </div>
                    <h4 class="value-title">Community</h4>
                    <p class="value-text">We foster a community where fragrance lovers connect and share.</p>
                </div>
                <class class="value-item">
                    <div class="value-icon">
                        <i class="fas fa-leaf"></i>
                    </div>
                    <h4 class="value-title">Sustainability</h4>
                    <p class="value-text">We are committed to sustainable practices and responsible sourcing.</p>
                </div>
            </div>
        </div>
    </section>

    
    <section class="section section-quote">
        <div class="quote-bg" style="background-image: url('<?php echo e(asset('images/quote-bg.jpg')); ?>');"></div>
        <div class="quote-overlay"></div>
        <div class="container">
            <div class="quote-content">
                <i class="fas fa-quote-left quote-mark"></i>
                <blockquote class="quote-text">
                    "Perfume is the art that makes memory speak. A fragrance has the power to transport us across time and space, evoking emotions we thought were forgotten."
                </blockquote>
                <span class="quote-author">— The Art of Fragrance</span>
            </div>
        </div>
    </section>

    
    <section class="section section-team">
        <div class="container">
            <?php if (isset($component)) { $__componentOriginal6a0a1523cc2edf33c83fe20a5d1f7f78 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal6a0a1523cc2edf33c83fe20a5d1f7f78 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.section-title','data' => ['title' => 'Meet Our Team','subtitle' => 'The people behind Dalal23']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('section-title'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['title' => 'Meet Our Team','subtitle' => 'The people behind Dalal23']); ?>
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

            <div class="team-grid">
                <div class="team-card">
                    <div class="team-card-image">
                        <img src="<?php echo e(asset('images/team-1.jpg')); ?>" alt="Founder" loading="lazy">
                    </div>
                    <h4 class="team-card-name">Layla Alami</h4>
                    <span class="team-card-role">Founder & CEO</span>
                </div>
                <div class="team-card">
                    <div class="team-card-image">
                        <img src="<?php echo e(asset('images/team-2.jpg')); ?>" alt="Creative Director" loading="lazy">
                    </div>
                    <h4 class="team-card-name">Omar Benali</h4>
                    <span class="team-card-role">Creative Director</span>
                </div>
                <div class="team-card">
                    <div class="team-card-image">
                        <img src="<?php echo e(asset('images/team-3.jpg')); ?>" alt="Perfume Curator" loading="lazy">
                    </div>
                    <h4 class="team-card-name">Nadia Cherif</h4>
                    <span class="team-card-role">Master Perfumer</span>
                </div>
            </div>
        </div>
    </section>
<?php $__env->stopSection(); ?>

<?php $__env->startPush('scripts'); ?>
    <script>
        $(document).ready(function () {
            $(window).on('scroll', function () {
                var scrollTop = $(this).scrollTop();
                $('.quote-bg').each(function () {
                    var speed = 0.3;
                    var offset = $(this).parent().offset().top;
                    var yPos = (scrollTop - offset) * speed;
                    $(this).css('background-position', '50% ' + (50 + yPos * 0.1) + '%');
                });
            });

            var waypoints = $('.mission-card, .value-item, .team-card');
            if (waypoints.length) {
                $(window).on('scroll', function () {
                    waypoints.each(function () {
                        var elementTop = $(this).offset().top;
                        var viewportBottom = $(window).scrollTop() + $(window).height();
                        if (elementTop < viewportBottom - 80) {
                            $(this).addClass('visible');
                        }
                    });
                });
                $(window).trigger('scroll');
            }
        });
    </script>
<?php $__env->stopPush(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp8\htdocs\DALAL\resources\views/about.blade.php ENDPATH**/ ?>