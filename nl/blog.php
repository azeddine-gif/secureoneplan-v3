<?php
declare(strict_types=1);

require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/geo.php';
require_once __DIR__ . '/../includes/head.php';
require_once __DIR__ . '/../includes/header.php';
require_once __DIR__ . '/../includes/footer.php';
require_once __DIR__ . '/../includes/blog-articles.php';
require_once __DIR__ . '/../includes/blog-listing.php';
require_once __DIR__ . '/../includes/whatsapp.php';

$geo = GEO_CONFIG['NL'];
$lang = 'nl';

echo renderHead([
    'title' => 'IPTV Handleidingen &amp; Tutorials 2026 | SecureOnePlan Blog',
    'description' => 'IPTV installatiehandleidingen, TiviMate, Smarters, IBO Player tutorials. Instellen op alle apparaten. Bijgewerkt 2026.',
    'canonical' => SITE_URL . '/nl/blog',
    'lang' => 'nl',
    'keywords' => 'IPTV handleiding, IPTV tutorial, IPTV installeren, TiviMate handleiding, IPTV Smarters instellen, IBO Player, IPTV Firestick, beste IPTV apps 2026',
    'geo' => $geo,
    'page_type' => 'blog',
]);

echo renderHeader($geo, 'blog');
echo renderBlogListing($geo);
echo renderFooter($geo);
