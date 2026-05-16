<?php
declare(strict_types=1);

/**
 * Blog Articles Registry — Metadata for all 20 articles
 * Language-agnostic. Content translations live in blog-content/{lang}/{id}.php
 */

define('BLOG_ARTICLES', [
    1 => [
        'slugs' => [
            'en' => 'how-to-install-tivimate-firestick',
            'fr' => 'installer-tivimate-firestick-guide',
            'es' => 'instalar-tivimate-firestick-guia',
            'de' => 'tivimate-firestick-installieren-anleitung',
            'sv' => 'installera-tivimate-firestick-guide',
            'nl' => 'tivimate-firestick-installeren-handleiding',
        ],
        'category' => 'tutorial',
        'date' => '2026-05-15',
        'reading_time' => 7,
        'gradient' => 'linear-gradient(135deg, #667eea, #764ba2)',
        'icon' => 'fire',
        'related' => [2, 3, 11],
    ],
    2 => [
        'slugs' => [
            'en' => 'iptv-smarters-pro-setup-guide',
            'fr' => 'configurer-iptv-smarters-pro-guide',
            'es' => 'configurar-iptv-smarters-pro-guia',
            'de' => 'iptv-smarters-pro-einrichten-anleitung',
            'sv' => 'iptv-smarters-pro-installationsguide',
            'nl' => 'iptv-smarters-pro-instellen-handleiding',
        ],
        'category' => 'tutorial',
        'date' => '2026-05-14',
        'reading_time' => 6,
        'gradient' => 'linear-gradient(135deg, #f093fb, #f5576c)',
        'icon' => 'app',
        'related' => [1, 3, 12],
    ],
    3 => [
        'slugs' => [
            'en' => 'ibo-player-pro-installation-guide',
            'fr' => 'ibo-player-pro-guide-installation',
            'es' => 'ibo-player-pro-guia-instalacion',
            'de' => 'ibo-player-pro-installationsanleitung',
            'sv' => 'ibo-player-pro-installationsguide',
            'nl' => 'ibo-player-pro-installatiehandleiding',
        ],
        'category' => 'tutorial',
        'date' => '2026-05-13',
        'reading_time' => 6,
        'gradient' => 'linear-gradient(135deg, #4facfe, #00f2fe)',
        'icon' => 'app',
        'related' => [1, 4, 5],
    ],
    4 => [
        'slugs' => [
            'en' => 'install-iptv-samsung-smart-tv',
            'fr' => 'installer-iptv-samsung-smart-tv',
            'es' => 'instalar-iptv-samsung-smart-tv',
            'de' => 'iptv-samsung-smart-tv-installieren',
            'sv' => 'installera-iptv-samsung-smart-tv',
            'nl' => 'iptv-samsung-smart-tv-installeren',
        ],
        'category' => 'tutorial',
        'date' => '2026-05-12',
        'reading_time' => 8,
        'gradient' => 'linear-gradient(135deg, #a18cd1, #fbc2eb)',
        'icon' => 'tv',
        'related' => [5, 3, 6],
    ],
    5 => [
        'slugs' => [
            'en' => 'install-iptv-lg-smart-tv',
            'fr' => 'installer-iptv-lg-smart-tv',
            'es' => 'instalar-iptv-lg-smart-tv',
            'de' => 'iptv-lg-smart-tv-installieren',
            'sv' => 'installera-iptv-lg-smart-tv',
            'nl' => 'iptv-lg-smart-tv-installeren',
        ],
        'category' => 'tutorial',
        'date' => '2026-05-11',
        'reading_time' => 7,
        'gradient' => 'linear-gradient(135deg, #fa709a, #fee140)',
        'icon' => 'tv',
        'related' => [4, 3, 6],
    ],
    6 => [
        'slugs' => [
            'en' => 'setup-iptv-android-box-guide',
            'fr' => 'configurer-iptv-android-box-guide',
            'es' => 'configurar-iptv-android-box-guia',
            'de' => 'iptv-android-box-einrichten-anleitung',
            'sv' => 'installera-iptv-android-box-guide',
            'nl' => 'iptv-android-box-instellen-handleiding',
        ],
        'category' => 'tutorial',
        'date' => '2026-05-10',
        'reading_time' => 6,
        'gradient' => 'linear-gradient(135deg, #43e97b, #38f9d7)',
        'icon' => 'box',
        'related' => [1, 9, 10],
    ],
    7 => [
        'slugs' => [
            'en' => 'watch-iptv-iphone-ipad-guide',
            'fr' => 'iptv-iphone-ipad-guide-complet',
            'es' => 'ver-iptv-iphone-ipad-guia',
            'de' => 'iptv-iphone-ipad-anleitung',
            'sv' => 'iptv-iphone-ipad-guide',
            'nl' => 'iptv-iphone-ipad-handleiding',
        ],
        'category' => 'tutorial',
        'date' => '2026-05-09',
        'reading_time' => 5,
        'gradient' => 'linear-gradient(135deg, #ffecd2, #fcb69f)',
        'icon' => 'mobile',
        'related' => [8, 3, 13],
    ],
    8 => [
        'slugs' => [
            'en' => 'iptv-windows-pc-setup-guide',
            'fr' => 'iptv-windows-pc-guide-installation',
            'es' => 'iptv-windows-pc-guia-instalacion',
            'de' => 'iptv-windows-pc-einrichten-anleitung',
            'sv' => 'iptv-windows-pc-installationsguide',
            'nl' => 'iptv-windows-pc-instellen-handleiding',
        ],
        'category' => 'tutorial',
        'date' => '2026-05-08',
        'reading_time' => 6,
        'gradient' => 'linear-gradient(135deg, #a1c4fd, #c2e9fb)',
        'icon' => 'pc',
        'related' => [7, 2, 11],
    ],
    9 => [
        'slugs' => [
            'en' => 'setup-iptv-mag-box-guide',
            'fr' => 'configurer-iptv-mag-box-guide',
            'es' => 'configurar-iptv-mag-box-guia',
            'de' => 'iptv-mag-box-einrichten-anleitung',
            'sv' => 'installera-iptv-mag-box-guide',
            'nl' => 'iptv-mag-box-instellen-handleiding',
        ],
        'category' => 'tutorial',
        'date' => '2026-05-07',
        'reading_time' => 7,
        'gradient' => 'linear-gradient(135deg, #d299c2, #fef9d7)',
        'icon' => 'box',
        'related' => [10, 6, 12],
    ],
    10 => [
        'slugs' => [
            'en' => 'formuler-z11-pro-iptv-setup',
            'fr' => 'formuler-z11-pro-configuration-iptv',
            'es' => 'formuler-z11-pro-configurar-iptv',
            'de' => 'formuler-z11-pro-iptv-einrichten',
            'sv' => 'formuler-z11-pro-iptv-installation',
            'nl' => 'formuler-z11-pro-iptv-instellen',
        ],
        'category' => 'tutorial',
        'date' => '2026-05-06',
        'reading_time' => 8,
        'gradient' => 'linear-gradient(135deg, #89f7fe, #66a6ff)',
        'icon' => 'box',
        'related' => [9, 6, 1],
    ],
    11 => [
        'slugs' => [
            'en' => 'm3u-playlist-iptv-setup-guide',
            'fr' => 'playlist-m3u-iptv-guide-configuration',
            'es' => 'lista-m3u-iptv-guia-configuracion',
            'de' => 'm3u-playlist-iptv-einrichten-anleitung',
            'sv' => 'm3u-spellista-iptv-installationsguide',
            'nl' => 'm3u-playlist-iptv-instellen-handleiding',
        ],
        'category' => 'guide',
        'date' => '2026-05-05',
        'reading_time' => 5,
        'gradient' => 'linear-gradient(135deg, #fddb92, #d1fdff)',
        'icon' => 'list',
        'related' => [12, 1, 2],
    ],
    12 => [
        'slugs' => [
            'en' => 'xtream-codes-iptv-setup-guide',
            'fr' => 'xtream-codes-iptv-guide-configuration',
            'es' => 'xtream-codes-iptv-guia-configuracion',
            'de' => 'xtream-codes-iptv-einrichten-anleitung',
            'sv' => 'xtream-codes-iptv-installationsguide',
            'nl' => 'xtream-codes-iptv-instellen-handleiding',
        ],
        'category' => 'guide',
        'date' => '2026-05-04',
        'reading_time' => 5,
        'gradient' => 'linear-gradient(135deg, #96fbc4, #f9f586)',
        'icon' => 'code',
        'related' => [11, 2, 1],
    ],
    13 => [
        'slugs' => [
            'en' => 'best-iptv-apps-2026-comparison',
            'fr' => 'meilleures-applications-iptv-2026-comparatif',
            'es' => 'mejores-aplicaciones-iptv-2026-comparativa',
            'de' => 'beste-iptv-apps-2026-vergleich',
            'sv' => 'basta-iptv-appar-2026-jamforelse',
            'nl' => 'beste-iptv-apps-2026-vergelijking',
        ],
        'category' => 'comparison',
        'date' => '2026-05-03',
        'reading_time' => 10,
        'gradient' => 'linear-gradient(135deg, #ff9a9e, #fecfef)',
        'icon' => 'compare',
        'related' => [1, 2, 3],
    ],
    14 => [
        'slugs' => [
            'en' => 'fix-iptv-buffering-issues-guide',
            'fr' => 'resoudre-problemes-buffering-iptv',
            'es' => 'solucionar-problemas-buffering-iptv',
            'de' => 'iptv-buffering-probleme-loesen',
            'sv' => 'losa-iptv-buffring-problem',
            'nl' => 'iptv-buffering-problemen-oplossen',
        ],
        'category' => 'troubleshooting',
        'date' => '2026-05-02',
        'reading_time' => 7,
        'gradient' => 'linear-gradient(135deg, #fbc2eb, #a6c1ee)',
        'icon' => 'fix',
        'related' => [16, 15, 13],
    ],
    15 => [
        'slugs' => [
            'en' => 'iptv-epg-guide-setup-tutorial',
            'fr' => 'guide-epg-iptv-configuration-tutoriel',
            'es' => 'guia-epg-iptv-configuracion-tutorial',
            'de' => 'iptv-epg-einrichten-tutorial',
            'sv' => 'iptv-epg-guide-installation-tutorial',
            'nl' => 'iptv-epg-gids-instellen-tutorial',
        ],
        'category' => 'guide',
        'date' => '2026-05-01',
        'reading_time' => 5,
        'gradient' => 'linear-gradient(135deg, #e0c3fc, #8ec5fc)',
        'icon' => 'epg',
        'related' => [1, 11, 14],
    ],
    16 => [
        'slugs' => [
            'en' => 'best-vpn-for-iptv-setup-guide',
            'fr' => 'meilleur-vpn-iptv-guide-configuration',
            'es' => 'mejor-vpn-iptv-guia-configuracion',
            'de' => 'bestes-vpn-iptv-einrichten-anleitung',
            'sv' => 'basta-vpn-iptv-installationsguide',
            'nl' => 'beste-vpn-iptv-instellen-handleiding',
        ],
        'category' => 'guide',
        'date' => '2026-04-30',
        'reading_time' => 8,
        'gradient' => 'linear-gradient(135deg, #30cfd0, #330867)',
        'icon' => 'vpn',
        'related' => [14, 13, 18],
    ],
    17 => [
        'slugs' => [
            'en' => 'iptv-vs-cable-tv-comparison-2026',
            'fr' => 'iptv-vs-television-cable-comparatif-2026',
            'es' => 'iptv-vs-television-cable-comparativa-2026',
            'de' => 'iptv-vs-kabelfernsehen-vergleich-2026',
            'sv' => 'iptv-vs-kabel-tv-jamforelse-2026',
            'nl' => 'iptv-vs-kabel-tv-vergelijking-2026',
        ],
        'category' => 'comparison',
        'date' => '2026-04-29',
        'reading_time' => 9,
        'gradient' => 'linear-gradient(135deg, #f5576c, #ff9a9e)',
        'icon' => 'compare',
        'related' => [13, 18, 20],
    ],
    18 => [
        'slugs' => [
            'en' => 'watch-live-sports-iptv-guide',
            'fr' => 'regarder-sport-direct-iptv-guide',
            'es' => 'ver-deportes-vivo-iptv-guia',
            'de' => 'live-sport-iptv-anleitung',
            'sv' => 'se-live-sport-iptv-guide',
            'nl' => 'live-sport-kijken-iptv-handleiding',
        ],
        'category' => 'guide',
        'date' => '2026-04-28',
        'reading_time' => 8,
        'gradient' => 'linear-gradient(135deg, #ff0844, #ffb199)',
        'icon' => 'sport',
        'related' => [17, 14, 1],
    ],
    19 => [
        'slugs' => [
            'en' => 'iptv-parental-controls-setup-guide',
            'fr' => 'controle-parental-iptv-guide-configuration',
            'es' => 'control-parental-iptv-guia-configuracion',
            'de' => 'iptv-kindersicherung-einrichten-anleitung',
            'sv' => 'iptv-foraldrakontroll-installationsguide',
            'nl' => 'iptv-ouderlijk-toezicht-instellen-handleiding',
        ],
        'category' => 'guide',
        'date' => '2026-04-27',
        'reading_time' => 5,
        'gradient' => 'linear-gradient(135deg, #ffecd2, #fcb69f)',
        'icon' => 'shield',
        'related' => [15, 14, 20],
    ],
    20 => [
        'slugs' => [
            'en' => 'record-iptv-streams-guide',
            'fr' => 'enregistrer-flux-iptv-guide',
            'es' => 'grabar-transmisiones-iptv-guia',
            'de' => 'iptv-streams-aufnehmen-anleitung',
            'sv' => 'spela-in-iptv-streams-guide',
            'nl' => 'iptv-streams-opnemen-handleiding',
        ],
        'category' => 'guide',
        'date' => '2026-04-26',
        'reading_time' => 6,
        'gradient' => 'linear-gradient(135deg, #667eea, #764ba2)',
        'icon' => 'record',
        'related' => [15, 19, 1],
    ],
]);

// Category translations
define('BLOG_CATEGORIES', [
    'tutorial' => ['en' => 'Tutorial', 'fr' => 'Tutoriel', 'es' => 'Tutorial', 'de' => 'Anleitung', 'sv' => 'Tutorial', 'nl' => 'Tutorial'],
    'guide' => ['en' => 'Guide', 'fr' => 'Guide', 'es' => 'Gu&iacute;a', 'de' => 'Ratgeber', 'sv' => 'Guide', 'nl' => 'Gids'],
    'comparison' => ['en' => 'Comparison', 'fr' => 'Comparatif', 'es' => 'Comparativa', 'de' => 'Vergleich', 'sv' => 'J&auml;mf&ouml;relse', 'nl' => 'Vergelijking'],
    'troubleshooting' => ['en' => 'Troubleshooting', 'fr' => 'D&eacute;pannage', 'es' => 'Soluci&oacute;n', 'de' => 'Fehlerbehebung', 'sv' => 'Fels&ouml;kning', 'nl' => 'Probleemoplossing'],
]);

/**
 * Find article by slug and language
 */
function findArticleBySlug(string $slug, string $lang): ?array {
    foreach (BLOG_ARTICLES as $id => $article) {
        if (($article['slugs'][$lang] ?? '') === $slug) {
            return array_merge($article, ['id' => $id]);
        }
    }
    return null;
}

/**
 * Load article content for a specific language
 */
function loadArticleContent(int $id, string $lang): ?array {
    $file = ROOT_DIR . "/includes/blog-content/{$lang}/{$id}.php";
    if (!file_exists($file)) return null;
    return include $file;
}

/**
 * Get all articles for a language, sorted by date desc
 */
function getAllArticles(string $lang): array {
    $articles = [];
    foreach (BLOG_ARTICLES as $id => $meta) {
        $content = loadArticleContent($id, $lang);
        if ($content) {
            $articles[] = array_merge($meta, ['id' => $id], $content);
        }
    }
    usort($articles, fn($a, $b) => strcmp($b['date'], $a['date']));
    return $articles;
}
