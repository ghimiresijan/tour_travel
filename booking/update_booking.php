<?php
require_once __DIR__ . '/../config/config.php';
requireAdmin();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: ../admin/admin_dashboard.php");
    exit();
}

$booking_id = (int)($_POST['booking_id'] ?? 0);
$status     = $_POST['status'] ?? '';
$allowed    = ['pending', 'confirmed', 'cancelled'];

if (!$booking_id || !in_array($status, $allowed)) {
    $_SESSION['flash_error'] = 'Invalid request.';
    header("Location: ../admin/admin_dashboard.php");
    exit();
}

$stmt = $pdo->prepare("UPDATE bookings SET status = ? WHERE id = ?");
$stmt->execute([$status, $booking_id]);

$_SESSION['flash_success'] = 'Booking #' . $booking_id . ' updated to ' . ucfirst($status) . '.';
header("Location: ../admin/admin_dashboard.php");
exit();

