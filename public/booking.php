<?php require_once 'config.php';
requireLogin();

$package_id = $_GET['package_id'] ?? 0;
$stmt = $pdo->prepare("SELECT * FROM packages WHERE id = ?");
$stmt->execute([$package_id]);
$package = $stmt->fetch();

if(!$package) {
    header("Location: package.php");
    exit();
}

if($_SERVER['REQUEST_METHOD'] == 'POST') {
    $travelers = (int)$_POST['travelers'];
    $user_id = $_SESSION['user_id'];
    $booking_date = date('Y-m-d');
    
    $insert = $pdo->prepare("INSERT INTO bookings (user_id, package_id, travelers, booking_date, status) VALUES (?, ?, ?, ?, 'pending')");
    if($insert->execute([$user_id, $package_id, $travelers, $booking_date])) {
        $_SESSION['success'] = "Booking successful!";
        header("Location: dashboard.php");
        exit();
    } else {
        $error = "Booking failed";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Book Package - NepalTravels</title>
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
            <li><a href="logout.php">Logout</a></li>
        </ul>
    </div>
</nav>

<div class="booking-container">
    <div class="booking-card">
        <h1>Book Your Adventure</h1>
        <div class="package-summary">
            <h2><?php echo $package['name']; ?></h2>
            <p class="price"><?php echo '$'.$package['price']; ?> per person</p>
            <p><?php echo $package['description']; ?></p>
        </div>
        
        <?php if(isset($error)): ?>
            <div class="alert alert-error"><?php echo $error; ?></div>
        <?php endif; ?>
        
        <form method="POST" class="booking-form">
            <div class="form-group">
                <label>Number of Travelers</label>
                <select name="travelers" required>
                    <option value="1">1 Traveler - $<?php echo $package['price']; ?></option>
                    <option value="2">2 Travelers - $<?php echo $package['price'] * 2; ?></option>
                    <option value="3">3 Travelers - $<?php echo $package['price'] * 3; ?></option>
                    <option value="4">4 Travelers - $<?php echo $package['price'] * 4; ?></option>
                </select>
            </div>
            <button type="submit" class="btn-book">Confirm Booking ✓</button>
            <a href="package.php" class="btn-cancel">Cancel</a>
        </form>
    </div>
</div>
<script src="script.js"></script>
</body>
</html>
