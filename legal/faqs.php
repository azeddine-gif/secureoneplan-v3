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
    'title' => 'FAQs - SecureOnePlan IPTV 2026',
    'description' => 'Frequently asked questions about SecureOnePlan IPTV. Learn about channels, devices, installation, payments, refunds, reseller program, and more.',
    'canonical' => SITE_URL . '/legal/faqs',
    'lang' => 'en',
    'keywords' => 'IPTV FAQ, IPTV questions, SecureOnePlan FAQ, IPTV help, IPTV support, IPTV devices, IPTV channels, IPTV trial ' . SITE_YEAR,
]);

echo renderHeader($geo, '');

$faqs = [
    [
        'q' => 'What is IPTV?',
        'a' => 'IPTV (Internet Protocol Television) is a technology that delivers television content over the internet instead of traditional cable or satellite. With SecureOnePlan, you receive login credentials or an M3U link to access 40,000+ live channels and 55,000+ VOD titles through compatible apps on any device.',
    ],
    [
        'q' => 'What devices are compatible with SecureOnePlan?',
        'a' => 'SecureOnePlan works on virtually all devices including Amazon Firestick, Fire TV, Smart TVs (Samsung, LG), Android TV boxes, Android phones and tablets, iPhones, iPads, Windows PCs, Mac computers, MAG devices, Enigma2, and Formuler boxes. Any device that supports IPTV apps is compatible.',
    ],
    [
        'q' => 'How many channels do you offer?',
        'a' => 'SecureOnePlan offers over 40,000 live TV channels from around the world, covering sports, movies, entertainment, news, kids, documentaries, and more. We also provide 55,000+ movies and TV series in our VOD library, all available in SD, HD, FHD, and 4K quality.',
    ],
    [
        'q' => 'Do you offer a free trial?',
        'a' => 'Yes! We offer a free 24-hour trial so you can test our service before subscribing. Contact us on WhatsApp to request your free trial and experience the quality of SecureOnePlan firsthand.',
    ],
    [
        'q' => 'What is anti-freeze technology?',
        'a' => 'Our anti-freeze technology uses advanced server infrastructure with load balancing and redundancy to ensure smooth, buffer-free streaming. Unlike other providers, SecureOnePlan maintains multiple server clusters worldwide to deliver consistent quality without freezing or buffering.',
    ],
    [
        'q' => 'How do I install the service?',
        'a' => 'Installation is simple and takes just a few minutes. Download a compatible app (TiviMate, IBO Player Pro, IPTV Smarters, or Smartone Player), enter the credentials we provide, and start watching. Visit our Installation Guide page for step-by-step instructions for every device, or contact us on WhatsApp for free installation assistance.',
    ],
    [
        'q' => 'Can I use SecureOnePlan on multiple devices?',
        'a' => 'Yes, our subscriptions support multi-device usage. You can use your subscription on multiple devices simultaneously depending on your plan. Contact us on WhatsApp to learn about multi-connection options available for your subscription.',
    ],
    [
        'q' => 'What payment methods do you accept?',
        'a' => 'We accept a variety of payment methods for your convenience. Contact us on WhatsApp to learn about the available payment options in your region. All transactions are processed securely and your payment information is protected.',
    ],
    [
        'q' => 'How fast is activation after purchase?',
        'a' => 'Activation is instant! Once your payment is confirmed, your IPTV credentials are delivered via WhatsApp within minutes. Our team is available 24/7 to ensure you get started as quickly as possible.',
    ],
    [
        'q' => 'Do you offer a refund?',
        'a' => 'Yes, we offer a 24-hour money-back guarantee on all subscription plans. If you are not satisfied with our service within the first 24 hours, contact us on WhatsApp for a full refund. Please see our Refund Policy page for complete details.',
    ],
    [
        'q' => 'What is your reseller program?',
        'a' => 'Our IPTV Reseller Program allows you to start your own IPTV business with our white-label reseller panel. You get your own management dashboard, custom branding options, competitive wholesale pricing, and full technical support. Contact us on WhatsApp to learn more about becoming a reseller.',
    ],
    [
        'q' => 'How do I contact support?',
        'a' => 'Our customer support team is available 24/7 via WhatsApp. Whether you need help with installation, have questions about your subscription, or experience any technical issues, our team is ready to assist you. Simply message us on WhatsApp at +33 6 44 65 05 25.',
    ],
];
?>

    <main>
        <article class="container" style="max-width: 800px; padding-top: 140px; padding-bottom: 80px;">

            <h1 style="font-size: clamp(2rem, 5vw, 3rem); font-weight: 800; letter-spacing: -0.03em; margin-bottom: 40px;">Frequently Asked Questions</h1>

            <?php foreach ($faqs as $faq):
                $safeQ = htmlspecialchars($faq['q'], ENT_QUOTES, 'UTF-8');
                $safeA = htmlspecialchars($faq['a'], ENT_QUOTES, 'UTF-8');
            ?>
            <details style="background: var(--card-bg); border: 1px solid var(--card-border); border-radius: var(--radius-sm); margin-bottom: 12px; padding: 20px; cursor: pointer;">
                <summary style="font-weight: 600; font-size: 1rem;"><?= $safeQ ?></summary>
                <p class="text-muted" style="margin-top: 12px; font-size: 0.9rem; line-height: 1.8;"><?= $safeA ?></p>
            </details>
            <?php endforeach; ?>

            <!-- CTA -->
            <div style="background: var(--card-bg); border: 1px solid var(--accent); border-radius: var(--radius); padding: 40px 32px; margin-top: 40px; text-align: center;">
                <h2 style="font-size: 1.5rem; font-weight: 700; color: #fff; margin-bottom: 12px;">Still Have Questions?</h2>
                <p style="color: var(--text-muted); margin-bottom: 24px; font-size: 0.95rem; line-height: 1.8;">Our support team is available 24/7 to answer all your questions and help you get started.</p>
                <a href="https://wa.me/<?= WHATSAPP_NUMBER ?>?text=<?= rawurlencode('Hello, I have a question about SecureOnePlan IPTV.') ?>" class="whatsapp-btn" style="max-width: 320px; margin: 0 auto;" target="_blank" rel="noopener noreferrer">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z"/></svg>
                    Chat With Us on WhatsApp
                </a>
            </div>

        </article>
    </main>

    <!-- FAQPage JSON-LD Schema -->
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

<?php echo renderFooter($geo); ?>
