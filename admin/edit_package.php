<?php
require_once __DIR__ . '/../config/config.php';
requireAdmin();

$id = (int)($_GET['id'] ?? 0);
if (!$id) { header("Location: manage_packages.php"); exit(); }

$pkg = $pdo->prepare("SELECT * FROM packages WHERE id = ?");
$pkg->execute([$id]);
$pkg = $pkg->fetch();
if (!$pkg) { header("Location: manage_packages.php"); exit(); }

$error   = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name         = trim($_POST['name'] ?? '');
    $description  = trim($_POST['description'] ?? '');
    $price        = (float)($_POST['price'] ?? 0);
    $duration_days = (int)($_POST['duration_days'] ?? 0);
    $difficulty   = $_POST['difficulty'] ?? '';
    $max_altitude = $_POST['max_altitude'] ? (int)$_POST['max_altitude'] : null;
    $image_url    = trim($_POST['image_url'] ?? '');

    $allowed_diff = ['easy', 'moderate', 'hard'];

    if (!$name || !$price || !$duration_days || !in_array($difficulty, $allowed_diff)) {
        $error = 'Please fill in all required fields correctly.';
    } else {
        $stmt = $pdo->prepare("
            UPDATE packages
            SET name=?, description=?, price=?, duration_days=?, difficulty=?, max_altitude=?, image_url=?
            WHERE id=?
        ");
        $stmt->execute([$name, $description, $price, $duration_days, $difficulty, $max_altitude, $image_url, $id]);
        $success = 'Package updated successfully!';
        $pkg = array_merge($pkg, compact('name','description','price','duration_days','difficulty','max_altitude','image_url'));
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Edit Package — NepalTravels</title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@tabler/icons-webfont@latest/dist/tabler-icons.min.css">
</head>
<body>

<nav class="nb nb-light">
    <div class="nb-logo">Nepal<span>Travels</span> <span style="font-size:11px;font-weight:600;background:#fee2e2;color:#991b1b;border-radius:5px;padding:2px 8px;margin-left:8px;">Admin</span></div>
    <ul class="nb-links">
        <li><a href="admin_dashboard.php">Bookings</a></li>
        <li><a href="manage_packages.php" style="color:#1a1a1a;font-weight:700;">Packages</a></li>
        <li><a href="manage_users.php">Users</a></li>
        <li><a href="../index.php">View site</a></li>
    </ul>
    <ul class="nb-links">
        <li><a href="../auth/logout.php" class="nb-cta"><i class="ti ti-logout"></i> Sign out</a></li>
    </ul>
</nav>

<div class="dashboard-wrap">
    <div class="dashboard-inner">
        <div class="dashboard-header">
            <h1>Edit package</h1>
            <p>Update the details for "<?= htmlspecialchars($pkg['name']) ?>"</p>
        </div>

        <?php if ($error): ?>
        <div class="nt-alert nt-alert-error" style="margin-bottom:20px;">
            <i class="ti ti-alert-circle"></i> <?= htmlspecialchars($error) ?>
        </div>
        <?php endif; ?>
        <?php if ($success): ?>
        <div class="nt-alert nt-alert-success" style="margin-bottom:20px;">
            <i class="ti ti-circle-check"></i> <?= htmlspecialchars($success) ?>
        </div>
        <?php endif; ?>

        <div class="dashboard-section">
            <form method="POST" style="max-width:600px;display:flex;flex-direction:column;gap:16px;">
                <div class="fg">
                    <label>Package name *</label>
                    <input type="text" name="name" value="<?= htmlspecialchars($pkg['name']) ?>" required>
                </div>
                <div class="fg">
                    <label>Description</label>
                    <textarea name="description" rows="4"
                              style="width:100%;padding:10px 14px;border:1.5px solid #e5e5e5;border-radius:8px;font-family:inherit;font-size:14px;resize:vertical;"><?= htmlspecialchars($pkg['description'] ?? '') ?></textarea>
                </div>
                <div style="display:grid;grid-template-columns:1fr 1fr;gap:14px;">
                    <div class="fg">
                        <label>Price (NPR) *</label>
                        <input type="number" name="price" value="<?= $pkg['price'] ?>" min="0" step="0.01" required>
                    </div>
                    <div class="fg">
                        <label>Duration (days) *</label>
                        <input type="number" name="duration_days" value="<?= $pkg['duration_days'] ?>" min="1" required>
                    </div>
                </div>
                <div style="display:grid;grid-template-columns:1fr 1fr;gap:14px;">
                    <div class="fg">
                        <label>Difficulty *</label>
                        <select name="difficulty" class="status-select" style="padding:10px 14px;font-size:14px;border-radius:8px;width:100%;">
                            <option value="easy"     <?= $pkg['difficulty']==='easy'     ? 'selected':'' ?>>Easy</option>
                            <option value="moderate" <?= $pkg['difficulty']==='moderate' ? 'selected':'' ?>>Moderate</option>
                            <option value="hard"     <?= $pkg['difficulty']==='hard'     ? 'selected':'' ?>>Hard</option>
                        </select>
                    </div>
                    <div class="fg">
                        <label>Max altitude (m)</label>
                        <input type="number" name="max_altitude" value="<?= $pkg['max_altitude'] ?? '' ?>" min="0">
                    </div>
                </div>
                <div class="fg">
                    <label>Image URL</label>
                    <input type="url" name="image_url" value="<?= htmlspecialchars($pkg['image_url'] ?? '') ?>">
                </div>
                <div style="display:flex;gap:10px;margin-top:8px;">
                    <button type="submit" style="background:#1a1a1a;color:#fff;border:none;border-radius:8px;padding:11px 24px;font-size:14px;font-weight:700;cursor:pointer;font-family:inherit;">
                        <i class="ti ti-check"></i> Save changes
                    </button>
                    <a href="manage_packages.php" style="display:flex;align-items:center;padding:11px 20px;font-size:14px;color:#aaa;text-decoration:none;">
                        Cancel
                    </a>
                </div>
            </form>
        </div>
    </div>
</div>
</body>
</html>

