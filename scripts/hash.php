<?php
// Utility script — run once to generate admin password hash. Delete this
// file (or keep it admin-only) after use; it must never be reachable by the
// public since it can be used to help forge admin credentials.
require_once __DIR__ . '/../config/config.php';
if (php_sapi_name() !== 'cli') {
    requireAdmin();
}

$new_hash = password_hash('admin123', PASSWORD_DEFAULT);
echo "<pre>Your new hash:\n\n" . $new_hash . "\n\nCopy into SQL:\nUPDATE users SET password='" . $new_hash . "' WHERE email='admin@nepaltravels.com';</pre>";

