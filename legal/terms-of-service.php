<?php
declare(strict_types=1);

require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/geo.php';
require_once __DIR__ . '/../includes/head.php';
require_once __DIR__ . '/../includes/header.php';
require_once __DIR__ . '/../includes/footer.php';
require_once __DIR__ . '/../includes/pricing.php';
require_once __DIR__ . '/../includes/whatsapp.php';

$geo = GEO_CONFIG['US'];
$lang = 'en';

echo renderHead([
    'title' => 'Terms of Service - SecureOnePlan',
    'description' => 'Terms of Service for SecureOnePlan IPTV. Read about account terms, payment policies, acceptable use, and service availability.',
    'canonical' => SITE_URL . '/legal/terms-of-service',
    'lang' => 'en',
]);

echo renderHeader($geo, '');
?>

    <main>
        <article class="container" style="max-width: 800px; padding-top: 140px; padding-bottom: 80px;">

            <h1 style="font-size: clamp(2rem, 5vw, 3rem); font-weight: 800; letter-spacing: -0.03em; margin-bottom: 12px;">Terms of Service</h1>
            <p style="color: var(--text-muted); margin-bottom: 40px; font-size: 0.9rem;">Last updated: January 1, <?= SITE_YEAR ?></p>

            <style>
                .legal-section { margin-bottom: 40px; }
                .legal-section h2 { font-size: 1.5rem; font-weight: 700; color: #fff; margin-bottom: 16px; }
                .legal-section p, .legal-section li { color: var(--text-muted); line-height: 1.8; font-size: 0.95rem; }
                .legal-section ul, .legal-section ol { padding-left: 24px; margin-top: 12px; margin-bottom: 12px; }
                .legal-section li { margin-bottom: 8px; }
                .legal-notice { background: var(--card-bg); border: 1px solid var(--card-border); border-radius: var(--radius-sm); padding: 20px 24px; margin: 20px 0; }
                .legal-notice p { margin: 0; }
                .legal-link { color: var(--accent); text-decoration: none; }
                .legal-link:hover { text-decoration: underline; }
            </style>

            <div class="legal-section">
                <h2>Acceptance of Terms</h2>
                <p>By accessing or using the SecureOnePlan website and services, you agree to be bound by these Terms of Service. If you do not agree with any part of these terms, you must not use our service. These terms apply to all users, visitors, and others who access or use the service.</p>
            </div>

            <div class="legal-section">
                <h2>Service Description</h2>
                <p>SecureOnePlan provides an IPTV streaming service that delivers television content over the internet. Our service includes access to live TV channels, video-on-demand (VOD) content, and electronic program guides (EPG). The service is delivered via M3U playlists or Xtream Codes credentials compatible with popular IPTV applications.</p>
            </div>

            <div class="legal-section">
                <h2>Account Terms</h2>
                <ul>
                    <li>You must provide accurate and complete information when subscribing to our service.</li>
                    <li>You are responsible for maintaining the security of your account credentials.</li>
                    <li>You must not share your subscription credentials with others unless your plan specifically allows multiple connections.</li>
                    <li>You must be at least 18 years of age to use our service.</li>
                    <li>SecureOnePlan reserves the right to suspend or terminate accounts that violate these terms.</li>
                </ul>
            </div>

            <div class="legal-section">
                <h2>Payment Terms</h2>
                <ul>
                    <li>All prices are listed in the applicable currency for your region and include all applicable fees.</li>
                    <li>Payment is required before service activation.</li>
                    <li>Subscriptions are for the selected period (1, 3, 6, or 12 months) and do not auto-renew.</li>
                    <li>Refunds are available within 24 hours of activation as described in our <a href="/legal/refund-policy" class="legal-link">Refund Policy</a>.</li>
                    <li>We accept payment methods as communicated through our WhatsApp support channel.</li>
                </ul>
            </div>

            <div class="legal-section">
                <h2>Acceptable Use</h2>
                <p>When using SecureOnePlan, you agree not to:</p>
                <ul>
                    <li>Redistribute, resell, or share your subscription credentials without authorization.</li>
                    <li>Use the service for any unlawful purpose or in violation of any local, state, national, or international law.</li>
                    <li>Attempt to reverse engineer, decompile, or disassemble any aspect of the service.</li>
                    <li>Use automated systems, bots, or scripts to access the service.</li>
                    <li>Interfere with or disrupt the integrity or performance of the service.</li>
                    <li>Record, download, or redistribute any content delivered through the service.</li>
                </ul>
                <div class="legal-notice">
                    <p><strong style="color: #fff;">Note:</strong> Violation of the acceptable use policy may result in immediate termination of your subscription without refund.</p>
                </div>
            </div>

            <div class="legal-section">
                <h2>Service Availability</h2>
                <p>SecureOnePlan strives to provide uninterrupted service with 99.9% uptime. However, we do not guarantee that the service will be available at all times. Service may be temporarily unavailable due to maintenance, updates, or circumstances beyond our control. We are not liable for any interruptions, delays, or errors in the service.</p>
            </div>

            <div class="legal-section">
                <h2>Limitation of Liability</h2>
                <p>To the maximum extent permitted by applicable law, SecureOnePlan shall not be liable for any indirect, incidental, special, consequential, or punitive damages, including but not limited to loss of profits, data, or use, arising out of or in connection with the use of our service. Our total liability for any claim arising from these terms or the service shall not exceed the amount paid by you for the subscription in question.</p>
            </div>

            <div class="legal-section">
                <h2>Modifications</h2>
                <p>SecureOnePlan reserves the right to modify or replace these Terms of Service at any time. We will notify users of significant changes by updating the "Last updated" date at the top of this page. Your continued use of the service after any changes constitutes acceptance of the new terms. We encourage you to review these terms periodically.</p>
            </div>

            <div class="legal-section">
                <h2>Governing Law</h2>
                <p>These Terms of Service shall be governed by and construed in accordance with applicable laws, without regard to conflict of law principles. Any disputes arising from or relating to these terms or the service shall be resolved through good-faith negotiation between the parties.</p>
            </div>

            <div class="legal-section">
                <h2>Contact</h2>
                <p>If you have any questions about these Terms of Service, please contact us via WhatsApp:</p>
                <div style="margin-top: 20px;">
                    <a href="https://wa.me/<?= WHATSAPP_NUMBER ?>?text=<?= rawurlencode('Hello, I have a question about SecureOnePlan Terms of Service.') ?>" class="whatsapp-btn" style="max-width: 320px;" target="_blank" rel="noopener noreferrer">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z"/></svg>
                        Contact via WhatsApp
                    </a>
                </div>
            </div>

        </article>
    </main>

<?php echo renderFooter($geo); ?>
