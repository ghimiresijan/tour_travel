<?php
require_once 'config.php';
requireAdmin();

// Get statistics
$total_users = $pdo->query("SELECT COUNT(*) FROM users")->fetchColumn();
$total_packages = $pdo->query("SELECT COUNT(*) FROM packages")->fetchColumn();
$total_bookings = $pdo->query("SELECT COUNT(*) FROM bookings")->fetchColumn();

// Get recent bookings
$recent = $pdo->query("\n    SELECT b.*, u.name as user_name, p.name as package_name \n    FROM bookings b\n    JOIN users u ON b.user_id = u.id\n    JOIN packages p ON b.package_id = p.id\n    ORDER BY b.booking_date DESC LIMIT 10\n")->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - NepalTravels</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<nav class="navbar">
    <div class="container">
        <div class="logo">
            <h2>🏔️ NepalTravels Admin</h2>
        </div>
        <ul class="nav-links">
            <li><a href="index.php">Home</a></li>
            <li><a href="admin_dashboard.php">Dashboard</a></li>
            <li><a href="package.php">Packages</a></li>
            <li><a href="logout.php" class="btn-logout">Logout</a></li>
        </ul>
    </div>
</nav>

<div class="dashboard-container">
    <div class="dashboard-header">
        <h1>Welcome back, Admin! 👋</h1>
        <p>Manage your bookings and explore Nepal's best travel packages.</p>
    </div>
    
    <div class="admin-stats">
        <div class="stat-card">
            <div class="stat-number"><?php echo $total_users; ?></div>
            <div class="stat-label">Total Users</div>
        </div>
        <div class="stat-card">
            <div class="stat-number"><?php echo $total_packages; ?></div>
            <div class="stat-label">Tour Packages</div>
        </div>
        <div class="stat-card">
            <div class="stat-number"><?php echo $total_bookings; ?></div>
            <div class="stat-label">Total Bookings</div>
        </div>
    </div>
    
    <div class="dashboard-section">
        <h2>Recent Bookings</h2>
        <div class="bookings-table">
            <table>
                <thead>
                    <tr><th>User</th><th>Package</th><th>Travelers</th><th>Date</th><th>Status</th><th>Action</th></tr>
                </thead>
                <tbody>
                    <?php if(count($recent) > 0): ?>
                        <?php foreach($recent as $booking): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($booking['user_name']); ?></td>
                            <td><?php echo htmlspecialchars($booking['package_name']); ?></td>
                            <td><?php echo $booking['travelers']; ?></td>
                            <td><?php echo $booking['booking_date']; ?></td>
                            <td><span class="status <?php echo $booking['status']; ?>"><?php echo $booking['status']; ?></span></td>
                            <td>
                                <form method="POST" action="update_booking.php">
                                    <input type="hidden" name="booking_id" value="<?php echo $booking['id']; ?>">
                                    <select name="status" onchange="this.form.submit()">
                                        <option value="pending" <?php echo $booking['status']=='pending'?'selected':''; ?>>Pending</option>
                                        <option value="confirmed" <?php echo $booking['status']=='confirmed'?'selected':''; ?>>Confirm</option>
                                        <option value="cancelled" <?php echo $booking['status']=='cancelled'?'selected':''; ?>>Cancel</option>
                                    </select>
                                </form>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr><td colspan="6" style="text-align:center">No bookings yet!</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<script src="script.js"></script>
</body>
</html>
