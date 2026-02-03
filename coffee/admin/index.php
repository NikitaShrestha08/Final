<?php


$pageTitle = 'Dashboard';

require_once dirname(__DIR__) . '/config/db.php';


$pdo = getDbConnection();


$stmt = $pdo->query("SELECT COUNT(*) FROM orders");
$totalOrders = $stmt->fetchColumn();


$stmt = $pdo->query("SELECT COUNT(*) FROM orders WHERE DATE(created_at) = CURDATE()");
$todayOrders = $stmt->fetchColumn();


$stmt = $pdo->query("SELECT COALESCE(SUM(total), 0) FROM orders WHERE status != 'cancelled'");
$totalRevenue = $stmt->fetchColumn();


$stmt = $pdo->query("SELECT COALESCE(SUM(total), 0) FROM orders WHERE DATE(created_at) = CURDATE() AND status != 'cancelled'");
$todayRevenue = $stmt->fetchColumn();


$stmt = $pdo->query("SELECT COUNT(*) FROM users WHERE role = 'user'");
$totalCustomers = $stmt->fetchColumn();


$stmt = $pdo->query("SELECT COUNT(*) FROM products");
$totalProducts = $stmt->fetchColumn();


$stmt = $pdo->query("SELECT COUNT(*) FROM orders WHERE status = 'pending'");
$pendingOrders = $stmt->fetchColumn();


$stmt = $pdo->query(
    "SELECT o.*, u.name as customer_name 
     FROM orders o 
     JOIN users u ON o.user_id = u.id 
     ORDER BY o.created_at DESC 
     LIMIT 5"
);
$recentOrders = $stmt->fetchAll();


$stmt = $pdo->query(
    "SELECT status, COUNT(*) as count FROM orders GROUP BY status"
);
$ordersByStatus = [];
while ($row = $stmt->fetch()) {
    $ordersByStatus[$row['status']] = $row['count'];
}

require_once __DIR__ . '/includes/admin_header.php';
?>

<!-- Admin Header -->
<header class="admin-header">
    <h1 class="admin-title">Dashboard</h1>
    <div style="display: flex; align-items: center; gap: var(--space-4);">
        <span style="color: var(--color-gray-500);">
            <?= date('l, F j, Y') ?>
        </span>
    </div>
</header>

<div class="admin-content">
    <!-- Stats Grid -->
    <div class="stats-grid">
        <div class="stat-card">
            <div class="stat-icon blue">
                <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path d="M6 2L3 6v14a2 2 0 002 2h14a2 2 0 002-2V6l-3-4z"></path>
                    <line x1="3" y1="6" x2="21" y2="6"></line>
                    <path d="M16 10a4 4 0 01-8 0"></path>
                </svg>
            </div>
            <div class="stat-content">
                <div class="stat-value">
                    <?= number_format($totalOrders) ?>
                </div>
                <div class="stat-label">Total Orders</div>
                <div class="stat-change up">+
                    <?= $todayOrders ?> today
                </div>
            </div>
        </div>

        <div class="stat-card">
            <div class="stat-icon green">
                <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <line x1="12" y1="1" x2="12" y2="23"></line>
                    <path d="M17 5H9.5a3.5 3.5 0 000 7h5a3.5 3.5 0 010 7H6"></path>
                </svg>
            </div>
            <div class="stat-content">
                <div class="stat-value">
                    <?= formatPrice($totalRevenue) ?>
                </div>
                <div class="stat-label">Total Revenue</div>
                <div class="stat-change up">+
                    <?= formatPrice($todayRevenue) ?> today
                </div>
            </div>
        </div>

        <div class="stat-card">
            <div class="stat-icon purple">
                <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path d="M17 21v-2a4 4 0 00-4-4H5a4 4 0 00-4 4v2"></path>
                    <circle cx="9" cy="7" r="4"></circle>
                    <path d="M23 21v-2a4 4 0 00-3-3.87"></path>
                    <path d="M16 3.13a4 4 0 010 7.75"></path>
                </svg>
            </div>
            <div class="stat-content">
                <div class="stat-value">
                    <?= number_format($totalCustomers) ?>
                </div>
                <div class="stat-label">Total Customers</div>
            </div>
        </div>

        <div class="stat-card">
            <div class="stat-icon orange">
                <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <circle cx="12" cy="12" r="10"></circle>
                    <polyline points="12 6 12 12 16 14"></polyline>
                </svg>
            </div>
            <div class="stat-content">
                <div class="stat-value">
                    <?= $pendingOrders ?>
                </div>
                <div class="stat-label">Pending Orders</div>
                <?php if ($pendingOrders > 0): ?>
                    <div class="stat-change" style="color: var(--color-warning);">Needs attention</div>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <!-- Main Content Grid -->
    <div style="display: grid; grid-template-columns: 2fr 1fr; gap: var(--space-6);">
        <!-- Recent Orders -->
        <div class="admin-card">
            <div class="admin-card-header">
                <h3 class="admin-card-title">Recent Orders</h3>
                <a href="<?= WEB_ROOT ?>/admin/orders.php" class="btn btn-sm btn-secondary">View All</a>
            </div>
            <div class="admin-card-body" style="padding: 0;" id="recent-orders-list"
                data-latest-id="<?= $recentOrders[0]['id'] ?? 0 ?>">
                <?php if (empty($recentOrders)): ?>
                    <div style="padding: var(--space-8); text-align: center; color: var(--color-gray-500);">
                        No orders yet
                    </div>
                <?php else: ?>
                    <?php foreach ($recentOrders as $order): ?>
                        <div class="recent-order">
                            <div class="order-info">
                                <div class="order-avatar">
                                    <?= strtoupper(substr($order['customer_name'], 0, 1)) ?>
                                </div>
                                <div class="order-details">
                                    <h4>Order #
                                        <?= $order['id'] ?> -
                                        <?= h($order['customer_name']) ?>
                                    </h4>
                                    <p>
                                        <?= date('M d, Y h:i A', strtotime($order['created_at'])) ?>
                                    </p>
                                </div>
                            </div>
                            <div style="display: flex; align-items: center; gap: var(--space-4);">
                                <span class="badge <?= getStatusBadgeClass($order['status']) ?>">
                                    <?= ucfirst($order['status']) ?>
                                </span>
                                <span class="order-amount">
                                    <?= formatPrice($order['total']) ?>
                                </span>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>
        </div>

        <!-- Order Status Summary -->
        <div class="admin-card">
            <div class="admin-card-header">
                <h3 class="admin-card-title">Order Status</h3>
            </div>
            <div class="admin-card-body">
                <div style="display: flex; flex-direction: column; gap: var(--space-4);">
                    <?php
                    $statuses = [
                        'pending' => ['label' => 'Pending', 'color' => 'var(--color-warning)'],
                        'preparing' => ['label' => 'Preparing', 'color' => 'var(--color-info)'],
                        'ready' => ['label' => 'Ready', 'color' => 'var(--color-primary)'],
                        'completed' => ['label' => 'Completed', 'color' => 'var(--color-success)'],
                        'cancelled' => ['label' => 'Cancelled', 'color' => 'var(--color-danger)']
                    ];
                    $maxCount = max($ordersByStatus ?: [1]);
                    foreach ($statuses as $status => $info):
                        $count = $ordersByStatus[$status] ?? 0;
                        $percentage = $totalOrders > 0 ? ($count / $totalOrders) * 100 : 0;
                        ?>
                        <div>
                            <div style="display: flex; justify-content: space-between; margin-bottom: var(--space-1);">
                                <span style="font-weight: 500;">
                                    <?= $info['label'] ?>
                                </span>
                                <span style="color: var(--color-gray-500);">
                                    <?= $count ?>
                                </span>
                            </div>
                            <div
                                style="height: 8px; background: var(--color-gray-200); border-radius: var(--radius-full); overflow: hidden;">
                                <div
                                    style="height: 100%; width: <?= $percentage ?>%; background: <?= $info['color'] ?>; border-radius: var(--radius-full); transition: width 0.5s ease;">
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
    </div>

    <!-- Quick Actions -->
    <div class="admin-card" style="margin-top: var(--space-6);">
        <div class="admin-card-header">
            <h3 class="admin-card-title">Quick Actions</h3>
        </div>
        <div class="admin-card-body">
            <div style="display: flex; gap: var(--space-4); flex-wrap: wrap;">
                <a href="<?= WEB_ROOT ?>/admin/products.php?action=add" class="btn btn-primary">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <line x1="12" y1="5" x2="12" y2="19"></line>
                        <line x1="5" y1="12" x2="19" y2="12"></line>
                    </svg>
                    Add New Product
                </a>
                <a href="<?= WEB_ROOT ?>/admin/categories.php?action=add" class="btn btn-secondary">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <line x1="12" y1="5" x2="12" y2="19"></line>
                        <line x1="5" y1="12" x2="19" y2="12"></line>
                    </svg>
                    Add New Category
                </a>
                <a href="<?= WEB_ROOT ?>/admin/orders.php?status=pending" class="btn btn-secondary">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <circle cx="12" cy="12" r="10"></circle>
                        <polyline points="12 6 12 12 16 14"></polyline>
                    </svg>
                    View Pending Orders
                </a>
            </div>
        </div>
    </div>
</div>

</div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        const listContainer = document.getElementById('recent-orders-list');
        if (!listContainer) return;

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

        function formatPrice(amount) {
            return '$' + parseFloat(amount).toFixed(2);
        }

        setInterval(() => {
            const lastId = listContainer.dataset.latestId || 0;

            fetch(`<?= WEB_ROOT ?>/api/orders.php?action=get_latest&last_id=${lastId}`)
                .then(res => res.json())
                .then(data => {
                    if (!Array.isArray(data) || data.length === 0) return;

                    // Update latest ID
                    listContainer.dataset.latestId = data[0].id;

                    // Remove "No orders yet" if present
                    const emptyState = listContainer.querySelector('.text-center'); // simple check
                    if (listContainer.innerText.trim() === 'No orders yet') {
                        listContainer.innerHTML = '';
                    }

                    // Append new orders (reversed because we prepend)
                    // Actually data is DESC (newest first). So iterate backwards to prepend oldest of the new batch first? 
                    // No, iterate backwards (oldest new -> newest new) and prepend each to top.
                    // data = [ID 102, ID 101] (assuming existing is 100)
                    // Prepend 101, then Prepend 102. Result: 102, 101, 100. Correct.

                    for (let i = data.length - 1; i >= 0; i--) {
                        const order = data[i];

                        const div = document.createElement('div');
                        div.className = 'recent-order';
                        div.style.backgroundColor = '#fffbeb'; // Highlight new
                        div.style.transition = 'background-color 2s ease';

                        div.innerHTML = `
                        <div class="order-info">
                            <div class="order-avatar">
                                ${order.customer_name.charAt(0).toUpperCase()}
                            </div>
                            <div class="order-details">
                                <h4>Order #${order.id} - ${order.customer_name}</h4>
                                <p>${order.formatted_date}</p>
                            </div>
                        </div>
                        <div style="display: flex; align-items: center; gap: var(--space-4);">
                            <span class="badge ${getStatusBadgeClass(order.status)}">
                                ${order.status.charAt(0).toUpperCase() + order.status.slice(1)}
                            </span>
                            <span class="order-amount">
                                ${formatPrice(order.total)}
                            </span>
                        </div>
                    `;

                        listContainer.prepend(div);

                        // Remove highlight after 2 seconds
                        setTimeout(() => {
                            div.style.backgroundColor = 'transparent';
                        }, 500);
                    }
                })
                .catch(console.error);
        }, 5000);
    });
</script>

<?php require_once __DIR__ . '/includes/admin_footer.php'; ?>