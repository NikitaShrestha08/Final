<?php


require_once dirname(__DIR__) . '/config/db.php';

$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = $_POST['email'] ?? '';
    $password = $_POST['password'] ?? '';

    if (empty($email) || empty($password)) {
        $message = 'Please provide both email and new password.';
    } else {
        try {
            $pdo = getDbConnection();


            $stmt = $pdo->prepare("SELECT id FROM users WHERE email = ?");
            $stmt->execute([$email]);
            $user = $stmt->fetch();

            if ($user) {

                $hash = password_hash($password, PASSWORD_DEFAULT);
                $updateStmt = $pdo->prepare("UPDATE users SET password_hash = ? WHERE id = ?");
                $updateStmt->execute([$hash, $user['id']]);
                $message = "Password updated successfully for user: " . htmlspecialchars($email);
            } else {
                $message = "User not found with email: " . htmlspecialchars($email);
            }
        } catch (Exception $e) {
            $message = "Error: " . $e->getMessage();
        }
    }
}
?>
<!DOCTYPE html>
<html>

<head>
    <title>Debug Password Reset</title>
</head>

<body>
    <h1>Debug Password Reset</h1>
    <p style="color: red; font-weight: bold;">WARNING: This script allows resetting passwords without current
        authentication. Delete after use.</p>

    <?php if ($message): ?>
        <p style="background: #eee; padding: 10px; border: 1px solid #ccc;"><?php echo $message; ?></p>
    <?php endif; ?>

    <form method="POST" action="">
        <div style="margin-bottom: 10px;">
            <label>Email Address:</label><br>
            <input type="email" name="email" required style="width: 300px;">
        </div>
        <div style="margin-bottom: 10px;">
            <label>New Password:</label><br>
            <input type="text" name="password" required style="width: 300px;">
        </div>
        <button type="submit">Reset Password</button>
    </form>
</body>

</html>