<?php


$pageTitle = 'Orders';

require_once dirname(__DIR__) . '/config/db.php';
require_once dirname(__DIR__) . '/includes/functions.php';

initSession();

if (!isAdmin()) {
    redirect(WEB_ROOT . '/admin/login.php');
}

$pdo = getDbConnection();


if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    header('Content-Type: application/json');

    if (!validateCsrfToken($_POST['csrf_token'] ?? '')) {
        echo json_encode(['success' => false, 'message' => 'Invalid request']);
        exit;
    }

    $action = $_POST['action'] ?? '';

    if ($action === 'update_status') {
        $orderId = (int) ($_POST['order_id'] ?? 0);
        $status = $_POST['status'] ?? '';

        $validStatuses = ['pending', 'preparing', 'ready', 'completed', 'cancelled'];

        if ($orderId > 0 && in_array($status, $validStatuses)) {
            try {
                $stmt = $pdo->prepare("UPDATE orders SET status = ? WHERE id = ?");
                $stmt->execute([$status, $orderId]);
                echo json_encode(['success' => true]);
            } catch (Exception $e) {
                echo json_encode(['success' => false, 'message' => 'Database error']);
            }
        } else {
            echo json_encode(['success' => false, 'message' => 'Invalid data']);
        }
        exit;
    }
}


$statusFilter = $_GET['status'] ?? '';
$orderId = (int) ($_GET['id'] ?? 0);


$orders = [];
$viewOrder = null;

if ($orderId > 0) {

    $stmt = $pdo->prepare(
        "SELECT o.*, u.name as customer_name, u.email as customer_email, u.phone as customer_phone 
         FROM orders o 
         JOIN users u ON o.user_id = u.id 
         WHERE o.id = ?"
    );
    $stmt->execute([$orderId]);
    $viewOrder = $stmt->fetch();

    if ($viewOrder) {

        $stmt = $pdo->prepare(
            "SELECT oi.*, p.name, p.image 
             FROM order_items oi 
             JOIN products p ON oi.product_id = p.id 
             WHERE oi.order_id = ?"
        );
        $stmt->execute([$orderId]);
        $viewOrder['items'] = $stmt->fetchAll();
    }
} else {

    $sql = "SELECT o.*, u.name as customer_name 
            FROM orders o 
            JOIN users u ON o.user_id = u.id";
    $params = [];

    if (!empty($statusFilter)) {
        $sql .= " WHERE o.status = ?";
        $params[] = $statusFilter;
    }

    $sql .= " ORDER BY o.created_at DESC";

    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);
    $orders = $stmt->fetchAll();
}

require_once __DIR__ . '/includes/admin_header.php';
?>

<header class="admin-header">
    <h1 class="admin-title">
        <?= $viewOrder ? 'Order #' . $viewOrder['id'] : 'Orders' ?>
    </h1>
    <?php if ($viewOrder): ?>
        <a href="<?= WEB_ROOT ?>/admin/orders.php" class="btn btn-secondary">← Back to Orders</a>
    <?php endif; ?>
</header>

<div class="admin-content">
    <?php if ($viewOrder): ?>

        <div style="display: grid; grid-template-columns: 2fr 1fr; gap: var(--space-6);">

            <div class="admin-card">
                <div class="admin-card-header">
                    <h3 class="admin-card-title">Order Items</h3>
                </div>
                <div class="admin-card-body" style="padding: 0;">
                    <table class="admin-table">
                        <thead>
                            <tr>
                                <th>Product</th>
                                <th>Size</th>
                                <th>Price</th>
                                <th>Qty</th>
                                <th>Total</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($viewOrder['items'] as $item): ?>
                                <tr>
                                    <td>
                                        <div class="product-cell">
                                            <div class="product-image">
                                                <img src="<?= h($item['image']) ?>" alt="<?= h($item['name']) ?>"
                                                    onerror="this.src='<?= WEB_ROOT ?>/assets/images/product-placeholder.jpg'">
                                            </div>
                                            <strong>
                                                <?= h($item['name']) ?>
                                            </strong>
                                        </div>
                                    </td>
                                    <td>
                                        <?= h($item['size']) ?: '—' ?>
                                    </td>
                                    <td>
                                        <?= formatPrice($item['price_snapshot']) ?>
                                    </td>
                                    <td>
                                        <?= $item['quantity'] ?>
                                    </td>
                                    <td><strong>
                                            <?= formatPrice($item['price_snapshot'] * $item['quantity']) ?>
                                        </strong></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                        <tfoot>
                            <tr>
                                <td colspan="4" style="text-align: right;"><strong>Order Total:</strong></td>
                                <td><strong style="font-size: var(--text-lg); color: var(--color-primary);">
                                        <?= formatPrice($viewOrder['total']) ?>
                                    </strong></td>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </div>


            <div>

                <div class="admin-card" style="margin-bottom: var(--space-6);">
                    <div class="admin-card-header">
                        <h3 class="admin-card-title">Order Status</h3>
                    </div>
                    <div class="admin-card-body">
                        <input type="hidden" name="csrf_token" value="<?= generateCsrfToken() ?>">
                        <select class="status-select <?= $viewOrder['status'] ?>" data-order-id="<?= $viewOrder['id'] ?>"
                            style="width: 100%; padding: var(--space-3);">
                            <option value="pending" <?= $viewOrder['status'] === 'pending' ? 'selected' : '' ?>>Pending
                            </option>
                            <option value="preparing" <?= $viewOrder['status'] === 'preparing' ? 'selected' : '' ?>>Preparing
                            </option>
                            <option value="ready" <?= $viewOrder['status'] === 'ready' ? 'selected' : '' ?>>Ready</option>
                            <option value="completed" <?= $viewOrder['status'] === 'completed' ? 'selected' : '' ?>>Completed
                            </option>
                            <option value="cancelled" <?= $viewOrder['status'] === 'cancelled' ? 'selected' : '' ?>>Cancelled
                            </option>
                        </select>
                        <p style="font-size: var(--text-sm); color: var(--color-gray-500); margin-top: var(--space-2);">
                            Select a status to update the order
                        </p>
                    </div>
                </div>


                <div class="admin-card" style="margin-bottom: var(--space-6);">
                    <div class="admin-card-header">
                        <h3 class="admin-card-title">Customer</h3>
                    </div>
                    <div class="admin-card-body">
                        <div
                            style="display: flex; align-items: center; gap: var(--space-3); margin-bottom: var(--space-4);">
                            <div class="order-avatar">
                                <?= strtoupper(substr($viewOrder['customer_name'], 0, 1)) ?>
                            </div>
                            <div>
                                <strong>
                                    <?= h($viewOrder['customer_name']) ?>
                                </strong>
                                <div style="font-size: var(--text-sm); color: var(--color-gray-500);">
                                    <?= h($viewOrder['customer_email']) ?>
                                </div>
                            </div>
                        </div>
                        <div style="font-size: var(--text-sm); color: var(--color-gray-600);">
                            <div style="margin-bottom: var(--space-2);">
                                <strong>Phone:</strong>
                                <?= h($viewOrder['customer_phone']) ?>
                            </div>
                        </div>
                    </div>
                </div>


                <div class="admin-card">
                    <div class="admin-card-header">
                        <h3 class="admin-card-title">Delivery Info</h3>
                    </div>
                    <div class="admin-card-body">
                        <div style="margin-bottom: var(--space-3);">
                            <strong>Type:</strong>
                            <span
                                class="badge <?= $viewOrder['delivery_type'] === 'delivery' ? 'badge-info' : 'badge-primary' ?>">
                                <?= ucfirst($viewOrder['delivery_type']) ?>
                            </span>
                        </div>

                        <?php if ($viewOrder['delivery_type'] === 'delivery'): ?>
                            <div style="margin-bottom: var(--space-3);">
                                <strong>Address:</strong>
                                <p style="margin-top: var(--space-1); color: var(--color-gray-600);">
                                    <?= h($viewOrder['delivery_address']) ?>
                                </p>
                            </div>
                            <div style="margin-bottom: var(--space-3);">
                                <strong>Contact:</strong>
                                <?= h($viewOrder['delivery_phone']) ?>
                            </div>
                        <?php endif; ?>

                        <?php if ($viewOrder['notes']): ?>
                            <div>
                                <strong>Notes:</strong>
                                <p style="margin-top: var(--space-1); color: var(--color-gray-600); font-style: italic;">
                                    "
                                    <?= h($viewOrder['notes']) ?>"
                                </p>
                            </div>
                        <?php endif; ?>

                        <div
                            style="margin-top: var(--space-4); padding-top: var(--space-4); border-top: 1px solid var(--color-gray-200); font-size: var(--text-sm); color: var(--color-gray-500);">
                            Ordered:
                            <?= formatDate($viewOrder['created_at']) ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>

    <?php else: ?>



        <div style="margin-bottom: var(--space-6);">
            <div style="display: flex; gap: var(--space-2); flex-wrap: wrap;">
                <a href="<?= WEB_ROOT ?>/admin/orders.php"
                    class="btn btn-sm <?= empty($statusFilter) ? 'btn-primary' : 'btn-secondary' ?>">
                    All Orders
                </a>
                <a href="<?= WEB_ROOT ?>/admin/orders.php?status=pending"
                    class="btn btn-sm <?= $statusFilter === 'pending' ? 'btn-primary' : 'btn-secondary' ?>">
                    Pending
                </a>
                <a href="<?= WEB_ROOT ?>/admin/orders.php?status=preparing"
                    class="btn btn-sm <?= $statusFilter === 'preparing' ? 'btn-primary' : 'btn-secondary' ?>">
                    Preparing
                </a>
                <a href="<?= WEB_ROOT ?>/admin/orders.php?status=ready"
                    class="btn btn-sm <?= $statusFilter === 'ready' ? 'btn-primary' : 'btn-secondary' ?>">
                    Ready
                </a>
                <a href="<?= WEB_ROOT ?>/admin/orders.php?status=completed"
                    class="btn btn-sm <?= $statusFilter === 'completed' ? 'btn-primary' : 'btn-secondary' ?>">
                    Completed
                </a>
                <a href="<?= WEB_ROOT ?>/admin/orders.php?status=cancelled"
                    class="btn btn-sm <?= $statusFilter === 'cancelled' ? 'btn-primary' : 'btn-secondary' ?>">
                    Cancelled
                </a>
            </div>
        </div>

        <div class="admin-card">
            <div class="admin-card-body" style="padding: 0;">
                <?php if (empty($orders)): ?>
                    <div style="padding: var(--space-8); text-align: center; color: var(--color-gray-500);">
                        No orders found.
                    </div>
                <?php else: ?>
                    <input type="hidden" name="csrf_token" value="<?= generateCsrfToken() ?>">
                    <table class="admin-table">
                        <thead>
                            <tr>
                                <th>Order ID</th>
                                <th>Customer</th>
                                <th>Date</th>
                                <th>Type</th>
                                <th>Total</th>
                                <th>Status</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($orders as $order): ?>
                                <tr>
                                    <td><strong>#
                                            <?= $order['id'] ?>
                                        </strong></td>
                                    <td>
                                        <div class="order-info">
                                            <div class="order-avatar" style="width: 32px; height: 32px; font-size: var(--text-sm);">
                                                <?= strtoupper(substr($order['customer_name'], 0, 1)) ?>
                                            </div>
                                            <span>
                                                <?= h($order['customer_name']) ?>
                                            </span>
                                        </div>
                                    </td>
                                    <td>
                                        <?= date('M d, Y', strtotime($order['created_at'])) ?><br>
                                        <span style="font-size: var(--text-xs); color: var(--color-gray-500);">
                                            <?= date('h:i A', strtotime($order['created_at'])) ?>
                                        </span>
                                    </td>
                                    <td>
                                        <span
                                            class="badge <?= $order['delivery_type'] === 'delivery' ? 'badge-info' : 'badge-primary' ?>">
                                            <?= ucfirst($order['delivery_type']) ?>
                                        </span>
                                    </td>
                                    <td><strong>
                                            <?= formatPrice($order['total']) ?>
                                        </strong></td>
                                    <td>
                                        <select class="status-select <?= $order['status'] ?>" data-order-id="<?= $order['id'] ?>">
                                            <option value="pending" <?= $order['status'] === 'pending' ? 'selected' : '' ?>>Pending
                                            </option>
                                            <option value="preparing" <?= $order['status'] === 'preparing' ? 'selected' : '' ?>>
                                                Preparing</option>
                                            <option value="ready" <?= $order['status'] === 'ready' ? 'selected' : '' ?>>Ready</option>
                                            <option value="completed" <?= $order['status'] === 'completed' ? 'selected' : '' ?>>
                                                Completed</option>
                                            <option value="cancelled" <?= $order['status'] === 'cancelled' ? 'selected' : '' ?>>
                                                Cancelled</option>
                                        </select>
                                    </td>
                                    <td>
                                        <a href="<?= WEB_ROOT ?>/admin/orders.php?id=<?= $order['id'] ?>" class="btn-view"
                                            title="View Details">
                                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                                stroke-width="2">
                                                <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"></path>
                                                <circle cx="12" cy="12" r="3"></circle>
                                            </svg>
                                        </a>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                <?php endif; ?>
            </div>
        </div>
    <?php endif; ?>
</div>

<?php require_once __DIR__ . '/includes/admin_footer.php'; ?>