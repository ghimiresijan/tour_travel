<?php
require_once '../../config/config.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: ../auth/login.php");
    exit();
}

$user_id   = $_SESSION['user_id'];
$user_name = $_SESSION['user_name'];

$stmt = $pdo->prepare("
    SELECT b.*, p.name AS package_name, p.duration_days, p.price, p.difficulty
    FROM bookings b
    JOIN packages p ON b.package_id = p.id
    WHERE b.user_id = ?
    ORDER BY b.created_at DESC
");
$stmt->execute([$user_id]);
$bookings = $stmt->fetchAll();

$total     = count($bookings);
$confirmed = count(array_filter($bookings, fn($b) => $b['status'] === 'confirmed'));
$pending   = count(array_filter($bookings, fn($b) => $b['status'] === 'pending'));
$spent     = array_sum(array_column(array_filter($bookings, fn($b) => $b['status'] === 'confirmed'), 'price'));
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Dashboard — NepalTravels</title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@tabler/icons-webfont@latest/dist/tabler-icons.min.css">
</head>
<body>

<!-- Navbar -->
<nav class="nb nb-light">
    <div class="nb-logo">Nepal<span>Travels</span></div>
    <ul class="nb-links">
        <li><a href="../index.php">Home</a></li>
        <li><a href="../packages.php">Packages</a></li>
        <li><a href="../user/dashboard.php" style="color:#1a1a1a;font-weight:700;">My Bookings</a></li>
    </ul>
    <ul class="nb-links">
        <li>
            <a href="#" style="display:flex;align-items:center;gap:6px;">
                <div style="width:28px;height:28px;background:#f5f0eb;border-radius:50%;display:flex;align-items:center;justify-content:center;font-size:12px;font-weight:700;color:#f4a45a;">
                    <?= strtoupper(substr($user_name, 0, 1)) ?>
                </div>
                <?= htmlspecialchars($user_name) ?>
            </a>
        </li>
        <li><a href="../auth/logout.php" class="nb-cta"><i class="ti ti-logout" style="font-size:14px;vertical-align:-1px;"></i> Sign out</a></li>
    </ul>
</nav>

<div class="dashboard-wrap">
    <div class="dashboard-inner">

        <!-- Header -->
        <div class="dashboard-header">
            <h1>Hey, <?= htmlspecialchars(explode(' ', $user_name)[0]) ?>! 👋</h1>
            <p>Here's a summary of your trek bookings.</p>
        </div>

        <!-- Stats -->
        <div class="dashboard-stats">
            <div class="stat-card">
                <div class="stat-icon"><i class="ti ti-backpack"></i></div>
                <div class="stat-number"><?= $total ?></div>
                <div class="stat-label">Total bookings</div>
            </div>
            <div class="stat-card">
                <div class="stat-icon"><i class="ti ti-circle-check"></i></div>
                <div class="stat-number"><?= $confirmed ?></div>
                <div class="stat-label">Confirmed</div>
            </div>
            <div class="stat-card">
                <div class="stat-icon"><i class="ti ti-clock"></i></div>
                <div class="stat-number"><?= $pending ?></div>
                <div class="stat-label">Pending</div>
            </div>
            <div class="stat-card">
                <div class="stat-icon"><i class="ti ti-currency-dollar"></i></div>
                <div class="stat-number">$<?= number_format($spent) ?></div>
                <div class="stat-label">Total spent</div>
            </div>
        </div>

        <!-- Bookings table -->
        <div class="dashboard-section">
            <div class="dashboard-section-header">
                <h2>My bookings</h2>
                <a href="../packages.php" class="btn-primary">
                    <i class="ti ti-plus"></i> Book a trek
                </a>
            </div>

            <?php if (empty($bookings)): ?>
            <div class="empty-state">
                <i class="ti ti-mountain-off"></i>
                <p>No bookings yet — your next adventure is waiting!</p>
                <a href="../packages.php" class="btn-primary">
                    <i class="ti ti-compass"></i> Explore packages
                </a>
            </div>
            <?php else: ?>
            <div class="bookings-table">
                <table>
                    <thead>
                        <tr>
                            <th>Package</th>
                            <th>Duration</th>
                            <th>Difficulty</th>
                            <th>Price</th>
                            <th>Date booked</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($bookings as $b): ?>
                        <tr>
                            <td style="font-weight:600;color:#1a1a1a;"><?= htmlspecialchars($b['package_name']) ?></td>
                            <td><?= $b['duration_days'] ?> days</td>
                            <td>
                                <span class="pkg-diff <?= $b['difficulty'] ?>">
                                    <?= ucfirst($b['difficulty']) ?>
                                </span>
                            </td>
                            <td style="font-weight:700;">$<?= number_format($b['price']) ?></td>
                            <td style="color:#aaa;"><?= date('M j, Y', strtotime($b['created_at'])) ?></td>
                            <td><span class="status <?= $b['status'] ?>"><?= ucfirst($b['status']) ?></span></td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
            <?php endif; ?>
        </div>

    </div>
</div>

</body>
</html>
