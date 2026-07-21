<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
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

<?php if ($success): ?>
<div class="admin-alert alert-success"><i class="ti ti-circle-check"></i><?= htmlspecialchars($success) ?></div>
<?php endif; ?>
<?php if ($error): ?>
<div class="admin-alert alert-error"><i class="ti ti-alert-circle"></i><?= htmlspecialchars($error) ?></div>
<?php endif; ?>

<!-- Page Header -->
<div class="page-header">
    <div class="page-header-left">
        <h1><?= htmlspecialchars($pageTitle) ?></h1>
        <p><?= htmlspecialchars($pageSubtitle) ?></p>
    </div>
</div>

<div style="display:grid;grid-template-columns:1fr 1fr;gap:22px;align-items:start;flex-wrap:wrap;">
    <!-- Profile Edit Card -->
    <div class="admin-card">
        <div class="admin-card-header">
            <div class="admin-card-title"><i class="ti ti-user"></i> Profile Settings</div>
        </div>
        <div class="admin-card-body">
            <form method="POST" style="display:flex;flex-direction:column;gap:16px;">
                <input type="hidden" name="action" value="update_profile">
                <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars($_SESSION['csrf_token']); ?>">
                
                <div class="form-group">
                    <label class="form-label">Administrator Name *</label>
                    <input type="text" name="name" class="form-input" value="<?= htmlspecialchars($u['name']) ?>" required>
                </div>
                
                <div class="form-group">
                    <label class="form-label">Email Address *</label>
                    <input type="email" name="email" class="form-input" value="<?= htmlspecialchars($u['email']) ?>" required>
                </div>
                
                <div class="form-group">
                    <label class="form-label">Phone Number</label>
                    <input type="text" name="phone" class="form-input" value="<?= htmlspecialchars($u['phone'] ?? '') ?>">
                </div>
                
                <button type="submit" class="btn-primary" style="align-self:start;padding:10px 20px;">Save Profile Details</button>
            </form>
        </div>
    </div>

    <!-- Password Edit Card -->
    <div class="admin-card">
        <div class="admin-card-header">
            <div class="admin-card-title"><i class="ti ti-lock"></i> Update Password</div>
        </div>
        <div class="admin-card-body">
            <form method="POST" style="display:flex;flex-direction:column;gap:16px;">
                <input type="hidden" name="action" value="update_password">
                <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars($_SESSION['csrf_token']); ?>">
                
                <div class="form-group">
                    <label class="form-label">Current Password *</label>
                    <input type="password" name="current_password" class="form-input" required placeholder="Enter current password">
                </div>
                
                <div class="form-group">
                    <label class="form-label">New Password *</label>
                    <input type="password" name="new_password" class="form-input" required placeholder="Minimum 6 characters">
                </div>
                
                <div class="form-group">
                    <label class="form-label">Confirm New Password *</label>
                    <input type="password" name="confirm_password" class="form-input" required placeholder="Repeat new password">
                </div>
                
                <button type="submit" class="btn-primary" style="align-self:start;padding:10px 20px;">Update Password</button>
            </form>
        </div>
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
