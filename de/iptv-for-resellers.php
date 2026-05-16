<?php
declare(strict_types=1);
require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/geo.php';
require_once __DIR__ . '/../includes/head.php';
require_once __DIR__ . '/../includes/header.php';
require_once __DIR__ . '/../includes/footer.php';
require_once __DIR__ . '/../includes/pricing.php';
require_once __DIR__ . '/../includes/whatsapp.php';

$geo = GEO_CONFIG['DE'];
$lang = 'de';

echo renderHead([
    'title' => 'IPTV Reseller Deutschland 2026 - Reseller Panel | SecureOnePlan',
    'description' => 'IPTV Reseller-Programm Deutschland. White-Label Panel, Credits ab 275€. Starten Sie Ihr IPTV-Geschäft mit 24/7 Support.',
    'canonical' => SITE_URL . '/de/iptv-for-resellers',
    'lang' => 'de',
    'keywords' => 'IPTV Reseller, IPTV Reseller Deutschland, IPTV Reseller Panel, White-Label IPTV, IPTV Wiederverkauf, IPTV Geschäft, SecureOnePlan Reseller, IPTV White-Label 2026',
    'geo' => $geo,
    'page_type' => 'reseller',
]);

echo renderHeader($geo, 'iptv-for-resellers');

$ctaLink = htmlspecialchars(buildWhatsAppLink('Reseller Inquiry', 'Reseller Page', $geo['name']), ENT_QUOTES, 'UTF-8');
?>

    <main>
        <!-- Hero -->
        <section class="hero">
            <div class="container">
                <h1><span>IPTV Reseller-Programm</span></h1>
                <p>Starten Sie Ihr eigenes IPTV-Geschäft mit unserem White-Label-Reseller-Panel. Hohe Margen, voller Support, Ihre eigene Marke.</p>
                <a href="<?= $ctaLink ?>" class="hero-cta" target="_blank" rel="noopener noreferrer">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z"/></svg>
                    Reseller Werden
                </a>
            </div>
        </section>

        <!-- Why Become a Reseller -->
        <section class="container">
            <h2 class="section-title">Warum IPTV-Reseller Werden?</h2>
            <div class="features-grid">
                <div class="feature-card">
                    <svg width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="#007AFF" stroke-width="1.5" aria-hidden="true"><path d="M12 1v22M17 5H9.5a3.5 3.5 0 000 7h5a3.5 3.5 0 010 7H6"/></svg>
                    <h3>Hohe Gewinnmargen</h3>
                    <p class="text-muted">Verdienen Sie bis zu 70% Marge auf jedes verkaufte Abonnement. Ein profitables Geschäftsmodell ab dem ersten Tag.</p>
                </div>
                <div class="feature-card">
                    <svg width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="#007AFF" stroke-width="1.5" aria-hidden="true"><rect x="2" y="3" width="20" height="14" rx="2"/><path d="M8 21h8M12 17v4"/></svg>
                    <h3>White-Label Panel</h3>
                    <p class="text-muted">Ihre Marke, Ihre Preise, Ihre Identität. Vollständig anpassbares Panel mit Ihrem Logo und Ihren Markenfarben.</p>
                </div>
                <div class="feature-card">
                    <svg width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="#007AFF" stroke-width="1.5" aria-hidden="true"><circle cx="12" cy="12" r="10"/><path d="M8 14s1.5 2 4 2 4-2 4-2M9 9h.01M15 9h.01"/></svg>
                    <h3>Keine Technischen Kenntnisse Nötig</h3>
                    <p class="text-muted">Sie müssen kein Experte sein. Unser Panel ist intuitiv und einfach zu bedienen, auch für Anfänger.</p>
                </div>
                <div class="feature-card">
                    <svg width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="#007AFF" stroke-width="1.5" aria-hidden="true"><path d="M22 16.92v3a2 2 0 01-2.18 2 19.79 19.79 0 01-8.63-3.07 19.5 19.5 0 01-6-6A19.79 19.79 0 012.12 4.18 2 2 0 014.11 2h3a2 2 0 012 1.72c.127.96.361 1.903.7 2.81a2 2 0 01-.45 2.11L8.09 9.91a16 16 0 006 6l1.27-1.27a2 2 0 012.11-.45c.907.339 1.85.573 2.81.7A2 2 0 0122 16.92z"/></svg>
                    <h3>Dedizierter Reseller-Support</h3>
                    <p class="text-muted">Prioritäres Support-Team speziell für Reseller. Technische und kommerzielle Unterstützung rund um die Uhr via WhatsApp.</p>
                </div>
                <div class="feature-card">
                    <svg width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="#007AFF" stroke-width="1.5" aria-hidden="true"><path d="M13 2L3 14h9l-1 8 10-12h-9l1-8z"/></svg>
                    <h3>Automatisches Aktivierungssystem</h3>
                    <p class="text-muted">Sofortiges Aktivierungssystem für Ihre Kunden. Erstellen und verwalten Sie Abonnements mit wenigen Klicks.</p>
                </div>
                <div class="feature-card">
                    <svg width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="#007AFF" stroke-width="1.5" aria-hidden="true"><polyline points="23 6 13.5 15.5 8.5 10.5 1 18"/><polyline points="17 6 23 6 23 12"/></svg>
                    <h3>Wachsende Marktnachfrage</h3>
                    <p class="text-muted">Der IPTV-Markt expandiert rasant. Nutzen Sie die steigende Nachfrage und einen stark wachsenden Sektor.</p>
                </div>
            </div>
        </section>

        <!-- Reseller Pricing -->
        <section id="pricing" class="pricing-section">
            <div class="container">
                <h2 class="section-title">Reseller-Preise</h2>
                <div class="pricing-grid">
                    <?php
                    $resellerPlans = [
                        ['name' => '120 Credits', 'credits' => 120, 'price' => 275, 'years' => 10, 'popular' => false, 'features' => ['120 Aktivierungsguthaben', '10 Jahre Panel-Zugang', 'Komplettes Reseller-Panel', 'Support über WhatsApp', 'Automatische Aktivierung', 'Schulung inklusive']],
                        ['name' => '240 Credits', 'credits' => 240, 'price' => 500, 'years' => 20, 'popular' => false, 'features' => ['240 Aktivierungsguthaben', '20 Jahre Panel-Zugang', 'Komplettes White-Label Panel', 'Prioritärer 24/7 Support', 'Automatische Aktivierung', 'Erweiterte Schulung', 'Marketingmaterial']],
                        ['name' => '480 Credits', 'credits' => 480, 'price' => 900, 'years' => 40, 'popular' => false, 'features' => ['480 Aktivierungsguthaben', '40 Jahre Panel-Zugang', 'Premium White-Label Panel', 'Prioritärer 24/7 Support', 'Automatische Aktivierung', 'Individuelle Schulung', 'Marketingmaterial']],
                        ['name' => '600 Credits', 'credits' => 600, 'price' => 1150, 'years' => 50, 'popular' => true, 'features' => ['600 Aktivierungsguthaben', '50 Jahre Panel-Zugang', 'Premium White-Label Panel', 'Dedizierter Account-Manager', 'Automatische Aktivierung', 'Individuelle Schulung', 'Marketingmaterial', 'Verhandelbare Volumenpreise']],
                    ];
                    foreach ($resellerPlans as $plan):
                        $priceFormatted = '€' . number_format($plan['price'], 0);
                        $popularClass = $plan['popular'] ? 'pricing-card--popular' : '';
                        $popularBadge = $plan['popular'] ? '<span class="popular-badge">Am Beliebtesten</span>' : '';
                        $waLink = htmlspecialchars(buildWhatsAppLink('Reseller ' . $plan['name'], $priceFormatted, $geo['name']), ENT_QUOTES, 'UTF-8');
                    ?>
                    <div class="pricing-card <?= $popularClass ?>">
                        <?= $popularBadge ?>
                        <h3 class="pricing-period"><?= htmlspecialchars($plan['name'], ENT_QUOTES, 'UTF-8') ?></h3>
                        <div class="pricing-price"><?= $priceFormatted ?></div>
                        <p class="text-muted" style="margin-bottom: 16px; font-size: 0.9rem;"><?= $plan['credits'] ?> Guthaben &bull; <?= $plan['years'] ?> Jahre</p>
                        <ul class="pricing-features">
                            <?php foreach ($plan['features'] as $feature): ?>
                            <li>
                                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="#007AFF" stroke-width="2" aria-hidden="true"><polyline points="20 6 9 17 4 12"></polyline></svg>
                                <?= htmlspecialchars($feature, ENT_QUOTES, 'UTF-8') ?>
                            </li>
                            <?php endforeach; ?>
                        </ul>
                        <a href="<?= $waLink ?>" class="whatsapp-btn" target="_blank" rel="noopener noreferrer">
                            <svg width="20" height="20" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z"/></svg>
                            Über WhatsApp Bestellen
                        </a>
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </section>

        <!-- How It Works -->
        <section class="container" style="padding: 80px 0;">
            <h2 class="section-title">So Funktioniert Es</h2>
            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); gap: 32px; text-align: center;">
                <?php
                $steps = [
                    ['num' => '1', 'title' => 'Guthaben Kaufen', 'desc' => 'Wählen Sie Ihr Reseller-Guthabenpaket und schließen Sie Ihren Kauf über WhatsApp ab.'],
                    ['num' => '2', 'title' => 'Panel Einrichten', 'desc' => 'Passen Sie Ihr Panel mit Ihrer Marke, Ihrem Logo und individuellen Preisen an.'],
                    ['num' => '3', 'title' => 'Kunden Hinzufügen', 'desc' => 'Erstellen Sie Abonnements für Ihre Kunden mit wenigen Klicks über Ihr Panel.'],
                    ['num' => '4', 'title' => 'Gewinne Erzielen', 'desc' => 'Kassieren Sie Ihre Margen und bauen Sie Ihr IPTV-Geschäft eigenständig aus.'],
                ];
                foreach ($steps as $step):
                ?>
                <div>
                    <div style="width: 64px; height: 64px; border-radius: 50%; background: var(--accent); color: #fff; font-size: 1.5rem; font-weight: 800; display: flex; align-items: center; justify-content: center; margin: 0 auto 20px; box-shadow: 0 0 30px var(--accent-glow);">
                        <?= $step['num'] ?>
                    </div>
                    <h3 style="font-size: 1.1rem; font-weight: 600; margin-bottom: 8px;"><?= htmlspecialchars($step['title'], ENT_QUOTES, 'UTF-8') ?></h3>
                    <p class="text-muted" style="font-size: 0.9rem;"><?= htmlspecialchars($step['desc'], ENT_QUOTES, 'UTF-8') ?></p>
                </div>
                <?php endforeach; ?>
            </div>
        </section>

        <!-- FAQ -->
        <section class="container" style="padding: 60px 0;">
            <h2 class="section-title">Häufig Gestellte Fragen - Reseller</h2>
            <?php
            $faqs = [
                ['q' => 'Was ist ein IPTV-Reseller-Panel?', 'a' => 'Ein IPTV-Reseller-Panel ist eine White-Label-Plattform, mit der Sie IPTV-Abonnements für Ihre eigenen Kunden erstellen und verwalten können. Sie kaufen Guthaben in großen Mengen und verkaufen sie zu Ihrem eigenen Preis unter Ihrer eigenen Marke weiter.'],
                ['q' => 'Wie viel kann ich als Reseller verdienen?', 'a' => 'Die Margen können bei jedem verkauften Abonnement bis zu 70% betragen. Mit dem Professionell-Paket können Sie beispielsweise über 500€ Nettogewinn erzielen. Je mehr Sie verkaufen, desto höher werden Ihre Margen.'],
                ['q' => 'Brauche ich technische Fähigkeiten?', 'a' => 'Nein, es sind keine technischen Fähigkeiten erforderlich. Unser Panel ist so konzipiert, dass es einfach und intuitiv ist. Wir bieten außerdem eine umfassende Schulung und dedizierten Support, um Sie zu begleiten.'],
                ['q' => 'Wie fange ich als Reseller an?', 'a' => 'Ganz einfach: Kontaktieren Sie uns über WhatsApp, wählen Sie Ihr Guthabenpaket und wir richten Ihr Panel innerhalb weniger Minuten ein. Sie können sofort mit dem Verkauf beginnen.'],
            ];
            foreach ($faqs as $faq):
                $safeQ = htmlspecialchars($faq['q'], ENT_QUOTES, 'UTF-8');
                $safeA = htmlspecialchars($faq['a'], ENT_QUOTES, 'UTF-8');
            ?>
            <details style="background: var(--card-bg); border: 1px solid var(--card-border); border-radius: var(--radius-sm); margin-bottom: 12px; padding: 20px; cursor: pointer;">
                <summary style="font-weight: 600; font-size: 1rem;"><?= $safeQ ?></summary>
                <p class="text-muted" style="margin-top: 12px; font-size: 0.9rem;"><?= $safeA ?></p>
            </details>
            <?php endforeach; ?>
        </section>

        <!-- FAQ Schema JSON-LD -->
        <script type="application/ld+json">
        {
            "@context": "https://schema.org",
            "@type": "FAQPage",
            "mainEntity": [
                <?php foreach ($faqs as $i => $faq): ?>
                {
                    "@type": "Question",
                    "name": <?= json_encode($faq['q'], JSON_UNESCAPED_UNICODE) ?>,
                    "acceptedAnswer": {
                        "@type": "Answer",
                        "text": <?= json_encode($faq['a'], JSON_UNESCAPED_UNICODE) ?>
                    }
                }<?= $i < count($faqs) - 1 ? ',' : '' ?>
                <?php endforeach; ?>
            ]
        }
        </script>

        <!-- CTA -->
        <section class="container" style="padding: 60px 0; text-align: center;">
            <h2 class="section-title">Bereit, Ihr IPTV-Geschäft zu Starten?</h2>
            <p class="text-muted" style="max-width: 600px; margin: 0 auto 32px; font-size: 1.1rem;">Kontaktieren Sie uns jetzt, um Ihr IPTV-Reseller-Geschäft mit SecureOnePlan zu starten.</p>
            <a href="<?= $ctaLink ?>" class="hero-cta" target="_blank" rel="noopener noreferrer">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z"/></svg>
                Über WhatsApp Kontaktieren
            </a>
        </section>
    </main>

<?php echo renderFooter($geo); ?>
