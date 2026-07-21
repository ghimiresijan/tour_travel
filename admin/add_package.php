<?php
require_once __DIR__ . '/../config/config.php';
requireAdmin();
require_once __DIR__ . '/includes/PackageManager.php';

$manager = new PackageManager($pdo);

$error   = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verifyCsrfToken($_POST['csrf_token'] ?? '')) {
        $error = 'Invalid CSRF token. Please refresh and try again.';
    } else {
        $result = $manager->addPackage($_POST, $_FILES ?? []);
        $error = $result['error'];
        $success = $result['success'];
        if ($success) {
            $_POST = []; // Clear inputs after successful insert
        }
    }
}

$pageTitle    = 'Add Package';
$pageSubtitle = 'Publish a new trekking or tour package to the listing.';

// Load View
include __DIR__ . '/views/add_package_view.php';
