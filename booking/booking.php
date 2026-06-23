<?php
require_once __DIR__ . '/../config/config.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: ../auth/login.php?redirect=booking");
    exit();
}

$package_id = (int)($_GET['package_id'] ?? $_POST['package_id'] ?? 0);
if (!$package_id) {
    header("Location: ../packages/trek_list.php");
    exit();
}

$stmt = $pdo->prepare("SELECT * FROM packages WHERE id = ?");
$stmt->execute([$package_id]);
$pkg = $stmt->fetch();

if (!$pkg) {
    header("Location: ../packages/trek_list.php");
    exit();
}

$error   = '';
$success = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $travelers   = max(1, min(8, (int)($_POST['travelers'] ?? 1)));
    $travel_date = $_POST['travel_date'] ?? '';

    if (empty($travel_date)) {
        $error = 'Please choose a travel date.';
    } elseif (strtotime($travel_date) < strtotime('+3 days')) {
        $error = 'Travel date must be at least 3 days from today.';
    } else {
        $total = $pkg['price'] * $travelers;
        $stmt  = $pdo->prepare("
            INSERT INTO bookings (user_id, package_id, travelers, travel_date, total_price, status, payment_status, created_at)
            VALUES (?, ?, ?, ?, ?, 'pending', 'pending', NOW())
        ");
        $stmt->execute([$_SESSION['user_id'], $package_id, $travelers, $travel_date, $total]);
        $booking_id = $pdo->lastInsertId();
        header("Location: pay.php?booking_id=" . $booking_id);
        exit();
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Book Trek — NepalTravels</title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@tabler/icons-webfont@latest/dist/tabler-icons.min.css">
</head>
<body>

<nav class="nb nb-light">
    <div class="nb-logo">Nepal<span>Travels</span></div>
    <ul class="nb-links">
        <li><a href="../packages/trek_list.php">← Back to packages</a></li>
    </ul>
    <ul class="nb-links">
        <li><a href="../user/dashboard.php">My bookings</a></li>
        <li><a href="../auth/logout.php" class="nb-cta">Sign out</a></li>
    </ul>
</nav>

<div class="booking-wrap">
    <?php if ($success): ?>
    <!-- Success state -->
    <div class="booking-card" style="text-align:center;padding:48px 32px;">
        <div style="width:64px;height:64px;background:#d1fae5;border-radius:50%;display:flex;align-items:center;justify-content:center;margin:0 auto 20px;">
            <i class="ti ti-circle-check" style="font-size:32px;color:#065f46;"></i>
        </div>
        <h2 style="font-size:22px;font-weight:800;color:#1a1a1a;margin-bottom:8px;">You're booked!</h2>
        <p style="color:#aaa;font-size:14px;margin-bottom:28px;line-height:1.7;">
            Your booking for <strong style="color:#1a1a1a;"><?= htmlspecialchars($pkg['name']) ?></strong> is confirmed.<br>
            We'll reach out shortly to finalise the details.
        </p>
        <a href="../user/dashboard.php" class="btn-confirm" style="display:inline-flex;max-width:220px;margin:0 auto;">
            <i class="ti ti-layout-dashboard"></i> View my bookings
        </a>
        <a href="../packages/trek_list.php" class="btn-cancel-link">Browse more treks →</a>
    </div>

    <?php else: ?>
    <!-- Booking form -->
    <div class="booking-card">
        <div class="booking-hero">
            <div class="booking-hero-tag">Book your trek</div>
            <h1><?= htmlspecialchars($pkg['name']) ?></h1>
            <div class="booking-hero-meta">
                <span><i class="ti ti-calendar"></i> <?= $pkg['duration_days'] ?> days</span>
                <span><i class="ti ti-mountain"></i> <?= ucfirst($pkg['difficulty']) ?></span>
                <?php if (!empty($pkg['max_altitude'])): ?>
                <span><i class="ti ti-arrow-up"></i> <?= number_format($pkg['max_altitude']) ?>m</span>
                <?php endif; ?>
            </div>
        </div>

        <div class="booking-body">

            <?php if ($error): ?>
            <div class="nt-alert nt-alert-error" style="margin-bottom:20px;">
                <i class="ti ti-alert-circle"></i> <?= htmlspecialchars($error) ?>
            </div>
            <?php endif; ?>

            <!-- Package summary -->
            <div class="pkg-summary-row">
                <div class="pkg-summary-icon">
                    <i class="ti ti-backpack"></i>
                </div>
                <div class="pkg-summary-info">
                    <div class="pkg-summary-name"><?= htmlspecialchars($pkg['name']) ?></div>
                    <div class="pkg-summary-sub"><?= $pkg['duration_days'] ?> days &middot; <?= ucfirst($pkg['difficulty']) ?></div>
                </div>
                <div class="pkg-summary-price">
                    <div class="pkg-price-amount"><?= formatPrice($pkg['price']) ?></div>
                    <div class="pkg-price-per">per person</div>
                </div>
            </div>

            <form method="POST">
                <input type="hidden" name="package_id" value="<?= $pkg['id'] ?>">

                <!-- Traveler count -->
                <label class="nt-label">How many travelers?</label>
                <div class="traveler-grid" id="traveler-grid">
                    <?php for ($i = 1; $i <= 8; $i++): ?>
                    <button type="button"
                        class="t-btn <?= $i === 1 ? 'active' : '' ?>"
                        onclick="selectTravelers(<?= $i ?>)">
                        <div class="t-num"><?= $i ?></div>
                        <div class="t-lbl"><?= $i === 1 ? 'Solo' : ($i === 2 ? 'Duo' : 'pax') ?></div>
                    </button>
                    <?php endfor; ?>
                </div>
                <input type="hidden" name="travelers" id="travelers-input" value="1">

                <!-- Travel date -->
                <div class="fg" style="margin-bottom:22px;">
                    <label for="travel_date">Preferred start date</label>
                    <input type="date" id="travel_date" name="travel_date"
                           min="<?= date('Y-m-d', strtotime('+3 days')) ?>"
                           value="<?= htmlspecialchars($_POST['travel_date'] ?? '') ?>"
                           style="width:100%;padding:11px 14px;border:1.5px solid #e8e4df;border-radius:8px;font-size:14px;font-family:inherit;color:#1a1a1a;background:#fff;outline:none;"
                           required>
                </div>

                <!-- Total -->
                <div class="total-box">
                    <div class="total-label">
                        <i class="ti ti-receipt"></i>
                        Total
                    </div>
                    <div class="total-amount" id="total-display"><?= formatPrice($pkg['price']) ?></div>
                </div>

                <button type="submit" class="btn-confirm">
                    <i class="ti ti-lock"></i>
                    Confirm booking
                </button>
            </form>

            <a href="../packages/trek_list.php" class="btn-cancel-link">← Back to packages</a>

            <div style="margin-top:20px;padding-top:16px;border-top:1px solid #f0ece8;display:flex;gap:16px;justify-content:center;">
                <span style="font-size:12px;color:#bbb;display:flex;align-items:center;gap:4px;">
                    <i class="ti ti-shield-check" style="font-size:14px;color:#4ade80;"></i> Free cancellation 48h
                </span>
                <span style="font-size:12px;color:#bbb;display:flex;align-items:center;gap:4px;">
                    <i class="ti ti-headset" style="font-size:14px;color:#f4a45a;"></i> 24/7 support
                </span>
            </div>
        </div>
    </div>
    <?php endif; ?>
</div>

<script>
const pricePerPerson = <?= (int)$pkg['price'] ?>;

function selectTravelers(n) {
    document.getElementById('travelers-input').value = n;
    document.querySelectorAll('.t-btn').forEach((btn, i) => {
        btn.classList.toggle('active', i + 1 === n);
    });
    const total = pricePerPerson * n;
    document.getElementById('total-display').textContent =
        'Rs. ' + total.toLocaleString();
}
</script>
</body>
</html>
