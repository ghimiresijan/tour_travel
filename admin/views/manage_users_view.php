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
                    <h1>User Directory</h1>
                    <p>View registered clients, administrator privileges, and active bookings count.</p>
                </div>
            </div>

            <!-- Users Directory Card -->
            <div class="admin-card">
                <div class="admin-card-header">
                    <div>
                        <div class="admin-card-title">Registered Accounts</div>
                        <div class="admin-card-sub"><?= count($users) ?> total profiles registered</div>
                    </div>
                </div>
                <div class="table-wrap">
                    <?php if (empty($users)): ?>
                        <div class="empty-state">
                            <i class="ti ti-users-group"></i>
                            <p>No user accounts found in the database.</p>
                        </div>
                    <?php else: ?>
                        <table class="admin-table">
                            <thead>
                                <tr>
                                    <th># ID</th>
                                    <th>Client / User</th>
                                    <th>Email Address</th>
                                    <th>System Role</th>
                                    <th style="text-align: center;">Bookings Count</th>
                                    <th>Joined Date</th>
                                    <th>Status</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($users as $u): ?>
                                <tr>
                                    <td style="color:var(--text-muted); font-weight: 500;">#<?= $u['id'] ?></td>
                                    <td>
                                        <div class="mini-user">
                                            <div class="mini-avatar">
                                                <?= strtoupper(substr($u['name'], 0, 1)) ?>
                                            </div>
                                            <div>
                                                <div class="td-name"><?= htmlspecialchars($u['name']) ?></div>
                                                <div class="td-sub"><?= htmlspecialchars($u['phone'] ?? 'No phone number') ?></div>
                                            </div>
                                        </div>
                                    </td>
                                    <td style="color: var(--text-secondary); font-weight: 500;"><?= htmlspecialchars($u['email']) ?></td>
                                    <td>
                                        <?php if ($u['role'] === 'admin'): ?>
                                            <span class="badge" style="background:#fee2e2; color:#991b1b;">Admin</span>
                                        <?php else: ?>
                                            <span class="badge" style="background:#f1f0ec; color:var(--text-secondary);">User</span>
                                        <?php endif; ?>
                                    </td>
                                    <td style="text-align: center; font-weight: 700; color: var(--text-primary);"><?= $u['booking_count'] ?></td>
                                    <td style="color: var(--text-secondary);"><?= date('M j, Y', strtotime($u['created_at'])) ?></td>
                                    <td>
                                        <?php if ($u['role'] === 'admin'): ?>
                                            <span class="badge badge-active">Protected</span>
                                        <?php elseif (!empty($u['is_blocked'])): ?>
                                            <span class="badge" style="background:var(--hard-bg, rgba(239,68,68,0.10)); color:#b91c1c;">Blocked</span>
                                        <?php else: ?>
                                            <span class="badge" style="background:var(--easy-bg, rgba(16,185,129,0.10)); color:#065f46;">Active</span>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <?php if ($u['role'] !== 'admin'): ?>
                                            <a href="manage_users.php?toggle_block=<?= $u['id'] ?>&token=<?= $_SESSION['csrf_token'] ?>"
                                               onclick="return confirm('<?= !empty($u['is_blocked']) ? 'Unblock this user? They will regain access to their account.' : 'Block this user? They will not be able to log in until unblocked.' ?>')"
                                               class="btn-action" title="<?= !empty($u['is_blocked']) ? 'Unblock User' : 'Block User' ?>">
                                                <i class="ti ti-<?= !empty($u['is_blocked']) ? 'lock-open' : 'lock' ?>"></i>
                                            </a>
                                            <a href="manage_users.php?delete=<?= $u['id'] ?>&token=<?= $_SESSION['csrf_token'] ?>"
                                               onclick="return confirm('Are you sure you want to delete this customer account and all associated bookings? This action is permanent.')"
                                               class="btn-action btn-delete" title="Delete User">
                                                <i class="ti ti-trash"></i>
                                            </a>
                                        <?php else: ?>
                                            <span class="badge badge-active">Protected</span>
                                        <?php endif; ?>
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
