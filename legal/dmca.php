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
    'title' => 'DMCA Policy - SecureOnePlan',
    'description' => 'DMCA Policy for SecureOnePlan. Learn about our copyright infringement procedures, counter-notifications, and how to submit a takedown request.',
    'canonical' => SITE_URL . '/legal/dmca',
    'lang' => 'en',
]);

echo renderHeader($geo, '');
?>

    <main>
        <article class="container" style="max-width: 800px; padding-top: 140px; padding-bottom: 80px;">

            <h1 style="font-size: clamp(2rem, 5vw, 3rem); font-weight: 800; letter-spacing: -0.03em; margin-bottom: 12px;">DMCA Policy</h1>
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
                <h2>Introduction</h2>
                <p>SecureOnePlan respects the intellectual property rights of others and expects its users to do the same. In accordance with the Digital Millennium Copyright Act of 1998 (DMCA), we will respond promptly to claims of copyright infringement committed using our service.</p>
                <p>If you believe that content available through our service infringes your copyright, please submit a notification as described below.</p>
            </div>

            <div class="legal-section">
                <h2>Copyright Infringement Claims</h2>
                <p>To file a DMCA notice of alleged infringement, please provide the following information in writing:</p>
                <ol>
                    <li>A physical or electronic signature of the copyright owner or a person authorized to act on their behalf.</li>
                    <li>Identification of the copyrighted work claimed to have been infringed.</li>
                    <li>Identification of the material that is claimed to be infringing and information reasonably sufficient to permit us to locate the material.</li>
                    <li>Your contact information, including your address, telephone number, and an email address.</li>
                    <li>A statement that you have a good faith belief that the use of the material in the manner complained of is not authorized by the copyright owner, its agent, or the law.</li>
                    <li>A statement that the information in the notification is accurate, and under penalty of perjury, that you are authorized to act on behalf of the copyright owner.</li>
                </ol>
            </div>

            <div class="legal-section">
                <h2>Counter-Notification</h2>
                <p>If you believe that your content was removed or disabled by mistake or misidentification, you may file a counter-notification with us containing the following:</p>
                <ol>
                    <li>Your physical or electronic signature.</li>
                    <li>Identification of the material that has been removed or to which access has been disabled, and the location at which the material appeared before it was removed or access was disabled.</li>
                    <li>A statement under penalty of perjury that you have a good faith belief that the material was removed or disabled as a result of mistake or misidentification.</li>
                    <li>Your name, address, and telephone number, and a statement that you consent to the jurisdiction of the federal district court for the judicial district in which your address is located.</li>
                </ol>
                <div class="legal-notice">
                    <p><strong style="color: #fff;">Important:</strong> Please be aware that if you knowingly misrepresent that material or activity is infringing, you may be subject to liability for damages, including costs and attorneys' fees.</p>
                </div>
            </div>

            <div class="legal-section">
                <h2>Repeat Infringers</h2>
                <p>SecureOnePlan has adopted a policy of terminating, in appropriate circumstances and at our sole discretion, the accounts of users who are deemed to be repeat infringers. We may also limit access to our service and terminate the accounts of any users who infringe the intellectual property rights of others, whether or not there is any repeat infringement.</p>
            </div>

            <div class="legal-section">
                <h2>Contact Information</h2>
                <p>To submit a DMCA takedown notice or counter-notification, or if you have any questions regarding our DMCA policy, please contact us via WhatsApp:</p>
                <div style="margin-top: 20px;">
                    <a href="https://wa.me/<?= WHATSAPP_NUMBER ?>?text=<?= rawurlencode('Hello, I have a DMCA-related inquiry regarding SecureOnePlan.') ?>" class="whatsapp-btn" style="max-width: 320px;" target="_blank" rel="noopener noreferrer">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z"/></svg>
                        Contact via WhatsApp
                    </a>
                </div>
            </div>

        </article>
    </main>

<?php echo renderFooter($geo); ?>
