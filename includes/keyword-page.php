<?php
declare(strict_types=1);

require_once __DIR__ . '/config.php';
require_once __DIR__ . '/keywords.php';
require_once __DIR__ . '/head.php';
require_once __DIR__ . '/header.php';
require_once __DIR__ . '/footer.php';
require_once __DIR__ . '/pricing.php';
require_once __DIR__ . '/whatsapp.php';
require_once __DIR__ . '/schema.php';

/**
 * KEYWORD LANDING PAGE ENGINE
 *
 * Generates unique, content-rich pages for each keyword.
 * Each page pulls dynamic content blocks based on tags.
 */

function renderKeywordPage(string $dir, string $slug): void {
    $pages = KEYWORD_PAGES[$dir] ?? [];
    $page = $pages[$slug] ?? null;

    if (!$page) {
        http_response_code(404);
        return;
    }

    $countryCode = strtoupper($dir);
    $geo = GEO_CONFIG[$countryCode] ?? GEO_CONFIG[DEFAULT_GEO];
    $lang = $geo['lang'];
    $symbol = $geo['symbol'];
    $cat = $geo['cat'];
    $tags = $page['tags'] ?? [];

    // Render head
    echo renderHead([
        'title' => htmlspecialchars_decode($page['title']) . ' | SecureOnePlan',
        'description' => htmlspecialchars_decode($page['desc']),
        'canonical' => SITE_URL . '/' . $dir . '/s/' . $slug,
        'lang' => $lang,
        'keywords' => htmlspecialchars_decode($page['title']) . ', SecureOnePlan, IPTV ' . $geo['name'],
        'geo' => $geo,
        'page_type' => 'home',
    ]);

    echo renderHeader($geo, 'home');

    $h1 = htmlspecialchars($page['h1'], ENT_QUOTES, 'UTF-8');
    $ctaLink = htmlspecialchars(buildWhatsAppLink('Inquiry', $page['title'], $geo['name']), ENT_QUOTES, 'UTF-8');
    $ctaText = htmlspecialchars(t('cta', $lang), ENT_QUOTES, 'UTF-8');
    $features = t('features', $lang);

    // ── Hero Section ──
    echo '<section class="hero"><div class="container" style="text-align:center;">';
    echo '<h1 class="hero-title">' . $h1 . '</h1>';
    echo '<p class="hero-sub text-muted" style="max-width:700px;margin:0 auto 32px;">' . htmlspecialchars($page['desc'], ENT_QUOTES, 'UTF-8') . '</p>';
    echo '<a href="' . $ctaLink . '" target="_blank" rel="noopener noreferrer" class="hero-cta">';
    echo '<svg width="20" height="20" viewBox="0 0 24 24" fill="currentColor" style="vertical-align:middle;margin-right:8px;"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z"/></svg>';
    echo $ctaText . '</a>';
    echo '</div></section>';

    // ── Features Grid ──
    echo '<section class="container" style="padding:60px 0;">';
    echo '<div style="display:grid;grid-template-columns:repeat(auto-fill,minmax(280px,1fr));gap:20px;">';
    foreach ($features as $i => $feature) {
        $iconSvgs = [
            '<svg viewBox="0 0 24 24" width="24" height="24" fill="var(--accent)"><path d="M21 6h-7.59l3.29-3.29L16 2l-4 4-4-4-.71.71L10.59 6H3c-1.1 0-2 .9-2 2v12c0 1.1.9 2 2 2h18c1.1 0 2-.9 2-2V8c0-1.1-.9-2-2-2zm0 14H3V8h18v12z"/></svg>',
            '<svg viewBox="0 0 24 24" width="24" height="24" fill="var(--accent)"><path d="M12 17.27L18.18 21l-1.64-7.03L22 9.24l-7.19-.61L12 2 9.19 8.63 2 9.24l5.46 4.73L5.82 21z"/></svg>',
            '<svg viewBox="0 0 24 24" width="24" height="24" fill="var(--accent)"><path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm-2 15l-5-5 1.41-1.41L10 14.17l7.59-7.59L19 8l-9 9z"/></svg>',
            '<svg viewBox="0 0 24 24" width="24" height="24" fill="var(--accent)"><path d="M4 6H2v14c0 1.1.9 2 2 2h14v-2H4V6zm16-4H8c-1.1 0-2 .9-2 2v12c0 1.1.9 2 2 2h12c1.1 0 2-.9 2-2V4c0-1.1-.9-2-2-2zm0 14H8V4h12v12z"/></svg>',
            '<svg viewBox="0 0 24 24" width="24" height="24" fill="var(--accent)"><path d="M17 1.01L7 1c-1.1 0-2 .9-2 2v18c0 1.1.9 2 2 2h10c1.1 0 2-.9 2-2V3c0-1.1-.9-1.99-2-1.99zM17 19H7V5h10v14z"/></svg>',
            '<svg viewBox="0 0 24 24" width="24" height="24" fill="var(--accent)"><path d="M20 2H4c-1.1 0-1.99.9-1.99 2L2 22l4-4h14c1.1 0 2-.9 2-2V4c0-1.1-.9-2-2-2zm-7 12h-2v-2h2v2zm0-4h-2V6h2v4z"/></svg>',
        ];
        $icon = $iconSvgs[$i % count($iconSvgs)];
        $safeFeature = htmlspecialchars($feature, ENT_QUOTES, 'UTF-8');
        echo '<div style="background:var(--card-bg);border:1px solid var(--card-border);border-radius:var(--radius-sm);padding:24px;display:flex;align-items:center;gap:16px;">';
        echo $icon;
        echo '<span style="font-weight:500;">' . $safeFeature . '</span>';
        echo '</div>';
    }
    echo '</div></section>';

    // ── Content Blocks Based on Tags ──
    renderContentBlocks($tags, $geo, $lang, $page);

    // ── Pricing Section ──
    echo renderPricingGrid($geo);

    // ── FAQ Section (dynamic per page) ──
    renderKeywordFAQ($lang, $page, $geo);

    // ── Related Pages (Internal Linking) ──
    renderRelatedPages($dir, $slug, $pages);

    // ── Breadcrumb ──
    echo renderSchemaForKeywordPage($page, $dir, $slug, $geo);

    echo renderFooter($geo);
}

function renderContentBlocks(array $tags, array $geo, string $lang, array $page): void {
    $h1 = $page['h1'];

    // ── Stability / Anti-freeze Block ──
    if (array_intersect($tags, ['stability', 'antifreeze', 'server'])) {
        $titles = [
            'en' => 'Anti-Freeze Technology — Zero Buffering Guaranteed',
            'fr' => 'Technologie Anti-Freeze — Zéro Buffering Garanti',
            'es' => 'Tecnología Anti-Freeze — Cero Buffering Garantizado',
            'sv' => 'Anti-Freeze Teknik — Noll Buffring Garanterat',
            'nl' => 'Anti-Freeze Technologie — Nul Buffering Gegarandeerd',
            'de' => 'Anti-Freeze Technologie — Null Buffering Garantiert',
        ];
        $texts = [
            'en' => 'Our proprietary anti-freeze technology ensures uninterrupted streaming. With dedicated servers, load balancing, and smart CDN routing, you get crystal clear 4K quality 24/7. No buffering, no freezing, no matter how many viewers are online.',
            'fr' => 'Notre technologie anti-freeze propriétaire assure un streaming ininterrompu. Avec des serveurs dédiés, l\'équilibrage de charge et le routage CDN intelligent, vous obtenez une qualité 4K cristalline 24/7.',
            'es' => 'Nuestra tecnología anti-freeze propietaria garantiza streaming ininterrumpido. Con servidores dedicados, balanceo de carga y enrutamiento CDN inteligente, obtienes calidad 4K cristalina 24/7.',
            'sv' => 'Vår proprietära anti-freeze-teknik säkerställer oavbruten streaming. Med dedikerade servrar, lastbalansering och smart CDN-routing får du kristallklar 4K-kvalitet 24/7.',
            'nl' => 'Onze eigen anti-freeze technologie zorgt voor ononderbroken streaming. Met dedicated servers, load balancing en slim CDN-routing krijg je kristalheldere 4K kwaliteit 24/7.',
            'de' => 'Unsere proprietäre Anti-Freeze-Technologie sorgt für unterbrechungsfreies Streaming. Mit dedizierten Servern, Load Balancing und intelligentem CDN-Routing erhalten Sie kristallklare 4K-Qualität 24/7.',
        ];
        echo '<section class="container" style="padding:60px 0;">';
        echo '<h2 class="section-title">' . ($titles[$lang] ?? $titles['en']) . '</h2>';
        echo '<div style="background:var(--card-bg);border:1px solid var(--card-border);border-radius:var(--radius-sm);padding:32px;max-width:800px;margin:0 auto;">';
        echo '<p class="text-muted" style="font-size:1rem;line-height:1.8;">' . ($texts[$lang] ?? $texts['en']) . '</p>';
        echo '</div></section>';
    }

    // ── Sports Block ──
    if (array_intersect($tags, ['sports', 'football', 'live', 'nfl', 'nba', 'bundesliga', 'allsvenskan', 'eredivisie', 'hockey', 'ppv', 'ufc', 'champions', 'f1'])) {
        $titles = [
            'en' => 'Live Sports in 4K — Every League, Every Game',
            'fr' => 'Sports en Direct 4K — Tous les Championnats',
            'es' => 'Deportes en Directo 4K — Todas las Ligas',
            'sv' => 'Live Sport i 4K — Alla Ligor, Alla Matcher',
            'nl' => 'Live Sport in 4K — Alle Competities, Alle Wedstrijden',
            'de' => 'Live Sport in 4K — Alle Ligen, Alle Spiele',
        ];
        $sports = [
            'en' => ['NFL & College Football', 'NBA Basketball', 'MLB Baseball', 'NHL Hockey', 'MLS & World Soccer', 'UFC & PPV Events', 'Formula 1 & NASCAR', 'Tennis Grand Slams'],
            'fr' => ['Ligue 1 & Ligue 2', 'Champions League', 'beIN Sports & Canal+', 'Top 14 Rugby', 'Roland-Garros Tennis', 'Formule 1', 'NBA & NFL', 'Cyclisme Tour de France'],
            'es' => ['La Liga & Segunda División', 'Champions League', 'Copa del Rey', 'NBA & NFL', 'Fórmula 1', 'Tenis Grand Slam', 'MotoGP', 'Liga ACB Baloncesto'],
            'sv' => ['Allsvenskan & Superettan', 'SHL Hockey', 'Champions League', 'Premier League', 'Formel 1', 'Tennis Grand Slam', 'NBA & NFL', 'Skidsport & Vintersport'],
            'nl' => ['Eredivisie & KKD', 'Champions League', 'Ziggo Sport Channels', 'Formule 1', 'Tennis Grand Slams', 'Darts & Snooker', 'NBA & NFL', 'Wielrennen Tour de France'],
            'de' => ['Bundesliga & 2. Bundesliga', 'Champions League', 'DFB-Pokal', 'Sky & DAZN Channels', 'Formel 1', 'Tennis Grand Slams', 'NBA & NFL', 'Handball Bundesliga'],
        ];
        $sportsList = $sports[$lang] ?? $sports['en'];
        echo '<section class="container" style="padding:60px 0;">';
        echo '<h2 class="section-title">' . ($titles[$lang] ?? $titles['en']) . '</h2>';
        echo '<div style="display:grid;grid-template-columns:repeat(auto-fill,minmax(220px,1fr));gap:16px;">';
        foreach ($sportsList as $sport) {
            $safeSport = htmlspecialchars($sport, ENT_QUOTES, 'UTF-8');
            echo '<div style="background:var(--card-bg);border:1px solid var(--card-border);border-radius:var(--radius-sm);padding:20px;text-align:center;">';
            echo '<div style="font-size:1.5rem;margin-bottom:8px;">⚡</div>';
            echo '<span style="font-weight:500;font-size:0.95rem;">' . $safeSport . '</span>';
            echo '</div>';
        }
        echo '</div></section>';
    }

    // ── Devices / Setup Block ──
    if (array_intersect($tags, ['setup', 'devices', 'firestick', 'smarttv', 'android', 'samsung', 'nvidia', 'formuler', 'ios', 'mobile', 'smarters', 'tivimate', 'smartone'])) {
        $titles = [
            'en' => 'Compatible with All Your Devices',
            'fr' => 'Compatible avec Tous Vos Appareils',
            'es' => 'Compatible con Todos Tus Dispositivos',
            'sv' => 'Kompatibel med Alla Dina Enheter',
            'nl' => 'Compatibel met Al Uw Apparaten',
            'de' => 'Kompatibel mit Allen Ihren Geräten',
        ];
        $devices = ['Smart TV Samsung/LG', 'Amazon Fire TV Stick', 'Nvidia Shield Pro', 'Android TV Box', 'iPhone & iPad', 'PC & MAC', 'Formuler Z11', 'MAG & Enigma2'];
        $apps = ['TiviMate', 'IPTV Smarters Pro', 'IBO Player Pro', 'Smartone Player', 'Xtream Codes', 'GSE Smart IPTV', 'Perfect Player', 'VLC Player'];

        echo '<section class="container" style="padding:60px 0;">';
        echo '<h2 class="section-title">' . ($titles[$lang] ?? $titles['en']) . '</h2>';
        echo '<div style="display:grid;grid-template-columns:repeat(auto-fill,minmax(180px,1fr));gap:12px;margin-bottom:32px;">';
        foreach ($devices as $device) {
            echo '<div style="background:var(--card-bg);border:1px solid var(--card-border);border-radius:var(--radius-sm);padding:16px;text-align:center;font-size:0.9rem;font-weight:500;">' . htmlspecialchars($device, ENT_QUOTES, 'UTF-8') . '</div>';
        }
        echo '</div>';
        echo '<div style="display:flex;flex-wrap:wrap;justify-content:center;gap:12px;">';
        foreach ($apps as $app) {
            echo '<span style="background:rgba(0,122,255,0.1);border:1px solid rgba(0,122,255,0.3);border-radius:20px;padding:8px 20px;font-size:0.85rem;font-weight:500;color:var(--accent);">' . htmlspecialchars($app, ENT_QUOTES, 'UTF-8') . '</span>';
        }
        echo '</div></section>';
    }

    // ── VOD / Movies Block ──
    if (array_intersect($tags, ['vod', 'movies', 'series'])) {
        $titles = [
            'en' => '55,000+ Movies & Series — Updated Daily',
            'fr' => '55 000+ Films et Séries — Mis à Jour Quotidiennement',
            'es' => '55.000+ Películas y Series — Actualizado Diariamente',
            'sv' => '55 000+ Filmer och Serier — Uppdateras Dagligen',
            'nl' => '55.000+ Films en Series — Dagelijks Bijgewerkt',
            'de' => '55.000+ Filme und Serien — Täglich Aktualisiert',
        ];
        $genres = [
            'en' => ['Action & Thriller', 'Comedy', 'Drama', 'Sci-Fi', 'Horror', 'Romance', 'Documentary', 'Kids & Family', 'Anime', 'Reality TV'],
            'fr' => ['Action & Thriller', 'Comédie', 'Drame', 'Science-Fiction', 'Horreur', 'Romance', 'Documentaire', 'Enfants & Famille', 'Anime', 'Téléréalité'],
            'es' => ['Acción & Thriller', 'Comedia', 'Drama', 'Ciencia Ficción', 'Terror', 'Romance', 'Documental', 'Infantil & Familia', 'Anime', 'Reality TV'],
            'sv' => ['Action & Thriller', 'Komedi', 'Drama', 'Sci-Fi', 'Skräck', 'Romans', 'Dokumentär', 'Barn & Familj', 'Anime', 'Reality TV'],
            'nl' => ['Actie & Thriller', 'Komedie', 'Drama', 'Sci-Fi', 'Horror', 'Romantiek', 'Documentaire', 'Kinderen & Familie', 'Anime', 'Reality TV'],
            'de' => ['Action & Thriller', 'Komödie', 'Drama', 'Sci-Fi', 'Horror', 'Romantik', 'Dokumentation', 'Kinder & Familie', 'Anime', 'Reality TV'],
        ];
        echo '<section class="container" style="padding:60px 0;">';
        echo '<h2 class="section-title">' . ($titles[$lang] ?? $titles['en']) . '</h2>';
        echo '<div style="display:flex;flex-wrap:wrap;justify-content:center;gap:12px;">';
        foreach (($genres[$lang] ?? $genres['en']) as $genre) {
            echo '<span style="background:var(--card-bg);border:1px solid var(--card-border);border-radius:var(--radius-sm);padding:12px 24px;font-size:0.9rem;font-weight:500;">' . htmlspecialchars($genre, ENT_QUOTES, 'UTF-8') . '</span>';
        }
        echo '</div></section>';
    }

    // ── Comparison / Value Block ──
    if (array_intersect($tags, ['comparison', 'alternative', 'cheap', 'value', 'pricing'])) {
        $titles = [
            'en' => 'Why Choose SecureOnePlan?',
            'fr' => 'Pourquoi Choisir SecureOnePlan ?',
            'es' => '¿Por Qué Elegir SecureOnePlan?',
            'sv' => 'Varför Välja SecureOnePlan?',
            'nl' => 'Waarom Kiezen voor SecureOnePlan?',
            'de' => 'Warum SecureOnePlan Wählen?',
        ];
        $reasons = [
            'en' => ['40,000+ live channels worldwide', '55,000+ movies & series VOD', 'Crystal clear 4K & FHD quality', 'Anti-freeze technology — zero buffering', '24/7 WhatsApp customer support', 'Free 24-hour trial — no credit card', 'Multi-device: up to 3 simultaneous', 'Instant activation via WhatsApp'],
            'fr' => ['40 000+ chaînes en direct', '55 000+ films et séries VOD', 'Qualité 4K et FHD cristalline', 'Technologie anti-freeze — zéro buffering', 'Support client WhatsApp 24/7', 'Test gratuit 24h — sans carte bancaire', 'Multi-écran : jusqu\'à 3 simultanés', 'Activation instantanée via WhatsApp'],
            'es' => ['40.000+ canales en directo', '55.000+ películas y series VOD', 'Calidad 4K y FHD cristalina', 'Tecnología anti-freeze — cero buffering', 'Soporte 24/7 por WhatsApp', 'Prueba gratis 24h — sin tarjeta', 'Multi-dispositivo: hasta 3 simultáneos', 'Activación instantánea por WhatsApp'],
            'sv' => ['40 000+ livekanaler', '55 000+ filmer och serier', '4K och FHD kristallklar kvalitet', 'Anti-freeze teknik — noll buffring', '24/7 kundsupport via WhatsApp', 'Gratis 24h provperiod — inget kort', 'Multi-enhet: upp till 3 samtidigt', 'Omedelbar aktivering via WhatsApp'],
            'nl' => ['40.000+ live kanalen', '55.000+ films en series VOD', '4K en FHD kristalheldere kwaliteit', 'Anti-freeze technologie — nul buffering', '24/7 klantenservice via WhatsApp', 'Gratis 24u proefperiode — geen kaart', 'Multi-apparaat: tot 3 tegelijk', 'Directe activatie via WhatsApp'],
            'de' => ['40.000+ Live-Kanäle', '55.000+ Filme und Serien VOD', '4K und FHD kristallklare Qualität', 'Anti-Freeze Technologie — null Buffering', '24/7 Kundensupport via WhatsApp', 'Kostenloser 24h Test — keine Karte', 'Multi-Gerät: bis zu 3 gleichzeitig', 'Sofortige Aktivierung via WhatsApp'],
        ];
        $reasonList = $reasons[$lang] ?? $reasons['en'];
        echo '<section class="container" style="padding:60px 0;">';
        echo '<h2 class="section-title">' . ($titles[$lang] ?? $titles['en']) . '</h2>';
        echo '<div style="display:grid;grid-template-columns:repeat(auto-fill,minmax(300px,1fr));gap:16px;max-width:900px;margin:0 auto;">';
        foreach ($reasonList as $reason) {
            echo '<div style="display:flex;align-items:center;gap:12px;padding:16px;background:var(--card-bg);border:1px solid var(--card-border);border-radius:var(--radius-sm);">';
            echo '<svg viewBox="0 0 24 24" width="20" height="20" fill="#34C759"><path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm-2 15l-5-5 1.41-1.41L10 14.17l7.59-7.59L19 8l-9 9z"/></svg>';
            echo '<span style="font-size:0.95rem;">' . htmlspecialchars($reason, ENT_QUOTES, 'UTF-8') . '</span>';
            echo '</div>';
        }
        echo '</div></section>';
    }

    // ── Trial / WhatsApp Block ──
    if (array_intersect($tags, ['trial', 'whatsapp'])) {
        $titles = [
            'en' => 'Try Free for 24 Hours — No Risk',
            'fr' => 'Essayez Gratuitement 24 Heures — Sans Risque',
            'es' => 'Prueba Gratis 24 Horas — Sin Riesgo',
            'sv' => 'Testa Gratis i 24 Timmar — Utan Risk',
            'nl' => 'Probeer 24 Uur Gratis — Zonder Risico',
            'de' => 'Testen Sie 24 Stunden Kostenlos — Ohne Risiko',
        ];
        $steps = [
            'en' => ['Contact us on WhatsApp', 'Receive your free trial credentials', 'Install on your device', 'Enjoy 40,000+ channels in 4K'],
            'fr' => ['Contactez-nous sur WhatsApp', 'Recevez vos identifiants gratuits', 'Installez sur votre appareil', 'Profitez de 40 000+ chaînes en 4K'],
            'es' => ['Contáctanos por WhatsApp', 'Recibe tus credenciales gratis', 'Instala en tu dispositivo', 'Disfruta 40.000+ canales en 4K'],
            'sv' => ['Kontakta oss på WhatsApp', 'Få dina gratis inloggningsuppgifter', 'Installera på din enhet', 'Njut av 40 000+ kanaler i 4K'],
            'nl' => ['Neem contact op via WhatsApp', 'Ontvang uw gratis inloggegevens', 'Installeer op uw apparaat', 'Geniet van 40.000+ kanalen in 4K'],
            'de' => ['Kontaktieren Sie uns auf WhatsApp', 'Erhalten Sie Ihre kostenlosen Zugangsdaten', 'Installieren Sie auf Ihrem Gerät', 'Genießen Sie 40.000+ Kanäle in 4K'],
        ];
        $stepList = $steps[$lang] ?? $steps['en'];
        $ctaLink = htmlspecialchars(buildWhatsAppLink('Free Trial', '24h', $geo['name']), ENT_QUOTES, 'UTF-8');
        echo '<section class="container" style="padding:60px 0;text-align:center;">';
        echo '<h2 class="section-title">' . ($titles[$lang] ?? $titles['en']) . '</h2>';
        echo '<div style="display:flex;flex-wrap:wrap;justify-content:center;gap:24px;margin-bottom:32px;">';
        foreach ($stepList as $i => $step) {
            echo '<div style="background:var(--card-bg);border:1px solid var(--card-border);border-radius:var(--radius-sm);padding:24px;width:200px;text-align:center;">';
            echo '<div style="width:40px;height:40px;background:var(--accent);border-radius:50%;display:flex;align-items:center;justify-content:center;margin:0 auto 12px;font-weight:700;color:#fff;">' . ($i + 1) . '</div>';
            echo '<p style="font-size:0.9rem;font-weight:500;">' . htmlspecialchars($step, ENT_QUOTES, 'UTF-8') . '</p>';
            echo '</div>';
        }
        echo '</div>';
        echo '<a href="' . $ctaLink . '" target="_blank" rel="noopener noreferrer" class="hero-cta" style="display:inline-flex;align-items:center;gap:8px;">';
        echo '<svg width="20" height="20" viewBox="0 0 24 24" fill="currentColor"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z"/></svg>';
        echo htmlspecialchars(t('cta', $lang), ENT_QUOTES, 'UTF-8') . '</a>';
        echo '</section>';
    }
}

function renderKeywordFAQ(string $lang, array $page, array $geo): void {
    $faqs = [
        'en' => [
            ['q' => 'What is IPTV and how does it work?', 'a' => 'IPTV (Internet Protocol Television) delivers TV channels over the internet. You receive login credentials (Xtream Codes or M3U link) to configure in apps like TiviMate, IPTV Smarters Pro, or IBO Player on your device.'],
            ['q' => 'What devices are compatible?', 'a' => 'SecureOnePlan works on Smart TV (Samsung, LG), Amazon Fire TV Stick, Nvidia Shield, Android TV Box, iPhone, iPad, PC, MAC, MAG, Formuler Z11, and any device supporting IPTV apps.'],
            ['q' => 'Do you offer a free trial?', 'a' => 'Yes! Contact us on WhatsApp for a free 24-hour trial. No credit card required. Test the full service with 40,000+ channels.'],
            ['q' => 'How fast is setup?', 'a' => 'Activation is instant via WhatsApp. Our team guides you step-by-step. Most customers are watching within 5 minutes of payment.'],
            ['q' => 'Is there a money-back guarantee?', 'a' => 'Yes, we offer a satisfaction guarantee. If you experience any issues within the first 24 hours, contact us for a full refund.'],
        ],
        'fr' => [
            ['q' => "Qu'est-ce que l'IPTV et comment ça marche ?", 'a' => "L'IPTV diffuse les chaînes TV via internet. Vous recevez des identifiants (Xtream Codes ou lien M3U) à configurer dans des apps comme TiviMate, IPTV Smarters Pro ou IBO Player."],
            ['q' => 'Quels appareils sont compatibles ?', 'a' => 'SecureOnePlan fonctionne sur Smart TV (Samsung, LG), Fire TV Stick, Nvidia Shield, Android Box, iPhone, iPad, PC, MAC, MAG, Formuler Z11 et tout appareil supportant les apps IPTV.'],
            ['q' => 'Proposez-vous un essai gratuit ?', 'a' => 'Oui ! Contactez-nous sur WhatsApp pour un essai gratuit de 24h. Sans carte bancaire. Testez le service complet.'],
            ['q' => "L'activation est-elle rapide ?", 'a' => "L'activation est instantanée via WhatsApp. Notre équipe vous guide étape par étape. La plupart des clients regardent en moins de 5 minutes."],
            ['q' => 'Y a-t-il une garantie satisfait ou remboursé ?', 'a' => 'Oui, nous offrons une garantie satisfaction. Si vous rencontrez un problème dans les 24 premières heures, contactez-nous pour un remboursement complet.'],
        ],
        'es' => [
            ['q' => '¿Qué es IPTV y cómo funciona?', 'a' => 'IPTV transmite canales de TV por internet. Recibes credenciales (Xtream Codes o enlace M3U) para configurar en apps como TiviMate, IPTV Smarters Pro o IBO Player.'],
            ['q' => '¿Qué dispositivos son compatibles?', 'a' => 'SecureOnePlan funciona en Smart TV (Samsung, LG), Fire TV Stick, Nvidia Shield, Android Box, iPhone, iPad, PC, MAC, MAG, Formuler Z11 y cualquier dispositivo compatible con apps IPTV.'],
            ['q' => '¿Ofrecen prueba gratis?', 'a' => '¡Sí! Contáctanos por WhatsApp para una prueba gratis de 24 horas. Sin tarjeta de crédito. Prueba el servicio completo.'],
            ['q' => '¿La activación es rápida?', 'a' => 'La activación es instantánea por WhatsApp. Nuestro equipo te guía paso a paso. La mayoría de clientes están viendo en menos de 5 minutos.'],
            ['q' => '¿Hay garantía de devolución?', 'a' => 'Sí, ofrecemos garantía de satisfacción. Si experimentas algún problema en las primeras 24 horas, contáctanos para un reembolso completo.'],
        ],
        'sv' => [
            ['q' => 'Vad är IPTV och hur fungerar det?', 'a' => 'IPTV levererar TV-kanaler via internet. Du får inloggningsuppgifter (Xtream Codes eller M3U-länk) att konfigurera i appar som TiviMate, IPTV Smarters Pro eller IBO Player.'],
            ['q' => 'Vilka enheter är kompatibla?', 'a' => 'SecureOnePlan fungerar på Smart TV (Samsung, LG), Fire TV Stick, Nvidia Shield, Android TV Box, iPhone, iPad, PC, MAC, MAG, Formuler Z11 och alla IPTV-kompatibla enheter.'],
            ['q' => 'Erbjuder ni gratis provperiod?', 'a' => 'Ja! Kontakta oss på WhatsApp för en gratis 24-timmars provperiod. Inget kreditkort krävs. Testa hela tjänsten.'],
            ['q' => 'Hur snabb är aktiveringen?', 'a' => 'Aktiveringen sker omedelbart via WhatsApp. Vårt team guidar dig steg för steg. De flesta kunder tittar inom 5 minuter.'],
            ['q' => 'Finns det pengarna-tillbaka-garanti?', 'a' => 'Ja, vi erbjuder nöjdhetsgaranti. Om du upplever problem inom de första 24 timmarna, kontakta oss för full återbetalning.'],
        ],
        'nl' => [
            ['q' => 'Wat is IPTV en hoe werkt het?', 'a' => 'IPTV levert TV-kanalen via internet. U ontvangt inloggegevens (Xtream Codes of M3U-link) om te configureren in apps zoals TiviMate, IPTV Smarters Pro of IBO Player.'],
            ['q' => 'Welke apparaten zijn compatibel?', 'a' => 'SecureOnePlan werkt op Smart TV (Samsung, LG), Fire TV Stick, Nvidia Shield, Android Box, iPhone, iPad, PC, MAC, MAG, Formuler Z11 en alle IPTV-compatibele apparaten.'],
            ['q' => 'Bieden jullie een gratis proefperiode?', 'a' => 'Ja! Neem contact op via WhatsApp voor een gratis 24-uurs proefperiode. Geen creditcard nodig. Test de volledige service.'],
            ['q' => 'Hoe snel is de activatie?', 'a' => 'Activatie is direct via WhatsApp. Ons team begeleidt u stap voor stap. De meeste klanten kijken binnen 5 minuten.'],
            ['q' => 'Is er een geld-terug-garantie?', 'a' => 'Ja, we bieden een tevredenheidsgarantie. Als u problemen ondervindt binnen de eerste 24 uur, neem dan contact op voor volledige terugbetaling.'],
        ],
        'de' => [
            ['q' => 'Was ist IPTV und wie funktioniert es?', 'a' => 'IPTV liefert TV-Kanäle über das Internet. Sie erhalten Zugangsdaten (Xtream Codes oder M3U-Link) zur Konfiguration in Apps wie TiviMate, IPTV Smarters Pro oder IBO Player.'],
            ['q' => 'Welche Geräte sind kompatibel?', 'a' => 'SecureOnePlan funktioniert auf Smart TV (Samsung, LG), Fire TV Stick, Nvidia Shield, Android Box, iPhone, iPad, PC, MAC, MAG, Formuler Z11 und allen IPTV-kompatiblen Geräten.'],
            ['q' => 'Bieten Sie einen kostenlosen Test?', 'a' => 'Ja! Kontaktieren Sie uns auf WhatsApp für einen kostenlosen 24-Stunden-Test. Keine Kreditkarte nötig. Testen Sie den vollen Service.'],
            ['q' => 'Wie schnell ist die Aktivierung?', 'a' => 'Die Aktivierung erfolgt sofort über WhatsApp. Unser Team führt Sie Schritt für Schritt. Die meisten Kunden schauen innerhalb von 5 Minuten.'],
            ['q' => 'Gibt es eine Geld-zurück-Garantie?', 'a' => 'Ja, wir bieten eine Zufriedenheitsgarantie. Bei Problemen innerhalb der ersten 24 Stunden kontaktieren Sie uns für eine vollständige Rückerstattung.'],
        ],
    ];

    $langFaqs = $faqs[$lang] ?? $faqs['en'];
    $faqTitle = [
        'en' => 'Frequently Asked Questions',
        'fr' => 'Questions Fréquemment Posées',
        'es' => 'Preguntas Frecuentes',
        'sv' => 'Vanliga Frågor',
        'nl' => 'Veelgestelde Vragen',
        'de' => 'Häufig Gestellte Fragen',
    ];

    echo '<section class="container" style="padding:60px 0;">';
    echo '<h2 class="section-title">' . ($faqTitle[$lang] ?? $faqTitle['en']) . '</h2>';
    foreach ($langFaqs as $faq) {
        $safeQ = htmlspecialchars($faq['q'], ENT_QUOTES, 'UTF-8');
        $safeA = htmlspecialchars($faq['a'], ENT_QUOTES, 'UTF-8');
        echo '<details style="background:var(--card-bg);border:1px solid var(--card-border);border-radius:var(--radius-sm);margin-bottom:12px;padding:20px;cursor:pointer;">';
        echo '<summary style="font-weight:600;font-size:1rem;">' . $safeQ . '</summary>';
        echo '<p class="text-muted" style="margin-top:12px;font-size:0.9rem;">' . $safeA . '</p>';
        echo '</details>';
    }
    echo '</section>';

    // FAQ JSON-LD
    echo '<script type="application/ld+json">' . renderSchemaFAQ($langFaqs) . '</script>';
}

function renderRelatedPages(string $dir, string $currentSlug, array $pages): void {
    $related = [];
    $count = 0;
    foreach ($pages as $slug => $page) {
        if ($slug === $currentSlug) continue;
        $related[] = ['slug' => $slug, 'title' => $page['title']];
        if (++$count >= 6) break;
    }

    if (empty($related)) return;

    $titles = [
        'en' => 'Related Topics', 'fr' => 'Sujets Connexes', 'es' => 'Temas Relacionados',
        'sv' => 'Relaterade Ämnen', 'nl' => 'Gerelateerde Onderwerpen', 'de' => 'Verwandte Themen',
    ];
    $geo = GEO_CONFIG[strtoupper($dir)] ?? GEO_CONFIG[DEFAULT_GEO];
    $lang = $geo['lang'];

    echo '<section class="container" style="padding:60px 0;">';
    echo '<h2 class="section-title">' . ($titles[$lang] ?? $titles['en']) . '</h2>';
    echo '<div style="display:grid;grid-template-columns:repeat(auto-fill,minmax(300px,1fr));gap:16px;">';
    foreach ($related as $r) {
        $url = '/' . $dir . '/s/' . htmlspecialchars($r['slug'], ENT_QUOTES, 'UTF-8');
        $title = htmlspecialchars($r['title'], ENT_QUOTES, 'UTF-8');
        echo '<a href="' . $url . '" style="background:var(--card-bg);border:1px solid var(--card-border);border-radius:var(--radius-sm);padding:20px;text-decoration:none;color:var(--text);display:block;transition:border-color 0.3s;" onmouseover="this.style.borderColor=\'var(--accent)\'" onmouseout="this.style.borderColor=\'var(--card-border)\'">';
        echo '<span style="font-weight:500;">' . $title . '</span>';
        echo '<span style="display:block;color:var(--accent);font-size:0.85rem;margin-top:8px;">→</span>';
        echo '</a>';
    }
    echo '</div></section>';
}

function renderSchemaForKeywordPage(array $page, string $dir, string $slug, array $geo): string {
    $breadcrumbs = [
        ['name' => SITE_NAME, 'url' => SITE_URL],
        ['name' => $geo['name'], 'url' => SITE_URL . '/' . $dir . '/'],
        ['name' => $page['title'], 'url' => SITE_URL . '/' . $dir . '/s/' . $slug],
    ];
    return '<script type="application/ld+json">' . renderSchemaBreadcrumb($breadcrumbs) . '</script>';
}
