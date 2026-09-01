<?php
// One-off migration script (already run; kept for reference). Modifies
// project source files, so it must never be reachable by the public.
require_once __DIR__ . '/config/config.php';
if (php_sapi_name() !== 'cli') {
    requireAdmin();
}

$filesToProcess = [
    // Admin files -> append to admin.css
    'admin/view_booking.php' => 'admin.css',
    'admin/views/bookings_view.php' => 'admin.css',
    'admin/views/login_view.php' => 'admin.css',
    'admin/views/reports_view.php' => 'admin.css',
    'admin/views/payments_view.php' => 'admin.css',

    // Public files -> append to style.css
    'views/home_view.php' => 'style.css',
    'packages/views/trek_detail_view.php' => 'style.css',
    'booking/payment_success.php' => 'style.css',
    'auth/login.php' => 'style.css',
    'booking/pay.php' => 'style.css',
    'booking/payment_failure.php' => 'style.css',
];

foreach ($filesToProcess as $file => $targetCss) {
    if (!file_exists($file)) continue;

    $content = file_get_contents($file);
    if (preg_match('/<style>(.*?)<\/style>/s', $content, $matches)) {
        $cssToAppend = "\n/* Extracted from {$file} */\n" . trim($matches[1]) . "\n";
        
        $cssFile = 'assets/css/' . $targetCss;
        file_put_contents($cssFile, $cssToAppend, FILE_APPEND);
        
        // Remove the style block
        $content = preg_replace('/<style>.*?<\/style>/s', '', $content, 1);
        file_put_contents($file, $content);
        
        echo "Processed {$file} -> {$targetCss}\n";
    }
}
echo "Done!\n";
