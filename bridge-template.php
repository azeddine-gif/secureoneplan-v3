<?php
declare(strict_types=1);

/**
 * BRIDGE TEMPLATE - Self-Healing Landing Page
 *
 * Dynamically generates a premium page from any legacy URL slug.
 * Serves HTTP 200, geo-targeted pricing, WhatsApp CTA.
 * Googlebot sees a valid, indexable page with relevant keywords.
 */

require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/geo.php';
require_once __DIR__ . '/includes/head.php';
require_once __DIR__ . '/includes/header.php';
require_once __DIR__ . '/includes/footer.php';
require_once __DIR__ . '/includes/pricing.php';
require_once __DIR__ . '/includes/whatsapp.php';

// ─── Resolve Context ───
$requestUri = $_SERVER['REQUEST_URI'] ?? '/';
$requestPath = parse_url($requestUri, PHP_URL_PATH) ?? '/';
$slug = trim($requestPath, '/');
$pageTitle = slugToTitle($slug);
$geo = resolveGeo($requestPath);
$lang = $geo['lang'];
$country = $geo['name'];

// ─── Build SEO Meta ───
$seoTitle = "{$pageTitle} - " . SITE_NAME . " Premium IPTV " . SITE_YEAR;
$seoDescription = "Discover {$pageTitle} at SecureOnePlan. Premium IPTV streaming with 40,000+ channels in 4K quality. Best IPTV service {$country} " . SITE_YEAR . ". Anti-freeze technology, VOD library.";
$canonical = SITE_URL . '/' . $slug;

echo renderHead([
    'title' => $seoTitle,
    'description' => $seoDescription,
    'canonical' => $canonical,
    'lang' => $lang,
    'keywords' => "IPTV, {$pageTitle}, Premium IPTV, Best IPTV " . SITE_YEAR . ", SecureOnePlan, 4K Streaming, {$country}",
]);

echo renderHeader($geo);

$bridgeText = htmlspecialchars(t('legacy_bridge', $lang), ENT_QUOTES, 'UTF-8');
$safeTitle = htmlspecialchars($pageTitle, ENT_QUOTES, 'UTF-8');
$heroTitle = htmlspecialchars(t('hero_title', $lang), ENT_QUOTES, 'UTF-8');
$heroSubtitle = htmlspecialchars(t('hero_subtitle', $lang), ENT_QUOTES, 'UTF-8');

// Build features grid
$features = t('features', $lang);
$featuresHtml = '';
$featureIcons = [
    '<svg width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="#007AFF" stroke-width="1.5"><rect x="2" y="3" width="20" height="14" rx="2"/><path d="M8 21h8M12 17v4"/></svg>',
    '<svg width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="#007AFF" stroke-width="1.5"><circle cx="12" cy="12" r="10"/><path d="M12 6v6l4 2"/></svg>',
    '<svg width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="#007AFF" stroke-width="1.5"><path d="M13 2L3 14h9l-1 8 10-12h-9l1-8z"/></svg>',
    '<svg width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="#007AFF" stroke-width="1.5"><path d="M21 15v4a2 2 0 01-2 2H5a2 2 0 01-2-2v-4"/><polyline points="7 10 12 15 17 10"/><line x1="12" y1="15" x2="12" y2="3"/></svg>',
    '<svg width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="#007AFF" stroke-width="1.5"><rect x="5" y="2" width="14" height="20" rx="2"/><line x1="12" y1="18" x2="12" y2="18"/></svg>',
    '<svg width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="#007AFF" stroke-width="1.5"><path d="M22 16.92v3a2 2 0 01-2.18 2 19.79 19.79 0 01-8.63-3.07 19.5 19.5 0 01-6-6A19.79 19.79 0 012.12 4.18 2 2 0 014.11 2h3a2 2 0 012 1.72c.127.96.361 1.903.7 2.81a2 2 0 01-.45 2.11L8.09 9.91a16 16 0 006 6l1.27-1.27a2 2 0 012.11-.45c.907.339 1.85.573 2.81.7A2 2 0 0122 16.92z"/></svg>',
];

foreach ($features as $i => $feature) {
    $icon = $featureIcons[$i] ?? $featureIcons[0];
    $safeFeature = htmlspecialchars($feature, ENT_QUOTES, 'UTF-8');
    $featuresHtml .= <<<HTML
        <div class="feature-card">
            {$icon}
            <h3>{$safeFeature}</h3>
            <p class="text-muted">Experience the best in premium streaming technology.</p>
        </div>
    HTML;
}

// WhatsApp CTA
$mainWhatsApp = buildWhatsAppLink('Inquiry', $pageTitle, $country);
$safeWhatsApp = htmlspecialchars($mainWhatsApp, ENT_QUOTES, 'UTF-8');
$ctaText = htmlspecialchars(t('cta', $lang), ENT_QUOTES, 'UTF-8');

// Pre-render pricing (cannot assign inside heredoc)
$pricingHtml = renderPricingGrid($geo);

echo <<<HTML
    <main>
        <!-- Hero Section -->
        <section class="hero">
            <div class="container">
                <h1>{$safeTitle} &mdash; <span>{$heroTitle}</span></h1>
                <p>{$heroSubtitle}</p>

                <!-- Bridge Banner -->
                <div class="bridge-banner">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="#007AFF" stroke-width="2" aria-hidden="true">
                        <circle cx="12" cy="12" r="10"/><path d="M12 16v-4M12 8h.01"/>
                    </svg>
                    {$bridgeText}
                </div>

                <a href="{$safeWhatsApp}" class="hero-cta" target="_blank" rel="noopener noreferrer">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                        <path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z"/>
                    </svg>
                    {$ctaText}
                </a>
            </div>
        </section>

        <!-- Features Grid -->
        <section class="container">
            <div class="features-grid">
                {$featuresHtml}
            </div>
        </section>

        <!-- Pricing Section (Geo-Targeted) -->
        {$pricingHtml}

    </main>
HTML;

echo renderFooter($geo);
