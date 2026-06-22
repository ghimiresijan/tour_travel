<?php
require_once __DIR__ . '/../config/config.php';
requireAdmin();

// Handle Payment Status Updates
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'update_payment') {
    $booking_id = (int)($_POST['booking_id'] ?? 0);
    $payment    = $_POST['payment_status'] ?? '';
    $allowed    = ['pending', 'paid', 'failed'];
    
    if ($booking_id && in_array($payment, $allowed)) {
        $stmt = $pdo->prepare("UPDATE bookings SET payment_status = ? WHERE id = ?");
        $stmt->execute([$payment, $booking_id]);
        $_SESSION['flash_success'] = "Payment status updated to " . ucfirst($payment) . " for booking #{$booking_id}.";
    } else {
        $_SESSION['flash_error'] = "Invalid payment update request.";
    }
    header("Location: payments.php");
    exit();
}

// Statistics
$collected = $pdo->query("SELECT COALESCE(SUM(total_price), 0) FROM bookings WHERE payment_status = 'paid'")->fetchColumn();
$pending   = $pdo->query("SELECT COALESCE(SUM(total_price), 0) FROM bookings WHERE payment_status = 'pending'")->fetchColumn();
$failed    = $pdo->query("SELECT COALESCE(SUM(total_price), 0) FROM bookings WHERE payment_status = 'failed'")->fetchColumn();

// Fetch Payments
$payments = $pdo->query("
    SELECT b.id, b.total_price, b.payment_status, b.created_at,
           u.name AS user_name, u.email AS user_email,
           p.name AS package_name
    FROM bookings b
    JOIN users u ON b.user_id = u.id
    JOIN packages p ON b.package_id = p.id
    ORDER BY b.created_at DESC
")->fetchAll();

$flash_success = $_SESSION['flash_success'] ?? '';
$flash_error   = $_SESSION['flash_error']   ?? '';
unset($_SESSION['flash_success'], $_SESSION['flash_error']);

$pageTitle    = "Payments Transactions";
$pageSubtitle = "Monitorcollected, pending, and failed payment transactions.";
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Payments — NepalTravels</title>
<link rel="stylesheet" href="../assets/css/admin.css">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@tabler/icons-webfont@latest/dist/tabler-icons.min.css">
<style>
.update-select {
    border: 1px solid #e5e7eb;
    border-radius: 6px;
    font-size: 11px;
    font-weight: 600;
    padding: 2px 6px;
    background: #fff;
    cursor: pointer;
    outline: none;
}
</style>
</head>
<body>
<div class="admin-layout">

<?php include 'partials/sidebar.php'; ?>

<div class="admin-main">
<?php include 'partials/topnav.php'; ?>

<div class="admin-content">

<?php if ($flash_success): ?>
<div class="admin-alert alert-success"><i class="ti ti-circle-check"></i><?= htmlspecialchars($flash_success) ?></div>
<?php endif; ?>

<!-- Page Header -->
<div class="page-header">
    <div class="page-header-left">
        <h1>Payment Ledger</h1>
        <p>List of all invoice payments and invoice statuses.</p>
    </div>
</div>

<!-- Stats Grid -->
<div class="stats-grid">
    <div class="stat-card green">
        <div class="stat-icon"><i class="ti ti-circle-check"></i></div>
        <div class="stat-number">$<?= number_format($collected) ?></div>
        <div class="stat-label">Collected (Paid)</div>
    </div>
    <div class="stat-card amber">
        <div class="stat-icon"><i class="ti ti-clock"></i></div>
        <div class="stat-number">$<?= number_format($pending) ?></div>
        <div class="stat-label">Awaiting Payment</div>
    </div>
    <div class="stat-card red">
        <div class="stat-icon"><i class="ti ti-circle-x"></i></div>
        <div class="stat-number">$<?= number_format($failed) ?></div>
        <div class="stat-label">Failed Invoices</div>
    </div>
</div>

<!-- Payments Card -->
<div class="admin-card">
    <div class="table-wrap">
        <?php if (empty($payments)): ?>
        <div class="empty-state" style="padding:48px 24px;text-align:center;">
            <i class="ti ti-credit-card-off" style="font-size:42px;color:#cbd5e1;display:block;margin-bottom:12px;"></i>
            <p style="color:#6b7280;font-size:14px;">No payment records found.</p>
        </div>
        <?php else: ?>
        <table class="admin-table">
            <thead>
                <tr>
                    <th>Invoice ID</th>
                    <th>Customer</th>
                    <th>Package Details</th>
                    <th>Billing Date</th>
                    <th>Payment Status</th>
                    <th>Total Price</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($payments as $p): ?>
                <tr>
                    <td style="color:#bbb;font-size:11px;font-family:monospace;">#<?= $p['id'] ?></td>
                    <td>
                        <div class="mini-user">
                            <div class="mini-avatar"><?= strtoupper(substr($p['user_name'], 0, 1)) ?></div>
                            <div>
                                <div class="td-name"><?= htmlspecialchars($p['user_name']) ?></div>
                                <div class="td-sub"><?= htmlspecialchars($p['user_email']) ?></div>
                            </div>
                        </div>
                    </td>
                    <td>
                        <div style="font-weight:600;color:#111827;"><?= htmlspecialchars($p['package_name']) ?></div>
                    </td>
                    <td>
                        <div style="font-weight:500;"><?= date('M j, Y', strtotime($p['created_at'])) ?></div>
                    </td>
                    <td>
                        <form method="POST" style="display:inline-block;">
                            <input type="hidden" name="action" value="update_payment">
                            <input type="hidden" name="booking_id" value="<?= $p['id'] ?>">
                            <select name="payment_status" onchange="this.form.submit()" class="update-select" style="color:<?= $p['payment_status'] === 'paid' ? '#047857' : ($p['payment_status'] === 'failed' ? '#b91c1c' : '#b45309') ?>;">
                                <option value="pending" <?= $p['payment_status'] === 'pending' ? 'selected' : '' ?>>⏳ Pending</option>
                                <option value="paid" <?= $p['payment_status'] === 'paid' ? 'selected' : '' ?>>✅ Paid</option>
                                <option value="failed" <?= $p['payment_status'] === 'failed' ? 'selected' : '' ?>>❌ Failed</option>
                            </select>
                        </form>
                    </td>
                    <td style="font-weight:700;font-size:14px;color:#111827;">$<?= number_format($p['total_price']) ?></td>
                    <td>
                        <a href="view_booking.php?id=<?= $p['id'] ?>" class="btn-action btn-view" title="View Booking Details">
                            <i class="ti ti-eye"></i>
                        </a>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
        <?php endif; ?>
    </div>
</div>

</div>
</div>
</div>
<script>
// Auto-dismiss alerts
setTimeout(() => {
    document.querySelectorAll('.admin-alert').forEach(el => {
        el.style.transition = 'opacity .4s';
        el.style.opacity = '0';
        setTimeout(() => el.remove(), 400);
    });
}, 4000);
</script>
</body>
</html>

