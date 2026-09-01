<?php
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/includes/PackageFrontManager.php';

$manager = new PackageFrontManager($pdo);

$difficulty = $_GET['difficulty'] ?? '';
$sort       = $_GET['sort'] ?? 'popular';
$page       = max(1, (int)($_GET['page'] ?? 1));
$limit      = 6;

$result = $manager->getPackages($difficulty, $sort, $page, $limit);
$packages = $result['packages'];
$totalPages = $result['totalPages'];

include __DIR__ . '/views/trek_list_view.php';
