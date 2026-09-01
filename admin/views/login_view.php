<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Admin Portal - Nepal Travels</title>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@tabler/icons-webfont@latest/dist/tabler-icons.min.css">
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
<link rel="stylesheet" href="../assets/css/admin.css">

</head>
<body>

<div class="admin-login-wrapper">
    <div class="login-card">
        <div class="login-header">
            <h2>Admin Portal</h2>
            <p>Secure System Access</p>
        </div>
        
        <?php if($error): ?>
        <div class="alert-error">
            <i class="ti ti-alert-circle"></i>
            <?php echo htmlspecialchars($error); ?>
        </div>
        <?php endif; ?>
        
        <div class="demo-info">
            <strong>🔑 Admin Credentials:</strong><br>
            admin@nepal.com / admin123
        </div>

        <form method="POST">
            <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars($_SESSION['csrf_token']); ?>">
            <div class="form-group">
                <label>Email Address</label>
                <input type="email" name="email" class="form-input" placeholder="admin@nepal.com" required value="<?php echo isset($_POST['email']) ? htmlspecialchars($_POST['email']) : ''; ?>">
            </div>
            
            <div class="form-group">
                <label>Password</label>
                <input type="password" name="password" class="form-input" placeholder="••••••••" required>
            </div>
            
            <button type="submit" class="btn-login">Authenticate</button>
        </form>
    </div>
    
    <a href="../index.php" class="back-link">← Return to Main Website</a>
</div>

</body>
</html>
