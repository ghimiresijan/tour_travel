<?php
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/includes/UserDashboardManager.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: ../auth/login.php");
    exit();
}

$user_id   = $_SESSION['user_id'];
$user_name = $_SESSION['user_name'];
$first_name = explode(' ', $user_name)[0];

$manager = new UserDashboardManager($pdo);
$data = $manager->getDashboardData($user_id);

extract($data);

// Load View
include __DIR__ . '/views/dashboard_view.php';
