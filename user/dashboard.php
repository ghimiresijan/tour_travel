<?php
require_once __DIR__ . '/../config/config.php';
requireLogin();
require_once __DIR__ . '/includes/UserDashboardManager.php';

$manager = new UserDashboardManager($pdo);
$data = $manager->getDashboardData((int)$_SESSION['user_id']);

// Extract variables for the view (bookings, total_bookings, confirmed, pending,
// total_spent, tier, tier_icon, tier_color, tier_next, tier_progress, upcoming,
// packages, notifs, ...)
extract($data);

$user_name  = $_SESSION['user_name'] ?? 'Traveler';
$first_name = explode(' ', trim($user_name))[0];

// Flash messages (e.g. from booking creation)
$flash_success = $_SESSION['flash_success'] ?? '';
$flash_error   = $_SESSION['flash_error']   ?? '';
unset($_SESSION['flash_success'], $_SESSION['flash_error']);

// Load View
include __DIR__ . '/views/dashboard_view.php';
