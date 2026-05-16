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

$geo = GEO_CONFIG['DE'];
$lang = 'de';

echo renderHead([
    'title' => 'IPTV Anleitungen &amp; Tutorials 2026 | SecureOnePlan Blog',
    'description' => 'IPTV Installationsanleitungen, TiviMate, Smarters, IBO Player Tutorials. Einrichtung auf allen Ger&auml;ten. Aktualisiert 2026.',
    'canonical' => SITE_URL . '/de/blog',
    'lang' => 'de',
    'keywords' => 'IPTV Anleitung, IPTV Tutorial, IPTV installieren, TiviMate Anleitung, IPTV Smarters einrichten, IBO Player, IPTV Firestick, beste IPTV Apps 2026',
    'geo' => $geo,
    'page_type' => 'blog',
]);

echo renderHeader($geo, 'blog');
echo renderBlogListing($geo);
echo renderFooter($geo);
