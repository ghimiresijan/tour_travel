<?php
// Determine active page for nav highlighting
$current = basename($_SERVER['PHP_SELF']);
function isActive(string $page, string $current): string {
    return $current === $page ? ' active' : '';
}

// Fetch pending bookings count for badge
$pendingCount = 0;
$newMessages = 0;
try {
    $pendingCount = $pdo->query("SELECT COUNT(*) FROM bookings WHERE status='pending'")->fetchColumn();
    $newMessages = $pdo->query("SELECT COUNT(*) FROM contact_messages WHERE status='new'")->fetchColumn();
} catch(Exception $e) {}
?>
<aside class="admin-sidebar">
    <div class="sidebar-logo">
        <div class="sidebar-logo-text">Nepal<span>Travels</span></div>
        <span class="sidebar-admin-badge">Admin</span>
    </div>

    <nav class="sidebar-nav">
        <span class="sidebar-section-label">Main</span>

        <a href="admin_dashboard.php" class="sidebar-link<?= isActive('admin_dashboard.php', $current) ?>">
            <i class="ti ti-layout-dashboard"></i>
            <span>Dashboard</span>
        </a>

        <a href="bookings.php" class="sidebar-link<?= isActive('bookings.php', $current) ?>">
            <i class="ti ti-calendar-event"></i>
            <span>Bookings</span>
            <?php if ($pendingCount > 0): ?>
            <span class="sidebar-badge"><?= $pendingCount ?></span>
            <?php endif; ?>
        </a>

        <a href="manage_packages.php" class="sidebar-link<?= isActive('manage_packages.php', $current) ?>">
            <i class="ti ti-backpack"></i>
            <span>Packages</span>
        </a>

        <a href="manage_users.php" class="sidebar-link<?= isActive('manage_users.php', $current) ?>">
            <i class="ti ti-users"></i>
            <span>Users</span>
        </a>

        <a href="messages.php" class="sidebar-link<?= isActive('messages.php', $current) ?>">
            <i class="ti ti-mail"></i>
            <span>Trip enquiries</span>
            <?php if ($newMessages > 0): ?><span class="sidebar-badge"><?= $newMessages ?></span><?php endif; ?>
        </a>

        <span class="sidebar-section-label">Finance</span>

        <a href="payments.php" class="sidebar-link<?= isActive('payments.php', $current) ?>">
            <i class="ti ti-credit-card"></i>
            <span>Payments</span>
        </a>

        <a href="reports.php" class="sidebar-link<?= isActive('reports.php', $current) ?>">
            <i class="ti ti-chart-bar"></i>
            <span>Reports</span>
        </a>

        <span class="sidebar-section-label">System</span>

        <a href="settings.php" class="sidebar-link<?= isActive('settings.php', $current) ?>">
            <i class="ti ti-settings"></i>
            <span>Settings</span>
        </a>

        <a href="../index.php" class="sidebar-link" target="_blank">
            <i class="ti ti-external-link"></i>
            <span>View Site</span>
        </a>
    </nav>

    <div class="sidebar-footer">
        <a href="../auth/logout.php" class="sidebar-link" style="color:#f87171;">
            <i class="ti ti-logout"></i>
            <span>Sign Out</span>
        </a>
        <div class="sidebar-user" style="margin-top:8px;">
            <div class="sidebar-avatar"><?= strtoupper(substr($_SESSION['user_name'] ?? 'A', 0, 1)) ?></div>
            <div class="sidebar-user-info">
                <div class="sidebar-user-name"><?= htmlspecialchars($_SESSION['user_name'] ?? 'Admin') ?></div>
                <div class="sidebar-user-role">Administrator</div>
            </div>
        </div>
    </div>
</aside>

