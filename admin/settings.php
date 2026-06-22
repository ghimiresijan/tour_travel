<?php
require_once __DIR__ . '/../config/config.php';
requireAdmin();

$user_id = $_SESSION['user_id'];
$error   = '';
$success = '';

// Handle updates
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['action']) && $_POST['action'] === 'update_profile') {
        $name  = trim($_POST['name'] ?? '');
        $email = trim($_POST['email'] ?? '');
        $phone = trim($_POST['phone'] ?? '');
        
        if (empty($name) || empty($email)) {
            $error = 'Name and email are required fields.';
        } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $error = 'Please enter a valid email address.';
        } else {
            // Check if email already used by someone else
            $stmt = $pdo->prepare("SELECT id FROM users WHERE email = ? AND id != ?");
            $stmt->execute([$email, $user_id]);
            if ($stmt->fetch()) {
                $error = 'This email is already registered by another account.';
            } else {
                $stmt = $pdo->prepare("UPDATE users SET name = ?, email = ?, phone = ? WHERE id = ?");
                $stmt->execute([$name, $email, $phone, $user_id]);
                $_SESSION['user_name'] = $name; // Update active session name
                $success = 'Profile details updated successfully.';
            }
        }
    }
    
    if (isset($_POST['action']) && $_POST['action'] === 'update_password') {
        $current_password = $_POST['current_password'] ?? '';
        $new_password     = $_POST['new_password'] ?? '';
        $confirm_password = $_POST['confirm_password'] ?? '';
        
        if (empty($current_password) || empty($new_password) || empty($confirm_password)) {
            $error = 'Please fill in all password fields.';
        } elseif ($new_password !== $confirm_password) {
            $error = 'New passwords do not match.';
        } elseif (strlen($new_password) < 6) {
            $error = 'New password must be at least 6 characters long.';
        } else {
            // Verify current password
            $stmt = $pdo->prepare("SELECT password FROM users WHERE id = ?");
            $stmt->execute([$user_id]);
            $current_hash = $stmt->fetchColumn();
            
            if (!password_verify($current_password, $current_hash)) {
                $error = 'Current password verification failed.';
            } else {
                $new_hash = password_hash($new_password, PASSWORD_DEFAULT);
                $stmt = $pdo->prepare("UPDATE users SET password = ? WHERE id = ?");
                $stmt->execute([$new_hash, $user_id]);
                $success = 'Password updated successfully.';
            }
        }
    }
}

// Fetch current admin details
$stmt = $pdo->prepare("SELECT * FROM users WHERE id = ?");
$stmt->execute([$user_id]);
$u = $stmt->fetch();

$pageTitle    = "System & Account Settings";
$pageSubtitle = "Manage administrator credentials and profile options.";
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Settings — NepalTravels</title>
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
        <h1>Admin Control Settings</h1>
        <p>Edit password details, credentials, and profile settings.</p>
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
                
                <div class="fg">
                    <label>Administrator Name *</label>
                    <input type="text" name="name" value="<?= htmlspecialchars($u['name']) ?>" required style="width:100%;padding:10px 14px;border:1.5px solid #e5e7eb;border-radius:8px;font-size:14px;outline:none;">
                </div>
                
                <div class="fg">
                    <label>Email Address *</label>
                    <input type="email" name="email" value="<?= htmlspecialchars($u['email']) ?>" required style="width:100%;padding:10px 14px;border:1.5px solid #e5e7eb;border-radius:8px;font-size:14px;outline:none;">
                </div>
                
                <div class="fg">
                    <label>Phone Number</label>
                    <input type="text" name="phone" value="<?= htmlspecialchars($u['phone'] ?? '') ?>" style="width:100%;padding:10px 14px;border:1.5px solid #e5e7eb;border-radius:8px;font-size:14px;outline:none;">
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
                
                <div class="fg">
                    <label>Current Password *</label>
                    <input type="password" name="current_password" required placeholder="Enter current password" style="width:100%;padding:10px 14px;border:1.5px solid #e5e7eb;border-radius:8px;font-size:14px;outline:none;">
                </div>
                
                <div class="fg">
                    <label>New Password *</label>
                    <input type="password" name="new_password" required placeholder="Minimum 6 characters" style="width:100%;padding:10px 14px;border:1.5px solid #e5e7eb;border-radius:8px;font-size:14px;outline:none;">
                </div>
                
                <div class="fg">
                    <label>Confirm New Password *</label>
                    <input type="password" name="confirm_password" required placeholder="Repeat new password" style="width:100%;padding:10px 14px;border:1.5px solid #e5e7eb;border-radius:8px;font-size:14px;outline:none;">
                </div>
                
                <button type="submit" class="btn-primary" style="align-self:start;padding:10px 20px;background:#1a1a1a;">Update Password</button>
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

