<?php
require_once __DIR__ . '/config/config.php';
require_once __DIR__ . '/includes/HomeManager.php';

$loggedIn = isset($_SESSION['user_id']);
$userName = $loggedIn ? ($_SESSION['user_name'] ?? $_SESSION['username'] ?? $_SESSION['name'] ?? 'User') : '';

$manager = new HomeManager($pdo);
$packages = $manager->getFeaturedPackages(4);

include __DIR__ . '/views/home_view.php';