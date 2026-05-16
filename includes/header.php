<?php
declare(strict_types=1);

function renderHeader(array $geo, string $currentPage = ''): string {
    $lang = $geo['lang'];
    $dir = $geo['dir'];
    $ctaLink = buildWhatsAppLink('', '', $geo['name']);
    $safeCtaLink = htmlspecialchars($ctaLink, ENT_QUOTES, 'UTF-8');
    $ctaText = htmlspecialchars(t('cta', $lang), ENT_QUOTES, 'UTF-8');

    $navItems = [
        'home' => ['en' => 'Home', 'fr' => 'Accueil', 'es' => 'Inicio', 'sv' => 'Hem', 'nl' => 'Home', 'de' => 'Startseite'],
        'offers' => ['en' => 'Offers', 'fr' => 'Offres', 'es' => 'Ofertas', 'sv' => 'Erbjudanden', 'nl' => 'Aanbiedingen', 'de' => 'Angebote'],
        'iptv-for-resellers' => ['en' => 'Resellers', 'fr' => 'Revendeurs', 'es' => 'Revendedores', 'sv' => 'Återförsäljare', 'nl' => 'Resellers', 'de' => 'Reseller'],
        'blog' => ['en' => 'Blog', 'fr' => 'Blog', 'es' => 'Blog', 'sv' => 'Blogg', 'nl' => 'Blog', 'de' => 'Blog'],
    ];

    $linksHtml = '';
    foreach ($navItems as $slug => $labels) {
        $label = htmlspecialchars($labels[$lang] ?? $labels['en'], ENT_QUOTES, 'UTF-8');
        $href = $slug === 'home' ? $dir : $dir . $slug;
        $activeClass = ($currentPage === $slug) ? ' style="color: var(--accent);"' : '';
        $linksHtml .= "<li><a href=\"{$href}\"{$activeClass}>{$label}</a></li>";
    }

    return <<<HTML
<body>
    <nav class="nav" role="navigation" aria-label="Main navigation">
        <div class="container nav-inner">
            <a href="{$dir}" class="nav-logo">Secure<span>OnePlan</span></a>
            <ul class="nav-links" id="navLinks">
                {$linksHtml}
            </ul>
            <a href="{$safeCtaLink}" class="nav-cta" target="_blank" rel="noopener noreferrer">{$ctaText}</a>
            <button class="nav-toggle" onclick="document.getElementById('navLinks').classList.toggle('active')" aria-label="Toggle menu">
                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M3 12h18M3 6h18M3 18h18"/></svg>
            </button>
        </div>
    </nav>
HTML;
}
