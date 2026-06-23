<?php
require_once __DIR__ . '/../config/config.php';
requireLogin();

use RemoteMerge\Esewa\EsewaFactory;
use RemoteMerge\Esewa\Exceptions\EsewaException;

$encodedResponse = $_GET['data'] ?? '';
if (empty($encodedResponse)) {
    header("Location: ../user/dashboard.php");
    exit();
}

$success = false;
$error_message = '';
$booking = null;
$transaction_code = '';
$total_amount_paid = 0;

try {
    // Initialize eSewa Client
    $epay = EsewaFactory::createEpay([
        'environment'  => ESEWA_ENVIRONMENT,
        'product_code' => ESEWA_PRODUCT_CODE,
        'secret_key'   => ESEWA_SECRET_KEY,
        'success_url'  => SITE_URL . '/booking/payment_success.php',
        'failure_url'  => SITE_URL . '/booking/payment_failure.php',
    ]);

    // Verify cryptographic signature of the redirect response
    $response = $epay->verifyPayment($encodedResponse);

    // Extract booking ID (format: BOOKING-ID-TIMESTAMP)
    $parts = explode('-', $response['transaction_uuid']);
    $booking_id = isset($parts[1]) ? (int)$parts[1] : 0;

    if (!$booking_id) {
        throw new EsewaException("Invalid booking reference key.");
    }

    // Fetch booking details
    $stmt = $pdo->prepare("
        SELECT b.*, p.name AS package_name, p.location
        FROM bookings b
        JOIN packages p ON b.package_id = p.id
        WHERE b.id = ? AND b.user_id = ?
    ");
    $stmt->execute([$booking_id, $_SESSION['user_id']]);
    $booking = $stmt->fetch();

    if (!$booking) {
        throw new EsewaException("Associated booking record not found.");
    }

    // Query status directly from eSewa (server-to-server) to prevent response manipulation
    $statusRes = $epay->checkStatus($response['transaction_uuid'], (float)$response['total_amount']);

    if (($statusRes['status'] ?? '') !== 'COMPLETE') {
        throw new EsewaException("Transaction verification unsuccessful. Status: " . ($statusRes['status'] ?? 'PENDING'));
    }

    $transaction_code = $response['transaction_code'] ?? 'N/A';
    $total_amount_paid = (float)$response['total_amount'];

    // Update payment & booking status
    if ($booking['payment_status'] !== 'paid') {
        $notes = "Paid via eSewa. Txn Code: {$transaction_code}. Total: Rs. " . number_format($total_amount_paid) . ".";
        
        $up = $pdo->prepare("
            UPDATE bookings 
            SET payment_status = 'paid', status = 'confirmed', notes = ? 
            WHERE id = ?
        ");
        $up->execute([$notes, $booking_id]);
    }

    $success = true;
} catch (Exception $e) {
    $error_message = $e->getMessage();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Payment Successful — NepalTravels</title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@tabler/icons-webfont@latest/dist/tabler-icons.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Outfit', sans-serif;
            background: #f7f9fc;
            color: #1e293b;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 24px;
        }
        .success-card {
            background: #fff;
            border-radius: 24px;
            max-width: 520px;
            width: 100%;
            padding: 48px 36px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.04);
            border: 1px solid #e2e8f0;
            text-align: center;
        }
        .success-icon {
            width: 72px;
            height: 72px;
            background: #d1fae5;
            color: #059669;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 36px;
            margin: 0 auto 24px;
        }
        .error-icon {
            width: 72px;
            height: 72px;
            background: #fee2e2;
            color: #dc2626;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 36px;
            margin: 0 auto 24px;
        }
        .card-title {
            font-size: 24px;
            font-weight: 800;
            margin-bottom: 12px;
            color: #0f172a;
        }
        .card-sub {
            font-size: 14px;
            color: #64748b;
            margin-bottom: 32px;
            line-height: 1.6;
        }
        .details-list {
            background: #f8fafc;
            border: 1px solid #f1f5f9;
            border-radius: 16px;
            padding: 20px;
            margin-bottom: 36px;
            text-align: left;
            font-size: 14px;
        }
        .detail-item {
            display: flex;
            justify-content: space-between;
            padding: 10px 0;
            border-bottom: 1px dashed #e2e8f0;
        }
        .detail-item:last-child {
            border-bottom: none;
            padding-bottom: 0;
        }
        .detail-item:first-child {
            padding-top: 0;
        }
        .detail-lbl {
            color: #64748b;
            font-weight: 500;
        }
        .detail-val {
            color: #0f172a;
            font-weight: 700;
        }
        .btn-home {
            background: #1B3A6B;
            color: #fff;
            border: none;
            border-radius: 12px;
            padding: 14px 28px;
            font-size: 15px;
            font-weight: 700;
            width: 100%;
            cursor: pointer;
            transition: background 0.2s;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            text-decoration: none;
            box-shadow: 0 4px 12px rgba(27, 58, 107, 0.2);
        }
        .btn-home:hover {
            background: #142a50;
        }
        .btn-retry {
            background: #dc2626;
            color: #fff;
            border: none;
            border-radius: 12px;
            padding: 14px 28px;
            font-size: 15px;
            font-weight: 700;
            width: 100%;
            cursor: pointer;
            transition: background 0.2s;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            text-decoration: none;
        }
        .btn-retry:hover {
            background: #b91c1c;
        }
    </style>
</head>
<body>

<div class="success-card">
    <?php if ($success): ?>
        <div class="success-icon">
            <i class="ti ti-circle-check"></i>
        </div>
        <h1 class="card-title">Payment Completed!</h1>
        <p class="card-sub">Thank you! Your payment has been processed successfully and your booking is now confirmed.</p>
        
        <div class="details-list">
            <div class="detail-item">
                <span class="detail-lbl">Trek Package</span>
                <span class="detail-val"><?= htmlspecialchars($booking['package_name']) ?></span>
            </div>
            <div class="detail-item">
                <span class="detail-lbl">Travel Date</span>
                <span class="detail-val"><?= date('F j, Y', strtotime($booking['travel_date'])) ?></span>
            </div>
            <div class="detail-item">
                <span class="detail-lbl">eSewa Reference ID</span>
                <span class="detail-val" style="font-family: monospace;"><?= htmlspecialchars($transaction_code) ?></span>
            </div>
            <div class="detail-item">
                <span class="detail-lbl">Total Paid</span>
                <span class="detail-val" style="color: #059669; font-size: 16px;"><?= formatPrice($total_amount_paid) ?></span>
            </div>
        </div>
        
        <a href="../user/dashboard.php" class="btn-home">
            <i class="ti ti-layout-dashboard"></i> Return to Dashboard
        </a>
    <?php else: ?>
        <div class="error-icon">
            <i class="ti ti-circle-x"></i>
        </div>
        <h1 class="card-title">Verification Failed</h1>
        <p class="card-sub">We received the redirect, but could not securely verify the transaction with eSewa.</p>
        
        <div class="details-list" style="background: #fff8f8; border-color: #fee2e2;">
            <div class="detail-item" style="border-bottom: none;">
                <span class="detail-lbl" style="color: #991b1b;">Error Details</span>
                <span class="detail-val" style="color: #991b1b;"><?= htmlspecialchars($error_message) ?></span>
            </div>
        </div>
        
        <a href="../user/dashboard.php" class="btn-retry">
            <i class="ti ti-arrow-left"></i> Go back to Dashboard
        </a>
    <?php endif; ?>
</div>

</body>
</html>
