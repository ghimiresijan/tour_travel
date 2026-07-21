<?php
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/includes/PackageFrontManager.php';

$id = (int)($_GET['id'] ?? 0);
if (!$id) {
    header("Location: trek_list.php");
    exit();
}

$manager = new PackageFrontManager($pdo);
$pkg = $manager->getPackageById($id);

if (!$pkg) {
    header("Location: trek_list.php");
    exit();
}

include __DIR__ . '/views/trek_detail_view.php';
