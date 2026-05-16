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
    'title'       => 'Offres & Abonnements IPTV - SecureOnePlan France 2026',
    'description' => 'Découvrez nos offres IPTV premium : 40 000+ chaînes, qualité 4K, VOD illimitée. Choisissez le plan parfait pour la France. Garantie satisfait ou remboursé 24h.',
    'canonical'   => SITE_URL . '/fr/offers',
    'lang'        => 'fr',
    'keywords'    => 'offres IPTV, abonnement IPTV France, prix IPTV, IPTV pas cher, plans IPTV 2026, IPTV premium, SecureOnePlan tarifs',
]);

echo renderHeader($geo, 'offers');

$ctaLink = htmlspecialchars(buildWhatsAppLink('Inquiry', 'Offers Page', $geo['name']), ENT_QUOTES, 'UTF-8');
?>

    <main>
        <!-- Hero -->
        <section class="hero">
            <div class="container">
                <h1><span>Nos Abonnements IPTV Premium</span></h1>
                <p>Choisissez le plan parfait pour vos besoins de streaming</p>
            </div>
        </section>

        <!-- Pricing Grid -->
        <?= renderPricingGrid($geo) ?>

        <!-- What's Included -->
        <section class="container" style="padding: 80px 0;">
            <h2 class="section-title">Ce Que Chaque Plan Inclut</h2>
            <div class="features-grid">
                <div class="feature-card">
                    <svg width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="#007AFF" stroke-width="1.5" aria-hidden="true"><rect x="2" y="3" width="20" height="14" rx="2"/><path d="M8 21h8M12 17v4"/></svg>
                    <h3>40 000+ Chaînes en Direct</h3>
                    <p class="text-muted">Accédez à des chaînes du monde entier incluant sport, cinéma, divertissement et actualités en direct.</p>
                </div>
                <div class="feature-card">
                    <svg width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="#007AFF" stroke-width="1.5" aria-hidden="true"><polygon points="23 7 16 12 23 17 23 7"/><rect x="1" y="5" width="15" height="14" rx="2"/></svg>
                    <h3>Qualité 4K & FHD</h3>
                    <p class="text-muted">Profitez d'une image cristalline en Ultra HD 4K et Full HD sur toutes vos chaînes et contenus VOD.</p>
                </div>
                <div class="feature-card">
                    <svg width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="#007AFF" stroke-width="1.5" aria-hidden="true"><path d="M21 15v4a2 2 0 01-2 2H5a2 2 0 01-2-2v-4"/><polyline points="7 10 12 15 17 10"/><line x1="12" y1="15" x2="12" y2="3"/></svg>
                    <h3>55 000+ Bibliothèque VOD</h3>
                    <p class="text-muted">Films, séries et documentaires à la demande. Les dernières sorties mises à jour quotidiennement.</p>
                </div>
                <div class="feature-card">
                    <svg width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="#007AFF" stroke-width="1.5" aria-hidden="true"><path d="M13 2L3 14h9l-1 8 10-12h-9l1-8z"/></svg>
                    <h3>Technologie Anti-Freeze</h3>
                    <p class="text-muted">Streaming fluide et sans interruption grâce à notre infrastructure serveur avancée et optimisée.</p>
                </div>
                <div class="feature-card">
                    <svg width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="#007AFF" stroke-width="1.5" aria-hidden="true"><circle cx="12" cy="12" r="10"/><path d="M2 12h20M12 2a15.3 15.3 0 014 10 15.3 15.3 0 01-4 10 15.3 15.3 0 01-4-10 15.3 15.3 0 014-10z"/></svg>
                    <h3>Guide EPG Complet</h3>
                    <p class="text-muted">Programme TV électronique intégré pour naviguer facilement entre toutes vos chaînes préférées.</p>
                </div>
                <div class="feature-card">
                    <svg width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="#007AFF" stroke-width="1.5" aria-hidden="true"><rect x="5" y="2" width="14" height="20" rx="2"/><line x1="12" y1="18" x2="12" y2="18"/></svg>
                    <h3>Support Multi-Appareils</h3>
                    <p class="text-muted">Compatible Smart TV, Firestick, Android, iOS, PC et MAC. Connectez tous vos écrans.</p>
                </div>
                <div class="feature-card">
                    <svg width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="#007AFF" stroke-width="1.5" aria-hidden="true"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
                    <h3>Catch-Up TV (7 jours)</h3>
                    <p class="text-muted">Revoyez vos programmes des 7 derniers jours. Ne manquez plus jamais vos émissions préférées.</p>
                </div>
                <div class="feature-card">
                    <svg width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="#007AFF" stroke-width="1.5" aria-hidden="true"><path d="M22 16.92v3a2 2 0 01-2.18 2 19.79 19.79 0 01-8.63-3.07 19.5 19.5 0 01-6-6A19.79 19.79 0 012.12 4.18 2 2 0 014.11 2h3a2 2 0 012 1.72c.127.96.361 1.903.7 2.81a2 2 0 01-.45 2.11L8.09 9.91a16 16 0 006 6l1.27-1.27a2 2 0 012.11-.45c.907.339 1.85.573 2.81.7A2 2 0 0122 16.92z"/></svg>
                    <h3>Support WhatsApp 24/7</h3>
                    <p class="text-muted">Assistance technique francophone disponible à tout moment via WhatsApp. Installation gratuite incluse.</p>
                </div>
            </div>
        </section>

        <!-- Money-Back Guarantee -->
        <section class="container" style="padding: 0 0 80px;">
            <div class="bridge-banner">
                <svg width="48" height="48" viewBox="0 0 24 24" fill="none" stroke="#007AFF" stroke-width="1.5" aria-hidden="true"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/></svg>
                <h2>Garantie Satisfait ou Remboursé 24h</h2>
                <p class="text-muted">Essayez notre service sans risque. Si vous n'êtes pas entièrement satisfait dans les 24 premières heures, nous vous remboursons intégralement. Sans questions, sans tracas.</p>
            </div>
        </section>

        <!-- How to Order -->
        <section class="container" style="padding: 0 0 80px;">
            <h2 class="section-title">Comment Commander</h2>
            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 32px; max-width: 900px; margin: 0 auto;">
                <div style="text-align: center;">
                    <div class="text-accent" style="width: 56px; height: 56px; border-radius: 50%; border: 2px solid var(--accent); display: flex; align-items: center; justify-content: center; margin: 0 auto 16px; font-size: 1.5rem; font-weight: 700;">1</div>
                    <h3>Choisissez Votre Plan</h3>
                    <p class="text-muted">Sélectionnez l'abonnement qui correspond le mieux à vos besoins parmi nos offres ci-dessus.</p>
                </div>
                <div style="text-align: center;">
                    <div class="text-accent" style="width: 56px; height: 56px; border-radius: 50%; border: 2px solid var(--accent); display: flex; align-items: center; justify-content: center; margin: 0 auto 16px; font-size: 1.5rem; font-weight: 700;">2</div>
                    <h3>Contactez-Nous sur WhatsApp</h3>
                    <p class="text-muted">Envoyez-nous un message sur WhatsApp avec le plan choisi. Notre équipe vous répondra instantanément.</p>
                </div>
                <div style="text-align: center;">
                    <div class="text-accent" style="width: 56px; height: 56px; border-radius: 50%; border: 2px solid var(--accent); display: flex; align-items: center; justify-content: center; margin: 0 auto 16px; font-size: 1.5rem; font-weight: 700;">3</div>
                    <h3>Commencez à Regarder</h3>
                    <p class="text-muted">Recevez vos identifiants et commencez à streamer instantanément sur tous vos appareils.</p>
                </div>
            </div>
        </section>

        <!-- Final CTA -->
        <section class="container" style="padding: 0 0 80px; text-align: center;">
            <a href="<?= $ctaLink ?>" class="whatsapp-btn" target="_blank" rel="noopener noreferrer">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z"/></svg>
                Commander sur WhatsApp
            </a>
        </section>
    </main>

<?php echo renderFooter($geo); ?>
