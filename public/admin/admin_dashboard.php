<?php
require_once '../../config/config.php';
requireAdmin();

$stmt = $pdo->query("SELECT COUNT(*) FROM bookings");
$total_bookings = $stmt->fetchColumn();

$stmt = $pdo->query("SELECT COUNT(*) FROM bookings WHERE status='confirmed'");
$confirmed = $stmt->fetchColumn();

$stmt = $pdo->query("SELECT COUNT(*) FROM bookings WHERE status='pending'");
$pending = $stmt->fetchColumn();

$stmt = $pdo->query("SELECT COUNT(DISTINCT user_id) FROM bookings");
$total_users = $stmt->fetchColumn();

$stmt = $pdo->query("
    SELECT b.*, u.name AS user_name, u.email, p.name AS package_name, p.price
    FROM bookings b
    JOIN users u ON b.user_id = u.id
    JOIN packages p ON b.package_id = p.id
    ORDER BY b.created_at DESC
");
$bookings = $stmt->fetchAll();

$success = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['booking_id'], $_POST['status'])) {
    $allowed = ['pending', 'confirmed', 'cancelled'];
    $status  = $_POST['status'];
    $bid     = (int)$_POST['booking_id'];
    if (in_array($status, $allowed)) {
        $upd = $pdo->prepare("UPDATE bookings SET status = ? WHERE id = ?");
        $upd->execute([$status, $bid]);
        $success = 'Booking status updated.';
        header("Refresh:0");
        exit();
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard — NepalTravels</title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@tabler/icons-webfont@latest/dist/tabler-icons.min.css">
</head>
<body>

<!-- Navbar -->
<nav class="nb nb-light">
    <div class="nb-logo">Nepal<span>Travels</span> <span style="font-size:11px;font-weight:600;background:#fee2e2;color:#991b1b;border-radius:5px;padding:2px 8px;margin-left:8px;">Admin</span></div>
    <ul class="nb-links">
        <li><a href="../admin/admin_dashboard.php" style="color:#1a1a1a;font-weight:700;">Bookings</a></li>
        <li><a href="../packages.php">Packages</a></li>
        <li><a href="../index.php">View site</a></li>
    </ul>
    <ul class="nb-links">
        <li><a href="../auth/logout.php" class="nb-cta"><i class="ti ti-logout" style="font-size:14px;vertical-align:-1px;"></i> Sign out</a></li>
    </ul>
</nav>

<div class="dashboard-wrap">
    <div class="dashboard-inner">

        <!-- Header -->
        <div class="dashboard-header">
            <h1>Admin dashboard</h1>
            <p>Manage all bookings and users from here.</p>
        </div>

        <?php if ($success): ?>
        <div class="nt-alert nt-alert-success" style="margin-bottom:24px;">
            <i class="ti ti-circle-check"></i> <?= htmlspecialchars($success) ?>
        </div>
        <?php endif; ?>

        <!-- Stats -->
        <div class="dashboard-stats">
            <div class="stat-card">
                <div class="stat-icon"><i class="ti ti-calendar-event"></i></div>
                <div class="stat-number"><?= $total_bookings ?></div>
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
                <div class="stat-icon"><i class="ti ti-users"></i></div>
                <div class="stat-number"><?= $total_users ?></div>
                <div class="stat-label">Customers</div>
            </div>
        </div>

        <!-- Bookings table -->
        <div class="dashboard-section">
            <div class="dashboard-section-header">
                <h2>All bookings</h2>
                <span style="font-size:13px;color:#aaa;"><?= $total_bookings ?> total</span>
            </div>

            <?php if (empty($bookings)): ?>
            <div class="empty-state">
                <i class="ti ti-inbox"></i>
                <p>No bookings yet.</p>
            </div>
            <?php else: ?>
            <div class="bookings-table">
                <table>
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Customer</th>
                            <th>Package</th>
                            <th>Travelers</th>
                            <th>Price</th>
                            <th>Date</th>
                            <th>Status</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($bookings as $b): ?>
                        <tr>
                            <td style="color:#bbb;font-size:12px;">#<?= $b['id'] ?></td>
                            <td>
                                <div style="font-weight:600;color:#1a1a1a;"><?= htmlspecialchars($b['user_name']) ?></div>
                                <div style="font-size:11px;color:#aaa;"><?= htmlspecialchars($b['email']) ?></div>
                            </td>
                            <td><?= htmlspecialchars($b['package_name']) ?></td>
                            <td style="text-align:center;"><?= $b['travelers'] ?? 1 ?></td>
                            <td style="font-weight:700;">$<?= number_format($b['price']) ?></td>
                            <td style="color:#aaa;font-size:12px;"><?= date('M j, Y', strtotime($b['created_at'])) ?></td>
                            <td><span class="status <?= $b['status'] ?>"><?= ucfirst($b['status']) ?></span></td>
                            <td>
                                <form method="POST" style="display:flex;gap:6px;align-items:center;">
                                    <input type="hidden" name="booking_id" value="<?= $b['id'] ?>">
                                    <select name="status" class="status-select">
                                        <option value="pending"   <?= $b['status']==='pending'   ? 'selected':'' ?>>Pending</option>
                                        <option value="confirmed" <?= $b['status']==='confirmed' ? 'selected':'' ?>>Confirmed</option>
                                        <option value="cancelled" <?= $b['status']==='cancelled' ? 'selected':'' ?>>Cancelled</option>
                                    </select>
                                    <button type="submit" style="background:#1a1a1a;color:#fff;border:none;border-radius:6px;padding:5px 11px;font-size:12px;font-weight:600;cursor:pointer;font-family:inherit;">
                                        Save
                                    </button>
                                </form>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
            <?php endif; ?>
        </div>

    </div>
</div>

<script>
setTimeout(() => {
    document.querySelectorAll('.nt-alert').forEach(el => {
        el.style.transition = 'opacity .3s';
        el.style.opacity = '0';
        setTimeout(() => el.remove(), 300);
    });
}, 4000);
</script>
</body>
</html>
