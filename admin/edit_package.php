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

$pageTitle    = 'Edit Package';
$pageSubtitle = 'Modify trekking package specs, pricing, or duration.';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Package — NepalTravels</title>
    <link rel="stylesheet" href="../assets/css/admin.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@tabler/icons-webfont@latest/dist/tabler-icons.min.css">
</head>
<body>
<div class="admin-layout">

    <?php include 'partials/sidebar.php'; ?>

    <div class="admin-main">
        <?php include 'partials/topnav.php'; ?>

        <div class="admin-content">

            <?php if ($error): ?>
                <div class="admin-alert alert-error">
                    <i class="ti ti-alert-circle"></i> <?= htmlspecialchars($error) ?>
                </div>
            <?php endif; ?>
            <?php if ($success): ?>
                <div class="admin-alert alert-success">
                    <i class="ti ti-circle-check"></i> <?= htmlspecialchars($success) ?>
                    <a href="manage_packages.php" style="margin-left:12px; font-weight:700; color: inherit; text-decoration: underline;">View all packages →</a>
                </div>
            <?php endif; ?>

            <!-- Page Header -->
            <div class="page-header">
                <div class="page-header-left">
                    <h1>Edit Package Specifications</h1>
                    <p>Updating specifications for: <strong><?= htmlspecialchars($pkg['name']) ?></strong> (Package ID #<?= $id ?>)</p>
                </div>
                <div>
                    <a href="manage_packages.php" class="btn-secondary">
                        <i class="ti ti-arrow-left"></i> Back to Catalog
                    </a>
                </div>
            </div>

            <!-- Form Card -->
            <div class="admin-card" style="max-width: 700px;">
                <div class="admin-card-header">
                    <div class="admin-card-title">Modify Specifications</div>
                </div>
                <div class="admin-card-body">
                    <form method="POST" style="display:flex; flex-direction:column; gap:20px;">
                        
                        <div class="form-group">
                            <label class="form-label">Package Name *</label>
                            <input type="text" name="name" class="form-input" placeholder="e.g. Everest Base Camp Trek"
                                   value="<?= htmlspecialchars($pkg['name']) ?>" required>
                        </div>
                        
                        <div class="form-group">
                            <label class="form-label">Trek / Destination Description</label>
                            <textarea name="description" rows="5" class="form-textarea" placeholder="Provide a detailed itinerary or trek details..."><?= htmlspecialchars($pkg['description'] ?? '') ?></textarea>
                        </div>
                        
                        <div style="display:grid; grid-template-columns:1fr 1fr; gap:16px;">
                            <div class="form-group">
                                <label class="form-label">Price (NPR) *</label>
                                <input type="number" name="price" class="form-input" placeholder="e.g. 120000" min="0" step="0.01"
                                       value="<?= $pkg['price'] ?>" required>
                            </div>
                            
                            <div class="form-group">
                                <label class="form-label">Duration (days) *</label>
                                <input type="number" name="duration_days" class="form-input" placeholder="e.g. 14" min="1"
                                       value="<?= $pkg['duration_days'] ?>" required>
                            </div>
                        </div>
                        
                        <div style="display:grid; grid-template-columns:1fr 1fr; gap:16px;">
                            <div class="form-group">
                                <label class="form-label">Difficulty *</label>
                                <select name="difficulty" class="form-select" required>
                                    <option value="easy"     <?= $pkg['difficulty'] === 'easy'     ? 'selected' : '' ?>>Easy</option>
                                    <option value="moderate" <?= $pkg['difficulty'] === 'moderate' ? 'selected' : '' ?>>Moderate</option>
                                    <option value="hard"     <?= $pkg['difficulty'] === 'hard'     ? 'selected' : '' ?>>Hard</option>
                                </select>
                            </div>
                            
                            <div class="form-group">
                                <label class="form-label">Max Altitude (meters)</label>
                                <input type="number" name="max_altitude" class="form-input" placeholder="e.g. 5364" min="0"
                                       value="<?= htmlspecialchars($pkg['max_altitude'] ?? '') ?>">
                            </div>
                        </div>
                        
                        <div class="form-group">
                            <label class="form-label">Cover Image URL</label>
                            <input type="url" name="image_url" class="form-input" placeholder="https://domain.com/image.jpg"
                                   value="<?= htmlspecialchars($pkg['image_url'] ?? '') ?>">
                        </div>
                        
                        <div style="display:flex; gap:12px; margin-top:8px; justify-content: flex-end;">
                            <a href="manage_packages.php" class="btn-secondary" style="padding: 10px 20px;">
                                Cancel
                            </a>
                            <button type="submit" class="btn-primary" style="padding: 10px 24px;">
                                <i class="ti ti-check"></i> Save Changes
                            </button>
                        </div>
                    </form>
                </div>
            </div>

        </div>
    </div>
</div>
<script>
    // Auto-dismiss alerts
    setTimeout(() => {
        document.querySelectorAll('.admin-alert').forEach(el => {
            el.style.transition = 'opacity .4s';
            el.style.opacity = '0';
            setTimeout(() => el.remove(), 400);
        });
    }, 4000);
</script>
</body>
</html>
