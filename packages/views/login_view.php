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
    /* Palette tokens shared with register.php */
    :root {
        --nt-saffron: #f4a45a;
        --nt-ink: #1a1814;
        --nt-ink-black: #0d0d0d;
        --nt-bg: #f7f6f3;
        --nt-muted: #6b6760;
        --nt-red-bg: rgba(239,68,68,0.10);
        --nt-amber-bg: rgba(245,158,11,0.12);
        --nt-green-bg: rgba(16,185,129,0.10);
    }

    body { background: var(--nt-bg); }

    .auth-logo h2 { color: var(--nt-ink); }
    .auth-logo h2 span { color: var(--nt-saffron); }
    .auth-logo p, .form-group label { color: var(--nt-muted); }

    .auth-card h3 { color: var(--nt-ink); }

    .btn-auth {
        background: var(--nt-ink-black);
        border-color: var(--nt-ink-black);
    }
    .btn-auth:hover {
        background: #000;
    }

    .alert-error {
        background: var(--nt-red-bg);
        color: #b91c1c;
    }
    .alert-success {
        background: var(--nt-green-bg);
        color: #065f46;
    }

    .auth-footer a, .terms-note a {
        color: var(--nt-ink);
    }

    /* Password visibility toggle inside the icon input */
    .input-icon { position: relative; }
    .pw-toggle-btn {
        position: absolute;
        right: 12px;
        top: 50%;
        transform: translateY(-50%);
        background: none;
        border: none;
        color: var(--nt-muted);
        cursor: pointer;
        font-size: 15px;
        padding: 0;
    }
    .pw-toggle-btn:hover { color: var(--nt-ink); }

    .form-options {
        display: flex;
        align-items: center;
        justify-content: space-between;
        margin: 4px 0 18px;
        font-size: 13px;
    }
    .form-options label {
        display: flex;
        align-items: center;
        gap: 6px;
        color: var(--nt-muted);
        font-weight: 400;
        cursor: pointer;
    }
    .form-options a {
        color: var(--nt-ink);
        font-weight: 600;
        text-decoration: none;
    }
    .form-options a:hover { color: var(--nt-saffron); }
</style>
</head>
<body>
<div class="auth-wrapper">
  <div class="auth-card">
    <div class="auth-logo">
      <h2>Nepal<span>Travels</span></h2>
      <p>Your gateway to Nepal's finest tours</p>
    </div>
    <h3>Welcome Back</h3>

    <?php if (!empty($error)): ?>
    <div class="alert-error"><i class="fas fa-exclamation-circle"></i> <?php echo htmlspecialchars($error); ?></div>
    <?php endif; ?>

    <form method="POST" novalidate>
      <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars($_SESSION['csrf_token']); ?>">

      <div class="form-group">
        <label for="email">Email Address</label>
        <div class="input-icon">
          <i class="fas fa-envelope"></i>
          <input type="email" id="email" name="email" placeholder="Enter your email" required
                 value="<?php echo isset($_POST['email']) ? htmlspecialchars($_POST['email']) : ''; ?>">
        </div>
      </div>

      <div class="form-group">
        <label for="password">Password</label>
        <div class="input-icon">
          <i class="fas fa-lock"></i>
          <input type="password" id="password" name="password" placeholder="Enter your password" required>
          <button type="button" class="pw-toggle-btn" onclick="togglePw('password','icon1')" aria-label="Toggle password">
            <i class="fas fa-eye" id="icon1"></i>
          </button>
        </div>
      </div>

      <div class="form-options">
        <label><input type="checkbox" name="remember"> Remember me</label>
        <a href="../index.php#contact">Need help signing in?</a>
      </div>

      <button type="submit" class="btn-auth"><i class="fas fa-right-to-bracket"></i> Sign In</button>
    </form>

    <div class="auth-footer">
      Don't have an account? <a href="register.php">Create one here</a>
    </div>
  </div>
</div>

<script>
function togglePw(id, iconId) {
    const inp = document.getElementById(id);
    const icon = document.getElementById(iconId);
    const show = inp.type === 'text';
    inp.type = show ? 'password' : 'text';
    icon.className = show ? 'fas fa-eye' : 'fas fa-eye-slash';
}
</script>
</body>
</html>