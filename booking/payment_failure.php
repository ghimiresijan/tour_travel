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
        .failure-card {
            background: #fff;
            border-radius: 24px;
            max-width: 480px;
            width: 100%;
            padding: 48px 36px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.04);
            border: 1px solid #e2e8f0;
            text-align: center;
        }
        .failure-icon {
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
        .actions-wrap {
            display: flex;
            flex-direction: column;
            gap: 12px;
        }
        .btn-retry {
            background: #1B3A6B;
            color: #fff;
            border: none;
            border-radius: 12px;
            padding: 14px 28px;
            font-size: 15px;
            font-weight: 700;
            cursor: pointer;
            transition: background 0.2s;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            text-decoration: none;
            box-shadow: 0 4px 12px rgba(27, 58, 107, 0.2);
        }
        .btn-retry:hover {
            background: #142a50;
        }
        .btn-dashboard {
            background: #f1f5f9;
            color: #334155;
            border: 1px solid #cbd5e1;
            border-radius: 12px;
            padding: 14px 28px;
            font-size: 15px;
            font-weight: 700;
            cursor: pointer;
            transition: all 0.2s;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            text-decoration: none;
        }
        .btn-dashboard:hover {
            background: #e2e8f0;
            color: #0f172a;
        }
    </style>
</head>
<body>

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
