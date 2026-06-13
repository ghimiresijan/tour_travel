<?php
require_once __DIR__ . '/../includes/config.php';

$email = 'admin@nepaltravels.com';
$password = 'admin123';

echo "<h2>Login Test</h2>";

$stmt = $pdo->prepare("SELECT * FROM users WHERE email = ?");
$stmt->execute([$email]);
$user = $stmt->fetch();

if($user) {
    echo "✅ User found: " . $user['name'] . "<br>";
    echo "Email: " . $user['email'] . "<br>";
    
    if(password_verify($password, $user['password'])) {
        echo "<span style='color:green;font-size:20px;'>✅ PASSWORD IS CORRECT!</span><br>";
        echo "You can login now!";
        
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['user_name'] = $user['name'];
        $_SESSION['role'] = $user['role'];
        
        echo "<br><br>Redirecting to dashboard...";
        header("Refresh: 2; URL=/admin_dashboard.php");
    } else {
        echo "<span style='color:red;font-size:20px;'>❌ PASSWORD IS WRONG!</span><br>";
        echo "Need to reset password.";
    }
} else {
    echo "❌ User not found!";
}
?>
