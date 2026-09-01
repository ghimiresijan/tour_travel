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
// Database initialization may create tables and seed demo credentials. Allow
// browser execution only when an explicit setup token is configured.
if (php_sapi_name() !== 'cli') {
    $configuredToken = (string) (getenv('SETUP_TOKEN') ?: '');
    $providedToken = (string) ($_GET['token'] ?? $_POST['token'] ?? '');
    if ($configuredToken === '' || strlen($configuredToken) < 16 || !hash_equals($configuredToken, $providedToken)) {
        http_response_code(403);
        exit('Database setup is available from the command line, or with a valid SETUP_TOKEN.');
    }
}

/**
 * Column-existence check via INFORMATION_SCHEMA. Needed because older
 * installs of this project used a simpler schema (e.g. packages.days instead
 * of packages.duration_days, bookings.booking_date instead of
 * bookings.travel_date, no total_price/payment_status columns at all).
 * Every rename/add below checks first so this script is safe to re-run on a
 * fresh database, an already-migrated database, or a legacy database.
 */
function columnExists(PDO $pdo, string $dbname, string $table, string $column): bool {
    $stmt = $pdo->prepare("
        SELECT COUNT(*) FROM INFORMATION_SCHEMA.COLUMNS
        WHERE TABLE_SCHEMA = ? AND TABLE_NAME = ? AND COLUMN_NAME = ?
    ");
    $stmt->execute([$dbname, $table, $column]);
    return (bool)$stmt->fetchColumn();
}

$host   = getenv('DB_HOST')     ?: '127.0.0.1';
$port   = getenv('DB_PORT')     ?: '3306';
$user   = getenv('DB_USERNAME') ?: 'root';
$pass   = getenv('DB_PASSWORD') ?: '';
$dbname = getenv('DB_DATABASE') ?: 'nepaltravels';

$env_url = getenv('DATABASE_URL');
$hasExplicitDatabaseSettings = getenv('DB_DATABASE') !== false || getenv('DB_USERNAME') !== false;
if ($env_url && !$hasExplicitDatabaseSettings) {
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

if (!preg_match('/^[A-Za-z0-9_]+$/', $dbname)) {
    $message = 'DB_DATABASE must contain only letters, numbers, and underscores.';
    if (php_sapi_name() === 'cli') {
        fwrite(STDERR, $message . PHP_EOL);
    } else {
        http_response_code(400);
        echo htmlspecialchars($message, ENT_QUOTES, 'UTF-8');
    }
    exit(1);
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
    if (!columnExists($pdo, $dbname, 'users', 'phone')) {
        $pdo->exec("ALTER TABLE users ADD COLUMN phone VARCHAR(50) AFTER email");
    }
    if (!columnExists($pdo, $dbname, 'users', 'is_blocked')) {
        $pdo->exec("ALTER TABLE users ADD COLUMN is_blocked TINYINT(1) NOT NULL DEFAULT 0");
    }
    out("Table `users` ready.<br>");

    /* ── contact messages ──────────────────────────────── */
    $pdo->exec("CREATE TABLE IF NOT EXISTS contact_messages (
        id INT AUTO_INCREMENT PRIMARY KEY,
        user_id INT NULL,
        name VARCHAR(255) NOT NULL,
        email VARCHAR(255) NOT NULL,
        phone VARCHAR(50) NULL,
        message TEXT NOT NULL,
        status ENUM('new','read','closed') NOT NULL DEFAULT 'new',
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        read_at TIMESTAMP NULL,
        CONSTRAINT fk_contact_user FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE SET NULL,
        INDEX idx_contact_status (status),
        INDEX idx_contact_created (created_at)
    )");
    out("Table `contact_messages` ready.<br>");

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

    // Legacy column renames (older installs used `days` / `image` instead of
    // `duration_days` / `image_url`).
    if (columnExists($pdo, $dbname, 'packages', 'days') && !columnExists($pdo, $dbname, 'packages', 'duration_days')) {
        $pdo->exec("ALTER TABLE packages CHANGE COLUMN days duration_days INT NOT NULL");
        out("Migrated `packages.days` &rarr; `packages.duration_days`.<br>");
    }
    if (columnExists($pdo, $dbname, 'packages', 'image') && !columnExists($pdo, $dbname, 'packages', 'image_url')) {
        $pdo->exec("ALTER TABLE packages CHANGE COLUMN image image_url VARCHAR(255)");
        out("Migrated `packages.image` &rarr; `packages.image_url`.<br>");
    }
    if (!columnExists($pdo, $dbname, 'packages', 'location')) {
        $pdo->exec("ALTER TABLE packages ADD COLUMN location VARCHAR(255) AFTER description");
    }
    if (!columnExists($pdo, $dbname, 'packages', 'max_altitude')) {
        $pdo->exec("ALTER TABLE packages ADD COLUMN max_altitude INT AFTER difficulty");
    }
    if (!columnExists($pdo, $dbname, 'packages', 'created_at')) {
        $pdo->exec("ALTER TABLE packages ADD COLUMN created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP");
    }
    // Normalize difficulty values so the lowercase checks used across the app
    // ('easy','moderate','hard') keep working even if legacy rows used
    // capitalized free text ('Hard', 'Moderate', 'Easy'). Comparing to LOWER()
    // directly is unreliable here because VARCHAR columns default to a
    // case-insensitive collation, so this UPDATE is run unconditionally
    // (harmless no-op if values are already lowercase).
    $pdo->exec("UPDATE packages SET difficulty = LOWER(difficulty)");

    // Keep package imagery deterministic. Older installs may contain a random
    // local filename or the old laptop photo URL for Chitwan. Match known
    // itineraries by name and point them to the local assets shipped with the
    // project; unknown/custom packages keep their existing image.
    $packageImages = [
        'everest'   => 'assets/img/packages/everest-base-camp.webp',
        'base camp' => 'assets/img/packages/everest-base-camp.webp',
        'annapurna' => 'assets/img/packages/pokhara-annapurna.jpg',
        'pokhara'   => 'assets/img/packages/pokhara-annapurna.jpg',
        'chitwan'   => 'assets/img/packages/chitwan-jungle-safari.jpg',
        'jungle'    => 'assets/img/packages/chitwan-jungle-safari.jpg',
        'safari'    => 'assets/img/packages/chitwan-jungle-safari.jpg',
        'lumbini'   => 'assets/img/packages/lumbini-pilgrimage.jpg',
        'buddha'    => 'assets/img/packages/lumbini-pilgrimage.jpg',
        'pilgrimage'=> 'assets/img/packages/lumbini-pilgrimage.jpg',
    ];

    $allPackages = $pdo->query("SELECT id, name, image_url FROM packages")->fetchAll();
    $fix = $pdo->prepare("UPDATE packages SET image_url = ? WHERE id = ?");
    $fixedCount = 0;
    foreach ($allPackages as $row) {
        $replacement = null;
        $packageName = strtolower((string) ($row['name'] ?? ''));
        foreach ($packageImages as $keyword => $path) {
            if (strpos($packageName, $keyword) !== false) {
                $replacement = $path;
                break;
            }
        }
        if ($replacement !== null && $row['image_url'] !== $replacement) {
            $fix->execute([$replacement, $row['id']]);
            $fixedCount++;
        }
    }
    if ($fixedCount > 0) {
        out("Updated {$fixedCount} package image(s) to name-matched local assets.<br>");
    }
    out("Table `packages` ready.<br>");

    /* ── wishlists ─────────────────────────────────────── */
    $pdo->exec("CREATE TABLE IF NOT EXISTS wishlists (
        id         INT AUTO_INCREMENT PRIMARY KEY,
        user_id    INT NOT NULL,
        package_id INT NOT NULL,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        UNIQUE KEY uq_wishlist_user_package (user_id, package_id),
        FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
        FOREIGN KEY (package_id) REFERENCES packages(id) ON DELETE CASCADE
    )");
    out("Table `wishlists` ready.<br>");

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

    // Legacy rename: older installs used `booking_date` instead of `travel_date`.
    if (columnExists($pdo, $dbname, 'bookings', 'booking_date') && !columnExists($pdo, $dbname, 'bookings', 'travel_date')) {
        $pdo->exec("ALTER TABLE bookings CHANGE COLUMN booking_date travel_date DATE NOT NULL");
        out("Migrated `bookings.booking_date` &rarr; `bookings.travel_date`.<br>");
    }

    // `total_price` can't be added as NOT NULL directly if rows already exist,
    // so add it nullable, backfill it from packages.price * travelers, then
    // lock it down to NOT NULL.
    if (!columnExists($pdo, $dbname, 'bookings', 'total_price')) {
        $pdo->exec("ALTER TABLE bookings ADD COLUMN total_price DECIMAL(10,2) NULL AFTER travel_date");
        $pdo->exec("
            UPDATE bookings b
            JOIN packages p ON p.id = b.package_id
            SET b.total_price = p.price * b.travelers
            WHERE b.total_price IS NULL
        ");
        $pdo->exec("UPDATE bookings SET total_price = 0 WHERE total_price IS NULL");
        $pdo->exec("ALTER TABLE bookings MODIFY COLUMN total_price DECIMAL(10,2) NOT NULL");
        out("Added and backfilled `bookings.total_price` from package price &times; travelers.<br>");
    }

    if (!columnExists($pdo, $dbname, 'bookings', 'payment_status')) {
        $pdo->exec("ALTER TABLE bookings ADD COLUMN payment_status ENUM('pending','paid','failed') DEFAULT 'pending' AFTER status");
    }
    if (!columnExists($pdo, $dbname, 'bookings', 'notes')) {
        $pdo->exec("ALTER TABLE bookings ADD COLUMN notes TEXT AFTER payment_status");
    }
    if (!columnExists($pdo, $dbname, 'bookings', 'updated_at')) {
        $pdo->exec("ALTER TABLE bookings ADD COLUMN updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP");
    }
    // Legacy installs sometimes stored status as free text outside the
    // ('pending','confirmed','cancelled') set expected elsewhere in the app.
    $pdo->exec("UPDATE bookings SET status = 'pending' WHERE status NOT IN ('pending','confirmed','cancelled')");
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
        ('Everest Base Camp','Trek to the foot of the world\'s highest mountain with expert guides.','Khumbu Region, Solukhumbu',14,170000.00,'hard',5364,'assets/img/packages/everest-base-camp.webp'),
        ('Pokhara & Annapurna','Lakeside paradise with mountain views, paragliding, and peaceful vibes.','Pokhara, Gandaki',7,80000.00,'moderate',4130,'assets/img/packages/pokhara-annapurna.jpg'),
        ('Chitwan Jungle Safari','Wildlife safari, elephant bathing, and Tharu cultural experience.','Chitwan, Narayani',4,45000.00,'easy',415,'assets/img/packages/chitwan-jungle-safari.jpg'),
        ('Lumbini Pilgrimage','Visit the birthplace of Lord Buddha and explore sacred monasteries.','Lumbini, Rupandehi',3,30000.00,'easy',150,'assets/img/packages/lumbini-pilgrimage.jpg')");
        out("Sample packages inserted.<br>");
    }

    /* ── migrate existing USD prices to NPR ─────────────── */
    $pdo->exec("UPDATE packages SET price = price * 130 WHERE price < 2000");
    $pdo->exec("UPDATE bookings SET total_price = total_price * 130 WHERE total_price > 0 AND total_price < 10000");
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
