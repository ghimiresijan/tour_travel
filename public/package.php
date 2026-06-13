<?php require_once 'config.php'; 
$packages = $pdo->query("SELECT * FROM packages")->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Packages - NepalTravels</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<nav class="navbar">
    <div class="container">
        <div class="logo">
            <h2>🏔️ NepalTravels</h2>
        </div>
        <ul class="nav-links">
            <li><a href="index.php">Home</a></li>
            <li><a href="package.php">Packages</a></li>
            <li><a href="#contact">Contact</a></li>
            <?php if(isLoggedIn()): ?>
                <li><a href="dashboard.php">Dashboard</a></li>
                <li><a href="logout.php" class="btn-logout">Logout</a></li>
            <?php else: ?>
                <li><a href="login.php" class="btn-login">Login</a></li>
            <?php endif; ?>
        </ul>
    </div>
</nav>

<div class="packages-page">
    <div class="container">
        <h1 class="section-title">Our Tour Packages</h1>
        <div class="packages-grid">
            <?php foreach($packages as $pkg): ?>
            <div class="package-card">
                <div class="package-image" style="background:#ddd; height:200px;"></div>
                <div class="package-content">
                    <h3><?php echo $pkg['name']; ?></h3>
                    <div class="package-meta">
                        <span class="price"><?php echo '$'.$pkg['price']; ?></span>
                        <span><?php echo $pkg['days']; ?> Days</span>
                        <span class="difficulty <?php echo strtolower($pkg['difficulty']); ?>"><?php echo $pkg['difficulty']; ?></span>
                    </div>
                    <p><?php echo $pkg['description']; ?></p>
                    <a href="booking.php?package_id=<?php echo $pkg['id']; ?>" class="btn-book-now">Book Now →</a>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</div>
<script src="script.js"></script>
</body>
</html>
