<?php
$content = file_get_contents('user/views/dashboard_view.php');
if (preg_match('/<style>(.*?)<\/style>/s', $content, $matches)) {
    file_put_contents('assets/css/user_dashboard.css', trim($matches[1]));
    echo "Extracted CSS. ";
    
    // remove it from the file
    $content = str_replace("<style>\n" . $matches[1] . "\n</style>", '<link rel="stylesheet" href="../assets/css/user_dashboard.css">', $content);
    // fallback if exact match fails
    $content = preg_replace('/<style>.*?<\/style>/s', '<link rel="stylesheet" href="../assets/css/user_dashboard.css">', $content, 1);
    file_put_contents('user/views/dashboard_view.php', $content);
    echo "Updated dashboard_view.php\n";
} else {
    echo "No style tag found.\n";
}
