<?php



define('DB_HOST', 'localhost');
define('DB_NAME', 'NP03CS4A240055');
define('DB_USER', 'NP03CS4A240055');
define('DB_PASS', 'IVGsc2UNmi');
define('DB_CHARSET', 'utf8mb4');


define('SITE_NAME', 'Brew & Bean');
define('SITE_URL', 'http://student.heraldcollege.edu.np/~NP03CS4A240055/public');
define('ADMIN_URL', 'http://student.heraldcollege.edu.np/~NP03CS4A240055/admin');


define('WEB_ROOT', '/~NP03CS4A240055/coffee');


define('ROOT_PATH', dirname(__DIR__) . '/');
define('INCLUDES_PATH', ROOT_PATH . 'includes/');
define('ASSETS_PATH', ROOT_PATH . 'assets/');
define('UPLOADS_PATH', ROOT_PATH . 'assets/uploads/');


function getDbConnection()
{
    static $pdo = null;

    if ($pdo === null) {
        $dsn = "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=" . DB_CHARSET;

        $options = [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false,
            PDO::MYSQL_ATTR_INIT_COMMAND => "SET NAMES " . DB_CHARSET
        ];

        try {
            $pdo = new PDO($dsn, DB_USER, DB_PASS, $options);
        } catch (PDOException $e) {
            // Log error in production, show generic message
            error_log("Database connection failed: " . $e->getMessage());
            die("Database connection failed. Please try again later.");
        }
    }

    return $pdo;
}


function initSession()
{
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }
}


function isLoggedIn()
{
    initSession();
    return isset($_SESSION['user_id']) && !empty($_SESSION['user_id']);
}


function isAdmin()
{
    initSession();
    return isset($_SESSION['user_role']) && $_SESSION['user_role'] === 'admin';
}


function getCurrentUserId()
{
    initSession();
    return $_SESSION['user_id'] ?? null;
}


function getCurrentUser()
{
    if (!isLoggedIn()) {
        return null;
    }

    $pdo = getDbConnection();
    $stmt = $pdo->prepare("SELECT id, name, email, phone, role FROM users WHERE id = ?");
    $stmt->execute([getCurrentUserId()]);
    return $stmt->fetch();
}


function redirect($url)
{
    header("Location: $url");
    exit;
}


function h($str)
{
    return htmlspecialchars($str ?? '', ENT_QUOTES, 'UTF-8');
}


function generateCsrfToken()
{
    initSession();
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}


function validateCsrfToken($token)
{
    initSession();
    return isset($_SESSION['csrf_token']) && hash_equals($_SESSION['csrf_token'], $token);
}


function csrfField()
{
    return '<input type="hidden" name="csrf_token" value="' . generateCsrfToken() . '">';
}


function jsonResponse($data, $statusCode = 200)
{
    http_response_code($statusCode);
    header('Content-Type: application/json');
    echo json_encode($data);
    exit;
}
