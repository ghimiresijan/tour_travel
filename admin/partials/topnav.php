<?php
// $pageTitle and $pageSubtitle should be set before including this partial
$pageTitle    = $pageTitle    ?? 'Admin Panel';
$pageSubtitle = $pageSubtitle ?? 'NepalTravels Administration';
?>
<header class="admin-topnav">
    <div>
        <div class="topnav-title"><?= htmlspecialchars($pageTitle) ?></div>
        <div class="topnav-sub"><?= htmlspecialchars($pageSubtitle) ?></div>
    </div>

    <div class="topnav-spacer"></div>

    <div class="topnav-actions">
        <a href="../index.php" target="_blank" class="topnav-btn" title="View Site">
            <i class="ti ti-external-link"></i>
        </a>
        <a href="bookings.php" class="topnav-btn" title="Bookings">
            <i class="ti ti-calendar-event"></i>
            <?php
            try {
                $pc = $pdo->query("SELECT COUNT(*) FROM bookings WHERE status='pending'")->fetchColumn();
                if ($pc > 0) echo '<span class="topnav-notif-dot"></span>';
            } catch(Exception $e) {}
            ?>
        </a>
        <div class="topnav-divider"></div>
        <div class="topnav-user">
            <div class="topnav-avatar"><?= strtoupper(substr($_SESSION['user_name'] ?? 'A', 0, 1)) ?></div>
            <span class="topnav-user-name"><?= htmlspecialchars(explode(' ', $_SESSION['user_name'] ?? 'Admin')[0]) ?></span>
        </div>
    </div>
</header>

