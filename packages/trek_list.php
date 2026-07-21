<?php
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/includes/PackageFrontManager.php';

$manager = new PackageFrontManager($pdo);

$difficulty = $_GET['difficulty'] ?? '';
$sort       = $_GET['sort'] ?? 'popular';

$packages = $manager->getPackages($difficulty, $sort);

include __DIR__ . '/views/trek_list_view.php';
