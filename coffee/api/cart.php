<?php


require_once dirname(__DIR__) . '/config/db.php';
require_once dirname(__DIR__) . '/includes/functions.php';

header('Content-Type: application/json');
initSession();


if (!isLoggedIn()) {
    jsonResponse(['success' => false, 'message' => 'Please login to continue', 'require_auth' => true], 401);
}


if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    jsonResponse(['success' => false, 'message' => 'Invalid request method'], 405);
}

$userId = getCurrentUserId();
$action = $_POST['action'] ?? '';

switch ($action) {
    case 'add':
        handleAddToCart($userId);
        break;
    case 'update':
        handleUpdateQuantity($userId);
        break;
    case 'remove':
        handleRemoveFromCart($userId);
        break;
    case 'clear':
        handleClearCart($userId);
        break;
    case 'get':
        handleGetCart($userId);
        break;
    default:
        jsonResponse(['success' => false, 'message' => 'Invalid action'], 400);
}


function handleAddToCart($userId)
{
    $productId = (int) ($_POST['product_id'] ?? 0);
    $quantity = max(1, (int) ($_POST['quantity'] ?? 1));
    $size = trim($_POST['size'] ?? '') ?: null;

    if (!$productId) {
        jsonResponse(['success' => false, 'message' => 'Invalid product']);
    }


    $product = getProduct($productId);
    if (!$product || !$product['available']) {
        jsonResponse(['success' => false, 'message' => 'Product not available']);
    }


    try {
        if (addToCart($userId, $productId, $quantity, $size)) {
            $cartCount = getCartCount($userId);
            $cartTotal = getCartTotal($userId);

            jsonResponse([
                'success' => true,
                'message' => 'Added to cart',
                'cart_count' => $cartCount,
                'cart_total' => $cartTotal
            ]);
        } else {
            jsonResponse(['success' => false, 'message' => 'Failed to add to cart']);
        }
    } catch (Exception $e) {
        error_log("Add to cart error: " . $e->getMessage());
        jsonResponse(['success' => false, 'message' => 'An error occurred'], 500);
    }
}


function handleUpdateQuantity($userId)
{
    $cartId = (int) ($_POST['cart_id'] ?? 0);
    $quantity = (int) ($_POST['quantity'] ?? 0);

    if (!$cartId) {
        jsonResponse(['success' => false, 'message' => 'Invalid cart item']);
    }

    try {
        if (updateCartQuantity($cartId, $userId, $quantity)) {
            $cartCount = getCartCount($userId);
            $cartTotal = getCartTotal($userId);


            $itemTotal = 0;
            if ($quantity > 0) {
                $pdo = getDbConnection();
                $stmt = $pdo->prepare(
                    "SELECT c.quantity * p.price as item_total 
                     FROM cart c 
                     JOIN products p ON c.product_id = p.id 
                     WHERE c.id = ? AND c.user_id = ?"
                );
                $stmt->execute([$cartId, $userId]);
                $result = $stmt->fetch();
                $itemTotal = $result ? $result['item_total'] : 0;
            }

            jsonResponse([
                'success' => true,
                'message' => $quantity > 0 ? 'Quantity updated' : 'Item removed',
                'cart_count' => $cartCount,
                'cart_total' => $cartTotal,
                'item_total' => $itemTotal
            ]);
        } else {
            jsonResponse(['success' => false, 'message' => 'Failed to update quantity']);
        }
    } catch (Exception $e) {
        error_log("Update cart error: " . $e->getMessage());
        jsonResponse(['success' => false, 'message' => 'An error occurred'], 500);
    }
}


function handleRemoveFromCart($userId)
{
    $cartId = (int) ($_POST['cart_id'] ?? 0);

    if (!$cartId) {
        jsonResponse(['success' => false, 'message' => 'Invalid cart item']);
    }

    try {
        if (removeFromCart($cartId, $userId)) {
            $cartCount = getCartCount($userId);
            $cartTotal = getCartTotal($userId);

            jsonResponse([
                'success' => true,
                'message' => 'Item removed',
                'cart_count' => $cartCount,
                'cart_total' => $cartTotal
            ]);
        } else {
            jsonResponse(['success' => false, 'message' => 'Failed to remove item']);
        }
    } catch (Exception $e) {
        error_log("Remove from cart error: " . $e->getMessage());
        jsonResponse(['success' => false, 'message' => 'An error occurred'], 500);
    }
}


function handleClearCart($userId)
{
    try {
        if (clearCart($userId)) {
            jsonResponse([
                'success' => true,
                'message' => 'Cart cleared',
                'cart_count' => 0,
                'cart_total' => 0
            ]);
        } else {
            jsonResponse(['success' => false, 'message' => 'Failed to clear cart']);
        }
    } catch (Exception $e) {
        error_log("Clear cart error: " . $e->getMessage());
        jsonResponse(['success' => false, 'message' => 'An error occurred'], 500);
    }
}


function handleGetCart($userId)
{
    try {
        $items = getCartItems($userId);
        $cartCount = getCartCount($userId);
        $cartTotal = getCartTotal($userId);

        jsonResponse([
            'success' => true,
            'items' => $items,
            'cart_count' => $cartCount,
            'cart_total' => $cartTotal
        ]);
    } catch (Exception $e) {
        error_log("Get cart error: " . $e->getMessage());
        jsonResponse(['success' => false, 'message' => 'An error occurred'], 500);
    }
}
