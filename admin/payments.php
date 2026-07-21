<?php
require_once __DIR__ . '/../config/config.php';
requireAdmin();
require_once __DIR__ . '/includes/PaymentManager.php';

$manager = new PaymentManager($pdo);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $manager->handlePost($_POST);
    header("Location: payments.php");
    exit();
}

$stats = $manager->getPaymentStats();
extract($stats);

$payments = $manager->getPayments();

$flash_success = $_SESSION['flash_success'] ?? '';
$flash_error   = $_SESSION['flash_error']   ?? '';
unset($_SESSION['flash_success'], $_SESSION['flash_error']);

$pageTitle    = "Payments Transactions";
$pageSubtitle = "Monitor collected, pending, and failed payment transactions.";

// Load View
include __DIR__ . '/views/payments_view.php';
