<?php
require_once __DIR__ . '/../../config/config.php';
requireAdmin();

// ── Statistics ────────────────────────────────────────────────
$total_bookings  = $pdo->query("SELECT COUNT(*) FROM bookings")->fetchColumn();
$pending         = $pdo->query("SELECT COUNT(*) FROM bookings WHERE status='pending'")->fetchColumn();
$confirmed       = $pdo->query("SELECT COUNT(*) FROM bookings WHERE status='confirmed'")->fetchColumn();
$cancelled       = $pdo->query("SELECT COUNT(*) FROM bookings WHERE status='cancelled'")->fetchColumn();
$total_customers = $pdo->query("SELECT COUNT(*) FROM users WHERE role='user'")->fetchColumn();
$total_revenue   = $pdo->query("SELECT COALESCE(SUM(total_price),0) FROM bookings WHERE payment_status='paid'")->fetchColumn();
$pending_revenue = $pdo->query("SELECT COALESCE(SUM(total_price),0) FROM bookings WHERE status='confirmed' AND payment_status='pending'")->fetchColumn();

// ── Today's Snapshot ──────────────────────────────────────────
$today_bookings = $pdo->query("SELECT COUNT(*) FROM bookings WHERE DATE(created_at)=CURDATE()")->fetchColumn();
$today_revenue  = $pdo->query("SELECT COALESCE(SUM(total_price),0) FROM bookings WHERE DATE(created_at)=CURDATE() AND payment_status='paid'")->fetchColumn();
$new_users_today = $pdo->query("SELECT COUNT(*) FROM users WHERE DATE(created_at)=CURDATE() AND role='user'")->fetchColumn();

// ── Recent Bookings (last 10) ─────────────────────────────────
$recent_bookings = $pdo->query("
    SELECT b.*, u.name AS user_name, u.email, p.name AS package_name
    FROM bookings b
    JOIN users u ON b.user_id = u.id
    JOIN packages p ON b.package_id = p.id
    ORDER BY b.created_at DESC LIMIT 10
")->fetchAll();

// ── Recent Users (last 6) ─────────────────────────────────────
$recent_users = $pdo->query("
    SELECT *, (SELECT COUNT(*) FROM bookings WHERE user_id=users.id) AS bookings
    FROM users WHERE role='user' ORDER BY created_at DESC LIMIT 6
")->fetchAll();

// ── Monthly Bookings (last 6 months) ─────────────────────────
$monthly = $pdo->query("
    SELECT DATE_FORMAT(created_at,'%b %Y') AS month,
           MONTH(created_at) AS m, YEAR(created_at) AS y,
           COUNT(*) AS cnt,
           COALESCE(SUM(CASE WHEN payment_status='paid' THEN total_price ELSE 0 END),0) AS revenue
    FROM bookings
    WHERE created_at >= DATE_SUB(NOW(), INTERVAL 6 MONTH)
    GROUP BY y, m ORDER BY y ASC, m ASC
")->fetchAll();

// ── Top Packages ──────────────────────────────────────────────
$top_packages = $pdo->query("
    SELECT p.name, COUNT(b.id) AS cnt,
           COALESCE(SUM(CASE WHEN b.payment_status='paid' THEN b.total_price ELSE 0 END),0) AS revenue
    FROM packages p
    LEFT JOIN bookings b ON b.package_id = p.id
    GROUP BY p.id ORDER BY cnt DESC LIMIT 6
")->fetchAll();
$max_pkg_cnt = !empty($top_packages) ? max(array_column($top_packages, 'cnt')) : 1;

// ── Flash messages ────────────────────────────────────────────
$flash_success = $_SESSION['flash_success'] ?? '';
$flash_error   = $_SESSION['flash_error']   ?? '';
unset($_SESSION['flash_success'], $_SESSION['flash_error']);

$pageTitle    = 'Dashboard';
$pageSubtitle = 'Welcome back, ' . explode(' ', $_SESSION['user_name'])[0] . '!';
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Admin Dashboard — NepalTravels</title>
<link rel="stylesheet" href="../assets/css/admin.css">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@tabler/icons-webfont@latest/dist/tabler-icons.min.css">
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
<style>
/* ── NEW FEATURE STYLES ─────────────────────────────────── */

/* Live Clock Banner */
.today-banner {
    display: flex;
    align-items: center;
    justify-content: space-between;
    background: linear-gradient(135deg, #1B3A6B 0%, #2563eb 60%, #7c3aed 100%);
    border-radius: 14px;
    padding: 18px 26px;
    margin-bottom: 22px;
    gap: 20px;
    flex-wrap: wrap;
}
.today-clock-side { display: flex; align-items: center; gap: 16px; }
.today-clock-icon { font-size: 32px; color: rgba(255,255,255,0.7); }
.today-date { font-size: 13px; color: rgba(255,255,255,0.65); font-weight: 500; }
.today-time { font-size: 28px; font-weight: 900; color: #fff; letter-spacing: -1px; font-variant-numeric: tabular-nums; line-height: 1; margin-top: 2px; }
.today-chips { display: flex; gap: 12px; flex-wrap: wrap; }
.today-chip {
    background: rgba(255,255,255,0.12);
    border: 1px solid rgba(255,255,255,0.18);
    border-radius: 12px;
    padding: 10px 18px;
    backdrop-filter: blur(6px);
    min-width: 130px;
}
.today-chip-label { font-size: 11px; color: rgba(255,255,255,0.6); font-weight: 600; letter-spacing: 0.3px; margin-bottom: 3px; }
.today-chip-val { font-size: 22px; font-weight: 900; color: #fff; line-height: 1; }
.today-chip-val.accent { color: #fbbf24; }

/* Quick Action Cards */
.quick-actions-grid {
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    gap: 14px;
    margin-bottom: 24px;
}
.qa-card {
    background: #fff;
    border: 1px solid #e5e7eb;
    border-radius: 14px;
    padding: 20px 18px;
    display: flex;
    align-items: center;
    gap: 14px;
    text-decoration: none;
    color: inherit;
    transition: all .2s;
    box-shadow: 0 1px 3px rgba(0,0,0,0.05);
    position: relative;
    overflow: hidden;
}
.qa-card::before {
    content: '';
    position: absolute;
    inset: 0;
    opacity: 0;
    transition: opacity .2s;
}
.qa-card:hover { transform: translateY(-3px); box-shadow: 0 8px 24px rgba(0,0,0,0.1); }
.qa-card:hover::before { opacity: 1; }
.qa-card.qa-blue   { border-top: 3px solid #3b82f6; }
.qa-card.qa-green  { border-top: 3px solid #10b981; }
.qa-card.qa-purple { border-top: 3px solid #8b5cf6; }
.qa-card.qa-amber  { border-top: 3px solid #f59e0b; }
.qa-icon {
    width: 46px; height: 46px;
    border-radius: 12px;
    display: flex; align-items: center; justify-content: center;
    font-size: 22px;
    flex-shrink: 0;
}
.qa-blue  .qa-icon { background: rgba(59,130,246,0.1);  color: #3b82f6; }
.qa-green .qa-icon { background: rgba(16,185,129,0.1);  color: #10b981; }
.qa-purple .qa-icon{ background: rgba(139,92,246,0.1);  color: #8b5cf6; }
.qa-amber .qa-icon { background: rgba(245,158,11,0.1);  color: #f59e0b; }
.qa-label { font-size: 12px; color: #6b7280; font-weight: 500; }
.qa-title { font-size: 15px; font-weight: 800; color: #111827; margin-bottom: 2px; }
.qa-arrow { margin-left: auto; font-size: 16px; color: #d1d5db; transition: color .2s, transform .2s; }
.qa-card:hover .qa-arrow { color: #6b7280; transform: translateX(3px); }

/* Pending Revenue Alert */
.revenue-alert {
    background: linear-gradient(135deg, #fef3c7, #fde68a);
    border: 1.5px solid #f59e0b;
    border-radius: 14px;
    padding: 18px 24px;
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 20px;
    margin-bottom: 24px;
    flex-wrap: wrap;
}
.rev-alert-left { display: flex; align-items: center; gap: 14px; }
.rev-alert-icon {
    width: 48px; height: 48px;
    border-radius: 12px;
    background: rgba(245,158,11,0.2);
    display: flex; align-items: center; justify-content: center;
    font-size: 24px; color: #d97706;
    flex-shrink: 0;
}
.rev-alert-title { font-size: 15px; font-weight: 800; color: #92400e; margin-bottom: 3px; }
.rev-alert-sub { font-size: 13px; color: #a16207; }
.rev-alert-amount { font-size: 28px; font-weight: 900; color: #92400e; letter-spacing: -0.5px; }
.btn-alert-cta {
    display: inline-flex; align-items: center; gap: 6px;
    background: #d97706;
    color: #fff;
    padding: 9px 18px;
    border-radius: 9px;
    font-size: 13px; font-weight: 700;
    text-decoration: none;
    transition: background .15s;
    white-space: nowrap;
}
.btn-alert-cta:hover { background: #b45309; }

/* Top Packages Leaderboard */
.leaderboard-list { list-style: none; display: flex; flex-direction: column; gap: 14px; }
.lb-item { display: flex; align-items: center; gap: 12px; }
.lb-rank {
    width: 28px; height: 28px;
    border-radius: 50%;
    display: flex; align-items: center; justify-content: center;
    font-size: 12px; font-weight: 900;
    flex-shrink: 0;
}
.lb-rank.r1 { background: linear-gradient(135deg, #fbbf24, #f59e0b); color: #fff; }
.lb-rank.r2 { background: linear-gradient(135deg, #94a3b8, #64748b); color: #fff; }
.lb-rank.r3 { background: linear-gradient(135deg, #cd7c3a, #a05c2c); color: #fff; }
.lb-rank.rN { background: #f3f4f6; color: #6b7280; }
.lb-info { flex: 1; min-width: 0; }
.lb-name { font-size: 13px; font-weight: 700; color: #111827; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; margin-bottom: 5px; }
.lb-bar-wrap { height: 6px; background: #f3f4f6; border-radius: 3px; overflow: hidden; }
.lb-bar-fill { height: 100%; border-radius: 3px; transition: width .6s ease; }
.lb-bar-fill.c1 { background: linear-gradient(90deg, #6366f1, #3b82f6); }
.lb-bar-fill.c2 { background: linear-gradient(90deg, #3b82f6, #06b6d4); }
.lb-bar-fill.c3 { background: linear-gradient(90deg, #10b981, #06b6d4); }
.lb-bar-fill.c4 { background: linear-gradient(90deg, #f59e0b, #ef4444); }
.lb-bar-fill.c5 { background: linear-gradient(90deg, #8b5cf6, #ec4899); }
.lb-bar-fill.c6 { background: linear-gradient(90deg, #ef4444, #f97316); }
.lb-count { font-size: 13px; font-weight: 800; color: #374151; width: 30px; text-align: right; flex-shrink: 0; }

@media (max-width: 960px) {
    .quick-actions-grid { grid-template-columns: repeat(2, 1fr); }
    .today-banner { flex-direction: column; align-items: flex-start; }
}
@media (max-width: 600px) {
    .quick-actions-grid { grid-template-columns: 1fr; }
    .revenue-alert { flex-direction: column; align-items: flex-start; }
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
        <h1>Dashboard Overview</h1>
        <p>Monitor bookings, revenue, and platform activity at a glance.</p>
    </div>
    <div style="display:flex;gap:10px;">
        <button onclick="window.print()" class="btn-secondary"><i class="ti ti-printer"></i> Print Report</button>
        <a href="bookings.php" class="btn-secondary"><i class="ti ti-calendar-event"></i> All Bookings</a>
        <a href="add_package.php" class="btn-primary"><i class="ti ti-plus"></i> Add Package</a>
    </div>
</div>

<!-- ── NEW: Live Clock + Today's Snapshot ────────────────────── -->
<div class="today-banner">
    <div class="today-clock-side">
        <i class="ti ti-clock today-clock-icon"></i>
        <div>
            <div class="today-date" id="live-date"><?= date('l, F j, Y') ?></div>
            <div class="today-time" id="live-clock">--:--:--</div>
        </div>
    </div>
    <div class="today-chips">
        <div class="today-chip">
            <div class="today-chip-label">Today's Bookings</div>
            <div class="today-chip-val accent"><?= number_format($today_bookings) ?></div>
        </div>
        <div class="today-chip">
            <div class="today-chip-label">Today's Revenue</div>
            <div class="today-chip-val">$<?= number_format($today_revenue) ?></div>
        </div>
        <div class="today-chip">
            <div class="today-chip-label">New Users Today</div>
            <div class="today-chip-val accent"><?= number_format($new_users_today) ?></div>
        </div>
    </div>
</div>

<!-- ── NEW: Quick Action Cards ─────────────────────────────── -->
<div class="quick-actions-grid">
    <a href="bookings.php" class="qa-card qa-blue">
        <div class="qa-icon"><i class="ti ti-calendar-event"></i></div>
        <div>
            <div class="qa-label">Manage</div>
            <div class="qa-title">Bookings</div>
        </div>
        <i class="ti ti-arrow-right qa-arrow"></i>
    </a>
    <a href="add_package.php" class="qa-card qa-green">
        <div class="qa-icon"><i class="ti ti-plus"></i></div>
        <div>
            <div class="qa-label">Create New</div>
            <div class="qa-title">Add Package</div>
        </div>
        <i class="ti ti-arrow-right qa-arrow"></i>
    </a>
    <a href="manage_users.php" class="qa-card qa-purple">
        <div class="qa-icon"><i class="ti ti-users"></i></div>
        <div>
            <div class="qa-label">All Users</div>
            <div class="qa-title">Manage Users</div>
        </div>
        <i class="ti ti-arrow-right qa-arrow"></i>
    </a>
    <a href="reports.php" class="qa-card qa-amber">
        <div class="qa-icon"><i class="ti ti-chart-bar"></i></div>
        <div>
            <div class="qa-label">Analytics</div>
            <div class="qa-title">View Reports</div>
        </div>
        <i class="ti ti-arrow-right qa-arrow"></i>
    </a>
</div>

<!-- ── NEW: Pending Revenue Alert ───────────────────────────── -->
<?php if ($pending_revenue > 0): ?>
<div class="revenue-alert">
    <div class="rev-alert-left">
        <div class="rev-alert-icon"><i class="ti ti-alert-triangle"></i></div>
        <div>
            <div class="rev-alert-title">💰 Pending Revenue Awaiting Collection</div>
            <div class="rev-alert-sub">
                <?= number_format($pending) ?> confirmed booking<?= $pending != 1 ? 's' : '' ?> with unpaid invoices.
                Follow up to collect payment.
            </div>
        </div>
    </div>
    <div style="display:flex;align-items:center;gap:20px;flex-wrap:wrap;">
        <div class="rev-alert-amount">$<?= number_format($pending_revenue) ?></div>
        <a href="bookings.php?status=confirmed&payment=pending" class="btn-alert-cta">
            <i class="ti ti-eye"></i> View Pending
        </a>
    </div>
</div>
<?php endif; ?>

<!-- ── Stat Cards ─────────────────────────────────────────── -->
<div class="stats-grid">
    <div class="stat-card blue">
        <div class="stat-icon"><i class="ti ti-calendar-event"></i></div>
        <div class="stat-number"><?= number_format($total_bookings) ?></div>
        <div class="stat-label">Total Bookings</div>
    </div>
    <div class="stat-card amber">
        <div class="stat-icon"><i class="ti ti-clock"></i></div>
        <div class="stat-number"><?= number_format($pending) ?></div>
        <div class="stat-label">Pending</div>
    </div>
    <div class="stat-card green">
        <div class="stat-icon"><i class="ti ti-circle-check"></i></div>
        <div class="stat-number"><?= number_format($confirmed) ?></div>
        <div class="stat-label">Confirmed</div>
    </div>
    <div class="stat-card red">
        <div class="stat-icon"><i class="ti ti-circle-x"></i></div>
        <div class="stat-number"><?= number_format($cancelled) ?></div>
        <div class="stat-label">Cancelled</div>
    </div>
    <div class="stat-card purple">
        <div class="stat-icon"><i class="ti ti-users"></i></div>
        <div class="stat-number"><?= number_format($total_customers) ?></div>
        <div class="stat-label">Customers</div>
    </div>
    <div class="stat-card teal">
        <div class="stat-icon"><i class="ti ti-currency-dollar"></i></div>
        <div class="stat-number">$<?= number_format($total_revenue) ?></div>
        <div class="stat-label">Revenue (Paid)</div>
    </div>
</div>

<!-- ── Charts Row ─────────────────────────────────────────── -->
<div class="dash-grid">
    <div class="admin-card">
        <div class="admin-card-header">
            <div>
                <div class="admin-card-title">Monthly Bookings</div>
                <div class="admin-card-sub">Last 6 months</div>
            </div>
        </div>
        <div class="admin-card-body">
            <div class="chart-container">
                <canvas id="bookingsChart"></canvas>
            </div>
        </div>
    </div>

    <!-- ── NEW: Top Packages Leaderboard ── -->
    <div class="admin-card">
        <div class="admin-card-header">
            <div>
                <div class="admin-card-title">🏆 Top Packages</div>
                <div class="admin-card-sub">Ranked by booking count</div>
            </div>
            <a href="manage_packages.php" class="btn-secondary" style="font-size:12px;padding:6px 12px;">Manage →</a>
        </div>
        <div class="admin-card-body">
            <?php if (empty($top_packages)): ?>
            <div class="empty-state"><i class="ti ti-inbox"></i><p>No packages yet.</p></div>
            <?php else: ?>
            <ul class="leaderboard-list">
                <?php foreach ($top_packages as $i => $pkg):
                    $rankClass = $i === 0 ? 'r1' : ($i === 1 ? 'r2' : ($i === 2 ? 'r3' : 'rN'));
                    $barClass  = 'c' . ($i + 1);
                    $pct       = $max_pkg_cnt > 0 ? round(($pkg['cnt'] / $max_pkg_cnt) * 100) : 0;
                ?>
                <li class="lb-item">
                    <div class="lb-rank <?= $rankClass ?>"><?= $i + 1 ?></div>
                    <div class="lb-info">
                        <div class="lb-name" title="<?= htmlspecialchars($pkg['name']) ?>"><?= htmlspecialchars($pkg['name']) ?></div>
                        <div class="lb-bar-wrap">
                            <div class="lb-bar-fill <?= $barClass ?>" style="width:<?= $pct ?>%"></div>
                        </div>
                    </div>
                    <div class="lb-count"><?= $pkg['cnt'] ?></div>
                </li>
                <?php endforeach; ?>
            </ul>
            <?php endif; ?>
        </div>
    </div>
</div>

<!-- ── Revenue Chart ──────────────────────────────────────── -->
<div class="admin-card">
    <div class="admin-card-header">
        <div>
            <div class="admin-card-title">Monthly Revenue</div>
            <div class="admin-card-sub">Paid bookings only — last 6 months</div>
        </div>
        <a href="reports.php" class="btn-secondary" style="font-size:12px;padding:6px 12px;">Full Report →</a>
    </div>
    <div class="admin-card-body">
        <div class="chart-container"><canvas id="revenueChart"></canvas></div>
    </div>
</div>

<!-- ── Recent Bookings + Activity ────────────────────────── -->
<div class="dash-grid">

    <!-- Recent Bookings -->
    <div class="admin-card">
        <div class="admin-card-header">
            <div>
                <div class="admin-card-title">Recent Bookings</div>
                <div class="admin-card-sub"><?= $total_bookings ?> total</div>
            </div>
            <a href="bookings.php" class="btn-secondary" style="font-size:12px;padding:6px 12px;">View All</a>
        </div>
        <div class="table-wrap">
            <?php if (empty($recent_bookings)): ?>
            <div class="empty-state"><i class="ti ti-inbox"></i><p>No bookings yet.</p></div>
            <?php else: ?>
            <table class="admin-table">
                <thead>
                    <tr>
                        <th>Customer</th>
                        <th>Package</th>
                        <th>Status</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                <?php foreach ($recent_bookings as $b): ?>
                <tr>
                    <td>
                        <div class="mini-user">
                            <div class="mini-avatar"><?= strtoupper(substr($b['user_name'],0,1)) ?></div>
                            <div>
                                <div class="td-name"><?= htmlspecialchars($b['user_name']) ?></div>
                                <div class="td-sub"><?= date('M j', strtotime($b['created_at'])) ?></div>
                            </div>
                        </div>
                    </td>
                    <td style="max-width:140px;overflow:hidden;text-overflow:ellipsis;white-space:nowrap;"><?= htmlspecialchars($b['package_name']) ?></td>
                    <td>
                        <span class="badge badge-<?= $b['status'] ?>">
                            <?= ucfirst($b['status']) ?>
                        </span>
                    </td>
                    <td>
                        <a href="view_booking.php?id=<?= $b['id'] ?>" class="btn-action btn-view">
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

    <!-- Recent Users + Revenue Summary -->
    <div style="display:flex;flex-direction:column;gap:20px;">

        <!-- New Users -->
        <div class="admin-card">
            <div class="admin-card-header">
                <div class="admin-card-title">New Customers</div>
                <a href="manage_users.php" class="btn-secondary" style="font-size:12px;padding:6px 12px;">View All</a>
            </div>
            <div class="admin-card-body" style="padding-top:12px;padding-bottom:12px;">
                <?php if (empty($recent_users)): ?>
                <p style="color:var(--text-muted);font-size:13px;">No users yet.</p>
                <?php else: ?>
                <ul class="activity-list">
                <?php foreach ($recent_users as $u): ?>
                <li class="activity-item">
                    <div class="activity-dot user"><i class="ti ti-user"></i></div>
                    <div>
                        <div class="activity-text"><strong><?= htmlspecialchars($u['name']) ?></strong>
                            — <?= $u['bookings'] ?> booking<?= $u['bookings'] != 1 ? 's' : '' ?>
                        </div>
                        <div class="activity-time"><?= date('M j, Y', strtotime($u['created_at'])) ?></div>
                    </div>
                </li>
                <?php endforeach; ?>
                </ul>
                <?php endif; ?>
            </div>
        </div>

        <!-- Revenue Summary -->
        <div class="admin-card">
            <div class="admin-card-header">
                <div class="admin-card-title">Revenue Summary</div>
            </div>
            <div class="admin-card-body">
                <div style="display:flex;flex-direction:column;gap:14px;">
                    <div>
                        <div style="display:flex;justify-content:space-between;font-size:13px;margin-bottom:6px;">
                            <span style="color:var(--text-secondary)">Collected</span>
                            <strong>$<?= number_format($total_revenue) ?></strong>
                        </div>
                        <div class="progress-bar">
                            <?php $pct = $total_revenue + $pending_revenue > 0 ? ($total_revenue / ($total_revenue + $pending_revenue) * 100) : 0; ?>
                            <div class="progress-fill fill-green" style="width:<?= round($pct) ?>%"></div>
                        </div>
                    </div>
                    <div>
                        <div style="display:flex;justify-content:space-between;font-size:13px;margin-bottom:6px;">
                            <span style="color:var(--text-secondary)">Awaiting Payment</span>
                            <strong style="color:var(--amber)">$<?= number_format($pending_revenue) ?></strong>
                        </div>
                        <div class="progress-bar">
                            <div class="progress-fill fill-amber" style="width:<?= round(100 - $pct) ?>%"></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

    </div><!-- /right col -->
</div><!-- /dash-grid -->

</div><!-- /admin-content -->
</div><!-- /admin-main -->
</div><!-- /admin-layout -->

<script>
const months   = <?= json_encode(array_column($monthly, 'month')) ?>;
const counts   = <?= json_encode(array_map('intval', array_column($monthly, 'cnt'))) ?>;
const revenues = <?= json_encode(array_map('floatval', array_column($monthly, 'revenue'))) ?>;

const defaultFont = { family: 'Inter, system-ui, sans-serif', size: 12 };
Chart.defaults.font = defaultFont;

// Monthly Bookings Bar Chart
new Chart(document.getElementById('bookingsChart'), {
    type: 'bar',
    data: {
        labels: months,
        datasets: [{
            label: 'Bookings',
            data: counts,
            backgroundColor: 'rgba(99,102,241,0.15)',
            borderColor: '#6366f1',
            borderWidth: 2,
            borderRadius: 6,
        }]
    },
    options: {
        responsive: true, maintainAspectRatio: true,
        plugins: { legend: { display: false } },
        scales: {
            y: { beginAtZero: true, ticks: { stepSize: 1 }, grid: { color: '#f3f4f6' } },
            x: { grid: { display: false } }
        }
    }
});

// Revenue Line Chart
new Chart(document.getElementById('revenueChart'), {
    type: 'line',
    data: {
        labels: months,
        datasets: [{
            label: 'Revenue ($)',
            data: revenues,
            borderColor: '#10b981',
            backgroundColor: 'rgba(16,185,129,0.08)',
            borderWidth: 2.5,
            tension: 0.4,
            fill: true,
            pointBackgroundColor: '#10b981',
            pointRadius: 4,
        }]
    },
    options: {
        responsive: true, maintainAspectRatio: true,
        plugins: { legend: { display: false } },
        scales: {
            y: { beginAtZero: true, ticks: { callback: v => '$'+v.toLocaleString() }, grid: { color: '#f3f4f6' } },
            x: { grid: { display: false } }
        }
    }
});

// ── Live Clock ──────────────────────────────────────────────
function updateClock() {
    const now = new Date();
    const h = String(now.getHours()).padStart(2,'0');
    const m = String(now.getMinutes()).padStart(2,'0');
    const s = String(now.getSeconds()).padStart(2,'0');
    const el = document.getElementById('live-clock');
    if (el) el.textContent = `${h}:${m}:${s}`;
}
updateClock();
setInterval(updateClock, 1000);

// ── Animated Stat Counters ────────────────────────────────
function animateCounters() {
    const counters = document.querySelectorAll('.stat-number, .today-chip-val');
    counters.forEach(counter => {
        let text = counter.innerText;
        let isCurrency = text.startsWith('$');
        let rawVal = text.replace(/[^0-9.]/g, '');
        if (!rawVal) return;
        
        let target = parseFloat(rawVal);
        let start = 0;
        let duration = 1500;
        let startTimestamp = null;
        
        const step = (timestamp) => {
            if (!startTimestamp) startTimestamp = timestamp;
            const progress = Math.min((timestamp - startTimestamp) / duration, 1);
            let current = Math.floor(progress * target);
            
            if (isCurrency) {
                counter.innerText = '$' + current.toLocaleString();
            } else {
                counter.innerText = current.toLocaleString();
            }
            
            if (progress < 1) {
                window.requestAnimationFrame(step);
            } else {
                counter.innerText = text; // ensure final exact text is set
            }
        };
        window.requestAnimationFrame(step);
    });
}
document.addEventListener('DOMContentLoaded', animateCounters);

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
