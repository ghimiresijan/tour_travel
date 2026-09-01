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

// Never call the SDK with an empty secret. The SDK intentionally throws a
// fatal-level exception for this configuration error, so handle it here with
// a useful local setup message instead.
$esewaSecret = trim((string) ESEWA_SECRET_KEY);
$esewaProductCode = trim((string) ESEWA_PRODUCT_CODE);
if ($esewaSecret === '' || $esewaProductCode === '') {
    http_response_code(503);
    $missing = $esewaSecret === '' ? 'ESEWA_SECRET_KEY' : 'ESEWA_PRODUCT_CODE';
    ?>
    <!DOCTYPE html>
    <html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Payment setup required — NepalTravels</title>
        <style>
            :root { color-scheme: light; font-family: Arial, sans-serif; background:#f7f6f3; color:#1a1814; }
            body { margin:0; min-height:100vh; display:grid; place-items:center; padding:24px; box-sizing:border-box; }
            .notice { width:min(100%,620px); background:#fff; border:1px solid #e8e3dc; border-radius:18px; padding:32px; box-shadow:0 16px 45px rgba(35,29,20,.09); }
            .brand { font-weight:800; font-size:22px; margin-bottom:26px; } .brand span { color:#e89a52; }
            h1 { margin:0 0 12px; font-size:28px; } p { color:#6b6760; line-height:1.65; }
            code { display:block; padding:12px 14px; margin:18px 0; border-radius:10px; background:#f7f6f3; color:#1a1814; font-family:Consolas,monospace; }
            a { color:#1a1814; font-weight:700; }
        </style>
    </head>
    <body><main class="notice">
        <div class="brand">Nepal<span>Travels</span></div>
        <h1>Payment setup required</h1>
        <p>eSewa payment is not configured yet. The application stopped before sending any payment request, so no payment was attempted.</p>
        <code>Missing configuration: <?= htmlspecialchars($missing, ENT_QUOTES, 'UTF-8') ?></code>
        <p>For XAMPP, add a non-empty value to the project environment configuration, restart Apache, then open this payment link again. Keep test mode enabled while developing.</p>
        <p><a href="demo_payment.php?booking_id=<?= (int) $booking['id'] ?>">Open local demo payment</a></p>
        <p><a href="../user/dashboard.php">Return to your dashboard</a></p>
    </main></body>
    </html>
    <?php
    exit;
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
<body class="checkout-page">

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
