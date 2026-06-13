<?php
require_once __DIR__ . '/../includes/config.php';

$email = 'admin@nepaltravels.com';
$password = 'admin123';

$stmt = $pdo->prepare("SELECT * FROM users WHERE email = ?");
$stmt->execute([$email]);
$user = $stmt->fetch();

if($user) {
    echo "✅ User found!<br>";
    if(password_verify($password, $user['password'])) {
        echo "✅ Password CORRECT!<br>";
        echo "You can login now!";
    } else {
        echo "❌ Password WRONG! Need to reset password";
    }
} else {
    echo "❌ User not found! Need to insert admin user";
}
?>
