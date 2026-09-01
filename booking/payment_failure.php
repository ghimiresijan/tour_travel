<?php
require_once __DIR__ . '/../config/config.php';
requireLogin();

// Try to retrieve booking ID from query string if available
$booking_id = (int)($_GET['booking_id'] ?? 0);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Payment Failed — NepalTravels</title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@tabler/icons-webfont@latest/dist/tabler-icons.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    
</head>
<body class="failure-page">

<div class="failure-card">
    <div class="failure-icon">
        <i class="ti ti-circle-x"></i>
    </div>
    <h1 class="card-title">Payment Unsuccessful</h1>
    <p class="card-sub">The transaction was cancelled or declined. If money was deducted, it will be automatically refunded by eSewa within 24 hours.</p>
    
    <div class="actions-wrap">
        <?php if ($booking_id): ?>
            <a href="pay.php?booking_id=<?= $booking_id ?>" class="btn-retry">
                <i class="ti ti-refresh"></i> Retry eSewa Payment
            </a>
        <?php endif; ?>
        <a href="../user/dashboard.php" class="btn-dashboard">
            <i class="ti ti-layout-dashboard"></i> Go to Dashboard
        </a>
    </div>
</div>

</body>
</html>
