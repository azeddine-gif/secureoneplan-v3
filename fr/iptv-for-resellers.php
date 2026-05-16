<?php
declare(strict_types=1);
require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/geo.php';
require_once __DIR__ . '/../includes/head.php';
require_once __DIR__ . '/../includes/header.php';
require_once __DIR__ . '/../includes/footer.php';
require_once __DIR__ . '/../includes/pricing.php';
require_once __DIR__ . '/../includes/whatsapp.php';

$geo = GEO_CONFIG['FR'];
$lang = 'fr';

echo renderHead([
    'title' => 'Revendeur IPTV France 2026 - Panel Reseller | SecureOnePlan',
    'description' => 'Programme revendeur IPTV France. Panel marque blanche, crédits dès 275€. Lancez votre business IPTV avec support 24/7.',
    'canonical' => SITE_URL . '/fr/iptv-for-resellers',
    'lang' => 'fr',
    'keywords' => 'revendeur IPTV, IPTV reseller France, panneau revendeur IPTV, white-label IPTV, revente IPTV, business IPTV, SecureOnePlan revendeur, IPTV marque blanche 2026',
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
                <h1><span>Programme Revendeur IPTV</span></h1>
                <p>Lancez votre propre entreprise IPTV avec notre panneau revendeur en marque blanche. Marges élevées, support complet, votre propre marque.</p>
                <a href="<?= $ctaLink ?>" class="hero-cta" target="_blank" rel="noopener noreferrer">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z"/></svg>
                    Devenir Revendeur
                </a>
            </div>
        </section>

        <!-- Why Become a Reseller -->
        <section class="container">
            <h2 class="section-title">Pourquoi Devenir Revendeur IPTV ?</h2>
            <div class="features-grid">
                <div class="feature-card">
                    <svg width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="#007AFF" stroke-width="1.5" aria-hidden="true"><path d="M12 1v22M17 5H9.5a3.5 3.5 0 000 7h5a3.5 3.5 0 010 7H6"/></svg>
                    <h3>Marges Bénéficiaires Élevées</h3>
                    <p class="text-muted">Gagnez jusqu'à 70% de marge sur chaque abonnement vendu. Un modèle commercial rentable dès le premier jour.</p>
                </div>
                <div class="feature-card">
                    <svg width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="#007AFF" stroke-width="1.5" aria-hidden="true"><rect x="2" y="3" width="20" height="14" rx="2"/><path d="M8 21h8M12 17v4"/></svg>
                    <h3>Panneau White-Label</h3>
                    <p class="text-muted">Votre marque, vos prix, votre identité. Panneau entièrement personnalisable avec votre logo et vos couleurs.</p>
                </div>
                <div class="feature-card">
                    <svg width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="#007AFF" stroke-width="1.5" aria-hidden="true"><circle cx="12" cy="12" r="10"/><path d="M8 14s1.5 2 4 2 4-2 4-2M9 9h.01M15 9h.01"/></svg>
                    <h3>Aucune Connaissance Technique</h3>
                    <p class="text-muted">Pas besoin d'être expert. Notre panneau est intuitif et facile à utiliser, même pour les débutants.</p>
                </div>
                <div class="feature-card">
                    <svg width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="#007AFF" stroke-width="1.5" aria-hidden="true"><path d="M22 16.92v3a2 2 0 01-2.18 2 19.79 19.79 0 01-8.63-3.07 19.5 19.5 0 01-6-6A19.79 19.79 0 012.12 4.18 2 2 0 014.11 2h3a2 2 0 012 1.72c.127.96.361 1.903.7 2.81a2 2 0 01-.45 2.11L8.09 9.91a16 16 0 006 6l1.27-1.27a2 2 0 012.11-.45c.907.339 1.85.573 2.81.7A2 2 0 0122 16.92z"/></svg>
                    <h3>Support Revendeur Dédié</h3>
                    <p class="text-muted">Équipe de support prioritaire dédiée aux revendeurs. Assistance technique et commerciale 24/7 via WhatsApp.</p>
                </div>
                <div class="feature-card">
                    <svg width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="#007AFF" stroke-width="1.5" aria-hidden="true"><path d="M13 2L3 14h9l-1 8 10-12h-9l1-8z"/></svg>
                    <h3>Activation Automatique</h3>
                    <p class="text-muted">Système d'activation instantanée pour vos clients. Créez et gérez les abonnements en quelques clics.</p>
                </div>
                <div class="feature-card">
                    <svg width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="#007AFF" stroke-width="1.5" aria-hidden="true"><polyline points="23 6 13.5 15.5 8.5 10.5 1 18"/><polyline points="17 6 23 6 23 12"/></svg>
                    <h3>Marché en Croissance</h3>
                    <p class="text-muted">Le marché IPTV est en pleine expansion. Profitez d'une demande croissante et d'un secteur en forte croissance.</p>
                </div>
            </div>
        </section>

        <!-- Reseller Pricing -->
        <section id="pricing" class="pricing-section">
            <div class="container">
                <h2 class="section-title">Tarifs Revendeur</h2>
                <div class="pricing-grid">
                    <?php
                    $resellerPlans = [
                        ['name' => '120 Crédits', 'credits' => 120, 'price' => 275, 'years' => 10, 'popular' => false, 'features' => ['120 crédits d\'activation', '10 ans d\'accès au panneau', 'Panneau revendeur complet', 'Support par WhatsApp', 'Activation automatique', 'Formation incluse']],
                        ['name' => '240 Crédits', 'credits' => 240, 'price' => 500, 'years' => 20, 'popular' => false, 'features' => ['240 crédits d\'activation', '20 ans d\'accès au panneau', 'Panneau white-label complet', 'Support prioritaire 24/7', 'Activation automatique', 'Formation avancée', 'Matériel marketing']],
                        ['name' => '480 Crédits', 'credits' => 480, 'price' => 900, 'years' => 40, 'popular' => false, 'features' => ['480 crédits d\'activation', '40 ans d\'accès au panneau', 'Panneau white-label premium', 'Support prioritaire 24/7', 'Activation automatique', 'Formation personnalisée', 'Matériel marketing']],
                        ['name' => '600 Crédits', 'credits' => 600, 'price' => 1150, 'years' => 50, 'popular' => true, 'features' => ['600 crédits d\'activation', '50 ans d\'accès au panneau', 'Panneau white-label premium', 'Manager de compte dédié', 'Activation automatique', 'Formation personnalisée', 'Matériel marketing', 'Tarifs négociables sur volume']],
                    ];
                    foreach ($resellerPlans as $plan):
                        $priceFormatted = '€' . number_format($plan['price'], 0);
                        $popularClass = $plan['popular'] ? 'pricing-card--popular' : '';
                        $popularBadge = $plan['popular'] ? '<span class="popular-badge">Le Plus Populaire</span>' : '';
                        $waLink = htmlspecialchars(buildWhatsAppLink('Reseller ' . $plan['name'], $priceFormatted, $geo['name']), ENT_QUOTES, 'UTF-8');
                    ?>
                    <div class="pricing-card <?= $popularClass ?>">
                        <?= $popularBadge ?>
                        <h3 class="pricing-period"><?= htmlspecialchars($plan['name'], ENT_QUOTES, 'UTF-8') ?></h3>
                        <div class="pricing-price"><?= $priceFormatted ?></div>
                        <p class="text-muted" style="margin-bottom: 16px; font-size: 0.9rem;"><?= $plan['credits'] ?> crédits &bull; <?= $plan['years'] ?> ans</p>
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
                            Commander via WhatsApp
                        </a>
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </section>

        <!-- How It Works -->
        <section class="container" style="padding: 80px 0;">
            <h2 class="section-title">Comment Ça Fonctionne</h2>
            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); gap: 32px; text-align: center;">
                <?php
                $steps = [
                    ['num' => '1', 'title' => 'Achetez des Crédits', 'desc' => 'Choisissez votre pack de crédits revendeur et effectuez votre achat via WhatsApp.'],
                    ['num' => '2', 'title' => 'Configurez Votre Panneau', 'desc' => 'Personnalisez votre panneau avec votre marque, logo et tarifs personnalisés.'],
                    ['num' => '3', 'title' => 'Ajoutez Vos Clients', 'desc' => 'Créez des abonnements pour vos clients en quelques clics depuis votre panneau.'],
                    ['num' => '4', 'title' => 'Gagnez des Profits', 'desc' => 'Encaissez vos marges et développez votre activité IPTV de manière autonome.'],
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
            <h2 class="section-title">Questions Fréquentes - Revendeur</h2>
            <?php
            $faqs = [
                ['q' => 'Qu\'est-ce qu\'un panneau revendeur IPTV ?', 'a' => 'Un panneau revendeur IPTV est une plateforme en marque blanche qui vous permet de créer et gérer des abonnements IPTV pour vos propres clients. Vous achetez des crédits en gros et les revendez à votre prix, sous votre propre marque.'],
                ['q' => 'Combien puis-je gagner en tant que revendeur ?', 'a' => 'Les marges peuvent atteindre 70% sur chaque abonnement vendu. Avec le pack Professionnel par exemple, vous pouvez générer plus de 500€ de bénéfice net. Plus vous vendez, plus vos marges augmentent.'],
                ['q' => 'Ai-je besoin de compétences techniques ?', 'a' => 'Non, aucune compétence technique n\'est requise. Notre panneau est conçu pour être simple et intuitif. Nous fournissons également une formation complète et un support dédié pour vous accompagner.'],
                ['q' => 'Comment démarrer en tant que revendeur ?', 'a' => 'C\'est simple : contactez-nous via WhatsApp, choisissez votre pack de crédits, et nous configurons votre panneau dans les minutes qui suivent. Vous pouvez commencer à vendre immédiatement.'],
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
            <h2 class="section-title">Prêt à Lancer Votre Business IPTV ?</h2>
            <p class="text-muted" style="max-width: 600px; margin: 0 auto 32px; font-size: 1.1rem;">Contactez-nous dès maintenant pour démarrer votre activité de revendeur IPTV avec SecureOnePlan.</p>
            <a href="<?= $ctaLink ?>" class="hero-cta" target="_blank" rel="noopener noreferrer">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z"/></svg>
                Contacter via WhatsApp
            </a>
        </section>
    </main>

<?php echo renderFooter($geo); ?>
