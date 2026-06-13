<?php
// Compatibility loader so public/*.php can use `require_once 'config.php'`.
// This forwards to the project-level config which loads application settings.
require_once __DIR__ . '/../config.php';
?>
