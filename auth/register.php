<?php
require_once __DIR__ . '/../config/config.php';

if (isset($_SESSION['user_id'])) {
    header("Location: ../user/dashboard.php");
    exit();
}

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verifyCsrfToken($_POST['csrf_token'] ?? '')) {
        $error = 'Invalid CSRF token. Please refresh and try again.';
    } else {
        $name     = trim($_POST['name'] ?? '');
        $email    = trim($_POST['email'] ?? '');
        $phone    = trim($_POST['phone'] ?? '');
        $password = $_POST['password'] ?? '';
        $confirm  = $_POST['confirm_password'] ?? '';

        if (empty($name) || empty($email) || empty($password) || empty($confirm)) {
            $error = 'Please fill in all required fields.';
        } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $error = 'That doesn\'t look like a valid email address.';
        } elseif (strlen($password) < 6) {
            $error = 'Password must be at least 6 characters.';
        } elseif ($password !== $confirm) {
            $error = 'Passwords don\'t match — please try again.';
        } else {
            $stmt = $pdo->prepare("SELECT id FROM users WHERE email = ?");
            $stmt->execute([$email]);
            if ($stmt->fetch()) {
                $error = 'An account with that email already exists.';
            } else {
                $hash = password_hash($password, PASSWORD_DEFAULT);
                $stmt = $pdo->prepare("INSERT INTO users (name, email, phone, password, role) VALUES (?, ?, ?, ?, 'user')");
                $stmt->execute([$name, $email, $phone, $hash]);
                $success = 'Account created! You can now sign in.';
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Register - Nepal Travels</title>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
<link rel="stylesheet" href="../assets/css/style.css">
<style>
    /* Palette tokens shared with login.php */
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

    /* Two-column row for name / phone */
    .form-row {
        display: flex;
        gap: 14px;
    }
    .form-row .form-group {
        flex: 1;
    }
    @media (max-width: 520px) {
        .form-row { flex-direction: column; gap: 0; }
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

    /* Strength meter */
    .pw-strength {
        height: 4px;
        border-radius: 999px;
        background: var(--nt-amber-bg);
        margin-top: 8px;
        overflow: hidden;
    }
    .pw-strength-bar {
        height: 100%;
        width: 0;
        border-radius: 999px;
        transition: width .2s ease, background .2s ease;
    }
    .pw-strength-label {
        font-size: 12px;
        margin-top: 4px;
        min-height: 14px;
    }

    .terms-note {
        font-size: 12px;
        color: var(--nt-muted);
        line-height: 1.6;
        margin: 4px 0 14px;
    }
</style>
</head>
<body>
<div class="auth-wrapper">
  <div class="auth-card">
    <div class="auth-logo">
      <h2>Nepal<span>Travels</span></h2>
      <p>Your gateway to Nepal's finest tours</p>
    </div>
    <h3>Create Account</h3>

    <?php if ($error): ?>
    <div class="alert-error"><i class="fas fa-exclamation-circle"></i> <?php echo htmlspecialchars($error); ?></div>
    <?php endif; ?>

    <?php if ($success): ?>
    <div class="alert-success">
        <i class="fas fa-check-circle"></i> <?php echo htmlspecialchars($success); ?>
        <a href="../auth/login.php" style="margin-left:8px;font-weight:700;">Sign in →</a>
    </div>
    <?php endif; ?>

    <form method="POST" novalidate>
      <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars($_SESSION['csrf_token']); ?>">

      <div class="form-row">
        <div class="form-group">
          <label for="name">Full Name</label>
          <div class="input-icon">
            <i class="fas fa-user"></i>
            <input type="text" id="name" name="name" placeholder="Hari Bahadur" required
                   value="<?php echo isset($_POST['name']) ? htmlspecialchars($_POST['name']) : ''; ?>">
          </div>
        </div>
        <div class="form-group">
          <label for="phone">Phone <span style="font-weight:400;">(optional)</span></label>
          <div class="input-icon">
            <i class="fas fa-phone"></i>
            <input type="tel" id="phone" name="phone" placeholder="+977 98XXXXXXXX"
                   value="<?php echo isset($_POST['phone']) ? htmlspecialchars($_POST['phone']) : ''; ?>">
          </div>
        </div>
      </div>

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
          <input type="password" id="password" name="password" placeholder="At least 6 characters"
                 oninput="checkStrength(this.value)" required>
          <button type="button" class="pw-toggle-btn" onclick="togglePw('password','icon1')" aria-label="Toggle password">
            <i class="fas fa-eye" id="icon1"></i>
          </button>
        </div>
        <div class="pw-strength"><div class="pw-strength-bar" id="strength-bar"></div></div>
        <div class="pw-strength-label" id="strength-label"></div>
      </div>

      <div class="form-group">
        <label for="confirm_password">Confirm Password</label>
        <div class="input-icon">
          <i class="fas fa-lock"></i>
          <input type="password" id="confirm_password" name="confirm_password" placeholder="Repeat your password" required>
          <button type="button" class="pw-toggle-btn" onclick="togglePw('confirm_password','icon2')" aria-label="Toggle password">
            <i class="fas fa-eye" id="icon2"></i>
          </button>
        </div>
      </div>

      <p class="terms-note">
        By creating an account you agree to our
        <a href="../terms.php">Terms of Service</a> and <a href="../privacy.php">Privacy Policy</a>.
      </p>

      <button type="submit" class="btn-auth"><i class="fas fa-user-plus"></i> Create Account</button>
    </form>

    <div class="auth-footer">
      Already have an account? <a href="login.php">Sign in here</a>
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

function checkStrength(val) {
    const bar = document.getElementById('strength-bar');
    const lbl = document.getElementById('strength-label');
    let score = 0;
    if (val.length >= 6) score++;
    if (val.length >= 10) score++;
    if (/[A-Z]/.test(val)) score++;
    if (/[0-9]/.test(val)) score++;
    if (/[^A-Za-z0-9]/.test(val)) score++;
    const levels = [
        { w: '20%',  c: '#ef4444', t: 'Weak' },
        { w: '40%',  c: '#f59e0b', t: 'Fair' },
        { w: '60%',  c: '#fbbf24', t: 'Good' },
        { w: '80%',  c: '#34d399', t: 'Strong' },
        { w: '100%', c: '#10b981', t: 'Very strong' },
    ];
    const lv = levels[Math.min(score, 4)];
    bar.style.width = lv.w;
    bar.style.background = lv.c;
    lbl.textContent = val.length ? lv.t : '';
    lbl.style.color = lv.c;
}
</script>
</body>
</html>