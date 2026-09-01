<?php
require_once __DIR__ . '/../config/config.php';
requireAdmin();

$booking_id = (int)($_GET['id'] ?? 0);
if (!$booking_id) {
    header("Location: bookings.php");
    exit();
}

// Handle updates from this page
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['action']) && $_POST['action'] === 'update_status') {
        $status  = $_POST['status'] ?? '';
        $allowed = ['pending', 'confirmed', 'cancelled'];
        if (in_array($status, $allowed)) {
            $stmt = $pdo->prepare("UPDATE bookings SET status = ? WHERE id = ?");
            $stmt->execute([$status, $booking_id]);
            $_SESSION['flash_success'] = "Booking status updated to " . ucfirst($status) . ".";
        }
        header("Location: view_booking.php?id={$booking_id}");
        exit();
    }
    
    if (isset($_POST['action']) && $_POST['action'] === 'update_payment') {
        $payment = $_POST['payment_status'] ?? '';
        $allowed = ['pending', 'paid', 'failed'];
        if (in_array($payment, $allowed)) {
            $stmt = $pdo->prepare("UPDATE bookings SET payment_status = ? WHERE id = ?");
            $stmt->execute([$payment, $booking_id]);
            $_SESSION['flash_success'] = "Payment status updated to " . ucfirst($payment) . ".";
        }
        header("Location: view_booking.php?id={$booking_id}");
        exit();
    }
    
    if (isset($_POST['action']) && $_POST['action'] === 'update_notes') {
        $notes = trim($_POST['notes'] ?? '');
        $stmt  = $pdo->prepare("UPDATE bookings SET notes = ? WHERE id = ?");
        $stmt->execute([$notes, $booking_id]);
        $_SESSION['flash_success'] = "Booking notes updated.";
        header("Location: view_booking.php?id={$booking_id}");
        exit();
    }
}

// Fetch Booking Detail
$stmt = $pdo->prepare("
    SELECT b.*, 
           u.name AS user_name, u.email AS user_email, u.phone AS user_phone,
           p.name AS package_name, p.description AS package_desc, p.location AS package_loc,
           p.duration_days, p.price AS package_price, p.difficulty, p.max_altitude, p.image_url
    FROM bookings b
    JOIN users u ON b.user_id = u.id
    JOIN packages p ON b.package_id = p.id
    WHERE b.id = ?
");
$stmt->execute([$booking_id]);
$b = $stmt->fetch();

if (!$b) {
    $_SESSION['flash_error'] = "Booking #{$booking_id} not found.";
    header("Location: bookings.php");
    exit();
}

$flash_success = $_SESSION['flash_success'] ?? '';
$flash_error   = $_SESSION['flash_error']   ?? '';
unset($_SESSION['flash_success'], $_SESSION['flash_error']);

$pageTitle    = "Booking Details";
$pageSubtitle = "Manage details and invoice for booking #{$booking_id}.";
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>View Booking #<?= $b['id'] ?> — NepalTravels</title>
<link rel="stylesheet" href="../assets/css/admin.css">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@tabler/icons-webfont@latest/dist/tabler-icons.min.css">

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
        <h1>Booking Details</h1>
        <p>Review booking #<?= $b['id'] ?> invoices, customer, and package data.</p>
    </div>
    <div style="display:flex;gap:10px;">
        <button onclick="window.print()" class="btn-secondary"><i class="ti ti-printer"></i> Print Invoice</button>
        <a href="bookings.php" class="btn-secondary">Back to Bookings</a>
    </div>
</div>

<div class="details-grid">
    <!-- Main Content Col -->
    <div style="display:flex;flex-direction:column;gap:20px;">
        
        <!-- Summary Card -->
        <div class="admin-card">
            <div class="admin-card-body">
                <div class="card-section">
                    <div class="section-title"><i class="ti ti-backpack"></i> Package Details</div>
                    <div style="display:flex;gap:16px;align-items:start;flex-wrap:wrap;">
                        <img src="<?= htmlspecialchars(getPackageImageUrl($b['package_name'] ?? '', $b['image_url'] ?? ''), ENT_QUOTES, 'UTF-8') ?>" alt="<?= htmlspecialchars($b['package_name'] ?? 'Package Image', ENT_QUOTES, 'UTF-8') ?>" style="width:140px;height:90px;object-fit:cover;border-radius:8px;background:#f3f4f6;">
                        <div style="flex:1;">
                            <h3 style="font-size:18px;font-weight:800;color:#111827;margin-bottom:6px;"><?= htmlspecialchars($b['package_name']) ?></h3>
                            <p style="font-size:13px;color:#6b7280;line-height:1.5;margin-bottom:10px;"><?= htmlspecialchars($b['package_desc'] ?? 'No description available.') ?></p>
                            <div style="display:flex;gap:14px;font-size:12px;color:#4b5563;font-weight:500;flex-wrap:wrap;">
                                <span>📍 <?= htmlspecialchars($b['package_loc'] ?? 'Nepal') ?></span>
                                <span>⏱️ <?= $b['duration_days'] ?> days</span>
                                <span>🏔️ <?= ucfirst($b['difficulty']) ?></span>
                                <?php if ($b['max_altitude']): ?>
                                <span>🏔️ Max alt: <?= number_format($b['max_altitude']) ?>m</span>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="card-section">
                    <div class="section-title"><i class="ti ti-file-text"></i> Booking Invoice</div>
                    <table class="invoice-table">
                        <thead>
                            <tr>
                                <th>Item Description</th>
                                <th>Unit Price</th>
                                <th>Quantity (Travelers)</th>
                                <th style="text-align:right;">Subtotal</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td>
                                    <div style="font-weight:600;color:#111827;">Trek Booking: <?= htmlspecialchars($b['package_name']) ?></div>
                                    <div style="font-size:11px;color:#6b7280;">Preferred Start Date: <?= date('F j, Y', strtotime($b['travel_date'])) ?></div>
                                </td>
                                <td><?= formatPrice($b['package_price']) ?></td>
                                <td><?= $b['travelers'] ?></td>
                                <td style="text-align:right;font-weight:600;color:#111827;"><?= formatPrice($b['total_price']) ?></td>
                            </tr>
                            <tr class="total-row">
                                <td colspan="3" style="text-align:right;">Total Amount Due</td>
                                <td style="text-align:right;color:#1e3a8a;"><?= formatPrice($b['total_price']) ?></td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- Notes Card -->
        <div class="admin-card">
            <div class="admin-card-body">
                <div class="section-title"><i class="ti ti-notes"></i> Internal Admin Notes</div>
                <form method="POST">
                    <input type="hidden" name="action" value="update_notes">
                    <textarea name="notes" placeholder="Write any internal admin comments or package arrangements..." rows="4" style="width:100%;padding:10px 14px;border:1.5px solid #e5e7eb;border-radius:8px;font-family:inherit;font-size:13px;resize:vertical;outline:none;"><?= htmlspecialchars($b['notes'] ?? '') ?></textarea>
                    <button type="submit" class="btn-save-notes">Save Notes</button>
                </form>
            </div>
        </div>

    </div>

    <!-- Sidebar Col -->
    <div style="display:flex;flex-direction:column;gap:20px;">
        
        <!-- Status Control Card -->
        <div class="admin-card">
            <div class="admin-card-body">
                <div class="card-section">
                    <div class="section-title"><i class="ti ti-loader"></i> Change Trip Status</div>
                    <form method="POST" style="margin-top:10px;">
                        <input type="hidden" name="action" value="update_status">
                        <select name="status" onchange="this.form.submit()" class="filter-select" style="width:100%;padding:9px 12px;font-weight:600;font-size:13px;">
                            <option value="pending" <?= $b['status'] === 'pending' ? 'selected' : '' ?>>⏳ Pending Approval</option>
                            <option value="confirmed" <?= $b['status'] === 'confirmed' ? 'selected' : '' ?>>✅ Confirmed</option>
                            <option value="cancelled" <?= $b['status'] === 'cancelled' ? 'selected' : '' ?>>❌ Cancelled</option>
                        </select>
                    </form>
                </div>
                
                <div class="card-section">
                    <div class="section-title"><i class="ti ti-credit-card"></i> Change Payment Status</div>
                    <form method="POST" style="margin-top:10px;">
                        <input type="hidden" name="action" value="update_payment">
                        <select name="payment_status" onchange="this.form.submit()" class="filter-select" style="width:100%;padding:9px 12px;font-weight:600;font-size:13px;">
                            <option value="pending" <?= $b['payment_status'] === 'pending' ? 'selected' : '' ?>>⏳ Unpaid / Pending</option>
                            <option value="paid" <?= $b['payment_status'] === 'paid' ? 'selected' : '' ?>>✅ Paid</option>
                            <option value="failed" <?= $b['payment_status'] === 'failed' ? 'selected' : '' ?>>❌ Failed</option>
                        </select>
                    </form>
                </div>
            </div>
        </div>

        <!-- Customer details card -->
        <div class="admin-card">
            <div class="admin-card-body">
                <div class="section-title"><i class="ti ti-user"></i> Customer Info</div>
                <div style="display:flex;align-items:center;gap:12px;margin-bottom:16px;">
                    <div style="width:42px;height:42px;background:#f5f0eb;border-radius:50%;display:flex;align-items:center;justify-content:center;font-size:16px;font-weight:800;color:#f4a45a;">
                        <?= strtoupper(substr($b['user_name'], 0, 1)) ?>
                    </div>
                    <div>
                        <div style="font-weight:800;color:#111827;font-size:14px;"><?= htmlspecialchars($b['user_name']) ?></div>
                        <div style="font-size:11px;color:#888;">Joined: <?= date('M Y', strtotime($b['created_at'])) ?></div>
                    </div>
                </div>
                <div class="info-row">
                    <span class="info-label">Email</span>
                    <span class="info-val" style="word-break:break-all;"><?= htmlspecialchars($b['user_email']) ?></span>
                </div>
                <div class="info-row">
                    <span class="info-label">Phone</span>
                    <span class="info-val"><?= htmlspecialchars($b['user_phone'] ?: 'Not provided') ?></span>
                </div>
            </div>
        </div>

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

