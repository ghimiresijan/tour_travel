<?php require_once 'config.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>NepalTravels - Explore Nepal</title>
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
                <?php if(isAdmin()): ?>
                    <li><a href="admin_dashboard.php">Dashboard</a></li>
                <?php else: ?>
                    <li><a href="dashboard.php">Dashboard</a></li>
                <?php endif; ?>
                <li><a href="logout.php" class="btn-logout">Logout</a></li>
            <?php else: ?>
                <li><a href="login.php" class="btn-login">Login</a></li>
            <?php endif; ?>
        </ul>
    </div>
</nav>

<section class="hero">
    <div class="hero-content">
        <h1 class="hero-title">Explore Nepal with <span class="gradient-text">Confidence</span></h1>
        <p class="hero-subtitle">Discover the Himalayas, rich culture, and unforgettable adventures.</p>
    </div>
</section>

<section id="packages" class="packages">
    <div class="container">
        <h2 class="section-title">Popular Tour Packages</h2>
        <div class="packages-grid">
            <?php
            $packages = $pdo->query("SELECT * FROM packages LIMIT 4")->fetchAll();
            foreach($packages as $pkg):
            ?>
            <div class="package-card">
                <div class="package-image" style="background:#ddd;"></div>
                <div class="package-content">
                    <h3><?php echo $pkg['name']; ?></h3>
                    <div class="package-meta">
                        <span class="price"><?php echo '$'.$pkg['price']; ?></span>
                        <span><?php echo $pkg['days']; ?> Days</span>
                        <span class="difficulty <?php echo strtolower($pkg['difficulty']); ?>"><?php echo $pkg['difficulty']; ?></span>
                    </div>
                    <p><?php echo $pkg['description']; ?></p>
                    <a href="booking.php?package_id=<?php echo $pkg['id']; ?>" class="btn-view">Book Now →</a>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<footer id="contact">
    <div class="container">
        <div class="footer-grid">
            <div class="footer-col">
                <h3>🏔️ NepalTravels</h3>
                <p>Your trusted partner for exploring Nepal.</p>
            </div>
            <div class="footer-col">
                <h3>Contact</h3>
                <p>📞 +977 9851234567</p>
                <p>✉️ info@nepaltravels.com</p>
            </div>
        </div>
        <div class="footer-bottom">
            <p>&copy; 2026 NepalTravels. All Rights Reserved.</p>
        </div>
    </div>
</footer>

<script src="script.js"></script>
</body>
</html>
