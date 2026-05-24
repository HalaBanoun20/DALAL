<?php $__env->startSection('title', 'Our Collection - Dalal23'); ?>

<?php $__env->startSection('meta_description', 'Browse our curated collection of luxury perfumes. Filter by brand, category, gender, and price to find your perfect fragrance.'); ?>

<?php $__env->startSection('content'); ?>
    
    <section class="page-header">
        <div class="page-header-bg" style="background-image: url('<?php echo e(asset('images/shop-header-bg.jpg')); ?>');"></div>
        <div class="page-header-overlay"></div>
        <div class="page-header-content">
            <h1 class="page-header-title">Our Collection</h1>
            <nav class="breadcrumbs" aria-label="Breadcrumb">
                <ol class="breadcrumbs-list">
                    <li><a href="<?php echo e(route('home')); ?>">Home</a></li>
                    <li><span aria-current="page">Shop</span></li>
                </ol>
            </nav>
        </div>
    </section>

    
    <section class="section section-shop">
        <div class="container">
            <div class="shop-layout">
                
                <aside class="shop-sidebar" id="shopSidebar">
                    <div class="sidebar-header">
                        <h3 class="sidebar-title">Filters</h3>
                        <button class="sidebar-close" id="sidebarClose"><i class="fas fa-times"></i></button>
                    </div>

                    <form action="<?php echo e(route('shop')); ?>" method="GET" class="sidebar-form" id="filterForm">
                        
                        <div class="filter-group">
                            <label class="filter-label">Search</label>
                            <div class="filter-search">
                                <i class="fas fa-search"></i>
                                <input type="text" name="search" class="filter-input" placeholder="Search perfumes..." value="<?php echo e(request('search')); ?>">
                            </div>
                        </div>

                        
                        <div class="filter-group">
                            <label class="filter-label">Categories</label>
                            <div class="filter-options">
                                <?php if(isset($categories) && $categories->count() > 0): ?>
                                    <?php $__currentLoopData = $categories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $cat): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                        <label class="filter-checkbox">
                                            <input type="checkbox" name="categories[]" value="<?php echo e($cat->slug ?? $cat->id); ?>"
                                                <?php echo e(in_array(($cat->slug ?? $cat->id), (array) request('categories', [])) ? 'checked' : ''); ?>>
                                            <span class="checkmark"></span>
                                            <span class="filter-option-text"><?php echo e($cat->name); ?></span>
                                        </label>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                <?php else: ?>
                                    <p class="filter-empty">No categories available</p>
                                <?php endif; ?>
                            </div>
                        </div>

                        
                        <div class="filter-group">
                            <label class="filter-label">Brands</label>
                            <div class="filter-options">
                                <?php if(isset($brandsList) && $brandsList->count() > 0): ?>
                                    <?php $__currentLoopData = $brandsList; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $brand): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                        <label class="filter-checkbox">
                                            <input type="checkbox" name="brands[]" value="<?php echo e($brand->slug ?? $brand->id); ?>"
                                                <?php echo e(in_array(($brand->slug ?? $brand->id), (array) request('brands', [])) ? 'checked' : ''); ?>>
                                            <span class="checkmark"></span>
                                            <span class="filter-option-text"><?php echo e($brand->name); ?></span>
                                        </label>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                <?php else: ?>
                                    <p class="filter-empty">No brands available</p>
                                <?php endif; ?>
                            </div>
                        </div>

                        
                        <div class="filter-group">
                            <label class="filter-label">Gender</label>
                            <div class="filter-buttons">
                                <button type="button" class="filter-btn <?php echo e(!request('gender') || request('gender') === '' ? 'active' : ''); ?>" data-value="">All</button>
                                <button type="button" class="filter-btn <?php echo e(request('gender') === 'Men' ? 'active' : ''); ?>" data-value="Men">Men</button>
                                <button type="button" class="filter-btn <?php echo e(request('gender') === 'Women' ? 'active' : ''); ?>" data-value="Women">Women</button>
                                <button type="button" class="filter-btn <?php echo e(request('gender') === 'Unisex' ? 'active' : ''); ?>" data-value="Unisex">Unisex</button>
                            </div>
                            <input type="hidden" name="gender" id="genderInput" value="<?php echo e(request('gender')); ?>">
                        </div>

                        
                        <div class="filter-group">
                            <label class="filter-label">Price Range</label>
                            <div class="filter-price">
                                <div class="price-inputs">
                                    <div class="price-field">
                                        <label for="minPrice">Min</label>
                                        <input type="number" name="min_price" id="minPrice" class="filter-input" placeholder="0" value="<?php echo e(request('min_price')); ?>" min="0">
                                    </div>
                                    <span class="price-separator">—</span>
                                    <div class="price-field">
                                        <label for="maxPrice">Max</label>
                                        <input type="number" name="max_price" id="maxPrice" class="filter-input" placeholder="9999" value="<?php echo e(request('max_price')); ?>" min="0">
                                    </div>
                                </div>
                            </div>
                        </div>

                        
                        <div class="filter-group">
                            <label class="filter-label">Sort By</label>
                            <select name="sort" class="filter-select">
                                <option value="newest" <?php echo e(request('sort', 'newest') === 'newest' ? 'selected' : ''); ?>>Newest</option>
                                <option value="price_asc" <?php echo e(request('sort') === 'price_asc' ? 'selected' : ''); ?>>Price: Low to High</option>
                                <option value="price_desc" <?php echo e(request('sort') === 'price_desc' ? 'selected' : ''); ?>>Price: High to Low</option>
                                <option value="name_asc" <?php echo e(request('sort') === 'name_asc' ? 'selected' : ''); ?>>Name: A to Z</option>
                            </select>
                        </div>

                        <div class="filter-actions">
                            <button type="submit" class="btn btn-gold btn-sm">Apply Filters</button>
                            <a href="<?php echo e(route('shop')); ?>" class="btn btn-outline btn-sm">Reset</a>
                        </div>
                    </form>
                </aside>

                
                <div class="shop-main">
                    <div class="shop-toolbar">
                        <button class="btn btn-outline btn-sm filter-toggle" id="filterToggle">
                            <i class="fas fa-sliders-h"></i> Filters
                        </button>
                        <div class="shop-toolbar-info">
                            <?php if(isset($perfumes) && $perfumes->count() > 0): ?>
                                <span class="shop-results">
                                    Showing <?php echo e($perfumes->firstItem()); ?> to <?php echo e($perfumes->lastItem()); ?> of <?php echo e($perfumes->total()); ?> results
                                </span>
                            <?php endif; ?>
                        </div>
                        <div class="shop-view-options">
                            <button class="view-btn active" data-view="grid"><i class="fas fa-th"></i></button>
                            <button class="view-btn" data-view="list"><i class="fas fa-list"></i></button>
                        </div>
                    </div>

                    <div class="shop-products">
                        <?php if(isset($perfumes) && $perfumes->count() > 0): ?>
                            <div class="grid grid-products" id="productsGrid">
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

                            <div class="pagination-wrapper">
                                <?php echo e($perfumes->appends(request()->except('page'))->links('vendor.pagination.bootstrap-5')); ?>

                            </div>
                        <?php else: ?>
                            <div class="empty-state">
                                <i class="fas fa-search"></i>
                                <h3>No perfumes found</h3>
                                <p>Try adjusting your filters or browse our full collection.</p>
                                <a href="<?php echo e(route('shop')); ?>" class="btn btn-gold">Clear All Filters</a>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </section>
<?php $__env->stopSection(); ?>

<?php $__env->startPush('scripts'); ?>
    <script>
        $(document).ready(function () {
            $('#filterToggle').on('click', function () {
                $('#shopSidebar').toggleClass('active');
                $('body').toggleClass('sidebar-open');
            });

            $('#sidebarClose').on('click', function () {
                $('#shopSidebar').removeClass('active');
                $('body').removeClass('sidebar-open');
            });

            $('.filter-btn').on('click', function () {
                $('.filter-btn').removeClass('active');
                $(this).addClass('active');
                $('#genderInput').val($(this).data('value'));
            });

            $('.view-btn').on('click', function () {
                $('.view-btn').removeClass('active');
                $(this).addClass('active');
                if ($(this).data('view') === 'list') {
                    $('#productsGrid').addClass('grid-list');
                } else {
                    $('#productsGrid').removeClass('grid-list');
                }
            });

            var filterForm = $('#filterForm');
            var timeout = null;

            $('.filter-checkbox input, .filter-select, .filter-input').on('change', function () {
                clearTimeout(timeout);
                timeout = setTimeout(function () {
                    filterForm.submit();
                }, 800);
            });

            $('#minPrice, #maxPrice').on('keyup', function (e) {
                if (e.keyCode === 13) {
                    filterForm.submit();
                }
            });
        });
    </script>
<?php $__env->stopPush(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp8\htdocs\DALAL\resources\views/shop.blade.php ENDPATH**/ ?>