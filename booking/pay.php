<?php
require_once __DIR__ . '/../config/config.php';
requireLogin();

$booking_id = (int)($_GET['booking_id'] ?? 0);
if (!$booking_id) {
    header("Location: ../user/dashboard.php");
    exit();
}

// Fetch booking & package details
$stmt = $pdo->prepare("
    SELECT b.*, p.name AS package_name, p.duration_days, p.price AS package_price, p.location
    FROM bookings b
    JOIN packages p ON b.package_id = p.id
    WHERE b.id = ? AND b.user_id = ?
");
$stmt->execute([$booking_id, $_SESSION['user_id']]);
$booking = $stmt->fetch();

if (!$booking) {
    header("Location: ../user/dashboard.php");
    exit();
}

// Redirect if already paid
if ($booking['payment_status'] === 'paid') {
    header("Location: ../user/dashboard.php");
    exit();
}

use RemoteMerge\Esewa\EsewaFactory;

// Initialize eSewa Client
$epay = EsewaFactory::createEpay([
    'environment'  => ESEWA_ENVIRONMENT,
    'product_code' => ESEWA_PRODUCT_CODE,
    'secret_key'   => ESEWA_SECRET_KEY,
    'success_url'  => SITE_URL . '/booking/payment_success.php',
    'failure_url'  => SITE_URL . '/booking/payment_failure.php',
]);

// Prepare transaction UUID (format: BOOKING-ID-TIMESTAMP to guarantee uniqueness on eSewa)
$transaction_uuid = 'BOOKING-' . $booking['id'] . '-' . time();

// Generate payment array for the form
$paymentParams = $epay->createPayment([
    'amount'           => (float)$booking['total_price'],
    'transaction_uuid' => $transaction_uuid,
    'tax_amount'       => 0,
    'product_service_charge' => 0,
    'product_delivery_charge' => 0,
]);

$formAction = $epay->getFormActionUrl();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Secure Checkout — NepalTravels</title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@tabler/icons-webfont@latest/dist/tabler-icons.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    
</head>
<body>

<div class="checkout-container">
    <div class="logo-wrap">Nepal<span>Travels</span></div>
    
    <div class="loader-ring"></div>
    
    <h2 class="checkout-title">Connecting to Gateway</h2>
    <p class="checkout-sub">Redirecting you safely to eSewa to complete your payment. Do not refresh this page.</p>
    
    <div class="trip-preview">
        <div class="trip-label">Adventure Package</div>
        <div class="trip-name"><?= htmlspecialchars($booking['package_name']) ?></div>
        
        <div class="trip-meta">
            <span><i class="ti ti-calendar"></i> <?= date('M j, Y', strtotime($booking['travel_date'])) ?></span>
            <span><i class="ti ti-users"></i> <?= $booking['travelers'] ?> Pax</span>
        </div>
        
        <div class="price-row">
            <span class="price-label">Total Bill Amount</span>
            <span class="price-val"><?= formatPrice($booking['total_price']) ?></span>
        </div>
    </div>
    
    <!-- eSewa Standard Redirection Form -->
    <form id="esewa-form" action="<?= htmlspecialchars($formAction) ?>" method="POST">
        <?php foreach ($paymentParams as $name => $value): ?>
            <input type="hidden" name="<?= htmlspecialchars($name) ?>" value="<?= htmlspecialchars((string)$value) ?>">
        <?php endforeach; ?>
        
        <button type="submit" class="btn-pay">
            <i class="ti ti-wallet"></i> Pay with eSewa Now
        </button>
    </form>
</div>

<script>
    // Automatically submit the eSewa form after a short delay for smooth UI presentation
    window.addEventListener('DOMContentLoaded', () => {
        setTimeout(() => {
            document.getElementById('esewa-form').submit();
        }, 1500);
    });
</script>
</body>
</html>
