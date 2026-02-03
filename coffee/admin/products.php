<?php


$pageTitle = 'Products';

require_once dirname(__DIR__) . '/config/db.php';
require_once dirname(__DIR__) . '/includes/functions.php';

initSession();


if (!isAdmin()) {
    redirect(WEB_ROOT . '/admin/login.php');
}

$pdo = getDbConnection();
$action = $_GET['action'] ?? 'list';
$productId = (int) ($_GET['id'] ?? 0);
$message = '';
$error = '';


if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!validateCsrfToken($_POST['csrf_token'] ?? '')) {
        $error = 'Invalid request.';
    } else {
        $postAction = $_POST['action'] ?? '';

        if ($postAction === 'save') {

            $name = trim($_POST['name'] ?? '');
            $categoryId = (int) ($_POST['category_id'] ?? 0);
            $description = trim($_POST['description'] ?? '');
            $price = (float) ($_POST['price'] ?? 0);
            $roastType = trim($_POST['roast_type'] ?? '');
            $sizes = trim($_POST['sizes'] ?? '');
            $featured = isset($_POST['featured']) ? 1 : 0;
            $available = isset($_POST['available']) ? 1 : 0;
            $editId = (int) ($_POST['product_id'] ?? 0);


            if (empty($name) || $categoryId <= 0 || $price <= 0) {
                $error = 'Please fill in all required fields.';
            } else {

                $image = trim($_POST['image'] ?? '');
                if (empty($image)) {
                    $image = 'https://i.pinimg.com/1200x/a8/9d/08/a89d089bf72d5b01503c8b194f41a386.jpg';
                }


                $sizesJson = null;
                if (!empty($sizes)) {
                    $sizesArray = array_map('trim', explode(',', $sizes));
                    $sizesJson = json_encode($sizesArray);
                }

                try {
                    if ($editId > 0) {

                        $stmt = $pdo->prepare(
                            "UPDATE products SET 
                             category_id = ?, name = ?, description = ?, price = ?, 
                             image = ?, sizes = ?, roast_type = ?, featured = ?, available = ?
                             WHERE id = ?"
                        );
                        $stmt->execute([
                            $categoryId,
                            $name,
                            $description,
                            $price,
                            $image,
                            $sizesJson,
                            $roastType,
                            $featured,
                            $available,
                            $editId
                        ]);
                        $message = 'Product updated successfully.';
                    } else {

                        $stmt = $pdo->prepare(
                            "INSERT INTO products 
                             (category_id, name, description, price, image, sizes, roast_type, featured, available)
                             VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)"
                        );
                        $stmt->execute([
                            $categoryId,
                            $name,
                            $description,
                            $price,
                            $image,
                            $sizesJson,
                            $roastType,
                            $featured,
                            $available
                        ]);
                        $message = 'Product created successfully.';
                    }

                    redirect(WEB_ROOT . '/admin/products.php?message=' . urlencode($message));

                } catch (Exception $e) {
                    error_log("Product save error: " . $e->getMessage());
                    $error = 'Failed to save product.';
                }
            }
        } elseif ($postAction === 'delete') {
            $deleteId = (int) ($_POST['product_id'] ?? 0);
            if ($deleteId > 0) {
                try {
                    $stmt = $pdo->prepare("DELETE FROM products WHERE id = ?");
                    $stmt->execute([$deleteId]);
                    redirect(WEB_ROOT . '/admin/products.php?message=' . urlencode('Product deleted successfully.'));
                } catch (Exception $e) {
                    $error = 'Failed to delete product.';
                }
            }
        }
    }
}


if (isset($_GET['message'])) {
    $message = $_GET['message'];
}


$categories = getCategories();
$products = [];
$editProduct = null;

if ($action === 'edit' && $productId > 0) {
    $stmt = $pdo->prepare("SELECT * FROM products WHERE id = ?");
    $stmt->execute([$productId]);
    $editProduct = $stmt->fetch();
    if (!$editProduct) {
        redirect(WEB_ROOT . '/admin/products.php');
    }
} elseif ($action === 'list') {
    $stmt = $pdo->query(
        "SELECT p.*, c.name as category_name 
         FROM products p 
         JOIN categories c ON p.category_id = c.id 
         ORDER BY p.created_at DESC"
    );
    $products = $stmt->fetchAll();
}

require_once __DIR__ . '/includes/admin_header.php';
?>

<header class="admin-header">
    <h1 class="admin-title">
        <?php if ($action === 'add'): ?>
            Add New Product
        <?php elseif ($action === 'edit'): ?>
            Edit Product
        <?php else: ?>
            Products
        <?php endif; ?>
    </h1>
    <?php if ($action === 'list'): ?>
        <a href="<?= WEB_ROOT ?>/admin/products.php?action=add" class="btn btn-primary">
            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <line x1="12" y1="5" x2="12" y2="19"></line>
                <line x1="5" y1="12" x2="19" y2="12"></line>
            </svg>
            Add Product
        </a>
    <?php else: ?>
        <a href="<?= WEB_ROOT ?>/admin/products.php" class="btn btn-secondary">← Back to Products</a>
    <?php endif; ?>
</header>

<div class="admin-content">
    <?php if ($message): ?>
        <div class="alert alert-success" style="margin-bottom: var(--space-6);">
            <?= h($message) ?>
        </div>
    <?php endif; ?>

    <?php if ($error): ?>
        <div class="alert alert-error" style="margin-bottom: var(--space-6);">
            <?= h($error) ?>
        </div>
    <?php endif; ?>

    <?php if ($action === 'add' || $action === 'edit'): ?>

        <div class="admin-card">
            <div class="admin-card-body">
                <form method="POST" action="" class="admin-form">
                    <?= csrfField() ?>
                    <input type="hidden" name="action" value="save">
                    <input type="hidden" name="product_id" value="<?= $editProduct['id'] ?? 0 ?>">

                    <div class="form-group">
                        <label class="form-label" for="name">Product Name *</label>
                        <input type="text" id="name" name="name" class="form-input"
                            value="<?= h($editProduct['name'] ?? '') ?>" required>
                    </div>

                    <div class="form-row">
                        <div class="form-group">
                            <label class="form-label" for="category_id">Category *</label>
                            <select id="category_id" name="category_id" class="form-input" required>
                                <option value="">Select category</option>
                                <?php foreach ($categories as $cat): ?>
                                    <option value="<?= $cat['id'] ?>" <?= ($editProduct['category_id'] ?? 0) == $cat['id'] ? 'selected' : '' ?>>
                                        <?= h($cat['name']) ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <div class="form-group">
                            <label class="form-label" for="price">Price ($) *</label>
                            <input type="number" id="price" name="price" class="form-input" step="0.01" min="0"
                                value="<?= h($editProduct['price'] ?? '') ?>" required>
                        </div>
                    </div>

                    <div class="form-group">
                        <label class="form-label" for="description">Description</label>
                        <textarea id="description" name="description" class="form-input"
                            rows="4"><?= h($editProduct['description'] ?? '') ?></textarea>
                    </div>

                    <div class="form-row">
                        <div class="form-group">
                            <label class="form-label" for="roast_type">Roast Type</label>
                            <select id="roast_type" name="roast_type" class="form-input">
                                <option value="">None</option>
                                <option value="Light Roast" <?= ($editProduct['roast_type'] ?? '') === 'Light Roast' ? 'selected' : '' ?>>Light Roast</option>
                                <option value="Medium Roast" <?= ($editProduct['roast_type'] ?? '') === 'Medium Roast' ? 'selected' : '' ?>>Medium Roast</option>
                                <option value="Dark Roast" <?= ($editProduct['roast_type'] ?? '') === 'Dark Roast' ? 'selected' : '' ?>>Dark Roast</option>
                            </select>
                        </div>

                        <div class="form-group">
                            <label class="form-label" for="sizes">Sizes (comma-separated)</label>
                            <input type="text" id="sizes" name="sizes" class="form-input" placeholder="Small, Medium, Large"
                                value="<?= h(implode(', ', json_decode($editProduct['sizes'] ?? '[]', true) ?: [])) ?>">
                        </div>
                    </div>

                    <div class="form-group">
                        <label class="form-label" for="image">Image URL</label>
                        <input type="url" id="image" name="image" class="form-input" 
                            placeholder="https://example.com/image.jpg (Leave empty for default)"
                            value="<?= h($editProduct['image'] ?? '') ?>">
                    </div>

                    <div class="form-group">
                        <label style="display: flex; align-items: center; gap: var(--space-2); cursor: pointer;">
                            <input type="checkbox" name="featured" value="1" <?= ($editProduct['featured'] ?? 0) ? 'checked' : '' ?>
                            style="width: 20px; height: 20px;">
                            <span>Featured product (show on homepage)</span>
                        </label>
                    </div>

                    <div class="form-group">
                        <label style="display: flex; align-items: center; gap: var(--space-2); cursor: pointer;">
                            <input type="checkbox" name="available" value="1" <?= ($editProduct['available'] ?? 1) ? 'checked' : '' ?>
                            style="width: 20px; height: 20px;">
                            <span>Available for purchase</span>
                        </label>
                    </div>

                    <div style="display: flex; gap: var(--space-4);">
                        <button type="submit" class="btn btn-primary">
                            <?= $editProduct ? 'Update Product' : 'Create Product' ?>
                        </button>
                        <a href="<?= WEB_ROOT ?>/admin/products.php" class="btn btn-secondary">Cancel</a>
                    </div>
                </form>
            </div>
        </div>

    <?php else: ?>

        <div class="admin-card">
            <div class="admin-card-body" style="padding: 0;">
                <?php if (empty($products)): ?>
                    <div style="padding: var(--space-8); text-align: center; color: var(--color-gray-500);">
                        No products yet. <a href="<?= WEB_ROOT ?>/admin/products.php?action=add">Add your first product</a>
                    </div>
                <?php else: ?>
                    <table class="admin-table">
                        <thead>
                            <tr>
                                <th>Product</th>
                                <th>Category</th>
                                <th>Price</th>
                                <th>Featured</th>
                                <th>Available</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($products as $product): ?>
                                <tr>
                                    <td>
                                        <div class="product-cell">
                                            <div class="product-image">
                                                <img src="<?= h($product['image']) ?>"
                                                    alt="<?= h($product['name']) ?>"
                                                    onerror="this.src='<?= WEB_ROOT ?>/assets/images/product-placeholder.jpg'">
                                            </div>
                                            <div>
                                                <strong>
                                                    <?= h($product['name']) ?>
                                                </strong>
                                                <?php if ($product['roast_type']): ?>
                                                    <div style="font-size: var(--text-xs); color: var(--color-gray-500);">
                                                        <?= h($product['roast_type']) ?>
                                                    </div>
                                                <?php endif; ?>
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        <?= h($product['category_name']) ?>
                                    </td>
                                    <td><strong>
                                            <?= formatPrice($product['price']) ?>
                                        </strong></td>
                                    <td>
                                        <?php if ($product['featured']): ?>
                                            <span class="badge badge-primary">Featured</span>
                                        <?php else: ?>
                                            <span style="color: var(--color-gray-400);">—</span>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <?php if ($product['available']): ?>
                                            <span class="badge badge-success">Available</span>
                                        <?php else: ?>
                                            <span class="badge badge-danger">Unavailable</span>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <div class="action-buttons">
                                            <a href="<?= WEB_ROOT ?>/admin/products.php?action=edit&id=<?= $product['id'] ?>"
                                                class="btn-edit" title="Edit">
                                                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                                    stroke-width="2">
                                                    <path d="M11 4H4a2 2 0 00-2 2v14a2 2 0 002 2h14a2 2 0 002-2v-7"></path>
                                                    <path d="M18.5 2.5a2.121 2.121 0 013 3L12 15l-4 1 1-4 9.5-9.5z"></path>
                                                </svg>
                                            </a>
                                            <form method="POST" style="display: inline;">
                                                <?= csrfField() ?>
                                                <input type="hidden" name="action" value="delete">
                                                <input type="hidden" name="product_id" value="<?= $product['id'] ?>">
                                                <button type="submit" class="btn-delete" title="Delete">
                                                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none"
                                                        stroke="currentColor" stroke-width="2">
                                                        <polyline points="3 6 5 6 21 6"></polyline>
                                                        <path
                                                            d="M19 6v14a2 2 0 01-2 2H7a2 2 0 01-2-2V6m3 0V4a2 2 0 012-2h4a2 2 0 012 2v2">
                                                        </path>
                                                    </svg>
                                                </button>
                                            </form>
                                        </div>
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