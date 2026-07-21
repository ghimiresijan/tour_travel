<?php
require_once __DIR__ . '/../config/config.php';
requireAdmin();
require_once __DIR__ . '/includes/PackageManager.php';

$manager = new PackageManager($pdo);

if (isset($_GET['delete'])) {
    $manager->deletePackage((int)$_GET['delete']);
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
