<?php


$pageTitle = 'Order Confirmed';

require_once dirname(__DIR__) . '/includes/header.php';


if (!isset($_SESSION['order_success']) || !isset($_SESSION['order_id'])) {
    redirect(WEB_ROOT . '/public/index.php');
}

$orderId = $_SESSION['order_id'];
$order = getOrderDetails($orderId, getCurrentUserId());


unset($_SESSION['order_success']);
unset($_SESSION['order_id']);

if (!$order) {
    redirect(WEB_ROOT . '/public/index.php');
}
?>

<section class="section" style="min-height: 60vh; display: flex; align-items: center;">
    <div class="container container-sm" style="text-align: center;">

        <div
            style="width: 100px; height: 100px; margin: 0 auto var(--space-6); background: linear-gradient(135deg, var(--color-success), #16a34a); border-radius: var(--radius-full); display: flex; align-items: center; justify-content: center; animation: scaleIn 0.5s ease;">
            <svg width="50" height="50" viewBox="0 0 24 24" fill="none" stroke="white" stroke-width="3">
                <polyline points="20 6 9 17 4 12"></polyline>
            </svg>
        </div>

        <h1 style="color: var(--color-success); margin-bottom: var(--space-4);">Order Confirmed!</h1>
        <p style="font-size: var(--text-lg); color: var(--color-gray-600); margin-bottom: var(--space-8);">
            Thank you for your order. We've received your order and are preparing it with care.
        </p>


        <div class="cart-section" style="text-align: left; margin-bottom: var(--space-8);">
            <div
                style="display: flex; justify-content: space-between; align-items: center; margin-bottom: var(--space-4);">
                <h3 style="margin: 0;">Order #
                    <?= $orderId ?>
                </h3>
                <span class="badge badge-warning">
                    <?= ucfirst($order['status']) ?>
                </span>
            </div>

            <div
                style="background: var(--color-secondary-light); padding: var(--space-4); border-radius: var(--radius-lg); margin-bottom: var(--space-4);">
                <div style="display: grid; grid-template-columns: repeat(2, 1fr); gap: var(--space-4);">
                    <div>
                        <div style="font-size: var(--text-sm); color: var(--color-gray-500);">Order Type</div>
                        <div style="font-weight: 500;">
                            <?= ucfirst($order['delivery_type']) ?>
                        </div>
                    </div>
                    <div>
                        <div style="font-size: var(--text-sm); color: var(--color-gray-500);">Order Date</div>
                        <div style="font-weight: 500;">
                            <?= formatDate($order['created_at']) ?>
                        </div>
                    </div>
                </div>
            </div>


            <div style="margin-bottom: var(--space-4);">
                <?php foreach ($order['items'] as $item): ?>
                    <div
                        style="display: flex; justify-content: space-between; padding: var(--space-2) 0; border-bottom: 1px solid var(--color-gray-200);">
                        <div>
                            <span style="font-weight: 500;">
                                <?= h($item['name']) ?>
                            </span>
                            <?php if ($item['size']): ?>
                                <span style="color: var(--color-gray-500);"> (
                                    <?= h($item['size']) ?>)
                                </span>
                            <?php endif; ?>
                            <span style="color: var(--color-gray-500);"> ×
                                <?= $item['quantity'] ?>
                            </span>
                        </div>
                        <div style="font-weight: 500;">
                            <?= formatPrice($item['price_snapshot'] * $item['quantity']) ?>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>


            <div
                style="display: flex; justify-content: space-between; font-size: var(--text-lg); font-weight: 700; padding-top: var(--space-4); border-top: 2px solid var(--color-gray-200);">
                <span>Total Paid</span>
                <span style="color: var(--color-primary);">
                    <?= formatPrice($order['total']) ?>
                </span>
            </div>
        </div>


        <div
            style="background: var(--color-secondary-light); padding: var(--space-6); border-radius: var(--radius-xl); margin-bottom: var(--space-8);">
            <h4 style="margin-bottom: var(--space-4);">What's Next?</h4>
            <p style="color: var(--color-gray-600); margin-bottom: var(--space-4);">
                <?php if ($order['delivery_type'] === 'pickup'): ?>
                    Your order will be ready for pickup in approximately <strong>15-20 minutes</strong>. We'll have it
                    waiting for you at the counter!
                <?php else: ?>
                    Your order will be delivered to your address in approximately <strong>30-45 minutes</strong>. Our
                    delivery partner will contact you when they're on the way.
                <?php endif; ?>
            </p>
            <p style="color: var(--color-gray-500); font-size: var(--text-sm);">
                You can track your order status on the <a href="<?= WEB_ROOT ?>/public/orders.php">My Orders</a> page.
            </p>
        </div>


        <div style="display: flex; gap: var(--space-4); justify-content: center; flex-wrap: wrap;">
            <a href="<?= WEB_ROOT ?>/public/orders.php" class="btn btn-primary">View My Orders</a>
            <a href="<?= WEB_ROOT ?>/public/menu.php" class="btn btn-secondary">Continue Shopping</a>
        </div>
    </div>
</section>

<style>
    @keyframes scaleIn {
        from {
            transform: scale(0);
            opacity: 0;
        }

        to {
            transform: scale(1);
            opacity: 1;
        }
    }
</style>

<?php require_once dirname(__DIR__) . '/includes/footer.php'; ?>