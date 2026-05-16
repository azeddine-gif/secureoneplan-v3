<?php
declare(strict_types=1);

// ─── Site Configuration ───
define('SITE_NAME', 'SecureOnePlan');
define('SITE_DOMAIN', 'secureoneplan.com');
define('SITE_URL', 'https://secureoneplan.com');
define('WHATSAPP_NUMBER', '33644650525');
define('SITE_YEAR', '2026');

// ─── Paths ───
define('ROOT_DIR', dirname(__DIR__));
define('INCLUDES_DIR', ROOT_DIR . '/includes');
define('ASSETS_DIR', ROOT_DIR . '/assets');
define('HEALED_LOG', ROOT_DIR . '/data/healed_links.json');
define('LEGACY_SITEMAP', ROOT_DIR . '/legacy-sitemap.xml');

// ─── Design Tokens ───
define('COLOR_BG', '#0a0a0a');
define('COLOR_ACCENT', '#007AFF');
define('COLOR_TEXT', '#f5f5f7');
define('COLOR_MUTED', '#86868b');
define('COLOR_CARD_BG', 'rgba(255,255,255,0.05)');

// ─── Geo / Pricing Configuration ───
define('GEO_CONFIG', [
    'FR' => ['dir' => '/fr/', 'lang' => 'fr', 'currency' => 'EUR', 'symbol' => "\u{20AC}", 'cat' => 1, 'locale' => 'fr_FR', 'name' => 'France', 'flag' => "\u{1F1EB}\u{1F1F7}"],
    'ES' => ['dir' => '/es/', 'lang' => 'es', 'currency' => 'EUR', 'symbol' => "\u{20AC}", 'cat' => 1, 'locale' => 'es_ES', 'name' => 'España', 'flag' => "\u{1F1EA}\u{1F1F8}"],
    'SE' => ['dir' => '/se/', 'lang' => 'sv', 'currency' => 'SEK', 'symbol' => 'kr', 'cat' => 2, 'locale' => 'sv_SE', 'name' => 'Sverige', 'flag' => "\u{1F1F8}\u{1F1EA}"],
    'US' => ['dir' => '/us/', 'lang' => 'en', 'currency' => 'USD', 'symbol' => '$',  'cat' => 3, 'locale' => 'en_US', 'name' => 'United States', 'flag' => "\u{1F1FA}\u{1F1F8}"],
    'NL' => ['dir' => '/nl/', 'lang' => 'nl', 'currency' => 'EUR', 'symbol' => "\u{20AC}", 'cat' => 1, 'locale' => 'nl_NL', 'name' => 'Nederland', 'flag' => "\u{1F1F3}\u{1F1F1}"],
    'DE' => ['dir' => '/de/', 'lang' => 'de', 'currency' => 'EUR', 'symbol' => "\u{20AC}", 'cat' => 1, 'locale' => 'de_DE', 'name' => 'Deutschland', 'flag' => "\u{1F1E9}\u{1F1EA}"],
]);

define('DEFAULT_GEO', 'FR'); // Safe default — EUR pricing, most neutral

// ─── Smart Geo Mapping (country code → site directory) ───
// Spanish-speaking countries → ES, French-speaking → FR, etc.
define('GEO_LANGUAGE_MAP', [
    // Spanish-speaking → ES
    'MX' => 'ES', 'AR' => 'ES', 'CO' => 'ES', 'CL' => 'ES', 'PE' => 'ES',
    'VE' => 'ES', 'EC' => 'ES', 'GT' => 'ES', 'CU' => 'ES', 'BO' => 'ES',
    'DO' => 'ES', 'HN' => 'ES', 'PY' => 'ES', 'SV' => 'ES', 'NI' => 'ES',
    'CR' => 'ES', 'PA' => 'ES', 'UY' => 'ES', 'PR' => 'ES', 'GQ' => 'ES',

    // French-speaking → FR
    'BE' => 'FR', 'CH' => 'FR', 'CA' => 'FR', 'SN' => 'FR', 'CI' => 'FR',
    'CM' => 'FR', 'MG' => 'FR', 'ML' => 'FR', 'BF' => 'FR', 'NE' => 'FR',
    'TD' => 'FR', 'GN' => 'FR', 'RW' => 'FR', 'BJ' => 'FR', 'HT' => 'FR',
    'TG' => 'FR', 'CG' => 'FR', 'CD' => 'FR', 'GA' => 'FR', 'DJ' => 'FR',
    'KM' => 'FR', 'LU' => 'FR', 'MC' => 'FR', 'MA' => 'FR', 'TN' => 'FR',
    'DZ' => 'FR',

    // German-speaking → DE
    'AT' => 'DE', 'LI' => 'DE',

    // Dutch-speaking → NL
    'SR' => 'NL', 'AW' => 'NL', 'CW' => 'NL', 'SX' => 'NL', 'BQ' => 'NL',

    // Nordic → SE
    'NO' => 'SE', 'DK' => 'SE', 'FI' => 'SE', 'IS' => 'SE',

    // English-speaking → US
    'GB' => 'US', 'AU' => 'US', 'NZ' => 'US', 'IE' => 'US', 'ZA' => 'US',
    'JM' => 'US', 'TT' => 'US', 'PH' => 'US', 'NG' => 'US', 'GH' => 'US',
    'KE' => 'US', 'IN' => 'US', 'PK' => 'US', 'SG' => 'US', 'MY' => 'US',
]);

// ─── Pricing Tiers (Multi-User) ───
define('PRICING', [
    1 => [ // CAT 1 - EUR
        ['users' => 1, 'prices' => ['1 Month' => 11.99, '3 Months' => 21.99, '6 Months' => 31.99, '12 Months' => 47.99]],
        ['users' => 2, 'prices' => ['1 Month' => 18.99, '3 Months' => 33.99, '6 Months' => 47.99, '12 Months' => 79.99]],
        ['users' => 3, 'prices' => ['1 Month' => 22.99, '3 Months' => 46.99, '6 Months' => 70.99, '12 Months' => 109.99]],
    ],
    2 => [ // CAT 2 - SEK
        ['users' => 1, 'prices' => ['1 Month' => 189.99, '3 Months' => 319.99, '6 Months' => 499.99, '12 Months' => 819.99]],
        ['users' => 2, 'prices' => ['1 Month' => 330.99, '3 Months' => 599.99, '6 Months' => 899.99, '12 Months' => 1499.99]],
        ['users' => 3, 'prices' => ['1 Month' => 499.99, '3 Months' => 899.99, '6 Months' => 1399.99, '12 Months' => 2599.99]],
    ],
    3 => [ // CAT 3 - USD
        ['users' => 1, 'prices' => ['1 Month' => 17.99, '3 Months' => 39.99, '6 Months' => 59.99, '12 Months' => 89.99]],
        ['users' => 2, 'prices' => ['1 Month' => 26.99, '3 Months' => 49.99, '6 Months' => 74.99, '12 Months' => 109.99]],
        ['users' => 3, 'prices' => ['1 Month' => 36.99, '3 Months' => 59.99, '6 Months' => 89.99, '12 Months' => 129.99]],
    ],
]);

// ─── Reseller Packages ───
define('RESELLER_PRICING', [
    ['credits' => 120, 'price' => 275,  'years' => 10, 'popular' => false],
    ['credits' => 240, 'price' => 500,  'years' => 20, 'popular' => false],
    ['credits' => 480, 'price' => 900,  'years' => 40, 'popular' => false],
    ['credits' => 600, 'price' => 1150, 'years' => 50, 'popular' => true],
]);

// ─── Translations ───
define('TRANSLATIONS', [
    'en' => [
        'hero_title' => 'Premium IPTV Streaming',
        'hero_subtitle' => 'Crystal-clear 4K streaming with 40,000+ channels worldwide. Anti-freeze technology. 24/7 uptime.',
        'cta' => 'Get Started Now',
        'pricing_title' => 'Choose Your Plan',
        'popular' => 'Most Popular',
        'per_month' => '/mo',
        'features' => ['40,000+ Live Channels', '4K & FHD Quality', 'Anti-Freeze Technology', '55,000+ VOD Library', 'All Devices Supported', '24/7 Customer Support'],
        'order_now' => 'Order via WhatsApp',
        'legacy_bridge' => 'You\'re viewing updated content from our archives. Explore our latest premium streaming plans below.',
        'blog_title' => 'Latest Guides & News',
        'reseller_title' => 'IPTV Reseller Program',
        'reseller_subtitle' => 'Start your own IPTV business with our white-label reseller panel.',
    ],
    'fr' => [
        'hero_title' => 'Streaming IPTV Premium',
        'hero_subtitle' => 'Streaming 4K cristallin avec plus de 40 000 chaînes dans le monde. Technologie anti-freeze. Disponibilité 24/7.',
        'cta' => 'Commencer Maintenant',
        'pricing_title' => 'Choisissez Votre Forfait',
        'popular' => 'Le Plus Populaire',
        'per_month' => '/mois',
        'features' => ['40 000+ Chaînes en Direct', 'Qualité 4K & FHD', 'Technologie Anti-Freeze', '55 000+ Bibliothèque VOD', 'Tous Appareils Supportés', 'Support Client 24/7'],
        'order_now' => 'Commander via WhatsApp',
        'legacy_bridge' => 'Vous consultez du contenu mis à jour de nos archives. Découvrez nos derniers forfaits de streaming premium ci-dessous.',
        'blog_title' => 'Derniers Guides & Actualités',
        'reseller_title' => 'Programme Revendeur IPTV',
        'reseller_subtitle' => 'Lancez votre propre entreprise IPTV avec notre panneau revendeur en marque blanche.',
    ],
    'es' => [
        'hero_title' => 'Streaming IPTV Premium',
        'hero_subtitle' => 'Streaming 4K cristalino con más de 40.000 canales en todo el mundo. Tecnología anti-congelamiento. Disponibilidad 24/7.',
        'cta' => 'Comenzar Ahora',
        'pricing_title' => 'Elige Tu Plan',
        'popular' => 'Más Popular',
        'per_month' => '/mes',
        'features' => ['40.000+ Canales en Vivo', 'Calidad 4K y FHD', 'Tecnología Anti-Freeze', '55.000+ Biblioteca VOD', 'Todos los Dispositivos', 'Soporte 24/7'],
        'order_now' => 'Pedir por WhatsApp',
        'legacy_bridge' => 'Estás viendo contenido actualizado de nuestros archivos. Descubre nuestros últimos planes de streaming premium a continuación.',
        'blog_title' => 'Últimas Guías y Noticias',
        'reseller_title' => 'Programa de Revendedor IPTV',
        'reseller_subtitle' => 'Inicia tu propio negocio IPTV con nuestro panel de revendedor de marca blanca.',
    ],
    'sv' => [
        'hero_title' => 'Premium IPTV-Streaming',
        'hero_subtitle' => 'Kristallklar 4K-streaming med 40 000+ kanaler världen över. Anti-freeze-teknik. 24/7 drifttid.',
        'cta' => 'Kom Igång Nu',
        'pricing_title' => 'Välj Ditt Abonnemang',
        'popular' => 'Mest Populär',
        'per_month' => '/mån',
        'features' => ['40 000+ Livekanaler', '4K & FHD Kvalitet', 'Anti-Freeze Teknik', '55 000+ VOD-bibliotek', 'Alla Enheter Stöds', '24/7 Kundsupport'],
        'order_now' => 'Beställ via WhatsApp',
        'legacy_bridge' => 'Du visar uppdaterat innehåll från vårt arkiv. Utforska våra senaste premium-streamingplaner nedan.',
        'blog_title' => 'Senaste Guider & Nyheter',
        'reseller_title' => 'IPTV Återförsäljarprogram',
        'reseller_subtitle' => 'Starta din egen IPTV-verksamhet med vår white-label återförsäljarpanel.',
    ],
    'nl' => [
        'hero_title' => 'Premium IPTV Streaming',
        'hero_subtitle' => 'Kristalheldere 4K-streaming met 40.000+ kanalen wereldwijd. Anti-freeze technologie. 24/7 uptime.',
        'cta' => 'Begin Nu',
        'pricing_title' => 'Kies Je Abonnement',
        'popular' => 'Meest Populair',
        'per_month' => '/mnd',
        'features' => ['40.000+ Live Kanalen', '4K & FHD Kwaliteit', 'Anti-Freeze Technologie', '55.000+ VOD Bibliotheek', 'Alle Apparaten Ondersteund', '24/7 Klantenservice'],
        'order_now' => 'Bestel via WhatsApp',
        'legacy_bridge' => 'U bekijkt bijgewerkte inhoud uit ons archief. Ontdek hieronder onze nieuwste premium streamingplannen.',
        'blog_title' => 'Laatste Gidsen & Nieuws',
        'reseller_title' => 'IPTV Reseller Programma',
        'reseller_subtitle' => 'Start je eigen IPTV-bedrijf met ons white-label reseller paneel.',
    ],
    'de' => [
        'hero_title' => 'Premium IPTV-Streaming',
        'hero_subtitle' => 'Kristallklares 4K-Streaming mit über 40.000 Kanälen weltweit. Anti-Freeze-Technologie. 24/7 Verfügbarkeit.',
        'cta' => 'Jetzt Starten',
        'pricing_title' => 'Wählen Sie Ihren Plan',
        'popular' => 'Am Beliebtesten',
        'per_month' => '/Mon.',
        'features' => ['40.000+ Live-Kanäle', '4K & FHD Qualität', 'Anti-Freeze Technologie', '55.000+ VOD-Bibliothek', 'Alle Geräte Unterstützt', '24/7 Kundensupport'],
        'order_now' => 'Über WhatsApp Bestellen',
        'legacy_bridge' => 'Sie sehen aktualisierte Inhalte aus unserem Archiv. Entdecken Sie unten unsere neuesten Premium-Streaming-Pläne.',
        'blog_title' => 'Neueste Anleitungen & Nachrichten',
        'reseller_title' => 'IPTV Reseller-Programm',
        'reseller_subtitle' => 'Starten Sie Ihr eigenes IPTV-Geschäft mit unserem White-Label-Reseller-Panel.',
    ],
]);

// ─── Helper Functions ───
function resolveCountryToSite(string $countryCode): string {
    $countryCode = strtoupper(trim($countryCode));
    // Direct match (FR, ES, SE, US, NL, DE)
    if (isset(GEO_CONFIG[$countryCode])) return $countryCode;
    // Language/region map (MX→ES, AT→DE, BE→FR, etc.)
    if (isset(GEO_LANGUAGE_MAP[$countryCode])) return GEO_LANGUAGE_MAP[$countryCode];
    // Unknown country → default
    return DEFAULT_GEO;
}

function detectCountry(): string {
    // 1. Cloudflare header (if proxied through CF)
    $country = $_SERVER['HTTP_CF_IPCOUNTRY'] ?? '';
    if ($country && strtoupper(trim($country)) !== 'XX') {
        return resolveCountryToSite($country);
    }

    // 2. Other proxy/CDN headers
    $country = $_SERVER['HTTP_X_COUNTRY_CODE'] ?? $_SERVER['GEOIP_COUNTRY_CODE'] ?? '';
    if ($country) {
        return resolveCountryToSite($country);
    }

    // 3. Free IP geolocation fallback (ip-api.com, no key needed)
    $ip = $_SERVER['HTTP_X_FORWARDED_FOR'] ?? $_SERVER['HTTP_X_REAL_IP'] ?? $_SERVER['REMOTE_ADDR'] ?? '';
    if (str_contains($ip, ',')) {
        $ip = trim(explode(',', $ip)[0]);
    }
    if ($ip && $ip !== '127.0.0.1' && $ip !== '::1') {
        $cacheFile = ROOT_DIR . '/data/geo_cache.json';
        $cache = [];
        if (file_exists($cacheFile)) {
            $cache = json_decode(file_get_contents($cacheFile), true) ?? [];
        }

        // Check cache first
        if (isset($cache[$ip]) && ($cache[$ip]['expires'] ?? 0) > time()) {
            return resolveCountryToSite($cache[$ip]['country']);
        }

        // Call free API
        $ctx = stream_context_create(['http' => ['timeout' => 2]]);
        $response = @file_get_contents("http://ip-api.com/json/{$ip}?fields=countryCode", false, $ctx);
        if ($response) {
            $data = json_decode($response, true);
            if (!empty($data['countryCode'])) {
                $country = strtoupper($data['countryCode']);
                $cache[$ip] = ['country' => $country, 'expires' => time() + 86400];
                if (count($cache) > 10000) {
                    $cache = array_slice($cache, -5000, null, true);
                }
                @file_put_contents($cacheFile, json_encode($cache), LOCK_EX);
                return resolveCountryToSite($country);
            }
        }
    }

    return DEFAULT_GEO;
}

function getGeoConfig(?string $countryOverride = null): array {
    $country = $countryOverride ?? detectCountry();
    return GEO_CONFIG[$country] ?? GEO_CONFIG[DEFAULT_GEO];
}

function t(string $key, ?string $lang = null) {
    $lang = $lang ?? getGeoConfig()['lang'];
    return TRANSLATIONS[$lang][$key] ?? TRANSLATIONS['en'][$key] ?? $key;
}

function formatPrice(float $price, string $symbol): string {
    if ($symbol === 'kr') {
        return number_format($price, 0) . ' kr';
    }
    return $symbol . number_format($price, 2);
}

function slugToTitle(string $slug): string {
    $slug = preg_replace('/\.(php|html?)$/i', '', $slug);
    $slug = str_replace(['-', '_', '/'], ' ', $slug);
    $slug = preg_replace('/\s+/', ' ', trim($slug));
    return ucwords($slug);
}
