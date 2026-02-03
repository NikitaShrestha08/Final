<?php


$pageTitle = 'Shopping Cart';
$pageDescription = 'Review your cart and proceed to checkout';

require_once dirname(__DIR__) . '/includes/header.php';


if (!isLoggedIn()) {
    $_SESSION['redirect_after_login'] = WEB_ROOT . '/public/cart.php';
    ?>
    <div class="page-header">
        <div class="container">
            <h1 class="page-title">Shopping Cart</h1>
        </div>
    </div>
    <section class="section">
        <div class="container container-sm">
            <div class="empty-state">
                <div class="empty-state-icon">🔒</div>
                <h3>Please Sign In</h3>
                <p>You need to be logged in to view your cart.</p>
                <button class="btn btn-primary" data-auth-trigger>Sign In</button>
            </div>
        </div>
    </section>
    <?php
    require_once dirname(__DIR__) . '/includes/footer.php';
    exit;
}

$userId = getCurrentUserId();
$cartItems = getCartItems($userId);
$cartTotal = getCartTotal($userId);
?>


<div class="page-header">
    <div class="container">
        <h1 class="page-title">Shopping Cart</h1>
        <nav class="breadcrumb">
            <a href="<?= WEB_ROOT ?>/public/index.php">Home</a>
            <span>/</span>
            <span>Cart</span>
        </nav>
    </div>
</div>

<section class="section">
    <div class="container">
        <?php if (empty($cartItems)): ?>
            <div class="empty-state">
                <div class="empty-state-icon">
                    <svg width="64" height="64" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
                        <circle cx="9" cy="21" r="1"></circle>
                        <circle cx="20" cy="21" r="1"></circle>
                        <path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6"></path>
                    </svg>
                </div>
                <h3>Your Cart is Empty</h3>
                <p>Looks like you haven't added any items yet. Start shopping to fill it up!</p>
                <a href="<?= WEB_ROOT ?>/public/menu.php" class="btn btn-primary">Browse Menu</a>
            </div>
        <?php else: ?>
            <div style="display: grid; grid-template-columns: 1fr 380px; gap: var(--space-8); align-items: start;">

                <div class="cart-section">
                    <div
                        style="display: flex; justify-content: space-between; align-items: center; margin-bottom: var(--space-6);">
                        <h3 style="margin: 0;">Cart Items (
                            <?= count($cartItems) ?>)
                        </h3>
                        <a href="<?= WEB_ROOT ?>/public/menu.php" style="font-size: var(--text-sm);">Continue Shopping</a>
                    </div>

                    <?php foreach ($cartItems as $item): ?>
                        <div class="cart-item">
                            <div class="cart-item-image">
                                <img src="<?= h($item['image']) ?>" alt="<?= h($item['name']) ?>"
                                    onerror="this.src='<?= WEB_ROOT ?>/assets/images/product-placeholder.jpg'">
                            </div>
                            <div class="cart-item-details">
                                <h4 class="cart-item-name">
                                    <?= h($item['name']) ?>
                                </h4>
                                <?php if ($item['size']): ?>
                                    <span class="cart-item-size">Size:
                                        <?= h($item['size']) ?>
                                    </span>
                                <?php endif; ?>
                                <div class="cart-item-price">
                                    <?= formatPrice($item['price'] * $item['quantity']) ?>
                                </div>
                            </div>
                            <div class="quantity-control" data-cart-id="<?= $item['id'] ?>">
                                <button class="quantity-btn qty-minus" type="button">−</button>
                                <span class="quantity-value">
                                    <?= $item['quantity'] ?>
                                </span>
                                <button class="quantity-btn qty-plus" type="button">+</button>
                            </div>
                            <button class="cart-item-remove" data-cart-id="<?= $item['id'] ?>" aria-label="Remove item">
                                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                    stroke-width="2">
                                    <polyline points="3 6 5 6 21 6"></polyline>
                                    <path d="M19 6v14a2 2 0 01-2 2H7a2 2 0 01-2-2V6m3 0V4a2 2 0 012-2h4a2 2 0 012 2v2"></path>
                                    <line x1="10" y1="11" x2="10" y2="17"></line>
                                    <line x1="14" y1="11" x2="14" y2="17"></line>
                                </svg>
                            </button>
                        </div>
                    <?php endforeach; ?>
                </div>


                <div class="cart-section" style="position: sticky; top: 100px;">
                    <h3 style="margin-bottom: var(--space-6);">Order Summary</h3>

                    <div class="cart-summary" style="border-top: none; padding-top: 0; margin-top: 0;">
                        <div class="cart-summary-row">
                            <span>Subtotal</span>
                            <span class="cart-total-value">
                                <?= formatPrice($cartTotal) ?>
                            </span>
                        </div>
                        <div class="cart-summary-row">
                            <span>Shipping</span>
                            <span style="color: var(--color-success);">Free</span>
                        </div>
                        <div class="cart-summary-row cart-total"
                            style="margin-top: var(--space-4); padding-top: var(--space-4); border-top: 2px solid var(--color-gray-200);">
                            <span>Total</span>
                            <span class="cart-total-value">
                                <?= formatPrice($cartTotal) ?>
                            </span>
                        </div>
                    </div>

                    <a href="<?= WEB_ROOT ?>/public/checkout.php" class="btn btn-primary btn-lg"
                        style="width: 100%; margin-top: var(--space-6);">
                        Proceed to Checkout
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <line x1="5" y1="12" x2="19" y2="12"></line>
                            <polyline points="12 5 19 12 12 19"></polyline>
                        </svg>
                    </a>

                    <div
                        style="margin-top: var(--space-6); padding: var(--space-4); background: var(--color-secondary-light); border-radius: var(--radius-lg);">
                        <div
                            style="display: flex; align-items: center; gap: var(--space-2); color: var(--color-gray-600); font-size: var(--text-sm);">
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                stroke-width="2">
                                <rect x="3" y="11" width="18" height="11" rx="2" ry="2"></rect>
                                <path d="M7 11V7a5 5 0 0110 0v4"></path>
                            </svg>
                            <span>Secure checkout powered by industry-standard encryption</span>
                        </div>
                    </div>
                </div>
            </div>
        <?php endif; ?>
    </div>
</section>

<?php require_once dirname(__DIR__) . '/includes/footer.php'; ?>