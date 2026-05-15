<?php $bp = BASE_PATH; ?>
</main>

<!-- FOOTER -->
<footer class="footer">
    <div class="footer-top">
        <div class="footer-container">
            <!-- Brand -->
            <div class="footer-brand">
                <a href="<?= $bp ?>/index.php" class="footer-logo">
                    <span class="logo-icon">⚙</span>
                    <span>Velo<strong>Black</strong></span>
                </a>
                <p>Your premium destination for high-performance bike parts and accessories. Built for riders, by riders.</p>
                <div class="footer-social">
                    <a href="#" aria-label="Facebook" class="social-link">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="currentColor"><path d="M18 2h-3a5 5 0 0 0-5 5v3H7v4h3v8h4v-8h3l1-4h-4V7a1 1 0 0 1 1-1h3z"/></svg>
                    </a>
                    <a href="#" aria-label="Instagram" class="social-link">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="2" y="2" width="20" height="20" rx="5" ry="5"/><path d="M16 11.37A4 4 0 1 1 12.63 8 4 4 0 0 1 16 11.37z"/><line x1="17.5" y1="6.5" x2="17.51" y2="6.5"/></svg>
                    </a>
                    <a href="#" aria-label="Twitter" class="social-link">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="currentColor"><path d="M23 3a10.9 10.9 0 0 1-3.14 1.53 4.48 4.48 0 0 0-7.86 3v1A10.66 10.66 0 0 1 3 4s-4 9 5 13a11.64 11.64 0 0 1-7 2c9 5 20 0 20-11.5a4.5 4.5 0 0 0-.08-.83A7.72 7.72 0 0 0 23 3z"/></svg>
                    </a>
                    <a href="#" aria-label="YouTube" class="social-link">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="currentColor"><path d="M22.54 6.42a2.78 2.78 0 0 0-1.95-1.96C18.88 4 12 4 12 4s-6.88 0-8.59.46a2.78 2.78 0 0 0-1.95 1.96A29 29 0 0 0 1 12a29 29 0 0 0 .46 5.58A2.78 2.78 0 0 0 3.41 19.6C5.12 20 12 20 12 20s6.88 0 8.59-.46a2.78 2.78 0 0 0 1.95-1.95A29 29 0 0 0 23 12a29 29 0 0 0-.46-5.58z"/><polygon points="9.75 15.02 15.5 12 9.75 8.98 9.75 15.02" fill="white"/></svg>
                    </a>
                </div>
            </div>

            <!-- Quick Links -->
            <div class="footer-col">
                <h4>Quick Links</h4>
                <ul>
                    <li><a href="<?= $bp ?>/index.php">Home</a></li>
                    <li><a href="<?= $bp ?>/products.php">All Products</a></li>
                    <li><a href="<?= $bp ?>/products.php?flash_sale=1">Flash Sale</a></li>
                    <li><a href="<?= $bp ?>/cart.php">Shopping Cart</a></li>
                    <li><a href="<?= $bp ?>/dashboard.php">My Account</a></li>
                </ul>
            </div>

            <!-- Categories -->
            <div class="footer-col">
                <h4>Categories</h4>
                <ul>
                    <li><a href="<?= $bp ?>/products.php?category=brakes">Brakes</a></li>
                    <li><a href="<?= $bp ?>/products.php?category=tires">Tires</a></li>
                    <li><a href="<?= $bp ?>/products.php?category=chains">Chains</a></li>
                    <li><a href="<?= $bp ?>/products.php?category=helmets">Helmets</a></li>
                    <li><a href="<?= $bp ?>/products.php?category=suspension">Suspension</a></li>
                    <li><a href="<?= $bp ?>/products.php?category=lights">Lights</a></li>
                </ul>
            </div>

            <!-- Newsletter -->
            <div class="footer-col footer-newsletter">
                <h4>Newsletter</h4>
                <p>Get the latest deals and new arrivals straight to your inbox.</p>
                <form class="newsletter-form" onsubmit="subscribeNewsletter(event)">
                    <input type="email" placeholder="Enter your email" required>
                    <button type="submit">Subscribe</button>
                </form>
                <div class="footer-contact">
                    <p>📍 123 Bike Street, Manila, PH</p>
                    <p>📞 +63 912 345 6789</p>
                    <p>✉️ hello@veloblack.com</p>
                </div>
            </div>
        </div>
    </div>

    <div class="footer-bottom">
        <div class="footer-container">
            <p>&copy; <?= date('Y') ?> VeloBlack Bike Shop. All rights reserved.</p>
            <div class="footer-bottom-links">
                <a href="#">Privacy Policy</a>
                <a href="#">Terms of Service</a>
                <a href="#">Return Policy</a>
            </div>
        </div>
    </div>
</footer>

<!-- CART SIDEBAR -->
<div class="cart-overlay" id="cartOverlay" onclick="closeCartSidebar()"></div>
<div class="cart-sidebar" id="cartSidebar">
    <div class="cart-sidebar-header">
        <h3>Shopping Cart <span id="sidebarCartCount"></span></h3>
        <button onclick="closeCartSidebar()" class="cart-close">✕</button>
    </div>
    <div class="cart-sidebar-body" id="cartSidebarBody">
        <div class="cart-loading">Loading...</div>
    </div>
    <div class="cart-sidebar-footer">
        <div class="cart-sidebar-total">
            <span>Total:</span>
            <span id="sidebarCartTotal">₱0.00</span>
        </div>
        <a href="<?= $bp ?>/cart.php" class="btn btn-primary btn-full">View Cart</a>
        <a href="<?= $bp ?>/checkout.php" class="btn btn-outline btn-full">Checkout</a>
    </div>
</div>

<!-- TOAST CONTAINER -->
<div class="toast-container" id="toastContainer"></div>

<!-- SCRIPTS -->
<script>const BASE_PATH = '<?= BASE_PATH ?>';</script>
<script src="<?= $bp ?>/assets/js/main.js"></script>
<?= isset($extraJS) ? $extraJS : '' ?>

<script>
// Auto-hide flash toast
const flashToast = document.getElementById('flashToast');
if (flashToast) {
    setTimeout(() => flashToast.classList.add('hide'), 4000);
    setTimeout(() => flashToast.remove(), 4500);
}
</script>
</body>
</html>
