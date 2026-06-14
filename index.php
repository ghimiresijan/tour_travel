<?php
require_once 'config.php';

$packages = $pdo->query("SELECT * FROM packages ORDER BY id ASC LIMIT 3")->fetchAll();

$total_bookings = $pdo->query("SELECT COUNT(*) FROM bookings")->fetchColumn();
$total_users    = $pdo->query("SELECT COUNT(*) FROM users")->fetchColumn();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>NepalTravels — Himalayan Trek Specialists</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@tabler/icons-webfont@latest/dist/tabler-icons.min.css">
</head>
<body>

<!-- Navbar -->
<nav class="nb">
    <div class="nb-logo">Nepal<span>Travels</span></div>
    <ul class="nb-links">
        <li><a href="index.php">Home</a></li>
        <li><a href="packages.php">Packages</a></li>
        <li><a href="#why">Why us</a></li>
        <?php if (isLoggedIn()): ?>
        <li><a href="<?= isAdmin() ? 'admin_dashboard.php' : 'dashboard.php' ?>">Dashboard</a></li>
        <li><a href="logout.php" class="nb-cta">Sign out</a></li>
        <?php else: ?>
        <li><a href="login.php">Sign in</a></li>
        <li><a href="register.php" class="nb-cta">Get started</a></li>
        <?php endif; ?>
    </ul>
</nav>

<!-- Hero -->
<section class="hero">
    <div class="hero-img"></div>
    <div class="hero-overlay"></div>
    <div class="hero-content">
        <div class="hero-tag">
            <i class="ti ti-mountain"></i> Nepal's #1 Trek Specialists
        </div>
        <h1>Discover the<br><em>Himalayas</em><br>with us</h1>
        <p>Expert-guided treks for all levels — from beginner valley walks to world-class summit expeditions.</p>
        <div class="hero-btns">
            <a href="packages.php" class="btn-main">
                <i class="ti ti-compass" style="font-size:16px;vertical-align:-2px;margin-right:4px;"></i>
                Explore packages
            </a>
            <a href="#why" class="btn-outline">
                <i class="ti ti-info-circle"></i> Learn more
            </a>
        </div>
        <div class="hero-scroll-hint">
            <i class="ti ti-arrow-down"></i> Scroll to discover
        </div>
    </div>
</section>

<!-- Stats bar -->
<div class="stats-float">
    <div class="sf-item">
        <div class="sf-num">2,400+</div>
        <div class="sf-lbl">Happy trekkers</div>
    </div>
    <div class="sf-item">
        <div class="sf-num">48</div>
        <div class="sf-lbl">Trek routes</div>
    </div>
    <div class="sf-item">
        <div class="sf-num"><?= number_format($total_bookings) ?></div>
        <div class="sf-lbl">Bookings made</div>
    </div>
    <div class="sf-item">
        <div class="sf-num">4.9★</div>
        <div class="sf-lbl">Average rating</div>
    </div>
</div>

<!-- Featured packages -->
<section class="sec">
    <div class="sec-inner">
        <div class="tag-line">Featured treks</div>
        <h2>Most popular routes</h2>
        <p class="sec-sub">Hand-picked for their stunning scenery, accessibility, and unforgettable experience.</p>

        <?php if (!empty($packages)): ?>
        <div class="trek-cards">
            <?php
            $images = [
                'https://images.unsplash.com/photo-1533130061792-64b345e4a833?w=800&auto=format&fit=crop&q=70',
                'https://images.unsplash.com/photo-1464822759023-fed622ff2c3b?w=800&auto=format&fit=crop&q=70',
                'https://images.unsplash.com/photo-1486870591958-9b9d0d1dda99?w=800&auto=format&fit=crop&q=70',
            ];
            foreach ($packages as $i => $pkg):
            ?>
            <div class="tk" onclick="location.href='<?= isLoggedIn() ? 'booking.php?package_id='.$pkg['id'] : 'login.php' ?>'">
                <div class="tk-img" style="background-image:url('<?= $pkg['image_url'] ?? $images[$i % 3] ?>');"></div>
                <div class="tk-fade"></div>
                <div class="tk-body">
                    <span class="tk-diff <?= $pkg['difficulty'] ?>"><?= ucfirst($pkg['difficulty']) ?></span>
                    <h3><?= sanitize($pkg['name']) ?></h3>
                    <div class="tk-meta">
                        <span><i class="ti ti-calendar"></i> <?= $pkg['duration_days'] ?> days</span>
                        <?php if (!empty($pkg['max_altitude'])): ?>
                        <span><i class="ti ti-mountain"></i> <?= number_format($pkg['max_altitude']) ?>m</span>
                        <?php endif; ?>
                    </div>
                    <div class="tk-price">$<?= number_format($pkg['price']) ?> per person</div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
        <?php endif; ?>

        <div style="text-align:center;margin-top:32px;">
            <a href="packages.php" class="btn-primary">
                View all packages <i class="ti ti-arrow-right" style="font-size:14px;vertical-align:-1px;margin-left:4px;"></i>
            </a>
        </div>
    </div>
</section>

<!-- Why us -->
<section class="why-sec" id="why">
    <div class="why-inner">
        <div class="tag-line" style="color:#f4a45a;">Why choose us</div>
        <h2 style="color:#fff;">Built for real adventurers</h2>
        <p class="sec-sub">Everything we do is designed to make your trek safer, smoother, and more memorable.</p>

        <div class="why-grid">
            <div class="why-card">
                <div class="wc-num">01</div>
                <div class="wc-icon"><i class="ti ti-shield-check"></i></div>
                <div class="wc-title">Safety first</div>
                <div class="wc-desc">All guides are certified, routes are regularly assessed, and we carry full emergency equipment on every trek.</div>
            </div>
            <div class="why-card">
                <div class="wc-num">02</div>
                <div class="wc-icon"><i class="ti ti-users"></i></div>
                <div class="wc-title">Expert local guides</div>
                <div class="wc-desc">Our guides are born and raised in Nepal. They know every trail, weather pattern, and hidden gem.</div>
            </div>
            <div class="why-card">
                <div class="wc-num">03</div>
                <div class="wc-icon"><i class="ti ti-calendar-check"></i></div>
                <div class="wc-title">Flexible bookings</div>
                <div class="wc-desc">Free cancellation up to 48 hours before departure. Plans change — we get it.</div>
            </div>
            <div class="why-card">
                <div class="wc-num">04</div>
                <div class="wc-icon"><i class="ti ti-headset"></i></div>
                <div class="wc-title">24/7 support</div>
                <div class="wc-desc">Questions before, during, or after your trek? Our team is always reachable.</div>
            </div>
            <div class="why-card">
                <div class="wc-num">05</div>
                <div class="wc-icon"><i class="ti ti-coin"></i></div>
                <div class="wc-title">Best price guarantee</div>
                <div class="wc-desc">Find the same trek cheaper elsewhere and we'll match it — no questions asked.</div>
            </div>
            <div class="why-card">
                <div class="wc-num">06</div>
                <div class="wc-icon"><i class="ti ti-leaf"></i></div>
                <div class="wc-title">Eco-responsible</div>
                <div class="wc-desc">We pack out what we pack in and donate 2% of every booking to Himalayan conservation.</div>
            </div>
        </div>
    </div>
</section>

<!-- CTA -->
<section class="cta-sec">
    <h2>Ready for your next adventure?</h2>
    <p>Join thousands of trekkers who've discovered Nepal with us.</p>
    <a href="<?= isLoggedIn() ? 'packages.php' : 'register.php' ?>" class="btn-dark">
        <?= isLoggedIn() ? 'Browse packages' : 'Create a free account' ?>
        <i class="ti ti-arrow-right" style="font-size:15px;vertical-align:-2px;margin-left:6px;"></i>
    </a>
</section>

<!-- Footer -->
<footer>
    <div class="foot-inner">
        <div class="foot-top">
            <div>
                <div class="foot-logo">Nepal<span>Travels</span></div>
                <p class="foot-desc">Himalayan trek specialists since 2012. Connecting adventurers with Nepal's most breathtaking routes.</p>
            </div>
            <div class="foot-col">
                <h4>Explore</h4>
                <ul>
                    <li><a href="packages.php">All packages</a></li>
                    <li><a href="packages.php?difficulty=easy">Easy treks</a></li>
                    <li><a href="packages.php?difficulty=moderate">Moderate treks</a></li>
                    <li><a href="packages.php?difficulty=hard">Hard treks</a></li>
                </ul>
            </div>
            <div class="foot-col">
                <h4>Contact</h4>
                <div class="contact-row"><i class="ti ti-mail"></i> info@nepaltravels.com</div>
                <div class="contact-row"><i class="ti ti-phone"></i> +977 1 234 5678</div>
                <div class="contact-row"><i class="ti ti-map-pin"></i> Thamel, Kathmandu</div>
            </div>
        </div>
        <div class="foot-bottom">
            <span class="foot-copy">&copy; <?= date('Y') ?> NepalTravels. All rights reserved.</span>
            <span class="foot-copy">Made with love in Kathmandu 🏔️</span>
        </div>
    </div>
</footer>

<script src="script.js"></script>
</body>
</html>
