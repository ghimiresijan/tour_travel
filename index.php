<?php
require_once __DIR__ . '/config/config.php';
$loggedIn = isset($_SESSION['user_id']);
$userName = $loggedIn ? ($_SESSION['user_name'] ?? $_SESSION['username'] ?? $_SESSION['name'] ?? 'User') : '';

$stmt = $pdo->query("SELECT * FROM packages ORDER BY id ASC LIMIT 4");
$packages = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Nepal Travels</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: Arial, sans-serif; color: #222; background: #fff; }

        /* NAV */
        header { background: #1e3a5f; padding: 14px 24px; display: flex; justify-content: space-between; align-items: center; }
        .logo { color: #fff; font-size: 22px; font-weight: bold; }
        .logo span { color: #c9a03d; }
        nav a { color: #fff; text-decoration: none; margin-left: 20px; font-size: 14px; }
        nav a:hover { color: #c9a03d; }
        nav a.btn { background: #c9a03d; color: #fff; padding: 6px 14px; border-radius: 6px; }

        /* HERO */
        .hero { background: #eef2f7; text-align: center; padding: 60px 20px; }
        .hero h1 { font-size: 36px; color: #1e3a5f; margin-bottom: 12px; }
        .hero p { color: #555; font-size: 16px; margin-bottom: 28px; }
        .hero-btn { background: #1e3a5f; color: #fff; padding: 12px 28px; border: none; border-radius: 8px; font-size: 15px; cursor: pointer; text-decoration: none; display: inline-block; }
        .hero-btn:hover { background: #2c4c7a; }

        /* PACKAGES */
        .section { padding: 50px 24px; max-width: 1100px; margin: 0 auto; }
        .section h2 { font-size: 26px; text-align: center; margin-bottom: 8px; color: #1e3a5f; }
        .section h2 span { color: #c9a03d; }
        .section p.sub { text-align: center; color: #777; margin-bottom: 32px; }
        .grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(240px, 1fr)); gap: 24px; }
        .card { border: 1px solid #ddd; border-radius: 12px; overflow: hidden; transition: box-shadow 0.2s; }
        .card:hover { box-shadow: 0 4px 16px rgba(0,0,0,0.1); }
        .card-img { height: 180px; background-size: cover; background-position: center; background-color: #ddd; }
        .card-body { padding: 16px; }
        .card-body h3 { font-size: 17px; margin-bottom: 6px; }
        .card-body .price { color: #c9a03d; font-size: 22px; font-weight: bold; margin-bottom: 6px; }
        .card-body .meta { font-size: 12px; color: #888; margin-bottom: 10px; }
        .card-body p { font-size: 13px; color: #555; margin-bottom: 14px; }
        .card-body a { display: block; text-align: center; border: 1.5px solid #1e3a5f; color: #1e3a5f; padding: 8px; border-radius: 8px; text-decoration: none; font-size: 14px; font-weight: bold; }
        .card-body a:hover { background: #1e3a5f; color: #fff; }

        /* WHY US */
        .why { background: #f8fafc; }
        .features { display: grid; grid-template-columns: repeat(auto-fit, minmax(180px, 1fr)); gap: 20px; }
        .feature { text-align: center; padding: 24px 16px; background: #fff; border: 1px solid #e2e8f0; border-radius: 12px; }
        .feature i { font-size: 36px; color: #c9a03d; margin-bottom: 12px; }
        .feature h3 { font-size: 15px; margin-bottom: 8px; }
        .feature p { font-size: 13px; color: #777; }

        /* TESTIMONIALS */
        .testimonials { display: grid; grid-template-columns: repeat(auto-fit, minmax(260px, 1fr)); gap: 20px; }
        .testi { border: 1px solid #ddd; border-radius: 12px; padding: 20px; }
        .testi img { width: 52px; height: 52px; border-radius: 50%; margin-bottom: 12px; }
        .testi .stars { color: #c9a03d; margin-bottom: 8px; font-size: 13px; }
        .testi p { font-size: 13px; color: #555; margin-bottom: 10px; }
        .testi strong { font-size: 14px; }
        .testi small { color: #999; }

        /* FOOTER */
        footer { background: #1e3a5f; color: #ccc; text-align: center; padding: 30px 20px; margin-top: 40px; font-size: 13px; }
        footer a { color: #c9a03d; text-decoration: none; }

        /* WHATSAPP */
        .whatsapp { position: fixed; bottom: 20px; left: 20px; background: #25D366; color: #fff; width: 48px; height: 48px; border-radius: 50%; display: flex; align-items: center; justify-content: center; text-decoration: none; z-index: 999; }

        /* BANNER */
        .banner { background: #38a169; color: #fff; text-align: center; padding: 8px; font-size: 13px; }
        .banner a { color: #fff; font-weight: bold; margin-left: 8px; }

        @media (max-width: 600px) {
            .hero h1 { font-size: 26px; }
            header { flex-direction: column; gap: 10px; }
        }
    </style>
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
            <div class="card-img" style="background-image: url('<?= htmlspecialchars($pkg['image_url'] ?? 'https://images.unsplash.com/photo-1533130061792-64b345e4a833?w=600&auto=format&fit=crop&q=70') ?>');"></div>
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
        <div class="card"><div class="card-img" style="background-image: url('https://images.unsplash.com/photo-1571401835393-8c5f35328320?w=400&q=80');"></div><div class="card-body"><h3>Kathmandu Valley</h3><p>Ancient temples, durbar squares, and vibrant Newari culture.</p><a href="<?= $loggedIn ? 'user/dashboard.php' : 'auth/login.php' ?>">Explore →</a></div></div>
        <div class="card"><div class="card-img" style="background-image: url('https://images.unsplash.com/photo-1589308078059-be1415eab4c3?w=400&q=80');"></div><div class="card-body"><h3>Pokhara</h3><p>Phewa Lake, Annapurna views and adventure sports paradise.</p><a href="<?= $loggedIn ? 'user/dashboard.php' : 'auth/login.php' ?>">Explore →</a></div></div>
        <div class="card"><div class="card-img" style="background-image: url('https://images.unsplash.com/photo-1544735716-392fe2489ffa?w=400&q=80');"></div><div class="card-body"><h3>Everest Region</h3><p>World's highest peak and breathtaking Himalayan landscapes.</p><a href="<?= $loggedIn ? 'user/dashboard.php' : 'auth/login.php' ?>">Explore →</a></div></div>
        <div class="card"><div class="card-img" style="background-image: url('https://images.unsplash.com/photo-1593642532400-2682810df593?w=400&q=80');"></div><div class="card-body"><h3>Chitwan</h3><p>National park, rhinos, tigers and elephant safari experience.</p><a href="<?= $loggedIn ? 'user/dashboard.php' : 'auth/login.php' ?>">Explore →</a></div></div>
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