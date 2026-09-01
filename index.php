<?php
require_once __DIR__ . '/config/config.php';

/**
 * NepalTravels homepage
 *
 * This page keeps the existing application hooks used by the original homepage:
 *   - $pdo for package data
 *   - isLoggedIn() / isAdmin() for navigation state
 *   - getImageUrl() / formatPrice() for package presentation
 *
 * If the application bootstrap already provides these values, they are used as-is.
 */

$isLoggedIn = function_exists('isLoggedIn') && isLoggedIn();
$isAdmin = function_exists('isAdmin') && isAdmin();
$packages = [];

if (isset($pdo) && $pdo instanceof PDO) {
    try {
        $packages = $pdo->query('SELECT * FROM packages LIMIT 4')->fetchAll(PDO::FETCH_ASSOC);
    } catch (PDOException $e) {
        error_log('Package fetch failed: ' . $e->getMessage());
    }
}

function nt_escape($value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}

function nt_package_image($packageName, $storedUrl = ''): string
{
    if (function_exists('getPackageImageUrl')) {
        return (string) getPackageImageUrl($packageName, $storedUrl);
    }
    if (function_exists('getImageUrl')) {
        return (string) getImageUrl($storedUrl);
    }

    return (string) $storedUrl;
}

function nt_package_price($value): string
{
    if (function_exists('formatPrice')) {
        return (string) formatPrice($value);
    }

    return '$' . number_format((float) $value, 0);
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>NepalTravels — Find your way to the Himalayas</title>
    <meta name="description" content="Guided treks and tours across Nepal, from Everest Base Camp to the Annapurna Circuit, planned by people who know the trail.">
    <meta name="robots" content="index, follow">
    <link rel="canonical" href="<?= nt_escape(rtrim(SITE_URL, '/')) ?>/">
    <link rel="icon" type="image/webp" href="assets/img/packages/everest-base-camp.webp">
    <meta property="og:title" content="NepalTravels — Find your way to the Himalayas">
    <meta property="og:description" content="Thoughtfully planned treks and tours across Nepal.">
    <meta property="og:image" content="<?= nt_escape(rtrim(SITE_URL, '/')) ?>/assets/img/packages/everest-base-camp.webp">
    <meta property="og:type" content="website">
    <meta property="og:url" content="<?= nt_escape(rtrim(SITE_URL, '/')) ?>/">
    <meta name="twitter:card" content="summary_large_image">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Fraunces:opsz,wght@9..144,400;9..144,500;9..144,600;9..144,700&display=swap" rel="stylesheet">

    <style>
        :root {
            --saffron: #f4a45a;
            --ink: #1a1814;
            --ink-black: #0d0d0d;
            --surface: #f7f6f3;
            --white: #ffffff;
            --muted: #6b6760;
            --line: #e8e3dc;
            --soft-line: #eeeae4;
            --soft-orange: #fff0df;
            --hard-bg: rgba(239, 68, 68, 0.10);
            --hard-text: #b42318;
            --moderate-bg: rgba(245, 158, 11, 0.12);
            --moderate-text: #92400e;
            --easy-bg: rgba(16, 185, 129, 0.10);
            --easy-text: #065f46;
            --radius-lg: 28px;
            --radius-md: 18px;
            --shadow-soft: 0 18px 50px rgba(35, 29, 20, 0.08);
            --shadow-card: 0 12px 28px rgba(35, 29, 20, 0.06);
        }

        * { box-sizing: border-box; }
        html { scroll-behavior: smooth; }
        body {
            margin: 0;
            color: var(--ink);
            background: var(--surface);
            font-family: 'DM Sans', system-ui, -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
            -webkit-font-smoothing: antialiased;
        }
        body.menu-open { overflow: hidden; }
        img { max-width: 100%; }
        a { color: inherit; }
        button, a { -webkit-tap-highlight-color: transparent; }
        a:focus-visible, button:focus-visible {
            outline: 3px solid var(--saffron);
            outline-offset: 4px;
        }
        .sr-only {
            position: absolute;
            width: 1px;
            height: 1px;
            padding: 0;
            margin: -1px;
            overflow: hidden;
            clip: rect(0, 0, 0, 0);
            white-space: nowrap;
            border: 0;
        }
        .skip-link {
            position: fixed;
            left: 18px;
            top: -60px;
            z-index: 1000;
            padding: 12px 16px;
            color: var(--white);
            background: var(--ink-black);
            border-radius: 0 0 10px 10px;
            text-decoration: none;
            font-size: 14px;
            font-weight: 700;
            transition: top .2s ease;
        }
        .skip-link:focus { top: 0; }
        .container {
            width: min(1160px, calc(100% - 48px));
            margin-inline: auto;
        }

        /* Header */
        .site-header {
            position: sticky;
            top: 0;
            z-index: 100;
            background: rgba(247, 246, 243, .92);
            border-bottom: 1px solid rgba(232, 227, 220, .92);
            backdrop-filter: blur(16px);
        }
        .nav {
            min-height: 78px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 24px;
        }
        .brand {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            color: var(--ink);
            text-decoration: none;
            line-height: 1;
        }
        .brand-mark {
            position: relative;
            width: 33px;
            height: 33px;
            overflow: hidden;
            border: 1.5px solid var(--ink);
            border-radius: 50%;
            background: var(--saffron);
        }
        .brand-mark::before,
        .brand-mark::after {
            content: '';
            position: absolute;
            width: 25px;
            height: 25px;
            left: -2px;
            bottom: -11px;
            background: var(--ink-black);
            transform: rotate(45deg);
        }
        .brand-mark::after {
            left: 13px;
            bottom: -14px;
            background: var(--surface);
        }
        .brand-name {
            font-family: 'Fraunces', Georgia, serif;
            font-size: 21px;
            font-weight: 600;
            letter-spacing: -.035em;
        }
        .brand-name span { color: var(--saffron); }
        .nav-links {
            display: flex;
            align-items: center;
            gap: 30px;
            margin: 0;
            padding: 0;
            list-style: none;
        }
        .nav-links a {
            position: relative;
            display: inline-flex;
            align-items: center;
            min-height: 42px;
            color: var(--muted);
            text-decoration: none;
            font-size: 14px;
            font-weight: 600;
            transition: color .2s ease;
        }
        .nav-links a:hover,
        .nav-links a[aria-current='page'] { color: var(--ink); }
        .nav-links a:not(.nav-cta)::after {
            content: '';
            position: absolute;
            right: 0;
            bottom: 6px;
            left: 0;
            height: 2px;
            background: var(--saffron);
            transform: scaleX(0);
            transform-origin: right;
            transition: transform .2s ease;
        }
        .nav-links a:not(.nav-cta):hover::after,
        .nav-links a[aria-current='page']::after {
            transform: scaleX(1);
            transform-origin: left;
        }
        .nav-cta {
            min-height: 42px !important;
            padding: 0 17px;
            color: var(--white) !important;
            background: var(--ink-black);
            border-radius: 10px;
            transition: background .2s ease, transform .2s ease;
        }
        .nav-cta:hover { background: #25221e; transform: translateY(-1px); }
        .nav-toggle {
            display: none;
            width: 44px;
            height: 44px;
            padding: 0;
            color: var(--ink);
            background: transparent;
            border: 1px solid var(--line);
            border-radius: 10px;
            cursor: pointer;
        }
        .nav-toggle span,
        .nav-toggle span::before,
        .nav-toggle span::after {
            display: block;
            width: 18px;
            height: 2px;
            margin: auto;
            background: currentColor;
            border-radius: 2px;
            transition: transform .2s ease;
        }
        .nav-toggle span { position: relative; }
        .nav-toggle span::before,
        .nav-toggle span::after { content: ''; position: absolute; left: 0; }
        .nav-toggle span::before { transform: translateY(-6px); }
        .nav-toggle span::after { transform: translateY(6px); }
        .nav-toggle[aria-expanded='true'] span { background: transparent; }
        .nav-toggle[aria-expanded='true'] span::before { transform: rotate(45deg); }
        .nav-toggle[aria-expanded='true'] span::after { transform: rotate(-45deg); }

        /* Hero */
        .hero-wrap { padding: 48px 0 34px; }
        .hero {
            display: grid;
            grid-template-columns: minmax(0, 1.03fr) minmax(420px, .97fr);
            align-items: center;
            gap: clamp(42px, 7vw, 94px);
            min-height: 560px;
        }
        .eyebrow {
            display: inline-flex;
            align-items: center;
            gap: 9px;
            margin: 0 0 22px;
            color: var(--moderate-text);
            font-size: 11px;
            font-weight: 700;
            letter-spacing: .13em;
            text-transform: uppercase;
        }
        .eyebrow::before {
            content: '';
            width: 26px;
            height: 2px;
            background: var(--saffron);
        }
        .hero h1 {
            max-width: 650px;
            margin: 0;
            color: var(--ink);
            font-family: 'Fraunces', Georgia, serif;
            font-size: clamp(54px, 7.1vw, 88px);
            font-weight: 500;
            letter-spacing: -.065em;
            line-height: .98;
        }
        .hero h1 em {
            color: var(--saffron);
            font-style: italic;
        }
        .hero-copy {
            max-width: 530px;
            margin: 25px 0 0;
            color: var(--muted);
            font-size: 17px;
            line-height: 1.7;
        }
        .hero-actions {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            gap: 14px;
            margin-top: 31px;
        }
        .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            min-height: 50px;
            padding: 0 20px;
            border-radius: 11px;
            font-size: 14px;
            font-weight: 700;
            text-decoration: none;
            transition: transform .2s ease, background .2s ease, border-color .2s ease;
        }
        .btn:hover { transform: translateY(-2px); }
        .btn-dark { color: var(--white); background: var(--ink-black); }
        .btn-dark:hover { background: #27231f; }
        .btn-outline { color: var(--ink); border: 1px solid #dcd5ca; background: transparent; }
        .btn-outline:hover { border-color: var(--ink); background: rgba(255, 255, 255, .46); }
        .btn-arrow { font-size: 18px; line-height: 0; }
        .hero-note {
            display: flex;
            align-items: center;
            gap: 9px;
            margin-top: 25px;
            color: var(--muted);
            font-size: 12px;
        }
        .hero-note strong { color: var(--ink); }
        .route-dot { display: inline-block; width: 8px; height: 8px; border-radius: 50%; background: var(--saffron); box-shadow: 0 0 0 4px rgba(244, 164, 90, .18); }
        .rating-stars { color: var(--saffron); letter-spacing: .08em; }

        /* CSS-built mountain scene: no extra asset required */
        .hero-visual {
            position: relative;
            min-height: 500px;
            overflow: hidden;
            padding: 26px;
            background: var(--ink-black);
            border-radius: var(--radius-lg);
            box-shadow: var(--shadow-soft);
            isolation: isolate;
        }
        .hero-visual::before {
            content: '';
            position: absolute;
            inset: 0;
            z-index: -2;
            background:
                radial-gradient(circle at 74% 22%, rgba(244, 164, 90, .86) 0 3.5%, rgba(244, 164, 90, .16) 3.8%, transparent 21%),
                linear-gradient(145deg, #2b251f 0%, #121110 56%, #0d0d0d 100%);
        }
        .hero-visual::after {
            content: '';
            position: absolute;
            inset: 0;
            z-index: -1;
            opacity: .28;
            background-image: radial-gradient(rgba(255,255,255,.2) .7px, transparent .7px);
            background-size: 10px 10px;
            mix-blend-mode: soft-light;
        }
        .scene-topline {
            display: flex;
            align-items: center;
            justify-content: space-between;
            color: rgba(255, 255, 255, .72);
            font-size: 11px;
            font-weight: 700;
            letter-spacing: .12em;
            text-transform: uppercase;
        }
        .scene-index { color: var(--saffron); }
        .mountain {
            position: absolute;
            right: -9%;
            bottom: -1%;
            left: -12%;
            clip-path: polygon(0 100%, 0 79%, 11% 57%, 22% 72%, 34% 39%, 45% 65%, 56% 22%, 64% 49%, 74% 31%, 84% 59%, 95% 42%, 100% 56%, 100% 100%);
        }
        .mountain-back { height: 62%; background: #3d352c; opacity: .88; }
        .mountain-mid { height: 53%; background: #27231f; transform: translateX(3%); }
        .mountain-front { height: 42%; background: #11100f; transform: translateX(-4%); }
        .scene-snow {
            position: absolute;
            right: 24%;
            bottom: 36%;
            width: 32%;
            height: 20%;
            background: rgba(247, 246, 243, .84);
            clip-path: polygon(50% 0, 60% 33%, 77% 25%, 100% 100%, 0 100%, 26% 23%, 40% 37%);
            opacity: .74;
        }
        .scene-caption {
            position: absolute;
            right: 26px;
            bottom: 26px;
            left: 26px;
            display: flex;
            align-items: end;
            justify-content: space-between;
            gap: 20px;
            color: var(--white);
        }
        .scene-caption p { margin: 0; font-size: 12px; color: rgba(255,255,255,.65); }
        .scene-caption h2 {
            margin: 4px 0 0;
            font-family: 'Fraunces', Georgia, serif;
            font-size: 28px;
            font-weight: 500;
            letter-spacing: -.04em;
        }
        .scene-badge {
            display: inline-flex;
            flex: 0 0 auto;
            align-items: center;
            gap: 7px;
            padding: 10px 12px;
            color: var(--ink);
            background: var(--saffron);
            border-radius: 10px;
            font-size: 11px;
            font-weight: 800;
            white-space: nowrap;
        }
        .scene-badge::before { content: '↗'; font-size: 16px; }
        .route-card {
            position: absolute;
            top: 92px;
            left: 26px;
            width: 190px;
            padding: 15px;
            color: var(--white);
            background: rgba(13, 13, 13, .58);
            border: 1px solid rgba(255, 255, 255, .14);
            border-radius: 14px;
            backdrop-filter: blur(10px);
        }
        .route-card small { color: rgba(255,255,255,.56); font-size: 10px; letter-spacing: .1em; text-transform: uppercase; }
        .route-card strong { display: block; margin-top: 7px; font-family: 'Fraunces', Georgia, serif; font-size: 18px; font-weight: 500; }
        .route-card span { display: block; margin-top: 12px; color: rgba(255,255,255,.66); font-size: 11px; }

        /* Trust strip */
        .trust-strip { padding: 0 0 84px; }
        .trust-inner {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            overflow: hidden;
            background: var(--white);
            border: 1px solid var(--soft-line);
            border-radius: 16px;
            box-shadow: 0 10px 28px rgba(35, 29, 20, .04);
        }
        .trust-item {
            position: relative;
            padding: 23px 24px;
        }
        .trust-item + .trust-item::before {
            content: '';
            position: absolute;
            top: 22px;
            bottom: 22px;
            left: 0;
            width: 1px;
            background: var(--soft-line);
        }
        .trust-value {
            display: block;
            color: var(--ink);
            font-family: 'Fraunces', Georgia, serif;
            font-size: 28px;
            font-weight: 500;
            letter-spacing: -.04em;
        }
        .trust-label { display: block; margin-top: 3px; color: var(--muted); font-size: 12px; }

        /* Sections */
        .section { padding: 90px 0; }
        .section-heading {
            display: flex;
            align-items: end;
            justify-content: space-between;
            gap: 24px;
            margin-bottom: 33px;
        }
        .kicker {
            display: block;
            margin-bottom: 10px;
            color: var(--moderate-text);
            font-size: 11px;
            font-weight: 800;
            letter-spacing: .15em;
            text-transform: uppercase;
        }
        .section-heading h2 {
            margin: 0;
            color: var(--ink);
            font-family: 'Fraunces', Georgia, serif;
            font-size: clamp(34px, 4vw, 52px);
            font-weight: 500;
            letter-spacing: -.055em;
            line-height: 1.04;
        }
        .section-heading p { max-width: 320px; margin: 0 0 2px; color: var(--muted); font-size: 14px; line-height: 1.6; }
        .text-link {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            color: var(--ink);
            border-bottom: 1px solid var(--ink);
            text-decoration: none;
            font-size: 13px;
            font-weight: 700;
            white-space: nowrap;
        }
        .text-link:hover { color: var(--saffron); border-color: var(--saffron); }

        /* Package cards */
        .packages-section { background: var(--white); border-top: 1px solid var(--soft-line); border-bottom: 1px solid var(--soft-line); }
        .packages-grid { display: grid; grid-template-columns: repeat(4, 1fr); gap: 18px; }
        .package-card {
            display: flex;
            min-width: 0;
            flex-direction: column;
            overflow: hidden;
            background: var(--white);
            border: 1px solid var(--soft-line);
            border-radius: var(--radius-md);
            transition: transform .25s ease, box-shadow .25s ease;
        }
        .package-card:hover { transform: translateY(-5px); box-shadow: var(--shadow-card); }
        .package-media {
            position: relative;
            height: 186px;
            overflow: hidden;
            background: linear-gradient(145deg, #d2c5b5, #746759);
        }
        .package-media::after {
            content: '';
            position: absolute;
            inset: 0;
            background: linear-gradient(to top, rgba(13,13,13,.42), transparent 54%);
            pointer-events: none;
        }
        .package-media img { display: block; width: 100%; height: 100%; object-fit: cover; transition: transform .45s ease; }
        .package-card:hover .package-media img { transform: scale(1.05); }
        .package-number {
            position: absolute;
            top: 13px;
            left: 13px;
            z-index: 1;
            display: inline-flex;
            width: 31px;
            height: 31px;
            align-items: center;
            justify-content: center;
            color: var(--white);
            background: rgba(13, 13, 13, .62);
            border: 1px solid rgba(255,255,255,.2);
            border-radius: 50%;
            font-family: 'Fraunces', Georgia, serif;
            font-size: 13px;
        }
        .difficulty {
            position: absolute;
            right: 12px;
            bottom: 12px;
            z-index: 1;
            padding: 6px 9px;
            border-radius: 999px;
            font-size: 10px;
            font-weight: 800;
            text-transform: capitalize;
        }
        .difficulty.hard { color: var(--hard-text); background: var(--hard-bg); }
        .difficulty.moderate { color: var(--moderate-text); background: var(--moderate-bg); }
        .difficulty.easy { color: var(--easy-text); background: var(--easy-bg); }
        .package-body { display: flex; flex: 1; flex-direction: column; padding: 20px 18px 18px; }
        .package-body h3 { margin: 0; color: var(--ink); font-family: 'Fraunces', Georgia, serif; font-size: 22px; font-weight: 500; letter-spacing: -.035em; line-height: 1.08; }
        .package-meta { display: flex; align-items: center; gap: 8px; margin: 11px 0 12px; color: var(--muted); font-size: 11px; }
        .package-meta .price { color: var(--ink); font-size: 13px; font-weight: 800; }
        .package-meta .dot { width: 3px; height: 3px; background: #c9c0b4; border-radius: 50%; }
        .package-description { display: -webkit-box; flex: 1; overflow: hidden; margin: 0 0 20px; color: var(--muted); font-size: 12px; line-height: 1.65; -webkit-box-orient: vertical; -webkit-line-clamp: 3; }
        .package-link { display: inline-flex; align-items: center; justify-content: space-between; padding-top: 14px; color: var(--ink); border-top: 1px solid var(--soft-line); text-decoration: none; font-size: 12px; font-weight: 800; }
        .package-link span { font-size: 18px; transition: transform .2s ease; }
        .package-link:hover { color: var(--saffron); }
        .package-link:hover span { transform: translateX(4px); }
        .empty-state { grid-column: 1 / -1; margin: 0; padding: 55px 20px; color: var(--muted); text-align: center; font-size: 14px; }

        /* Value proposition */
        .why-section { background: var(--surface); }
        .why-layout { display: grid; grid-template-columns: .9fr 1.1fr; align-items: start; gap: clamp(45px, 8vw, 110px); }
        .why-intro p { max-width: 360px; margin: 22px 0 0; color: var(--muted); font-size: 15px; line-height: 1.75; }
        .why-list { display: grid; gap: 0; }
        .why-item { display: grid; grid-template-columns: 50px 1fr; gap: 18px; padding: 21px 0; border-top: 1px solid #ded8cf; }
        .why-item:last-child { border-bottom: 1px solid #ded8cf; }
        .why-num { display: inline-flex; width: 38px; height: 38px; align-items: center; justify-content: center; color: var(--ink); border: 1px solid var(--saffron); border-radius: 50%; font-family: 'Fraunces', Georgia, serif; font-size: 14px; font-style: italic; }
        .why-item h3 { margin: 1px 0 6px; color: var(--ink); font-family: 'Fraunces', Georgia, serif; font-size: 22px; font-weight: 500; letter-spacing: -.03em; }
        .why-item p { max-width: 470px; margin: 0; color: var(--muted); font-size: 13px; line-height: 1.65; }

        /* Closing CTA */
        .cta-section { padding: 28px 0 96px; }
        .cta-panel {
            position: relative;
            overflow: hidden;
            padding: clamp(36px, 6vw, 66px);
            color: var(--white);
            background: var(--ink-black);
            border-radius: var(--radius-lg);
            isolation: isolate;
        }
        .cta-panel::before {
            content: '';
            position: absolute;
            right: -8%;
            bottom: -78%;
            z-index: -1;
            width: 450px;
            height: 450px;
            border: 1px solid rgba(244,164,90,.55);
            border-radius: 50%;
            box-shadow: 0 0 0 34px rgba(244,164,90,.07), 0 0 0 68px rgba(244,164,90,.05), 0 0 0 102px rgba(244,164,90,.035);
        }
        .cta-panel::after { content: ''; position: absolute; top: -35%; right: 20%; z-index: -1; width: 150px; height: 150px; background: var(--saffron); border-radius: 50%; opacity: .9; filter: blur(65px); }
        .cta-panel h2 { max-width: 620px; margin: 0; font-family: 'Fraunces', Georgia, serif; font-size: clamp(36px, 5vw, 62px); font-weight: 500; letter-spacing: -.06em; line-height: 1; }
        .cta-panel p { max-width: 450px; margin: 17px 0 28px; color: rgba(255,255,255,.62); font-size: 14px; line-height: 1.7; }
        .cta-panel .btn { color: var(--ink); background: var(--saffron); }
        .cta-panel .btn:hover { background: #ffc080; }

        /* Footer */
        .site-footer { padding: 58px 0 26px; color: var(--white); background: var(--ink); }
        .footer-grid { display: grid; grid-template-columns: 1.5fr 1fr 1fr; gap: 40px; padding-bottom: 48px; }
        .footer-brand .brand { color: var(--white); }
        .footer-brand .brand-mark { border-color: var(--white); }
        .footer-brand p { max-width: 260px; margin: 18px 0 0; color: rgba(255,255,255,.55); font-size: 13px; line-height: 1.65; }
        .footer-heading { margin: 4px 0 15px; color: var(--white); font-size: 12px; font-weight: 800; letter-spacing: .1em; text-transform: uppercase; }
        .footer-links { display: grid; gap: 9px; }
        .footer-links a { width: fit-content; color: rgba(255,255,255,.55); text-decoration: none; font-size: 13px; }
        .footer-links a:hover { color: var(--saffron); }
        .footer-bottom { display: flex; justify-content: space-between; gap: 20px; padding-top: 21px; color: rgba(255,255,255,.36); border-top: 1px solid rgba(255,255,255,.12); font-size: 11px; }
        .footer-bottom p { margin: 0; }
        .back-to-top { position: fixed; right: 24px; bottom: 24px; z-index: 50; display: grid; width: 44px; height: 44px; place-items: center; color: var(--white); background: var(--ink-black); border: 0; border-radius: 50%; box-shadow: var(--shadow-soft); cursor: pointer; opacity: 0; visibility: hidden; transform: translateY(10px); transition: opacity .2s ease, visibility .2s ease, transform .2s ease; }
        .back-to-top.visible { opacity: 1; visibility: visible; transform: translateY(0); }

        @media (max-width: 1000px) {
            .hero { grid-template-columns: 1fr 1fr; gap: 34px; }
            .hero-visual { min-height: 440px; }
            .packages-grid { grid-template-columns: repeat(2, 1fr); }
        }
        @media (max-width: 760px) {
            .container { width: min(100% - 36px, 600px); }
            .site-header { background: rgba(247,246,243,.98); }
            .nav { min-height: 70px; }
            .nav-toggle { display: block; }
            .nav-links {
                position: fixed;
                top: 70px;
                right: 0;
                left: 0;
                display: none;
                align-items: stretch;
                flex-direction: column;
                gap: 0;
                padding: 8px 18px 22px;
                background: var(--surface);
                border-bottom: 1px solid var(--line);
                box-shadow: 0 18px 30px rgba(35,29,20,.08);
            }
            .nav-links.open { display: flex; }
            .nav-links li { border-bottom: 1px solid var(--soft-line); }
            .nav-links li:last-child { padding-top: 10px; border-bottom: 0; }
            .nav-links a { width: 100%; min-height: 48px; }
            .nav-links a:not(.nav-cta)::after { bottom: 4px; right: auto; width: 28px; }
            .nav-cta { justify-content: center; }
            .hero-wrap { padding-top: 30px; }
            .hero { display: block; min-height: 0; }
            .hero h1 { font-size: clamp(49px, 15vw, 74px); }
            .hero-copy { font-size: 15px; }
            .hero-visual { min-height: 420px; margin-top: 42px; }
            .trust-strip { padding-bottom: 62px; }
            .trust-inner { grid-template-columns: repeat(2, 1fr); }
            .trust-item:nth-child(3)::before { display: none; }
            .trust-item:nth-child(n+3) { border-top: 1px solid var(--soft-line); }
            .section { padding: 68px 0; }
            .section-heading { align-items: start; flex-direction: column; gap: 17px; }
            .section-heading p { max-width: 430px; }
            .why-layout { display: block; }
            .why-list { margin-top: 38px; }
            .cta-section { padding: 0 0 70px; }
            .footer-grid { grid-template-columns: 1.3fr 1fr; }
            .footer-brand { grid-column: 1 / -1; }
        }
        @media (max-width: 500px) {
            .container { width: calc(100% - 32px); }
            .hero-actions { align-items: stretch; flex-direction: column; }
            .hero-actions .btn { width: 100%; }
            .hero-note { align-items: start; flex-direction: column; gap: 4px; }
            .hero-visual { min-height: 390px; padding: 20px; border-radius: 21px; }
            .scene-caption { right: 20px; bottom: 20px; left: 20px; }
            .scene-caption h2 { font-size: 24px; }
            .scene-badge { padding: 8px 9px; font-size: 10px; }
            .route-card { top: 76px; left: 20px; }
            .packages-grid { grid-template-columns: 1fr; }
            .package-media { height: 210px; }
            .footer-grid { grid-template-columns: 1fr; gap: 28px; }
            .footer-brand { grid-column: auto; }
            .footer-bottom { flex-direction: column; gap: 7px; }
            .back-to-top { right: 16px; bottom: 16px; }
        }
        @media (prefers-reduced-motion: reduce) {
            *, *::before, *::after { scroll-behavior: auto !important; transition-duration: .01ms !important; animation-duration: .01ms !important; }
        }
    </style>

    <script type="application/ld+json">
    {
        "@context": "https://schema.org",
        "@type": "TravelAgency",
        "name": "NepalTravels",
        "url": <?= json_encode(rtrim(SITE_URL, '/'), JSON_UNESCAPED_SLASHES) ?>,
        "telephone": "+977-9851234567",
        "email": "info@nepaltravels.com",
        "areaServed": "Nepal"
    }
    </script>
</head>
<body>
    <a class="skip-link" href="#main-content">Skip to content</a>

    <header class="site-header">
        <nav class="nav container" aria-label="Main navigation">
            <a class="brand" href="index.php" aria-label="NepalTravels home">
                <span class="brand-mark" aria-hidden="true"></span>
                <span class="brand-name">Nepal<span>Travels</span></span>
            </a>

            <button class="nav-toggle" type="button" aria-label="Toggle navigation" aria-expanded="false" aria-controls="primary-nav">
                <span aria-hidden="true"></span>
            </button>

            <ul class="nav-links" id="primary-nav">
                <li><a href="index.php" aria-current="page">Home</a></li>
                <li><a href="packages/trek_list.php">Packages</a></li>
                <li><a href="#why-us">Why us</a></li>
                <li><a href="#contact">Contact</a></li>
                <?php if ($isLoggedIn): ?>
                    <?php if ($isAdmin): ?>
                        <li><a href="admin/admin_dashboard.php">Dashboard</a></li>
                    <?php else: ?>
                        <li><a href="user/dashboard.php">Dashboard</a></li>
                    <?php endif; ?>
                    <li><a class="nav-cta" href="auth/logout.php">Logout</a></li>
                <?php else: ?>
                    <li><a href="admin/login.php">Admin Portal</a></li>
                    <li><a class="nav-cta" href="auth/login.php">Traveler Login</a></li>
                <?php endif; ?>
            </ul>
        </nav>
    </header>

    <main id="main-content">
        <section class="hero-wrap" aria-labelledby="hero-title">
            <div class="hero container">
                <div class="hero-content">
                    <p class="eyebrow">Small groups Big views</p>
                    <h1 id="hero-title">The trail is calling. <em>Answer it.</em></h1>
                    <p class="hero-copy">Guided treks and thoughtful tours across Nepal, planned by people who know the mountains and led by people who call them home.</p>
                    <div class="hero-actions">
                        <a class="btn btn-dark" href="packages/trek_list.php">Explore packages <span class="btn-arrow" aria-hidden="true">→</span></a>
                        <a class="btn btn-outline" href="#packages">See popular treks</a>
                    </div>
                    <p class="hero-note"><span class="route-dot" aria-hidden="true"></span> <strong>Clear plans, local context</strong> and booking support from one place.</p>
                </div>

                <div class="hero-visual" aria-label="Illustration of a Himalayan mountain route at sunrise">
                    <div class="scene-topline"><span>Himalaya / Nepal</span><span class="scene-index">01 — 04</span></div>
                    <div class="route-card">
                        <small>Most loved route</small>
                        <strong>Everest Base Camp</strong>
                        <span>14 days · Moderate / Hard</span>
                    </div>
                    <div class="scene-snow" aria-hidden="true"></div>
                    <div class="mountain mountain-back" aria-hidden="true"></div>
                    <div class="mountain mountain-mid" aria-hidden="true"></div>
                    <div class="mountain mountain-front" aria-hidden="true"></div>
                    <div class="scene-caption">
                        <div>
                            <p>Above the everyday</p>
                            <h2>Go further north.</h2>
                        </div>
                        <span class="scene-badge">Local planning</span>
                    </div>
                </div>
            </div>
        </section>

        <section class="trust-strip" aria-label="NepalTravels at a glance">
            <div class="trust-inner container">
                <div class="trust-item"><span class="trust-value"><?= count($packages) ?></span><span class="trust-label">sample packages in the catalogue</span></div>
                <div class="trust-item"><span class="trust-value">NPR</span><span class="trust-label">clear package pricing</span></div>
                <div class="trust-item"><span class="trust-value">3</span><span class="trust-label">booking statuses tracked</span></div>
                <div class="trust-item"><span class="trust-value">1</span><span class="trust-label">place to plan your trip</span></div>
            </div>
        </section>

        <section class="section packages-section" id="packages" aria-labelledby="packages-heading">
            <div class="container">
                <div class="section-heading">
                    <div>
                        <span class="kicker">Start here</span>
                        <h2 id="packages-heading">Routes worth<br>writing home about.</h2>
                    </div>
                    <div>
                        <p>A few of the journeys our trekkers book most. Find your pace, then find your view.</p>
                        <a class="text-link" href="packages/trek_list.php">View all packages <span aria-hidden="true">→</span></a>
                    </div>
                </div>

                <div class="packages-grid">
                    <?php if (empty($packages)): ?>
                        <p class="empty-state">No packages available right now — check back soon.</p>
                    <?php else: ?>
                        <?php foreach ($packages as $index => $pkg): ?>
                            <?php
                                $difficulty = strtolower(trim((string) ($pkg['difficulty'] ?? 'moderate')));
                                $image = nt_package_image($pkg['name'] ?? '', $pkg['image_url'] ?? '');
                                $name = $pkg['name'] ?? 'Nepal adventure';
                                $description = $pkg['description'] ?? 'A memorable route through the Himalayas.';
                            ?>
                            <article class="package-card">
                                <div class="package-media">
                                    <?php if ($image !== ''): ?>
                                        <img src="<?= nt_escape($image) ?>" alt="<?= nt_escape($name) ?> trek in Nepal" loading="lazy" width="500" height="360" onerror="this.onerror=null;this.src='assets/img/packages/everest-base-camp.webp';">
                                    <?php endif; ?>
                                    <span class="package-number" aria-hidden="true"><?= str_pad((string) ($index + 1), 2, '0', STR_PAD_LEFT) ?></span>
                                    <span class="difficulty <?= nt_escape($difficulty) ?>"><?= nt_escape($pkg['difficulty'] ?? 'Moderate') ?></span>
                                </div>
                                <div class="package-body">
                                    <h3><?= nt_escape($name) ?></h3>
                                    <div class="package-meta">
                                        <span class="price"><?= nt_escape(nt_package_price($pkg['price'] ?? 0)) ?></span>
                                        <span class="dot" aria-hidden="true"></span>
                                        <span><?= (int) ($pkg['duration_days'] ?? 0) ?> days</span>
                                    </div>
                                    <p class="package-description"><?= nt_escape($description) ?></p>
                                    <a class="package-link" href="booking/booking.php?package_id=<?= (int) ($pkg['id'] ?? 0) ?>">Book this route <span aria-hidden="true">→</span></a>
                                </div>
                            </article>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </div>
            </div>
        </section>

        <section class="section why-section" id="why-us" aria-labelledby="why-heading">
            <div class="why-layout container">
                <div class="why-intro">
                    <span class="kicker">The NepalTravels way</span>
                    <h2 id="why-heading" class="section-heading" style="display:block; margin:0;">
                        <span class="sr-only">Why trek with us</span>
                        <span aria-hidden="true">Good trips feel<br><em style="color:var(--saffron); font-family:'Fraunces', Georgia, serif;">effortless.</em></span>
                    </h2>
                    <p>The details matter at altitude. We take care of the planning, so you can stay present for the moments you came for.</p>
                </div>
                <div class="why-list">
                    <div class="why-item">
                        <span class="why-num" aria-hidden="true">01</span>
                        <div><h3>Local, licensed guides</h3><p>Every trek is led by people who grew up on these trails — not contracted out to the lowest bidder.</p></div>
                    </div>
                    <div class="why-item">
                        <span class="why-num" aria-hidden="true">02</span>
                        <div><h3>Small groups, more sky</h3><p>Intimate groups create a quieter, more personal experience from the first step to the last teahouse.</p></div>
                    </div>
                    <div class="why-item">
                        <span class="why-num" aria-hidden="true">03</span>
                        <div><h3>Support on the trail</h3><p>A 24/7 line to base-camp coordination for every group, at every altitude.</p></div>
                    </div>
                </div>
            </div>
        </section>

        <section class="cta-section" aria-labelledby="cta-heading">
            <div class="cta-panel container">
                <span class="kicker" style="color:var(--saffron);">Your next chapter</span>
                <h2 id="cta-heading">Meet the mountains<br>halfway.</h2>
                <p>Not sure where to begin? Tell us what you’re looking for and we’ll help you choose the right route, season and pace.</p>
                <a class="btn" href="contact.php">Talk to a trip planner <span class="btn-arrow" aria-hidden="true">→</span></a>
            </div>
        </section>
    </main>

    <footer class="site-footer" id="contact">
        <div class="container">
            <div class="footer-grid">
                <div class="footer-brand">
                    <a class="brand" href="index.php" aria-label="NepalTravels home">
                        <span class="brand-mark" aria-hidden="true"></span>
                        <span class="brand-name">Nepal<span>Travels</span></span>
                    </a>
                    <p>Your trusted partner for exploring Nepal — with good people, clear plans and plenty of room for wonder.</p>
                </div>
                <div>
                    <h2 class="footer-heading">Explore</h2>
                    <div class="footer-links">
                        <a href="packages/trek_list.php">All packages</a>
                        <a href="#why-us">Why trek with us</a>
                        <a href="#packages">Popular routes</a>
                    </div>
                </div>
                <div>
                    <h2 class="footer-heading">Contact</h2>
                    <div class="footer-links">
                        <a href="tel:+9779851234567">+977 985 123 4567</a>
                        <a href="mailto:info@nepaltravels.com">info@nepaltravels.com</a>
                        <a href="contact.php">Plan a trip with us</a>
                        <a href="auth/login.php">Traveler login</a>
                    </div>
                </div>
            </div>
            <div class="footer-bottom">
                <p>&copy; <?= date('Y') ?> NepalTravels. All rights reserved.</p>
                <p>Made for the long way up.</p>
            </div>
        </div>
    </footer>

    <button class="back-to-top" id="backToTop" type="button" aria-label="Back to top">↑</button>

    <script>
        (function () {
            var toggle = document.querySelector('.nav-toggle');
            var menu = document.getElementById('primary-nav');
            if (!toggle || !menu) return;

            toggle.addEventListener('click', function () {
                var open = menu.classList.toggle('open');
                toggle.setAttribute('aria-expanded', open ? 'true' : 'false');
                document.body.classList.toggle('menu-open', open);
            });

            menu.querySelectorAll('a').forEach(function (link) {
                link.addEventListener('click', function () {
                    menu.classList.remove('open');
                    toggle.setAttribute('aria-expanded', 'false');
                    document.body.classList.remove('menu-open');
                });
            });
        }());

        (function () {
            var button = document.getElementById('backToTop');
            if (!button) return;
            window.addEventListener('scroll', function () {
                button.classList.toggle('visible', window.scrollY > 520);
            }, { passive: true });
            button.addEventListener('click', function () {
                window.scrollTo({ top: 0, behavior: 'smooth' });
            });
        }());
    </script>
</body>
</html>
