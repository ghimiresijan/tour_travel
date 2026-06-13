<?php
require_once __DIR__ . '/../../config.php';
requireAdmin();

if($_SERVER['REQUEST_METHOD'] == 'POST') {
    $booking_id = $_POST['booking_id'];
    $status = $_POST['status'];
    
    $stmt = $pdo->prepare("UPDATE bookings SET status = ? WHERE id = ?");
    $stmt->execute([$status, $booking_id]);
    
    header("Location: /admin_dashboard.php");
    exit();
}
?>
