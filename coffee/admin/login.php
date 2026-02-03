<?php


require_once dirname(__DIR__) . '/config/db.php';
require_once dirname(__DIR__) . '/includes/functions.php';

initSession();


if (isAdmin()) {
    redirect(WEB_ROOT . '/admin/index.php');
}

$error = '';


if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    if (empty($email) || empty($password)) {
        $error = 'Please fill in all fields.';
    } else {
        try {
            $pdo = getDbConnection();
            $stmt = $pdo->prepare("SELECT id, name, email, password_hash, role FROM users WHERE email = ? AND role = 'admin'");
            $stmt->execute([$email]);
            $user = $stmt->fetch();

            if ($user && password_verify($password, $user['password_hash'])) {
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['user_name'] = $user['name'];
                $_SESSION['user_email'] = $user['email'];
                $_SESSION['user_role'] = 'admin';
                session_regenerate_id(true);

                redirect(WEB_ROOT . '/admin/index.php');
            } else {
                $error = 'Invalid admin credentials.';
            }
        } catch (Exception $e) {
            error_log("Admin login error: " . $e->getMessage());
            $error = 'An error occurred. Please try again.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login |
        <?= SITE_NAME ?>
    </title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;500;600;700&family=Poppins:wght@300;400;500;600;700&display=swap"
        rel="stylesheet">
    <link rel="stylesheet" href="<?= WEB_ROOT ?>/assets/css/style.css">
    <link rel="stylesheet" href="<?= WEB_ROOT ?>/assets/css/admin.css">
</head>

<body class="login-body">
    <div class="login-card">
        <div class="login-logo">
            <div class="logo-icon">☕</div>
            <h1>
                <?= SITE_NAME ?>
            </h1>
            <p>Admin Panel</p>
        </div>

        <?php if ($error): ?>
            <div class="alert alert-error" style="margin-bottom: var(--space-6);">
                <?= h($error) ?>
            </div>
        <?php endif; ?>

        <form method="POST" action="">
            <div class="form-group">
                <label class="form-label" for="email">Email Address</label>
                <input type="email" id="email" name="email" class="form-input" placeholder="admin@coffeeshop.com"
                    value="<?= h($_POST['email'] ?? '') ?>" required>
            </div>

            <div class="form-group">
                <label class="form-label" for="password">Password</label>
                <input type="password" id="password" name="password" class="form-input"
                    placeholder="Enter your password" required>
            </div>

            <button type="submit" class="btn btn-primary btn-lg" style="width: 100%;">
                Sign In to Admin Panel
            </button>
        </form>

        <div style="text-align: center; margin-top: var(--space-6);">
            <a href="<?= WEB_ROOT ?>/public/index.php" style="color: var(--color-gray-500); font-size: var(--text-sm);">
                ← Back to Store
            </a>
        </div>
    </div>
</body>

</html>