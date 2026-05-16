<?php
declare(strict_types=1);

require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/geo.php';
require_once __DIR__ . '/../includes/head.php';
require_once __DIR__ . '/../includes/header.php';
require_once __DIR__ . '/../includes/footer.php';
require_once __DIR__ . '/../includes/pricing.php';
require_once __DIR__ . '/../includes/whatsapp.php';

$geo = GEO_CONFIG['ES'];
$lang = 'es';

echo renderHead([
    'title'       => 'Ofertas y Planes IPTV - SecureOnePlan España 2026',
    'description' => 'Descubre nuestras ofertas IPTV premium: 40.000+ canales, calidad 4K, VOD ilimitado. Elige el plan perfecto para España. Garantía de devolución 24h.',
    'canonical'   => SITE_URL . '/es/offers',
    'lang'        => 'es',
    'keywords'    => 'ofertas IPTV, suscripción IPTV España, precios IPTV, IPTV barato, planes IPTV 2026, IPTV premium, SecureOnePlan precios',
]);

echo renderHeader($geo, 'offers');

$ctaLink = htmlspecialchars(buildWhatsAppLink('Inquiry', 'Offers Page', $geo['name']), ENT_QUOTES, 'UTF-8');
?>

    <main>
        <!-- Hero -->
        <section class="hero">
            <div class="container">
                <h1><span>Nuestros Planes IPTV Premium</span></h1>
                <p>Elige el plan perfecto para tus necesidades de streaming</p>
            </div>
        </section>

        <!-- Pricing Grid -->
        <?= renderPricingGrid($geo) ?>

        <!-- What's Included -->
        <section class="container" style="padding: 80px 0;">
            <h2 class="section-title">Lo Que Incluye Cada Plan</h2>
            <div class="features-grid">
                <div class="feature-card">
                    <svg width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="#007AFF" stroke-width="1.5" aria-hidden="true"><rect x="2" y="3" width="20" height="14" rx="2"/><path d="M8 21h8M12 17v4"/></svg>
                    <h3>40.000+ Canales en Vivo</h3>
                    <p class="text-muted">Accede a canales de todo el mundo incluyendo deportes, cine, entretenimiento y noticias en directo.</p>
                </div>
                <div class="feature-card">
                    <svg width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="#007AFF" stroke-width="1.5" aria-hidden="true"><polygon points="23 7 16 12 23 17 23 7"/><rect x="1" y="5" width="15" height="14" rx="2"/></svg>
                    <h3>Calidad 4K y FHD</h3>
                    <p class="text-muted">Disfruta de una imagen cristalina en Ultra HD 4K y Full HD en todos tus canales y contenidos VOD.</p>
                </div>
                <div class="feature-card">
                    <svg width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="#007AFF" stroke-width="1.5" aria-hidden="true"><path d="M21 15v4a2 2 0 01-2 2H5a2 2 0 01-2-2v-4"/><polyline points="7 10 12 15 17 10"/><line x1="12" y1="15" x2="12" y2="3"/></svg>
                    <h3>55.000+ Biblioteca VOD</h3>
                    <p class="text-muted">Películas, series y documentales bajo demanda. Los últimos estrenos actualizados diariamente.</p>
                </div>
                <div class="feature-card">
                    <svg width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="#007AFF" stroke-width="1.5" aria-hidden="true"><path d="M13 2L3 14h9l-1 8 10-12h-9l1-8z"/></svg>
                    <h3>Tecnología Anti-Freeze</h3>
                    <p class="text-muted">Streaming fluido y sin interrupciones gracias a nuestra infraestructura de servidores avanzada y optimizada.</p>
                </div>
                <div class="feature-card">
                    <svg width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="#007AFF" stroke-width="1.5" aria-hidden="true"><circle cx="12" cy="12" r="10"/><path d="M2 12h20M12 2a15.3 15.3 0 014 10 15.3 15.3 0 01-4 10 15.3 15.3 0 01-4-10 15.3 15.3 0 014-10z"/></svg>
                    <h3>Guía EPG Completa</h3>
                    <p class="text-muted">Guía electrónica de programación integrada para navegar fácilmente entre todos tus canales favoritos.</p>
                </div>
                <div class="feature-card">
                    <svg width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="#007AFF" stroke-width="1.5" aria-hidden="true"><rect x="5" y="2" width="14" height="20" rx="2"/><line x1="12" y1="18" x2="12" y2="18"/></svg>
                    <h3>Soporte Multi-Dispositivo</h3>
                    <p class="text-muted">Compatible con Smart TV, Firestick, Android, iOS, PC y MAC. Conecta todas tus pantallas.</p>
                </div>
                <div class="feature-card">
                    <svg width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="#007AFF" stroke-width="1.5" aria-hidden="true"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
                    <h3>Catch-Up TV (7 días)</h3>
                    <p class="text-muted">Revive tus programas de los últimos 7 días. No te pierdas nunca más tus emisiones favoritas.</p>
                </div>
                <div class="feature-card">
                    <svg width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="#007AFF" stroke-width="1.5" aria-hidden="true"><path d="M22 16.92v3a2 2 0 01-2.18 2 19.79 19.79 0 01-8.63-3.07 19.5 19.5 0 01-6-6A19.79 19.79 0 012.12 4.18 2 2 0 014.11 2h3a2 2 0 012 1.72c.127.96.361 1.903.7 2.81a2 2 0 01-.45 2.11L8.09 9.91a16 16 0 006 6l1.27-1.27a2 2 0 012.11-.45c.907.339 1.85.573 2.81.7A2 2 0 0122 16.92z"/></svg>
                    <h3>Soporte WhatsApp 24/7</h3>
                    <p class="text-muted">Asistencia técnica en español disponible en todo momento vía WhatsApp. Instalación gratuita incluida.</p>
                </div>
            </div>
        </section>

        <!-- Money-Back Guarantee -->
        <section class="container" style="padding: 0 0 80px;">
            <div class="bridge-banner">
                <svg width="48" height="48" viewBox="0 0 24 24" fill="none" stroke="#007AFF" stroke-width="1.5" aria-hidden="true"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/></svg>
                <h2>Garantía de Devolución de 24 Horas</h2>
                <p class="text-muted">Prueba nuestro servicio sin riesgo. Si no estás completamente satisfecho en las primeras 24 horas, te devolvemos el dinero íntegramente. Sin preguntas, sin complicaciones.</p>
            </div>
        </section>

        <!-- How to Order -->
        <section class="container" style="padding: 0 0 80px;">
            <h2 class="section-title">Cómo Pedir</h2>
            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 32px; max-width: 900px; margin: 0 auto;">
                <div style="text-align: center;">
                    <div class="text-accent" style="width: 56px; height: 56px; border-radius: 50%; border: 2px solid var(--accent); display: flex; align-items: center; justify-content: center; margin: 0 auto 16px; font-size: 1.5rem; font-weight: 700;">1</div>
                    <h3>Elige Tu Plan</h3>
                    <p class="text-muted">Selecciona la suscripción que mejor se adapte a tus necesidades entre nuestras ofertas anteriores.</p>
                </div>
                <div style="text-align: center;">
                    <div class="text-accent" style="width: 56px; height: 56px; border-radius: 50%; border: 2px solid var(--accent); display: flex; align-items: center; justify-content: center; margin: 0 auto 16px; font-size: 1.5rem; font-weight: 700;">2</div>
                    <h3>Contáctanos por WhatsApp</h3>
                    <p class="text-muted">Envíanos un mensaje por WhatsApp con el plan elegido. Nuestro equipo te responderá al instante.</p>
                </div>
                <div style="text-align: center;">
                    <div class="text-accent" style="width: 56px; height: 56px; border-radius: 50%; border: 2px solid var(--accent); display: flex; align-items: center; justify-content: center; margin: 0 auto 16px; font-size: 1.5rem; font-weight: 700;">3</div>
                    <h3>Empieza a Ver</h3>
                    <p class="text-muted">Recibe tus credenciales y empieza a hacer streaming instantáneamente en todos tus dispositivos.</p>
                </div>
            </div>
        </section>

        <!-- Final CTA -->
        <section class="container" style="padding: 0 0 80px; text-align: center;">
            <a href="<?= $ctaLink ?>" class="whatsapp-btn" target="_blank" rel="noopener noreferrer">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z"/></svg>
                Pedir por WhatsApp
            </a>
        </section>
    </main>

<?php echo renderFooter($geo); ?>
