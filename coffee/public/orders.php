<?php


$pageTitle = 'My Orders';
$pageDescription = 'View your order history';

require_once dirname(__DIR__) . '/includes/header.php';


if (!isLoggedIn()) {
    $_SESSION['redirect_after_login'] = WEB_ROOT . '/public/orders.php';
    ?>
    <div class="page-header">
        <div class="container">
            <h1 class="page-title">My Orders</h1>
        </div>
    </div>
    <section class="section">
        <div class="container container-sm">
            <div class="empty-state">
                <div class="empty-state-icon">🔒</div>
                <h3>Please Sign In</h3>
                <p>You need to be logged in to view your orders.</p>
                <button class="btn btn-primary" data-auth-trigger>Sign In</button>
            </div>
        </div>
    </section>
    <?php
    require_once dirname(__DIR__) . '/includes/footer.php';
    exit;
}

$userId = getCurrentUserId();
$orders = getUserOrders($userId);


$viewOrder = null;
if (isset($_GET['id'])) {
    $viewOrder = getOrderDetails((int) $_GET['id'], $userId);
}
?>


<div class="page-header">
    <div class="container">
        <h1 class="page-title">
            <?= $viewOrder ? 'Order #' . $viewOrder['id'] : 'My Orders' ?>
        </h1>
        <nav class="breadcrumb">
            <a href="<?= WEB_ROOT ?>/public/index.php">Home</a>
            <span>/</span>
            <?php if ($viewOrder): ?>
                <a href="<?= WEB_ROOT ?>/public/orders.php">My Orders</a>
                <span>/</span>
                <span>Order #
                    <?= $viewOrder['id'] ?>
                </span>
            <?php else: ?>
                <span>My Orders</span>
            <?php endif; ?>
        </nav>
    </div>
</div>

<section class="section">
    <div class="container">
        <?php if ($viewOrder): ?>

            <div style="max-width: 800px; margin: 0 auto;">
                <a href="<?= WEB_ROOT ?>/public/orders.php"
                    style="display: inline-flex; align-items: center; gap: var(--space-2); margin-bottom: var(--space-6); color: var(--color-gray-600);">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <line x1="19" y1="12" x2="5" y2="12"></line>
                        <polyline points="12 19 5 12 12 5"></polyline>
                    </svg>
                    Back to Orders
                </a>

                <div class="cart-section">

                    <div
                        style="display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: var(--space-6);">
                        <div>
                            <h2 style="margin-bottom: var(--space-2);">Order #
                                <?= $viewOrder['id'] ?>
                            </h2>
                            <p style="color: var(--color-gray-500);">
                                <?= formatDate($viewOrder['created_at']) ?>
                            </p>
                        </div>
                        <span class="badge <?= getStatusBadgeClass($viewOrder['status']) ?>"
                            data-order-id="<?= $viewOrder['id'] ?>"
                            style="font-size: var(--text-sm); padding: var(--space-2) var(--space-4);">
                            <?= ucfirst($viewOrder['status']) ?>
                        </span>
                    </div>


                    <div
                        style="display: flex; justify-content: space-between; margin-bottom: var(--space-8); padding: var(--space-6); background: var(--color-secondary-light); border-radius: var(--radius-xl);">
                        <?php
                        $statuses = ['pending', 'preparing', 'ready', 'completed'];
                        $currentIndex = array_search($viewOrder['status'], $statuses);
                        foreach ($statuses as $index => $status):
                            $isActive = $index <= $currentIndex && $viewOrder['status'] !== 'cancelled';
                            $isCurrent = $status === $viewOrder['status'];
                            ?>
                            <div style="text-align: center; flex: 1; position: relative;">
                                <div
                                    style="width: 40px; height: 40px; margin: 0 auto var(--space-2); border-radius: var(--radius-full); background: <?= $isActive ? 'var(--color-primary)' : 'var(--color-gray-300)' ?>; display: flex; align-items: center; justify-content: center; color: white;">
                                    <?php if ($isActive && !$isCurrent): ?>
                                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                            stroke-width="3">
                                            <polyline points="20 6 9 17 4 12"></polyline>
                                        </svg>
                                    <?php else: ?>
                                        <?= $index + 1 ?>
                                    <?php endif; ?>
                                </div>
                                <div
                                    style="font-size: var(--text-sm); font-weight: <?= $isCurrent ? '600' : '400' ?>; color: <?= $isActive ? 'var(--color-primary)' : 'var(--color-gray-400)' ?>;">
                                    <?= ucfirst($status) ?>
                                </div>
                                <?php if ($index < count($statuses) - 1): ?>
                                    <div
                                        style="position: absolute; top: 20px; left: 50%; width: 100%; height: 2px; background: <?= $index < $currentIndex ? 'var(--color-primary)' : 'var(--color-gray-300)' ?>;">
                                    </div>
                                <?php endif; ?>
                            </div>
                        <?php endforeach; ?>
                    </div>

                    <?php if ($viewOrder['status'] === 'cancelled'): ?>
                        <div class="alert alert-error" style="margin-bottom: var(--space-6);">
                            This order has been cancelled.
                        </div>
                    <?php endif; ?>


                    <div
                        style="display: grid; grid-template-columns: repeat(2, 1fr); gap: var(--space-6); margin-bottom: var(--space-6);">
                        <div>
                            <h4
                                style="font-size: var(--text-sm); color: var(--color-gray-500); margin-bottom: var(--space-2);">
                                Order Type</h4>
                            <p style="font-weight: 500;">
                                <?= ucfirst($viewOrder['delivery_type']) ?>
                            </p>
                        </div>
                        <?php if ($viewOrder['delivery_type'] === 'delivery' && $viewOrder['delivery_address']): ?>
                            <div>
                                <h4
                                    style="font-size: var(--text-sm); color: var(--color-gray-500); margin-bottom: var(--space-2);">
                                    Delivery Address</h4>
                                <p>
                                    <?= h($viewOrder['delivery_address']) ?>
                                </p>
                            </div>
                        <?php endif; ?>
                        <?php if ($viewOrder['notes']): ?>
                            <div style="grid-column: span 2;">
                                <h4
                                    style="font-size: var(--text-sm); color: var(--color-gray-500); margin-bottom: var(--space-2);">
                                    Order Notes</h4>
                                <p>
                                    <?= h($viewOrder['notes']) ?>
                                </p>
                            </div>
                        <?php endif; ?>
                    </div>


                    <h3 style="margin-bottom: var(--space-4);">Order Items</h3>
                    <?php foreach ($viewOrder['items'] as $item): ?>
                        <div class="cart-item" style="padding: var(--space-4) 0;">
                            <div class="mini-product-image">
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
                                <div style="font-size: var(--text-sm); color: var(--color-gray-500);">
                                    <?= formatPrice($item['price_snapshot']) ?> ×
                                    <?= $item['quantity'] ?>
                                </div>
                            </div>
                            <div class="cart-item-price">
                                <?= formatPrice($item['price_snapshot'] * $item['quantity']) ?>
                            </div>
                        </div>
                    <?php endforeach; ?>


                    <div
                        style="display: flex; justify-content: space-between; font-size: var(--text-xl); font-weight: 700; padding-top: var(--space-6); margin-top: var(--space-4); border-top: 2px solid var(--color-gray-200);">
                        <span>Total</span>
                        <span style="color: var(--color-primary);">
                            <?= formatPrice($viewOrder['total']) ?>
                        </span>
                    </div>
                </div>
            </div>

        <?php elseif (empty($orders)): ?>

            <div class="empty-state">
                <div class="empty-state-icon">📦</div>
                <h3>No Orders Yet</h3>
                <p>You haven't placed any orders yet. Start shopping to see your order history here!</p>
                <a href="<?= WEB_ROOT ?>/public/menu.php" class="btn btn-primary">Browse Menu</a>
            </div>

        <?php else: ?>

            <div style="max-width: 900px; margin: 0 auto;">
                <table class="orders-table">
                    <thead>
                        <tr>
                            <th>Order #</th>
                            <th>Date</th>
                            <th>Items</th>
                            <th>Total</th>
                            <th>Status</th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($orders as $order): ?>
                            <tr>
                                <td><strong>#
                                        <?= $order['id'] ?>
                                    </strong></td>
                                <td>
                                    <?= date('M d, Y', strtotime($order['created_at'])) ?>
                                </td>
                                <td>
                                    <?php
                                    $orderDetails = getOrderDetails($order['id'], $userId);
                                    echo count($orderDetails['items']) . ' item' . (count($orderDetails['items']) > 1 ? 's' : '');
                                    ?>
                                </td>
                                <td><strong>
                                        <?= formatPrice($order['total']) ?>
                                    </strong></td>
                                <td>
                                    <span class="badge <?= getStatusBadgeClass($order['status']) ?>"
                                        data-order-id="<?= $order['id'] ?>">
                                        <?= ucfirst($order['status']) ?>
                                    </span>
                                </td>
                                <td>
                                    <a href="<?= WEB_ROOT ?>/public/orders.php?id=<?= $order['id'] ?>"
                                        class="btn btn-sm btn-secondary">
                                        View Details
                                    </a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </div>
    </div>
</section>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        const badges = document.querySelectorAll('.badge[data-order-id]');
        if (badges.length === 0) return;

        const ids = Array.from(badges).map(b => b.dataset.orderId).join(',');

        function getStatusBadgeClass(status) {
            const map = {
                'pending': 'badge-warning',
                'preparing': 'badge-info',
                'ready': 'badge-primary',
                'completed': 'badge-success',
                'cancelled': 'badge-danger'
            };
            return map[status] || 'badge-secondary';
        }

        setInterval(() => {
            fetch(`<?= WEB_ROOT ?>/api/orders.php?action=get_statuses&ids=${ids}`)
                .then(res => res.json())
                .then(data => {
                    if (!Array.isArray(data)) return;

                    let shouldReload = false;

                    data.forEach(order => {
                        const badge = document.querySelector(`.badge[data-order-id="${order.id}"]`);
                        if (badge) {
                            const currentStatusText = badge.textContent.trim().toLowerCase();
                            if (currentStatusText !== order.status) {
                                // If we are in single view (timeline exists), reload to update timeline
                                if (document.querySelector('.cart-section')) {
                                    shouldReload = true;
                                    return;
                                }

                                // Otherwise update badge in place
                                badge.textContent = order.status.charAt(0).toUpperCase() + order.status.slice(1);
                                badge.className = 'badge ' + getStatusBadgeClass(order.status);

                                // Optional: Flash effect
                                badge.style.opacity = '0';
                                setTimeout(() => badge.style.opacity = '1', 200);
                            }
                        }
                    });

                    if (shouldReload) {
                        location.reload();
                    }
                })
                .catch(err => console.error('Polling error:', err));
        }, 5000);
    });
</script>

<?php require_once dirname(__DIR__) . '/includes/footer.php'; ?>