<?php
declare(strict_types=1);

/**
 * ROOT INDEX
 * Redirects to the user's geo-detected country directory.
 */

require_once __DIR__ . '/includes/config.php';

$geo = getGeoConfig();
header('Location: ' . $geo['dir'], true, 302);
exit;
