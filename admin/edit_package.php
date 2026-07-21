<?php
require_once __DIR__ . '/../config/config.php';
requireAdmin();
require_once __DIR__ . '/includes/PackageManager.php';

$manager = new PackageManager($pdo);

$id = (int)($_GET['id'] ?? 0);
if (!$id) { header("Location: manage_packages.php"); exit(); }

$pkg = $manager->getPackage($id);
if (!$pkg) { header("Location: manage_packages.php"); exit(); }

$error   = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verifyCsrfToken($_POST['csrf_token'] ?? '')) {
        $error = 'Invalid CSRF token. Please refresh and try again.';
    } else {
        $result = $manager->updatePackage($id, $_POST, $_FILES ?? []);
        $error = $result['error'];
        $success = $result['success'];
        if ($success) {
            $pkg = array_merge($pkg, $result['pkg_data']);
        }
    }
}

$pageTitle    = 'Edit Package';
$pageSubtitle = 'Modify trekking package specs, pricing, or duration.';

// Load View
include __DIR__ . '/views/edit_package_view.php';
