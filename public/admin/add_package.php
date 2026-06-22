<?php
require_once __DIR__ . '/../../config/config.php';
requireAdmin();

$error   = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name         = trim($_POST['name'] ?? '');
    $description  = trim($_POST['description'] ?? '');
    $price        = (float)($_POST['price'] ?? 0);
    $duration     = (int)($_POST['duration_days'] ?? 0);
    $difficulty   = $_POST['difficulty'] ?? '';
    $max_altitude = $_POST['max_altitude'] ? (int)$_POST['max_altitude'] : null;
    $image_url    = trim($_POST['image_url'] ?? '');

    $allowed_diff = ['easy', 'moderate', 'hard'];

    if (!$name || !$price || !$duration || !in_array($difficulty, $allowed_diff)) {
        $error = 'Please fill in all required fields correctly.';
    } else {
        $stmt = $pdo->prepare("
            INSERT INTO packages (name, description, price, duration_days, difficulty, max_altitude, image_url)
            VALUES (?, ?, ?, ?, ?, ?, ?)
        ");
        $stmt->execute([$name, $description, $price, $duration, $difficulty, $max_altitude, $image_url]);
        $success = 'Package added successfully!';
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Add Package — NepalTravels</title>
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
            <h1>Add new package</h1>
            <p>Fill in the details below to create a new trek package.</p>
        </div>

        <?php if ($error): ?>
        <div class="nt-alert nt-alert-error" style="margin-bottom:20px;">
            <i class="ti ti-alert-circle"></i> <?= htmlspecialchars($error) ?>
        </div>
        <?php endif; ?>
        <?php if ($success): ?>
        <div class="nt-alert nt-alert-success" style="margin-bottom:20px;">
            <i class="ti ti-circle-check"></i> <?= htmlspecialchars($success) ?>
            <a href="manage_packages.php" style="margin-left:10px;font-weight:700;">View all packages →</a>
        </div>
        <?php endif; ?>

        <div class="dashboard-section">
            <form method="POST" style="max-width:600px;display:flex;flex-direction:column;gap:16px;">
                <div class="fg">
                    <label>Package name *</label>
                    <input type="text" name="name" placeholder="e.g. Everest Base Camp Trek"
                           value="<?= htmlspecialchars($_POST['name'] ?? '') ?>" required>
                </div>
                <div class="fg">
                    <label>Description</label>
                    <textarea name="description" rows="4" placeholder="Describe this trek..."
                              style="width:100%;padding:10px 14px;border:1.5px solid #e5e5e5;border-radius:8px;font-family:inherit;font-size:14px;resize:vertical;"><?= htmlspecialchars($_POST['description'] ?? '') ?></textarea>
                </div>
                <div style="display:grid;grid-template-columns:1fr 1fr;gap:14px;">
                    <div class="fg">
                        <label>Price (USD) *</label>
                        <input type="number" name="price" placeholder="e.g. 1200" min="0" step="0.01"
                               value="<?= htmlspecialchars($_POST['price'] ?? '') ?>" required>
                    </div>
                    <div class="fg">
                        <label>Duration (days) *</label>
                        <input type="number" name="duration_days" placeholder="e.g. 14" min="1"
                               value="<?= htmlspecialchars($_POST['duration_days'] ?? '') ?>" required>
                    </div>
                </div>
                <div style="display:grid;grid-template-columns:1fr 1fr;gap:14px;">
                    <div class="fg">
                        <label>Difficulty *</label>
                        <select name="difficulty" class="status-select" style="padding:10px 14px;font-size:14px;border-radius:8px;width:100%;">
                            <option value="">Select difficulty</option>
                            <option value="easy"     <?= ($_POST['difficulty'] ?? '') === 'easy'     ? 'selected' : '' ?>>Easy</option>
                            <option value="moderate" <?= ($_POST['difficulty'] ?? '') === 'moderate' ? 'selected' : '' ?>>Moderate</option>
                            <option value="hard"     <?= ($_POST['difficulty'] ?? '') === 'hard'     ? 'selected' : '' ?>>Hard</option>
                        </select>
                    </div>
                    <div class="fg">
                        <label>Max altitude (m)</label>
                        <input type="number" name="max_altitude" placeholder="e.g. 5364" min="0"
                               value="<?= htmlspecialchars($_POST['max_altitude'] ?? '') ?>">
                    </div>
                </div>
                <div class="fg">
                    <label>Image URL</label>
                    <input type="url" name="image_url" placeholder="https://..."
                           value="<?= htmlspecialchars($_POST['image_url'] ?? '') ?>">
                </div>
                <div style="display:flex;gap:10px;margin-top:8px;">
                    <button type="submit" style="background:#1a1a1a;color:#fff;border:none;border-radius:8px;padding:11px 24px;font-size:14px;font-weight:700;cursor:pointer;font-family:inherit;">
                        <i class="ti ti-plus"></i> Add package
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