<?php


$pageTitle = 'Categories';

require_once dirname(__DIR__) . '/config/db.php';
require_once dirname(__DIR__) . '/includes/functions.php';

initSession();

if (!isAdmin()) {
    redirect(WEB_ROOT . '/admin/login.php');
}

$pdo = getDbConnection();
$action = $_GET['action'] ?? 'list';
$categoryId = (int) ($_GET['id'] ?? 0);
$message = '';
$error = '';


if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!validateCsrfToken($_POST['csrf_token'] ?? '')) {
        $error = 'Invalid request.';
    } else {
        $postAction = $_POST['action'] ?? '';

        if ($postAction === 'save') {
            $name = trim($_POST['name'] ?? '');
            $description = trim($_POST['description'] ?? '');
            $editId = (int) ($_POST['category_id'] ?? 0);

            if (empty($name)) {
                $error = 'Category name is required.';
            } else {

                $image = trim($_POST['image'] ?? '');
                if (empty($image)) {
                    $image = 'https://i.pinimg.com/736x/7c/15/76/7c1576fa777fc5eca4d8a59e0cd770d6.jpg';
                }

                try {
                    if ($editId > 0) {
                        $stmt = $pdo->prepare(
                            "UPDATE categories SET name = ?, description = ?, image = ? WHERE id = ?"
                        );
                        $stmt->execute([$name, $description, $image, $editId]);
                        $message = 'Category updated successfully.';
                    } else {
                        $stmt = $pdo->prepare(
                            "INSERT INTO categories (name, description, image) VALUES (?, ?, ?)"
                        );
                        $stmt->execute([$name, $description, $image]);
                        $message = 'Category created successfully.';
                    }

                    redirect(WEB_ROOT . '/admin/categories.php?message=' . urlencode($message));

                } catch (Exception $e) {
                    error_log("Category save error: " . $e->getMessage());
                    $error = 'Failed to save category.';
                }
            }
        } elseif ($postAction === 'delete') {
            $deleteId = (int) ($_POST['category_id'] ?? 0);
            if ($deleteId > 0) {

                redirect(WEB_ROOT . '/admin/categories.php?action=confirm_delete&id=' . $deleteId);
            }
        } elseif ($postAction === 'delete_cascade') {
            $deleteId = (int) ($_POST['category_id'] ?? 0);
            if ($deleteId > 0) {
                try {
                    $pdo->beginTransaction();
                    $stmt = $pdo->prepare("DELETE FROM products WHERE category_id = ?");
                    $stmt->execute([$deleteId]);
                    $stmt = $pdo->prepare("DELETE FROM categories WHERE id = ?");
                    $stmt->execute([$deleteId]);
                    $pdo->commit();
                    redirect(WEB_ROOT . '/admin/categories.php?message=' . urlencode('Category and its products deleted successfully.'));
                } catch (Exception $e) {
                    $pdo->rollBack();
                    $error = 'Failed to delete category: ' . $e->getMessage();
                }
            }
        }
    }
}


if (isset($_GET['message'])) {
    $message = $_GET['message'];
}


$categories = [];
$editCategory = null;

$confirmCategory = null;
$confirmProducts = [];

if ($action === 'edit' && $categoryId > 0) {
    $stmt = $pdo->prepare("SELECT * FROM categories WHERE id = ?");
    $stmt->execute([$categoryId]);
    $editCategory = $stmt->fetch();
    if (!$editCategory) {
        redirect(WEB_ROOT . '/admin/categories.php');
    }
} elseif ($action === 'confirm_delete' && $categoryId > 0) {
    $stmt = $pdo->prepare("SELECT * FROM categories WHERE id = ?");
    $stmt->execute([$categoryId]);
    $confirmCategory = $stmt->fetch();

    if (!$confirmCategory) {
        redirect(WEB_ROOT . '/admin/categories.php');
    }

    $stmt = $pdo->prepare("SELECT * FROM products WHERE category_id = ?");
    $stmt->execute([$categoryId]);
    $confirmProducts = $stmt->fetchAll();

} elseif ($action === 'list') {
    $stmt = $pdo->query(
        "SELECT c.*, (SELECT COUNT(*) FROM products WHERE category_id = c.id) as product_count 
         FROM categories c 
         ORDER BY c.name"
    );
    $categories = $stmt->fetchAll();
}

require_once __DIR__ . '/includes/admin_header.php';
?>

<header class="admin-header">
    <h1 class="admin-title">
        <?php if ($action === 'add'): ?>
            Add New Category
        <?php elseif ($action === 'edit'): ?>
            Edit Category
        <?php else: ?>
            Categories
        <?php endif; ?>
    </h1>
    <?php if ($action === 'list'): ?>
        <a href="<?= WEB_ROOT ?>/admin/categories.php?action=add" class="btn btn-primary">
            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <line x1="12" y1="5" x2="12" y2="19"></line>
                <line x1="5" y1="12" x2="19" y2="12"></line>
            </svg>
            Add Category
        </a>
    <?php else: ?>
        <a href="<?= WEB_ROOT ?>/admin/categories.php" class="btn btn-secondary">← Back to Categories</a>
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
                    <input type="hidden" name="category_id" value="<?= $editCategory['id'] ?? 0 ?>">

                    <div class="form-group">
                        <label class="form-label" for="name">Category Name *</label>
                        <input type="text" id="name" name="name" class="form-input"
                            value="<?= h($editCategory['name'] ?? '') ?>" required>
                    </div>

                    <div class="form-group">
                        <label class="form-label" for="description">Description</label>
                        <textarea id="description" name="description" class="form-input"
                            rows="3"><?= h($editCategory['description'] ?? '') ?></textarea>
                    </div>

                    <div class="form-group">
                        <label class="form-label" for="image">Category Image URL</label>
                        <input type="url" id="image" name="image" class="form-input"
                            placeholder="https://example.com/image.jpg (Leave empty for default)"
                            value="<?= h($editCategory['image'] ?? '') ?>">
                        <?php if (!empty($editCategory['image'])): ?>
                            <div class="file-preview">
                                <img src="<?= h($editCategory['image']) ?>" alt="Preview">
                            </div>
                        <?php endif; ?>
                    </div>

                    <div style="display: flex; gap: var(--space-4);">
                        <button type="submit" class="btn btn-primary">
                            <?= $editCategory ? 'Update Category' : 'Create Category' ?>
                        </button>
                        <a href="<?= WEB_ROOT ?>/admin/categories.php" class="btn btn-secondary">Cancel</a>
                    </div>
                </form>
            </div>
        </div>

    <?php else: ?>

    <?php endif; ?>

    <?php if ($action === 'confirm_delete'): ?>
        <div class="admin-card">
            <div class="admin-card-header" style="background-color: #FEF2F2; border-bottom: 1px solid #FECACA;">
                <h3 class="admin-card-title" style="color: #991B1B;">⚠️ Delete Category: <?= h($confirmCategory['name']) ?>
                </h3>
            </div>
            <div class="admin-card-body">
                <?php if (!empty($confirmProducts)): ?>
                    <div class="alert alert-error" style="margin-bottom: var(--space-6);">
                        <strong>Warning:</strong> This category contains <strong><?= count($confirmProducts) ?>
                            products</strong>.
                        Deleting it will PERMANENTLY DELETE current category and all the products listed below.
                    </div>

                    <h4 style="font-size: var(--text-base); margin-bottom: var(--space-3); font-weight: 600;">Products to be
                        deleted:</h4>
                    <ul
                        style="list-style: disc; padding-left: var(--space-6); margin-bottom: var(--space-8); color: var(--color-gray-700);">
                        <?php foreach ($confirmProducts as $p): ?>
                            <li><?= h($p['name']) ?> (<?= formatPrice($p['price']) ?>)</li>
                        <?php endforeach; ?>
                    </ul>
                <?php else: ?>
                    <div class="alert alert-warning"
                        style="margin-bottom: var(--space-6); background-color: #FFFBEB; color: #92400E; border: 1px solid #FCD34D;">
                        Are you sure you want to delete this category? It is currently empty.
                    </div>
                <?php endif; ?>

                <form method="POST">
                    <?= csrfField() ?>
                    <input type="hidden" name="action" value="delete_cascade">
                    <input type="hidden" name="category_id" value="<?= $confirmCategory['id'] ?>">

                    <div style="display: flex; gap: var(--space-4);">
                        <button type="submit" class="btn btn-primary"
                            style="background: var(--color-danger); border-color: var(--color-danger);">
                            <?= !empty($confirmProducts) ? 'Yes, Delete Everything' : 'Yes, Delete Category' ?>
                        </button>
                        <a href="<?= WEB_ROOT ?>/admin/categories.php" class="btn btn-secondary">Cancel</a>
                    </div>
                </form>
            </div>
        </div>

    <?php elseif ($action === 'list'): ?>
        <div class="admin-card">
            <div class="admin-card-body">
                <?php if (empty($categories)): ?>
                    <div style="padding: var(--space-8); text-align: center; color: var(--color-gray-500);">
                        No categories yet. <a href="<?= WEB_ROOT ?>/admin/categories.php?action=add">Add your first category</a>
                    </div>
                <?php else: ?>
                    <div class="category-grid">
                        <?php foreach ($categories as $category): ?>
                            <div class="category-card">
                                <div class="category-card-image">
                                    <img src="<?= h($category['image']) ?>" alt="<?= h($category['name']) ?>"
                                        onerror="this.src='<?= WEB_ROOT ?>/assets/images/category-placeholder.jpg'">
                                </div>
                                <div class="category-card-body">
                                    <h3 class="category-card-title"><?= h($category['name']) ?></h3>
                                    <p class="category-card-description">
                                        <?= h($category['description']) ?: 'No description' ?>
                                    </p>
                                    <div class="category-card-footer">
                                        <span class="category-card-count">
                                            <span class="badge badge-primary"><?= $category['product_count'] ?> products</span>
                                        </span>
                                        <div class="category-card-actions">
                                            <a href="<?= WEB_ROOT ?>/admin/categories.php?action=edit&id=<?= $category['id'] ?>"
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
                                                <input type="hidden" name="category_id" value="<?= $category['id'] ?>">
                                                <button type="submit" class="btn-delete" title="Delete" data-skip-confirm="true">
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
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    <?php endif; ?>
</div>

<?php require_once __DIR__ . '/includes/admin_footer.php'; ?>