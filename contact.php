<?php
require_once __DIR__ . '/config/config.php';

$errors = [];
$sent = false;
$name = isLoggedIn() ? (string)($_SESSION['user_name'] ?? '') : '';
$email = isLoggedIn() ? (string)($_SESSION['user_email'] ?? '') : '';
$phone = '';
$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim((string)($_POST['name'] ?? ''));
    $email = trim((string)($_POST['email'] ?? ''));
    $phone = trim((string)($_POST['phone'] ?? ''));
    $message = trim((string)($_POST['message'] ?? ''));
    if (!verifyCsrfToken($_POST['csrf_token'] ?? '')) $errors[] = 'Your form session expired. Please try again.';
    if ($name === '' || strlen($name) < 2) $errors[] = 'Please enter your name.';
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = 'Please enter a valid email address.';
    if (strlen($phone) > 50) $errors[] = 'Phone number is too long.';
    if ($message === '' || strlen($message) < 10) $errors[] = 'Please tell us a little more about your trip.';
    if (!$errors) {
        $stmt = $pdo->prepare('INSERT INTO contact_messages (user_id, name, email, phone, message) VALUES (?, ?, ?, ?, ?)');
        $stmt->execute([$_SESSION['user_id'] ?? null, $name, $email, $phone ?: null, $message]);
        $sent = true;
        $phone = '';
        $message = '';
    }
}
function h($value): string { return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8'); }
?>
<!doctype html><html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>Plan a Nepal trip — NepalTravels</title><link rel="stylesheet" href="assets/css/style.css"><link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Fraunces:opsz,wght@9..144,500;9..144,600&display=swap" rel="stylesheet"><style>
body{margin:0;background:#f7f6f3;color:#1a1814;font-family:'DM Sans',sans-serif}.wrap{width:min(980px,calc(100% - 36px));margin:0 auto}.top{padding:24px 0}.brand{font:600 25px Fraunces,serif;text-decoration:none;color:#1a1814}.brand span{color:#f4a45a}.card{display:grid;grid-template-columns:.9fr 1.1fr;gap:46px;align-items:start;margin:40px auto 70px;background:#fff;border:1px solid #e8e3dc;border-radius:24px;padding:clamp(24px,5vw,54px);box-shadow:0 18px 50px rgba(35,29,20,.07)}h1{font:500 clamp(40px,6vw,64px)/1 Fraunces,serif;letter-spacing:-.05em;margin:0 0 18px}p{color:#6b6760;line-height:1.7}.back{color:#6b6760;text-decoration:none;font-size:14px}.field{display:grid;gap:7px;margin-bottom:16px}label{font-size:13px;font-weight:700}input,textarea{width:100%;box-sizing:border-box;border:1px solid #ddd6cc;border-radius:10px;padding:13px 14px;font:inherit;background:#fff}textarea{min-height:145px;resize:vertical}.btn{border:0;border-radius:10px;background:#111;color:#fff;padding:14px 20px;font-weight:700;font:inherit;cursor:pointer}.alert{padding:13px 15px;border-radius:10px;background:#fff1f0;color:#9d2c24;margin-bottom:16px;font-size:14px}.ok{background:#eef8f0;color:#176b37}.meta{padding-top:16px;border-top:1px solid #eeeae4;margin-top:24px;font-size:13px;color:#6b6760}@media(max-width:720px){.card{grid-template-columns:1fr;margin-top:20px}.wrap{width:min(100% - 28px,600px)}}
</style></head><body><div class="wrap top"><a class="brand" href="index.php">Nepal<span>Travels</span></a></div><main class="wrap card"><section><a class="back" href="index.php">← Back to NepalTravels</a><h1>Plan the right trip.</h1><p>Tell us what you want to see, how long you have, and the kind of pace you enjoy. A trip planner can help you compare routes and seasons.</p><div class="meta">For urgent help: <a href="tel:+9779851234567">+977 985 123 4567</a><br><a href="mailto:info@nepaltravels.com">info@nepaltravels.com</a></div></section><section><h2>Talk to a trip planner</h2><?php if ($sent): ?><div class="alert ok">Thanks—your enquiry is in the NepalTravels inbox. We will review it and reply using the details you provided.</div><?php elseif ($errors): ?><div class="alert"><?= h(implode(' ', $errors)) ?></div><?php endif; ?><form method="post"><input type="hidden" name="csrf_token" value="<?= h(generateCsrfToken()) ?>"><div class="field"><label for="name">Your name</label><input id="name" name="name" required value="<?= h($name) ?>"></div><div class="field"><label for="email">Email address</label><input id="email" name="email" type="email" required value="<?= h($email) ?>"></div><div class="field"><label for="phone">Phone (optional)</label><input id="phone" name="phone" value="<?= h($phone) ?>"></div><div class="field"><label for="message">What are you planning?</label><textarea id="message" name="message" required minlength="10" placeholder="For example: a 7-day Annapurna trip in October for two people."><?= h($message) ?></textarea></div><button class="btn" type="submit">Send enquiry</button></form></section></main></body></html>
