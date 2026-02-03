<?php


require_once dirname(__DIR__) . '/config/db.php';


function getCategories()
{
    $pdo = getDbConnection();
    $stmt = $pdo->query("SELECT * FROM categories ORDER BY name");
    return $stmt->fetchAll();
}


function getProducts($filters = [])
{
    $pdo = getDbConnection();
    $where = ["p.available = 1"];
    $params = [];

    if (!empty($filters['category_id'])) {
        $where[] = "p.category_id = ?";
        $params[] = $filters['category_id'];
    }

    if (!empty($filters['featured'])) {
        $where[] = "p.featured = 1";
    }

    if (!empty($filters['search'])) {
        $where[] = "(p.name LIKE ? OR p.description LIKE ? OR p.roast_type LIKE ?)";
        $searchTerm = '%' . $filters['search'] . '%';
        $params[] = $searchTerm;
        $params[] = $searchTerm;
        $params[] = $searchTerm;
    }

    $whereClause = implode(' AND ', $where);
    $limit = !empty($filters['limit']) ? "LIMIT " . (int) $filters['limit'] : "";

    $sql = "SELECT p.*, c.name as category_name 
            FROM products p 
            JOIN categories c ON p.category_id = c.id 
            WHERE $whereClause 
            ORDER BY p.featured DESC, p.created_at DESC 
            $limit";

    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);
    return $stmt->fetchAll();
}


function getProduct($id)
{
    $pdo = getDbConnection();
    $stmt = $pdo->prepare("SELECT p.*, c.name as category_name 
                           FROM products p 
                           JOIN categories c ON p.category_id = c.id 
                           WHERE p.id = ?");
    $stmt->execute([$id]);
    return $stmt->fetch();
}


function getFeaturedProducts($limit = 6)
{
    return getProducts(['featured' => true, 'limit' => $limit]);
}


function getCartItems($userId)
{
    $pdo = getDbConnection();
    $stmt = $pdo->prepare(
        "SELECT c.*, p.name, p.price, p.image, p.sizes 
         FROM cart c 
         JOIN products p ON c.product_id = p.id 
         WHERE c.user_id = ? 
         ORDER BY c.created_at DESC"
    );
    $stmt->execute([$userId]);
    return $stmt->fetchAll();
}


function getCartCount($userId)
{
    $pdo = getDbConnection();
    $stmt = $pdo->prepare("SELECT SUM(quantity) FROM cart WHERE user_id = ?");
    $stmt->execute([$userId]);
    return (int) $stmt->fetchColumn();
}


function getCartTotal($userId)
{
    $pdo = getDbConnection();
    $stmt = $pdo->prepare(
        "SELECT SUM(c.quantity * p.price) 
         FROM cart c 
         JOIN products p ON c.product_id = p.id 
         WHERE c.user_id = ?"
    );
    $stmt->execute([$userId]);
    return (float) $stmt->fetchColumn();
}


function addToCart($userId, $productId, $quantity = 1, $size = null)
{
    $pdo = getDbConnection();


    $stmt = $pdo->prepare(
        "SELECT id, quantity FROM cart 
         WHERE user_id = ? AND product_id = ? AND (size = ? OR (size IS NULL AND ? IS NULL))"
    );
    $stmt->execute([$userId, $productId, $size, $size]);
    $existing = $stmt->fetch();

    if ($existing) {

        $newQty = $existing['quantity'] + $quantity;
        $stmt = $pdo->prepare("UPDATE cart SET quantity = ? WHERE id = ?");
        return $stmt->execute([$newQty, $existing['id']]);
    } else {

        $stmt = $pdo->prepare(
            "INSERT INTO cart (user_id, product_id, quantity, size) VALUES (?, ?, ?, ?)"
        );
        return $stmt->execute([$userId, $productId, $quantity, $size]);
    }
}


function updateCartQuantity($cartId, $userId, $quantity)
{
    $pdo = getDbConnection();

    if ($quantity <= 0) {
        $stmt = $pdo->prepare("DELETE FROM cart WHERE id = ? AND user_id = ?");
        return $stmt->execute([$cartId, $userId]);
    }

    $stmt = $pdo->prepare("UPDATE cart SET quantity = ? WHERE id = ? AND user_id = ?");
    return $stmt->execute([$quantity, $cartId, $userId]);
}


function removeFromCart($cartId, $userId)
{
    $pdo = getDbConnection();
    $stmt = $pdo->prepare("DELETE FROM cart WHERE id = ? AND user_id = ?");
    return $stmt->execute([$cartId, $userId]);
}


function clearCart($userId)
{
    $pdo = getDbConnection();
    $stmt = $pdo->prepare("DELETE FROM cart WHERE user_id = ?");
    return $stmt->execute([$userId]);
}


function createOrder($userId, $deliveryType, $deliveryAddress = null, $deliveryPhone = null, $notes = null)
{
    $pdo = getDbConnection();


    $cartItems = getCartItems($userId);
    if (empty($cartItems)) {
        return false;
    }


    $total = getCartTotal($userId);

    try {
        $pdo->beginTransaction();


        $stmt = $pdo->prepare(
            "INSERT INTO orders (user_id, total, delivery_type, delivery_address, delivery_phone, notes) 
             VALUES (?, ?, ?, ?, ?, ?)"
        );
        $stmt->execute([$userId, $total, $deliveryType, $deliveryAddress, $deliveryPhone, $notes]);
        $orderId = $pdo->lastInsertId();


        $stmt = $pdo->prepare(
            "INSERT INTO order_items (order_id, product_id, quantity, size, price_snapshot) 
             VALUES (?, ?, ?, ?, ?)"
        );

        foreach ($cartItems as $item) {
            $stmt->execute([
                $orderId,
                $item['product_id'],
                $item['quantity'],
                $item['size'],
                $item['price']
            ]);
        }


        clearCart($userId);

        $pdo->commit();
        return $orderId;

    } catch (Exception $e) {
        $pdo->rollBack();
        error_log("Order creation failed: " . $e->getMessage());
        return false;
    }
}


function getUserOrders($userId)
{
    $pdo = getDbConnection();
    $stmt = $pdo->prepare(
        "SELECT * FROM orders WHERE user_id = ? ORDER BY created_at DESC"
    );
    $stmt->execute([$userId]);
    return $stmt->fetchAll();
}


function getOrderDetails($orderId, $userId = null)
{
    $pdo = getDbConnection();

    $sql = "SELECT * FROM orders WHERE id = ?";
    $params = [$orderId];

    if ($userId !== null) {
        $sql .= " AND user_id = ?";
        $params[] = $userId;
    }

    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);
    $order = $stmt->fetch();

    if (!$order) {
        return null;
    }


    $stmt = $pdo->prepare(
        "SELECT oi.*, p.name, p.image 
         FROM order_items oi 
         JOIN products p ON oi.product_id = p.id 
         WHERE oi.order_id = ?"
    );
    $stmt->execute([$orderId]);
    $order['items'] = $stmt->fetchAll();

    return $order;
}


function formatPrice($price)
{
    return '$' . number_format($price, 2);
}


function formatDate($date)
{
    return date('M d, Y h:i A', strtotime($date));
}


function getStatusBadgeClass($status)
{
    $classes = [
        'pending' => 'badge-warning',
        'preparing' => 'badge-info',
        'ready' => 'badge-primary',
        'completed' => 'badge-success',
        'cancelled' => 'badge-danger'
    ];
    return $classes[$status] ?? 'badge-secondary';
}


function validatePhone($phone)
{
    return preg_match('/^\d{10}$/', preg_replace('/[^0-9]/', '', $phone));
}


function validateEmail($email)
{
    return filter_var($email, FILTER_VALIDATE_EMAIL) !== false;
}
