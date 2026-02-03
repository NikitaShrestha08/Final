</main>


<footer class="footer">
    <div class="container">
        <div class="footer-grid">

            <div class="footer-brand">
                <a href="<?= WEB_ROOT ?>/public/index.php" class="footer-logo">
                    <span class="logo-icon" style="background: var(--color-accent);">☕</span>
                    <span>
                        <?= SITE_NAME ?>
                    </span>
                </a>
                <p class="footer-description">
                    Crafting exceptional coffee experiences since 2020. Every cup tells a story, every sip inspires.
                </p>
                <div class="footer-social">
                    <a href="#" aria-label="Facebook">
                        <svg width="20" height="20" fill="currentColor" viewBox="0 0 24 24">
                            <path d="M18 2h-3a5 5 0 00-5 5v3H7v4h3v8h4v-8h3l1-4h-4V7a1 1 0 011-1h3z" />
                        </svg>
                    </a>
                    <a href="#" aria-label="Instagram">
                        <svg width="20" height="20" fill="currentColor" viewBox="0 0 24 24">
                            <rect x="2" y="2" width="20" height="20" rx="5" ry="5" fill="none" stroke="currentColor"
                                stroke-width="2" />
                            <path d="M16 11.37A4 4 0 1112.63 8 4 4 0 0116 11.37z" fill="none" stroke="currentColor"
                                stroke-width="2" />
                            <line x1="17.5" y1="6.5" x2="17.51" y2="6.5" stroke="currentColor" stroke-width="2" />
                        </svg>
                    </a>
                    <a href="#" aria-label="Twitter">
                        <svg width="20" height="20" fill="currentColor" viewBox="0 0 24 24">
                            <path
                                d="M23 3a10.9 10.9 0 01-3.14 1.53 4.48 4.48 0 00-7.86 3v1A10.66 10.66 0 013 4s-4 9 5 13a11.64 11.64 0 01-7 2c9 5 20 0 20-11.5a4.5 4.5 0 00-.08-.83A7.72 7.72 0 0023 3z" />
                        </svg>
                    </a>
                </div>
            </div>


            <div>
                <h4 class="footer-title">Quick Links</h4>
                <ul class="footer-links">
                    <li><a href="<?= WEB_ROOT ?>/public/index.php">Home</a></li>
                    <li><a href="<?= WEB_ROOT ?>/public/menu.php">Our Menu</a></li>
                    <li><a href="<?= WEB_ROOT ?>/public/contact.php">Contact Us</a></li>
                    <li><a href="<?= WEB_ROOT ?>/public/menu.php?category=3">Coffee Beans</a></li>
                </ul>
            </div>



            <div>
                <h4 class="footer-title">Contact Us</h4>
                <ul class="footer-contact">
                    <li>
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                            stroke-width="2">
                            <path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0118 0z" />
                            <circle cx="12" cy="10" r="3" />
                        </svg>
                        <span>Brew and Beans</span>
                    </li>
                    <li>
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                            stroke-width="2">
                            <path
                                d="M22 16.92v3a2 2 0 01-2.18 2 19.79 19.79 0 01-8.63-3.07 19.5 19.5 0 01-6-6 19.79 19.79 0 01-3.07-8.67A2 2 0 014.11 2h3a2 2 0 012 1.72 12.84 12.84 0 00.7 2.81 2 2 0 01-.45 2.11L8.09 9.91a16 16 0 006 6l1.27-1.27a2 2 0 012.11-.45 12.84 12.84 0 002.81.7A2 2 0 0122 16.92z" />
                        </svg>
                        <span>9840600376</span>
                    </li>
                    <li>
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                            stroke-width="2">
                            <path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z" />
                            <polyline points="22,6 12,13 2,6" />
                        </svg>
                        <span>nikista08@gmail.com</span>
                    </li>
                    <li>
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                            stroke-width="2">
                            <circle cx="12" cy="12" r="10" />
                            <polyline points="12 6 12 12 16 14" />
                        </svg>
                        <span>Mon-Sun: 7AM - 9PM</span>
                    </li>
                </ul>
            </div>
        </div>


        <div class="footer-bottom">
            <p>&copy;
                <?= date('Y') ?>
                <?= SITE_NAME ?>. All rights reserved.
            </p>
        </div>
    </div>
</footer>


<?php include dirname(__FILE__) . '/auth_modal.php'; ?>


<input type="hidden" name="csrf_token" value="<?= generateCsrfToken() ?>">


<script>
    const WEB_ROOT = '<?= WEB_ROOT ?>';
</script>
<script src="<?= WEB_ROOT ?>/assets/js/main.js"></script>
</body>

</html>