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

$geo = GEO_CONFIG['US'];
$lang = 'en';

echo renderHead([
    'title' => 'IPTV Guides & Tutorials 2026 | SecureOnePlan Blog',
    'description' => 'Expert IPTV installation guides, app tutorials, troubleshooting tips. TiviMate, Smarters, IBO Player setup for all devices. Updated 2026.',
    'canonical' => SITE_URL . '/us/blog',
    'lang' => 'en',
    'keywords' => 'IPTV guide, IPTV tutorial, install IPTV, TiviMate guide, IPTV Smarters setup, IBO Player, IPTV Firestick, IPTV Smart TV, best IPTV apps 2026',
    'geo' => $geo,
    'page_type' => 'blog',
]);

echo renderHeader($geo, 'blog');
echo renderBlogListing($geo);
echo renderFooter($geo);
