<?php
require_once __DIR__ . '/../config/config.php';
requireAdmin();
require_once __DIR__ . '/includes/SettingsManager.php';

$manager = new SettingsManager($pdo);

$user_id = $_SESSION['user_id'];
$error   = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verifyCsrfToken($_POST['csrf_token'] ?? '')) {
        $error = 'Invalid CSRF token. Please refresh and try again.';
    } else {
        $result = $manager->handlePost($_POST, $user_id);
        $error = $result['error'];
        $success = $result['success'];
    }
}

$u = $manager->getUser($user_id);

$pageTitle    = "System & Account Settings";
$pageSubtitle = "Manage administrator credentials and profile options.";

// Load View
include __DIR__ . '/views/settings_view.php';
