<?php
require_once __DIR__ . '/../config/config.php';
requireAdmin();
require_once __DIR__ . '/includes/PackageManager.php';

$manager = new PackageManager($pdo);

if (isset($_GET['delete'])) {
    if (!verifyCsrfToken($_GET['token'] ?? '')) {
        $_SESSION['flash_error'] = 'Invalid CSRF token for deletion.';
    } else {
        $manager->deletePackage((int)$_GET['delete']);
        $_SESSION['flash_success'] = 'Package deleted successfully.';
    }
    header("Location: manage_packages.php");
    exit();
}

$packages = $manager->getPackages();

$flash_success = $_SESSION['flash_success'] ?? '';
$flash_error   = $_SESSION['flash_error']   ?? '';
unset($_SESSION['flash_success'], $_SESSION['flash_error']);

$pageTitle    = 'Manage Packages';
$pageSubtitle = 'Create, update, and manage trekking tour packages in Nepal.';

// Load View
include __DIR__ . '/views/manage_packages_view.php';
