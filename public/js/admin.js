/**
 * Dalal23 - Admin Panel JavaScript
 */
document.addEventListener('DOMContentLoaded', function () {
    // ===== SIDEBAR TOGGLE =====
    var sidebarToggle = document.getElementById('sidebarToggle');
    var headerToggle = document.getElementById('headerToggle');
    var sidebar = document.getElementById('adminSidebar');

    if (sidebarToggle && sidebar) {
        sidebarToggle.addEventListener('click', function () {
            sidebar.classList.remove('active');
        });
    }

    if (headerToggle && sidebar) {
        headerToggle.addEventListener('click', function () {
            sidebar.classList.toggle('active');
        });
    }

    // Close sidebar when clicking outside on mobile
    document.addEventListener('click', function (e) {
        if (sidebar && sidebar.classList.contains('active')) {
            if (!sidebar.contains(e.target) && e.target !== headerToggle && !headerToggle.contains(e.target)) {
                sidebar.classList.remove('active');
            }
        }
    });

    // ===== IMAGE PREVIEW =====
    document.querySelectorAll('input[type="file"]').forEach(function (input) {
        input.addEventListener('change', function () {
            var formGroup = this.closest('.form-group') || this.closest('.mb-3');
            if (!formGroup) formGroup = this.parentElement;
            var preview = formGroup ? formGroup.querySelector('.image-preview') : null;
            if (!preview) {
                preview = this.nextElementSibling;
            }
            if (preview && preview.tagName === 'IMG' && this.files && this.files[0]) {
                var reader = new FileReader();
                reader.onload = function (e) {
                    preview.src = e.target.result;
                    preview.style.display = 'block';
                };
                reader.readAsDataURL(this.files[0]);
            }
        });
    });

    // ===== CONFIRM DELETE =====
    document.querySelectorAll('.btn-danger').forEach(function (btn) {
        btn.addEventListener('click', function (e) {
            var form = this.closest('form');
            if (form) {
                var confirmed = confirm('Are you sure you want to delete this item? This action cannot be undone.');
                if (!confirmed) {
                    e.preventDefault();
                }
            }
        });
    });

    // Also handle inline onsubmit confirm (for forms with onsubmit attribute)
    document.querySelectorAll('form[onsubmit]').forEach(function (form) {
        var originalSubmit = form.onsubmit;
        form.onsubmit = function (e) {
            if (typeof originalSubmit === 'function') {
                return originalSubmit.call(form, e);
            }
        };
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

    // ===== NAV ACTIVE STATE =====
    var currentPath = window.location.pathname;
    document.querySelectorAll('.nav-item').forEach(function (item) {
        var href = item.getAttribute('href');
        if (href && href !== '#') {
            if (currentPath === href || currentPath.startsWith(href + '/') || currentPath.startsWith(href + '?')) {
                item.classList.add('active');
            }
        }
    });

    // ===== TABLE ROW LINK (clickable rows) =====
    document.querySelectorAll('.table tbody tr[data-href]').forEach(function (row) {
        row.addEventListener('click', function () {
            var href = this.getAttribute('data-href');
            if (href) window.location.href = href;
        });
        row.style.cursor = 'pointer';
    });
});
