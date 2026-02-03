<?php


require_once dirname(__DIR__) . '/config/db.php';
require_once dirname(__DIR__) . '/includes/functions.php';

initSession();


if (!isLoggedIn()) {
    redirect(WEB_ROOT . '/public/cart.php');
}

$userId = getCurrentUserId();
$currentUser = getCurrentUser();
$cartItems = getCartItems($userId);
$cartTotal = getCartTotal($userId);


if (empty($cartItems)) {
    redirect(WEB_ROOT . '/public/cart.php');
}

$error = '';
$orderId = null;


if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!validateCsrfToken($_POST['csrf_token'] ?? '')) {
        $error = 'Invalid request. Please try again.';
    } else {
        $deliveryType = $_POST['delivery_type'] ?? 'pickup';
        $deliveryAddress = trim($_POST['delivery_address'] ?? '');
        $deliveryPhone = trim($_POST['delivery_phone'] ?? '');
        $notes = trim($_POST['notes'] ?? '');


        if ($deliveryType === 'delivery') {
            if (empty($deliveryAddress)) {
                $error = 'Please enter a delivery address.';
            } elseif (empty($deliveryPhone) || !validatePhone($deliveryPhone)) {
                $error = 'Please enter a valid 10-digit phone number.';
            }
        }

        if (empty($error)) {
            $orderId = createOrder($userId, $deliveryType, $deliveryAddress, $deliveryPhone, $notes);

            if ($orderId) {

                $_SESSION['order_success'] = true;
                $_SESSION['order_id'] = $orderId;
                redirect(WEB_ROOT . '/public/order-success.php');
            } else {
                $error = 'Failed to create order. Please try again.';
            }
        }
    }
}


$pageTitle = 'Checkout';
$pageDescription = 'Complete your order';
require_once dirname(__DIR__) . '/includes/header.php';
?>


<div class="page-header">
    <div class="container">
        <h1 class="page-title">Checkout</h1>
        <nav class="breadcrumb">
            <a href="<?= WEB_ROOT ?>/public/index.php">Home</a>
            <span>/</span>
            <a href="<?= WEB_ROOT ?>/public/cart.php">Cart</a>
            <span>/</span>
            <span>Checkout</span>
        </nav>
    </div>
</div>

<section class="section">
    <div class="container">
        <?php if ($error): ?>
            <div class="alert alert-error" style="max-width: 800px; margin: 0 auto var(--space-6);">
                <?= h($error) ?>
            </div>
        <?php endif; ?>

        <form method="POST" action="">
            <?= csrfField() ?>

            <div style="display: grid; grid-template-columns: 1fr 400px; gap: var(--space-8); align-items: start;">

                <div>

                    <div class="cart-section" style="margin-bottom: var(--space-6);">
                        <h3 style="margin-bottom: var(--space-6);">Delivery Options</h3>

                        <div style="display: grid; grid-template-columns: repeat(2, 1fr); gap: var(--space-4);">
                            <label
                                style="display: flex; align-items: center; gap: var(--space-3); padding: var(--space-4); background: var(--color-secondary-light); border-radius: var(--radius-lg); cursor: pointer; border: 2px solid transparent; transition: all var(--transition-fast);"
                                class="delivery-option">
                                <input type="radio" name="delivery_type" value="pickup" checked
                                    style="width: 20px; height: 20px;">
                                <div>
                                    <strong>Pickup</strong>
                                    <div style="font-size: var(--text-sm); color: var(--color-gray-500);">Pick up at our
                                        store</div>
                                </div>
                            </label>
                            <label
                                style="display: flex; align-items: center; gap: var(--space-3); padding: var(--space-4); background: var(--color-secondary-light); border-radius: var(--radius-lg); cursor: pointer; border: 2px solid transparent; transition: all var(--transition-fast);"
                                class="delivery-option">
                                <input type="radio" name="delivery_type" value="delivery"
                                    style="width: 20px; height: 20px;">
                                <div>
                                    <strong>Delivery</strong>
                                    <div style="font-size: var(--text-sm); color: var(--color-gray-500);">We'll deliver
                                        to you</div>
                                </div>
                            </label>
                        </div>
                    </div>


                    <div id="delivery-details" class="cart-section"
                        style="margin-bottom: var(--space-6); display: none;">
                        <h3 style="margin-bottom: var(--space-6);">Delivery Details</h3>

                        <div class="form-group">
                            <label class="form-label" for="delivery_address">Delivery Address *</label>
                            <textarea id="delivery_address" name="delivery_address" class="form-input"
                                placeholder="Enter your full address..."
                                rows="3"><?= h($_POST['delivery_address'] ?? '') ?></textarea>
                        </div>

                        <div class="form-group">
                            <label class="form-label" for="delivery_phone">Phone Number *</label>
                            <input type="tel" id="delivery_phone" name="delivery_phone" class="form-input"
                                placeholder="10-digit phone number"
                                value="<?= h($_POST['delivery_phone'] ?? $currentUser['phone']) ?>" pattern="\d{10}">
                            <span class="form-hint">We'll call this number for delivery</span>
                        </div>
                    </div>


                    <div class="cart-section">
                        <h3 style="margin-bottom: var(--space-6);">Order Notes (Optional)</h3>

                        <div class="form-group" style="margin-bottom: 0;">
                            <textarea id="notes" name="notes" class="form-input"
                                placeholder="Any special requests or instructions..."
                                rows="3"><?= h($_POST['notes'] ?? '') ?></textarea>
                        </div>
                    </div>
                </div>


                <div class="cart-section" style="position: sticky; top: 100px;">
                    <h3 style="margin-bottom: var(--space-6);">Order Summary</h3>


                    <div style="max-height: 300px; overflow-y: auto; margin-bottom: var(--space-6);">
                        <?php foreach ($cartItems as $item): ?>
                            <div
                                style="display: flex; align-items: center; gap: var(--space-3); padding: var(--space-3) 0; border-bottom: 1px solid var(--color-gray-200);">
                                <div class="mini-product-image">
                                    <img src="<?= h($item['image']) ?>" alt="<?= h($item['name']) ?>"
                                        onerror="this.src='<?= WEB_ROOT ?>/assets/images/product-placeholder.jpg'">
                                </div>
                                <div style="flex: 1; min-width: 0;">
                                    <div
                                        style="font-weight: 500; white-space: nowrap; overflow: hidden; text-overflow: ellipsis;">
                                        <?= h($item['name']) ?>
                                    </div>
                                    <div style="font-size: var(--text-sm); color: var(--color-gray-500);">
                                        <?php if ($item['size']): ?>
                                            <?= h($item['size']) ?> •
                                        <?php endif; ?>
                                        Qty:
                                        <?= $item['quantity'] ?>
                                    </div>
                                </div>
                                <div style="font-weight: 600; color: var(--color-primary);">
                                    <?= formatPrice($item['price'] * $item['quantity']) ?>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>


                    <div class="cart-summary" style="border-top: none; padding-top: 0; margin-top: 0;">
                        <div class="cart-summary-row">
                            <span>Subtotal (
                                <?= count($cartItems) ?> items)
                            </span>
                            <span>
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
                            <span>
                                <?= formatPrice($cartTotal) ?>
                            </span>
                        </div>
                    </div>

                    <button type="submit" class="btn btn-primary btn-lg"
                        style="width: 100%; margin-top: var(--space-6);">
                        Place Order
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                            stroke-width="2">
                            <polyline points="9 11 12 14 22 4"></polyline>
                            <path d="M21 12v7a2 2 0 01-2 2H5a2 2 0 01-2-2V5a2 2 0 012-2h11"></path>
                        </svg>
                    </button>

                    <a href="<?= WEB_ROOT ?>/public/cart.php"
                        style="display: block; text-align: center; margin-top: var(--space-4); color: var(--color-gray-500);">
                        ← Back to Cart
                    </a>
                </div>
            </div>
        </form>
    </div>
</section>

<script>

    document.querySelectorAll('input[name="delivery_type"]').forEach(radio => {
        radio.addEventListener('change', function () {
            const deliveryDetails = document.getElementById('delivery-details');
            if (this.value === 'delivery') {
                deliveryDetails.style.display = 'block';
            } else {
                deliveryDetails.style.display = 'none';
            }
        });
    });


    if (document.querySelector('input[name="delivery_type"]:checked')?.value === 'delivery') {
        document.getElementById('delivery-details').style.display = 'block';
    }
</script>

<?php require_once dirname(__DIR__) . '/includes/footer.php'; ?>