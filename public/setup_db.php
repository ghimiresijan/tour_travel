<?php
$host = 'pj6cf3akzhroy78pw21ot75u';
$port = '3306';
$user = 'sijan';
$pass = 'sijan123';
$dbname = 'nepaltravels';

// Check if Coolify injected the DATABASE_URL environment variable
$env_url = getenv('DATABASE_URL');
if ($env_url) {
    $parsed = parse_url($env_url);
    if ($parsed) {
        $host = $parsed['host'] ?? $host;
        $port = $parsed['port'] ?? $port;
        $user = $parsed['user'] ?? $user;
        $pass = $parsed['pass'] ?? $pass;
    }
}

try {
    // Connect without DB name to create it first
    $pdo = new PDO("mysql:host=$host;port=$port;charset=utf8mb4", $user, $pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    echo "Connected to MySQL server successfully.<br>";

    // Create database
    $pdo->exec("CREATE DATABASE IF NOT EXISTS `$dbname` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");
    echo "Database `$dbname` created or already exists.<br>";

    // Use the database
    $pdo->exec("USE `$dbname`");

    // Create users table
    $pdo->exec("CREATE TABLE IF NOT EXISTS users (
        id INT AUTO_INCREMENT PRIMARY KEY,
        name VARCHAR(255) NOT NULL,
        email VARCHAR(255) NOT NULL UNIQUE,
        phone VARCHAR(50),
        password VARCHAR(255) NOT NULL,
        role ENUM('user', 'admin') DEFAULT 'user',
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    )");
    echo "Table `users` created or already exists.<br>";

    // Create packages table
    $pdo->exec("CREATE TABLE IF NOT EXISTS packages (
        id INT AUTO_INCREMENT PRIMARY KEY,
        name VARCHAR(255) NOT NULL,
        description TEXT,
        duration_days INT NOT NULL,
        price DECIMAL(10,2) NOT NULL,
        difficulty ENUM('easy', 'moderate', 'hard') NOT NULL,
        max_altitude INT,
        image_url VARCHAR(255),
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    )");
    echo "Table `packages` created or already exists.<br>";

    // Create bookings table
    $pdo->exec("CREATE TABLE IF NOT EXISTS bookings (
        id INT AUTO_INCREMENT PRIMARY KEY,
        user_id INT NOT NULL,
        package_id INT NOT NULL,
        travelers INT NOT NULL DEFAULT 1,
        travel_date DATE NOT NULL,
        total_price DECIMAL(10,2) NOT NULL,
        status ENUM('pending', 'confirmed', 'cancelled') DEFAULT 'pending',
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
        FOREIGN KEY (package_id) REFERENCES packages(id) ON DELETE CASCADE
    )");
    echo "Table `bookings` created or already exists.<br>";

    // Insert admin user if not exists
    $stmt = $pdo->prepare("SELECT id FROM users WHERE email = ?");
    $stmt->execute(['admin@nepaltravels.com']);
    if (!$stmt->fetch()) {
        $hash = password_hash('admin123', PASSWORD_DEFAULT);
        $insert = $pdo->prepare("INSERT INTO users (name, email, password, role) VALUES ('Admin', 'admin@nepaltravels.com', ?, 'admin')");
        $insert->execute([$hash]);
        echo "Admin user created (admin@nepaltravels.com / admin123).<br>";
    }

    // Insert dummy packages if none exist
    $stmt = $pdo->query("SELECT COUNT(*) FROM packages");
    if ($stmt->fetchColumn() == 0) {
        $pdo->exec("INSERT INTO packages (name, description, duration_days, price, difficulty, max_altitude, image_url) VALUES 
        ('Everest Base Camp', 'Trek to the foot of the world\\'s highest mountain with expert guides.', 14, 1299.00, 'hard', 5364, 'https://images.unsplash.com/photo-1544735716-392fe2489ffa?ixlib=rb-4.0.3&auto=format&fit=crop&w=400&q=80'),
        ('Pokhara & Annapurna', 'Lakeside paradise with mountain views, paragliding, and peaceful vibes.', 7, 599.00, 'moderate', 4130, 'https://images.unsplash.com/photo-1589308078059-be1415eab4c3?ixlib=rb-4.0.3&auto=format&fit=crop&w=400&q=80'),
        ('Chitwan Jungle Safari', 'Wildlife safari, elephant bathing, and Tharu cultural experience.', 4, 349.00, 'easy', 415, 'https://images.unsplash.com/photo-1593642532400-2682810df593?ixlib=rb-4.0.3&auto=format&fit=crop&w=400&q=80'),
        ('Lumbini Pilgrimage', 'Visit the birthplace of Lord Buddha and explore sacred monasteries.', 3, 249.00, 'easy', 150, 'https://images.unsplash.com/photo-1626621341519-0de3e3a6b5f2?ixlib=rb-4.0.3&auto=format&fit=crop&w=400&q=80')
        ");
        echo "Sample packages inserted.<br>";
    }

    echo "<h2>Setup completed successfully!</h2>";
    echo "<a href='index.php'>Go to Homepage</a>";

} catch (PDOException $e) {
    die("Setup failed: " . $e->getMessage());
}
