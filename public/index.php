<?php
session_start();
$loggedIn = isset($_SESSION['user_id']);
$userName = $loggedIn ? ($_SESSION['username'] ?? $_SESSION['name'] ?? 'User') : '';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Nepal Travels - Tour & Travel Management System</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:opsz,wght@14..32,300;14..32,400;14..32,500;14..32,600;14..32,700&display=swap" rel="stylesheet">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Inter', sans-serif; line-height: 1.6; color: #1a1a2e; background: #ffffff; }
        :root {
            --primary: #1e3a5f;
            --primary-light: #2c4c7a;
            --secondary: #c9a03d;
            --secondary-light: #d4b15e;
            --text-dark: #1a1a2e;
            --text-gray: #4a5568;
            --text-light: #718096;
            --border: #e2e8f0;
            --bg-light: #f8fafc;
            --white: #ffffff;
            --shadow-sm: 0 1px 3px rgba(0,0,0,0.05);
            --shadow-md: 0 4px 12px rgba(0,0,0,0.08);
            --transition: all 0.25s ease;
        }
        .container { max-width: 1280px; margin: 0 auto; padding: 0 32px; }
        .section { padding: 80px 0; }
        .section-title { font-size: 36px; font-weight: 700; color: var(--text-dark); text-align: center; margin-bottom: 16px; letter-spacing: -0.02em; }
        .section-subtitle { text-align: center; color: var(--text-light); font-size: 18px; margin-bottom: 56px; max-width: 600px; margin-left: auto; margin-right: auto; }
        .section-title span { color: var(--secondary); }

        /* HEADER */
        header { background: var(--white); border-bottom: 1px solid var(--border); position: sticky; top: 0; z-index: 1000; background: rgba(255,255,255,0.98); backdrop-filter: blur(4px); }
        .navbar { display: flex; justify-content: space-between; align-items: center; padding: 18px 0; }
        .logo { font-size: 24px; font-weight: 800; color: var(--primary); letter-spacing: -0.5px; }
        .logo span { color: var(--secondary); }
        .nav-links { display: flex; list-style: none; gap: 40px; }
        .nav-links a { text-decoration: none; color: var(--text-dark); font-weight: 500; font-size: 15px; transition: var(--transition); }
        .nav-links a:hover { color: var(--secondary); }
        .login-link { background: var(--primary); color: white !important; padding: 8px 20px; border-radius: 8px; }
        .login-link:hover { background: var(--primary-light) !important; }
        .logout-link { background: #e53e3e; color: white !important; padding: 8px 20px; border-radius: 8px; }
        .logout-link:hover { background: #c53030 !important; }
        .dashboard-link { background: #38a169; color: white !important; padding: 8px 20px; border-radius: 8px; }
        .dashboard-link:hover { background: #2f855a !important; }
        .menu-icon { display: none; font-size: 24px; cursor: pointer; color: var(--text-dark); }

        /* HERO */
        .hero { background: linear-gradient(135deg, #f0f4f8 0%, #e2e8f0 100%); min-height: 550px; display: flex; align-items: center; justify-content: center; text-align: center; }
        .hero-content h1 { font-size: 52px; font-weight: 800; color: var(--primary); margin-bottom: 20px; }
        .hero-content p { font-size: 18px; color: var(--text-gray); margin-bottom: 40px; max-width: 600px; margin-left: auto; margin-right: auto; }

        /* SEARCH BOX */
        .search-box { background: white; padding: 20px 24px; border-radius: 16px; display: flex; gap: 16px; flex-wrap: wrap; justify-content: center; max-width: 850px; margin: 0 auto; box-shadow: var(--shadow-md); border: 1px solid var(--border); }
        .search-box input, .search-box select { padding: 12px 20px; border: 1px solid var(--border); border-radius: 10px; font-size: 14px; min-width: 170px; font-family: inherit; }
        .search-box input:focus, .search-box select:focus { outline: none; border-color: var(--secondary); box-shadow: 0 0 0 3px rgba(201,160,61,0.1); }
        .search-btn { background: var(--primary); color: white; border: none; padding: 12px 32px; border-radius: 10px; cursor: pointer; font-weight: 600; transition: var(--transition); }
        .search-btn:hover { background: var(--primary-light); }

        /* PACKAGE CARDS */
        .packages-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(280px, 1fr)); gap: 32px; }
        .card { background: white; border: 1px solid var(--border); border-radius: 20px; overflow: hidden; transition: var(--transition); }
        .card:hover { transform: translateY(-4px); box-shadow: var(--shadow-md); border-color: var(--secondary-light); }
        .card-img { height: 220px; background-size: cover; background-position: center; background-color: var(--bg-light); }
        .card-content { padding: 24px; }
        .card-title { font-size: 20px; font-weight: 700; color: var(--text-dark); margin-bottom: 8px; }
        .card-price { font-size: 28px; font-weight: 800; color: var(--secondary); margin: 12px 0 8px; }
        .card-duration { color: var(--text-light); font-size: 13px; margin-bottom: 16px; padding-bottom: 16px; border-bottom: 1px solid var(--border); }
        .card-duration i { margin-right: 6px; color: var(--primary); }
        .card-description { color: var(--text-gray); font-size: 14px; margin-bottom: 20px; }
        .book-btn { background: transparent; border: 1.5px solid var(--primary); color: var(--primary); padding: 10px 20px; border-radius: 10px; cursor: pointer; width: 100%; font-weight: 600; transition: var(--transition); }
        .book-btn:hover { background: var(--primary); color: white; }

        /* FEATURES */
        .features-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); gap: 32px; }
        .feature-item { text-align: center; padding: 32px 24px; background: white; border: 1px solid var(--border); border-radius: 20px; transition: var(--transition); }
        .feature-item:hover { transform: translateY(-4px); border-color: var(--secondary-light); }
        .feature-icon { font-size: 48px; color: var(--secondary); margin-bottom: 20px; }
        .feature-item h3 { font-size: 18px; font-weight: 700; margin-bottom: 12px; color: var(--text-dark); }
        .feature-item p { font-size: 14px; color: var(--text-light); }

        /* TESTIMONIALS */
        .testimonials-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 32px; }
        .testimonial { background: white; border: 1px solid var(--border); border-radius: 20px; padding: 28px; transition: var(--transition); }
        .testimonial:hover { border-color: var(--secondary-light); }
        .testimonial-img { width: 60px; height: 60px; border-radius: 50%; object-fit: cover; border: 3px solid var(--secondary-light); margin-bottom: 16px; }
        .rating { color: var(--secondary); margin-bottom: 12px; }
        .testimonial-text { color: var(--text-gray); font-size: 15px; margin-bottom: 16px; }
        .testimonial-name { font-weight: 700; color: var(--text-dark); }
        .testimonial-location { font-size: 12px; color: var(--text-light); }

        /* NEWSLETTER */
        .newsletter { background: var(--primary); border-radius: 24px; padding: 56px 48px; text-align: center; margin: 40px auto; }
        .newsletter h3 { color: white; font-size: 28px; font-weight: 700; margin-bottom: 12px; }
        .newsletter p { color: rgba(255,255,255,0.85); margin-bottom: 28px; }
        .newsletter-form { display: flex; gap: 12px; justify-content: center; flex-wrap: wrap; }
        .newsletter-form input { padding: 14px 24px; border: none; border-radius: 12px; width: 320px; font-size: 14px; }
        .newsletter-form button { background: var(--secondary); color: var(--primary); border: none; padding: 14px 32px; border-radius: 12px; font-weight: 700; cursor: pointer; transition: var(--transition); }
        .newsletter-form button:hover { background: var(--secondary-light); transform: translateY(-2px); }

        /* FOOTER */
        footer { background: var(--bg-light); border-top: 1px solid var(--border); padding: 56px 0 24px; margin-top: 40px; }
        .footer-content { display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 48px; margin-bottom: 48px; }
        .footer-section h3 { font-size: 18px; font-weight: 700; margin-bottom: 20px; color: var(--text-dark); }
        .footer-section ul { list-style: none; }
        .footer-section ul li { margin-bottom: 12px; }
        .footer-section a { color: var(--text-light); text-decoration: none; font-size: 14px; transition: var(--transition); }
        .footer-section a:hover { color: var(--secondary); }
        .social-links { display: flex; gap: 12px; margin-top: 20px; }
        .social-links a { background: white; width: 36px; height: 36px; border-radius: 50%; display: flex; align-items: center; justify-content: center; border: 1px solid var(--border); transition: var(--transition); }
        .social-links a:hover { background: var(--secondary); border-color: var(--secondary); }
        .social-links a:hover i { color: white; }
        .social-links i { color: var(--text-gray); font-size: 16px; }
        .footer-bottom { text-align: center; padding-top: 24px; border-top: 1px solid var(--border); color: var(--text-light); font-size: 13px; }

        /* BACK TO TOP */
        .back-to-top { position: fixed; bottom: 24px; right: 24px; background: var(--primary); color: white; width: 44px; height: 44px; border-radius: 12px; display: flex; align-items: center; justify-content: center; cursor: pointer; opacity: 0; visibility: hidden; transition: var(--transition); z-index: 999; box-shadow: var(--shadow-md); }
        .back-to-top.show { opacity: 1; visibility: visible; }
        .back-to-top:hover { background: var(--primary-light); transform: translateY(-3px); }

        /* WHATSAPP */
        .whatsapp-float { position: fixed; bottom: 24px; left: 24px; background: #25D366; color: white; width: 52px; height: 52px; border-radius: 50%; display: flex; align-items: center; justify-content: center; cursor: pointer; transition: var(--transition); z-index: 999; box-shadow: var(--shadow-md); text-decoration: none; }
        .whatsapp-float:hover { transform: scale(1.08); }

        /* WELCOME BANNER */
        .welcome-banner { background: #38a169; color: white; text-align: center; padding: 10px; font-size: 14px; }
        .welcome-banner a { color: #fff; font-weight: 700; text-decoration: underline; margin-left: 10px; }

        @media (max-width: 768px) {
            .container { padding: 0 20px; }
            .section { padding: 48px 0; }
            .hero-content h1 { font-size: 36px; }
            .section-title { font-size: 28px; }
            .navbar { padding: 14px 0; }
            .nav-links { position: fixed; top: 70px; left: -100%; width: 80%; height: calc(100vh - 70px); background: white; flex-direction: column; align-items: center; padding: 40px 0; transition: 0.3s ease; border-right: 1px solid var(--border); gap: 24px; }
            .nav-links.active { left: 0; }
            .menu-icon { display: block; }
            .search-box { margin: 0 16px; border-radius: 16px; }
            .search-box input, .search-box select { width: 100%; }
            .newsletter { padding: 40px 24px; }
            .newsletter h3 { font-size: 22px; }
            .newsletter-form input { width: 100%; }
        }
        @media (min-width: 769px) and (max-width: 1024px) { .packages-grid { grid-template-columns: repeat(2, 1fr); } }
    </style>
</head>
<body>

<?php if ($loggedIn): ?>
<!-- WELCOME BANNER - logged in users को लागि -->
<div class="welcome-banner">
    <i class="fas fa-check-circle"></i> Welcome back, <strong><?php echo htmlspecialchars($userName); ?></strong>!
    <a href="user/dashboard.php">Go to Dashboard</a>
    <a href="auth/logout.php">Logout</a>
</div>
<?php endif; ?>

<!-- HEADER -->
<header>
    <div class="container">
        <nav class="navbar">
            <div class="logo">Nepal<span>Travels</span></div>
            <div class="menu-icon" id="menuIcon"><i class="fas fa-bars"></i></div>
            <ul class="nav-links" id="navLinks">
                <li><a href="index.php">Home</a></li>
                <li><a href="#packages">Packages</a></li>
                <li><a href="#destinations">Destinations</a></li>
                <li><a href="#contact">Contact</a></li>
                <?php if ($loggedIn): ?>
                    <li><a href="user/dashboard.php" class="dashboard-link"><i class="fas fa-tachometer-alt"></i> Dashboard</a></li>
                    <li><a href="auth/logout.php" class="logout-link"><i class="fas fa-sign-out-alt"></i> Logout</a></li>
                <?php else: ?>
                    <li><a href="auth/login.php" class="login-link"><i class="fas fa-sign-in-alt"></i> Login / Register</a></li>
                <?php endif; ?>
            </ul>
        </nav>
    </div>
</header>

<!-- HERO -->
<section class="hero">
    <div class="container">
        <div class="hero-content">
            <h1>Explore Nepal <br>with Confidence</h1>
            <p>Discover the Himalayas, rich culture, and unforgettable adventures with Nepal's most trusted travel partner.</p>
            <div class="search-box">
                <input type="text" placeholder="Destination (Pokhara, Everest...)">
                <input type="date" value="2026-07-15">
                <select>
                    <option>1 Traveler</option>
                    <option>2 Travelers</option>
                    <option>3 Travelers</option>
                    <option>4+ Travelers</option>
                </select>
                <button class="search-btn" onclick="alert('🔍 Search feature coming soon!')"><i class="fas fa-search"></i> Find Tours</button>
            </div>
        </div>
    </div>
</section>

<!-- PACKAGES -->
<div class="container" id="packages">
    <div class="section">
        <h2 class="section-title">Popular <span>Tour Packages</span></h2>
        <p class="section-subtitle">Handpicked experiences that showcase the best of Nepal</p>
        <div class="packages-grid">
            <div class="card">
                <div class="card-img" style="background-image: url('https://images.unsplash.com/photo-1544735716-392fe2489ffa?ixlib=rb-4.0.3&auto=format&fit=crop&w=400&q=80');"></div>
                <div class="card-content">
                    <h3 class="card-title">Everest Base Camp</h3>
                    <div class="card-price">$1,299</div>
                    <div class="card-duration"><i class="fas fa-calendar"></i> 14 Days &nbsp;|&nbsp; <i class="fas fa-mountain"></i> Hard</div>
                    <p class="card-description">Trek to the foot of the world's highest mountain with expert guides.</p>
                    <button class="book-btn" onclick="checkBooking()">View Details →</button>
                </div>
            </div>
            <div class="card">
                <div class="card-img" style="background-image: url('https://images.unsplash.com/photo-1589308078059-be1415eab4c3?ixlib=rb-4.0.3&auto=format&fit=crop&w=400&q=80');"></div>
                <div class="card-content">
                    <h3 class="card-title">Pokhara & Annapurna</h3>
                    <div class="card-price">$599</div>
                    <div class="card-duration"><i class="fas fa-calendar"></i> 7 Days &nbsp;|&nbsp; <i class="fas fa-hiking"></i> Moderate</div>
                    <p class="card-description">Lakeside paradise with mountain views, paragliding, and peaceful vibes.</p>
                    <button class="book-btn" onclick="checkBooking()">View Details →</button>
                </div>
            </div>
            <div class="card">
                <div class="card-img" style="background-image: url('https://images.unsplash.com/photo-1593642532400-2682810df593?ixlib=rb-4.0.3&auto=format&fit=crop&w=400&q=80');"></div>
                <div class="card-content">
                    <h3 class="card-title">Chitwan Jungle Safari</h3>
                    <div class="card-price">$349</div>
                    <div class="card-duration"><i class="fas fa-calendar"></i> 4 Days &nbsp;|&nbsp; <i class="fas fa-tree"></i> Easy</div>
                    <p class="card-description">Wildlife safari, elephant bathing, and Tharu cultural experience.</p>
                    <button class="book-btn" onclick="checkBooking()">View Details →</button>
                </div>
            </div>
            <div class="card">
                <div class="card-img" style="background-image: url('https://images.unsplash.com/photo-1626621341519-0de3e3a6b5f2?ixlib=rb-4.0.3&auto=format&fit=crop&w=400&q=80');"></div>
                <div class="card-content">
                    <h3 class="card-title">Lumbini Pilgrimage</h3>
                    <div class="card-price">$249</div>
                    <div class="card-duration"><i class="fas fa-calendar"></i> 3 Days &nbsp;|&nbsp; <i class="fas fa-pray"></i> Easy</div>
                    <p class="card-description">Visit the birthplace of Lord Buddha and explore sacred monasteries.</p>
                    <button class="book-btn" onclick="checkBooking()">View Details →</button>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- WHY CHOOSE US -->
<div style="background: var(--bg-light);">
    <div class="container">
        <div class="section">
            <h2 class="section-title">Why <span>Choose Us?</span></h2>
            <p class="section-subtitle">We deliver exceptional travel experiences with professionalism and care</p>
            <div class="features-grid">
                <div class="feature-item"><div class="feature-icon"><i class="fas fa-trophy"></i></div><h3>10+ Years Experience</h3><p>Trusted by thousands of travelers since 2013</p></div>
                <div class="feature-item"><div class="feature-icon"><i class="fas fa-tag"></i></div><h3>Best Price Guarantee</h3><p>Competitive pricing with no hidden fees</p></div>
                <div class="feature-item"><div class="feature-icon"><i class="fas fa-shield-alt"></i></div><h3>Safe & Secure</h3><p>24/7 support and travel insurance included</p></div>
                <div class="feature-item"><div class="feature-icon"><i class="fas fa-map-marked-alt"></i></div><h3>Local Expertise</h3><p>Experienced local guides and drivers</p></div>
            </div>
        </div>
    </div>
</div>

<!-- TESTIMONIALS -->
<div class="container">
    <div class="section">
        <h2 class="section-title">What <span>Travelers Say</span></h2>
        <p class="section-subtitle">Real feedback from our happy customers</p>
        <div class="testimonials-grid">
            <div class="testimonial"><img src="https://randomuser.me/api/portraits/women/68.jpg" alt="Customer" class="testimonial-img"><div class="rating"><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i></div><p class="testimonial-text">"The Everest Base Camp trek was perfectly organized. Our guide was knowledgeable and supportive throughout."</p><div class="testimonial-name">Sarah Johnson</div><div class="testimonial-location">United Kingdom</div></div>
            <div class="testimonial"><img src="https://randomuser.me/api/portraits/men/32.jpg" alt="Customer" class="testimonial-img"><div class="rating"><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i></div><p class="testimonial-text">"Pokhara tour exceeded expectations. Hotels, transport, and activities were all arranged flawlessly."</p><div class="testimonial-name">David Chen</div><div class="testimonial-location">Singapore</div></div>
            <div class="testimonial"><img src="https://randomuser.me/api/portraits/women/45.jpg" alt="Customer" class="testimonial-img"><div class="rating"><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i></div><p class="testimonial-text">"Chitwan safari was unforgettable. Excellent service from booking to drop-off. Highly recommended!"</p><div class="testimonial-name">Priya Sharma</div><div class="testimonial-location">India</div></div>
        </div>
    </div>
</div>

<!-- DESTINATIONS -->
<div class="container" id="destinations">
    <div class="section">
        <h2 class="section-title">Top <span>Destinations</span></h2>
        <p class="section-subtitle">Nepal का सबैभन्दा सुन्दर ठाउँहरू</p>
        <div class="packages-grid">
            <div class="card"><div class="card-img" style="background-image: url('https://images.unsplash.com/photo-1571401835393-8c5f35328320?w=400&q=80');"></div><div class="card-content"><h3 class="card-title">Kathmandu Valley</h3><p class="card-description">Ancient temples, durbar squares, and vibrant Newari culture.</p><button class="book-btn" onclick="checkBooking()">Explore →</button></div></div>
            <div class="card"><div class="card-img" style="background-image: url('https://images.unsplash.com/photo-1589308078059-be1415eab4c3?w=400&q=80');"></div><div class="card-content"><h3 class="card-title">Pokhara</h3><p class="card-description">Peaceful Phewa Lake, Annapurna views and adventure sports paradise.</p><button class="book-btn" onclick="checkBooking()">Explore →</button></div></div>
            <div class="card"><div class="card-img" style="background-image: url('https://images.unsplash.com/photo-1544735716-392fe2489ffa?w=400&q=80');"></div><div class="card-content"><h3 class="card-title">Everest Region</h3><p class="card-description">World's highest peak, Sherpa culture and breathtaking Himalayan landscapes.</p><button class="book-btn" onclick="checkBooking()">Explore →</button></div></div>
            <div class="card"><div class="card-img" style="background-image: url('https://images.unsplash.com/photo-1593642532400-2682810df593?w=400&q=80');"></div><div class="card-content"><h3 class="card-title">Chitwan</h3><p class="card-description">National park, rhinos, tigers, elephant safari and Tharu cultural experience.</p><button class="book-btn" onclick="checkBooking()">Explore →</button></div></div>
        </div>
    </div>
</div>

<!-- NEWSLETTER -->
<div class="container">
    <div class="newsletter">
        <h3><i class="fas fa-envelope"></i> Subscribe for Travel Deals</h3>
        <p>Get exclusive offers, travel tips, and new package updates directly to your inbox</p>
        <form class="newsletter-form" id="newsletterForm">
            <input type="email" id="newsletterEmail" placeholder="Enter your email address" required>
            <button type="submit">Subscribe →</button>
        </form>
    </div>
</div>

<!-- FOOTER -->
<footer id="contact">
    <div class="container">
        <div class="footer-content">
            <div class="footer-section">
                <h3>NepalTravels</h3>
                <p>Your trusted partner for exploring the beauty of Nepal. Customized tours and unforgettable experiences.</p>
                <div class="social-links">
                    <a href="#"><i class="fab fa-facebook-f"></i></a>
                    <a href="#"><i class="fab fa-instagram"></i></a>
                    <a href="#"><i class="fab fa-twitter"></i></a>
                    <a href="#"><i class="fab fa-youtube"></i></a>
                </div>
            </div>
            <div class="footer-section">
                <h3>Quick Links</h3>
                <ul>
                    <li><a href="#">About Us</a></li>
                    <li><a href="#packages">Tour Packages</a></li>
                    <li><a href="#">Destinations</a></li>
                    <li><a href="#">Privacy Policy</a></li>
                    <li><a href="#">Terms & Conditions</a></li>
                </ul>
            </div>
            <div class="footer-section">
                <h3>Contact</h3>
                <ul>
                    <li><i class="fas fa-map-marker-alt"></i> Kathmandu, Nepal</li>
                    <li><i class="fas fa-phone"></i> +977 9851234567</li>
                    <li><i class="fas fa-envelope"></i> info@nepaltravels.com</li>
                </ul>
            </div>
            <div class="footer-section">
                <h3>Hours</h3>
                <ul>
                    <li>Sun - Fri: 9am - 6pm</li>
                    <li>Saturday: Closed</li>
                    <li>24/7 Customer Support</li>
                </ul>
            </div>
        </div>
        <div class="footer-bottom">
            <p>&copy; 2026 Nepal Travels. All Rights Reserved. | Developed by Sijan Ghimire & Ramila Giri | BCA Project</p>
        </div>
    </div>
</footer>

<!-- BACK TO TOP -->
<div class="back-to-top" id="backToTop"><i class="fas fa-arrow-up"></i></div>

<!-- WHATSAPP -->
<a class="whatsapp-float" href="https://wa.me/9779851234567" target="_blank"><i class="fab fa-whatsapp fa-2x"></i></a>

<script>
    // Mobile Menu
    const menuIcon = document.getElementById('menuIcon');
    const navLinks = document.getElementById('navLinks');
    menuIcon?.addEventListener('click', () => { navLinks.classList.toggle('active'); });
    document.querySelectorAll('.nav-links a').forEach(link => { link.addEventListener('click', () => navLinks.classList.remove('active')); });

    // Back to Top
    const backToTop = document.getElementById('backToTop');
    window.addEventListener('scroll', () => { if (window.scrollY > 300) backToTop.classList.add('show'); else backToTop.classList.remove('show'); });
    backToTop?.addEventListener('click', () => window.scrollTo({ top: 0, behavior: 'smooth' }));

    // Check login before booking — PHP session use गर्छ
    function checkBooking() {
        <?php if ($loggedIn): ?>
            window.location.href = 'dashboard.php';
        <?php else: ?>
            alert('🔐 Please login first to book a package!');
            window.location.href = 'login.php';
        <?php endif; ?>
    }

    // Newsletter
    document.getElementById('newsletterForm')?.addEventListener('submit', (e) => {
        e.preventDefault();
        const email = document.getElementById('newsletterEmail')?.value.trim();
        if (email === '') {
            alert('📧 Please enter your email address!');
        } else {
            alert(`✅ Subscribed successfully! ${email} will receive travel updates.`);
            document.getElementById('newsletterEmail').value = '';
        }
    });
</script>
</body>
</html>
