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
    'title' => 'Refund Policy - SecureOnePlan',
    'description' => 'SecureOnePlan refund policy. 24-hour money-back guarantee on all IPTV subscriptions. Learn about eligibility, process, and exceptions.',
    'canonical' => SITE_URL . '/legal/refund-policy',
    'lang' => 'en',
]);

echo renderHeader($geo, '');
?>

    <main>
        <article class="container" style="max-width: 800px; padding-top: 140px; padding-bottom: 80px;">

            <h1 style="font-size: clamp(2rem, 5vw, 3rem); font-weight: 800; letter-spacing: -0.03em; margin-bottom: 12px;">Refund Policy</h1>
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
                <h2>24-Hour Money-Back Guarantee</h2>
                <p>At SecureOnePlan, we are confident in the quality of our IPTV service. We offer a 24-hour money-back guarantee on all subscription plans. If you are not satisfied with our service within the first 24 hours of activation, you may request a full refund.</p>
                <div class="legal-notice">
                    <p><strong style="color: #fff;">Your satisfaction is our priority.</strong> We want every customer to be completely happy with their SecureOnePlan experience.</p>
                </div>
            </div>

            <div class="legal-section">
                <h2>Eligibility</h2>
                <p>To be eligible for a refund, the following conditions must be met:</p>
                <ul>
                    <li>The refund request must be made within 24 hours of your subscription activation.</li>
                    <li>You must provide your order details, including your subscription ID or the WhatsApp number used for purchase.</li>
                    <li>The request must be submitted through our official WhatsApp support channel.</li>
                    <li>First-time subscribers only. Refund requests on renewed subscriptions are handled on a case-by-case basis.</li>
                </ul>
            </div>

            <div class="legal-section">
                <h2>How to Request a Refund</h2>
                <p>To request a refund, follow these simple steps:</p>
                <ol>
                    <li>Contact our support team via WhatsApp within 24 hours of activation.</li>
                    <li>Provide your subscription details and the reason for your refund request.</li>
                    <li>Our team will review your request and confirm the refund within 24-48 hours.</li>
                </ol>
                <div style="margin-top: 20px;">
                    <a href="https://wa.me/<?= WHATSAPP_NUMBER ?>?text=<?= rawurlencode('Hello, I would like to request a refund for my SecureOnePlan subscription.') ?>" class="whatsapp-btn" style="max-width: 320px;" target="_blank" rel="noopener noreferrer">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z"/></svg>
                        Request Refund via WhatsApp
                    </a>
                </div>
            </div>

            <div class="legal-section">
                <h2>Processing Time</h2>
                <p>Once your refund request has been approved, the refund will be processed within 24-48 business hours. The time it takes for the funds to appear in your account may vary depending on your payment provider.</p>
            </div>

            <div class="legal-section">
                <h2>Exceptions</h2>
                <p>Refunds may not be granted in the following circumstances:</p>
                <ul>
                    <li>Requests made after the 24-hour guarantee period has expired.</li>
                    <li>Violations of our Terms of Service, including sharing credentials or reselling without authorization.</li>
                    <li>Service issues caused by the customer's internet connection or incompatible devices.</li>
                    <li>Repeated refund requests from the same customer (abuse of the refund policy).</li>
                </ul>
            </div>

            <div class="legal-section">
                <h2>Contact</h2>
                <p>If you have any questions about our refund policy, please do not hesitate to reach out to our support team via WhatsApp. We are available 24/7 to assist you.</p>
                <p>WhatsApp: <a href="https://wa.me/<?= WHATSAPP_NUMBER ?>" class="legal-link" target="_blank" rel="noopener noreferrer">+33 6 44 65 05 25</a></p>
            </div>

        </article>
    </main>

<?php echo renderFooter($geo); ?>
