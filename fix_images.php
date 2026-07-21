<?php
require_once __DIR__ . '/config/config.php';

$images = [
    'Tyler-Kara-EBC.jpg.webp',
    'Lumbini-Nepal.jpg',
    'Maya-Devi-Temple-Birthplace-of-Buddha-Lumbini-Nepal.webp',
    'nepal-pokhara-1.jpg',
    'nepal-pokhara-4.jpg',
    'nepal-pokhara-5.jpg',
    'istockphoto-497272907-612x612.webp',
    'istockphoto-990183540-612x612.webp',
    'International-Gautami-Nuns-Temple-in-Lumbini-Nepal-birthplace-of-Buddha-Siddhartha-Gautama-1024x772.webp'
];

$pkgs = $pdo->query('SELECT id, name FROM packages')->fetchAll();

foreach ($pkgs as $pkg) {
    // Pick a random image from the local list
    $randomImage = $images[array_rand($images)];
    $pdo->query("UPDATE packages SET image_url = '{$randomImage}' WHERE id = {$pkg['id']}");
    echo "Updated package {$pkg['id']} to use {$randomImage}\n";
}
echo "Done!\n";
