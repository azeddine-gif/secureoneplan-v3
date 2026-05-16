<?php
declare(strict_types=1);

/**
 * Spanish Home Page (ES)
 * Follows the same template as the French master page.
 */

require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/geo.php';
require_once __DIR__ . '/../includes/head.php';
require_once __DIR__ . '/../includes/header.php';
require_once __DIR__ . '/../includes/footer.php';
require_once __DIR__ . '/../includes/pricing.php';
require_once __DIR__ . '/../includes/whatsapp.php';
require_once __DIR__ . '/../includes/sports-rss.php';
require_once __DIR__ . '/../includes/blog-articles.php';
require_once __DIR__ . '/../includes/blog-links.php';
require_once __DIR__ . '/../includes/logos-marquee.php';

$geo = GEO_CONFIG['ES'];
$lang = 'es';

echo renderHead([
    'title' => 'Mejor IPTV España 2026 - Suscripción Premium | SecureOnePlan',
    'description' => 'Comprar IPTV estable sin cortes. 40.000+ canales, fútbol 4K, canales autonómicos. Servidor IPTV privado España. Prueba gratis 24h.',
    'canonical' => SITE_URL . '/es/',
    'lang' => 'es',
    'keywords' => 'Mejor IPTV España 2026 opiniones, Comprar IPTV estable sin cortes, Listas IPTV Movistar canales actualizadas, Suscripción IPTV Premium España, IPTV Smarters Pro configuración España, Mejor IPTV para fútbol 4K, IPTV España legal alternativa, Servidor IPTV privado España, Instalar IPTV en Smart TV Samsung LG, IPTV con canales autonómicos España',
    'geo' => $geo,
    'page_type' => 'home',
]);

echo renderHeader($geo, 'home');

$heroTitle = t('hero_title', $lang);
$heroSub = t('hero_subtitle', $lang);
$ctaText = t('cta', $lang);
$ctaLink = htmlspecialchars(buildWhatsAppLink('Inquiry', 'Home Page', 'España'), ENT_QUOTES, 'UTF-8');
$features = t('features', $lang);
?>

    <main>
        <!-- Hero -->
        <section class="hero">
            <div class="container">
                <h1><span><?= htmlspecialchars($heroTitle) ?></span></h1>
                <p><?= htmlspecialchars($heroSub) ?></p>
                <a href="<?= $ctaLink ?>" class="hero-cta" target="_blank" rel="noopener noreferrer">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z"/></svg>
                    <?= htmlspecialchars($ctaText) ?>
                </a>
            </div>
        </section>

        <!-- Why SecureOnePlan -->
        <section class="container">
            <h2 class="section-title">&iquest;Por Qu&eacute; Elegir SecureOnePlan?</h2>
            <?= renderStreamingMarquee() ?>
            <div class="features-grid">
                <div class="feature-card">
                    <svg width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="#007AFF" stroke-width="1.5" aria-hidden="true"><rect x="2" y="3" width="20" height="14" rx="2"/><path d="M8 21h8M12 17v4"/></svg>
                    <h3>40.000+ Canales en Vivo</h3>
                    <p class="text-muted">Accede a canales de todo el mundo, incluyendo canales españoles, deportes, películas y entretenimiento en calidad 4K y FHD.</p>
                </div>
                <div class="feature-card">
                    <svg width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="#007AFF" stroke-width="1.5" aria-hidden="true"><path d="M13 2L3 14h9l-1 8 10-12h-9l1-8z"/></svg>
                    <h3>Tecnología Anti-Freeze</h3>
                    <p class="text-muted">Nuestra infraestructura avanzada garantiza streaming sin interrupciones. Se acabaron los buffering y los cortes.</p>
                </div>
                <div class="feature-card">
                    <svg width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="#007AFF" stroke-width="1.5" aria-hidden="true"><path d="M21 15v4a2 2 0 01-2 2H5a2 2 0 01-2-2v-4"/><polyline points="7 10 12 15 17 10"/><line x1="12" y1="15" x2="12" y2="3"/></svg>
                    <h3>55.000+ Películas y Series VOD</h3>
                    <p class="text-muted">Biblioteca masiva de vídeos bajo demanda con los últimos estrenos. Mejor que Netflix, Disney+ y Amazon Prime juntos.</p>
                </div>
                <div class="feature-card">
                    <svg width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="#007AFF" stroke-width="1.5" aria-hidden="true"><rect x="5" y="2" width="14" height="20" rx="2"/><line x1="12" y1="18" x2="12" y2="18"/></svg>
                    <h3>Todos los Dispositivos</h3>
                    <p class="text-muted">Smart TV, Firestick, Android Box, iPhone, iPad, PC, MAC. Compatible con TiviMate, IBO Player, Smartone Player y más.</p>
                </div>
                <div class="feature-card">
                    <svg width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="#007AFF" stroke-width="1.5" aria-hidden="true"><circle cx="12" cy="12" r="10"/><path d="M2 12h20M12 2a15.3 15.3 0 014 10 15.3 15.3 0 01-4 10 15.3 15.3 0 01-4-10 15.3 15.3 0 014-10z"/></svg>
                    <h3>Guía EPG Completa</h3>
                    <p class="text-muted">Guía electrónica de programación con 7 días de recuperación. No te pierdas nunca más tus programas y partidos favoritos.</p>
                </div>
                <div class="feature-card">
                    <svg width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="#007AFF" stroke-width="1.5" aria-hidden="true"><path d="M22 16.92v3a2 2 0 01-2.18 2 19.79 19.79 0 01-8.63-3.07 19.5 19.5 0 01-6-6A19.79 19.79 0 012.12 4.18 2 2 0 014.11 2h3a2 2 0 012 1.72c.127.96.361 1.903.7 2.81a2 2 0 01-.45 2.11L8.09 9.91a16 16 0 006 6l1.27-1.27a2 2 0 012.11-.45c.907.339 1.85.573 2.81.7A2 2 0 0122 16.92z"/></svg>
                    <h3>Soporte 24/7</h3>
                    <p class="text-muted">Equipo de soporte en español disponible en WhatsApp. Instalación gratuita y asistencia técnica en tiempo real.</p>
                </div>
            </div>
        </section>

        <!-- TV Showcase Section -->
        <section class="tv-showcase">
            <div class="container">
                <h2 class="section-title">Mira Donde Quieras, En Todas Tus Pantallas</h2>
                <div class="tv-frame">
                    <div class="tv-screen">
                        <img src="../assets/img/slide-sports-streaming.webp" alt="IPTV streaming deportes en vivo - amigos viendo futbol en 4K" width="1200" height="675" loading="lazy">
                    </div>
                    <div class="tv-stand"></div>
                    <div class="tv-base"></div>
                </div>
                <?= renderDeviceMarquee() ?>
            </div>
        </section>

        <!-- Stats Bar -->
        <section class="stats-bar">
            <div class="container">
                <div class="stats-grid">
                    <div class="stat-item">
                        <div class="stat-icon"><svg viewBox="0 0 24 24"><path d="M12 2C6.477 2 2 6.477 2 12s4.477 10 10 10 10-4.477 10-10S17.523 2 12 2zm-1 17.93c-3.95-.49-7-3.85-7-7.93 0-.62.08-1.21.21-1.79L9 15v1c0 1.1.9 2 2 2v1.93zm6.9-2.54c-.26-.81-1-1.39-1.9-1.39h-1v-3c0-.55-.45-1-1-1H8v-2h2c.55 0 1-.45 1-1V7h2c1.1 0 2-.9 2-2v-.41c2.93 1.19 5 4.06 5 7.41 0 2.08-.8 3.97-2.1 5.39z"/></svg></div>
                        <div><div class="stat-number">129+</div><div class="stat-label">Pa&iacute;ses</div></div>
                    </div>
                    <div class="stat-item">
                        <div class="stat-icon"><svg viewBox="0 0 24 24"><path d="M19.14 12.94c.04-.3.06-.61.06-.94 0-.32-.02-.64-.07-.94l2.03-1.58c.18-.14.23-.41.12-.61l-1.92-3.32c-.12-.22-.37-.29-.59-.22l-2.39.96c-.5-.38-1.03-.7-1.62-.94l-.36-2.54c-.04-.24-.24-.41-.48-.41h-3.84c-.24 0-.43.17-.47.41l-.36 2.54c-.59.24-1.13.57-1.62.94l-2.39-.96c-.22-.08-.47 0-.59.22L2.74 8.87c-.12.21-.08.47.12.61l2.03 1.58c-.05.3-.07.62-.07.94s.02.64.07.94l-2.03 1.58c-.18.14-.23.41-.12.61l1.92 3.32c.12.22.37.29.59.22l2.39-.96c.5.38 1.03.7 1.62.94l.36 2.54c.05.24.24.41.48.41h3.84c.24 0 .44-.17.47-.41l.36-2.54c.59-.24 1.13-.56 1.62-.94l2.39.96c.22.08.47 0 .59-.22l1.92-3.32c.12-.22.07-.47-.12-.61l-2.01-1.58zM12 15.6c-1.98 0-3.6-1.62-3.6-3.6s1.62-3.6 3.6-3.6 3.6 1.62 3.6 3.6-1.62 3.6-3.6 3.6z"/></svg></div>
                        <div><div class="stat-number">999+</div><div class="stat-label">L&iacute;neas Activas</div></div>
                    </div>
                    <div class="stat-item">
                        <div class="stat-icon"><svg viewBox="0 0 24 24"><path d="M12 17.27L18.18 21l-1.64-7.03L22 9.24l-7.19-.61L12 2 9.19 8.63 2 9.24l5.46 4.73L5.82 21z"/></svg></div>
                        <div><div class="stat-number">7.000+</div><div class="stat-label">Rese&ntilde;as Positivas</div></div>
                    </div>
                    <div class="stat-item">
                        <div class="stat-icon"><svg viewBox="0 0 24 24"><path d="M16 11c1.66 0 2.99-1.34 2.99-3S17.66 5 16 5c-1.66 0-3 1.34-3 3s1.34 3 3 3zm-8 0c1.66 0 2.99-1.34 2.99-3S9.66 5 8 5C6.34 5 5 6.34 5 8s1.34 3 3 3zm0 2c-2.33 0-7 1.17-7 3.5V19h14v-2.5c0-2.33-4.67-3.5-7-3.5zm8 0c-.29 0-.62.02-.97.05 1.16.84 1.97 1.97 1.97 3.45V19h6v-2.5c0-2.33-4.67-3.5-7-3.5z"/></svg></div>
                        <div><div class="stat-number">9.500+</div><div class="stat-label">Clientes Satisfechos</div></div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Pricing -->
        <?= renderPricingGrid($geo) ?>

        <!-- Testimonials -->
        <section class="testimonials-section">
            <div class="container">
                <h2 class="section-title">Lo Que Dicen Nuestros Clientes</h2>
                <div class="testimonials-grid">
                    <div class="testimonial-card">
                        <img src="https://comprar-iptvespana.com/wp-content/uploads/2025/01/h-1_1.webp" alt="Mejor IPTV Espa&ntilde;a 2026 - opini&oacute;n cliente 5 estrellas" class="testimonial-img" loading="lazy">
                        <div class="testimonial-body">
                            <div class="testimonial-stars">&#9733;&#9733;&#9733;&#9733;&#9733;</div>
                            <p class="testimonial-text">"&iexcl;Servicio incre&iacute;ble! Calidad cristalina en todos mis dispositivos. El mejor IPTV que he probado."</p>
                            <p class="testimonial-author">Carlos R. &mdash; Espa&ntilde;a</p>
                        </div>
                    </div>
                    <div class="testimonial-card">
                        <img src="https://comprar-iptvespana.com/wp-content/uploads/2025/01/i-6.webp" alt="Suscripci&oacute;n IPTV Premium Espa&ntilde;a - rese&ntilde;a cliente verificado" class="testimonial-img" loading="lazy">
                        <div class="testimonial-body">
                            <div class="testimonial-stars">&#9733;&#9733;&#9733;&#9733;&#9733;</div>
                            <p class="testimonial-text">"La instalaci&oacute;n fue super f&aacute;cil y el soporte me ayud&oacute; en minutos por WhatsApp. &iexcl;Sin cortes!"</p>
                            <p class="testimonial-author">Mar&iacute;a G. &mdash; Espa&ntilde;a</p>
                        </div>
                    </div>
                    <div class="testimonial-card">
                        <img src="https://comprar-iptvespana.com/wp-content/uploads/2025/01/f-1_1.webp" alt="IPTV Espa&ntilde;a estable 2026 - testimonio usuario satisfecho" class="testimonial-img" loading="lazy">
                        <div class="testimonial-body">
                            <div class="testimonial-stars">&#9733;&#9733;&#9733;&#9733;&#9733;</div>
                            <p class="testimonial-text">"Cancel&eacute; Netflix y Disney+. Todo est&aacute; en un solo lugar. La calidad 4K es impresionante."</p>
                            <p class="testimonial-author">Antonio P. &mdash; Espa&ntilde;a</p>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Live Sports -->
        <?= renderSportsSection('es') ?>

        <!-- Compatible Apps -->
        <section class="container" style="padding: 60px 0; text-align: center;">
            <h2 class="section-title">Aplicaciones Compatibles</h2>
            <div style="display: flex; flex-wrap: wrap; justify-content: center; gap: 24px;">
                <?php
                $apps = ['TiviMate', 'IBO Player Pro', 'Smartone Player', 'IPTV Smarters', 'Xtream Codes', 'VLC Player', 'Perfect Player', 'GSE Smart IPTV'];
                foreach ($apps as $app):
                    $safeApp = htmlspecialchars($app, ENT_QUOTES, 'UTF-8');
                ?>
                <div style="background: var(--card-bg); border: 1px solid var(--card-border); border-radius: var(--radius-sm); padding: 16px 24px; font-size: 0.9rem; font-weight: 500;">
                    <?= $safeApp ?>
                </div>
                <?php endforeach; ?>
            </div>
        </section>

        <?= renderBlogLinks($lang, 'es') ?>

        <!-- FAQ Schema -->
        <section class="container" style="padding: 60px 0;">
            <h2 class="section-title">Preguntas Frecuentes</h2>
            <?php
            $faqs = [
                ['q' => '¿Qué es IPTV y cómo funciona?', 'a' => 'IPTV (Internet Protocol Television) permite ver televisión a través de internet. Con SecureOnePlan, recibes un enlace M3U o credenciales Xtream Codes para configurar en tu aplicación favorita (TiviMate, IBO Player, etc.) y acceder a más de 40.000 canales.'],
                ['q' => '¿En qué dispositivos puedo usar SecureOnePlan?', 'a' => 'SecureOnePlan es compatible con Smart TV (Samsung, LG), Amazon Firestick, Android Box, iPhone, iPad, PC, MAC, tabletas, MAG, Enigma2, Formuler y todos los dispositivos que soporten aplicaciones IPTV.'],
                ['q' => '¿Ofrecen una prueba gratuita?', 'a' => '¡Sí! Contáctanos por WhatsApp para obtener una prueba gratuita de 24h y descubrir la calidad de nuestro servicio antes de suscribirte.'],
                ['q' => '¿Cómo instalar SecureOnePlan?', 'a' => 'La instalación es sencilla y nuestro equipo te guía paso a paso por WhatsApp. Consulta también nuestra guía de instalación detallada para cada dispositivo.'],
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
    </main>

<?php echo renderFooter($geo); ?>
