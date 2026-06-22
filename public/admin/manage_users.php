<?php
require_once __DIR__ . '/../../config/config.php';
requireAdmin();

if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    if ($id !== $_SESSION['user_id']) {
        $pdo->prepare("DELETE FROM users WHERE id = ? AND role != 'admin'")->execute([$id]);
    }
    header("Location: manage_users.php");
    exit();
}

$users = $pdo->query("SELECT *, (SELECT COUNT(*) FROM bookings WHERE user_id = users.id) AS booking_count FROM users ORDER BY id DESC")->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Manage Users — NepalTravels</title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@tabler/icons-webfont@latest/dist/tabler-icons.min.css">
</head>
<body>

<nav class="nb nb-light">
    <div class="nb-logo">Nepal<span>Travels</span> <span style="font-size:11px;font-weight:600;background:#fee2e2;color:#991b1b;border-radius:5px;padding:2px 8px;margin-left:8px;">Admin</span></div>
    <ul class="nb-links">
        <li><a href="admin_dashboard.php">Bookings</a></li>
        <li><a href="manage_packages.php">Packages</a></li>
        <li><a href="manage_users.php" style="color:#1a1a1a;font-weight:700;">Users</a></li>
        <li><a href="../index.php">View site</a></li>
    </ul>
    <ul class="nb-links">
        <li><a href="../auth/logout.php" class="nb-cta"><i class="ti ti-logout"></i> Sign out</a></li>
    </ul>
</nav>

<div class="dashboard-wrap">
    <div class="dashboard-inner">
        <div class="dashboard-header">
            <h1>Manage users</h1>
            <p>View and manage all registered users.</p>
        </div>

        <div class="dashboard-section">
            <div class="dashboard-section-header">
                <h2>All users</h2>
                <span style="font-size:13px;color:#aaa;"><?= count($users) ?> total</span>
            </div>

            <div class="bookings-table">
                <table>
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Name</th>
                            <th>Email</th>
                            <th>Role</th>
                            <th>Bookings</th>
                            <th>Joined</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($users as $u): ?>
                        <tr>
                            <td style="color:#bbb;font-size:12px;">#<?= $u['id'] ?></td>
                            <td>
                                <div style="display:flex;align-items:center;gap:8px;">
                                    <div style="width:28px;height:28px;background:#f5f0eb;border-radius:50%;display:flex;align-items:center;justify-content:center;font-size:11px;font-weight:700;color:#f4a45a;">
                                        <?= strtoupper(substr($u['name'], 0, 1)) ?>
                                    </div>
                                    <span style="font-weight:600;color:#1a1a1a;"><?= htmlspecialchars($u['name']) ?></span>
                                </div>
                            </td>
                            <td style="color:#888;font-size:13px;"><?= htmlspecialchars($u['email']) ?></td>
                            <td>
                                <?php if ($u['role'] === 'admin'): ?>
                                <span style="font-size:11px;font-weight:600;background:#fee2e2;color:#991b1b;border-radius:5px;padding:2px 8px;">Admin</span>
                                <?php else: ?>
                                <span style="font-size:11px;font-weight:600;background:#f0f0f0;color:#555;border-radius:5px;padding:2px 8px;">User</span>
                                <?php endif; ?>
                            </td>
                            <td style="text-align:center;"><?= $u['booking_count'] ?></td>
                            <td style="color:#aaa;font-size:12px;"><?= date('M j, Y', strtotime($u['created_at'])) ?></td>
                            <td>
                                <?php if ($u['role'] !== 'admin'): ?>
                                <a href="manage_users.php?delete=<?= $u['id'] ?>"
                                   onclick="return confirm('Delete this user and their bookings?')"
                                   style="background:#fee2e2;color:#991b1b;border:none;border-radius:6px;padding:5px 12px;font-size:12px;font-weight:600;cursor:pointer;text-decoration:none;">
                                    <i class="ti ti-trash"></i> Delete
                                </a>
                                <?php else: ?>
                                <span style="font-size:12px;color:#ccc;">Protected</span>
                                <?php endif; ?>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
</body>
</html>