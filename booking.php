<?php
/**
 * Legacy entry point. The booking feature now lives in booking/booking.php
 * (uses the current database schema and shared includes). This file is kept
 * only so old bookmarks/links don't 404, and simply forwards the request.
 */
require_once __DIR__ . '/config/config.php';

$query = $_SERVER['QUERY_STRING'] ?? '';
header('Location: ' . rtrim(SITE_URL, '/') . '/booking/booking.php' . ($query ? '?' . $query : ''));
exit();
