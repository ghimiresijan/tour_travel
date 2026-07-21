<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>My Dashboard — NepalTravels</title>
<meta name="description" content="Manage your Nepal travel bookings, explore packages, and track your adventure journey on NepalTravels.">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@tabler/icons-webfont@latest/dist/tabler-icons.min.css">
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">
<link rel="stylesheet" href="../assets/css/user_dashboard.css">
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
        <button class="notif-btn" title="Notifications">
            <i class="ti ti-bell"></i>
            <?php if ($total_bookings > 0): ?><span class="notif-dot"></span><?php endif; ?>
        </button>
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
                <?php if ($pkg['image_url']): ?>
                <img src="<?= htmlspecialchars($pkg['image_url']) ?>"
                     alt="<?= htmlspecialchars($pkg['name']) ?>"
                     loading="lazy">
                <?php else: ?>
                <div style="height:100%;background:linear-gradient(135deg,#1B3A6B,#6366f1);display:flex;align-items:center;justify-content:center;">
                    <i class="ti ti-mountain" style="font-size:52px;color:rgba(255,255,255,0.3)"></i>
                </div>
                <?php endif; ?>
                <div class="pkg-img-gradient"></div>
                <span class="pkg-diff-badge <?= $pkg['difficulty'] ?>"><?= ucfirst($pkg['difficulty']) ?></span>
                <button class="wishlist-btn" data-id="<?= $pkg['id'] ?>" onclick="toggleWishlist(this, <?= $pkg['id'] ?>)" title="Save to wishlist">
                    <i class="ti ti-heart"></i>
                </button>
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

        <!-- Notifications Panel -->
        <div>
            <div class="notif-card">
                <div class="card-header">
                    <div>
                        <div class="card-title">🔔 Notifications</div>
                        <div class="card-sub">Your recent activity</div>
                    </div>
                </div>

                <!-- Promo banner -->
                <div class="promo-banner">
                    <p>🎉 Limited Time Offer</p>
                    <h4>Save 15% on Pokhara Trek!</h4>
                    <a href="../packages/trek_list.php">Grab the Deal →</a>
                </div>

                <?php if (empty($notifs)): ?>
                <div style="padding:24px;text-align:center;color:var(--text-muted);font-size:13px;">
                    <i class="ti ti-bell-off" style="font-size:28px;display:block;margin-bottom:8px;opacity:0.3;"></i>
                    No notifications yet.
                </div>
                <?php else: ?>
                <ul class="notif-list">
                <?php foreach ($notifs as $n): ?>
                <li class="notif-item">
                    <div class="notif-dot <?= $n['status'] ?>">
                        <?php if ($n['status'] === 'confirmed'): ?>
                            <i class="ti ti-circle-check"></i>
                        <?php elseif ($n['status'] === 'cancelled'): ?>
                            <i class="ti ti-circle-x"></i>
                        <?php else: ?>
                            <i class="ti ti-clock"></i>
                        <?php endif; ?>
                    </div>
                    <div>
                        <div class="notif-text">
                            Booking <strong>#<?= $n['id'] ?></strong>
                            (<?= htmlspecialchars($n['package_name']) ?>)
                            is <strong><?= $n['status'] ?></strong>.
                            <?php if ($n['payment_status'] === 'paid'): ?>
                            Payment confirmed ✅
                            <?php elseif ($n['payment_status'] === 'failed'): ?>
                            Payment failed ❌
                            <?php endif; ?>
                        </div>
                        <div class="notif-time"><?= date('M j, g:ia', strtotime($n['created_at'])) ?></div>
                    </div>
                </li>
                <?php endforeach; ?>
                </ul>
                <?php endif; ?>
            </div>

            <!-- Wishlist card -->
            <div class="notif-card" style="margin-top:16px;">
                <div class="card-header">
                    <div>
                        <div class="card-title">❤️ My Wishlist</div>
                        <div class="card-sub">Packages you've saved</div>
                    </div>
                </div>
                <div id="wishlist-container" style="padding:16px;">
                    <p style="font-size:13px;color:var(--text-muted);text-align:center;padding:12px 0;">
                        <i class="ti ti-heart" style="display:block;font-size:26px;margin-bottom:8px;opacity:0.3;"></i>
                        Tap ❤️ on any package to save it here.
                    </p>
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

/* ── Wishlist (localStorage) ────────────────── */
const WL_KEY = 'nt_wishlist';
const packageData = <?= json_encode(array_map(fn($p) => [
    'id'       => $p['id'],
    'name'     => $p['name'],
    'price'    => $p['price'],
    'image'    => $p['image_url'],
    'location' => $p['location'] ?? '',
    'duration' => $p['duration_days'],
], $packages)) ?>;

function getWishlist() {
    try { return JSON.parse(localStorage.getItem(WL_KEY) || '[]'); }
    catch(e) { return []; }
}

function toggleWishlist(btn, id) {
    let wl  = getWishlist();
    const i = wl.indexOf(id);
    if (i > -1) { wl.splice(i, 1); btn.classList.remove('wishlisted'); }
    else         { wl.push(id);     btn.classList.add('wishlisted'); }
    localStorage.setItem(WL_KEY, JSON.stringify(wl));
    renderWishlist();
}

function renderWishlist() {
    const wl  = getWishlist();
    const box = document.getElementById('wishlist-container');
    if (!box) return;
    if (wl.length === 0) {
        box.innerHTML = '<p style="font-size:13px;color:var(--text-muted);text-align:center;padding:12px 0;"><i class="ti ti-heart" style="display:block;font-size:26px;margin-bottom:8px;opacity:0.3;"></i>Tap ❤️ on any package to save it here.</p>';
        return;
    }
    const items = wl.map(id => {
        const p = packageData.find(x => x.id === id);
        if (!p) return '';
        return `<div style="display:flex;align-items:center;gap:10px;padding:8px 0;border-bottom:1px solid #f7f8fa;">
            <div style="width:42px;height:42px;border-radius:8px;overflow:hidden;flex-shrink:0;background:#d4cfc9;">
                ${p.image ? `<img src="${p.image}" style="width:100%;height:100%;object-fit:cover;">` : ''}
            </div>
            <div style="flex:1;min-width:0;">
                <div style="font-size:12px;font-weight:700;color:var(--text);overflow:hidden;text-overflow:ellipsis;white-space:nowrap;">${p.name}</div>
                <div style="font-size:11px;color:var(--text-muted);">Rs. ${Number(p.price).toLocaleString()} · ${p.duration}d</div>
            </div>
            <a href="../booking/booking.php?package_id=${p.id}" style="font-size:11px;font-weight:700;color:var(--brand);white-space:nowrap;">Book</a>
        </div>`;
    }).join('');
    box.innerHTML = `<div style="padding:0 2px;">${items}</div>`;
}

// Init on load
document.addEventListener('DOMContentLoaded', () => {
    const wl = getWishlist();
    document.querySelectorAll('.wishlist-btn').forEach(btn => {
        const id = parseInt(btn.dataset.id);
        if (wl.includes(id)) btn.classList.add('wishlisted');
    });
    renderWishlist();
});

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

