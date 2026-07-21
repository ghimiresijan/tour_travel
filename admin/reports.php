<?php
require_once __DIR__ . '/../config/config.php';
requireAdmin();
require_once __DIR__ . '/includes/ReportManager.php';

$manager = new ReportManager($pdo);
$reportData = $manager->getReportData();

extract($reportData);

$pageTitle    = "Reports & Analytics";
$pageSubtitle = "Detailed charts and insights on sales, bookings, and destinations.";

// Load View
include __DIR__ . '/views/reports_view.php';
