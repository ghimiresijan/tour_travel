<?php

// Use secure session cookies when the application is served over HTTPS.
$isHttps = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off')
    || (($_SERVER['HTTP_X_FORWARDED_PROTO'] ?? '') === 'https');
ini_set('session.use_only_cookies', '1');
ini_set('session.use_strict_mode', '1');
session_set_cookie_params([
    'lifetime' => 0,
    'path' => '/',
    'secure' => $isHttps,
    'httponly' => true,
    'samesite' => 'Lax',
]);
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
if (file_exists(__DIR__ . '/../vendor/autoload.php')) {
    require_once __DIR__ . '/../vendor/autoload.php';
}

// eSewa configuration. The official UAT credentials are used only for the
// EPAYTEST sandbox so XAMPP can reach the hosted eSewa login without requiring
// a private merchant key. Production always requires an explicit secret.
$esewaEnvironment = strtolower(trim((string) (getenv('ESEWA_ENVIRONMENT') ?: 'test')));
$esewaProductCode = trim((string) (getenv('ESEWA_PRODUCT_CODE') ?: 'EPAYTEST'));
$esewaSecretKey = trim((string) (getenv('ESEWA_SECRET_KEY') ?: ''));
if ($esewaSecretKey === '' && $esewaEnvironment === 'test' && $esewaProductCode === 'EPAYTEST') {
    $esewaSecretKey = '8gBm/:&EnhH.1/q';
}
define('ESEWA_ENVIRONMENT', $esewaEnvironment);
define('ESEWA_PRODUCT_CODE', $esewaProductCode);
define('ESEWA_SECRET_KEY', $esewaSecretKey);

// Dynamic base URL definition
$base_url = (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? "https" : "http") . "://" . ($_SERVER['HTTP_HOST'] ?? 'localhost');
if (strpos($_SERVER['REQUEST_URI'] ?? '', '/tour_travel') !== false) {
    $base_url .= '/tour_travel';
}
define('SITE_URL', getenv('SITE_URL') ?: $base_url);

$db_host = getenv('DB_HOST') ?: '127.0.0.1';
$db_port = getenv('DB_PORT') ?: '3306';
$db_name = getenv('DB_DATABASE') ?: 'nepal_travels';
$db_user = getenv('DB_USERNAME') ?: 'root';
$db_pass = getenv('DB_PASSWORD') ?: '';

// Use DATABASE_URL only when explicit DB_* settings are not provided. This
// keeps local/cPanel configuration predictable when a platform injects a
// generic development connection string into the process environment.
$env_url = getenv('DATABASE_URL');
$hasExplicitDatabaseSettings = getenv('DB_DATABASE') !== false || getenv('DB_USERNAME') !== false;
if ($env_url && !$hasExplicitDatabaseSettings) {
    $parsed = parse_url($env_url);
    if ($parsed) {
        $db_host = $parsed['host'] ?? $db_host;
        $db_port = $parsed['port'] ?? $db_port;
        $db_user = $parsed['user'] ?? $db_user;
        $db_pass = $parsed['pass'] ?? $db_pass;
        if (!empty($parsed['path'])) {
            $db_name = ltrim($parsed['path'], '/');
        }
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
    error_log('NepalTravels database connection failed: ' . $e->getMessage());
    http_response_code(500);
    die('Database connection failed. Check the application configuration and server logs.');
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

function verifyCsrfToken($token): bool {
    if (!isset($_SESSION['csrf_token']) || !is_string($token)) return false;
    return hash_equals($_SESSION['csrf_token'], $token);
}

function getRuntimeBaseUrl(): string {
    $scheme = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https' : 'http';
    $host = $_SERVER['HTTP_HOST'] ?? parse_url(SITE_URL, PHP_URL_HOST) ?? 'localhost';
    $documentRoot = realpath($_SERVER['DOCUMENT_ROOT'] ?? '') ?: '';
    $projectRoot = realpath(__DIR__ . '/..') ?: '';
    $subdirectory = '';

    // When Apache serves the project from XAMPP's htdocs, calculate the
    // installed folder automatically instead of trusting an old SITE_URL.
    if ($documentRoot !== '' && $projectRoot !== '' && str_starts_with($projectRoot, $documentRoot)) {
        // Normalize Windows separators before turning the path into a URL.
        $relativeRoot = str_replace('\\', '/', substr($projectRoot, strlen($documentRoot)));
        $subdirectory = rtrim('/' . ltrim($relativeRoot, '/'), '/');
    } else {
        $configuredPath = (string) (parse_url(SITE_URL, PHP_URL_PATH) ?: '');
        $subdirectory = rtrim('/' . ltrim($configuredPath, '/'), '/');
    }

    return $scheme . '://' . $host . $subdirectory;
}

function getImageUrl($url): string {
    if (empty($url)) {
        $url = 'assets/img/packages/everest-base-camp.webp';
    }
    if (preg_match('/^https?:\\/\\//i', (string) $url)) {
        return (string) $url;
    }
    return rtrim(getRuntimeBaseUrl(), '/') . '/' . ltrim((string) $url, '/');
}

/**
 * Return the canonical local image path for a known package name.
 * Keeping this mapping in one place prevents the list, detail, booking,
 * dashboard, and admin views from drifting apart.
 */
function getCanonicalPackageImagePath($packageName): ?string {
    $name = strtolower(trim((string) $packageName));
    $mapping = [
        ['keywords' => ['everest', 'base camp'], 'path' => 'assets/img/packages/everest-base-camp.webp'],
        ['keywords' => ['pokhara', 'annapurna'], 'path' => 'assets/img/packages/pokhara-annapurna.jpg'],
        ['keywords' => ['chitwan', 'jungle', 'safari'], 'path' => 'assets/img/packages/chitwan-jungle-safari.jpg'],
        ['keywords' => ['lumbini', 'buddha', 'pilgrimage'], 'path' => 'assets/img/packages/lumbini-pilgrimage.jpg'],
    ];

    foreach ($mapping as $entry) {
        foreach ($entry['keywords'] as $keyword) {
            if ($keyword !== '' && strpos($name, $keyword) !== false) {
                return $entry['path'];
            }
        }
    }

    return null;
}

/**
 * Resolve a package image while preserving valid admin-uploaded/custom images.
 * Known legacy seed URLs and randomizer filenames are replaced by the
 * name-matched local asset; valid custom images continue to work.
 */
function getPackageImageUrl($packageName, $storedUrl = ''): string {
    $stored = trim((string) $storedUrl);
    $legacyMarkers = [
        '1544735716-392fe2489ffa',
        '1589308078059-be1415eab4c3',
        '1593642532400-2682810df593',
        '1626621341519-0de3e3a6b5f2',
        'everest.jpg',
        'annapurna.jpg',
        'pokhara.jpg',
        'chitwan.jpg',
        'lumbini.jpg',
        'Tyler-Kara-EBC.jpg.webp',
        'Lumbini-Nepal.jpg',
        'Maya-Devi-Temple-Birthplace-of-Buddha-Lumbini-Nepal.webp',
        'International-Gautami-Nuns-Temple-in-Lumbini-Nepal-birthplace-of-Buddha-Siddhartha-Gautama-1024x772.webp',
        'nepal-pokhara-1.jpg',
        'nepal-pokhara-4.jpg',
        'nepal-pokhara-5.jpg',
        'istockphoto-497272907-612x612.webp',
        'istockphoto-990183540-612x612.webp',
    ];
    $isLegacy = $stored === '';
    foreach ($legacyMarkers as $marker) {
        if ($stored !== '' && stripos($stored, $marker) !== false) {
            $isLegacy = true;
            break;
        }
    }

    if ($stored !== '' && !preg_match('/^https?:\\/\\//i', $stored)) {
        $localFile = __DIR__ . '/../' . ltrim($stored, '/');
        if (!is_file($localFile)) {
            $isLegacy = true;
        }
    }

    $canonicalPath = getCanonicalPackageImagePath($packageName);
    if ($canonicalPath && $isLegacy) {
        return getImageUrl($canonicalPath);
    }

    return getImageUrl($stored);
}

// Automatically generate a token for the session
generateCsrfToken();