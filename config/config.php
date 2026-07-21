<?php
session_start();

function loadEnv($path) {
    if (!file_exists($path)) return;
    $lines = file($path, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
    foreach ($lines as $line) {
        if (strpos(trim($line), '#') === 0) continue;
        list($name, $value) = explode('=', $line, 2);
        $name = trim($name);
        $value = trim($value);
        if (!array_key_exists($name, $_SERVER) && !array_key_exists($name, $_ENV)) {
            putenv(sprintf('%s=%s', $name, $value));
            $_ENV[$name] = $value;
            $_SERVER[$name] = $value;
        }
    }
}
loadEnv(__DIR__ . '/../.env');

// Autoload composer dependencies
require_once __DIR__ . '/../vendor/autoload.php';

// eSewa configuration
define('ESEWA_ENVIRONMENT', getenv('ESEWA_ENVIRONMENT') ?: 'test');
define('ESEWA_PRODUCT_CODE', getenv('ESEWA_PRODUCT_CODE') ?: 'EPAYTEST');
define('ESEWA_SECRET_KEY', getenv('ESEWA_SECRET_KEY') ?: '8gBm/:&EnhH.1/q');

// Dynamic base URL definition
$base_url = (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? "https" : "http") . "://" . ($_SERVER['HTTP_HOST'] ?? 'localhost');
if (strpos($_SERVER['REQUEST_URI'] ?? '', '/tour_travel') !== false) {
    $base_url .= '/tour_travel';
}
define('SITE_URL', getenv('SITE_URL') ?: $base_url);

$db_host = getenv('DB_HOST') ?: '127.0.0.1';
$db_port = getenv('DB_PORT') ?: '3306';
$db_name = getenv('DB_DATABASE') ?: 'nepaltravels';
$db_user = getenv('DB_USERNAME') ?: 'root';
$db_pass = getenv('DB_PASSWORD') ?: '';

// Check if Coolify injected the DATABASE_URL environment variable
$env_url = getenv('DATABASE_URL');
if ($env_url) {
    $parsed = parse_url($env_url);
    if ($parsed) {
        $db_host = $parsed['host'] ?? $db_host;
        $db_port = $parsed['port'] ?? $db_port;
        $db_user = $parsed['user'] ?? $db_user;
        $db_pass = $parsed['pass'] ?? $db_pass;
    }
}

define('DB_HOST', $db_host);
define('DB_PORT', $db_port);
define('DB_NAME', $db_name);
define('DB_USER', $db_user);
define('DB_PASS', $db_pass);

try {
    $pdo = new PDO(
        "mysql:host=" . DB_HOST . ";port=" . DB_PORT . ";dbname=" . DB_NAME . ";charset=utf8mb4",
        DB_USER,
        DB_PASS,
        [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES   => false,
        ]
    );
} catch (PDOException $e) {
    die("Database connection failed: " . $e->getMessage());
}

function requireLogin() {
    if (!isset($_SESSION['user_id'])) {
        header("Location: ../auth/login.php");
        exit();
    }
}

function requireAdmin() {
    if (!isset($_SESSION['user_id'])) {
        header("Location: ../admin/login.php");
        exit();
    }
    if ($_SESSION['role'] !== 'admin') {
        http_response_code(403);
        die("<!DOCTYPE html><html><head><title>Access Denied</title><style>body{font-family:sans-serif;text-align:center;padding:50px;}</style></head><body><h1>403 Access Denied</h1><p>You do not have permission to access the admin page.</p><a href='../index.php'>Return to Home</a></body></html>");
    }
}

function isLoggedIn(): bool {
    return isset($_SESSION['user_id']);
}

function isAdmin(): bool {
    return isset($_SESSION['role']) && $_SESSION['role'] === 'admin';
}

function sanitize(string $str): string {
    return htmlspecialchars(trim($str), ENT_QUOTES, 'UTF-8');
}

function formatPrice($price): string {
    return 'Rs. ' . number_format((float)$price);
}

// CSRF Protection Functions
function generateCsrfToken(): string {
<?php
session_start();

function loadEnv($path) {
    if (!file_exists($path)) return;
    $lines = file($path, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
    foreach ($lines as $line) {
        if (strpos(trim($line), '#') === 0) continue;
        list($name, $value) = explode('=', $line, 2);
        $name = trim($name);
        $value = trim($value);
        if (!array_key_exists($name, $_SERVER) && !array_key_exists($name, $_ENV)) {
            putenv(sprintf('%s=%s', $name, $value));
            $_ENV[$name] = $value;
            $_SERVER[$name] = $value;
        }
    }
}
loadEnv(__DIR__ . '/../.env');

// Autoload composer dependencies
require_once __DIR__ . '/../vendor/autoload.php';

// eSewa configuration
define('ESEWA_ENVIRONMENT', getenv('ESEWA_ENVIRONMENT') ?: 'test');
define('ESEWA_PRODUCT_CODE', getenv('ESEWA_PRODUCT_CODE') ?: 'EPAYTEST');
define('ESEWA_SECRET_KEY', getenv('ESEWA_SECRET_KEY') ?: '8gBm/:&EnhH.1/q');

// Dynamic base URL definition
$base_url = (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? "https" : "http") . "://" . ($_SERVER['HTTP_HOST'] ?? 'localhost');
if (strpos($_SERVER['REQUEST_URI'] ?? '', '/tour_travel') !== false) {
    $base_url .= '/tour_travel';
}
define('SITE_URL', getenv('SITE_URL') ?: $base_url);

$db_host = getenv('DB_HOST') ?: '127.0.0.1';
$db_port = getenv('DB_PORT') ?: '3306';
$db_name = getenv('DB_DATABASE') ?: 'nepaltravels';
$db_user = getenv('DB_USERNAME') ?: 'root';
$db_pass = getenv('DB_PASSWORD') ?: '';

// Check if Coolify injected the DATABASE_URL environment variable
$env_url = getenv('DATABASE_URL');
if ($env_url) {
    $parsed = parse_url($env_url);
    if ($parsed) {
        $db_host = $parsed['host'] ?? $db_host;
        $db_port = $parsed['port'] ?? $db_port;
        $db_user = $parsed['user'] ?? $db_user;
        $db_pass = $parsed['pass'] ?? $db_pass;
    }
}

define('DB_HOST', $db_host);
define('DB_PORT', $db_port);
define('DB_NAME', $db_name);
define('DB_USER', $db_user);
define('DB_PASS', $db_pass);

try {
    $pdo = new PDO(
        "mysql:host=" . DB_HOST . ";port=" . DB_PORT . ";dbname=" . DB_NAME . ";charset=utf8mb4",
        DB_USER,
        DB_PASS,
        [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES   => false,
        ]
    );
} catch (PDOException $e) {
    die("Database connection failed: " . $e->getMessage());
}

function requireLogin() {
    if (!isset($_SESSION['user_id'])) {
        header("Location: ../auth/login.php");
        exit();
    }
}

function requireAdmin() {
    if (!isset($_SESSION['user_id'])) {
        header("Location: ../admin/login.php");
        exit();
    }
    if ($_SESSION['role'] !== 'admin') {
        http_response_code(403);
        die("<!DOCTYPE html><html><head><title>Access Denied</title><style>body{font-family:sans-serif;text-align:center;padding:50px;}</style></head><body><h1>403 Access Denied</h1><p>You do not have permission to access the admin page.</p><a href='../index.php'>Return to Home</a></body></html>");
    }
}

function isLoggedIn(): bool {
    return isset($_SESSION['user_id']);
}

function isAdmin(): bool {
    return isset($_SESSION['role']) && $_SESSION['role'] === 'admin';
}

function sanitize(string $str): string {
    return htmlspecialchars(trim($str), ENT_QUOTES, 'UTF-8');
}

function formatPrice($price): string {
    return 'Rs. ' . number_format((float)$price);
}

// CSRF Protection Functions
function generateCsrfToken(): string {
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

function verifyCsrfToken($token) {
    if (!isset($_SESSION['csrf_token'])) return false;
    return hash_equals($_SESSION['csrf_token'], $token);
}

function getImageUrl($url) {
    if (empty($url)) {
        return 'https://images.unsplash.com/photo-1544735716-392fe2489ffa?w=600&q=80'; // fallback
    }
    if (strpos($url, 'http') === 0) {
        return $url;
    }
    return rtrim(SITE_URL, '/') . '/' . ltrim($url, '/');
}

// Automatically generate a token for the session
generateCsrfToken();
