<?php
function out($msg) {
    if (php_sapi_name() === 'cli') {
        $msg = str_replace(['<br>', '<br/>', '<br />'], "\n", $msg);
        $msg = strip_tags($msg);
        echo $msg;
    } else {
        echo $msg;
    }
}

function loadEnv($path) {
    if (!file_exists($path)) return;
    $lines = file($path, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
    foreach ($lines as $line) {
        if (strpos(trim($line), '#') === 0) continue;
        list($name, $value) = explode('=', $line, 2);
        $name = trim($name); $value = trim($value);
        if (!array_key_exists($name, $_SERVER) && !array_key_exists($name, $_ENV)) {
            putenv(sprintf('%s=%s', $name, $value));
            $_ENV[$name] = $value; $_SERVER[$name] = $value;
        }
    }
}
loadEnv(__DIR__ . '/../.env');

$host   = getenv('DB_HOST')     ?: '127.0.0.1';
$port   = getenv('DB_PORT')     ?: '3306';
$user   = getenv('DB_USERNAME') ?: 'root';
$pass   = getenv('DB_PASSWORD') ?: '';
$dbname = getenv('DB_DATABASE') ?: 'nepaltravels';

$env_url = getenv('DATABASE_URL');
if ($env_url) {
    $parsed = parse_url($env_url);
    if ($parsed) {
        $host   = $parsed['host'] ?? $host;
        $port   = $parsed['port'] ?? $port;
        $user   = $parsed['user'] ?? $user;
        $pass   = $parsed['pass'] ?? $pass;
        $path   = trim($parsed['path'] ?? '', '/');
        if (!empty($path)) $dbname = $path;
    }
}

try {
    // Connect to MySQL server first without selecting a database (so we don't crash if it doesn't exist yet)
    $pdo = new PDO("mysql:host=$host;port=$port;charset=utf8mb4", $user, $pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    // Create the database if it does not exist
    $pdo->exec("CREATE DATABASE IF NOT EXISTS `$dbname` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");
    $pdo->exec("USE `$dbname`");
    
    out("✅ Connected to and selected database `$dbname`.<br><br>");

    /* ── users ─────────────────────────────────────────── */
    $pdo->exec("CREATE TABLE IF NOT EXISTS users (
        id         INT AUTO_INCREMENT PRIMARY KEY,
        name       VARCHAR(255) NOT NULL,
        email      VARCHAR(255) NOT NULL UNIQUE,
        phone      VARCHAR(50),
        password   VARCHAR(255) NOT NULL,
        role       ENUM('user','admin') DEFAULT 'user',
        is_blocked TINYINT(1) NOT NULL DEFAULT 0,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    )");
    try { $pdo->exec("ALTER TABLE users ADD COLUMN is_blocked TINYINT(1) NOT NULL DEFAULT 0"); } catch(PDOException $e) {}
    out("Table `users` ready.<br>");

    /* ── packages ──────────────────────────────────────── */
    $pdo->exec("CREATE TABLE IF NOT EXISTS packages (
        id            INT AUTO_INCREMENT PRIMARY KEY,
        name          VARCHAR(255) NOT NULL,
        description   TEXT,
        location      VARCHAR(255),
        duration_days INT NOT NULL,
        price         DECIMAL(10,2) NOT NULL,
        difficulty    ENUM('easy','moderate','hard') NOT NULL,
        max_altitude  INT,
        image_url     VARCHAR(255),
        created_at    TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    )");
    try { $pdo->exec("ALTER TABLE packages ADD COLUMN location VARCHAR(255) AFTER description"); } catch(PDOException $e) {}
    out("Table `packages` ready.<br>");

    /* ── bookings ──────────────────────────────────────── */
    $pdo->exec("CREATE TABLE IF NOT EXISTS bookings (
        id             INT AUTO_INCREMENT PRIMARY KEY,
        user_id        INT NOT NULL,
        package_id     INT NOT NULL,
        travelers      INT NOT NULL DEFAULT 1,
        travel_date    DATE NOT NULL,
        total_price    DECIMAL(10,2) NOT NULL,
        status         ENUM('pending','confirmed','cancelled') DEFAULT 'pending',
        payment_status ENUM('pending','paid','failed') DEFAULT 'pending',
        notes          TEXT,
        created_at     TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        updated_at     TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
        FOREIGN KEY (user_id)    REFERENCES users(id)    ON DELETE CASCADE,
        FOREIGN KEY (package_id) REFERENCES packages(id) ON DELETE CASCADE
    )");
    try { $pdo->exec("ALTER TABLE bookings ADD COLUMN payment_status ENUM('pending','paid','failed') DEFAULT 'pending' AFTER status"); } catch(PDOException $e) {}
    try { $pdo->exec("ALTER TABLE bookings ADD COLUMN notes TEXT AFTER payment_status"); } catch(PDOException $e) {}
    try { $pdo->exec("ALTER TABLE bookings ADD COLUMN updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP"); } catch(PDOException $e) {}
    out("Table `bookings` ready.<br><br>");

    /* ── seed admin ────────────────────────────────────── */
    $s = $pdo->prepare("SELECT id FROM users WHERE email = ?");
    $s->execute(['admin@nepal.com']);
    if (!$s->fetch()) {
        $pdo->prepare("INSERT INTO users (name,email,password,role) VALUES ('Admin','admin@nepal.com',?,'admin')")
            ->execute([password_hash('admin123', PASSWORD_DEFAULT)]);
        out("Admin created (admin@nepal.com / admin123).<br>");
    }

    /* ── seed user ─────────────────────────────────────── */
    $s = $pdo->prepare("SELECT id FROM users WHERE email = ?");
    $s->execute(['user@nepal.com']);
    if (!$s->fetch()) {
        $pdo->prepare("INSERT INTO users (name,email,password,role) VALUES ('Test User','user@nepal.com',?,'user')")
            ->execute([password_hash('user123', PASSWORD_DEFAULT)]);
        out("User created (user@nepal.com / user123).<br>");
    }

    /* ── seed packages ─────────────────────────────────── */
    if ($pdo->query("SELECT COUNT(*) FROM packages")->fetchColumn() == 0) {
        $pdo->exec("INSERT INTO packages (name,description,location,duration_days,price,difficulty,max_altitude,image_url) VALUES
        ('Everest Base Camp','Trek to the foot of the world\'s highest mountain with expert guides.','Khumbu Region, Solukhumbu',14,170000.00,'hard',5364,'https://images.unsplash.com/photo-1544735716-392fe2489ffa?w=400&auto=format&fit=crop&q=80'),
        ('Pokhara & Annapurna','Lakeside paradise with mountain views, paragliding, and peaceful vibes.','Pokhara, Gandaki',7,80000.00,'moderate',4130,'https://images.unsplash.com/photo-1589308078059-be1415eab4c3?w=400&auto=format&fit=crop&q=80'),
        ('Chitwan Jungle Safari','Wildlife safari, elephant bathing, and Tharu cultural experience.','Chitwan, Narayani',4,45000.00,'easy',415,'https://images.unsplash.com/photo-1593642532400-2682810df593?w=400&auto=format&fit=crop&q=80'),
        ('Lumbini Pilgrimage','Visit the birthplace of Lord Buddha and explore sacred monasteries.','Lumbini, Rupandehi',3,30000.00,'easy',150,'https://images.unsplash.com/photo-1626621341519-0de3e3a6b5f2?w=400&auto=format&fit=crop&q=80')");
        out("Sample packages inserted.<br>");
    }

    /* ── migrate existing USD prices to NPR ─────────────── */
    $pdo->exec("UPDATE packages SET price = price * 130 WHERE price < 2000");
    $pdo->exec("UPDATE bookings SET total_price = total_price * 130 WHERE total_price < 10000");
    out("Existing packages and bookings with USD prices migrated to NPR.<br>");

    out("<br>✅ Setup complete!<br>");
    if (php_sapi_name() !== 'cli') {
        echo "<a href='../index.php' style='font-family:sans-serif'>Homepage</a> &nbsp;|&nbsp;
              <a href='../admin/admin_dashboard.php' style='font-family:sans-serif'>Admin Dashboard</a>";
    }

} catch (PDOException $e) {
    if (php_sapi_name() === 'cli') {
        die("Setup failed: " . $e->getMessage() . "\n");
    } else {
        die("<b style='color:red'>Setup failed:</b> " . $e->getMessage());
    }
}


