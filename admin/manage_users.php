<?php
require_once __DIR__ . '/../config/config.php';
requireAdmin();
require_once __DIR__ . '/includes/UserManager.php';

$manager = new UserManager($pdo);

if (isset($_GET['delete'])) {
    $manager->deleteUser((int)$_GET['delete'], $_SESSION['user_id']);
    header("Location: manage_users.php");
    exit();
}

$users = $manager->getUsers();

$flash_success = $_SESSION['flash_success'] ?? '';
$flash_error   = $_SESSION['flash_error']   ?? '';
unset($_SESSION['flash_success'], $_SESSION['flash_error']);

$pageTitle    = 'Manage Users';
$pageSubtitle = 'View and manage all registered customer accounts.';

// Load View
include __DIR__ . '/views/manage_users_view.php';
