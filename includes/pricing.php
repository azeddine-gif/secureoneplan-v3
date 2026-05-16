<?php
declare(strict_types=1);

require_once __DIR__ . '/config.php';
require_once __DIR__ . '/whatsapp.php';

function renderPricingGrid(array $geo): string {
    $cat = $geo['cat'];
    $symbol = $geo['symbol'];
    $lang = $geo['lang'];
    $country = $geo['name'];
    $tiers = PRICING[$cat];
    $title = t('pricing_title', $lang);
    $features = t('features', $lang);

    $userLabels = [
        'en' => ['1 User', '2 Users', '3 Users'],
        'fr' => ['1 Utilisateur', '2 Utilisateurs', '3 Utilisateurs'],
        'es' => ['1 Usuario', '2 Usuarios', '3 Usuarios'],
        'sv' => ['1 Användare', '2 Användare', '3 Användare'],
        'nl' => ['1 Gebruiker', '2 Gebruikers', '3 Gebruikers'],
        'de' => ['1 Benutzer', '2 Benutzer', '3 Benutzer'],
    ];
    $labels = $userLabels[$lang] ?? $userLabels['en'];

    $html = <<<HTML
    <section id="pricing" class="pricing-section">
        <div class="container">
            <h2 class="section-title">{$title}</h2>
            <div class="user-tabs">
    HTML;

    // User tabs
    foreach ($tiers as $i => $tier) {
        $active = $i === 0 ? ' active' : '';
        $label = htmlspecialchars($labels[$i], ENT_QUOTES, 'UTF-8');
        $html .= "<button class=\"user-tab{$active}\" onclick=\"switchUserTab({$i})\" data-tab=\"{$i}\">{$label}</button>";
    }

    $html .= '</div>';

    // Price grids per user tier
    foreach ($tiers as $i => $tier) {
        $hidden = $i === 0 ? '' : ' style="display:none;"';
        $html .= "<div class=\"pricing-grid user-grid\" data-grid=\"{$i}\"{$hidden}>";

        $periods = $tier['prices'];
        foreach ($periods as $period => $price) {
            $priceFormatted = formatPrice($price, $symbol);
            $popular = ($period === '6 Months');
            $popularBadge = $popular ? '<span class="popular-badge">' . t('popular', $lang) . '</span>' : '';
            $popularClass = $popular ? 'pricing-card--popular' : '';
            $safePeriod = htmlspecialchars($period, ENT_QUOTES, 'UTF-8');
            $userLabel = htmlspecialchars($labels[$i], ENT_QUOTES, 'UTF-8');
            $whatsappBtn = renderWhatsAppButton("{$period} - {$labels[$i]}", $priceFormatted, $country, '', '');

            $featuresHtml = '';
            foreach ($features as $feature) {
                $safeFeature = htmlspecialchars($feature, ENT_QUOTES, 'UTF-8');
                $featuresHtml .= "<li><svg width=\"16\" height=\"16\" viewBox=\"0 0 24 24\" fill=\"none\" stroke=\"#007AFF\" stroke-width=\"2\" aria-hidden=\"true\"><polyline points=\"20 6 9 17 4 12\"></polyline></svg>{$safeFeature}</li>";
            }

            $html .= <<<HTML
                <div class="pricing-card {$popularClass}">
                    {$popularBadge}
                    <h3 class="pricing-period">{$safePeriod}</h3>
                    <div class="pricing-price">{$priceFormatted}</div>
                    <p class="text-muted" style="margin-top:-16px;margin-bottom:16px;font-size:0.85rem;">{$userLabel}</p>
                    <ul class="pricing-features">{$featuresHtml}</ul>
                    {$whatsappBtn}
                </div>
            HTML;
        }

        $html .= '</div>';
    }

    $html .= <<<HTML
        </div>
    </section>
    <script>
    function switchUserTab(idx){
        document.querySelectorAll('.user-tab').forEach(function(t){t.classList.remove('active')});
        document.querySelectorAll('.user-grid').forEach(function(g){g.style.display='none'});
        document.querySelector('[data-tab="'+idx+'"]').classList.add('active');
        document.querySelector('[data-grid="'+idx+'"]').style.display='grid';
    }
    </script>
    HTML;

    return $html;
}
