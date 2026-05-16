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

$geo = GEO_CONFIG['FR'];
$lang = 'fr';

echo renderHead([
    'title' => 'Guides &amp; Tutoriels IPTV 2026 | Blog SecureOnePlan',
    'description' => 'Guides d\'installation IPTV, tutoriels TiviMate, Smarters, IBO Player. Configuration sur tous les appareils. Mis &agrave; jour 2026.',
    'canonical' => SITE_URL . '/fr/blog',
    'lang' => 'fr',
    'keywords' => 'guide IPTV, tutoriel IPTV, installer IPTV, guide TiviMate, configurer IPTV Smarters, IBO Player, IPTV Firestick, IPTV Smart TV, meilleures apps IPTV 2026',
    'geo' => $geo,
    'page_type' => 'blog',
]);

echo renderHeader($geo, 'blog');
echo renderBlogListing($geo);
echo renderFooter($geo);
