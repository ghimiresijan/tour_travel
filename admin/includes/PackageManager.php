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

    private function handleFileUpload(array $files): ?string {
        if (!isset($files['image']) || $files['image']['error'] !== UPLOAD_ERR_OK) {
            return null;
        }
        $tmpName = $files['image']['tmp_name'];
        $name = basename($files['image']['name']);
        $ext = strtolower(pathinfo($name, PATHINFO_EXTENSION));
        if (!in_array($ext, ['jpg', 'jpeg', 'png', 'webp'])) {
            return null;
        }
        $newName = uniqid('pkg_', true) . '.' . $ext;
        $uploadDir = __DIR__ . '/../../';
        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0755, true);
        }
        if (move_uploaded_file($tmpName, $uploadDir . $newName)) {
            return $newName;
        }
        return null;
    }

    public function addPackage(array $post, array $files = []): array {
        $result = ['error' => '', 'success' => ''];
        
        $name         = trim($post['name'] ?? '');
        $description  = trim($post['description'] ?? '');
        $location     = trim($post['location'] ?? '');
        $price        = (float)($post['price'] ?? 0);
        $duration     = (int)($post['duration_days'] ?? 0);
        $difficulty   = $post['difficulty'] ?? '';
        $max_altitude = !empty($post['max_altitude']) ? (int)$post['max_altitude'] : null;
        $image_url    = $this->handleFileUpload($files);
        if (!$image_url && function_exists('getCanonicalPackageImagePath')) {
            $image_url = getCanonicalPackageImagePath($name) ?? '';
        }

        $allowed_diff = ['easy', 'moderate', 'hard'];

        if (!$name || !$price || !$duration || !in_array($difficulty, $allowed_diff)) {
            $result['error'] = 'Please fill in all required fields correctly.';
        } else {
            $stmt = $this->pdo->prepare("
                INSERT INTO packages (name, description, location, price, duration_days, difficulty, max_altitude, image_url)
                VALUES (?, ?, ?, ?, ?, ?, ?, ?)
            ");
            $stmt->execute([$name, $description, $location, $price, $duration, $difficulty, $max_altitude, $image_url]);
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

    public function updatePackage(int $id, array $post, array $files = []): array {
        $result = ['error' => '', 'success' => '', 'pkg_data' => []];
        
        $name         = trim($post['name'] ?? '');
        $description  = trim($post['description'] ?? '');
        $location     = trim($post['location'] ?? '');
        $price        = (float)($post['price'] ?? 0);
        $duration_days = (int)($post['duration_days'] ?? 0);
        $difficulty   = $post['difficulty'] ?? '';
        $max_altitude = !empty($post['max_altitude']) ? (int)$post['max_altitude'] : null;
        $new_image = $this->handleFileUpload($files);

        $allowed_diff = ['easy', 'moderate', 'hard'];

        if (!$name || !$price || !$duration_days || !in_array($difficulty, $allowed_diff)) {
            $result['error'] = 'Please fill in all required fields correctly.';
        } else {
            if ($new_image) {
                $stmt = $this->pdo->prepare("
                    UPDATE packages
                    SET name=?, description=?, location=?, price=?, duration_days=?, difficulty=?, max_altitude=?, image_url=?
                    WHERE id=?
                ");
                $stmt->execute([$name, $description, $location, $price, $duration_days, $difficulty, $max_altitude, $new_image, $id]);
                $image_url = $new_image;
            } else {
                $stmt = $this->pdo->prepare("
                    UPDATE packages
                    SET name=?, description=?, location=?, price=?, duration_days=?, difficulty=?, max_altitude=?
                    WHERE id=?
                ");
                $stmt->execute([$name, $description, $location, $price, $duration_days, $difficulty, $max_altitude, $id]);
                // Keep an existing custom image; otherwise assign the canonical
                // image when the package name matches a known itinerary.
                $existing = $this->getPackage($id);
                $image_url = $existing['image_url'] ?? '';
                if (!$image_url && function_exists('getCanonicalPackageImagePath')) {
                    $image_url = getCanonicalPackageImagePath($name) ?? '';
                    if ($image_url) {
                        $saveImage = $this->pdo->prepare('UPDATE packages SET image_url = ? WHERE id = ?');
                        $saveImage->execute([$image_url, $id]);
                    }
                }
            }
            $result['success'] = 'Package updated successfully!';
            $result['pkg_data'] = compact('name','description','location','price','duration_days','difficulty','max_altitude','image_url');
        }
        return $result;
    }
}
