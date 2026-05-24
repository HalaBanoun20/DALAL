<nav class="navbar" id="navbar">
    <div class="navbar-container">
        <button class="navbar-hamburger" id="navbarHamburger" aria-label="Toggle menu">
            <span></span><span></span><span></span>
        </button>

        <a href="<?php echo e(route('home')); ?>" class="navbar-logo">Dalal<span>23</span></a>

        <ul class="navbar-links" id="navbarLinks">
            <li><a href="<?php echo e(route('home')); ?>" class="<?php echo e(request()->routeIs('home') ? 'active' : ''); ?>">Home</a></li>
            <li><a href="<?php echo e(route('shop')); ?>" class="<?php echo e(request()->routeIs('shop') ? 'active' : ''); ?>">Shop</a></li>
            <li><a href="<?php echo e(route('brands')); ?>" class="<?php echo e(request()->routeIs('brands.*') ? 'active' : ''); ?>">Brands</a></li>
            <li><a href="<?php echo e(route('about')); ?>" class="<?php echo e(request()->routeIs('about') ? 'active' : ''); ?>">About</a></li>
            <li><a href="<?php echo e(route('contact')); ?>" class="<?php echo e(request()->routeIs('contact') ? 'active' : ''); ?>">Contact</a></li>
        </ul>

        <div class="navbar-actions">
            <button class="navbar-action" id="searchToggle" aria-label="Search">
                <i class="fas fa-search"></i>
            </button>

            <?php if(auth()->guard()->check()): ?>
                <a href="<?php echo e(route('cart')); ?>" class="navbar-action cart-icon" aria-label="Cart">
                    <i class="fas fa-shopping-bag"></i>
                    <?php if(auth()->user()->cart()->count() > 0): ?>
                        <span class="cart-badge"><?php echo e(auth()->user()->cart()->count()); ?></span>
                    <?php endif; ?>
                </a>
                <div class="navbar-user">
                    <button class="navbar-action user-toggle" id="userToggle" aria-label="User menu">
                        <i class="fas fa-user"></i>
                    </button>
                    <div class="user-dropdown" id="userDropdown">
                        <a href="<?php echo e(route('cart')); ?>"><i class="fas fa-shopping-bag"></i> My Cart</a>
                        <hr>
                        <a href="<?php echo e(route('logout')); ?>" onclick="event.preventDefault(); document.getElementById('logout-form-nav').submit();">
                            <i class="fas fa-sign-out-alt"></i> Logout
                        </a>
                        <form id="logout-form-nav" action="<?php echo e(route('logout')); ?>" method="POST" style="display:none"><?php echo csrf_field(); ?></form>
                    </div>
                </div>
            <?php else: ?>
                <a href="<?php echo e(route('login')); ?>" class="navbar-action" aria-label="Login">
                    <i class="fas fa-user"></i>
                </a>
                <a href="<?php echo e(route('register')); ?>" class="navbar-btn">Sign In</a>
            <?php endif; ?>
        </div>
    </div>

    <div class="search-overlay" id="searchOverlay">
        <div class="search-overlay-content">
            <button class="search-close" id="searchClose"><i class="fas fa-times"></i></button>
            <form action="<?php echo e(route('shop')); ?>" method="GET" class="search-form">
                <input type="text" name="search" placeholder="Search luxury perfumes..." autocomplete="off">
                <button type="submit"><i class="fas fa-search"></i></button>
            </form>
        </div>
    </div>

    <div class="mobile-overlay" id="mobileOverlay">
        <div class="mobile-overlay-header">
            <a href="<?php echo e(route('home')); ?>" class="mobile-logo">Dalal<span>23</span></a>
            <button class="mobile-close" id="mobileClose"><i class="fas fa-times"></i></button>
        </div>
        <ul class="mobile-links">
            <li style="--i:0"><a href="<?php echo e(route('home')); ?>" class="<?php echo e(request()->routeIs('home') ? 'active' : ''); ?>">Home</a></li>
            <li style="--i:1"><a href="<?php echo e(route('shop')); ?>" class="<?php echo e(request()->routeIs('shop') ? 'active' : ''); ?>">Shop</a></li>
            <li style="--i:2"><a href="<?php echo e(route('brands')); ?>" class="<?php echo e(request()->routeIs('brands.*') ? 'active' : ''); ?>">Brands</a></li>
            <li style="--i:3"><a href="<?php echo e(route('about')); ?>" class="<?php echo e(request()->routeIs('about') ? 'active' : ''); ?>">About</a></li>
            <li style="--i:4"><a href="<?php echo e(route('contact')); ?>" class="<?php echo e(request()->routeIs('contact') ? 'active' : ''); ?>">Contact</a></li>
        </ul>
        <div class="mobile-auth" style="--i:5">
            <?php if(auth()->guard()->check()): ?>
                <a href="<?php echo e(route('cart')); ?>" class="mobile-auth-btn"><i class="fas fa-shopping-bag"></i> My Cart</a>
                <a href="<?php echo e(route('logout')); ?>" class="mobile-auth-btn" onclick="event.preventDefault(); document.getElementById('logout-form-mobile').submit();">
                    <i class="fas fa-sign-out-alt"></i> Logout
                </a>
                <form id="logout-form-mobile" action="<?php echo e(route('logout')); ?>" method="POST" style="display:none"><?php echo csrf_field(); ?></form>
            <?php else: ?>
                <a href="<?php echo e(route('login')); ?>" class="mobile-auth-btn"><i class="fas fa-sign-in-alt"></i> Login</a>
                <a href="<?php echo e(route('register')); ?>" class="mobile-auth-btn mobile-auth-btn-primary"><i class="fas fa-user-plus"></i> Register</a>
            <?php endif; ?>
        </div>
        <div class="mobile-social">
            <a href="#" aria-label="Instagram"><i class="fab fa-instagram"></i></a>
            <a href="#" aria-label="Facebook"><i class="fab fa-facebook-f"></i></a>
            <a href="#" aria-label="Twitter"><i class="fab fa-twitter"></i></a>
            <a href="#" aria-label="Pinterest"><i class="fab fa-pinterest-p"></i></a>
        </div>
    </div>
</nav>
<?php /**PATH C:\xampp8\htdocs\DALAL\resources\views/components/navbar.blade.php ENDPATH**/ ?>