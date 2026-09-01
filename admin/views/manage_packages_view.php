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

            <?php if ($flash_success): ?>
                <div class="admin-alert alert-success"><i class="ti ti-circle-check"></i><?= htmlspecialchars($flash_success) ?></div>
            <?php endif; ?>
            <?php if ($flash_error): ?>
                <div class="admin-alert alert-error"><i class="ti ti-alert-circle"></i><?= htmlspecialchars($flash_error) ?></div>
            <?php endif; ?>

            <!-- Page Header -->
            <div class="page-header">
                <div class="page-header-left">
                    <h1><?= htmlspecialchars($pageTitle) ?></h1>
                    <p><?= htmlspecialchars($pageSubtitle) ?></p>
                </div>
                <div>
                    <a href="add_package.php" class="btn-primary">
                        <i class="ti ti-plus"></i> Add New Package
                    </a>
                </div>
            </div>

            <!-- Packages Directory Card -->
            <div class="admin-card">
                <div class="admin-card-header">
                    <div>
                        <div class="admin-card-title">Adventure Tour Packages</div>
                        <div class="admin-card-sub"><?= count($packages) ?> trekking packages published</div>
                    </div>
                </div>
                <div class="table-wrap">
                    <?php if (empty($packages)): ?>
                        <div class="empty-state">
                            <i class="ti ti-backpack"></i>
                            <p>No travel packages exist yet.</p>
                            <a href="add_package.php" class="btn-primary" style="margin-top:12px;">Add First Package</a>
                        </div>
                    <?php else: ?>
                        <table class="admin-table">
                            <thead>
                                <tr>
                                    <th># ID</th>
                                    <th>Image</th>
                                    <th>Package Name</th>
                                    <th>Duration</th>
                                    <th>Difficulty</th>
                                    <th>Max Altitude</th>
                                    <th>Price (NPR)</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($packages as $pkg): ?>
                                <tr>
                                    <td style="color:var(--text-muted); font-weight: 500;">#<?= $pkg['id'] ?></td>
                                    <td>
                                        <img src="<?= htmlspecialchars(getPackageImageUrl($pkg['name'] ?? '', $pkg['image_url'] ?? ''), ENT_QUOTES, 'UTF-8') ?>"
                                             alt="<?= htmlspecialchars($pkg['name'] ?? 'Package image', ENT_QUOTES, 'UTF-8') ?>"
                                             style="display:block;width:58px;height:48px;object-fit:cover;border-radius:8px;border:1px solid var(--border-color, #e5e7eb);background:#f3f1ed;"
                                             onerror="this.onerror=null;this.src='../assets/img/packages/everest-base-camp.webp';">
                                    </td>
                                    <td>
                                        <div class="mini-user">
                                            <div class="mini-avatar" style="border-radius: var(--r-sm); background: var(--surface-bg); color: var(--text-secondary); width: 34px; height: 34px;">
                                                <i class="ti ti-mountain"></i>
                                            </div>
                                            <div>
                                                <div class="td-name"><?= htmlspecialchars($pkg['name']) ?></div>
                                                <div class="td-sub" style="max-width: 250px; overflow: hidden; text-overflow: ellipsis; white-space: nowrap;"><?= htmlspecialchars($pkg['description'] ?? 'No description provided') ?></div>
                                            </div>
                                        </div>
                                    </td>
                                    <td style="font-weight: 600; color: var(--text-secondary);"><?= $pkg['duration_days'] ?> Days</td>
                                    <td>
                                        <?php if ($pkg['difficulty'] === 'easy'): ?>
                                            <span class="badge badge-confirmed">Easy</span>
                                        <?php elseif ($pkg['difficulty'] === 'moderate'): ?>
                                            <span class="badge badge-pending">Moderate</span>
                                        <?php else: ?>
                                            <span class="badge badge-cancelled">Hard</span>
                                        <?php endif; ?>
                                    </td>
                                    <td style="font-weight: 600; color: var(--text-secondary);"><?= $pkg['max_altitude'] ? number_format($pkg['max_altitude']) . ' m' : '—' ?></td>
                                    <td style="font-weight: 800; color: var(--text-primary);"><?= formatPrice($pkg['price']) ?></td>
                                    <td>
                                        <div style="display: flex; gap: 6px;">
                                            <a href="edit_package.php?id=<?= $pkg['id'] ?>" class="btn-action btn-edit" title="Edit Package">
                                                <i class="ti ti-edit"></i>
                                            </a>
                                            <a href="manage_packages.php?delete=<?= $pkg['id'] ?>&token=<?= $_SESSION['csrf_token'] ?>"
                                               onclick="return confirm('Are you sure you want to delete this trekking package? This action is permanent.')"
                                               class="btn-action btn-delete" title="Delete Package">
                                                <i class="ti ti-trash"></i>
                                            </a>
                                        </div>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    <?php endif; ?>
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
