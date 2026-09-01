<?php
require_once __DIR__ . '/../config/config.php';
requireLogin();

if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !verifyCsrfToken($_POST['csrf_token'] ?? '')) {
    http_response_code(400);
    exit('Invalid wishlist request.');
}

$userId = (int) $_SESSION['user_id'];
$packageId = (int) ($_POST['package_id'] ?? 0);
$action = ($_POST['action'] ?? 'toggle') === 'remove' ? 'remove' : 'toggle';

$packageCheck = $pdo->prepare('SELECT id FROM packages WHERE id = ? LIMIT 1');
$packageCheck->execute([$packageId]);
if (!$packageId || !$packageCheck->fetchColumn()) {
    http_response_code(404);
    exit('Package not found.');
}

$existing = $pdo->prepare('SELECT id FROM wishlists WHERE user_id = ? AND package_id = ? LIMIT 1');
$existing->execute([$userId, $packageId]);
$wishlistId = $existing->fetchColumn();

if ($wishlistId && $action !== 'remove') {
    $delete = $pdo->prepare('DELETE FROM wishlists WHERE id = ? AND user_id = ?');
    $delete->execute([(int) $wishlistId, $userId]);
    $saved = false;
} elseif ($wishlistId && $action === 'remove') {
    $delete = $pdo->prepare('DELETE FROM wishlists WHERE id = ? AND user_id = ?');
    $delete->execute([(int) $wishlistId, $userId]);
    $saved = false;
} else {
    $insert = $pdo->prepare('INSERT INTO wishlists (user_id, package_id) VALUES (?, ?)');
    $insert->execute([$userId, $packageId]);
    $saved = true;
}

$isAjax = strtolower($_SERVER['HTTP_X_REQUESTED_WITH'] ?? '') === 'xmlhttprequest';
if ($isAjax) {
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode(['ok' => true, 'saved' => $saved, 'package_id' => $packageId]);
    exit;
}

header('Location: dashboard.php#wishlist');
exit;
