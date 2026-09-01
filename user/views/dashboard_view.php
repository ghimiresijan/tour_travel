<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>My Dashboard — NepalTravels</title>
<meta name="description" content="Manage your Nepal travel bookings, explore packages, and track your adventure journey on NepalTravels.">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@tabler/icons-webfont@latest/dist/tabler-icons.min.css">
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">
<link rel="stylesheet" href="../assets/css/user-dashboard.css">
</head>
<body>

<!-- ═══════════════════════════════════════════
     NAVBAR
═══════════════════════════════════════════ -->
<nav class="navbar">
    <div class="nav-logo">Nepal<span>Travels</span></div>
    <ul class="nav-links">
        <li><a href="../index.php">Home</a></li>
        <li><a href="../packages/trek_list.php">Packages</a></li>
        <li><a href="dashboard.php" class="active">My Dashboard</a></li>
    </ul>
    <div class="nav-right">
        <?php if (function_exists('isAdmin') && isAdmin()): ?>
        <a href="../admin/admin_dashboard.php" class="btn-admin-shortcut" title="Open administration"><i class="ti ti-settings"></i><span>Admin</span></a>
        <?php endif; ?>
        
        <div class="user-pill">
            <div class="user-avatar"><?= strtoupper(substr($user_name, 0, 1)) ?></div>
            <span class="user-pill-name"><?= htmlspecialchars($first_name) ?></span>
        </div>
        <a href="../auth/logout.php" class="btn-signout">
            <i class="ti ti-logout"></i> Sign out
        </a>
    </div>
</nav>

<!-- ═══════════════════════════════════════════
     MAIN CONTENT
═══════════════════════════════════════════ -->
<div class="main-wrap">
<?php $wishlistIds = array_map('intval', array_column($wishlist ?? [], 'id')); ?>

    <?php if (!empty($flash_success)): ?>
    <div class="dash-flash dash-flash-success" role="status">
        <i class="ti ti-circle-check"></i> <?= htmlspecialchars($flash_success) ?>
    </div>
    <?php endif; ?>
    <?php if (!empty($flash_error)): ?>
    <div class="dash-flash dash-flash-error" role="alert">
        <i class="ti ti-alert-circle"></i> <?= htmlspecialchars($flash_error) ?>
    </div>
    <?php endif; ?>

    <!-- ── 1. HERO SECTION ──────────────────── -->
    <div class="hero-section">
        <div class="hero-left">
            <div class="hero-badge">
                <i class="ti ti-mountain"></i>
                NepalTravels · Your Adventure Hub
            </div>
            <h1 class="hero-title">
                <?php if ($total_bookings === 0): ?>
                    Discover Your<br>
                    <span class="highlight">Next Adventure</span> 🏔️
                <?php else: ?>
                    Welcome back,<br>
                    <span class="highlight"><?= htmlspecialchars($first_name) ?>!</span> 👋
                <?php endif; ?>
            </h1>
            <p class="hero-subtitle">
                <?php if ($total_bookings === 0): ?>
                    Nepal is calling — from the heights of Everest to the jungles of Chitwan.
                    Your next unforgettable journey starts here.
                <?php else: ?>
                    You have <strong style="color:#fbbf24"><?= $total_bookings ?> booking<?= $total_bookings > 1 ? 's' : '' ?></strong>
                    on your travel log. Keep exploring Nepal's wonders.
                <?php endif; ?>
            </p>
            <div class="hero-btns">
                <a href="../packages/trek_list.php" class="btn-hero-primary">
                    <i class="ti ti-compass"></i> Explore Packages
                </a>
                <a href="../packages/trek_list.php" class="btn-hero-secondary">
                    <i class="ti ti-map-2"></i> Plan a Trip
                </a>
            </div>
        </div>
        <div class="hero-illustration">
            <div class="hero-stats-mini">
                <div class="hero-stat-chip">
                    <i class="ti ti-package"></i>
                    <div>
                        <div class="hero-stat-chip-num">4+</div>
                        <div class="hero-stat-chip-label">Packages</div>
                    </div>
                </div>
                <div class="hero-stat-chip">
                    <i class="ti ti-users"></i>
                    <div>
                        <div class="hero-stat-chip-num">500+</div>
                        <div class="hero-stat-chip-label">Travelers</div>
                    </div>
                </div>
                <div class="hero-stat-chip">
                    <i class="ti ti-star"></i>
                    <div>
                        <div class="hero-stat-chip-num">4.9★</div>
                        <div class="hero-stat-chip-label">Avg Rating</div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- ── NEW: QUICK ACTIONS BAR ───────────── -->
    <div class="quick-actions-bar">
        <a href="../packages/trek_list.php" class="qa-btn qa-brand" id="qa-book">
            <div class="qa-icon-wrap"><i class="ti ti-bolt"></i></div>
            <div class="qa-btn-label">Book a Trip</div>
            <div class="qa-btn-sub">Explore & reserve</div>
        </a>
        <a href="#my-bookings" class="qa-btn qa-green" id="qa-bookings">
            <div class="qa-icon-wrap"><i class="ti ti-calendar-event"></i></div>
            <div class="qa-btn-label">My Bookings</div>
            <div class="qa-btn-sub"><?= $total_bookings ?> total</div>
        </a>
        <a href="../packages/trek_list.php" class="qa-btn qa-amber" id="qa-explore">
            <div class="qa-icon-wrap"><i class="ti ti-compass"></i></div>
            <div class="qa-btn-label">Explore</div>
            <div class="qa-btn-sub">All packages</div>
        </a>
        <a href="../index.php#contact" class="qa-btn qa-purple" id="qa-support">
            <div class="qa-icon-wrap"><i class="ti ti-headset"></i></div>
            <div class="qa-btn-label">Support</div>
            <div class="qa-btn-sub">Get help</div>
        </a>
    </div>

    <!-- ── 2. ENHANCED STAT CARDS ───────────── -->
    <div class="stats-row">
        <div class="stat-card s-blue">
            <div class="stat-top">
                <div class="stat-icon-box"><i class="ti ti-calendar-event"></i></div>
            </div>
            <div class="stat-num"><?= $total_bookings ?></div>
            <div class="stat-label">Total Bookings</div>
            <div class="stat-desc">All trips booked</div>
        </div>
        <div class="stat-card s-green">
            <div class="stat-top">
                <div class="stat-icon-box"><i class="ti ti-circle-check"></i></div>
            </div>
            <div class="stat-num"><?= $confirmed ?></div>
            <div class="stat-label">Confirmed Trips</div>
            <div class="stat-desc">Ready to adventure</div>
        </div>
        <div class="stat-card s-amber">
            <div class="stat-top">
                <div class="stat-icon-box"><i class="ti ti-clock"></i></div>
            </div>
            <div class="stat-num"><?= $pending ?></div>
            <div class="stat-label">Pending Approvals</div>
            <div class="stat-desc">Awaiting confirmation</div>
        </div>
        <div class="stat-card s-purple">
            <div class="stat-top">
                <div class="stat-icon-box"><i class="ti ti-currency-rupee"></i></div>
            </div>
            <div class="stat-num"><?= formatPrice($total_spent) ?></div>
            <div class="stat-label">Total Spent</div>
            <div class="stat-desc">Confirmed payments</div>
        </div>
        <div class="stat-card s-teal">
            <div class="stat-top">
                <div class="stat-icon-box"><i class="ti ti-sun"></i></div>
            </div>
            <div class="stat-num"><?= $days_adventured ?></div>
            <div class="stat-label">Days Adventured</div>
            <div class="stat-desc">Total trip duration</div>
        </div>
        <div class="stat-card s-rose">
            <div class="stat-top">
                <div class="stat-icon-box"><i class="ti ti-map-pin"></i></div>
            </div>
            <div class="stat-num"><?= $locations_visited ?></div>
            <div class="stat-label">Locations Visited</div>
            <div class="stat-desc">Unique destinations</div>
        </div>
    </div>

    <!-- ── NEW: TRAVEL TIER / JOURNEY TRACKER ── -->
    <div class="section-head">
        <div>
            <h2>🎖️ Your Traveler Tier</h2>
            <p>Earn higher ranks by completing more adventures</p>
        </div>
    </div>
    <div class="tier-card" style="margin-bottom:28px;">
        <div class="tier-badge-wrap">
            <div class="tier-badge" style="border-color:<?= $tier_color ?>;background:<?= $tier_color ?>18;">
                <?= $tier_icon ?>
            </div>
            <div class="tier-badge-name" style="color:<?= $tier_color ?>"><?= $tier ?></div>
        </div>
        <div class="tier-divider"></div>
        <div class="tier-info">
            <div class="tier-title"><?= $tier_icon ?> <?= $tier ?> Traveler</div>
            <div class="tier-subtitle">
                <?php if ($tier === 'Newcomer'): ?>
                    Welcome aboard! Make your first confirmed booking to become an Explorer.
                <?php elseif ($tier === 'Explorer'): ?>
                    Great start! You've completed <?= $confirmed ?> trip<?= $confirmed > 1 ? 's' : '' ?>. Reach 5 to become an Adventurer.
                <?php elseif ($tier === 'Adventurer'): ?>
                    You're on fire! <?= $confirmed ?> trips completed. Reach 10 to become a Legend.
                <?php else: ?>
                    🏆 You're a Legend! You've completed <?= $confirmed ?> epic adventures in Nepal.
                <?php endif; ?>
            </div>
            <?php if ($tier_next): ?>
            <div class="tier-progress-wrap">
                <div class="tier-progress-label">
                    <span><?= $confirmed ?> trips completed</span>
                    <span><?= $tier_next ?> needed for next tier</span>
                </div>
                <div class="tier-bar">
                    <div class="tier-bar-fill" style="width:<?= $tier_progress ?>%;background:linear-gradient(90deg,<?= $tier_color ?>,<?= $tier_color ?>aa);"></div>
                </div>
            </div>
            <?php endif; ?>
        </div>
        <div class="tier-milestones">
            <div class="tier-milestone <?= $tier === 'Newcomer' || $confirmed >= 0 ? '' : '' ?>">
                <div class="tm-icon">🌱</div>
                <div class="tm-label">Newcomer</div>
                <div class="tm-req">0 trips</div>
            </div>
            <div class="tier-milestone <?= $confirmed >= 1 ? 'active' : '' ?>">
                <div class="tm-icon">🧭</div>
                <div class="tm-label">Explorer</div>
                <div class="tm-req">1 trip</div>
            </div>
            <div class="tier-milestone <?= $confirmed >= 5 ? 'active' : '' ?>">
                <div class="tm-icon">⛰️</div>
                <div class="tm-label">Adventurer</div>
                <div class="tm-req">5 trips</div>
            </div>
            <div class="tier-milestone <?= $confirmed >= 10 ? 'active' : '' ?>">
                <div class="tm-icon">🏆</div>
                <div class="tm-label">Legend</div>
                <div class="tm-req">10 trips</div>
            </div>
        </div>
    </div>

    <!-- ── 3. RECOMMENDED PACKAGES ──────────── -->
    <?php if (!empty($packages)): ?>
    <div class="section-head">
        <div>
            <h2>🧭 Recommended Packages</h2>
            <p>Handpicked Nepal adventures for you</p>
        </div>
        <a href="../packages/trek_list.php" class="section-link">
            View all <i class="ti ti-arrow-right"></i>
        </a>
    </div>
    <div class="packages-grid">
        <?php foreach ($packages as $pkg): ?>
        <div class="pkg-card">
            <div class="pkg-img-wrap">
                <?php $packageImage = getPackageImageUrl($pkg['name'] ?? '', $pkg['image_url'] ?? ''); ?>
                <img src="<?= htmlspecialchars($packageImage, ENT_QUOTES, 'UTF-8') ?>"
                     alt="<?= htmlspecialchars($pkg['name'] ?? '', ENT_QUOTES, 'UTF-8') ?>"
                     loading="lazy"
                     onerror="this.onerror=null;this.src='../assets/img/packages/everest-base-camp.webp';">
                <div class="pkg-img-gradient"></div>
                <span class="pkg-diff-badge <?= $pkg['difficulty'] ?>"><?= ucfirst($pkg['difficulty']) ?></span>
                <form method="POST" action="wishlist.php" class="wishlist-form">
                    <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($_SESSION['csrf_token'], ENT_QUOTES, 'UTF-8') ?>">
                    <input type="hidden" name="package_id" value="<?= (int) $pkg['id'] ?>">
                    <input type="hidden" name="action" value="toggle">
                    <button class="wishlist-btn <?= in_array((int) $pkg['id'], $wishlistIds, true) ? 'wishlisted' : '' ?>" type="submit" title="<?= in_array((int) $pkg['id'], $wishlistIds, true) ? 'Remove from wishlist' : 'Save to wishlist' ?>" aria-label="<?= in_array((int) $pkg['id'], $wishlistIds, true) ? 'Remove from wishlist' : 'Save to wishlist' ?>">
                        <i class="ti <?= in_array((int) $pkg['id'], $wishlistIds, true) ? 'ti-heart-filled' : 'ti-heart' ?>"></i>
                    </button>
                </form>
            </div>
            <div class="pkg-card-body">
                <?php if (!empty($pkg['location'])): ?>
                <div class="pkg-location">
                    <i class="ti ti-map-pin"></i>
                    <?= htmlspecialchars($pkg['location']) ?>
                </div>
                <?php endif; ?>
                <div class="pkg-name"><?= htmlspecialchars($pkg['name']) ?></div>
                <div class="pkg-meta-row">
                    <div class="pkg-meta-item"><i class="ti ti-calendar"></i><?= $pkg['duration_days'] ?> days</div>
                    <?php if ($pkg['max_altitude']): ?>
                    <div class="pkg-meta-item"><i class="ti ti-arrow-up"></i><?= number_format($pkg['max_altitude']) ?>m</div>
                    <?php endif; ?>
                </div>
                <div class="pkg-price-row">
                    <div>
                        <div class="pkg-price"><?= formatPrice($pkg['price']) ?> <span>/ person</span></div>
                    </div>
                    <div class="pkg-actions">
                        <a href="../packages/trek_detail.php?id=<?= $pkg['id'] ?>" class="btn-view-pkg">
                            <i class="ti ti-eye"></i> Details
                        </a>
                        <a href="../booking/booking.php?package_id=<?= $pkg['id'] ?>" class="btn-book-pkg">
                            <i class="ti ti-bolt"></i> Book
                        </a>
                    </div>
                </div>
            </div>
        </div>
        <?php endforeach; ?>
    </div>
    <?php endif; ?>

    <!-- ── 4. UPCOMING TRIP ──────────────────── -->
    <?php if ($upcoming): ?>
    <?php
    $tripDate = new DateTime($upcoming['travel_date']);
    $now      = new DateTime();
    $diff     = $now->diff($tripDate);
    $daysLeft = (int)$diff->days;
    ?>
    <div class="section-head">
        <div>
            <h2>📅 Your Next Trip</h2>
            <p>Coming up soon — get ready!</p>
        </div>
    </div>
    <div class="upcoming-banner" style="margin-bottom:28px;">
        <div class="upcoming-left">
            <div class="upcoming-eyebrow">
                <i class="ti ti-plane-departure"></i> Upcoming Adventure
            </div>
            <div class="upcoming-title"><?= htmlspecialchars($upcoming['package_name']) ?></div>
            <div class="upcoming-meta">
                <?php if (!empty($upcoming['location'])): ?>
                <span><i class="ti ti-map-pin"></i> <?= htmlspecialchars($upcoming['location']) ?></span>
                <?php endif; ?>
                <span><i class="ti ti-calendar"></i> <?= date('F j, Y', strtotime($upcoming['travel_date'])) ?></span>
                <span><i class="ti ti-users"></i> <?= $upcoming['travelers'] ?> traveler<?= $upcoming['travelers'] > 1 ? 's' : '' ?></span>
            </div>
            <span class="status-badge <?= $upcoming['status'] ?>">
                <?= $upcoming['status'] === 'confirmed' ? '✅' : ($upcoming['status'] === 'pending' ? '⏳' : '❌') ?>
                <?= ucfirst($upcoming['status']) ?>
            </span>
        </div>
        <?php if ($daysLeft >= 0): ?>
        <div class="countdown" id="countdown">
            <div class="cd-unit"><div class="cd-num" id="cd-days"><?= $daysLeft ?></div><div class="cd-label">Days</div></div>
            <div class="cd-unit"><div class="cd-num" id="cd-hours">--</div><div class="cd-label">Hours</div></div>
            <div class="cd-unit"><div class="cd-num" id="cd-mins">--</div><div class="cd-label">Mins</div></div>
            <div class="cd-unit"><div class="cd-num" id="cd-secs">--</div><div class="cd-label">Secs</div></div>
        </div>
        <?php endif; ?>
    </div>
    <?php endif; ?>

    <!-- ── 5. MY BOOKINGS + NOTIFICATIONS ───── -->
    <div class="section-head" id="my-bookings">
        <div>
            <h2>📂 My Bookings</h2>
            <p><?= $total_bookings ?> booking<?= $total_bookings != 1 ? 's' : '' ?> total</p>
        </div>
    </div>
    <div class="bottom-grid">

        <!-- Bookings Table -->
        <div class="bookings-card">
            <div class="card-header">
                <div>
                    <div class="card-title">Recent Trips</div>
                    <div class="card-sub">Your adventure history</div>
                </div>
                <?php if (!empty($bookings)): ?>
                <div class="table-search">
                    <i class="ti ti-search"></i>
                    <input type="text" id="bookingSearch" placeholder="Search bookings...">
                </div>
                <?php endif; ?>
            </div>
            <?php if (empty($bookings)): ?>
            <div class="empty-bookings">
                <div class="empty-icon-wrap">🏔️</div>
                <h3>No adventures yet!</h3>
                <p>You haven't booked any trips yet.<br>
                   Nepal's mountains are waiting for you.</p>
                <a href="../packages/trek_list.php" class="btn-explore">
                    <i class="ti ti-compass"></i> Browse Packages
                </a>
            </div>
            <?php else: ?>
            <div style="overflow-x:auto;">
                <table class="bookings-table">
                    <thead>
                        <tr>
                            <th>#ID</th>
                            <th>Package</th>
                            <th>Travel Date</th>
                            <th>Status</th>
                            <th>Payment</th>
                            <th>Total</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody id="bookingsTableBody">
                    <?php foreach ($bookings as $b): ?>
                    <tr>
                        <td><span class="booking-id">#<?= $b['id'] ?></span></td>
                        <td>
                            <div class="pkg-name-cell"><?= htmlspecialchars($b['package_name']) ?></div>
                            <div class="pkg-loc-cell"><?= $b['duration_days'] ?> days &middot; <?= ucfirst($b['difficulty']) ?></div>
                        </td>
                        <td style="font-size:13px;color:var(--text-muted);">
                            <div><?= date('M j, Y', strtotime($b['travel_date'])) ?></div>
                            <div style="font-size:11px;color:var(--text-light);"><?= $b['travelers'] ?> pax</div>
                        </td>
                        <td>
                            <span class="chip <?= $b['status'] ?>">
                                <?= ucfirst($b['status']) ?>
                            </span>
                        </td>
                        <td>
                            <span class="chip <?= $b['payment_status'] ?>">
                                <?= ucfirst($b['payment_status']) ?>
                            </span>
                        </td>
                        <td style="font-weight:800;font-size:14px;"><?= formatPrice($b['total_price']) ?></td>
                        <td style="display:flex;gap:6px;align-items:center;flex-wrap:wrap;">
                            <a href="../booking/booking.php?package_id=<?= $b['package_id'] ?>" class="btn-tbl">
                                <i class="ti ti-eye"></i> View
                            </a>
                            <?php if ($b['payment_status'] === 'pending' && $b['status'] !== 'cancelled'): ?>
                            <a href="../booking/pay.php?booking_id=<?= $b['id'] ?>" class="btn-book-again" style="background:#f4a45a;color:#1a202c;border:none;">
                                <i class="ti ti-credit-card"></i> Pay Now
                            </a>
                            <?php endif; ?>
                            <?php if ($b['status'] !== 'cancelled'): ?>
                            <a href="../booking/booking.php?package_id=<?= $b['package_id'] ?>" class="btn-book-again">
                                <i class="ti ti-refresh"></i> Book Again
                            </a>
                            <?php endif; ?>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
            <?php endif; ?>
        </div>

        <!-- Saved routes companion card -->
        <div>
            <!-- Wishlist card -->
            <div class="notif-card" id="wishlist" style="margin-top:16px;">
                <div class="card-header">
                    <div>
                        <div class="card-title"><i class="ti ti-heart"></i> Saved routes</div>
                        <div class="card-sub">Your shortlist, saved to this account</div>
                    </div>
                </div>
                <div class="wishlist-server-list" style="padding:16px;">
                    <?php if (empty($wishlist)): ?>
                    <p class="wishlist-empty"><i class="ti ti-heart"></i> Save a route from the cards above and it will stay here on your next visit.</p>
                    <?php else: ?>
                    <?php foreach ($wishlist as $savedPackage): ?>
                    <div class="wishlist-row">
                        <img src="<?= htmlspecialchars(getPackageImageUrl($savedPackage['name'] ?? '', $savedPackage['image_url'] ?? ''), ENT_QUOTES, 'UTF-8') ?>" alt="<?= htmlspecialchars($savedPackage['name'] ?? 'Saved route', ENT_QUOTES, 'UTF-8') ?>" onerror="this.onerror=null;this.src='../assets/img/packages/everest-base-camp.webp';">
                        <div class="wishlist-copy"><strong><?= htmlspecialchars($savedPackage['name'] ?? 'Saved route') ?></strong><span><?= formatPrice($savedPackage['price'] ?? 0) ?> · <?= (int) ($savedPackage['duration_days'] ?? 0) ?> days</span></div>
                        <a href="../booking/booking.php?package_id=<?= (int) $savedPackage['id'] ?>" class="wishlist-book">Book</a>
                        <form method="POST" action="wishlist.php"><input type="hidden" name="csrf_token" value="<?= htmlspecialchars($_SESSION['csrf_token'], ENT_QUOTES, 'UTF-8') ?>"><input type="hidden" name="package_id" value="<?= (int) $savedPackage['id'] ?>"><input type="hidden" name="action" value="remove"><button type="submit" class="wishlist-remove" aria-label="Remove <?= htmlspecialchars($savedPackage['name'] ?? 'route', ENT_QUOTES, 'UTF-8') ?> from saved routes"><i class="ti ti-x"></i></button></form>
                    </div>
                    <?php endforeach; ?>
                    <?php endif; ?>
                </div>
            </div>
        </div>

    </div><!-- /bottom-grid -->

</div><!-- /main-wrap -->

<script>
/* ── Countdown Timer ────────────────────────── */
<?php if ($upcoming && (new DateTime($upcoming['travel_date'])) >= new DateTime()): ?>
(function() {
    const target = new Date('<?= $upcoming['travel_date'] ?>T00:00:00');
    function tick() {
        const now  = new Date();
        const diff = target - now;
        if (diff <= 0) return;
        const d = Math.floor(diff / 86400000);
        const h = Math.floor((diff % 86400000) / 3600000);
        const m = Math.floor((diff % 3600000) / 60000);
        const s = Math.floor((diff % 60000) / 1000);
        document.getElementById('cd-days').textContent  = String(d).padStart(2,'0');
        document.getElementById('cd-hours').textContent = String(h).padStart(2,'0');
        document.getElementById('cd-mins').textContent  = String(m).padStart(2,'0');
        document.getElementById('cd-secs').textContent  = String(s).padStart(2,'0');
    }
    tick(); setInterval(tick, 1000);
})();
<?php endif; ?>



/* ── Tier bar animation on scroll ─────────── */
const tierBar = document.querySelector('.tier-bar-fill');
if (tierBar) {
    const targetW = tierBar.style.width;
    tierBar.style.width = '0%';
    const obs = new IntersectionObserver(entries => {
        if (entries[0].isIntersecting) {
            tierBar.style.width = targetW;
            obs.disconnect();
        }
    }, { threshold: 0.3 });
    obs.observe(tierBar);
}

/* ── Live Search Filter ───────────────────────────── */
const searchInput = document.getElementById('bookingSearch');
if (searchInput) {
    searchInput.addEventListener('input', function(e) {
        const term = e.target.value.toLowerCase();
        const rows = document.querySelectorAll('#bookingsTableBody tr');
        rows.forEach(row => {
            const text = row.innerText.toLowerCase();
            row.style.display = text.includes(term) ? '' : 'none';
        });
    });
}

/* ── Animated Stat Counters ────────────────────────── */
function animateCounters() {
    const counters = document.querySelectorAll('.stat-num');
    counters.forEach(counter => {
        let text = counter.innerText;
        let isCurrency = text.startsWith('$') || text.startsWith('Rs.');
        let prefix = text.startsWith('$') ? '$' : (text.startsWith('Rs.') ? 'Rs. ' : '');
        let rawVal = text.replace(/[^0-9.]/g, '');
        if (!rawVal) return;
        
        let target = parseFloat(rawVal);
        let startTimestamp = null;
        let duration = 1500;
        
        const step = (timestamp) => {
            if (!startTimestamp) startTimestamp = timestamp;
            const progress = Math.min((timestamp - startTimestamp) / duration, 1);
            let current = Math.floor(progress * target);
            
            if (isCurrency) {
                counter.innerText = prefix + current.toLocaleString();
            } else {
                counter.innerText = current.toLocaleString();
            }
            
            if (progress < 1) {
                window.requestAnimationFrame(step);
            } else {
                counter.innerText = text;
            }
        };
        window.requestAnimationFrame(step);
    });
}
document.addEventListener('DOMContentLoaded', animateCounters);

</script>
</body>
</html>

