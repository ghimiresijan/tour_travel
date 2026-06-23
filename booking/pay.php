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
    <style>
        body {
            font-family: 'Outfit', sans-serif;
            background: radial-gradient(circle at 10% 20%, rgba(26,32,44,1) 0%, rgba(20,24,33,1) 90.1%);
            color: #fff;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 24px;
        }
        .checkout-container {
            background: rgba(255, 255, 255, 0.03);
            backdrop-filter: blur(16px);
            border: 1px solid rgba(255, 255, 255, 0.08);
            border-radius: 24px;
            max-width: 480px;
            width: 100%;
            padding: 40px 32px;
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.4);
            text-align: center;
            position: relative;
            overflow: hidden;
        }
        .checkout-container::before {
            content: '';
            position: absolute;
            top: -50%;
            left: -50%;
            width: 200%;
            height: 200%;
            background: radial-gradient(circle, rgba(99,102,241,0.06) 0%, transparent 50%);
            pointer-events: none;
        }
        .logo-wrap {
            font-size: 26px;
            font-weight: 800;
            margin-bottom: 24px;
            letter-spacing: -0.5px;
        }
        .logo-wrap span {
            color: #f4a45a;
        }
        .loader-ring {
            width: 72px;
            height: 72px;
            border: 4px solid rgba(255,255,255,0.05);
            border-top: 4px solid #10b981;
            border-radius: 50%;
            margin: 0 auto 28px;
            animation: spin 1s linear infinite;
        }
        .trip-preview {
            background: rgba(255, 255, 255, 0.02);
            border: 1px solid rgba(255, 255, 255, 0.05);
            border-radius: 16px;
            padding: 20px;
            margin-bottom: 32px;
            text-align: left;
        }
        .trip-label {
            font-size: 11px;
            color: #888;
            text-transform: uppercase;
            font-weight: 600;
            letter-spacing: 0.5px;
            margin-bottom: 6px;
        }
        .trip-name {
            font-size: 18px;
            font-weight: 700;
            margin-bottom: 12px;
            color: #fff;
        }
        .trip-meta {
            display: flex;
            gap: 16px;
            font-size: 13px;
            color: #aaa;
            margin-bottom: 16px;
        }
        .trip-meta span {
            display: inline-flex;
            align-items: center;
            gap: 4px;
        }
        .price-row {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding-top: 14px;
            border-top: 1px solid rgba(255,255,255,0.06);
        }
        .price-label {
            font-size: 14px;
            color: #aaa;
        }
        .price-val {
            font-size: 20px;
            font-weight: 800;
            color: #10b981;
        }
        .checkout-title {
            font-size: 20px;
            font-weight: 700;
            margin-bottom: 8px;
            color: #fff;
        }
        .checkout-sub {
            font-size: 14px;
            color: #aaa;
            margin-bottom: 32px;
            line-height: 1.6;
        }
        .btn-pay {
            background: #10b981;
            color: #fff;
            border: none;
            border-radius: 12px;
            padding: 14px 28px;
            font-size: 15px;
            font-weight: 700;
            width: 100%;
            cursor: pointer;
            transition: all 0.2s;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            box-shadow: 0 4px 14px rgba(16, 185, 129, 0.3);
            text-decoration: none;
        }
        .btn-pay:hover {
            background: #059669;
            transform: translateY(-1px);
        }
        @keyframes spin {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }
    </style>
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
