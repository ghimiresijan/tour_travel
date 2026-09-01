<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($pageTitle) ?> — NepalTravels</title>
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
                    <h1><?= htmlspecialchars($pageTitle) ?></h1>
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
                    <form method="POST" enctype="multipart/form-data" style="display:flex; flex-direction:column; gap:20px;">
                        <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars($_SESSION['csrf_token']); ?>">
                        
                        <div class="form-group">
                            <label class="form-label">Package Name *</label>
                            <input type="text" name="name" class="form-input" placeholder="e.g. Everest Base Camp Trek"
                                   value="<?= htmlspecialchars($pkg['name']) ?>" required>
                        </div>

                        <div class="form-group">
                            <label class="form-label">Destination / Location</label>
                            <input type="text" name="location" class="form-input" placeholder="e.g. Khumbu Region, Solukhumbu"
                                   value="<?= htmlspecialchars($pkg['location'] ?? '') ?>">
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
                            <label class="form-label">Cover Image</label>
                            <div style="margin-bottom: 10px;">
                                <img src="<?= htmlspecialchars(getPackageImageUrl($pkg['name'] ?? '', $pkg['image_url'] ?? ''), ENT_QUOTES, 'UTF-8') ?>" alt="Current <?= htmlspecialchars($pkg['name'] ?? 'package', ENT_QUOTES, 'UTF-8') ?> image" style="max-width: 150px; border-radius: 8px;">
                            </div>
                            <input type="file" name="image" class="form-input" accept="image/jpeg, image/png, image/webp">
                            <small style="color:var(--text-muted);">Leave empty to keep current image</small>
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
