<?php

require_once dirname(__DIR__) . '/config/db.php';
require_once dirname(__DIR__) . '/includes/functions.php';

header('Content-Type: application/json');

initSession();

if (!isLoggedIn()) {
    http_response_code(401);
    echo json_encode(['error' => 'Unauthorized']);
    exit;
}

$action = $_GET['action'] ?? '';
$pdo = getDbConnection();

try {
    if ($action === 'get_statuses') {


        $ids = isset($_GET['ids']) ? array_map('intval', explode(',', $_GET['ids'])) : [];
        if (empty($ids)) {
            echo json_encode([]);
            exit;
        }


        $userId = getCurrentUserId();


        $placeholders = str_repeat('?,', count($ids) - 1) . '?';
        $sql = "SELECT id, status FROM orders WHERE id IN ($placeholders) AND user_id = ?";


        $params = $ids;
        $params[] = $userId;

        $stmt = $pdo->prepare($sql);
        $stmt->execute($params);
        $orders = $stmt->fetchAll(PDO::FETCH_ASSOC);

        echo json_encode($orders);

    } elseif ($action === 'get_latest') {

        if (!isAdmin()) {
            http_response_code(403);
            echo json_encode(['error' => 'Forbidden']);
            exit;
        }

        $lastId = isset($_GET['last_id']) ? (int) $_GET['last_id'] : 0;

        $stmt = $pdo->prepare("
            SELECT o.*, u.name as customer_name 
            FROM orders o 
            JOIN users u ON o.user_id = u.id 
            WHERE o.id > ? 
            ORDER BY o.id DESC
        ");
        $stmt->execute([$lastId]);
        $newOrders = $stmt->fetchAll(PDO::FETCH_ASSOC);


        foreach ($newOrders as &$order) {
            $order['formatted_total'] = formatPrice($order['total']);
            $order['formatted_date'] = date('M j, Y g:i A', strtotime($order['created_at']));
        }

        echo json_encode($newOrders);
    } else {
        echo json_encode(['error' => 'Invalid action']);
    }

} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(['error' => $e->getMessage()]);
}
