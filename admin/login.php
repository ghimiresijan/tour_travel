<?php
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/includes/LoginManager.php';

if (isset($_SESSION['user_id'])) {
    if ($_SESSION['role'] === 'admin') {
        header("Location: admin_dashboard.php");
    } else {
        header("Location: ../user/dashboard.php");
    }
    exit();
}

$manager = new LoginManager($pdo);
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verifyCsrfToken($_POST['csrf_token'] ?? '')) {
        $error = 'Invalid CSRF token. Please refresh and try again.';
    } else {
        $email    = trim($_POST['email'] ?? '');
        $password = trim($_POST['password'] ?? '');

    $result = $manager->processLogin($email, $password);
    
    if (isset($result['success']) && $result['success']) {
        header("Location: admin_dashboard.php");
        exit();
        } else {
            $error = $result['error'];
        }
    }
}

// Load View
include __DIR__ . '/views/login_view.php';
