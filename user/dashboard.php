<?php
require_once __DIR__ . '/../config/config.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: ../auth/login.php");
    exit();
}

$user_id   = $_SESSION['user_id'];
$user_name = $_SESSION['user_name'];
$first_name = explode(' ', $user_name)[0];

// User's bookings
$stmt = $pdo->prepare("
    SELECT b.*, p.name AS package_name, p.duration_days, p.price AS pkg_price,
           p.difficulty, p.image_url, p.location,
           COALESCE(b.payment_status, 'pending') AS payment_status
    FROM bookings b
    JOIN packages p ON b.package_id = p.id
    WHERE b.user_id = ?
    ORDER BY b.created_at DESC
");
$stmt->execute([$user_id]);
$bookings = $stmt->fetchAll();

$total_bookings = count($bookings);
$confirmed      = count(array_filter($bookings, fn($b) => $b['status'] === 'confirmed'));
$pending        = count(array_filter($bookings, fn($b) => $b['status'] === 'pending'));
$total_spent    = array_sum(array_column(
    array_filter($bookings, fn($b) => $b['payment_status'] === 'paid'), 'total_price'
));

// NEW: Extra stat computations
$confirmed_bookings = array_filter($bookings, fn($b) => $b['status'] === 'confirmed');
$days_adventured    = array_sum(array_column($confirmed_bookings, 'duration_days'));
$avg_trip_cost      = $confirmed > 0 ? ($total_spent / max($confirmed, 1)) : 0;

// Unique locations visited (confirmed bookings)
$locations_visited = count(array_unique(array_filter(
    array_column(array_values($confirmed_bookings), 'location')
)));

// Travel Tier
if ($confirmed >= 10)       { $tier = 'Legend';      $tier_icon = '🏆'; $tier_color = '#f59e0b'; $tier_next = null;  $tier_progress = 100; }
elseif ($confirmed >= 5)    { $tier = 'Adventurer';  $tier_icon = '⛰️'; $tier_color = '#6366f1'; $tier_next = 10;   $tier_progress = round(($confirmed / 10) * 100); }
elseif ($confirmed >= 1)    { $tier = 'Explorer';    $tier_icon = '🧭'; $tier_color = '#10b981'; $tier_next = 5;    $tier_progress = round(($confirmed / 5) * 100); }
else                        { $tier = 'Newcomer';    $tier_icon = '🌱'; $tier_color = '#3b82f6'; $tier_next = 1;    $tier_progress = 0; }

// Upcoming trip (next future, non-cancelled)
$us = $pdo->prepare("
    SELECT b.*, p.name AS package_name, p.image_url, p.location, p.duration_days,
           COALESCE(b.payment_status,'pending') AS payment_status
    FROM bookings b
    JOIN packages p ON b.package_id = p.id
    WHERE b.user_id = ? AND b.travel_date >= CURDATE() AND b.status != 'cancelled'
    ORDER BY b.travel_date ASC LIMIT 1
");
$us->execute([$user_id]);
$upcoming = $us->fetch();

// Recommended packages
$packages = $pdo->query("SELECT * FROM packages ORDER BY created_at DESC LIMIT 6")->fetchAll();

// Notifications (recent activity)
$ns = $pdo->prepare("
    SELECT b.id, b.status, b.payment_status, b.created_at, b.travel_date, p.name AS package_name
    FROM bookings b JOIN packages p ON b.package_id = p.id
    WHERE b.user_id = ? ORDER BY b.created_at DESC LIMIT 6
");
$ns->execute([$user_id]);
$notifs = $ns->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>My Dashboard — NepalTravels</title>
<meta name="description" content="Manage your Nepal travel bookings, explore packages, and track your adventure journey on NepalTravels.">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@tabler/icons-webfont@latest/dist/tabler-icons.min.css">
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">
<style>
/* ═══════════════════════════════════════════════
   USER DASHBOARD — NepalTravels
   ═══════════════════════════════════════════════ */
*, *::before, *::after { margin:0; padding:0; box-sizing:border-box; }

:root {
    --brand: #1B3A6B;
    --brand-light: #2551a3;
    --accent: #f4a45a;
    --accent2: #e8834a;
    --bg: #f0f4f8;
    --card-bg: #ffffff;
    --border: #e2e8f0;
    --text: #1a202c;
    --text-muted: #718096;
    --text-light: #a0aec0;
    --green: #10b981;
    --amber: #f59e0b;
    --red: #ef4444;
    --radius: 16px;
    --shadow: 0 1px 3px rgba(0,0,0,0.06), 0 8px 24px rgba(0,0,0,0.05);
    --shadow-lg: 0 4px 6px rgba(0,0,0,0.05), 0 20px 40px rgba(0,0,0,0.09);
}

body { font-family: 'Inter', system-ui, sans-serif; background: var(--bg); color: var(--text); -webkit-font-smoothing: antialiased; }
a { text-decoration: none; color: inherit; }
button { cursor: pointer; font-family: inherit; }
img { display: block; max-width: 100%; }

/* ── Navbar ───────────────────────────────────── */
.navbar {
    background: #fff;
    border-bottom: 1px solid var(--border);
    padding: 0 32px;
    height: 62px;
    display: flex;
    align-items: center;
    justify-content: space-between;
    position: sticky;
    top: 0;
    z-index: 100;
    box-shadow: 0 1px 4px rgba(0,0,0,0.04);
}
.nav-logo { font-size: 18px; font-weight: 800; color: var(--brand); letter-spacing: -0.3px; }
.nav-logo span { color: var(--accent); }
.nav-links { display: flex; align-items: center; gap: 4px; list-style: none; }
.nav-links a {
    font-size: 13px; color: var(--text-muted); padding: 6px 12px;
    border-radius: 8px; font-weight: 500; transition: all .15s;
}
.nav-links a:hover { color: var(--text); background: var(--bg); }
.nav-links a.active { color: var(--brand); font-weight: 700; }
.nav-right { display: flex; align-items: center; gap: 10px; }

.notif-btn {
    width: 36px; height: 36px;
    border-radius: 10px;
    border: 1px solid var(--border);
    background: transparent;
    color: var(--text-muted);
    display: flex; align-items: center; justify-content: center;
    font-size: 18px; transition: all .15s; position: relative;
}
.notif-btn:hover { background: var(--bg); color: var(--text); }
.notif-dot {
    position: absolute; top: 7px; right: 8px;
    width: 7px; height: 7px;
    background: var(--red); border-radius: 50%;
    border: 2px solid #fff;
}

.user-pill {
    display: flex; align-items: center; gap: 8px;
    padding: 5px 12px 5px 5px;
    border-radius: 40px;
    border: 1px solid var(--border);
    background: #fff;
    transition: background .15s;
    cursor: pointer;
}
.user-pill:hover { background: var(--bg); }
.user-avatar {
    width: 30px; height: 30px;
    border-radius: 50%;
    background: linear-gradient(135deg, var(--brand), #6366f1);
    display: flex; align-items: center; justify-content: center;
    font-size: 12px; font-weight: 800; color: #fff;
}
.user-pill-name { font-size: 13px; font-weight: 600; color: var(--text); }

.btn-signout {
    background: #1a202c; color: #fff; border: none;
    padding: 7px 15px; border-radius: 8px;
    font-size: 12px; font-weight: 600;
    display: flex; align-items: center; gap: 5px;
    transition: background .15s;
}
.btn-signout:hover { background: #2d3748; }

/* ── Main Layout ──────────────────────────────── */
.main-wrap { max-width: 1180px; margin: 0 auto; padding: 32px 24px 80px; }

/* ═══════════════════════════════════════════════
   HERO SECTION
   ═══════════════════════════════════════════════ */
.hero-section {
    background: linear-gradient(135deg, var(--brand) 0%, #2563eb 50%, #7c3aed 100%);
    border-radius: var(--radius);
    padding: 48px 48px;
    position: relative;
    overflow: hidden;
    margin-bottom: 20px;
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 32px;
}
.hero-section::before {
    content: '';
    position: absolute;
    top: -60px; right: -60px;
    width: 300px; height: 300px;
    background: rgba(255,255,255,0.04);
    border-radius: 50%;
}
.hero-section::after {
    content: '';
    position: absolute;
    bottom: -80px; right: 120px;
    width: 220px; height: 220px;
    background: rgba(255,255,255,0.04);
    border-radius: 50%;
}
.hero-badge {
    display: inline-flex; align-items: center; gap: 6px;
    background: rgba(255,255,255,0.12);
    border: 1px solid rgba(255,255,255,0.2);
    border-radius: 20px;
    padding: 4px 13px;
    font-size: 11px; font-weight: 600;
    color: rgba(255,255,255,0.85);
    letter-spacing: 0.5px;
    margin-bottom: 16px;
}
.hero-title {
    font-size: 34px; font-weight: 900;
    color: #fff; line-height: 1.15;
    letter-spacing: -0.8px; margin-bottom: 12px;
}
.hero-title .highlight { color: #fbbf24; }
.hero-subtitle {
    font-size: 15px; color: rgba(255,255,255,0.7);
    line-height: 1.7; margin-bottom: 28px; max-width: 420px;
}
.hero-btns { display: flex; gap: 12px; flex-wrap: wrap; }
.btn-hero-primary {
    display: inline-flex; align-items: center; gap: 7px;
    background: var(--accent); color: #1a202c;
    font-weight: 800; font-size: 14px;
    padding: 12px 24px; border-radius: 10px; border: none;
    transition: all .2s;
    box-shadow: 0 4px 16px rgba(244,164,90,0.4);
}
.btn-hero-primary:hover { background: #f4b87a; transform: translateY(-1px); box-shadow: 0 6px 20px rgba(244,164,90,0.5); }
.btn-hero-secondary {
    display: inline-flex; align-items: center; gap: 7px;
    background: rgba(255,255,255,0.12); color: #fff;
    font-weight: 600; font-size: 14px;
    padding: 12px 22px; border-radius: 10px;
    border: 1.5px solid rgba(255,255,255,0.25);
    transition: all .2s;
}
.btn-hero-secondary:hover { background: rgba(255,255,255,0.2); }
.hero-illustration { position: relative; z-index: 1; flex-shrink: 0; }
.hero-stats-mini { display: flex; flex-direction: column; gap: 10px; }
.hero-stat-chip {
    background: rgba(255,255,255,0.12);
    border: 1px solid rgba(255,255,255,0.15);
    border-radius: 12px; padding: 12px 18px;
    display: flex; align-items: center; gap: 10px;
    backdrop-filter: blur(8px); min-width: 170px;
}
.hero-stat-chip i { font-size: 20px; color: var(--accent); }
.hero-stat-chip-num { font-size: 20px; font-weight: 800; color: #fff; line-height: 1; }
.hero-stat-chip-label { font-size: 11px; color: rgba(255,255,255,0.6); font-weight: 500; margin-top: 2px; }

/* ═══════════════════════════════════════════════
   NEW: QUICK ACTIONS BAR
   ═══════════════════════════════════════════════ */
.quick-actions-bar {
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    gap: 12px;
    margin-bottom: 24px;
}
.qa-btn {
    display: flex;
    flex-direction: column;
    align-items: center;
    gap: 8px;
    background: var(--card-bg);
    border: 1px solid var(--border);
    border-radius: 14px;
    padding: 18px 12px;
    font-size: 12px;
    font-weight: 700;
    color: var(--text);
    text-decoration: none;
    transition: all .2s;
    box-shadow: var(--shadow);
    position: relative;
    overflow: hidden;
}
.qa-btn::after {
    content: '';
    position: absolute;
    bottom: 0; left: 0; right: 0;
    height: 3px;
    border-radius: 0 0 14px 14px;
    transition: opacity .2s;
    opacity: 0;
}
.qa-btn:hover { transform: translateY(-3px); box-shadow: var(--shadow-lg); }
.qa-btn:hover::after { opacity: 1; }
.qa-btn.qa-brand::after  { background: linear-gradient(90deg, var(--brand), #6366f1); }
.qa-btn.qa-green::after  { background: linear-gradient(90deg, #10b981, #059669); }
.qa-btn.qa-amber::after  { background: linear-gradient(90deg, #f59e0b, #ef4444); }
.qa-btn.qa-purple::after { background: linear-gradient(90deg, #8b5cf6, #ec4899); }
.qa-icon-wrap {
    width: 46px; height: 46px;
    border-radius: 12px;
    display: flex; align-items: center; justify-content: center;
    font-size: 22px;
    transition: transform .2s;
}
.qa-btn:hover .qa-icon-wrap { transform: scale(1.1) rotate(-5deg); }
.qa-brand .qa-icon-wrap  { background: rgba(27,58,107,0.1);   color: var(--brand); }
.qa-green  .qa-icon-wrap { background: rgba(16,185,129,0.1);  color: #10b981; }
.qa-amber  .qa-icon-wrap { background: rgba(245,158,11,0.1);  color: #f59e0b; }
.qa-purple .qa-icon-wrap { background: rgba(139,92,246,0.1);  color: #8b5cf6; }
.qa-btn-label { font-size: 12px; font-weight: 700; color: var(--text); text-align: center; }
.qa-btn-sub   { font-size: 11px; color: var(--text-muted); font-weight: 400; text-align: center; }

/* ═══════════════════════════════════════════════
   STAT CARDS
   ═══════════════════════════════════════════════ */
.stats-row {
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    gap: 16px;
    margin-bottom: 28px;
}
.stat-card {
    background: var(--card-bg);
    border-radius: var(--radius);
    border: 1px solid var(--border);
    box-shadow: var(--shadow);
    padding: 22px 20px;
    position: relative; overflow: hidden;
    transition: transform .2s, box-shadow .2s;
}
.stat-card:hover { transform: translateY(-2px); box-shadow: var(--shadow-lg); }
.stat-card::before {
    content: '';
    position: absolute;
    top: 0; left: 0; right: 0;
    height: 3px;
    border-radius: var(--radius) var(--radius) 0 0;
}
.stat-card.s-blue::before   { background: linear-gradient(90deg, #3b82f6, #6366f1); }
.stat-card.s-green::before  { background: linear-gradient(90deg, #10b981, #059669); }
.stat-card.s-amber::before  { background: linear-gradient(90deg, #f59e0b, #ef4444); }
.stat-card.s-purple::before { background: linear-gradient(90deg, #8b5cf6, #ec4899); }
.stat-card.s-teal::before   { background: linear-gradient(90deg, #06b6d4, #3b82f6); }
.stat-card.s-rose::before   { background: linear-gradient(90deg, #f43f5e, #ec4899); }
.stat-top { display: flex; align-items: center; justify-content: space-between; margin-bottom: 14px; }
.stat-icon-box {
    width: 42px; height: 42px;
    border-radius: 11px;
    display: flex; align-items: center; justify-content: center;
    font-size: 21px;
}
.s-blue   .stat-icon-box { background: rgba(59,130,246,0.1);  color: #3b82f6; }
.s-green  .stat-icon-box { background: rgba(16,185,129,0.1);  color: #10b981; }
.s-amber  .stat-icon-box { background: rgba(245,158,11,0.1);  color: #f59e0b; }
.s-purple .stat-icon-box { background: rgba(139,92,246,0.1);  color: #8b5cf6; }
.s-teal   .stat-icon-box { background: rgba(6,182,212,0.1);   color: #06b6d4; }
.s-rose   .stat-icon-box { background: rgba(244,63,94,0.1);   color: #f43f5e; }
.stat-num { font-size: 30px; font-weight: 900; color: var(--text); letter-spacing: -1px; line-height: 1; }
.stat-label { font-size: 13px; font-weight: 600; color: var(--text); margin-top: 4px; }
.stat-desc  { font-size: 12px; color: var(--text-muted); margin-top: 3px; }

/* ═══════════════════════════════════════════════
   NEW: TRAVEL TIER / JOURNEY TRACKER
   ═══════════════════════════════════════════════ */
.tier-card {
    background: var(--card-bg);
    border-radius: var(--radius);
    border: 1px solid var(--border);
    box-shadow: var(--shadow);
    padding: 24px 28px;
    margin-bottom: 28px;
    display: flex;
    align-items: center;
    gap: 28px;
    flex-wrap: wrap;
}
.tier-badge-wrap {
    display: flex;
    flex-direction: column;
    align-items: center;
    gap: 6px;
    flex-shrink: 0;
}
.tier-badge {
    width: 80px; height: 80px;
    border-radius: 50%;
    display: flex; align-items: center; justify-content: center;
    font-size: 38px;
    border: 3px solid;
    position: relative;
}
.tier-badge-name {
    font-size: 12px; font-weight: 800;
    letter-spacing: 0.5px;
    text-transform: uppercase;
}
.tier-divider { width: 1px; height: 60px; background: var(--border); flex-shrink: 0; }
.tier-info { flex: 1; min-width: 200px; }
.tier-title { font-size: 18px; font-weight: 800; color: var(--text); margin-bottom: 4px; }
.tier-subtitle { font-size: 13px; color: var(--text-muted); margin-bottom: 14px; line-height: 1.5; }
.tier-progress-wrap { }
.tier-progress-label {
    display: flex; justify-content: space-between;
    font-size: 12px; color: var(--text-muted);
    margin-bottom: 6px; font-weight: 500;
}
.tier-bar { height: 8px; background: #f3f4f6; border-radius: 4px; overflow: hidden; }
.tier-bar-fill { height: 100%; border-radius: 4px; transition: width .8s ease; }
.tier-milestones {
    display: flex;
    gap: 16px;
    flex-wrap: wrap;
    margin-left: auto;
    flex-shrink: 0;
}
.tier-milestone {
    display: flex; flex-direction: column; align-items: center; gap: 4px;
    padding: 12px 16px;
    border-radius: 12px;
    border: 1.5px solid var(--border);
    background: #f8fafc;
    min-width: 90px;
    transition: all .2s;
}
.tier-milestone.active {
    border-color: var(--brand);
    background: rgba(27,58,107,0.04);
}
.tm-icon { font-size: 22px; }
.tm-label { font-size: 10px; font-weight: 700; color: var(--text-muted); text-transform: uppercase; letter-spacing: 0.5px; }
.tm-req   { font-size: 11px; color: var(--text-light); font-weight: 500; }

/* ═══════════════════════════════════════════════
   SECTION HEADINGS
   ═══════════════════════════════════════════════ */
.section-head {
    display: flex; align-items: flex-end;
    justify-content: space-between;
    margin-bottom: 18px; gap: 12px;
}
.section-head h2 { font-size: 20px; font-weight: 800; color: var(--text); letter-spacing: -0.4px; }
.section-head p  { font-size: 13px; color: var(--text-muted); margin-top: 3px; }
.section-link {
    font-size: 13px; font-weight: 600; color: var(--brand);
    display: flex; align-items: center; gap: 4px;
    white-space: nowrap; transition: gap .15s;
}
.section-link:hover { gap: 7px; }

/* ═══════════════════════════════════════════════
   PACKAGE CARDS
   ═══════════════════════════════════════════════ */
.packages-grid {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 18px;
    margin-bottom: 32px;
}
.pkg-card {
    background: var(--card-bg);
    border-radius: var(--radius);
    border: 1px solid var(--border);
    box-shadow: var(--shadow);
    overflow: hidden;
    transition: transform .22s, box-shadow .22s;
    position: relative;
}
.pkg-card:hover { transform: translateY(-4px); box-shadow: var(--shadow-lg); }
.pkg-img-wrap { height: 190px; position: relative; overflow: hidden; background: #d4cfc9; }
.pkg-img-wrap img { width: 100%; height: 100%; object-fit: cover; transition: transform .4s ease; }
.pkg-card:hover .pkg-img-wrap img { transform: scale(1.06); }
.pkg-img-gradient {
    position: absolute; inset: 0;
    background: linear-gradient(to top, rgba(0,0,0,0.55) 0%, transparent 50%);
}
.pkg-diff-badge {
    position: absolute; top: 12px; left: 12px;
    font-size: 10px; font-weight: 700; letter-spacing: 0.6px;
    text-transform: uppercase; padding: 4px 11px; border-radius: 20px;
    backdrop-filter: blur(4px);
}
.pkg-diff-badge.easy     { background: rgba(16,185,129,0.85); color: #fff; }
.pkg-diff-badge.moderate { background: rgba(245,158,11,0.9);  color: #fff; }
.pkg-diff-badge.hard     { background: rgba(239,68,68,0.9);   color: #fff; }
.wishlist-btn {
    position: absolute; top: 12px; right: 12px;
    width: 32px; height: 32px; border-radius: 50%;
    background: rgba(255,255,255,0.9); border: none;
    display: flex; align-items: center; justify-content: center;
    font-size: 16px; color: #cbd5e0; cursor: pointer;
    transition: all .2s; backdrop-filter: blur(4px);
}
.wishlist-btn:hover { transform: scale(1.1); }
.wishlist-btn.wishlisted { color: #ef4444; }
.pkg-card-body { padding: 18px 18px 20px; }
.pkg-location {
    display: flex; align-items: center; gap: 5px;
    font-size: 11px; font-weight: 600; color: var(--text-muted);
    text-transform: uppercase; letter-spacing: 0.5px; margin-bottom: 7px;
}
.pkg-location i { font-size: 13px; }
.pkg-name { font-size: 16px; font-weight: 800; color: var(--text); margin-bottom: 10px; line-height: 1.3; letter-spacing: -0.2px; }
.pkg-meta-row { display: flex; align-items: center; gap: 14px; margin-bottom: 14px; }
.pkg-meta-item { display: flex; align-items: center; gap: 5px; font-size: 12px; color: var(--text-muted); font-weight: 500; }
.pkg-meta-item i { font-size: 14px; }
.pkg-price-row {
    display: flex; align-items: center; justify-content: space-between;
    padding-top: 14px; border-top: 1px solid var(--border);
}
.pkg-price { font-size: 22px; font-weight: 900; color: var(--text); letter-spacing: -0.5px; }
.pkg-price span { font-size: 12px; color: var(--text-muted); font-weight: 500; }
.pkg-actions { display: flex; gap: 7px; }
.btn-view-pkg {
    display: inline-flex; align-items: center; gap: 5px;
    padding: 7px 13px; border-radius: 8px;
    font-size: 12px; font-weight: 600;
    border: 1.5px solid var(--border); background: transparent; color: var(--text);
    transition: all .15s;
}
.btn-view-pkg:hover { background: var(--bg); }
.btn-book-pkg {
    display: inline-flex; align-items: center; gap: 5px;
    padding: 7px 14px; border-radius: 8px;
    font-size: 12px; font-weight: 700;
    border: none; background: var(--brand); color: #fff;
    transition: all .15s;
}
.btn-book-pkg:hover { background: var(--brand-light); }

/* ═══════════════════════════════════════════════
   UPCOMING TRIP BANNER
   ═══════════════════════════════════════════════ */
.upcoming-banner {
    background: linear-gradient(135deg, #0f172a 0%, var(--brand) 60%, #1e40af 100%);
    border-radius: var(--radius);
    padding: 28px 32px;
    display: flex; align-items: center; justify-content: space-between;
    gap: 24px; margin-bottom: 28px;
    position: relative; overflow: hidden;
}
.upcoming-banner::before {
    content: '✈️';
    position: absolute; right: 180px; top: 50%;
    transform: translateY(-50%);
    font-size: 80px; opacity: 0.08;
}
.upcoming-left { flex: 1; }
.upcoming-eyebrow {
    font-size: 11px; font-weight: 700; letter-spacing: 1px;
    text-transform: uppercase; color: var(--accent);
    margin-bottom: 8px; display: flex; align-items: center; gap: 6px;
}
.upcoming-title { font-size: 22px; font-weight: 800; color: #fff; letter-spacing: -0.4px; margin-bottom: 6px; }
.upcoming-meta {
    display: flex; align-items: center; gap: 16px;
    font-size: 13px; color: rgba(255,255,255,0.6); margin-bottom: 14px;
}
.upcoming-meta i { font-size: 14px; }
.upcoming-meta span { display: flex; align-items: center; gap: 5px; }
.status-badge {
    display: inline-flex; align-items: center; gap: 5px;
    padding: 4px 12px; border-radius: 20px;
    font-size: 12px; font-weight: 700;
}
.status-badge.pending   { background: rgba(245,158,11,0.15); color: #fbbf24; border: 1px solid rgba(245,158,11,0.25); }
.status-badge.confirmed { background: rgba(16,185,129,0.15); color: #6ee7b7; border: 1px solid rgba(16,185,129,0.25); }
.status-badge.cancelled { background: rgba(239,68,68,0.12);  color: #fca5a5; border: 1px solid rgba(239,68,68,0.2); }
.countdown { display: flex; gap: 12px; align-items: flex-start; flex-shrink: 0; }
.cd-unit {
    text-align: center;
    background: rgba(255,255,255,0.08);
    border: 1px solid rgba(255,255,255,0.1);
    border-radius: 10px; padding: 10px 14px; min-width: 60px;
}
.cd-num { font-size: 24px; font-weight: 900; color: #fff; line-height: 1; font-variant-numeric: tabular-nums; }
.cd-label { font-size: 10px; color: rgba(255,255,255,0.45); text-transform: uppercase; letter-spacing: 0.5px; margin-top: 4px; font-weight: 600; }

/* ═══════════════════════════════════════════════
   TWO-COLUMN LAYOUT (Bookings + Notifications)
   ═══════════════════════════════════════════════ */
.bottom-grid { display: grid; grid-template-columns: 1fr 320px; gap: 20px; align-items: start; }
.bookings-card {
    background: var(--card-bg); border-radius: var(--radius);
    border: 1px solid var(--border); box-shadow: var(--shadow); overflow: hidden;
}
.card-header {
    display: flex; align-items: center; justify-content: space-between;
    padding: 18px 22px; border-bottom: 1px solid var(--border);
    flex-wrap: wrap; gap: 12px;
}
.card-title { font-size: 15px; font-weight: 800; color: var(--text); }
.card-sub   { font-size: 12px; color: var(--text-muted); margin-top: 2px; }

/* Search Input */
.table-search {
    position: relative;
}
.table-search i {
    position: absolute; left: 10px; top: 50%; transform: translateY(-50%);
    color: var(--text-muted); font-size: 14px;
}
.table-search input {
    padding: 7px 12px 7px 30px;
    border-radius: 8px;
    border: 1px solid var(--border);
    font-size: 12px;
    outline: none;
    transition: border-color .2s;
    width: 200px;
}
.table-search input:focus { border-color: var(--brand); }

.bookings-table { width: 100%; border-collapse: collapse; font-size: 13px; }
.bookings-table th {
    text-align: left; padding: 10px 20px;
    font-size: 11px; font-weight: 700; letter-spacing: 0.5px;
    text-transform: uppercase; color: var(--text-light);
    background: #f8fafc; border-bottom: 1px solid var(--border);
}
.bookings-table td { padding: 14px 20px; border-bottom: 1px solid #f7f8fa; vertical-align: middle; }
.bookings-table tbody tr:last-child td { border-bottom: none; }
.bookings-table tbody tr:hover td { background: #fafbfc; }
.booking-id { font-size: 11px; color: var(--text-light); font-family: monospace; }
.pkg-name-cell { font-weight: 700; color: var(--text); }
.pkg-loc-cell  { font-size: 11px; color: var(--text-muted); margin-top: 2px; }
.chip {
    display: inline-flex; align-items: center; gap: 4px;
    padding: 3px 10px; border-radius: 20px;
    font-size: 11px; font-weight: 700;
}
.chip.pending   { background: #fef3c7; color: #92400e; }
.chip.confirmed { background: #d1fae5; color: #065f46; }
.chip.cancelled { background: #fee2e2; color: #991b1b; }
.chip.paid      { background: #d1fae5; color: #065f46; }
.chip.failed    { background: #fee2e2; color: #991b1b; }
.btn-tbl {
    display: inline-flex; align-items: center; gap: 4px;
    padding: 5px 12px; border-radius: 7px;
    font-size: 11px; font-weight: 700;
    border: 1.5px solid var(--border);
    background: transparent; color: var(--text); transition: all .15s;
}
.btn-tbl:hover { background: var(--bg); }

/* NEW: Book Again button */
.btn-book-again {
    display: inline-flex; align-items: center; gap: 4px;
    padding: 5px 11px; border-radius: 7px;
    font-size: 11px; font-weight: 700;
    border: none; background: var(--brand); color: #fff;
    transition: background .15s; text-decoration: none;
    white-space: nowrap;
}
.btn-book-again:hover { background: var(--brand-light); }

.empty-bookings { padding: 52px 24px; text-align: center; }
.empty-icon-wrap {
    width: 72px; height: 72px; border-radius: 50%;
    background: linear-gradient(135deg, rgba(27,58,107,0.08), rgba(99,102,241,0.1));
    display: flex; align-items: center; justify-content: center;
    font-size: 34px; margin: 0 auto 16px;
}
.empty-bookings h3 { font-size: 17px; font-weight: 800; color: var(--text); margin-bottom: 8px; }
.empty-bookings p  { font-size: 13px; color: var(--text-muted); margin-bottom: 22px; line-height: 1.6; }
.btn-explore {
    display: inline-flex; align-items: center; gap: 7px;
    background: var(--brand); color: #fff;
    padding: 11px 22px; border-radius: 10px;
    font-size: 13px; font-weight: 700;
    border: none; transition: background .15s;
}
.btn-explore:hover { background: var(--brand-light); }

/* ── Notifications Panel ── */
.notif-card {
    background: var(--card-bg); border-radius: var(--radius);
    border: 1px solid var(--border); box-shadow: var(--shadow); overflow: hidden;
}
.notif-list { list-style: none; }
.notif-item {
    display: flex; align-items: flex-start; gap: 12px;
    padding: 14px 18px; border-bottom: 1px solid #f7f8fa;
    transition: background .15s;
}
.notif-item:last-child { border-bottom: none; }
.notif-item:hover { background: #f8fafc; }
.notif-dot {
    width: 34px; height: 34px; border-radius: 50%;
    display: flex; align-items: center; justify-content: center;
    font-size: 15px; flex-shrink: 0; margin-top: 1px;
}
.notif-dot.confirmed { background: rgba(16,185,129,0.1);  color: var(--green); }
.notif-dot.pending   { background: rgba(245,158,11,0.1);  color: var(--amber); }
.notif-dot.cancelled { background: rgba(239,68,68,0.1);   color: var(--red); }
.notif-dot.new       { background: rgba(99,102,241,0.1);  color: #6366f1; }
.notif-text  { font-size: 13px; color: var(--text); line-height: 1.4; }
.notif-text strong { font-weight: 700; }
.notif-time  { font-size: 11px; color: var(--text-light); margin-top: 4px; }
.promo-banner {
    margin: 12px 16px;
    background: linear-gradient(135deg, var(--brand), #6366f1);
    border-radius: 12px; padding: 16px; text-align: center;
}
.promo-banner p { font-size: 12px; color: rgba(255,255,255,0.75); margin-bottom: 4px; }
.promo-banner h4 { font-size: 15px; font-weight: 800; color: #fff; margin-bottom: 10px; }
.promo-banner a {
    display: inline-block; background: var(--accent); color: #1a202c;
    font-size: 12px; font-weight: 700; padding: 7px 16px;
    border-radius: 8px; transition: background .15s;
}
.promo-banner a:hover { background: #f4b87a; }

/* ═══════════════════════════════════════════════
   RESPONSIVE
   ═══════════════════════════════════════════════ */
@media (max-width: 1024px) {
    .packages-grid    { grid-template-columns: repeat(2, 1fr); }
    .bottom-grid      { grid-template-columns: 1fr; }
    .stats-row        { grid-template-columns: repeat(3, 1fr); }
    .quick-actions-bar{ grid-template-columns: repeat(2, 1fr); }
}
@media (max-width: 768px) {
    .main-wrap { padding: 20px 16px 60px; }
    .hero-section { padding: 32px 24px; flex-direction: column; }
    .hero-stats-mini { flex-direction: row; }
    .hero-title { font-size: 24px; }
    .packages-grid { grid-template-columns: 1fr; }
    .upcoming-banner { flex-direction: column; gap: 20px; }
    .countdown { flex-direction: row; }
    .navbar { padding: 0 16px; }
    .tier-card { flex-direction: column; align-items: flex-start; }
    .tier-divider { display: none; }
    .stats-row { grid-template-columns: repeat(2, 1fr); }
}
@media (max-width: 480px) {
    .stats-row        { grid-template-columns: 1fr; }
    .hero-btns        { flex-direction: column; }
    .btn-hero-primary, .btn-hero-secondary { justify-content: center; }
    .quick-actions-bar{ grid-template-columns: repeat(2, 1fr); }
    .tier-milestones  { gap: 10px; }
}
</style>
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

