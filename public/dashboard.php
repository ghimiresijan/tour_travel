<?php require_once 'config.php';
requireLogin();

$user_id = $_SESSION['user_id'];

$bookings = $pdo->prepare("\n    SELECT b.*, p.name as package_name, p.price \n    FROM bookings b\n    JOIN packages p ON b.package_id = p.id\n    WHERE b.user_id = ?\n    ORDER BY b.booking_date DESC\n");
$bookings->execute([$user_id]);
$my_bookings = $bookings->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Dashboard - NepalTravels</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<nav class="navbar">
    <div class="container">
        <div class="logo"><h2>🏔️ NepalTravels</h2></div>
        <ul class="nav-links">
            <li><a href="index.php">Home</a></li>
            <li><a href="package.php">Packages</a></li>
            <li><a href="dashboard.php">Dashboard</a></li>
            <li><a href="logout.php" class="btn-logout">Logout</a></li>
        </ul>
    </div>
</nav>

<div class="dashboard-container">
    <div class="dashboard-header">
        <h1>Welcome back, <?php echo htmlspecialchars($_SESSION['user_name']); ?>! 👋</h1>
    </div>
    
    <div class="dashboard-stats">
        <div class="stat-card">
            <div class="stat-number"><?php echo count($my_bookings); ?></div>
            <div class="stat-label">My Bookings</div>
        </div>
    </div>
    
    <div class="dashboard-section">
        <h2>My Bookings</h2>
        <div class="bookings-table">
            <table>
                <thead><tr><th>Package</th><th>Travelers</th><th>Date</th><th>Status</th><th>Total</th></tr></thead>
                <tbody>
                    <?php if(count($my_bookings) > 0): ?>
                        <?php foreach($my_bookings as $booking): ?>
                        <tr>
                            <td><?php echo $booking['package_name']; ?></td>
                            <td><?php echo $booking['travelers']; ?></td>
                            <td><?php echo $booking['booking_date']; ?></td>
                            <td><span class="status <?php echo $booking['status']; ?>"><?php echo $booking['status']; ?></span></td>
                            <td>$<?php echo $booking['price'] * $booking['travelers']; ?></td>
                        </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr><td colspan="5" style="text-align:center">No bookings yet! <a href="package.php">Browse Packages</a></td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
<script src="script.js"></script>
</body>
</html>
