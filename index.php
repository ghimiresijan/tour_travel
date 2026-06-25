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
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800&family=Playfair+Display:ital,wght@0,400;0,600;0,700;1,400&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root {
            --primary: #0f172a;
            --primary-light: #1e293b;
            --accent: #d97706;
            --accent-hover: #b45309;
            --bg-light: #f8fafc;
            --text-dark: #0f172a;
            --text-muted: #475569;
            --white: #ffffff;
            --radius-sm: 8px;
            --radius-md: 12px;
            --shadow-sm: 0 1px 3px rgba(0,0,0,0.05);
            --shadow-md: 0 10px 25px -5px rgba(15, 23, 42, 0.05), 0 8px 10px -6px rgba(15, 23, 42, 0.05);
            --shadow-hover: 0 20px 25px -5px rgba(15, 23, 42, 0.1), 0 10px 10px -5px rgba(15, 23, 42, 0.04);
            --transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }

        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { 
            font-family: 'Outfit', sans-serif; 
            color: var(--text-dark); 
            background: var(--white);
            line-height: 1.6;
        }

        /* NAV */
        header { 
            background: rgba(15, 23, 42, 0.95); 
            backdrop-filter: blur(10px);
            position: sticky;
            top: 0;
            z-index: 1000;
            padding: 16px 40px; 
            display: flex; 
            justify-content: space-between; 
            align-items: center; 
            border-bottom: 1px solid rgba(255, 255, 255, 0.08);
        }
        .logo { 
            color: var(--white); 
            font-size: 24px; 
            font-weight: 800; 
            letter-spacing: -0.5px;
        }
        .logo span { color: var(--accent); }
        nav {
            display: flex;
            align-items: center;
        }
        nav a { 
            color: rgba(255, 255, 255, 0.85); 
            text-decoration: none; 
            margin-left: 24px; 
            font-size: 15px; 
            font-weight: 500;
            transition: var(--transition);
        }
        nav a:hover { color: var(--accent); }
        nav a.btn { 
            background: var(--accent); 
            color: var(--white); 
            padding: 8px 18px; 
            border-radius: var(--radius-sm); 
            font-weight: 600;
        }
        nav a.btn:hover {
            background: var(--accent-hover);
            transform: translateY(-1px);
        }

        /* HERO */
        .hero { 
            background: linear-gradient(rgba(15, 23, 42, 0.55), rgba(15, 23, 42, 0.8)), 
                        url('https://images.unsplash.com/photo-1544735716-392fe2489ffa?w=1600&q=80') no-repeat center/cover;
            text-align: center; 
            padding: 120px 20px; 
            color: var(--white);
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
        }
        .hero h1 { 
            font-size: 48px; 
            font-family: 'Playfair Display', serif;
            font-weight: 700;
            color: var(--white); 
            margin-bottom: 16px; 
            letter-spacing: -0.5px;
            animation: fadeInUp 0.8s ease-out;
        }
        .hero p { 
            color: rgba(255, 255, 255, 0.9); 
            font-size: 18px; 
            margin-bottom: 32px; 
            max-width: 600px;
            font-weight: 300;
            animation: fadeInUp 1s ease-out;
        }
        .hero-btn { 
            background: var(--accent); 
            color: var(--white); 
            padding: 12px 32px; 
            border: none; 
            border-radius: var(--radius-sm); 
            font-size: 16px; 
            font-weight: 600;
            cursor: pointer; 
            text-decoration: none; 
            display: inline-block; 
            transition: var(--transition);
            box-shadow: 0 4px 14px rgba(217, 119, 6, 0.3);
            animation: fadeInUp 1.2s ease-out;
        }
        .hero-btn:hover { 
            background: var(--accent-hover); 
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(217, 119, 6, 0.4);
        }

        /* PACKAGES / SECTIONS */
        .section { padding: 80px 24px; max-width: 1200px; margin: 0 auto; }
        .section h2 { 
            font-size: 32px; 
            font-family: 'Playfair Display', serif;
            text-align: center; 
            margin-bottom: 8px; 
            color: var(--primary); 
            font-weight: 700;
        }
        .section h2 span { color: var(--accent); }
        .section p.sub { text-align: center; color: var(--text-muted); font-size: 16px; margin-bottom: 48px; }
        
        .grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(260px, 1fr)); gap: 32px; }
        
        .card { 
            background: var(--white);
            border: 1px solid #e2e8f0; 
            border-radius: var(--radius-md); 
            overflow: hidden; 
            transition: var(--transition); 
            display: flex;
            flex-direction: column;
            box-shadow: var(--shadow-sm);
        }
        .card:hover { 
            transform: translateY(-6px);
            box-shadow: var(--shadow-hover); 
            border-color: rgba(217, 119, 6, 0.2);
        }
        .card-img { 
            height: 200px; 
            background-size: cover; 
            background-position: center; 
            background-color: #f1f5f9; 
            transition: var(--transition);
        }
        .card:hover .card-img {
            transform: scale(1.02);
        }
        .card-body { 
            padding: 24px; 
            display: flex;
            flex-direction: column;
            flex-grow: 1;
        }
        .card-body h3 { 
            font-size: 19px; 
            color: var(--primary);
            margin-bottom: 8px; 
            font-weight: 700;
        }
        .card-body .price { 
            color: var(--accent); 
            font-size: 22px; 
            font-weight: 800; 
            margin-bottom: 8px; 
        }
        .card-body .meta { 
            font-size: 13px; 
            color: var(--text-muted); 
            margin-bottom: 12px; 
            display: flex;
            align-items: center;
            gap: 6px;
        }
        .card-body p { 
            font-size: 14px; 
            color: var(--text-muted); 
            margin-bottom: 20px; 
            flex-grow: 1;
            line-height: 1.5;
        }
        .card-body a { 
            display: block; 
            text-align: center; 
            border: 2px solid var(--primary); 
            color: var(--primary); 
            padding: 10px; 
            border-radius: var(--radius-sm); 
            text-decoration: none; 
            font-size: 14px; 
            font-weight: 700; 
            transition: var(--transition);
        }
        .card-body a:hover { background: var(--primary); color: var(--white); }

        /* WHY US */
        .why { background: var(--bg-light); border-top: 1px solid #f1f5f9; border-bottom: 1px solid #f1f5f9; }
        .features { display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 24px; }
        .feature { 
            text-align: center; 
            padding: 36px 20px; 
            background: var(--white); 
            border: 1px solid #e2e8f0; 
            border-radius: var(--radius-md); 
            transition: var(--transition);
            box-shadow: var(--shadow-sm);
        }
        .feature:hover {
            transform: translateY(-4px);
            box-shadow: var(--shadow-md);
            border-color: rgba(217, 119, 6, 0.2);
        }
        .feature i { font-size: 38px; color: var(--accent); margin-bottom: 16px; }
        .feature h3 { font-size: 17px; margin-bottom: 8px; color: var(--primary); font-weight: 700; }
        .feature p { font-size: 14px; color: var(--text-muted); }

        /* TESTIMONIALS */
        .testimonials { display: grid; grid-template-columns: repeat(auto-fit, minmax(280px, 1fr)); gap: 24px; }
        .testi { 
            background: var(--white);
            border: 1px solid #e2e8f0; 
            border-radius: var(--radius-md); 
            padding: 32px 24px; 
            transition: var(--transition);
            box-shadow: var(--shadow-sm);
        }
        .testi:hover {
            box-shadow: var(--shadow-md);
        }
        .testi img { 
            width: 56px; 
            height: 56px; 
            border-radius: 50%; 
            margin-bottom: 16px; 
            border: 3px solid #f1f5f9;
            object-fit: cover;
        }
        .testi .stars { color: var(--accent); margin-bottom: 10px; font-size: 14px; letter-spacing: 1px; }
        .testi p { font-size: 14px; color: var(--text-muted); margin-bottom: 16px; font-style: italic; }
        .testi strong { font-size: 15px; color: var(--primary); font-weight: 700; }
        .testi small { color: var(--text-muted); font-size: 12px; display: block; margin-top: 2px; }

        /* FOOTER */
        footer { 
            background: var(--primary); 
            color: rgba(255, 255, 255, 0.7); 
            text-align: center; 
            padding: 60px 24px 40px; 
            margin-top: 80px; 
            border-top: 1px solid rgba(255, 255, 255, 0.05);
            font-size: 14px;
        }
        footer a { color: var(--accent); text-decoration: none; transition: var(--transition); }
        footer a:hover { color: var(--white); text-decoration: underline; }

        /* WHATSAPP */
        .whatsapp { 
            position: fixed; 
            bottom: 30px; 
            left: 30px; 
            background: #25D366; 
            color: #fff; 
            width: 56px; 
            height: 56px; 
            border-radius: 50%; 
            display: flex; 
            align-items: center; 
            justify-content: center; 
            text-decoration: none; 
            z-index: 999; 
            box-shadow: 0 4px 15px rgba(37, 211, 102, 0.3);
            transition: var(--transition);
        }
        .whatsapp:hover {
            transform: scale(1.1) rotate(10deg);
            box-shadow: 0 8px 25px rgba(37, 211, 102, 0.5);
        }

        /* BANNER */
        .banner { 
            background: #10b981; 
            color: #fff; 
            text-align: center; 
            padding: 10px; 
            font-size: 14px; 
            font-weight: 500;
        }
        .banner a { color: #fff; font-weight: 700; margin-left: 8px; text-decoration: underline; }

        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        @media (max-width: 768px) {
            header { padding: 20px; flex-direction: column; gap: 14px; }
            nav { flex-wrap: wrap; justify-content: center; gap: 8px; }
            nav a { margin: 4px 10px; }
            .hero { padding: 80px 20px; }
            .hero h1 { font-size: 32px; }
            .hero p { font-size: 16px; }
            .section { padding: 50px 20px; }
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
        <div class="card"><div class="card-img" style="background-image: url('https://images.unsplash.com/photo-1605640840605-14ac1855827b?w=600&q=80');"></div><div class="card-body"><h3>Everest Region</h3><p>World's highest peak and breathtaking Himalayan landscapes.</p><a href="<?= $loggedIn ? 'user/dashboard.php' : 'auth/login.php' ?>">Explore →</a></div></div>
        <div class="card"><div class="card-img" style="background-image: url('https://images.unsplash.com/photo-1558618666-fcd25c85cd64?w=600&q=80');"></div><div class="card-body"><h3>Chitwan</h3><p>National park, rhinos, tigers and elephant safari experience.</p><a href="<?= $loggedIn ? 'user/dashboard.php' : 'auth/login.php' ?>">Explore →</a></div></div>
        <div class="card"><div class="card-img" style="background-image: url('https://images.unsplash.com/photo-1612776572997-76cc42e058c3?w=600&q=80');"></div><div class="card-body"><h3>Lumbini</h3><p>Birthplace of Lord Buddha, peaceful gardens and sacred temples.</p><a href="<?= $loggedIn ? 'user/dashboard.php' : 'auth/login.php' ?>">Explore →</a></div></div>
        <div class="card"><div class="card-img" style="background-image: url('https://images.unsplash.com/photo-1544735716-392fe2489ffa?w=600&q=80');"></div><div class="card-body"><h3>Pokhara</h3><p>Phewa Lake, Annapurna views and adventure sports paradise.</p><a href="<?= $loggedIn ? 'user/dashboard.php' : 'auth/login.php' ?>">Explore →</a></div></div>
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