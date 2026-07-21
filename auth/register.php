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
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Create Account — NepalTravels</title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@tabler/icons-webfont@latest/dist/tabler-icons.min.css">
</head>
<body>

<div class="auth-wrap">

    <!-- Left panel -->
    <div class="auth-left">
        <div class="auth-left-bg" style="background-image:url('https://images.unsplash.com/photo-1464822759023-fed622ff2c3b?w=900&auto=format&fit=crop&q=70');"></div>
        <div class="auth-left-logo">
            <i class="ti ti-mountain" style="font-size:20px;color:#f4a45a;"></i>
            Nepal<span>Travels</span>
        </div>
        <div class="auth-left-bottom">
            <div class="auth-left-tagline">
                Join thousands of <span>Himalayan</span> explorers
            </div>
            <p class="auth-left-sub">Create your free account and start planning your dream trek today.</p>
            <div class="auth-pills">
                <span class="auth-pill"><i class="ti ti-map-pin"></i> 48 routes</span>
                <span class="auth-pill"><i class="ti ti-shield-check"></i> Safe & guided</span>
                <span class="auth-pill"><i class="ti ti-calendar"></i> Flexible dates</span>
            </div>
            <div class="auth-stats">
                <div class="auth-stat">
                    <div class="auth-stat-num">2.4k+</div>
                    <div class="auth-stat-lbl">Happy trekkers</div>
                </div>
                <div class="auth-stat">
                    <div class="auth-stat-num">4.9★</div>
                    <div class="auth-stat-lbl">Avg rating</div>
                </div>
            </div>
        </div>
    </div>

    <!-- Right panel -->
    <div class="auth-right">
        <div class="auth-form-card">

            <div style="margin-bottom:6px;display:flex;align-items:center;gap:8px;">
                <div style="width:38px;height:38px;background:#f5f0eb;border-radius:10px;display:flex;align-items:center;justify-content:center;">
                    <i class="ti ti-mountain" style="font-size:20px;color:#f4a45a;"></i>
                </div>
                <span style="font-size:13px;color:#bbb;font-weight:500;">NepalTravels</span>
            </div>

            <h1>Create your account</h1>
            <p class="auth-sub">It's free — takes less than a minute.</p>

            <?php if ($error): ?>
            <div class="nt-alert nt-alert-error">
                <i class="ti ti-alert-circle"></i>
                <?= htmlspecialchars($error) ?>
            </div>
            <?php endif; ?>
            <?php if ($success): ?>
            <div class="nt-alert nt-alert-success">
                <i class="ti ti-circle-check"></i>
                <?= htmlspecialchars($success) ?>
                <a href="../auth/login.php" style="margin-left:8px;font-weight:700;color:#065f46;">Sign in →</a>
            </div>
            <?php endif; ?>

            <form method="POST" novalidate>
                <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars($_SESSION['csrf_token']); ?>">

                <div class="fg-row">
                    <div class="fg">
                        <label for="name">Full name <span style="color:#f87171;">*</span></label>
                        <input type="text" id="name" name="name" placeholder="Hari Bahadur"
                               value="<?= htmlspecialchars($_POST['name'] ?? '') ?>" required>
                    </div>
                    <div class="fg">
                        <label for="phone">Phone <span style="color:#aaa;font-weight:400;">(optional)</span></label>
                        <input type="tel" id="phone" name="phone" placeholder="+977 98XXXXXXXX"
                               value="<?= htmlspecialchars($_POST['phone'] ?? '') ?>">
                    </div>
                </div>

                <div class="fg">
                    <label for="email">Email address <span style="color:#f87171;">*</span></label>
                    <input type="email" id="email" name="email" placeholder="you@example.com"
                           value="<?= htmlspecialchars($_POST['email'] ?? '') ?>" required>
                </div>

                <div class="fg">
                    <label for="password">Password <span style="color:#f87171;">*</span></label>
                    <div class="pw-wrap">
                        <input type="password" id="password" name="password"
                               placeholder="At least 6 characters" oninput="checkStrength(this.value)" required>
                        <button type="button" class="pw-toggle" onclick="togglePw('password','icon1')" aria-label="Toggle password">
                            <i class="ti ti-eye" id="icon1"></i>
                        </button>
                    </div>
                    <div class="pw-strength"><div class="pw-strength-bar" id="strength-bar"></div></div>
                    <div class="pw-strength-label" id="strength-label"></div>
                </div>

                <div class="fg">
                    <label for="confirm_password">Confirm password <span style="color:#f87171;">*</span></label>
                    <div class="pw-wrap">
                        <input type="password" id="confirm_password" name="confirm_password"
                               placeholder="Repeat your password" required>
                        <button type="button" class="pw-toggle" onclick="togglePw('confirm_password','icon2')" aria-label="Toggle password">
                            <i class="ti ti-eye" id="icon2"></i>
                        </button>
                    </div>
                </div>

                <p style="font-size:12px;color:#aaa;margin-bottom:14px;line-height:1.6;">
                    By creating an account you agree to our
                    <a href="#" style="color:#1a1a1a;font-weight:600;">Terms of Service</a> and
                    <a href="#" style="color:#1a1a1a;font-weight:600;">Privacy Policy</a>.
                </p>

                <button type="submit" class="btn-auth-primary">
                    <i class="ti ti-user-plus"></i>
                    Create account
                </button>

            </form>

            <div class="auth-divider"><span>already have an account?</span></div>
            <p class="auth-link"><a href="../auth/login.php">Sign in instead →</a></p>

        </div>
    </div>
</div>

<script>
function togglePw(id, iconId) {
    const inp = document.getElementById(id);
    const icon = document.getElementById(iconId);
    const show = inp.type === 'text';
    inp.type = show ? 'password' : 'text';
    icon.className = show ? 'ti ti-eye' : 'ti ti-eye-off';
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
        { w:'20%', c:'#f87171', t:'Weak' },
        { w:'40%', c:'#fb923c', t:'Fair' },
        { w:'60%', c:'#fbbf24', t:'Good' },
        { w:'80%', c:'#34d399', t:'Strong' },
        { w:'100%',c:'#10b981', t:'Very strong' },
    ];
    const lv = levels[Math.min(score, 4)];
    bar.style.width = lv.w;
    bar.style.background = lv.c;
    lbl.textContent = val.length ? lv.t : '';
    lbl.style.color = lv.c;
}

setTimeout(() => {
    document.querySelectorAll('.nt-alert').forEach(el => {
        el.style.transition = 'opacity .3s';
        el.style.opacity = '0';
        setTimeout(() => el.remove(), 300);
    });
}, 5000);
</script>
</body>
</html>

