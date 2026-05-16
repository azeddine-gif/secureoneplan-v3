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

$geo = GEO_CONFIG['ES'];
$lang = 'es';

echo renderHead([
    'title' => 'Gu&iacute;as y Tutoriales IPTV 2026 | Blog SecureOnePlan',
    'description' => 'Gu&iacute;as de instalaci&oacute;n IPTV, tutoriales TiviMate, Smarters, IBO Player. Configuraci&oacute;n en todos los dispositivos. Actualizado 2026.',
    'canonical' => SITE_URL . '/es/blog',
    'lang' => 'es',
    'keywords' => 'gu&iacute;a IPTV, tutorial IPTV, instalar IPTV, configurar IPTV Smarters, IBO Player, IPTV Firestick, IPTV Smart TV, mejores apps IPTV 2026',
    'geo' => $geo,
    'page_type' => 'blog',
]);

echo renderHeader($geo, 'blog');
echo renderBlogListing($geo);
echo renderFooter($geo);
