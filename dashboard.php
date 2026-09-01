<?php
/**
 * Legacy entry point. The user dashboard now lives in user/dashboard.php
 * (pulls real data from the database via UserDashboardManager). This file is
 * kept only so old bookmarks/links don't 404, and simply forwards the request.
 */
require_once __DIR__ . '/config/config.php';

header('Location: ' . rtrim(SITE_URL, '/') . '/user/dashboard.php');
exit();
