<footer class="footer">
    <div class="footer-top">
        <div class="footer-wave">
            <svg viewBox="0 0 1440 60" preserveAspectRatio="none">
                <path d="M0,30 C360,60 1080,0 1440,30 L1440,60 L0,60 Z" fill="#0a0a0a"></path>
            </svg>
        </div>
        <div class="footer-container">
            <div class="footer-grid">
                <div class="footer-col footer-brand">
                    <a href="<?php echo e(route('home')); ?>" class="footer-logo">Dalal<span>23</span></a>
                    <p class="footer-desc">Curating the world's finest luxury fragrances since 2023. Dalal23 is your destination for exquisite perfumes that tell a story of elegance, passion, and timeless sophistication.</p>
                    <div class="footer-social">
                        <a href="#" aria-label="Instagram"><i class="fab fa-instagram"></i></a>
                        <a href="#" aria-label="Facebook"><i class="fab fa-facebook-f"></i></a>
                        <a href="#" aria-label="Twitter"><i class="fab fa-twitter"></i></a>
                        <a href="#" aria-label="Pinterest"><i class="fab fa-pinterest-p"></i></a>
                    </div>
                </div>

                <div class="footer-col">
                    <h4 class="footer-title">Quick Links</h4>
                    <ul class="footer-links">
                        <li><a href="<?php echo e(route('shop')); ?>">Shop All</a></li>
                        <li><a href="<?php echo e(route('brands')); ?>">Brands</a></li>
                        <li><a href="<?php echo e(route('about')); ?>">About Us</a></li>
                        <li><a href="<?php echo e(route('contact')); ?>">Contact</a></li>
                    </ul>
                </div>

                <div class="footer-col">
                    <h4 class="footer-title">Customer Service</h4>
                    <ul class="footer-links">
                        <li><a href="#">FAQ</a></li>
                        <li><a href="#">Shipping & Delivery</a></li>
                        <li><a href="#">Returns & Exchanges</a></li>
                        <li><a href="#">Privacy Policy</a></li>
                        <li><a href="#">Terms of Service</a></li>
                    </ul>
                </div>

                <div class="footer-col footer-newsletter">
                    <h4 class="footer-title">Newsletter</h4>
                    <p class="footer-newsletter-text">Subscribe to receive exclusive offers, new arrivals, and fragrance insights.</p>
                    <form class="footer-newsletter-form" method="POST" action="#">
                        <?php echo csrf_field(); ?>
                        <div class="newsletter-input-group">
                            <input type="email" name="email" placeholder="Your email address" required>
                            <button type="submit"><i class="fas fa-arrow-right"></i></button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
    <div class="footer-bottom">
        <div class="footer-container">
            <div class="footer-bottom-content">
                <p class="footer-copyright">&copy; <?php echo e(date('Y')); ?> Dalal23. All rights reserved.</p>
                <div class="footer-payments">
                    <i class="fab fa-cc-visa"></i>
                    <i class="fab fa-cc-mastercard"></i>
                    <i class="fab fa-cc-amex"></i>
                    <i class="fab fa-cc-paypal"></i>
                    <i class="fab fa-cc-apple-pay"></i>
                </div>
            </div>
        </div>
    </div>
</footer>
<?php /**PATH C:\xampp8\htdocs\DALAL\resources\views/components/footer.blade.php ENDPATH**/ ?>