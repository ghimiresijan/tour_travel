<?php
require_once __DIR__ . '/../config/config.php';

$id = (int)($_GET['id'] ?? 0);
if (!$id) {
    header("Location: trek_list.php");
    exit();
}

$stmt = $pdo->prepare("SELECT * FROM packages WHERE id = ?");
$stmt->execute([$id]);
$pkg = $stmt->fetch();

if (!$pkg) {
    header("Location: trek_list.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($pkg['name']) ?> — NepalTravels</title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@tabler/icons-webfont@latest/dist/tabler-icons.min.css">
    <style>
        .detail-wrap {
            max-width: 1000px;
            margin: 40px auto 80px;
            padding: 0 20px;
        }
        .detail-header-img {
            height: 400px;
            border-radius: 16px;
            background-size: cover;
            background-position: center;
            position: relative;
            overflow: hidden;
            margin-bottom: 30px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
            background-color: #d4cfc9;
        }
        .detail-header-overlay {
            position: absolute;
            inset: 0;
            background: linear-gradient(to top, rgba(0,0,0,0.7) 0%, transparent 60%);
        }
        .detail-header-info {
            position: absolute;
            bottom: 30px;
            left: 30px;
            right: 30px;
            color: #fff;
        }
        .detail-header-info h1 {
            font-size: 36px;
            font-weight: 800;
            margin-bottom: 8px;
            letter-spacing: -0.5px;
        }
        .detail-meta-tags {
            display: flex;
            gap: 12px;
            flex-wrap: wrap;
        }
        .detail-meta-tag {
            background: rgba(255,255,255,0.2);
            backdrop-filter: blur(4px);
            padding: 4px 12px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
            display: flex;
            align-items: center;
            gap: 6px;
        }
        .detail-grid {
            display: grid;
            grid-template-columns: 2fr 1fr;
            gap: 30px;
            align-items: start;
        }
        .detail-body-card {
            background: #fff;
            border: 1px solid #e8e4df;
            border-radius: 16px;
            padding: 30px;
            box-shadow: 0 4px 20px rgba(0,0,0,0.02);
        }
        .detail-body-card h2 {
            font-size: 20px;
            font-weight: 800;
            color: #1a1a1a;
            margin-bottom: 16px;
        }
        .detail-body-card p {
            color: #555;
            line-height: 1.7;
            font-size: 15px;
            margin-bottom: 24px;
        }
        .spec-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 16px;
            background: #fdfcfa;
            border: 1px solid #f0ece8;
            border-radius: 12px;
            padding: 20px;
        }
        .spec-item {
            display: flex;
            align-items: center;
            gap: 12px;
        }
        .spec-icon {
            width: 36px;
            height: 36px;
            background: rgba(27, 58, 107, 0.08);
            border-radius: 8px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 18px;
            color: #1B3A6B;
            flex-shrink: 0;
        }
        .spec-label {
            font-size: 11px;
            color: #888;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            font-weight: 600;
        }
        .spec-val {
            font-size: 14px;
            font-weight: 700;
            color: #1a1a1a;
            margin-top: 2px;
        }
        .booking-sidebar-card {
            background: #fff;
            border: 1px solid #e8e4df;
            border-radius: 16px;
            padding: 24px;
            box-shadow: 0 4px 20px rgba(0,0,0,0.04);
            position: sticky;
            top: 100px;
        }
        .sidebar-price-label {
            font-size: 12px;
            color: #888;
            text-transform: uppercase;
            font-weight: 600;
            letter-spacing: 0.5px;
        }
        .sidebar-price {
            font-size: 32px;
            font-weight: 900;
            color: #1a1a1a;
            margin: 4px 0 16px;
        }
        .sidebar-price span {
            font-size: 14px;
            color: #888;
            font-weight: 500;
        }
        .btn-sidebar-book {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            background: #1B3A6B;
            color: #fff;
            border: none;
            border-radius: 10px;
            padding: 14px;
            font-size: 15px;
            font-weight: 700;
            width: 100%;
            cursor: pointer;
            transition: background .2s;
            text-decoration: none;
        }
        .btn-sidebar-book:hover {
            background: #142a50;
        }
        .btn-sidebar-signin {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            background: #1a1a1a;
            color: #fff;
            border: none;
            border-radius: 10px;
            padding: 14px;
            font-size: 15px;
            font-weight: 700;
            width: 100%;
            cursor: pointer;
            transition: background .2s;
            text-decoration: none;
        }
        .btn-sidebar-signin:hover {
            background: #333;
        }
        @media (max-width: 768px) {
            .detail-header-img {
                height: 300px;
            }
            .detail-header-info h1 {
                font-size: 28px;
            }
            .detail-grid {
                grid-template-columns: 1fr;
            }
            .booking-sidebar-card {
                position: static;
            }
        }
    </style>
</head>
<body>

<!-- Navbar -->
<nav class="nb nb-light">
    <div class="nb-logo">Nepal<span>Travels</span></div>
    <ul class="nb-links">
        <li><a href="../index.php">Home</a></li>
        <li><a href="trek_list.php" style="color:#1a1a1a;font-weight:700;">Packages</a></li>
        <?php if (isset($_SESSION['user_id'])): ?>
        <li><a href="../user/dashboard.php">My Bookings</a></li>
        <li><a href="../auth/logout.php" class="nb-cta">Sign out</a></li>
        <?php else: ?>
        <li><a href="../auth/login.php">Sign in</a></li>
        <li><a href="../auth/register.php" class="nb-cta">Get started</a></li>
        <?php endif; ?>
    </ul>
</nav>

<div class="detail-wrap">
    <a href="trek_list.php" style="display:inline-flex;align-items:center;gap:6px;font-size:13px;color:#888;margin-bottom:20px;text-decoration:none;font-weight:600;">
        <i class="ti ti-arrow-left"></i> Back to packages
    </a>

    <!-- Header Image banner -->
    <div class="detail-header-img" style="background-image: url('<?= htmlspecialchars($pkg['image_url'] ?? 'https://images.unsplash.com/photo-1533130061792-64b345e4a833?w=1000&auto=format&fit=crop&q=80') ?>');">
        <div class="detail-header-overlay"></div>
        <div class="detail-header-info">
            <?php if (!empty($pkg['location'])): ?>
            <div class="pkg-location" style="color: #f4a45a; font-weight:700; font-size:12px; margin-bottom:8px; text-transform:uppercase; letter-spacing:0.5px;">
                <i class="ti ti-map-pin"></i> <?= htmlspecialchars($pkg['location']) ?>
            </div>
            <?php endif; ?>
            <h1><?= htmlspecialchars($pkg['name']) ?></h1>
            <div class="detail-meta-tags">
                <span class="detail-meta-tag"><i class="ti ti-calendar"></i> <?= $pkg['duration_days'] ?> days</span>
                <span class="detail-meta-tag"><i class="ti ti-activity"></i> <?= ucfirst($pkg['difficulty']) ?> difficulty</span>
                <?php if ($pkg['max_altitude']): ?>
                <span class="detail-meta-tag"><i class="ti ti-mountain"></i> <?= number_format($pkg['max_altitude']) ?>m max altitude</span>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <!-- Details Grid -->
    <div class="detail-grid">
        <div style="display:flex;flex-direction:column;gap:20px;">
            <div class="detail-body-card">
                <h2>Trek Overview</h2>
                <p><?= nl2br(htmlspecialchars($pkg['description'] ?? 'No description has been added for this trek package yet.')) ?></p>
                
                <h2 style="margin-top:20px;margin-bottom:14px;">Trek Specifications</h2>
                <div class="spec-grid">
                    <div class="spec-item">
                        <div class="spec-icon"><i class="ti ti-map-pin"></i></div>
                        <div>
                            <div class="spec-label">Location</div>
                            <div class="spec-val"><?= htmlspecialchars($pkg['location'] ?: 'Nepal') ?></div>
                        </div>
                    </div>
                    <div class="spec-item">
                        <div class="spec-icon"><i class="ti ti-calendar"></i></div>
                        <div>
                            <div class="spec-label">Duration</div>
                            <div class="spec-val"><?= $pkg['duration_days'] ?> Days</div>
                        </div>
                    </div>
                    <div class="spec-item">
                        <div class="spec-icon"><i class="ti ti-activity"></i></div>
                        <div>
                            <div class="spec-label">Difficulty</div>
                            <div class="spec-val"><?= ucfirst($pkg['difficulty']) ?></div>
                        </div>
                    </div>
                    <div class="spec-item">
                        <div class="spec-icon"><i class="ti ti-mountain"></i></div>
                        <div>
                            <div class="spec-label">Max Altitude</div>
                            <div class="spec-val"><?= $pkg['max_altitude'] ? number_format($pkg['max_altitude']) . 'm' : '—' ?></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Sidebar Card -->
        <div class="booking-sidebar-card">
            <div class="sidebar-price-label">Price per person</div>
            <div class="sidebar-price">$<?= number_format($pkg['price']) ?> <span>USD</span></div>
            
            <div style="display:flex;flex-direction:column;gap:10px;margin-bottom:16px;font-size:13px;color:#555;padding-bottom:16px;border-bottom:1px solid #f0ece8;">
                <div style="display:flex;justify-content:between;align-items:center;">
                    <span>⏱️ Duration:</span>
                    <strong style="margin-left:auto;color:#1a1a1a;"><?= $pkg['duration_days'] ?> days</strong>
                </div>
                <div style="display:flex;justify-content:between;align-items:center;">
                    <span>💪 Difficulty:</span>
                    <strong style="margin-left:auto;color:#1a1a1a;"><?= ucfirst($pkg['difficulty']) ?></strong>
                </div>
            </div>

            <?php if (isset($_SESSION['user_id'])): ?>
            <a href="../booking/booking.php?package_id=<?= $pkg['id'] ?>" class="btn-sidebar-book">
                <i class="ti ti-backpack"></i> Book this trek
            </a>
            <?php else: ?>
            <a href="../auth/login.php" class="btn-sidebar-signin">
                <i class="ti ti-login"></i> Sign in to book
            </a>
            <?php endif; ?>
        </div>
    </div>
</div>

</body>
</html>

