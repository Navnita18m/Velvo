<?php
// =============================================
// VELVO FOOTER
// =============================================
require_once __DIR__ . '/functions.php';

$scriptPath = str_replace('\\', '/', $_SERVER['SCRIPT_FILENAME']);
$rootPath   = str_replace('\\', '/', realpath(__DIR__ . '/../'));
$relPath    = str_replace($rootPath, '', $scriptPath);
$depth      = substr_count(trim($relPath, '/'), '/');
$basePath   = str_repeat('../', $depth);
?>
</main><!-- end .main-content -->

<!-- ===== FOOTER ===== -->
<footer class="site-footer">
    <div class="container">
        <div class="footer-grid">

            <!-- Brand Column -->
            <div class="footer-col footer-brand">
                <a href="<?= $basePath ?>user/index.php" class="footer-logo">
                    <span class="logo-icon">V</span>
                    <span class="logo-text">Velvo</span>
                </a>
                <p class="footer-tagline">
                    Your premium destination for fashion, electronics, beauty and lifestyle.
                    Curated collections. Trusted quality.
                </p>
                <div class="footer-social">
                    <a href="#" class="social-link" aria-label="Facebook" title="Facebook">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="currentColor">
                            <path d="M18 2h-3a5 5 0 0 0-5 5v3H7v4h3v8h4v-8h3l1-4h-4V7a1 1 0 0 1 1-1h3z"/>
                        </svg>
                    </a>
                    <a href="#" class="social-link" aria-label="Instagram" title="Instagram">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <rect x="2" y="2" width="20" height="20" rx="5" ry="5"/>
                            <path d="M16 11.37A4 4 0 1 1 12.63 8 4 4 0 0 1 16 11.37z"/>
                            <line x1="17.5" y1="6.5" x2="17.51" y2="6.5"/>
                        </svg>
                    </a>
                    <a href="#" class="social-link" aria-label="Twitter" title="Twitter">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="currentColor">
                            <path d="M23 3a10.9 10.9 0 0 1-3.14 1.53 4.48 4.48 0 0 0-7.86 3v1A10.66 10.66 0 0 1 3 4s-4 9 5 13a11.64 11.64 0 0 1-7 2c9 5 20 0 20-11.5a4.5 4.5 0 0 0-.08-.83A7.72 7.72 0 0 0 23 3z"/>
                        </svg>
                    </a>
                    <a href="#" class="social-link" aria-label="YouTube" title="YouTube">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="currentColor">
                            <path d="M22.54 6.42a2.78 2.78 0 0 0-1.94-1.96C18.88 4 12 4 12 4s-6.88 0-8.6.46a2.78 2.78 0 0 0-1.94 1.96A29 29 0 0 0 1 12a29 29 0 0 0 .46 5.58A2.78 2.78 0 0 0 3.4 19.54C5.12 20 12 20 12 20s6.88 0 8.6-.46a2.78 2.78 0 0 0 1.94-1.96A29 29 0 0 0 23 12a29 29 0 0 0-.46-5.58z"/>
                            <polygon points="9.75 15.02 15.5 12 9.75 8.98 9.75 15.02" fill="white"/>
                        </svg>
                    </a>
                </div>
            </div>

            <!-- Quick Links -->
            <div class="footer-col">
                <h4 class="footer-heading">Quick Links</h4>
                <ul class="footer-links">
                    <li><a href="<?= $basePath ?>user/index.php">Home</a></li>
                    <li><a href="<?= $basePath ?>user/products.php">All Products</a></li>
                    <li><a href="<?= $basePath ?>user/cart.php">Shopping Cart</a></li>
                    <li><a href="<?= $basePath ?>user/my_orders.php">My Orders</a></li>
                    <li><a href="<?= $basePath ?>user/wishlist.php">Wishlist</a></li>
                    <li><a href="<?= $basePath ?>user/profile.php">My Account</a></li>
                </ul>
            </div>

            <!-- Categories -->
            <div class="footer-col">
                <h4 class="footer-heading">Categories</h4>
                <ul class="footer-links">
                    <li><a href="<?= $basePath ?>user/products.php?category=men">👔 Men</a></li>
                    <li><a href="<?= $basePath ?>user/products.php?category=women">👗 Women</a></li>
                    <li><a href="<?= $basePath ?>user/products.php?category=beauty">💄 Beauty</a></li>
                    <li><a href="<?= $basePath ?>user/products.php?category=electronics">📱 Electronics</a></li>
                    <li><a href="<?= $basePath ?>user/products.php?category=shoes">👟 Shoes</a></li>
                    <li><a href="<?= $basePath ?>user/products.php?category=accessories">👜 Accessories</a></li>
                </ul>
            </div>

            <!-- Contact -->
            <div class="footer-col">
                <h4 class="footer-heading">Contact Us</h4>
                <ul class="footer-contact">
                    <li>
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"/>
                            <circle cx="12" cy="10" r="3"/>
                        </svg>
                        123 Velvo Street, Mumbai, Maharashtra 400001
                    </li>
                    <li>
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07A19.5 19.5 0 0 1 4.69 11.1 19.79 19.79 0 0 1 1.61 2.51 2 2 0 0 1 3.6.33h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L7.91 7.91a16 16 0 0 0 6 6l1.06-.94a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 21.73 15z"/>
                        </svg>
                        <a href="tel:+919876543210">+91 98765 43210</a>
                    </li>
                    <li>
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"/>
                            <polyline points="22,6 12,13 2,6"/>
                        </svg>
                        <a href="mailto:support@velvo.com">support@velvo.com</a>
                    </li>
                </ul>
                <div class="footer-badges">
                    <span class="trust-badge">🔒 Secure Payments</span>
                    <span class="trust-badge">🚚 Free Delivery</span>
                    <span class="trust-badge">↩️ Easy Returns</span>
                </div>
            </div>

        </div><!-- /.footer-grid -->

        <!-- Footer Bottom -->
        <div class="footer-bottom">
            <p>© <?= date('Y') ?> <strong>Velvo</strong>. All rights reserved. Designed & Developed for Academic Project.</p>
            <div class="footer-bottom-links">
                <a href="#">Privacy Policy</a>
                <a href="#">Terms of Service</a>
                <a href="#">Sitemap</a>
            </div>
        </div>

    </div><!-- /.container -->
</footer>

<script src="<?= $basePath ?>js/script.js"></script>
</body>
</html>
