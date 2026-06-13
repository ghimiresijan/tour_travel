<?php
session_start();

// Read DB credentials from environment variables
$host = getenv('DB_HOST') ?: 'pj6cf3akzhroy78pw21ot75u';
$port = getenv('DB_PORT') ?: 3306;
$dbname = getenv('DB_NAME') ?: 'tour_travel';
$username = getenv('DB_USER') ?: 'sijan';
$password = getenv('DB_PASS') ?: 'sijan123';

$dsn = "mysql:host={$host};port={$port};dbname={$dbname};charset=utf8mb4";

try {
    $pdo = new PDO($dsn, $username, $password, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    ]);
} catch(PDOException $e) {
    // In production avoid exposing DB errors to users
    if (getenv('APP_ENV') === 'production') {
        error_log('DB connection failed: ' . $e->getMessage());
        die('Database connection error.');
    }
    die('Connection failed: ' . $e->getMessage());
}

function isLoggedIn() {
    return isset($_SESSION['user_id']);
}

function isAdmin() {
    return isset($_SESSION['role']) && $_SESSION['role'] == 'admin';
}

function requireLogin() {
    if(!isLoggedIn()) {
        header('Location: login.php');
        exit();
    }
}

function requireAdmin() {
    if(!isAdmin()) {
        header('Location: index.php');
        exit();
    }
}

?>
