<?php
require_once __DIR__ . '/../config/config.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: ../auth/login.php");
    exit();
}

$stmt = $pdo->prepare("
    SELECT b.*, p.name AS package_name, p.duration_days, p.difficulty
    FROM bookings b
    JOIN packages p ON p.id = b.package_id
    WHERE b.user_id = ?
    ORDER BY b.created_at DESC
");
$stmt->execute([$_SESSION['user_id']]);
$bookings = $stmt->fetchAll();

function statusBadgeClass($status) {
    switch ($status) {
        case 'confirmed': return 'badge-green';
        case 'pending':   return 'badge-amber';
        case 'cancelled': return 'badge-red';
        case 'completed': return 'badge-green';
        default:          return 'badge-amber';
    }
}

function paymentBadgeClass($status) {
    switch ($status) {
        case 'paid':    return 'badge-green';
        case 'pending': return 'badge-amber';
        case 'failed':  return 'badge-red';
        default:        return 'badge-amber';
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Bookings — NepalTravels</title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@tabler/icons-webfont@latest/dist/tabler-icons.min.css">
    <style>
        :root {
            --nt-saffron: #f4a45a;
            --nt-ink: #1a1814;
            --nt-bg: #f7f6f3;
            --nt-muted: #6b6760;
            --nt-red-bg: rgba(239,68,68,0.10);
            --nt-amber-bg: rgba(245,158,11,0.12);
            --nt-green-bg: rgba(16,185,129,0.10);
        }
        body { background: var(--nt-bg); }

        .bk-wrap {
            max-width: 900px;
            margin: 0 auto;
            padding: 40px 20px 80px;
        }
        .bk-header { margin-bottom: 28px; }
        .bk-header h1 {
            font-size: 24px;
            font-weight: 800;
            color: var(--nt-ink);
            margin: 0 0 4px;
        }
        .bk-header p {
            color: var(--nt-muted);
            font-size: 14px;
            margin: 0;
        }

        .bk-card {
            background: #fff;
            border: 1px solid #eee9e2;
            border-radius: 14px;
            padding: 20px 22px;
            margin-bottom: 16px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 16px;
            flex-wrap: wrap;
        }
        .bk-info { flex: 1; min-width: 220px; }
        .bk-name {
            font-size: 16px;
            font-weight: 700;
            color: var(--nt-ink);
            margin-bottom: 4px;
        }
        .bk-meta {
            font-size: 13px;
            color: var(--nt-muted);
            display: flex;
            flex-wrap: wrap;
            gap: 12px;
        }
        .bk-meta span { display: flex; align-items: center; gap: 4px; }

        .bk-badges {
            display: flex;
            gap: 8px;
            flex-wrap: wrap;
        }
        .badge {
            font-size: 12px;
            font-weight: 600;
            padding: 4px 10px;
            border-radius: 999px;
            text-transform: capitalize;
        }
        .badge-green { background: var(--nt-green-bg); color: #065f46; }
        .badge-amber { background: var(--nt-amber-bg); color: #92400e; }
        .badge-red   { background: var(--nt-red-bg);   color: #b91c1c; }

        .bk-right {
            display: flex;
            flex-direction: column;
            align-items: flex-end;
            gap: 8px;
        }
        .bk-price {
            font-size: 16px;
            font-weight: 800;
            color: var(--nt-ink);
        }
        .bk-pay-btn {
            font-size: 13px;
            font-weight: 700;
            color: #fff;
            background: var(--nt-ink);
            padding: 7px 14px;
            border-radius: 8px;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 6px;
        }
        .bk-pay-btn:hover { background: #000; }

        .bk-empty {
            background: #fff;
            border: 1px dashed #e0dbd3;
            border-radius: 14px;
            padding: 60px 20px;
            text-align: center;
        }
        .bk-empty i { font-size: 40px; color: var(--nt-saffron); margin-bottom: 14px; }
        .bk-empty h3 { color: var(--nt-ink); margin: 0 0 6px; }
        .bk-empty p { color: var(--nt-muted); font-size: 14px; margin: 0 0 20px; }
        .bk-empty a {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            background: var(--nt-ink);
            color: #fff;
            font-weight: 700;
            font-size: 14px;
            padding: 10px 18px;
            border-radius: 8px;
            text-decoration: none;
        }
    </style>
</head>
<body>

<nav class="nb nb-light">
    <div class="nb-logo">Nepal<span>Travels</span></div>
    <ul class="nb-links">
        <li><a href="../packages/trek_list.php">Browse packages</a></li>
    </ul>
    <ul class="nb-links">
        <li><a href="../user/dashboard.php">Dashboard</a></li>
        <li><a href="../auth/logout.php" class="nb-cta">Sign out</a></li>
    </ul>
</nav>

<div class="bk-wrap">
    <div class="bk-header">
        <h1>My Bookings</h1>
        <p>Every trek you've booked with NepalTravels, in one place.</p>
    </div>

    <?php if (empty($bookings)): ?>
    <div class="bk-empty">
        <i class="ti ti-backpack"></i>
        <h3>No bookings yet</h3>
        <p>Once you book a trek, it'll show up here.</p>
        <a href="../packages/trek_list.php"><i class="ti ti-compass"></i> Browse treks</a>
    </div>
    <?php else: ?>
        <?php foreach ($bookings as $b): ?>
        <div class="bk-card">
            <div class="bk-info">
                <div class="bk-name"><?= htmlspecialchars($b['package_name']) ?></div>
                <div class="bk-meta">
                    <span><i class="ti ti-calendar"></i> <?= htmlspecialchars(date('d M Y', strtotime($b['travel_date']))) ?></span>
                    <span><i class="ti ti-users"></i> <?= (int)$b['travelers'] ?> traveler<?= $b['travelers'] > 1 ? 's' : '' ?></span>
                    <span><i class="ti ti-mountain"></i> <?= htmlspecialchars(ucfirst($b['difficulty'])) ?></span>
                </div>
                <div class="bk-badges" style="margin-top:10px;">
                    <span class="badge <?= statusBadgeClass($b['status']) ?>"><?= htmlspecialchars($b['status']) ?></span>
                    <span class="badge <?= paymentBadgeClass($b['payment_status']) ?>">payment: <?= htmlspecialchars($b['payment_status']) ?></span>
                </div>
            </div>
            <div class="bk-right">
                <div class="bk-price"><?= function_exists('formatPrice') ? formatPrice($b['total_price']) : ('Rs. ' . number_format($b['total_price'])) ?></div>
                <?php if ($b['payment_status'] === 'pending'): ?>
                <a href="../booking/pay.php?booking_id=<?= (int)$b['id'] ?>" class="bk-pay-btn">
                    <i class="ti ti-credit-card"></i> Pay now
                </a>
                <?php endif; ?>
            </div>
        </div>
        <?php endforeach; ?>
    <?php endif; ?>
</div>

</body>
</html>