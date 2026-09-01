<?php
require_once __DIR__ . '/../config/config.php';

// Must be logged in to book a trek — send them to login and bring them back here after.
if (!isset($_SESSION['user_id'])) {
    $redirectBack = 'booking/booking.php' . (isset($_GET['package_id']) ? '?package_id=' . (int)$_GET['package_id'] : '');
    $_SESSION['post_login_redirect'] = $redirectBack;
    header("Location: ../auth/login.php");
    exit();
}

$package_id = (int)($_GET['package_id'] ?? $_POST['package_id'] ?? 0);
if (!$package_id) {
    header("Location: ../packages/trek_list.php");
    exit();
}

$stmt = $pdo->prepare("SELECT * FROM packages WHERE id = ?");
$stmt->execute([$package_id]);
$package = $stmt->fetch();

if (!$package) {
    header("Location: ../packages/trek_list.php");
    exit();
}

$errors = [];
$travelers  = 1;
$travel_date = '';
$notes = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verifyCsrfToken($_POST['csrf_token'] ?? '')) {
        $errors[] = 'Your session has expired. Please try submitting the form again.';
    }

    $travelers   = (int)($_POST['travelers'] ?? 0);
    $travel_date = trim($_POST['travel_date'] ?? '');
    $notes       = trim($_POST['notes'] ?? '');

    if ($travelers < 1 || $travelers > 20) {
        $errors[] = 'Please choose between 1 and 20 travelers.';
    }

    $today = new DateTime('today');
    $parsedDate = DateTime::createFromFormat('!Y-m-d', $travel_date);
    if (!$travel_date || !$parsedDate || $parsedDate->format('Y-m-d') !== $travel_date) {
        $errors[] = 'Please choose a valid travel date.';
    } elseif ($parsedDate <= $today) {
        $errors[] = 'Travel date must be at least one day from today.';
    }

    if (empty($errors)) {
        $total_price = (float)$package['price'] * $travelers;

        $insert = $pdo->prepare("
            INSERT INTO bookings (user_id, package_id, travelers, travel_date, total_price, status, payment_status, notes)
            VALUES (?, ?, ?, ?, ?, 'pending', 'pending', ?)
        ");

        try {
            $insert->execute([
                $_SESSION['user_id'],
                $package_id,
                $travelers,
                $travel_date,
                $total_price,
                $notes !== '' ? $notes : null,
            ]);
            $booking_id = (int)$pdo->lastInsertId();

            $_SESSION['flash_success'] = 'Booking created! Complete payment below to confirm your seat on "' . $package['name'] . '".';
            header("Location: ../user/dashboard.php");
            exit();
        } catch (PDOException $e) {
            $errors[] = 'Something went wrong while saving your booking. Please try again.';
        }
    }
}

$csrf_token = generateCsrfToken();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Book <?= htmlspecialchars($package['name']) ?> — NepalTravels</title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@tabler/icons-webfont@latest/dist/tabler-icons.min.css">
    <style>
        :root {
            --nt-saffron: #f4a45a;
            --nt-ink: #1a1814;
            --nt-black: #0d0d0d;
            --nt-bg: #f7f6f3;
            --nt-muted: #6b6760;
            --nt-red-bg: rgba(239,68,68,0.10);
            --nt-amber-bg: rgba(245,158,11,0.12);
            --nt-green-bg: rgba(16,185,129,0.10);
        }
        body.bkf-page { background: var(--nt-bg); }

        .bkf-page .bkf-wrap {
            max-width: 980px;
            margin: 0 auto;
            padding: 40px 20px 80px;
            display: grid;
            grid-template-columns: 1.3fr 1fr;
            gap: 28px;
        }
        @media (max-width: 820px) {
            .bkf-page .bkf-wrap { grid-template-columns: 1fr; }
        }

        .bkf-page .bkf-card {
            background: #fff;
            border: 1px solid #eee9e2;
            border-radius: 16px;
            padding: 28px;
        }
        .bkf-page .bkf-title {
            font-size: 22px;
            font-weight: 800;
            color: var(--nt-ink);
            margin: 0 0 4px;
        }
        .bkf-page .bkf-sub {
            color: var(--nt-muted);
            font-size: 14px;
            margin: 0 0 24px;
        }

        .bkf-page .form-group { margin-bottom: 18px; }
        .bkf-page .form-group label {
            display: block;
            font-size: 13px;
            font-weight: 700;
            color: var(--nt-ink);
            margin-bottom: 6px;
        }
        .bkf-page .form-group input,
        .bkf-page .form-group textarea {
            width: 100%;
            padding: 12px 14px;
            border: 1px solid #e0dbd3;
            border-radius: 10px;
            font-size: 14px;
            font-family: inherit;
            background: #fdfcfa;
            color: var(--nt-ink);
            transition: border-color .15s ease, box-shadow .15s ease;
        }
        .bkf-page .form-group input:focus,
        .bkf-page .form-group textarea:focus {
            outline: none;
            border-color: var(--nt-saffron);
            box-shadow: 0 0 0 3px rgba(244,164,90,0.15);
        }
        .bkf-page .form-group textarea { resize: vertical; min-height: 80px; }

        .bkf-page .alert {
            border-radius: 10px;
            padding: 12px 16px;
            font-size: 14px;
            margin-bottom: 18px;
        }
        .bkf-page .alert-error { background: var(--nt-red-bg); color: #b91c1c; }
        .bkf-page .alert ul { margin: 0; padding-left: 18px; }

        .bkf-page .btn-submit {
            width: 100%;
            background: var(--nt-black);
            color: #fff;
            border: none;
            padding: 14px 20px;
            border-radius: 10px;
            font-size: 15px;
            font-weight: 700;
            cursor: pointer;
            transition: transform .15s ease, background .15s ease;
        }
        .bkf-page .btn-submit:hover { transform: translateY(-1px); background: #000; }
        .bkf-page .btn-submit:focus-visible { outline: 3px solid var(--nt-saffron); outline-offset: 2px; }

        /* Summary sidebar */
        .bkf-page .bkf-summary { position: sticky; top: 20px; height: fit-content; }
        .bkf-page .bkf-summary-img {
            width: 100%;
            height: 160px;
            border-radius: 12px;
            object-fit: cover;
            display: block;
            margin-bottom: 16px;
        }
        .bkf-page .bkf-summary h3 {
            font-size: 17px;
            font-weight: 800;
            color: var(--nt-ink);
            margin: 0 0 6px;
        }
        .bkf-page .bkf-meta {
            font-size: 13px;
            color: var(--nt-muted);
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
            margin-bottom: 16px;
        }
        .bkf-page .bkf-meta span { display: flex; align-items: center; gap: 4px; }
        .bkf-page .badge-difficulty {
            font-size: 12px;
            font-weight: 700;
            padding: 3px 10px;
            border-radius: 999px;
            text-transform: capitalize;
        }
        .bkf-page .badge-difficulty.easy     { background: var(--nt-green-bg); color: #065f46; }
        .bkf-page .badge-difficulty.moderate { background: var(--nt-amber-bg); color: #92400e; }
        .bkf-page .badge-difficulty.hard     { background: var(--nt-red-bg);   color: #b91c1c; }

        .bkf-page .bkf-price-row {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 12px 0;
            border-top: 1px solid #eee9e2;
            font-size: 14px;
            color: var(--nt-muted);
        }
        .bkf-page .bkf-price-row.total {
            border-top: 1px solid #eee9e2;
            margin-top: 6px;
            font-size: 17px;
            font-weight: 800;
            color: var(--nt-ink);
        }
    </style>
</head>
<body class="bkf-page">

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

<div class="bkf-wrap">
    <div class="bkf-card">
        <h1 class="bkf-title">Book Your Trek</h1>
        <p class="bkf-sub">Fill in your trip details below. You'll be able to pay securely on the next step.</p>

        <?php if (!empty($errors)): ?>
        <div class="alert alert-error">
            <ul>
                <?php foreach ($errors as $err): ?>
                    <li><?= htmlspecialchars($err) ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
        <?php endif; ?>

        <form method="POST" action="booking.php?package_id=<?= (int)$package['id'] ?>">
            <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrf_token) ?>">
            <input type="hidden" name="package_id" value="<?= (int)$package['id'] ?>">

            <div class="form-group">
                <label for="travelers">Number of Travelers</label>
                <input type="number" id="travelers" name="travelers" min="1" max="20"
                       value="<?= htmlspecialchars((string)($travelers ?: 1)) ?>" required>
            </div>

            <div class="form-group">
                <label for="travel_date">Travel Date</label>
                <input type="date" id="travel_date" name="travel_date"
                       min="<?= date('Y-m-d', strtotime('+1 day')) ?>"
                       value="<?= htmlspecialchars($travel_date) ?>" required>
            </div>

            <div class="form-group">
                <label for="notes">Special Requests <span style="font-weight:400;color:var(--nt-muted);">(optional)</span></label>
                <textarea id="notes" name="notes" placeholder="Dietary needs, accessibility, gear rental, etc."><?= htmlspecialchars($notes) ?></textarea>
            </div>

            <button type="submit" class="btn-submit">
                <i class="ti ti-backpack"></i> Confirm Booking
            </button>
        </form>
    </div>

    <div class="bkf-card bkf-summary">
        <img class="bkf-summary-img" src="<?= htmlspecialchars(getPackageImageUrl($package['name'] ?? '', $package['image_url'] ?? ''), ENT_QUOTES, 'UTF-8') ?>" alt="<?= htmlspecialchars($package['name'], ENT_QUOTES, 'UTF-8') ?>">
        <h3><?= htmlspecialchars($package['name']) ?></h3>
        <div class="bkf-meta">
            <span><i class="ti ti-map-pin"></i> <?= htmlspecialchars($package['location'] ?? 'Nepal') ?></span>
            <span><i class="ti ti-clock"></i> <?= (int)$package['duration_days'] ?> days</span>
            <span class="badge-difficulty <?= htmlspecialchars($package['difficulty']) ?>"><?= htmlspecialchars(ucfirst($package['difficulty'])) ?></span>
        </div>

        <div class="bkf-price-row">
            <span>Price per person</span>
            <span><?= formatPrice($package['price']) ?></span>
        </div>
        <div class="bkf-price-row">
            <span>Travelers</span>
            <span id="summary-travelers"><?= (int)($travelers ?: 1) ?></span>
        </div>
        <div class="bkf-price-row total">
            <span>Total</span>
            <span id="summary-total"><?= formatPrice((float)$package['price'] * ($travelers ?: 1)) ?></span>
        </div>
    </div>
</div>

<script>
    // Live-update the price summary as the traveler count changes (matches server-side calc).
    (function () {
        var pricePerPerson = <?= json_encode((float)$package['price']) ?>;
        var travelersInput = document.getElementById('travelers');
        var summaryTravelers = document.getElementById('summary-travelers');
        var summaryTotal = document.getElementById('summary-total');

        function formatRs(n) {
            return 'Rs. ' + Math.round(n).toLocaleString('en-US');
        }

        travelersInput.addEventListener('input', function () {
            var count = parseInt(travelersInput.value, 10);
            if (isNaN(count) || count < 1) count = 1;
            summaryTravelers.textContent = count;
            summaryTotal.textContent = formatRs(pricePerPerson * count);
        });
    })();
</script>
</body>
</html>
