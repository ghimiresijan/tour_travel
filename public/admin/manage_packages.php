<?php
require_once __DIR__ . '/../../config/config.php';
requireAdmin();

if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    $pdo->prepare("DELETE FROM packages WHERE id = ?")->execute([$id]);
    header("Location: manage_packages.php");
    exit();
}

$packages = $pdo->query("SELECT * FROM packages ORDER BY id DESC")->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Manage Packages — NepalTravels</title>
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
            <h1>Manage packages</h1>
            <p>Add, edit or delete trek packages.</p>
        </div>

        <div class="dashboard-section">
            <div class="dashboard-section-header">
                <h2>All packages</h2>
                <a href="add_package.php" class="btn-primary">
                    <i class="ti ti-plus"></i> Add package
                </a>
            </div>

            <?php if (empty($packages)): ?>
            <div class="empty-state">
                <i class="ti ti-packages"></i>
                <p>No packages yet.</p>
                <a href="add_package.php" class="btn-primary">Add first package</a>
            </div>
            <?php else: ?>
            <div class="bookings-table">
                <table>
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Name</th>
                            <th>Duration</th>
                            <th>Difficulty</th>
                            <th>Price</th>
                            <th>Max altitude</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($packages as $pkg): ?>
                        <tr>
                            <td style="color:#bbb;font-size:12px;">#<?= $pkg['id'] ?></td>
                            <td style="font-weight:600;color:#1a1a1a;"><?= htmlspecialchars($pkg['name']) ?></td>
                            <td><?= $pkg['duration_days'] ?> days</td>
                            <td><span class="pkg-diff <?= $pkg['difficulty'] ?>"><?= ucfirst($pkg['difficulty']) ?></span></td>
                            <td style="font-weight:700;">$<?= number_format($pkg['price']) ?></td>
                            <td><?= $pkg['max_altitude'] ? number_format($pkg['max_altitude']).'m' : '—' ?></td>
                            <td style="display:flex;gap:6px;">
                                <a href="edit_package.php?id=<?= $pkg['id'] ?>" 
                                   style="background:#1a1a1a;color:#fff;border:none;border-radius:6px;padding:5px 12px;font-size:12px;font-weight:600;cursor:pointer;text-decoration:none;">
                                    <i class="ti ti-edit"></i> Edit
                                </a>
                                <a href="manage_packages.php?delete=<?= $pkg['id'] ?>"
                                   onclick="return confirm('Delete this package?')"
                                   style="background:#fee2e2;color:#991b1b;border:none;border-radius:6px;padding:5px 12px;font-size:12px;font-weight:600;cursor:pointer;text-decoration:none;">
                                    <i class="ti ti-trash"></i> Delete
                                </a>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
            <?php endif; ?>
        </div>
    </div>
</div>
</body>
</html>