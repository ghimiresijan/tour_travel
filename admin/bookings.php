<?php
require_once __DIR__ . '/../config/config.php';
requireAdmin();

// Handle Status & Payment Updates
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['action']) && $_POST['action'] === 'update_status') {
        $booking_id = (int)($_POST['booking_id'] ?? 0);
        $status     = $_POST['status'] ?? '';
        $allowed    = ['pending', 'confirmed', 'cancelled'];
        
        if ($booking_id && in_array($status, $allowed)) {
            $stmt = $pdo->prepare("UPDATE bookings SET status = ? WHERE id = ?");
            $stmt->execute([$status, $booking_id]);
            $_SESSION['flash_success'] = "Booking #{$booking_id} status updated to " . ucfirst($status) . ".";
        } else {
            $_SESSION['flash_error'] = "Invalid status update request.";
        }
        header("Location: bookings.php");
        exit();
    }
    
    if (isset($_POST['action']) && $_POST['action'] === 'update_payment') {
        $booking_id = (int)($_POST['booking_id'] ?? 0);
        $payment    = $_POST['payment_status'] ?? '';
        $allowed    = ['pending', 'paid', 'failed'];
        
        if ($booking_id && in_array($payment, $allowed)) {
            $stmt = $pdo->prepare("UPDATE bookings SET payment_status = ? WHERE id = ?");
            $stmt->execute([$payment, $booking_id]);
            $_SESSION['flash_success'] = "Booking #{$booking_id} payment status updated to " . ucfirst($payment) . ".";
        } else {
            $_SESSION['flash_error'] = "Invalid payment status update request.";
        }
        header("Location: bookings.php");
        exit();
    }
}

// Handle Delete
if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    $stmt = $pdo->prepare("DELETE FROM bookings WHERE id = ?");
    $stmt->execute([$id]);
    $_SESSION['flash_success'] = "Booking #{$id} deleted successfully.";
    header("Location: bookings.php");
    exit();
}

// Fetch Filtered Bookings
$status_filter  = $_GET['status'] ?? '';
$payment_filter = $_GET['payment'] ?? '';
$search         = trim($_GET['search'] ?? '');

$where_clauses = [];
$params        = [];

if ($status_filter) {
    $where_clauses[] = "b.status = ?";
    $params[] = $status_filter;
}
if ($payment_filter) {
    $where_clauses[] = "b.payment_status = ?";
    $params[] = $payment_filter;
}
if ($search) {
    $where_clauses[] = "(u.name LIKE ? OR u.email LIKE ? OR p.name LIKE ?)";
    $search_param = "%{$search}%";
    $params[] = $search_param;
    $params[] = $search_param;
    $params[] = $search_param;
}

$where_sql = '';
if (!empty($where_clauses)) {
    $where_sql = "WHERE " . implode(" AND ", $where_clauses);
}

$stmt = $pdo->prepare("
    SELECT b.*, u.name AS user_name, u.email AS user_email, p.name AS package_name, p.duration_days
    FROM bookings b
    JOIN users u ON b.user_id = u.id
    JOIN packages p ON b.package_id = p.id
    $where_sql
    ORDER BY b.created_at DESC
");
$stmt->execute($params);
$bookings = $stmt->fetchAll();

// Flash messages
$flash_success = $_SESSION['flash_success'] ?? '';
$flash_error   = $_SESSION['flash_error']   ?? '';
unset($_SESSION['flash_success'], $_SESSION['flash_error']);

$pageTitle    = 'Manage Bookings';
$pageSubtitle = 'View, update, and manage customer travel bookings.';
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Manage Bookings — NepalTravels</title>
<link rel="stylesheet" href="../assets/css/admin.css">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@tabler/icons-webfont@latest/dist/tabler-icons.min.css">
<style>
.filters-bar {
    background: #fff;
    border: 1px solid #e5e7eb;
    border-radius: 14px;
    padding: 16px 20px;
    margin-bottom: 22px;
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 16px;
    flex-wrap: wrap;
    box-shadow: 0 1px 3px rgba(0,0,0,0.05);
}
.filters-form {
    display: flex;
    align-items: center;
    gap: 12px;
    flex-wrap: wrap;
}
.filter-select, .search-input {
    padding: 8px 12px;
    border: 1.5px solid #e5e7eb;
    border-radius: 8px;
    font-size: 13px;
    font-family: inherit;
    outline: none;
    background: #fff;
}
.filter-select:focus, .search-input:focus {
    border-color: #3b82f6;
}
.search-input {
    width: 240px;
}
.btn-filter-submit {
    background: #1a1a1a;
    color: #fff;
    border: none;
    border-radius: 8px;
    padding: 8px 16px;
    font-size: 13px;
    font-weight: 700;
    cursor: pointer;
    font-family: inherit;
}
.btn-filter-submit:hover {
    background: #333;
}
.badge-interactive {
    border: none;
    background: transparent;
    padding: 0;
    font-family: inherit;
    cursor: pointer;
}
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
.update-select:focus {
    border-color: #3b82f6;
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
<?php if ($flash_error): ?>
<div class="admin-alert alert-error"><i class="ti ti-alert-circle"></i><?= htmlspecialchars($flash_error) ?></div>
<?php endif; ?>

<!-- Page Header -->
<div class="page-header">
    <div class="page-header-left">
        <h1>Bookings Log</h1>
        <p>A complete list of all booking requests made by customers.</p>
    </div>
    <div>
        <a href="admin_dashboard.php" class="btn-secondary"><i class="ti ti-layout-dashboard"></i> Back to Dashboard</a>
    </div>
</div>

<!-- Filters Bar -->
<div class="filters-bar">
    <form method="GET" class="filters-form">
        <input type="text" name="search" placeholder="Search customer or package..." value="<?= htmlspecialchars($search) ?>" class="search-input">
        
        <select name="status" class="filter-select">
            <option value="">All Statuses</option>
            <option value="pending" <?= $status_filter === 'pending' ? 'selected' : '' ?>>Pending</option>
            <option value="confirmed" <?= $status_filter === 'confirmed' ? 'selected' : '' ?>>Confirmed</option>
            <option value="cancelled" <?= $status_filter === 'cancelled' ? 'selected' : '' ?>>Cancelled</option>
        </select>
        
        <select name="payment" class="filter-select">
            <option value="">All Payments</option>
            <option value="pending" <?= $payment_filter === 'pending' ? 'selected' : '' ?>>Pending</option>
            <option value="paid" <?= $payment_filter === 'paid' ? 'selected' : '' ?>>Paid</option>
            <option value="failed" <?= $payment_filter === 'failed' ? 'selected' : '' ?>>Failed</option>
        </select>
        
        <button type="submit" class="btn-filter-submit"><i class="ti ti-filter"></i> Apply Filters</button>
        <?php if ($search || $status_filter || $payment_filter): ?>
        <a href="bookings.php" style="font-size:13px;color:#aaa;text-decoration:none;display:inline-flex;align-items:center;gap:4px;margin-left:4px;">
            <i class="ti ti-x"></i> Clear
        </a>
        <?php endif; ?>
    </form>
    <div style="font-size:13px;color:#6b7280;font-weight:500;">
        Showing <?= count($bookings) ?> booking<?= count($bookings) !== 1 ? 's' : '' ?>
    </div>
</div>

<!-- Bookings Table -->
<div class="admin-card">
    <div class="table-wrap">
        <?php if (empty($bookings)): ?>
        <div class="empty-state" style="padding:48px 24px;text-align:center;">
            <i class="ti ti-calendar-off" style="font-size:42px;color:#cbd5e1;display:block;margin-bottom:12px;"></i>
            <p style="color:#6b7280;font-size:14px;">No bookings found matching the filters.</p>
        </div>
        <?php else: ?>
        <table class="admin-table">
            <thead>
                <tr>
                    <th>#ID</th>
                    <th>Customer</th>
                    <th>Package / Duration</th>
                    <th>Travel Date / Pax</th>
                    <th>Trip Status</th>
                    <th>Payment Status</th>
                    <th>Total Price</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($bookings as $b): ?>
                <tr>
                    <td style="color:#bbb;font-size:11px;font-family:monospace;">#<?= $b['id'] ?></td>
                    <td>
                        <div class="mini-user">
                            <div class="mini-avatar"><?= strtoupper(substr($b['user_name'], 0, 1)) ?></div>
                            <div>
                                <div class="td-name"><?= htmlspecialchars($b['user_name']) ?></div>
                                <div class="td-sub"><?= htmlspecialchars($b['user_email']) ?></div>
                            </div>
                        </div>
                    </td>
                    <td>
                        <div style="font-weight:600;color:#111827;"><?= htmlspecialchars($b['package_name']) ?></div>
                        <div style="font-size:11px;color:#6b7280;"><?= $b['duration_days'] ?> days</div>
                    </td>
                    <td>
                        <div style="font-weight:500;"><?= date('M j, Y', strtotime($b['travel_date'])) ?></div>
                        <div style="font-size:11px;color:#888;"><?= $b['travelers'] ?> traveler<?= $b['travelers'] > 1 ? 's' : '' ?></div>
                    </td>
                    <td>
                        <form method="POST" style="display:inline-block;">
                            <input type="hidden" name="action" value="update_status">
                            <input type="hidden" name="booking_id" value="<?= $b['id'] ?>">
                            <select name="status" onchange="this.form.submit()" class="update-select" style="color:<?= $b['status'] === 'confirmed' ? '#047857' : ($b['status'] === 'cancelled' ? '#b91c1c' : '#b45309') ?>;">
                                <option value="pending" <?= $b['status'] === 'pending' ? 'selected' : '' ?>>⏳ Pending</option>
                                <option value="confirmed" <?= $b['status'] === 'confirmed' ? 'selected' : '' ?>>✅ Confirmed</option>
                                <option value="cancelled" <?= $b['status'] === 'cancelled' ? 'selected' : '' ?>>❌ Cancelled</option>
                            </select>
                        </form>
                    </td>
                    <td>
                        <form method="POST" style="display:inline-block;">
                            <input type="hidden" name="action" value="update_payment">
                            <input type="hidden" name="booking_id" value="<?= $b['id'] ?>">
                            <select name="payment_status" onchange="this.form.submit()" class="update-select" style="color:<?= $b['payment_status'] === 'paid' ? '#047857' : ($b['payment_status'] === 'failed' ? '#b91c1c' : '#b45309') ?>;">
                                <option value="pending" <?= $b['payment_status'] === 'pending' ? 'selected' : '' ?>>⏳ Pending</option>
                                <option value="paid" <?= $b['payment_status'] === 'paid' ? 'selected' : '' ?>>✅ Paid</option>
                                <option value="failed" <?= $b['payment_status'] === 'failed' ? 'selected' : '' ?>>❌ Failed</option>
                            </select>
                        </form>
                    </td>
                    <td style="font-weight:700;font-size:14px;color:#111827;">$<?= number_format($b['total_price']) ?></td>
                    <td>
                        <div style="display:flex;gap:6px;">
                            <a href="view_booking.php?id=<?= $b['id'] ?>" class="btn-action btn-view" title="View Booking Details">
                                <i class="ti ti-eye"></i>
                            </a>
                            <a href="bookings.php?delete=<?= $b['id'] ?>" onclick="return confirm('Delete this booking #<?= $b['id'] ?>?')" class="btn-action btn-delete" title="Delete Booking" style="background:#fee2e2;color:#ef4444;">
                                <i class="ti ti-trash"></i>
                            </a>
                        </div>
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

