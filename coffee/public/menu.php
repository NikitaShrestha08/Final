<?php


$pageTitle = 'Our Menu';
$pageDescription = 'Browse our selection of premium coffee, beverages, and accessories';

require_once dirname(__DIR__) . '/includes/header.php';


$filters = [];
if (!empty($_GET['category'])) {
    $filters['category_id'] = (int)$_GET['category'];
}
if (!empty($_GET['search'])) {
    $filters['search'] = trim($_GET['search']);
}


$categories = getCategories();
$products = getProducts($filters);


$currentCategory = $_GET['category'] ?? 'all';
$searchQuery = $_GET['search'] ?? '';
?>


<div class="page-header">
    <div class="container">
        <h1 class="page-title">Our Menu</h1>
        <nav class="breadcrumb">
            <a href="<?= WEB_ROOT ?>/public/index.php">Home</a>
            <span>/</span>
            <span>Menu</span>
            <?php if (!empty($filters['category_id'])): 
                $catName = '';
                foreach ($categories as $cat) {
                    if ($cat['id'] == $filters['category_id']) {
                        $catName = $cat['name'];
                        break;
                    }
                }
            ?>
            <span>/</span>
            <span><?= h($catName) ?></span>
            <?php endif; ?>
        </nav>
    </div>
</div>

<section class="section">
    <div class="container">

        <div class="filter-bar">
            <div class="category-tabs">
                <button class="category-tab <?= $currentCategory === 'all' ? 'active' : '' ?>" 
                        data-category-id="all">All</button>
                <?php foreach ($categories as $category): ?>
                <button class="category-tab <?= $currentCategory == $category['id'] ? 'active' : '' ?>" 
                        data-category-id="<?= $category['id'] ?>">
                    <?= h($category['name']) ?>
                </button>
                <?php endforeach; ?>
            </div>
            
            <form class="search-box search-form" method="GET" action="">
                <?php if (!empty($currentCategory) && $currentCategory !== 'all'): ?>
                <input type="hidden" name="category" value="<?= h($currentCategory) ?>">
                <?php endif; ?>
                <input type="text" 
                       id="search-input" 
                       name="search" 
                       placeholder="Search coffee, roasts, types..." 
                       value="<?= h($searchQuery) ?>">
                <button type="submit" aria-label="Search">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <circle cx="11" cy="11" r="8"></circle>
                        <line x1="21" y1="21" x2="16.65" y2="16.65"></line>
                    </svg>
                </button>
            </form>
        </div>
        

        <?php if (!empty($searchQuery)): ?>
        <div style="margin-bottom: var(--space-6);">
            <p style="color: var(--color-gray-600);">
                Showing results for "<strong><?= h($searchQuery) ?></strong>"
                <a href="<?= WEB_ROOT ?>/public/menu.php<?= $currentCategory !== 'all' ? '?category=' . h($currentCategory) : '' ?>" 
                   style="margin-left: var(--space-2);">Clear search</a>
            </p>
        </div>
        <?php endif; ?>
        

        <?php if (empty($products)): ?>
        <div class="empty-state">
            <div class="empty-state-icon">☕</div>
            <h3>No Products Found</h3>
            <p>We couldn't find any products matching your criteria. Try adjusting your search or filters.</p>
            <a href="<?= WEB_ROOT ?>/public/menu.php" class="btn btn-primary">View All Products</a>
        </div>
        <?php else: ?>
        <div class="products-grid">
            <?php foreach ($products as $product): 
                $sizes = json_decode($product['sizes'], true);
            ?>
            <div class="product-card">
                <div class="product-image">
                    <?php if ($product['featured']): ?>
                    <span class="product-badge">Featured</span>
                    <?php endif; ?>
                    <?php if ($product['roast_type']): ?>
                    <span class="product-badge" style="left: auto; right: var(--space-3); background: var(--color-primary);">
                        <?= h($product['roast_type']) ?>
                    </span>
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
                    
                    <?php if (!empty($sizes)): ?>
                    <div class="form-group" style="margin-bottom: var(--space-3);">
                        <select class="form-input product-size-select" style="padding: var(--space-2); font-size: var(--text-sm);">
                            <?php foreach ($sizes as $size): ?>
                            <option value="<?= h($size) ?>"><?= h($size) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <?php endif; ?>
                    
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
        <?php endif; ?>
    </div>
</section>

<?php require_once dirname(__DIR__) . '/includes/footer.php'; ?>
