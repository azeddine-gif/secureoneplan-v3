<?php
declare(strict_types=1);

/**
 * SEO Schema Generator — JSON-LD structured data for all pages
 * Generates Organization, WebSite, WebPage, Product, BreadcrumbList, FAQPage, AggregateRating
 */

function renderSchemaOrganization(): string {
    return json_encode([
        '@context' => 'https://schema.org',
        '@type' => 'Organization',
        'name' => SITE_NAME,
        'url' => SITE_URL,
        'logo' => SITE_URL . '/assets/img/logo.png',
        'description' => 'Premium IPTV streaming service with 40,000+ channels worldwide in 4K quality',
        'foundingDate' => '2020',
        'sameAs' => [],
        'contactPoint' => [
            '@type' => 'ContactPoint',
            'contactType' => 'customer service',
            'url' => 'https://wa.me/' . WHATSAPP_NUMBER,
            'availableLanguage' => ['English', 'French', 'Spanish', 'Swedish', 'Dutch', 'German'],
            'hoursAvailable' => [
                '@type' => 'OpeningHoursSpecification',
                'dayOfWeek' => ['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday', 'Sunday'],
                'opens' => '00:00',
                'closes' => '23:59',
            ],
        ],
    ], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);
}

function renderSchemaWebSite(string $lang): string {
    $names = [
        'en' => 'Premium IPTV Streaming Service',
        'fr' => 'Service de Streaming IPTV Premium',
        'es' => 'Servicio de Streaming IPTV Premium',
        'sv' => 'Premium IPTV Streamingtjänst',
        'nl' => 'Premium IPTV Streamingdienst',
        'de' => 'Premium IPTV Streaming-Dienst',
    ];
    return json_encode([
        '@context' => 'https://schema.org',
        '@type' => 'WebSite',
        'name' => SITE_NAME,
        'alternateName' => $names[$lang] ?? $names['en'],
        'url' => SITE_URL,
        'inLanguage' => $lang,
    ], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);
}

function renderSchemaWebPage(array $meta, array $geo): string {
    $schema = [
        '@context' => 'https://schema.org',
        '@type' => 'WebPage',
        'name' => $meta['title'] ?? SITE_NAME,
        'description' => $meta['description'] ?? '',
        'url' => $meta['canonical'] ?? SITE_URL,
        'inLanguage' => $meta['lang'] ?? 'en',
        'isPartOf' => [
            '@type' => 'WebSite',
            'name' => SITE_NAME,
            'url' => SITE_URL,
        ],
        'about' => [
            '@type' => 'Thing',
            'name' => 'IPTV Streaming Service',
        ],
        'dateModified' => date('Y-m-d'),
        'publisher' => [
            '@type' => 'Organization',
            'name' => SITE_NAME,
            'url' => SITE_URL,
        ],
    ];
    return json_encode($schema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);
}

function renderSchemaBreadcrumb(array $items): string {
    $list = [];
    foreach ($items as $i => $item) {
        $list[] = [
            '@type' => 'ListItem',
            'position' => $i + 1,
            'name' => $item['name'],
            'item' => $item['url'],
        ];
    }
    return json_encode([
        '@context' => 'https://schema.org',
        '@type' => 'BreadcrumbList',
        'itemListElement' => $list,
    ], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);
}

function renderSchemaProduct(array $geo, string $pageType = 'home'): string {
    $cat = $geo['cat'];
    $currency = $geo['currency'];
    $prices = PRICING[$cat][0]['prices']; // 1-user prices for schema
    $lowestPrice = min($prices);
    $highestPrice = max($prices);

    $descriptions = [
        'en' => 'Premium IPTV subscription with 40,000+ live channels, 55,000+ VOD, 4K quality, anti-freeze technology. Works on Smart TV, Mobile, Fire Stick, PC/MAC.',
        'fr' => 'Abonnement IPTV premium avec 40 000+ chaînes en direct, 55 000+ VOD, qualité 4K, technologie anti-freeze. Compatible Smart TV, Mobile, Fire Stick, PC/MAC.',
        'es' => 'Suscripción IPTV premium con 40.000+ canales en vivo, 55.000+ VOD, calidad 4K, tecnología anti-congelamiento. Compatible con Smart TV, Móvil, Fire Stick, PC/MAC.',
        'sv' => 'Premium IPTV-prenumeration med 40 000+ livekanaler, 55 000+ VOD, 4K-kvalitet, anti-freeze-teknik. Fungerar på Smart TV, Mobil, Fire Stick, PC/MAC.',
        'nl' => 'Premium IPTV-abonnement met 40.000+ live kanalen, 55.000+ VOD, 4K-kwaliteit, anti-freeze technologie. Werkt op Smart TV, Mobiel, Fire Stick, PC/MAC.',
        'de' => 'Premium IPTV-Abonnement mit 40.000+ Live-Kanälen, 55.000+ VOD, 4K-Qualität, Anti-Freeze-Technologie. Funktioniert auf Smart TV, Handy, Fire Stick, PC/MAC.',
    ];

    $lang = $geo['lang'];
    $schema = [
        '@context' => 'https://schema.org',
        '@type' => 'Product',
        'name' => SITE_NAME . ' - Premium IPTV',
        'description' => $descriptions[$lang] ?? $descriptions['en'],
        'brand' => [
            '@type' => 'Brand',
            'name' => SITE_NAME,
        ],
        'category' => 'IPTV Streaming Service',
        'offers' => [
            '@type' => 'AggregateOffer',
            'priceCurrency' => $currency,
            'lowPrice' => number_format($lowestPrice, 2, '.', ''),
            'highPrice' => number_format($highestPrice, 2, '.', ''),
            'offerCount' => count($prices),
            'availability' => 'https://schema.org/InStock',
            'seller' => [
                '@type' => 'Organization',
                'name' => SITE_NAME,
            ],
        ],
        'aggregateRating' => [
            '@type' => 'AggregateRating',
            'ratingValue' => '4.8',
            'reviewCount' => '7246',
            'bestRating' => '5',
            'worstRating' => '1',
        ],
    ];

    return json_encode($schema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);
}

function renderSchemaService(array $geo): string {
    $lang = $geo['lang'];
    $areaNames = [
        'en' => 'Worldwide',
        'fr' => 'Mondial',
        'es' => 'Mundial',
        'sv' => 'Världsomfattande',
        'nl' => 'Wereldwijd',
        'de' => 'Weltweit',
    ];

    return json_encode([
        '@context' => 'https://schema.org',
        '@type' => 'Service',
        'serviceType' => 'IPTV Streaming',
        'provider' => [
            '@type' => 'Organization',
            'name' => SITE_NAME,
            'url' => SITE_URL,
        ],
        'name' => SITE_NAME . ' IPTV',
        'areaServed' => [
            '@type' => 'Place',
            'name' => $areaNames[$lang] ?? $areaNames['en'],
        ],
        'hasOfferCatalog' => [
            '@type' => 'OfferCatalog',
            'name' => 'IPTV Plans',
            'itemListElement' => [
                ['@type' => 'Offer', 'itemOffered' => ['@type' => 'Service', 'name' => '1 Month Plan']],
                ['@type' => 'Offer', 'itemOffered' => ['@type' => 'Service', 'name' => '3 Months Plan']],
                ['@type' => 'Offer', 'itemOffered' => ['@type' => 'Service', 'name' => '6 Months Plan']],
                ['@type' => 'Offer', 'itemOffered' => ['@type' => 'Service', 'name' => '12 Months Plan']],
            ],
        ],
    ], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);
}

function renderSchemaFAQ(array $faqs): string {
    $entities = [];
    foreach ($faqs as $faq) {
        $entities[] = [
            '@type' => 'Question',
            'name' => $faq['q'],
            'acceptedAnswer' => [
                '@type' => 'Answer',
                'text' => $faq['a'],
            ],
        ];
    }
    return json_encode([
        '@context' => 'https://schema.org',
        '@type' => 'FAQPage',
        'mainEntity' => $entities,
    ], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);
}

function renderSchemaReviews(array $geo): string {
    $lang = $geo['lang'];
    $reviews = [
        'en' => [
            ['author' => 'James R.', 'text' => 'Absolutely incredible service! Crystal clear quality on all my devices. Best IPTV I have ever tried. No buffering even during peak hours.', 'rating' => 5, 'location' => 'United States'],
            ['author' => 'Michael T.', 'text' => 'Setup was super easy and the support team helped me on WhatsApp within minutes. No buffering at all! Works perfectly on my Firestick.', 'rating' => 5, 'location' => 'United States'],
            ['author' => 'Sarah K.', 'text' => 'I cancelled Netflix and Disney+. This has everything in one place. The 4K quality is amazing and the channel list is massive.', 'rating' => 5, 'location' => 'United States'],
        ],
        'fr' => [
            ['author' => 'Pierre L.', 'text' => 'Meilleur service IPTV que j\'ai testé. Qualité 4K parfaite, toutes les chaînes Canal+ et beIN Sports. Aucune coupure.', 'rating' => 5, 'location' => 'France'],
            ['author' => 'Marie D.', 'text' => 'Installation facile sur ma Fire TV Stick. Le support WhatsApp est très réactif. Je recommande à 100%.', 'rating' => 5, 'location' => 'France'],
            ['author' => 'Lucas M.', 'text' => 'J\'ai annulé mon abonnement Canal+. SecureOnePlan offre bien plus pour moins cher. VOD films et séries au top.', 'rating' => 5, 'location' => 'France'],
        ],
        'es' => [
            ['author' => 'Carlos G.', 'text' => 'El mejor IPTV que he probado en España. Todos los canales de Movistar, fútbol en 4K sin cortes. Increíble servicio.', 'rating' => 5, 'location' => 'España'],
            ['author' => 'Ana R.', 'text' => 'Instalación súper fácil en mi Smart TV Samsung. Soporte por WhatsApp en minutos. Canales autonómicos incluidos.', 'rating' => 5, 'location' => 'España'],
            ['author' => 'Diego M.', 'text' => 'Servidor IPTV privado muy estable. La Liga y Champions en 4K. Mejor alternativa a Movistar sin duda.', 'rating' => 5, 'location' => 'España'],
        ],
        'sv' => [
            ['author' => 'Erik S.', 'text' => 'Bästa IPTV-tjänsten i Sverige. Alla svenska kanaler i 4K-kvalitet. Allsvenskan live utan problem. Rekommenderas!', 'rating' => 5, 'location' => 'Sverige'],
            ['author' => 'Anna L.', 'text' => 'Enkel installation med TiviMate. Nordisk IPTV-leverantör med fantastisk kvalitet. Stabilt utan frysningar.', 'rating' => 5, 'location' => 'Sverige'],
            ['author' => 'Magnus K.', 'text' => 'Bytte från traditionell TV till SecureOnePlan. Billig IPTV Sverige med alla kanaler jag behöver. Helt fantastiskt.', 'rating' => 5, 'location' => 'Sverige'],
        ],
        'nl' => [
            ['author' => 'Jan V.', 'text' => 'Beste IPTV aanbieder Nederland. Ziggo Sport, Eredivisie live, alles in 4K zonder haperingen. Top service!', 'rating' => 5, 'location' => 'Nederland'],
            ['author' => 'Lisa B.', 'text' => 'IPTV instellen op mijn Formuler Z11 was heel makkelijk. Support via WhatsApp is uitstekend. Aanrader!', 'rating' => 5, 'location' => 'Nederland'],
            ['author' => 'Tom D.', 'text' => 'Goedkope IPTV Nederland met alle Nederlandse kanalen. Via glasvezel perfect stabiel. Veel beter dan KPN.', 'rating' => 5, 'location' => 'Nederland'],
        ],
        'de' => [
            ['author' => 'Thomas M.', 'text' => 'Bester IPTV Anbieter Deutschland. Bundesliga in 4K, alle Sky Kanäle. Premium IPTV ohne Ruckeln. Sehr empfehlenswert!', 'rating' => 5, 'location' => 'Deutschland'],
            ['author' => 'Sandra W.', 'text' => 'IPTV Smarters Pro Einrichtung war einfach. 24h Test kostenlos überzeugte mich sofort. Beste Sky Alternative.', 'rating' => 5, 'location' => 'Deutschland'],
            ['author' => 'Markus H.', 'text' => 'IPTV Deutschland Abo sehr stabil. Mit VPN perfekt nutzbar. Über 40.000 Kanäle in bester Qualität.', 'rating' => 5, 'location' => 'Deutschland'],
        ],
    ];

    $langReviews = $reviews[$lang] ?? $reviews['en'];
    $reviewItems = [];
    foreach ($langReviews as $r) {
        $reviewItems[] = [
            '@type' => 'Review',
            'reviewRating' => [
                '@type' => 'Rating',
                'ratingValue' => $r['rating'],
                'bestRating' => 5,
            ],
            'author' => [
                '@type' => 'Person',
                'name' => $r['author'],
            ],
            'reviewBody' => $r['text'],
            'datePublished' => '2026-03-15',
        ];
    }

    return json_encode([
        '@context' => 'https://schema.org',
        '@type' => 'Product',
        'name' => SITE_NAME . ' IPTV',
        'review' => $reviewItems,
        'aggregateRating' => [
            '@type' => 'AggregateRating',
            'ratingValue' => '4.8',
            'reviewCount' => '7246',
            'bestRating' => '5',
            'worstRating' => '1',
        ],
    ], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);
}

/**
 * Render all schema for a home page
 */
function renderHomePageSchema(array $meta, array $geo): string {
    $countryName = $geo['name'];
    $lang = $geo['lang'];
    $dir = trim($geo['dir'], '/');

    $breadcrumbs = [
        ['name' => SITE_NAME, 'url' => SITE_URL],
        ['name' => $countryName, 'url' => SITE_URL . '/' . $dir],
    ];

    $output = '';
    $output .= '<script type="application/ld+json">' . renderSchemaOrganization() . '</script>' . "\n";
    $output .= '    <script type="application/ld+json">' . renderSchemaWebSite($lang) . '</script>' . "\n";
    $output .= '    <script type="application/ld+json">' . renderSchemaWebPage($meta, $geo) . '</script>' . "\n";
    $output .= '    <script type="application/ld+json">' . renderSchemaBreadcrumb($breadcrumbs) . '</script>' . "\n";
    $output .= '    <script type="application/ld+json">' . renderSchemaProduct($geo) . '</script>' . "\n";
    $output .= '    <script type="application/ld+json">' . renderSchemaService($geo) . '</script>' . "\n";
    $output .= '    <script type="application/ld+json">' . renderSchemaReviews($geo) . '</script>' . "\n";

    return $output;
}

/**
 * Render schema for reseller pages
 */
function renderResellerPageSchema(array $meta, array $geo): string {
    $dir = trim($geo['dir'], '/');
    $breadcrumbs = [
        ['name' => SITE_NAME, 'url' => SITE_URL],
        ['name' => $geo['name'], 'url' => SITE_URL . '/' . $dir],
        ['name' => 'Reseller', 'url' => SITE_URL . '/' . $dir . '/iptv-for-resellers'],
    ];

    $output = '';
    $output .= '<script type="application/ld+json">' . renderSchemaOrganization() . '</script>' . "\n";
    $output .= '    <script type="application/ld+json">' . renderSchemaWebPage($meta, $geo) . '</script>' . "\n";
    $output .= '    <script type="application/ld+json">' . renderSchemaBreadcrumb($breadcrumbs) . '</script>' . "\n";

    return $output;
}

/**
 * Render schema for blog pages
 */
function renderBlogPageSchema(array $meta, array $geo, string $articleTitle = '', string $datePublished = ''): string {
    $dir = trim($geo['dir'], '/');
    $breadcrumbs = [
        ['name' => SITE_NAME, 'url' => SITE_URL],
        ['name' => $geo['name'], 'url' => SITE_URL . '/' . $dir],
        ['name' => 'Blog', 'url' => SITE_URL . '/' . $dir . '/blog'],
    ];
    if ($articleTitle) {
        $breadcrumbs[] = ['name' => $articleTitle, 'url' => $meta['canonical'] ?? ''];
    }

    $output = '';
    $output .= '<script type="application/ld+json">' . renderSchemaOrganization() . '</script>' . "\n";
    $output .= '    <script type="application/ld+json">' . renderSchemaBreadcrumb($breadcrumbs) . '</script>' . "\n";

    if ($articleTitle) {
        $article = [
            '@context' => 'https://schema.org',
            '@type' => 'Article',
            'headline' => $articleTitle,
            'url' => $meta['canonical'] ?? '',
            'datePublished' => $datePublished ?: '2026-01-01',
            'dateModified' => date('Y-m-d'),
            'author' => ['@type' => 'Organization', 'name' => SITE_NAME],
            'publisher' => [
                '@type' => 'Organization',
                'name' => SITE_NAME,
                'url' => SITE_URL,
            ],
            'inLanguage' => $meta['lang'] ?? 'en',
        ];
        $output .= '    <script type="application/ld+json">' . json_encode($article, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) . '</script>' . "\n";
    }

    return $output;
}
