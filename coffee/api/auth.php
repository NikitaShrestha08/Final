<?php


require_once dirname(__DIR__) . '/config/db.php';
require_once dirname(__DIR__) . '/includes/functions.php';

header('Content-Type: application/json');
initSession();


if (isset($_GET['action']) && $_GET['action'] === 'logout') {
    session_destroy();
    header('Location: ' . WEB_ROOT . '/public/index.php');
    exit;
}


if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    jsonResponse(['success' => false, 'message' => 'Invalid request method'], 405);
}

$action = $_POST['action'] ?? '';

switch ($action) {
    case 'login':
        handleLogin();
        break;
    case 'register':
        handleRegister();
        break;
    case 'logout':
        handleLogout();
        break;
    default:
        jsonResponse(['success' => false, 'message' => 'Invalid action'], 400);
}


function handleLogin()
{
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';


    if (empty($email) || empty($password)) {
        jsonResponse(['success' => false, 'message' => 'Please fill in all fields']);
    }

    if (!validateEmail($email)) {
        jsonResponse(['success' => false, 'message' => 'Please enter a valid email address']);
    }

    try {
        $pdo = getDbConnection();
        $stmt = $pdo->prepare("SELECT id, name, email, phone, password_hash, role FROM users WHERE email = ?");
        $stmt->execute([$email]);
        $user = $stmt->fetch();

        if (!$user || !password_verify($password, $user['password_hash'])) {
            jsonResponse(['success' => false, 'message' => 'Invalid email or password']);
        }


        $_SESSION['user_id'] = $user['id'];
        $_SESSION['user_name'] = $user['name'];
        $_SESSION['user_email'] = $user['email'];
        $_SESSION['user_role'] = $user['role'];


        session_regenerate_id(true);

        jsonResponse([
            'success' => true,
            'message' => 'Login successful',
            'user' => [
                'id' => $user['id'],
                'name' => $user['name'],
                'email' => $user['email']
            ]
        ]);

    } catch (Exception $e) {
        error_log("Login error: " . $e->getMessage());
        jsonResponse(['success' => false, 'message' => 'An error occurred. Please try again.'], 500);
    }
}


function handleRegister()
{
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $phone = preg_replace('/[^0-9]/', '', $_POST['phone'] ?? '');
    $password = $_POST['password'] ?? '';
    $confirmPassword = $_POST['confirm_password'] ?? '';


    if (empty($name) || empty($email) || empty($phone) || empty($password)) {
        jsonResponse(['success' => false, 'message' => 'Please fill in all required fields']);
    }

    if (strlen($name) < 2) {
        jsonResponse(['success' => false, 'message' => 'Name must be at least 2 characters']);
    }

    if (!validateEmail($email)) {
        jsonResponse(['success' => false, 'message' => 'Please enter a valid email address']);
    }

    if (!validatePhone($phone)) {
        jsonResponse(['success' => false, 'message' => 'Phone number must be exactly 10 digits']);
    }

    if (strlen($password) < 6) {
        jsonResponse(['success' => false, 'message' => 'Password must be at least 6 characters']);
    }

    if ($password !== $confirmPassword) {
        jsonResponse(['success' => false, 'message' => 'Passwords do not match']);
    }

    try {
        $pdo = getDbConnection();


        $stmt = $pdo->prepare("SELECT id FROM users WHERE email = ?");
        $stmt->execute([$email]);
        if ($stmt->fetch()) {
            jsonResponse(['success' => false, 'message' => 'An account with this email already exists']);
        }


        $passwordHash = password_hash($password, PASSWORD_DEFAULT);


        $stmt = $pdo->prepare(
            "INSERT INTO users (name, email, phone, password_hash, role) VALUES (?, ?, ?, ?, 'user')"
        );
        $stmt->execute([$name, $email, $phone, $passwordHash]);

        $userId = $pdo->lastInsertId();


        $_SESSION['user_id'] = $userId;
        $_SESSION['user_name'] = $name;
        $_SESSION['user_email'] = $email;
        $_SESSION['user_role'] = 'user';


        session_regenerate_id(true);

        jsonResponse([
            'success' => true,
            'message' => 'Account created successfully',
            'user' => [
                'id' => $userId,
                'name' => $name,
                'email' => $email
            ]
        ]);

    } catch (Exception $e) {
        error_log("Registration error: " . $e->getMessage());
        jsonResponse(['success' => false, 'message' => 'An error occurred. Please try again.'], 500);
    }
}


function handleLogout()
{
    session_destroy();
    jsonResponse(['success' => true, 'message' => 'Logged out successfully']);
}
