<?php
require_once __DIR__ . '/../config/config.php';
requireAdmin();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verifyCsrfToken($_POST['csrf_token'] ?? '')) { http_response_code(419); exit('Invalid form session.'); }
    $id = (int)($_POST['id'] ?? 0);
    $status = in_array($_POST['status'] ?? '', ['new', 'read', 'closed'], true) ? $_POST['status'] : 'read';
    if ($id > 0) {
        $stmt = $pdo->prepare("UPDATE contact_messages SET status = ?, read_at = CASE WHEN ? = 'new' THEN NULL ELSE COALESCE(read_at, NOW()) END WHERE id = ?");
        $stmt->execute([$status, $status, $id]);
    }
    header('Location: messages.php'); exit;
}
$messages = $pdo->query('SELECT * FROM contact_messages ORDER BY FIELD(status, "new", "read", "closed"), created_at DESC')->fetchAll();
$unread = 0; foreach ($messages as $message) if ($message['status'] === 'new') $unread++;
$pageTitle = 'Trip enquiries'; $pageSubtitle = 'Questions from people planning Nepal';
function h($v): string { return htmlspecialchars((string)$v, ENT_QUOTES, 'UTF-8'); }
?>
<!doctype html><html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Trip enquiries — NepalTravels</title><link rel="stylesheet" href="../assets/css/admin.css"><link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@tabler/icons-webfont@latest/dist/tabler-icons.min.css"><link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&display=swap" rel="stylesheet"></head><body class="admin-body"><div class="admin-layout"><?php include __DIR__ . '/partials/sidebar.php'; ?><main class="admin-main"><?php include __DIR__ . '/partials/topnav.php'; ?><div class="admin-content"><div class="page-heading"><div><h1>Trip enquiries</h1><p>Reply to visitors who need help choosing a route.</p></div><span class="stat-pill"><?= $unread ?> new</span></div><?php if (!$messages): ?><div class="admin-card"><p>No enquiries yet. New messages from the public trip-planning form will appear here.</p></div><?php else: ?><div class="admin-card message-list"><?php foreach ($messages as $message): ?><article class="message-row <?= h($message['status']) ?>"><div class="message-head"><div><strong><?= h($message['name']) ?></strong><span><?= h($message['email']) ?><?= $message['phone'] ? ' · ' . h($message['phone']) : '' ?></span></div><small><?= date('M j, Y · g:ia', strtotime($message['created_at'])) ?></small></div><p><?= nl2br(h($message['message'])) ?></p><div class="message-actions"><a class="btn-secondary" href="mailto:<?= h($message['email']) ?>?subject=NepalTravels trip enquiry">Reply by email</a><form method="post"><input type="hidden" name="csrf_token" value="<?= h(generateCsrfToken()) ?>"><input type="hidden" name="id" value="<?= (int)$message['id'] ?>"><select name="status" aria-label="Message status"><option value="new" <?= $message['status']==='new'?'selected':'' ?>>New</option><option value="read" <?= $message['status']==='read'?'selected':'' ?>>Read</option><option value="closed" <?= $message['status']==='closed'?'selected':'' ?>>Closed</option></select><button class="btn-primary" type="submit">Save</button></form></div></article><?php endforeach; ?></div><?php endif; ?></div></main></div></body></html>
