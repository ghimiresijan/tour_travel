<?php
// Utility script — run once to generate admin password hash
// Delete this file after use!
$new_hash = password_hash('admin123', PASSWORD_DEFAULT);
echo "<pre>Your new hash:\n\n" . $new_hash . "\n\nCopy into SQL:\nUPDATE users SET password='" . $new_hash . "' WHERE email='admin@nepaltravels.com';</pre>";

