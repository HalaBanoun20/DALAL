/**
 * Dalal23 - Luxury Perfumes Frontend JavaScript
 */
document.addEventListener('DOMContentLoaded', function () {
    // ===== NAVBAR SCROLL EFFECT =====
    var navbar = document.getElementById('navbar');
    if (navbar) {
        window.addEventListener('scroll', function () {
            if (window.scrollY > 50) {
                navbar.classList.add('scrolled');
            } else {
                navbar.classList.remove('scrolled');
            }
        });
    }

    // ===== MOBILE MENU =====
    var hamburger = document.getElementById('navbarHamburger');
    var mobileOverlay = document.getElementById('mobileOverlay');
    var mobileClose = document.getElementById('mobileClose');

    if (hamburger && mobileOverlay) {
        hamburger.addEventListener('click', function () {
            mobileOverlay.classList.add('active');
            document.body.style.overflow = 'hidden';
        });
    }
    if (mobileClose && mobileOverlay) {
        mobileClose.addEventListener('click', function () {
            mobileOverlay.classList.remove('active');
            document.body.style.overflow = '';
        });
    }
    // Close mobile overlay on link click
    if (mobileOverlay) {
        mobileOverlay.querySelectorAll('.mobile-links a').forEach(function (link) {
            link.addEventListener('click', function () {
                mobileOverlay.classList.remove('active');
                document.body.style.overflow = '';
            });
        });
    }

    // ===== SEARCH OVERLAY =====
    var searchToggle = document.getElementById('searchToggle');
    var searchOverlay = document.getElementById('searchOverlay');
    var searchClose = document.getElementById('searchClose');

    function openSearch() {
        if (searchOverlay) {
            searchOverlay.classList.add('active');
            setTimeout(function () {
                var input = searchOverlay.querySelector('input');
                if (input) input.focus();
            }, 300);
        }
    }

    function closeSearch() {
        if (searchOverlay) {
            searchOverlay.classList.remove('active');
        }
    }

    if (searchToggle && searchOverlay) {
        searchToggle.addEventListener('click', openSearch);
    }
    if (searchClose) {
        searchClose.addEventListener('click', closeSearch);
    }
    if (searchOverlay) {
        searchOverlay.addEventListener('click', function (e) {
            if (e.target === this) closeSearch();
        });
        document.addEventListener('keydown', function (e) {
            if (e.key === 'Escape') closeSearch();
        });
    }

    // ===== USER DROPDOWN =====
    var userToggle = document.getElementById('userToggle');
    var userDropdown = document.getElementById('userDropdown');

    if (userToggle && userDropdown) {
        userToggle.addEventListener('click', function (e) {
            e.stopPropagation();
            userDropdown.classList.toggle('show');
        });
        document.addEventListener('click', function () {
            userDropdown.classList.remove('show');
        });
        userDropdown.addEventListener('click', function (e) {
            e.stopPropagation();
        });
    }

    // ===== QUANTITY SELECTORS =====
    document.querySelectorAll('.quantity-selector').forEach(function (selector) {
        var minus = selector.querySelector('.qty-minus');
        var plus = selector.querySelector('.qty-plus');
        var input = selector.querySelector('.qty-input');

        if (minus && plus && input) {
            var max = parseInt(input.getAttribute('max')) || 99;

            minus.addEventListener('click', function () {
                var val = parseInt(input.value) || 1;
                if (val > 1) input.value = val - 1;
            });

            plus.addEventListener('click', function () {
                var val = parseInt(input.value) || 1;
                if (val < max) input.value = val + 1;
            });
        }
    });

    // ===== SMOOTH SCROLL FOR ANCHOR LINKS =====
    document.querySelectorAll('a[href^="#"]').forEach(function (anchor) {
        anchor.addEventListener('click', function (e) {
            var href = this.getAttribute('href');
            if (href && href !== '#') {
                var target = document.querySelector(href);
                if (target) {
                    e.preventDefault();
                    target.scrollIntoView({ behavior: 'smooth', block: 'start' });
                }
            }
        });
    });

    // ===== FADE-IN ON SCROLL =====
    var observerOptions = { threshold: 0.1, rootMargin: '0px 0px -50px 0px' };
    var observer = new IntersectionObserver(function (entries) {
        entries.forEach(function (entry) {
            if (entry.isIntersecting) {
                entry.target.style.opacity = '1';
                entry.target.style.transform = 'translateY(0)';
                observer.unobserve(entry.target);
            }
        });
    }, observerOptions);

    document.querySelectorAll('.fade-in-section').forEach(function (el) {
        el.style.opacity = '0';
        el.style.transform = 'translateY(20px)';
        el.style.transition = 'all 0.6s ease';
        observer.observe(el);
    });

    // ===== ALERT AUTO DISMISS =====
    document.querySelectorAll('.alert').forEach(function (alert) {
        setTimeout(function () {
            alert.style.opacity = '0';
            setTimeout(function () {
                if (alert.parentNode) alert.remove();
            }, 500);
        }, 5000);
    });

    // ===== ACTIVE NAV LINK =====
    var currentPath = window.location.pathname;
    document.querySelectorAll('.navbar-links a').forEach(function (link) {
        if (link.getAttribute('href') === currentPath) {
            link.classList.add('active');
        }
    });

    // ===== PRODUCT TABS (if not handled by jQuery in view) =====
    document.querySelectorAll('.tab-btn').forEach(function (btn) {
        btn.addEventListener('click', function () {
            var tabId = this.getAttribute('data-tab');
            document.querySelectorAll('.tab-btn').forEach(function (b) { b.classList.remove('active'); });
            this.classList.add('active');
            document.querySelectorAll('.tab-panel').forEach(function (p) { p.classList.remove('active'); });
            var panel = document.getElementById('tab-' + tabId);
            if (panel) panel.classList.add('active');
        });
    });

    // ===== SHOP SIDEBAR TOGGLE =====
    var filterToggle = document.getElementById('filterToggle');
    var shopSidebar = document.getElementById('shopSidebar');
    var sidebarClose = document.getElementById('sidebarClose');

    if (filterToggle && shopSidebar) {
        filterToggle.addEventListener('click', function () {
            shopSidebar.classList.toggle('active');
            document.body.classList.toggle('sidebar-open');
        });
    }
    if (sidebarClose && shopSidebar) {
        sidebarClose.addEventListener('click', function () {
            shopSidebar.classList.remove('active');
            document.body.classList.remove('sidebar-open');
        });
    }

    // ===== SHOP VIEW TOGGLE =====
    document.querySelectorAll('.view-btn').forEach(function (btn) {
        btn.addEventListener('click', function () {
            document.querySelectorAll('.view-btn').forEach(function (b) { b.classList.remove('active'); });
            this.classList.add('active');
            var grid = document.getElementById('productsGrid');
            if (grid) {
                if (this.getAttribute('data-view') === 'list') {
                    grid.classList.add('grid-list');
                } else {
                    grid.classList.remove('grid-list');
                }
            }
        });
    });

    // ===== FILTER CHECKBOX CUSTOMIZATION (browser compatibility) =====
    document.querySelectorAll('.filter-checkbox input[type="checkbox"]').forEach(function (cb) {
        cb.addEventListener('change', function () {
            var form = this.closest('form');
            if (form) {
                clearTimeout(window._filterTimeout);
                window._filterTimeout = setTimeout(function () {
                    form.submit();
                }, 800);
            }
        });
    });

    // ===== GENDER FILTER BUTTONS =====
    document.querySelectorAll('.filter-btn').forEach(function (btn) {
        btn.addEventListener('click', function () {
            document.querySelectorAll('.filter-btn').forEach(function (b) { b.classList.remove('active'); });
            this.classList.add('active');
            var genderInput = document.getElementById('genderInput');
            if (genderInput) {
                genderInput.value = this.getAttribute('data-value') || '';
            }
            var form = this.closest('form');
            if (form) {
                clearTimeout(window._filterTimeout);
                window._filterTimeout = setTimeout(function () {
                    form.submit();
                }, 800);
            }
        });
    });
});
