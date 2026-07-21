<?php
require_once __DIR__ . '/../config/config.php';

if (isset($_SESSION['user_id'])) {
    if ($_SESSION['role'] === 'admin') {
        header("Location: ../admin/admin_dashboard.php");
    } else {
        header("Location: ../user/dashboard.php");
    }
    exit();
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email    = trim($_POST['email']);
    $password = trim($_POST['password']);

    $stmt = $pdo->prepare("SELECT * FROM users WHERE email = ? LIMIT 1");
    $stmt->execute([$email]);
    $row = $stmt->fetch();

    if ($row && password_verify($password, $row['password'])) {
        if ($row['role'] === 'admin') {
            $error = 'Administrators must log in via the admin portal.';
        } else {
            $_SESSION['user_id']   = $row['id'];
            $_SESSION['user_name'] = $row['name'];
            $_SESSION['role']      = $row['role'];

            $redirect = $_GET['redirect'] ?? '';
            if ($redirect === 'booking') {
                header("Location: ../index.php#packages");
            } else {
                header("Location: ../user/dashboard.php");
            }
            exit();
        }
    } else {
        $error = ($row) ? 'Wrong password!' : 'Email not found!';
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Login - Nepal Travels</title>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
<link rel="stylesheet" href="../assets/css/style.css">
<style>
.auth-wrapper { min-height:100vh; display:flex; align-items:center; justify-content:center; background:#f0f2f5; }
.auth-card { background:#fff; border-radius:16px; padding:40px; width:100%; max-width:420px; box-shadow:0 4px 24px rgba(0,0,0,0.08); }
.auth-logo { text-align:center; margin-bottom:28px; }
.auth-logo h2 { font-size:28px; font-weight:800; }
.auth-logo h2 span { color:#c9a03d; }
.auth-logo p { color:#718096; font-size:14px; margin-top:4px; }
.auth-card h3 { font-size:20px; font-weight:700; margin-bottom:20px; color:#1a202c; }
.form-group { margin-bottom:16px; }
.form-group label { display:block; font-size:13px; font-weight:600; color:#4a5568; margin-bottom:6px; }
.form-group input { width:100%; padding:11px 14px; border:1.5px solid #e2e8f0; border-radius:8px; font-size:14px; font-family:inherit; outline:none; transition:border 0.2s; box-sizing:border-box; }
.form-group input:focus { border-color:#c9a03d; }
.btn-auth { width:100%; padding:12px; background:#1B2D5E; color:#fff; border:none; border-radius:8px; font-size:15px; font-weight:600; cursor:pointer; transition:background 0.2s; margin-top:4px; }
.btn-auth:hover { background:#152447; }
.auth-footer { text-align:center; margin-top:20px; font-size:14px; color:#718096; }
.auth-footer a { color:#c9a03d; font-weight:600; text-decoration:none; }
.alert-error { background:#fff5f5; color:#c53030; border:1px solid #fed7d7; border-radius:8px; padding:10px 14px; font-size:13px; margin-bottom:16px; }
.input-icon { position:relative; }
.input-icon i { position:absolute; left:12px; top:50%; transform:translateY(-50%); color:#a0aec0; font-size:14px; }
.input-icon input { padding-left:36px; }
.demo-info { background:#fffbeb; border:1px solid #f6e05e; border-radius:8px; padding:12px 14px; font-size:13px; color:#744210; margin-bottom:16px; }
.demo-info strong { display:block; margin-bottom:4px; }
</style>
</head>
<body>
<div class="auth-wrapper">
  <div class="auth-card">
    <div class="auth-logo">
      <h2>Nepal<span>Travels</span></h2>
      <p>Your gateway to Nepal's finest tours</p>
    </div>
    <h3>Sign In</h3>
    <?php if($error): ?>
    <div class="alert-error"><i class="fas fa-exclamation-circle"></i> <?php echo $error; ?></div>
    <?php endif; ?>
    <div class="demo-info">
      <strong>🔑 Demo Credentials:</strong>
      User: user@nepal.com / user123
    </div>
    <form method="POST">
      <div class="form-group">
        <label>Email Address</label>
        <div class="input-icon">
          <i class="fas fa-envelope"></i>
          <input type="email" name="email" placeholder="Enter your email" required value="<?php echo isset($_POST['email']) ? htmlspecialchars($_POST['email']) : ''; ?>">
        </div>
      </div>
      <div class="form-group">
        <label>Password</label>
        <div class="input-icon">
          <i class="fas fa-lock"></i>
          <input type="password" name="password" placeholder="Enter your password" required>
        </div>
      </div>
      <button type="submit" class="btn-auth"><i class="fas fa-sign-in-alt"></i> Login</button>
    </form>
    <div class="auth-footer">
      Don't have an account? <a href="register.php">Register here</a>
    </div>
  </div>
</div>
</body>
</html>

