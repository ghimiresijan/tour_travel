<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
       <title>NepalTravels — Trek Packages</title>
    <link rel="stylesheet" href="../assets/css/main.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@tabler/icons-webfont@latest/dist/tabler-icons.min.css">
</head>
<body>

<!-- Navbar -->
<nav class="nb nb-light">
    <div class="nb-logo">Nepal<span>Travels</span></div>
    <ul class="nb-links">
        <li><a href="../index.php">Home</a></li>
        <li><a href="trek_list.php" style="color:#1a1a1a;font-weight:700;">Packages</a></li>
        <?php if (isset($_SESSION['user_id'])): ?>
        <li><a href="../user/dashboard.php">My Bookings</a></li>
        <li><a href="../auth/logout.php" class="nb-cta">Sign out</a></li>
        <?php else: ?>
        <li><a href="../auth/login.php">Sign in</a></li>
        <li><a href="../auth/register.php" class="nb-cta">Get started</a></li>
        <?php endif; ?>
    </ul>
</nav>

<div class="packages-page-wrap">
    <div class="packages-page-head">
        <div class="tag-line">Our packages</div>
        <h1>Find your perfect trek</h1>
        <p>From beginner-friendly valley walks to demanding Himalayan expeditions.</p>

        <!-- Filters -->
        <form method="GET" style="display:flex;gap:10px;margin-top:20px;flex-wrap:wrap;">
            <select name="difficulty" class="status-select" style="padding:9px 14px;font-size:13px;border-radius:8px;">
                <option value="">All difficulties</option>
                <option value="easy"     <?= $difficulty==='easy'     ?'selected':'' ?>>Easy</option>
                <option value="moderate" <?= $difficulty==='moderate' ?'selected':'' ?>>Moderate</option>
                <option value="hard"     <?= $difficulty==='hard'     ?'selected':'' ?>>Hard</option>
            </select>
            <select name="sort" class="status-select" style="padding:9px 14px;font-size:13px;border-radius:8px;">
                <option value="popular"    <?= $sort==='popular'    ?'selected':'' ?>>Most popular</option>
                <option value="price_asc"  <?= $sort==='price_asc'  ?'selected':'' ?>>Price: Low to high</option>
                <option value="price_desc" <?= $sort==='price_desc' ?'selected':'' ?>>Price: High to low</option>
                <option value="duration"   <?= $sort==='duration'   ?'selected':'' ?>>Shortest first</option>
            </select>
            <button type="submit" style="background:#1a1a1a;color:#fff;border:none;border-radius:8px;padding:9px 20px;font-size:13px;font-weight:700;cursor:pointer;font-family:inherit;">
                <i class="ti ti-filter" style="font-size:14px;vertical-align:-1px;margin-right:4px;"></i>Filter
            </button>
            <?php if ($difficulty || $sort !== 'popular'): ?>
            <a href="trek_list.php" style="display:flex;align-items:center;gap:4px;font-size:13px;color:#aaa;padding:9px 0;">
                <i class="ti ti-x" style="font-size:14px;"></i> Clear
            </a>
            <?php endif; ?>
        </form>
    </div>

    <?php if (empty($packages)): ?>
    <div class="packages-page-head">
        <div class="empty-state">
            <i class="ti ti-mountain-off"></i>
            <p>No packages match your filters.</p>
            <a href="trek_list.php" class="btn-primary">Show all packages</a>
        </div>
    </div>
    <?php else: ?>
    <div class="packages-page-grid">
        <?php foreach ($packages as $pkg): ?>
        <div class="pkg-card">
<?php $packageImage = getPackageImageUrl($pkg['name'] ?? '', $pkg['image_url'] ?? ''); ?>
            <div class="pkg-img" style="background-image:url('<?= htmlspecialchars($packageImage, ENT_QUOTES, 'UTF-8') ?>');">
                <img class="pkg-img-file" src="<?= htmlspecialchars($packageImage, ENT_QUOTES, 'UTF-8') ?>" alt="<?= htmlspecialchars($pkg['name'] ?? 'Nepal travel package', ENT_QUOTES, 'UTF-8') ?>" onerror="this.onerror=null;this.src='../assets/img/packages/everest-base-camp.webp';">
                <?php $difficultyClass = strtolower((string)($pkg['difficulty'] ?? 'moderate')); ?>
                <span class="pkg-diff <?= htmlspecialchars($difficultyClass, ENT_QUOTES, 'UTF-8') ?>"><?= htmlspecialchars(ucfirst($difficultyClass), ENT_QUOTES, 'UTF-8') ?></span>
            </div>
            <div class="pkg-body">
                <h3><?= htmlspecialchars($pkg['name']) ?></h3>
                <div class="pkg-meta">
                    <span class="pkg-price"><?= formatPrice($pkg['price']) ?></span>
                    <span class="pkg-days">
                        <i class="ti ti-calendar"></i>
                        <?= $pkg['duration_days'] ?> days
                    </span>
                    <?php if (!empty($pkg['max_altitude'])): ?>
                    <span class="pkg-days">
                        <i class="ti ti-mountain"></i>
                        <?= number_format($pkg['max_altitude']) ?>m
                    </span>
                    <?php endif; ?>
                </div>
                <p class="pkg-desc"><?= htmlspecialchars($pkg['description'] ?? '') ?></p>
                <?php if (isset($_SESSION['user_id'])): ?>
                <a href="../booking/booking.php?package_id=<?= $pkg['id'] ?>" class="btn-book-pkg">
                    <i class="ti ti-backpack"></i> Book this trek
                </a>
                <?php else: ?>
                <a href="../auth/login.php" class="btn-book-pkg">
                    <i class="ti ti-login"></i> Sign in to book
                </a>
                <?php endif; ?>
            </div>
        </div>
        <?php endforeach; ?>
    </div>

    <?php if ($totalPages > 1): ?>
    <div style="display:flex; justify-content:center; gap:8px; margin-top:32px;">
        <?php for ($i = 1; $i <= $totalPages; $i++): ?>
            <a href="?page=<?= $i ?>&difficulty=<?= urlencode($difficulty) ?>&sort=<?= urlencode($sort) ?>" 
               style="padding:8px 16px; border-radius:8px; font-weight:600; text-decoration:none; 
                      background:<?= $i === $page ? 'var(--brand)' : '#fff' ?>; 
                      color:<?= $i === $page ? '#fff' : 'var(--text-muted)' ?>; 
                      border:1px solid <?= $i === $page ? 'var(--brand)' : 'var(--border)' ?>;">
                <?= $i ?>
            </a>
        <?php endfor; ?>
    </div>
    <?php endif; ?>
    
    <?php endif; ?>
</div>

</body>
</html>