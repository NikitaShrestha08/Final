<?php


require_once dirname(__DIR__) . '/config/db.php';

$pageTitle = 'Home';
$pageDescription = 'Premium coffee and beverages crafted with passion. Experience the perfect brew at ' . SITE_NAME;

require_once dirname(__DIR__) . '/includes/header.php';


$featuredProducts = getFeaturedProducts(6);
$categories = getCategories();
?>


<section class="hero">
    <div class="container">
        <div class="hero-inner">
            <div class="hero-content">
                <span class="hero-label">☕ Premium Coffee Experience</span>
                <h1 class="hero-title">Awaken Your Senses</h1>
                <p class="hero-description">
                    Discover the art of perfectly crafted coffee. From our carefully sourced beans to your cup, every sip is a journey of rich flavors and aromatic bliss.
                </p>
                <div class="hero-actions">
                    <a href="<?= WEB_ROOT ?>/public/menu.php" class="btn btn-primary btn-lg">
                        <span>Explore Menu</span>
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <line x1="5" y1="12" x2="19" y2="12"></line>
                            <polyline points="12 5 19 12 12 19"></polyline>
                        </svg>
                    </a>
                    <a href="<?= WEB_ROOT ?>/public/menu.php?category=3" class="btn btn-outline btn-lg">Shop Beans</a>
                </div>
            </div>
            <div class="hero-image">
                <img src="<?= WEB_ROOT ?>/assets/images/hero.png" alt="Delicious coffee with coffee beans splashing" />
            </div>
        </div>
    </div>
</section>


<section class="section" style="background: var(--color-white);">
    <div class="container">
        <div class="section-header">
            <span class="section-label">Our Selection</span>
            <h2 class="section-title">Featured Favorites</h2>
            <p class="section-description">
                Handpicked favorites loved by our coffee community. Each creation is crafted with premium ingredients and expert care.
            </p>
        </div>
        
        <div class="products-grid">
            <?php foreach ($featuredProducts as $product): ?>
            <div class="product-card">
                <div class="product-image">
                    <?php if ($product['featured']): ?>
                    <span class="product-badge">Featured</span>
                    <?php endif; ?>
                    <img src="<?= h($product['image']) ?>" 
                         alt="<?= h($product['name']) ?>"
                         loading="lazy"
                         onerror="this.src='<?= WEB_ROOT ?>/assets/images/product-placeholder.jpg'">
                    <button class="product-wishlist" aria-label="Add to wishlist">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path d="M20.84 4.61a5.5 5.5 0 00-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 00-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 000-7.78z"/>
                        </svg>
                    </button>
                </div>
                <div class="product-content">
                    <span class="product-category"><?= h($product['category_name']) ?></span>
                    <h3 class="product-title"><?= h($product['name']) ?></h3>
                    <p class="product-description"><?= h($product['description']) ?></p>
                    <div class="product-footer">
                        <span class="product-price"><?= formatPrice($product['price']) ?></span>
                        <button class="add-to-cart-btn" 
                                data-product-id="<?= $product['id'] ?>"
                                <?php if (!isLoggedIn()): ?>data-auth-trigger<?php endif; ?>
                                aria-label="Add to cart">
                            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <line x1="12" y1="5" x2="12" y2="19"></line>
                                <line x1="5" y1="12" x2="19" y2="12"></line>
                            </svg>
                        </button>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
        
        <div style="text-align: center; margin-top: var(--space-10);">
            <a href="<?= WEB_ROOT ?>/public/menu.php" class="btn btn-secondary btn-lg">View Full Menu</a>
        </div>
    </div>
</section>


<section class="section">
    <div class="container">
        <div class="section-header">
            <span class="section-label">Browse By</span>
            <h2 class="section-title">Our Categories</h2>
            <p class="section-description">
                From steaming hot lattes to refreshing cold brews, find your perfect match.
            </p>
        </div>
        
        <div class="products-grid" style="grid-template-columns: repeat(auto-fit, minmax(240px, 1fr));">
            <?php foreach ($categories as $category): ?>
            <a href="<?= WEB_ROOT ?>/public/menu.php?category=<?= $category['id'] ?>" class="product-card" style="text-decoration: none;">
                <div class="product-image" style="height: 180px;">
                    <img src="<?= h($category['image']) ?>" 
                         alt="<?= h($category['name']) ?>"
                         onerror="this.src='<?= WEB_ROOT ?>/assets/images/category-placeholder.jpg'"
                         style="object-fit: cover;">
                </div>
                <div class="product-content" style="text-align: center;">
                    <h3 class="product-title"><?= h($category['name']) ?></h3>
                    <p class="product-description"><?= h($category['description']) ?></p>
                </div>
            </a>
            <?php endforeach; ?>
        </div>
    </div>
</section>


<section class="section" style="background: linear-gradient(135deg, var(--color-primary-dark) 0%, var(--color-primary) 100%); color: var(--color-white);">
    <div class="container">
        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: var(--space-12); align-items: center;">
            <div>
                <span class="section-label" style="color: var(--color-accent-light);">Our Story</span>
                <h2 class="section-title" style="color: var(--color-white);">Passion in Every Cup</h2>
                <p style="font-size: var(--text-lg); line-height: 1.8; margin-bottom: var(--space-6); opacity: 0.9;">
                    At <?= SITE_NAME ?>, we believe that great coffee is more than just a beverage—it's an experience. Since our founding, we've been dedicated to sourcing the finest beans from around the world and roasting them to perfection.
                </p>
                <p style="font-size: var(--text-lg); line-height: 1.8; opacity: 0.9;">
                    Our skilled baristas craft each drink with precision and care, ensuring that every cup delivers the rich, complex flavors that coffee lovers crave.
                </p>
            </div>
            <div style="display: grid; grid-template-columns: repeat(2, 1fr); gap: var(--space-6);">
                <div style="text-align: center; padding: var(--space-6); background: rgba(255,255,255,0.1); border-radius: var(--radius-xl);">
                    <div style="font-size: var(--text-4xl); font-weight: 700; color: var(--color-accent);">15+</div>
                    <div style="opacity: 0.8;">Coffee Varieties</div>
                </div>
                <div style="text-align: center; padding: var(--space-6); background: rgba(255,255,255,0.1); border-radius: var(--radius-xl);">
                    <div style="font-size: var(--text-4xl); font-weight: 700; color: var(--color-accent);">5K+</div>
                    <div style="opacity: 0.8;">Happy Customers</div>
                </div>
                <div style="text-align: center; padding: var(--space-6); background: rgba(255,255,255,0.1); border-radius: var(--radius-xl);">
                    <div style="font-size: var(--text-4xl); font-weight: 700; color: var(--color-accent);">10+</div>
                    <div style="opacity: 0.8;">Years Experience</div>
                </div>
                <div style="text-align: center; padding: var(--space-6); background: rgba(255,255,255,0.1); border-radius: var(--radius-xl);">
                    <div style="font-size: var(--text-4xl); font-weight: 700; color: var(--color-accent);">100%</div>
                    <div style="opacity: 0.8;">Quality Beans</div>
                </div>
            </div>
        </div>
    </div>
</section>


<section class="section" style="background: var(--color-secondary-light);">
    <div class="container container-sm" style="text-align: center;">
        <span class="section-label">Stay Updated</span>
        <h2 class="section-title">Join Our Coffee Club</h2>
        <p class="section-description" style="margin-bottom: var(--space-8);">
            Subscribe to get exclusive offers, brewing tips, and be the first to know about new arrivals.
        </p>
        <form class="search-box" style="max-width: 500px; margin: 0 auto; background: var(--color-white); padding: var(--space-2);">
            <input type="email" placeholder="Enter your email address" required style="flex: 1;">
            <button type="submit" class="btn btn-primary">Subscribe</button>
        </form>
    </div>
</section>

<?php require_once dirname(__DIR__) . '/includes/footer.php'; ?>
