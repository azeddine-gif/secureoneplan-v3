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
    'title' => 'Privacy Policy - SecureOnePlan',
    'description' => 'Privacy Policy for SecureOnePlan. Learn how we collect, use, store, and protect your personal information. GDPR compliant.',
    'canonical' => SITE_URL . '/legal/privacy-policy',
    'lang' => 'en',
]);

echo renderHeader($geo, '');
?>

    <main>
        <article class="container" style="max-width: 800px; padding-top: 140px; padding-bottom: 80px;">

            <h1 style="font-size: clamp(2rem, 5vw, 3rem); font-weight: 800; letter-spacing: -0.03em; margin-bottom: 12px;">Privacy Policy</h1>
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
                <h2>Information We Collect</h2>
                <p>SecureOnePlan collects the following types of information when you use our service:</p>
                <ul>
                    <li><strong style="color: #fff;">Contact Information:</strong> WhatsApp number, name, or other contact details you provide when placing an order or contacting support.</li>
                    <li><strong style="color: #fff;">Payment Information:</strong> Transaction details related to your subscription purchase. We do not store full payment card details.</li>
                    <li><strong style="color: #fff;">Device Information:</strong> Device type and application used, to provide optimal setup assistance.</li>
                    <li><strong style="color: #fff;">Usage Data:</strong> General service usage patterns to improve our infrastructure and content offerings.</li>
                    <li><strong style="color: #fff;">Website Analytics:</strong> IP address, browser type, pages visited, and referring URLs collected through standard web analytics.</li>
                </ul>
            </div>

            <div class="legal-section">
                <h2>How We Use Information</h2>
                <p>We use the information we collect for the following purposes:</p>
                <ul>
                    <li>To provide, activate, and manage your IPTV subscription.</li>
                    <li>To communicate with you about your account, orders, and support requests.</li>
                    <li>To improve our service quality, content offerings, and user experience.</li>
                    <li>To send important service updates and notifications.</li>
                    <li>To detect and prevent fraud, abuse, or unauthorized use of our service.</li>
                    <li>To comply with legal obligations and enforce our Terms of Service.</li>
                </ul>
            </div>

            <div class="legal-section">
                <h2>Data Storage</h2>
                <p>Your personal information is stored on secure servers with industry-standard encryption and security measures. We implement appropriate technical and organizational safeguards to protect your data against unauthorized access, alteration, disclosure, or destruction. Access to personal data is restricted to authorized personnel only.</p>
            </div>

            <div class="legal-section">
                <h2>Third-Party Services</h2>
                <p>We may use third-party services to facilitate our operations. These services may have access to limited personal information only as necessary to perform their functions:</p>
                <ul>
                    <li><strong style="color: #fff;">Payment Processors:</strong> To process subscription payments securely.</li>
                    <li><strong style="color: #fff;">Analytics Providers:</strong> To analyze website traffic and usage patterns.</li>
                    <li><strong style="color: #fff;">WhatsApp (Meta):</strong> For customer communication and support.</li>
                </ul>
                <p>We do not sell, trade, or rent your personal information to third parties for marketing purposes.</p>
            </div>

            <div class="legal-section">
                <h2>Cookies</h2>
                <p>Our website uses cookies and similar technologies to enhance your browsing experience. Cookies are small text files stored on your device that help us:</p>
                <ul>
                    <li>Remember your preferences and settings.</li>
                    <li>Analyze website traffic and performance.</li>
                    <li>Deliver relevant content based on your region.</li>
                </ul>
                <p>You can control cookie preferences through your browser settings. Disabling cookies may affect certain features of our website.</p>
            </div>

            <div class="legal-section">
                <h2>Your Rights (GDPR)</h2>
                <p>If you are located in the European Economic Area (EEA), you have the following rights under the General Data Protection Regulation (GDPR):</p>
                <ul>
                    <li><strong style="color: #fff;">Right of Access:</strong> You can request a copy of the personal data we hold about you.</li>
                    <li><strong style="color: #fff;">Right to Rectification:</strong> You can request correction of inaccurate or incomplete data.</li>
                    <li><strong style="color: #fff;">Right to Erasure:</strong> You can request deletion of your personal data ("right to be forgotten").</li>
                    <li><strong style="color: #fff;">Right to Restrict Processing:</strong> You can request that we limit the processing of your data.</li>
                    <li><strong style="color: #fff;">Right to Data Portability:</strong> You can request your data in a structured, machine-readable format.</li>
                    <li><strong style="color: #fff;">Right to Object:</strong> You can object to the processing of your personal data.</li>
                </ul>
                <p>To exercise any of these rights, please contact us via WhatsApp. We will respond to your request within 30 days.</p>
            </div>

            <div class="legal-section">
                <h2>Data Retention</h2>
                <p>We retain your personal information only for as long as necessary to fulfill the purposes outlined in this Privacy Policy, unless a longer retention period is required by law. When your subscription expires and no longer serves an active purpose, we will securely delete or anonymize your data within a reasonable timeframe.</p>
            </div>

            <div class="legal-section">
                <h2>Children's Privacy</h2>
                <p>SecureOnePlan is not intended for use by individuals under the age of 18. We do not knowingly collect personal information from children. If we become aware that a child under 18 has provided us with personal data, we will take steps to delete such information promptly.</p>
            </div>

            <div class="legal-section">
                <h2>Changes to This Policy</h2>
                <p>SecureOnePlan may update this Privacy Policy from time to time. We will notify users of any significant changes by updating the "Last updated" date at the top of this page. We encourage you to review this Privacy Policy periodically to stay informed about how we protect your information.</p>
            </div>

            <div class="legal-section">
                <h2>Contact</h2>
                <p>If you have any questions or concerns about this Privacy Policy or our data practices, please contact us via WhatsApp:</p>
                <div style="margin-top: 20px;">
                    <a href="https://wa.me/<?= WHATSAPP_NUMBER ?>?text=<?= rawurlencode('Hello, I have a question about SecureOnePlan Privacy Policy.') ?>" class="whatsapp-btn" style="max-width: 320px;" target="_blank" rel="noopener noreferrer">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z"/></svg>
                        Contact via WhatsApp
                    </a>
                </div>
            </div>

        </article>
    </main>

<?php echo renderFooter($geo); ?>
