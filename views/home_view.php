<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Nepal Travels</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800&family=Playfair+Display:ital,wght@0,400;0,600;0,700;1,400&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
</head>
<body>

<?php if ($loggedIn): ?>
<div class="banner">
    <i class="fas fa-check-circle"></i> Welcome back, <strong><?= htmlspecialchars($userName) ?></strong>!
    <a href="user/dashboard.php">Dashboard</a> |
    <a href="auth/logout.php">Logout</a>
</div>
<?php endif; ?>

<!-- HEADER -->
<header>
    <div class="logo">Nepal<span>Travels</span></div>
    <nav>
        <a href="index.php">Home</a>
        <a href="#packages">Packages</a>
        <a href="#destinations">Destinations</a>
        <a href="#contact">Contact</a>
        <?php if ($loggedIn): ?>
            <a href="user/dashboard.php" class="btn">Dashboard</a>
            <a href="auth/logout.php">Logout</a>
        <?php else: ?>
            <a href="auth/login.php" class="btn">Login</a>
        <?php endif; ?>
    </nav>
</header>

<!-- HERO -->
<div class="hero">
    <h1>Explore Nepal with Confidence</h1>
    <p>Discover the Himalayas, rich culture, and unforgettable adventures.</p>
    <a href="#packages" class="hero-btn">View Packages</a>
</div>

<!-- PACKAGES -->
<div class="section" id="packages">
    <h2>Popular <span>Tour Packages</span></h2>
    <p class="sub">Handpicked experiences that showcase the best of Nepal</p>
    <div class="grid">
        <?php foreach ($packages as $pkg): ?>
        <div class="card">
            <div class="card-img" style="background-image: url('<?= htmlspecialchars(getPackageImageUrl($pkg['name'] ?? '', $pkg['image_url'] ?? $pkg['image'] ?? ''), ENT_QUOTES, 'UTF-8') ?>');"></div>
            <div class="card-body">
                <h3><?= htmlspecialchars($pkg['name']) ?></h3>
                <div class="price"><?= formatPrice($pkg['price']) ?></div>
                <div class="meta"><i class="fas fa-calendar"></i> <?= $pkg['duration_days'] ?> Days &nbsp;|&nbsp; <?= ucfirst($pkg['difficulty']) ?></div>
                <p><?= htmlspecialchars($pkg['description'] ?? '') ?></p>
                <a href="packages/trek_detail.php?id=<?= $pkg['id'] ?>">View Details →</a>
            </div>
        </div>
        <?php endforeach; ?>
    </div>
</div>

<!-- WHY US -->
<div class="why">
    <div class="section">
        <h2>Why <span>Choose Us?</span></h2>
        <p class="sub">We deliver exceptional travel experiences</p>
        <div class="features">
            <div class="feature"><i class="fas fa-trophy"></i><h3>10+ Years Experience</h3><p>Trusted since 2013</p></div>
            <div class="feature"><i class="fas fa-tag"></i><h3>Best Price</h3><p>No hidden fees</p></div>
            <div class="feature"><i class="fas fa-shield-alt"></i><h3>Safe & Secure</h3><p>24/7 support included</p></div>
            <div class="feature"><i class="fas fa-map-marked-alt"></i><h3>Local Experts</h3><p>Experienced local guides</p></div>
        </div>
    </div>
</div>

<!-- TESTIMONIALS -->
<div class="section">
    <h2>What <span>Travelers Say</span></h2>
    <p class="sub">Real feedback from our happy customers</p>
    <div class="testimonials">
        <div class="testi"><img src="https://randomuser.me/api/portraits/women/68.jpg" alt="Sarah"><div class="stars">★★★★★</div><p>"The Everest Base Camp trek was perfectly organized. Our guide was amazing!"</p><strong>Sarah Johnson</strong><br><small>United Kingdom</small></div>
        <div class="testi"><img src="https://randomuser.me/api/portraits/men/32.jpg" alt="David"><div class="stars">★★★★★</div><p>"Pokhara tour exceeded expectations. Everything was arranged flawlessly."</p><strong>David Chen</strong><br><small>Singapore</small></div>
        <div class="testi"><img src="https://randomuser.me/api/portraits/women/45.jpg" alt="Priya"><div class="stars">★★★★★</div><p>"Chitwan safari was unforgettable. Excellent service from start to finish!"</p><strong>Priya Sharma</strong><br><small>India</small></div>
    </div>
</div>

<!-- DESTINATIONS -->
<div class="section" id="destinations">
    <h2>Top <span>Destinations</span></h2>
    <p class="sub">Nepal का सबैभन्दा सुन्दर ठाउँहरू</p>
    <div class="grid">
        <div class="card"><div class="card-img" style="background-image: url('<?= htmlspecialchars(getImageUrl('assets/img/packages/everest-base-camp.webp'), ENT_QUOTES, 'UTF-8') ?>');"></div><div class="card-body"><h3>Everest Region</h3><p>World's highest peak and breathtaking Himalayan landscapes.</p><a href="<?= $loggedIn ? 'user/dashboard.php' : 'auth/login.php' ?>">Explore →</a></div></div>
        <div class="card"><div class="card-img" style="background-image: url('<?= htmlspecialchars(getImageUrl('assets/img/packages/chitwan-jungle-safari.jpg'), ENT_QUOTES, 'UTF-8') ?>');"></div><div class="card-body"><h3>Chitwan</h3><p>National park, rhinos, tigers and elephant safari experience.</p><a href="<?= $loggedIn ? 'user/dashboard.php' : 'auth/login.php' ?>">Explore →</a></div></div>
        <div class="card"><div class="card-img" style="background-image: url('<?= htmlspecialchars(getImageUrl('assets/img/packages/lumbini-pilgrimage.jpg'), ENT_QUOTES, 'UTF-8') ?>');"></div><div class="card-body"><h3>Lumbini</h3><p>Birthplace of Lord Buddha, peaceful gardens and sacred temples.</p><a href="<?= $loggedIn ? 'user/dashboard.php' : 'auth/login.php' ?>">Explore →</a></div></div>
        <div class="card"><div class="card-img" style="background-image: url('<?= htmlspecialchars(getImageUrl('assets/img/packages/pokhara-annapurna.jpg'), ENT_QUOTES, 'UTF-8') ?>');"></div><div class="card-body"><h3>Pokhara</h3><p>Phewa Lake, Annapurna views and adventure sports paradise.</p><a href="<?= $loggedIn ? 'user/dashboard.php' : 'auth/login.php' ?>">Explore →</a></div></div>
    </div>
</div>

<!-- FOOTER -->
<footer id="contact">
    <p><strong style="color:#fff; font-size:18px;">Nepal<span style="color:#c9a03d;">Travels</span></strong></p>
    <br>
    <p><i class="fas fa-map-marker-alt"></i> Kathmandu, Nepal &nbsp;|&nbsp;
       <i class="fas fa-phone"></i> <a href="tel:+9779846745951">+977 9846745951</a> &nbsp;|&nbsp;
       <i class="fas fa-envelope"></i> <a href="mailto:info@nepaltravels.com">info@nepaltravels.com</a></p>
    <br>
    <p>&copy; 2026 Nepal Travels. All Rights Reserved. | Developed by Sijan Ghimire & Ramila Giri | BCA Project</p>
</footer>

<!-- WHATSAPP -->
<a class="whatsapp" href="https://wa.me/9779846745951" target="_blank"><i class="fab fa-whatsapp fa-lg"></i></a>

<script>
    function checkBooking() {
        <?php if ($loggedIn): ?>
            window.location.href = 'user/dashboard.php';
        <?php else: ?>
            alert('🔐 Please login first to book a package!');
            window.location.href = 'auth/login.php';
        <?php endif; ?>
    }
</script>
</body>
</html>
