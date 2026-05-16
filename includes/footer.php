<?php
declare(strict_types=1);

function renderFooter(array $geo): string {
    $dir = $geo['dir'];
    $lang = $geo['lang'];
    $year = SITE_YEAR;

    $footerText = [
        'en' => [
            'desc' => 'Premium IPTV streaming service with 40,000+ channels worldwide. Crystal-clear 4K quality.',
            'quick_links' => 'Quick Links',
            'home' => 'Home',
            'offers' => 'Offers',
            'resellers' => 'Resellers',
            'blog' => 'Blog',
            'legal' => 'Legal',
            'dmca' => 'DMCA',
            'refund' => 'Refund Policy',
            'terms' => 'Terms of Service',
            'privacy' => 'Privacy Policy',
            'support' => 'Support',
            'install_guide' => 'Installation Guide',
            'faqs' => 'FAQs',
            'whatsapp' => 'WhatsApp Support',
            'bottom' => "All rights reserved. Premium IPTV Streaming Service.",
        ],
        'fr' => [
            'desc' => 'Service IPTV premium avec plus de 40 000 cha&icirc;nes dans le monde. Qualit&eacute; 4K cristalline.',
            'quick_links' => 'Liens Rapides',
            'home' => 'Accueil',
            'offers' => 'Offres',
            'resellers' => 'Revendeurs',
            'blog' => 'Blog',
            'legal' => 'L&eacute;gal',
            'dmca' => 'DMCA',
            'refund' => 'Politique de Remboursement',
            'terms' => 'Conditions d\'Utilisation',
            'privacy' => 'Politique de Confidentialit&eacute;',
            'support' => 'Assistance',
            'install_guide' => 'Guide d\'Installation',
            'faqs' => 'FAQ',
            'whatsapp' => 'Support WhatsApp',
            'bottom' => "Tous droits r&eacute;serv&eacute;s. Service IPTV Streaming Premium.",
        ],
        'es' => [
            'desc' => 'Servicio IPTV premium con m&aacute;s de 40.000 canales en todo el mundo. Calidad 4K cristalina.',
            'quick_links' => 'Enlaces R&aacute;pidos',
            'home' => 'Inicio',
            'offers' => 'Ofertas',
            'resellers' => 'Revendedores',
            'blog' => 'Blog',
            'legal' => 'Legal',
            'dmca' => 'DMCA',
            'refund' => 'Pol&iacute;tica de Reembolso',
            'terms' => 'T&eacute;rminos de Servicio',
            'privacy' => 'Pol&iacute;tica de Privacidad',
            'support' => 'Soporte',
            'install_guide' => 'Gu&iacute;a de Instalaci&oacute;n',
            'faqs' => 'Preguntas Frecuentes',
            'whatsapp' => 'Soporte WhatsApp',
            'bottom' => "Todos los derechos reservados. Servicio IPTV Streaming Premium.",
        ],
        'sv' => [
            'desc' => 'Premium IPTV-streamingtj&auml;nst med &ouml;ver 40 000 kanaler v&auml;rlden &ouml;ver. Kristallklar 4K-kvalitet.',
            'quick_links' => 'Snabbl&auml;nkar',
            'home' => 'Hem',
            'offers' => 'Erbjudanden',
            'resellers' => '&Aring;terf&ouml;rs&auml;ljare',
            'blog' => 'Blogg',
            'legal' => 'Juridiskt',
            'dmca' => 'DMCA',
            'refund' => '&Aring;terbetalningspolicy',
            'terms' => 'Anv&auml;ndarvillkor',
            'privacy' => 'Integritetspolicy',
            'support' => 'Support',
            'install_guide' => 'Installationsguide',
            'faqs' => 'Vanliga Fr&aring;gor',
            'whatsapp' => 'WhatsApp Support',
            'bottom' => "Alla r&auml;ttigheter f&ouml;rbeh&aring;llna. Premium IPTV Streamingtj&auml;nst.",
        ],
        'nl' => [
            'desc' => 'Premium IPTV-streamingdienst met meer dan 40.000 kanalen wereldwijd. Kristalheldere 4K-kwaliteit.',
            'quick_links' => 'Snelle Links',
            'home' => 'Home',
            'offers' => 'Aanbiedingen',
            'resellers' => 'Resellers',
            'blog' => 'Blog',
            'legal' => 'Juridisch',
            'dmca' => 'DMCA',
            'refund' => 'Terugbetalingsbeleid',
            'terms' => 'Servicevoorwaarden',
            'privacy' => 'Privacybeleid',
            'support' => 'Ondersteuning',
            'install_guide' => 'Installatiehandleiding',
            'faqs' => 'Veelgestelde Vragen',
            'whatsapp' => 'WhatsApp Ondersteuning',
            'bottom' => "Alle rechten voorbehouden. Premium IPTV Streamingdienst.",
        ],
        'de' => [
            'desc' => 'Premium IPTV-Streamingdienst mit &uuml;ber 40.000 Kan&auml;len weltweit. Kristallklare 4K-Qualit&auml;t.',
            'quick_links' => 'Schnelllinks',
            'home' => 'Startseite',
            'offers' => 'Angebote',
            'resellers' => 'Wiederverk&auml;ufer',
            'blog' => 'Blog',
            'legal' => 'Rechtliches',
            'dmca' => 'DMCA',
            'refund' => 'R&uuml;ckerstattungsrichtlinie',
            'terms' => 'Nutzungsbedingungen',
            'privacy' => 'Datenschutzerkl&auml;rung',
            'support' => 'Hilfe',
            'install_guide' => 'Installationsanleitung',
            'faqs' => 'H&auml;ufige Fragen',
            'whatsapp' => 'WhatsApp Hilfe',
            'bottom' => "Alle Rechte vorbehalten. Premium IPTV Streaming-Dienst.",
        ],
    ];

    $t = $footerText[$lang] ?? $footerText['en'];

    return <<<HTML
    <footer class="footer">
        <div class="container">
            <div class="footer-grid">
                <div class="footer-col">
                    <h4>SecureOnePlan</h4>
                    <p class="text-muted" style="font-size:0.85rem;">{$t['desc']}</p>
                </div>
                <div class="footer-col">
                    <h4>{$t['quick_links']}</h4>
                    <a href="{$dir}">{$t['home']}</a>
                    <a href="{$dir}offers">{$t['offers']}</a>
                    <a href="{$dir}iptv-for-resellers">{$t['resellers']}</a>
                    <a href="{$dir}blog">{$t['blog']}</a>
                </div>
                <div class="footer-col">
                    <h4>{$t['legal']}</h4>
                    <a href="/legal/dmca">{$t['dmca']}</a>
                    <a href="/legal/refund-policy">{$t['refund']}</a>
                    <a href="/legal/terms-of-service">{$t['terms']}</a>
                    <a href="/legal/privacy-policy">{$t['privacy']}</a>
                </div>
                <div class="footer-col">
                    <h4>{$t['support']}</h4>
                    <a href="/legal/installation-guide">{$t['install_guide']}</a>
                    <a href="/legal/faqs">{$t['faqs']}</a>
                    <a href="https://wa.me/33644650525" target="_blank" rel="noopener noreferrer">{$t['whatsapp']}</a>
                </div>
            </div>
            <div class="footer-payments">
                <svg width="38" height="24" viewBox="0 0 38 24" role="img" aria-label="Visa"><rect width="38" height="24" rx="4" fill="#1A1F71"/><path d="M15.6 16.2l1.5-9.4h2.4l-1.5 9.4h-2.4zm10.3-9.2c-.5-.2-1.2-.4-2.1-.4-2.3 0-4 1.2-4 3 0 1.3 1.2 2 2.1 2.5.9.4 1.2.7 1.2 1.1 0 .6-.7.9-1.4.9-1 0-1.5-.1-2.3-.5l-.3-.2-.3 2c.6.3 1.6.5 2.7.5 2.5 0 4.1-1.2 4.1-3.1 0-1-.6-1.8-2-2.4-.8-.4-1.3-.7-1.3-1.1 0-.4.4-.8 1.3-.8.7 0 1.3.2 1.7.3l.2.1.4-1.9zM30 6.8h-1.8c-.6 0-1 .2-1.2.7l-3.5 8.7h2.5l.5-1.4h3c.1.3.3 1.4.3 1.4H32L30 6.8zm-3.2 6.3c.2-.5 .9-2.5.9-2.5l.1-.3.2.7.5 2.1h-1.7zM14.2 6.8l-2.2 6.4-.2-1.2c-.4-1.4-1.7-3-3.2-3.7l2.1 8h2.5l3.7-9.5h-2.7z" fill="#fff"/><path d="M9.5 6.8H5.9l-.1.2c3 .8 5 2.6 5.8 4.8l-.8-4.2c-.1-.5-.5-.7-1.3-.8z" fill="#F9A533"/></svg>
                <svg width="38" height="24" viewBox="0 0 38 24" role="img" aria-label="Mastercard"><rect width="38" height="24" rx="4" fill="#252525"/><circle cx="15" cy="12" r="7" fill="#EB001B"/><circle cx="23" cy="12" r="7" fill="#F79E1B"/><path d="M19 7.3a7 7 0 0 0-2.6 4.7A7 7 0 0 0 19 16.7a7 7 0 0 0 2.6-4.7A7 7 0 0 0 19 7.3z" fill="#FF5F00"/></svg>
                <svg width="38" height="24" viewBox="0 0 38 24" role="img" aria-label="PayPal"><rect width="38" height="24" rx="4" fill="#253B80"/><path d="M13.3 7h3.2c1.5 0 2.6.6 2.4 2.2-.3 2.2-1.6 3.4-3.5 3.4h-.8c-.3 0-.5.2-.5.4l-.5 2.8c0 .2-.2.3-.4.3h-1.6c-.2 0-.4-.2-.3-.4l1.3-8.3c0-.2.3-.4.7-.4z" fill="#fff"/><path d="M22 7h3.2c1.5 0 2.1.6 1.9 2.2-.3 2.2-1.4 3.4-3.3 3.4h-.9c-.2 0-.4.2-.5.4l-.4 2.8c0 .2-.2.3-.4.3h-1.6c-.3 0-.4-.2-.4-.4L21.3 7.4c.1-.2.4-.4.7-.4z" fill="#179BD7"/></svg>
                <svg width="38" height="24" viewBox="0 0 38 24" role="img" aria-label="Stripe"><rect width="38" height="24" rx="4" fill="#635BFF"/><path d="M17.4 10.3c0-.6.5-.8 1.3-.8.9 0 2.2.3 3.1.8V7.6c-1-.4-2.1-.6-3.1-.6-2.6 0-4.3 1.3-4.3 3.6 0 3.5 4.8 2.9 4.8 4.4 0 .7-.6.9-1.4.9-1.2 0-2.7-.5-3.5-1.1v2.8c1.2.5 2.4.7 3.5.7 2.6 0 4.4-1.3 4.4-3.6 0-3.8-4.8-3.1-4.8-4.4z" fill="#fff"/></svg>
            </div>
            <div class="footer-bottom">
                &copy; {$year} SecureOnePlan. {$t['bottom']}
            </div>
        </div>
    </footer>
    <!-- Sticky WhatsApp Button -->
    <a href="https://wa.me/33644650525" class="wa-sticky" target="_blank" rel="noopener noreferrer" aria-label="Contact WhatsApp">
        <svg viewBox="0 0 24 24" fill="currentColor"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z"/></svg>
    </a>
</body>
</html>
HTML;
}
