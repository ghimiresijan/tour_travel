<?php

class PackageManager {
    private PDO $pdo;

    public function __construct(PDO $pdo) {
        $this->pdo = $pdo;
    }

    public function getPackages(): array {
        return $this->pdo->query("SELECT * FROM packages ORDER BY id DESC")->fetchAll();
    }

    public function deletePackage(int $id): void {
        try {
            $stmt = $this->pdo->prepare("DELETE FROM packages WHERE id = ?");
            $stmt->execute([$id]);
            $_SESSION['flash_success'] = "Trek package #{$id} has been deleted successfully.";
        } catch(Exception $e) {
            $_SESSION['flash_error'] = "Could not delete package. It might be associated with active customer bookings.";
        }
    }

    public function addPackage(array $post): array {
        $result = ['error' => '', 'success' => ''];
        
        $name         = trim($post['name'] ?? '');
        $description  = trim($post['description'] ?? '');
        $price        = (float)($post['price'] ?? 0);
        $duration     = (int)($post['duration_days'] ?? 0);
        $difficulty   = $post['difficulty'] ?? '';
        $max_altitude = !empty($post['max_altitude']) ? (int)$post['max_altitude'] : null;
        $image_url    = trim($post['image_url'] ?? '');

        $allowed_diff = ['easy', 'moderate', 'hard'];

        if (!$name || !$price || !$duration || !in_array($difficulty, $allowed_diff)) {
            $result['error'] = 'Please fill in all required fields correctly.';
        } else {
            $stmt = $this->pdo->prepare("
                INSERT INTO packages (name, description, price, duration_days, difficulty, max_altitude, image_url)
                VALUES (?, ?, ?, ?, ?, ?, ?)
            ");
            $stmt->execute([$name, $description, $price, $duration, $difficulty, $max_altitude, $image_url]);
            $result['success'] = 'Package added successfully!';
        }
        return $result;
    }

    public function getPackage(int $id): ?array {
        $stmt = $this->pdo->prepare("SELECT * FROM packages WHERE id = ?");
        $stmt->execute([$id]);
        $pkg = $stmt->fetch();
        return $pkg ?: null;
    }

    public function updatePackage(int $id, array $post): array {
        $result = ['error' => '', 'success' => '', 'pkg_data' => []];
        
        $name         = trim($post['name'] ?? '');
        $description  = trim($post['description'] ?? '');
        $price        = (float)($post['price'] ?? 0);
        $duration_days = (int)($post['duration_days'] ?? 0);
        $difficulty   = $post['difficulty'] ?? '';
        $max_altitude = !empty($post['max_altitude']) ? (int)$post['max_altitude'] : null;
        $image_url    = trim($post['image_url'] ?? '');

        $allowed_diff = ['easy', 'moderate', 'hard'];

        if (!$name || !$price || !$duration_days || !in_array($difficulty, $allowed_diff)) {
            $result['error'] = 'Please fill in all required fields correctly.';
        } else {
            $stmt = $this->pdo->prepare("
                UPDATE packages
                SET name=?, description=?, price=?, duration_days=?, difficulty=?, max_altitude=?, image_url=?
                WHERE id=?
            ");
            $stmt->execute([$name, $description, $price, $duration_days, $difficulty, $max_altitude, $image_url, $id]);
            $result['success'] = 'Package updated successfully!';
            $result['pkg_data'] = compact('name','description','price','duration_days','difficulty','max_altitude','image_url');
        }
        return $result;
    }
}
