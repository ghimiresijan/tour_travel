<?php
require_once __DIR__ . '/../config/config.php';
requireAdmin();
require_once __DIR__ . '/includes/BookingManager.php';

$manager = new BookingManager($pdo);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $manager->handlePost($_POST);
    header("Location: bookings.php");
    exit();
}

if (isset($_GET['delete'])) {
    $manager->deleteBooking((int)$_GET['delete']);
    header("Location: bookings.php");
    exit();
}

$bookings = $manager->getFilteredBookings($_GET);

// Variables for view
$status_filter  = $_GET['status'] ?? '';
$payment_filter = $_GET['payment'] ?? '';
$search         = trim($_GET['search'] ?? '');
$flash_success  = $_SESSION['flash_success'] ?? '';
$flash_error    = $_SESSION['flash_error'] ?? '';
unset($_SESSION['flash_success'], $_SESSION['flash_error']);

$pageTitle    = 'Manage Bookings';
$pageSubtitle = 'View, update, and manage customer travel bookings.';

// Load View
include __DIR__ . '/views/bookings_view.php';
