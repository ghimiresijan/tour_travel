<?php
require_once __DIR__ . '/../config/config.php';
requireAdmin();
require_once __DIR__ . '/includes/DashboardManager.php';

$manager = new DashboardManager($pdo);
$data = $manager->getDashboardData();

// Extract variables for the view
extract($data);

// Flash messages
$flash_success = $_SESSION['flash_success'] ?? '';
$flash_error   = $_SESSION['flash_error'] ?? '';
unset($_SESSION['flash_success'], $_SESSION['flash_error']);

$pageTitle    = 'Dashboard';
$pageSubtitle = 'Welcome back, ' . explode(' ', $_SESSION['user_name'])[0] . '!';

// Load View
include __DIR__ . '/views/dashboard_view.php';