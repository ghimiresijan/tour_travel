<?php
require_once __DIR__ . '/../config/config.php';
requireAdmin();

// Statistics
$total_bookings = $pdo->query("SELECT COUNT(*) FROM bookings")->fetchColumn();
$total_revenue  = $pdo->query("SELECT COALESCE(SUM(total_price),0) FROM bookings WHERE payment_status='paid'")->fetchColumn();
$pending_revenue = $pdo->query("SELECT COALESCE(SUM(total_price),0) FROM bookings WHERE status='confirmed' AND payment_status='pending'")->fetchColumn();
$total_travelers = $pdo->query("SELECT COALESCE(SUM(travelers),0) FROM bookings WHERE status='confirmed'")->fetchColumn();

// Monthly Revenue
$monthly = $pdo->query("
    SELECT DATE_FORMAT(created_at, '%b %Y') AS month,
           MONTH(created_at) AS m, YEAR(created_at) AS y,
           COUNT(*) AS cnt,
           COALESCE(SUM(CASE WHEN payment_status='paid' THEN total_price ELSE 0 END),0) AS revenue
    FROM bookings
    WHERE created_at >= DATE_SUB(NOW(), INTERVAL 6 MONTH)
    GROUP BY YEAR(created_at), MONTH(created_at), DATE_FORMAT(created_at, '%b %Y')
    ORDER BY y ASC, m ASC
")->fetchAll();

// Package Popularity
$packages = $pdo->query("
    SELECT p.name, COUNT(b.id) AS booking_count, 
           COALESCE(SUM(b.travelers), 0) AS total_travelers,
           COALESCE(SUM(CASE WHEN b.payment_status='paid' THEN b.total_price ELSE 0 END), 0) AS total_revenue
    FROM packages p
    LEFT JOIN bookings b ON b.package_id = p.id
    GROUP BY p.id, p.name ORDER BY booking_count DESC
")->fetchAll();

$pageTitle    = "Reports & Analytics";
$pageSubtitle = "Detailed charts and insights on sales, bookings, and destinations.";
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Reports — NepalTravels</title>
<link rel="stylesheet" href="../assets/css/admin.css">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@tabler/icons-webfont@latest/dist/tabler-icons.min.css">
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
<style>
.chart-card-grid {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 22px;
    margin-bottom: 22px;
}
@media (max-width: 900px) {
    .chart-card-grid {
        grid-template-columns: 1fr;
    }
}
@media print {
    .admin-sidebar, .admin-topnav, .page-header button, .btn-secondary {
        display: none !important;
    }
    .admin-main {
        margin-left: 0 !important;
        padding: 0 !important;
    }
    .admin-content {
        padding: 0 !important;
    }
}
</style>
</head>
<body>
<div class="admin-layout">

<?php include 'partials/sidebar.php'; ?>

<div class="admin-main">
<?php include 'partials/topnav.php'; ?>

<div class="admin-content">

<!-- Page Header -->
<div class="page-header">
    <div class="page-header-left">
        <h1>Analytics Report</h1>
        <p>Analyze business growth, top products, and overall platform conversions.</p>
    </div>
    <div style="display:flex;gap:10px;">
        <button onclick="window.print()" class="btn-primary"><i class="ti ti-printer"></i> Print Report</button>
    </div>
</div>

<!-- Stats Summary -->
<div class="stats-grid">
    <div class="stat-card blue">
        <div class="stat-icon"><i class="ti ti-calendar-event"></i></div>
        <div class="stat-number"><?= number_format($total_bookings) ?></div>
        <div class="stat-label">Total Bookings</div>
    </div>
    <div class="stat-card green">
        <div class="stat-icon"><i class="ti ti-currency-dollar"></i></div>
        <div class="stat-number">$<?= number_format($total_revenue) ?></div>
        <div class="stat-label">Total Revenue Collected</div>
    </div>
    <div class="stat-card amber">
        <div class="stat-icon"><i class="ti ti-clock"></i></div>
        <div class="stat-number">$<?= number_format($pending_revenue) ?></div>
        <div class="stat-label">Awaiting Payment</div>
    </div>
    <div class="stat-card purple">
        <div class="stat-icon"><i class="ti ti-users"></i></div>
        <div class="stat-number"><?= number_format($total_travelers) ?></div>
        <div class="stat-label">Total Confirmed Travelers</div>
    </div>
</div>

<!-- Charts Grid -->
<div class="chart-card-grid">
    <div class="admin-card">
        <div class="admin-card-header">
            <div class="admin-card-title">6-Month Booking Frequency</div>
        </div>
        <div class="admin-card-body">
            <div class="chart-container">
                <canvas id="bookingsChart"></canvas>
            </div>
        </div>
    </div>
    <div class="admin-card">
        <div class="admin-card-header">
            <div class="admin-card-title">6-Month Revenue Analytics</div>
        </div>
        <div class="admin-card-body">
            <div class="chart-container">
                <canvas id="revenueChart"></canvas>
            </div>
        </div>
    </div>
</div>

<!-- Package performance table -->
<div class="admin-card">
    <div class="admin-card-header">
        <div>
            <div class="admin-card-title">Destination Performance Leaderboard</div>
            <div class="admin-card-sub">Ranked by revenue collected and traveler count</div>
        </div>
    </div>
    <div class="table-wrap">
        <table class="admin-table">
            <thead>
                <tr>
                    <th>Package Name</th>
                    <th>Bookings</th>
                    <th>Travelers Count</th>
                    <th>Revenue Collected</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($packages as $pkg): ?>
                <tr>
                    <td style="font-weight:600;color:#111827;"><?= htmlspecialchars($pkg['name']) ?></td>
                    <td><?= number_format($pkg['booking_count']) ?></td>
                    <td><?= number_format($pkg['total_travelers']) ?></td>
                    <td style="font-weight:700;color:#111827;">$<?= number_format($pkg['total_revenue']) ?></td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

</div>
</div>
</div>

<script>
const months   = <?= json_encode(array_column($monthly, 'month')) ?>;
const counts   = <?= json_encode(array_map('intval', array_column($monthly, 'cnt'))) ?>;
const revenues = <?= json_encode(array_map('floatval', array_column($monthly, 'revenue'))) ?>;

Chart.defaults.font = { family: 'Inter, system-ui, sans-serif', size: 12 };

// Bookings Chart
new Chart(document.getElementById('bookingsChart'), {
    type: 'bar',
    data: {
        labels: months,
        datasets: [{
            label: 'Bookings',
            data: counts,
            backgroundColor: 'rgba(59, 130, 246, 0.15)',
            borderColor: '#3b82f6',
            borderWidth: 2,
            borderRadius: 6
        }]
    },
    options: {
        responsive: true,
        plugins: { legend: { display: false } },
        scales: {
            y: { beginAtZero: true, ticks: { stepSize: 1 } }
        }
    }
});

// Revenue Chart
new Chart(document.getElementById('revenueChart'), {
    type: 'line',
    data: {
        labels: months,
        datasets: [{
            label: 'Revenue ($)',
            data: revenues,
            borderColor: '#10b981',
            backgroundColor: 'rgba(16, 185, 129, 0.08)',
            borderWidth: 2.5,
            tension: 0.35,
            fill: true,
            pointBackgroundColor: '#10b981',
            pointRadius: 4
        }]
    },
    options: {
        responsive: true,
        plugins: { legend: { display: false } },
        scales: {
            y: { beginAtZero: true, ticks: { callback: v => '$' + v.toLocaleString() } }
        }
    }
});
</script>
</body>
</html>

