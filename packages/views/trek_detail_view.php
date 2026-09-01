<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($pkg['name']) ?> — NepalTravels</title>
<link rel="stylesheet" href="../assets/css/main.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@tabler/icons-webfont@latest/dist/tabler-icons.min.css">
    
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
    <div class="detail-header-img" style="background-image: url('<?= htmlspecialchars(getPackageImageUrl($pkg['name'] ?? '', $pkg['image_url'] ?? ''), ENT_QUOTES, 'UTF-8') ?>');">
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
            <div class="sidebar-price"><?= formatPrice($pkg['price']) ?> <span>NPR</span></div>
            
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

