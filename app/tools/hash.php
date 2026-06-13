<?php
$new_hash = password_hash('admin123', PASSWORD_DEFAULT);
echo "Your new hash is:<br><br>";
echo "<strong>" . $new_hash . "</strong><br><br>";
echo "Copy this hash and use it in the SQL query.";
?>
