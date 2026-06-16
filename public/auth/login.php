<?php
require_once '../../config/config.php';

if (isLoggedIn()) {
    header("Location: " . (isAdmin() ? '../admin/admin_dashboard.php' : '../user/dashboard.php'));
    exit();
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email    = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    if (empty($email) || empty($password)) {
        $error = 'Please fill in both fields.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = 'That doesn\'t look like a valid email address.';
    } else {
        $stmt = $pdo->prepare("SELECT * FROM users WHERE email = ? LIMIT 1");
        $stmt->execute([$email]);
        $user = $stmt->fetch();

        if ($user && password_verify($password, $user['password'])) {
            $_SESSION['user_id']   = $user['id'];
            $_SESSION['user_name'] = $user['name'];
            $_SESSION['role']      = $user['role'];
            session_regenerate_id(true);

            header("Location: " . ($user['role'] === 'admin' ? '../admin/admin_dashboard.php' : '../user/dashboard.php'));
            exit();
        } else {
            $error = 'Hmm, those credentials don\'t match. Try the demo button?';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sign In — NepalTravels</title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@tabler/icons-webfont@latest/dist/tabler-icons.min.css">
</head>
<body>

<div class="auth-wrap">

    <div class="auth-left">
        <div class="auth-left-bg" style="background-image:url('https://images.unsplash.com/photo-1533130061792-64b345e4a833?w=900&auto=format&fit=crop&q=70');"></div>
        <div class="auth-left-logo">
            <i class="ti ti-mountain" style="font-size:20px;color:#f4a45a;"></i>
            Nepal<span>Travels</span>
        </div>
        <div class="auth-left-bottom">
            <div class="auth-left-tagline">Your next<br><span>Himalayan</span><br>adventure awaits</div>
            <p class="auth-left-sub">Curated treks, expert local guides, and memories that last a lifetime.</p>
            <div class="auth-pills">
                <span class="auth-pill"><i class="ti ti-map-pin"></i> 48 routes</span>
                <span class="auth-pill"><i class="ti ti-star"></i> 4.9 rated</span>
                <span class="auth-pill"><i class="ti ti-users"></i> 2,400+ trekkers</span>
            </div>
            <div class="auth-stats">
                <div class="auth-stat">
                    <div class="auth-stat-num">12yrs</div>
                    <div class="auth-stat-lbl">Experience</div>
                </div>
                <div class="auth-stat">
                    <div class="auth-stat-num">100%</div>
                    <div class="auth-stat-lbl">Safe arrivals</div>
                </div>
            </div>
        </div>
    </div>

    <div class="auth-right">
        <div class="auth-form-card">

            <div style="margin-bottom:6px;display:flex;align-items:center;gap:8px;">
                <div style="width:38px;height:38px;background:#f5f0eb;border-radius:10px;display:flex;align-items:center;justify-content:center;">
                    <i class="ti ti-mountain" style="font-size:20px;color:#f4a45a;"></i>
                </div>
                <span style="font-size:13px;color:#bbb;font-weight:500;">NepalTravels</span>
            </div>

            <h1>Welcome back!</h1>
            <p class="auth-sub">Sign in to manage your treks and bookings.</p>

            <?php if ($error): ?>
            <div class="nt-alert nt-alert-error">
                <i class="ti ti-alert-circle"></i> <?= sanitize($error) ?>
            </div>
            <?php endif; ?>

            <form method="POST" novalidate>
                <div class="fg">
                    <label for="email">Email address</label>
                    <input type="email" id="email" name="email" placeholder="you@example.com"
                           value="<?= sanitize($_POST['email'] ?? '') ?>" autocomplete="email" required>
                </div>
                <div class="fg">
                    <label for="password">Password</label>
                    <div class="pw-wrap">
                        <input type="password" id="password" name="password"
                               placeholder="Enter your password" autocomplete="current-password" required>
                        <button type="button" class="pw-toggle" onclick="togglePw()" aria-label="Toggle password">
                            <i class="ti ti-eye" id="pw-icon"></i>
                        </button>
                    </div>
                </div>

                <div style="text-align:right;margin:-8px 0 18px;">
                    <a href="#" style="font-size:12px;color:#aaa;">Forgot password?</a>
                </div>

                <button type="submit" class="btn-auth-primary">
                    <i class="ti ti-login"></i> Sign in
                </button>
            </form>

            <div class="demo-strip">
                <div class="demo-text">
                    <strong>Try the demo</strong>
                    admin@nepaltravels.com
                </div>
                <button type="button" class="btn-demo" onclick="fillDemo()">
                    <i class="ti ti-bolt" style="font-size:13px;vertical-align:-1px;margin-right:2px;"></i> Fill in
                </button>
            </div>

            <div class="auth-divider"><span>or</span></div>
            <p class="auth-link">New here? <a href="../auth/register.php">Create a free account</a></p>
        </div>
    </div>
</div>

<script src="../assets/js/script.js"></script>
<script>
function fillDemo() {
    document.getElementById('email').value    = 'admin@nepaltravels.com';
    document.getElementById('password').value = 'admin123';
}
function togglePw() {
    const inp  = document.getElementById('password');
    const icon = document.getElementById('pw-icon');
    const show = inp.type === 'text';
    inp.type   = show ? 'password' : 'text';
    icon.className = show ? 'ti ti-eye' : 'ti ti-eye-off';
}
</script>
</body>
</html>
