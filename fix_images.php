<?php
require_once __DIR__ . '/config/config.php';

// One-off maintenance script. It is CLI-only unless an authenticated admin
// runs it intentionally; it never assigns random images to packages.
if (php_sapi_name() !== 'cli') {
    requireAdmin();
}

$packages = $pdo->query('SELECT id, name, image_url FROM packages')->fetchAll();
$update = $pdo->prepare('UPDATE packages SET image_url = ? WHERE id = ?');
$updated = 0;
$skipped = 0;

foreach ($packages as $package) {
    $canonicalPath = getCanonicalPackageImagePath($package['name'] ?? '');
    if ($canonicalPath === null) {
        $skipped++;
        echo "Skipped package {$package['id']} ({$package['name']}): no canonical image mapping\n";
        continue;
    }

    if ($package['image_url'] !== $canonicalPath) {
        $update->execute([$canonicalPath, $package['id']]);
        $updated++;
        echo "Updated package {$package['id']} ({$package['name']}) to {$canonicalPath}\n";
    }
}

echo "Done. Updated {$updated} package(s); skipped {$skipped} unmapped package(s).\n";
?>
