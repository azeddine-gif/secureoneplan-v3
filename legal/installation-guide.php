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
    'title' => 'IPTV Installation Guide - SecureOnePlan 2026',
    'description' => 'Step-by-step IPTV installation guide for Firestick, Smart TV, Android, iOS, PC, and MAG devices. Set up SecureOnePlan in minutes.',
    'canonical' => SITE_URL . '/legal/installation-guide',
    'lang' => 'en',
    'keywords' => 'IPTV installation, IPTV setup guide, Firestick IPTV, Smart TV IPTV, TiviMate setup, IBO Player setup, IPTV Smarters setup, SecureOnePlan installation ' . SITE_YEAR,
]);

echo renderHeader($geo, '');
?>

    <main>
        <article class="container" style="max-width: 800px; padding-top: 140px; padding-bottom: 80px;">

            <h1 style="font-size: clamp(2rem, 5vw, 3rem); font-weight: 800; letter-spacing: -0.03em; margin-bottom: 12px;">Installation Guide</h1>
            <p style="color: var(--text-muted); margin-bottom: 40px; font-size: 1.1rem;">Set up SecureOnePlan on any device in minutes</p>

            <style>
                .install-card {
                    background: var(--card-bg);
                    border: 1px solid var(--card-border);
                    border-radius: var(--radius);
                    padding: 32px;
                    margin-bottom: 24px;
                }
                .install-card h2 {
                    font-size: 1.5rem;
                    font-weight: 700;
                    color: #fff;
                    margin-bottom: 20px;
                    display: flex;
                    align-items: center;
                    gap: 12px;
                }
                .install-card p, .install-card li {
                    color: var(--text-muted);
                    line-height: 1.8;
                    font-size: 0.95rem;
                }
                .step-list {
                    list-style: none;
                    padding: 0;
                    counter-reset: step-counter;
                }
                .step-list li {
                    counter-increment: step-counter;
                    display: flex;
                    align-items: flex-start;
                    gap: 16px;
                    margin-bottom: 16px;
                    padding: 12px 0;
                    border-bottom: 1px solid rgba(255, 255, 255, 0.05);
                }
                .step-list li:last-child {
                    border-bottom: none;
                    margin-bottom: 0;
                }
                .step-list li::before {
                    content: counter(step-counter);
                    display: flex;
                    align-items: center;
                    justify-content: center;
                    min-width: 32px;
                    height: 32px;
                    background: var(--accent);
                    color: #fff;
                    border-radius: 50%;
                    font-size: 0.85rem;
                    font-weight: 700;
                    flex-shrink: 0;
                    margin-top: 2px;
                }
                .app-tag {
                    display: inline-block;
                    background: rgba(0, 122, 255, 0.15);
                    color: var(--accent);
                    padding: 2px 10px;
                    border-radius: 4px;
                    font-size: 0.8rem;
                    font-weight: 600;
                    margin: 2px 4px 2px 0;
                }
                .legal-link { color: var(--accent); text-decoration: none; }
                .legal-link:hover { text-decoration: underline; }
            </style>

            <!-- Amazon Firestick / Fire TV -->
            <div class="install-card">
                <h2>
                    <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="#007AFF" stroke-width="1.5" aria-hidden="true"><rect x="2" y="3" width="20" height="14" rx="2"/><path d="M8 21h8M12 17v4"/></svg>
                    Amazon Firestick / Fire TV
                </h2>
                <p style="margin-bottom: 16px;">Compatible apps: <span class="app-tag">TiviMate</span> <span class="app-tag">IBO Player Pro</span> <span class="app-tag">IPTV Smarters</span> <span class="app-tag">Smartone Player</span></p>
                <ol class="step-list">
                    <li>From the Firestick home screen, go to <strong style="color: #fff;">Settings &gt; My Fire TV &gt; Developer Options</strong> and enable "Apps from Unknown Sources".</li>
                    <li>Install the <strong style="color: #fff;">Downloader</strong> app from the Amazon App Store. Open it and enter the download URL for your preferred IPTV app (e.g., TiviMate or IBO Player Pro).</li>
                    <li>Once installed, open the IPTV app and select <strong style="color: #fff;">Xtream Codes API</strong> or <strong style="color: #fff;">M3U URL</strong> as the playlist type. Enter the credentials provided by SecureOnePlan via WhatsApp.</li>
                    <li>Wait for the channel list to load, then enjoy your premium IPTV experience. Organize your favorites and set up the EPG guide for easy navigation.</li>
                </ol>
            </div>

            <!-- Smart TV -->
            <div class="install-card">
                <h2>
                    <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="#007AFF" stroke-width="1.5" aria-hidden="true"><rect x="2" y="3" width="20" height="14" rx="2"/><path d="M8 21h8M12 17v4"/></svg>
                    Smart TV (Samsung / LG)
                </h2>
                <p style="margin-bottom: 16px;">Compatible apps: <span class="app-tag">IBO Player Pro</span> <span class="app-tag">Smartone Player</span> <span class="app-tag">IPTV Smarters</span></p>
                <ol class="step-list">
                    <li>On your Samsung or LG Smart TV, open the <strong style="color: #fff;">App Store</strong> (Samsung: Smart Hub / LG: LG Content Store).</li>
                    <li>Search for and install <strong style="color: #fff;">IBO Player Pro</strong> or <strong style="color: #fff;">Smartone Player</strong>. These apps are available directly in the TV app store.</li>
                    <li>Open the app and note the <strong style="color: #fff;">Device ID</strong> and <strong style="color: #fff;">Device Key</strong> displayed on screen. Send these to SecureOnePlan support via WhatsApp for activation.</li>
                    <li>Once activated by our team, restart the app. Your channels and VOD content will load automatically. Enjoy premium streaming on your big screen.</li>
                </ol>
            </div>

            <!-- Android Box / Android TV -->
            <div class="install-card">
                <h2>
                    <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="#007AFF" stroke-width="1.5" aria-hidden="true"><rect x="5" y="2" width="14" height="20" rx="2"/><line x1="12" y1="18" x2="12" y2="18"/></svg>
                    Android Box / Android TV
                </h2>
                <p style="margin-bottom: 16px;">Compatible apps: <span class="app-tag">TiviMate</span> <span class="app-tag">IPTV Smarters</span> <span class="app-tag">IBO Player Pro</span> <span class="app-tag">Smartone Player</span></p>
                <ol class="step-list">
                    <li>Open the <strong style="color: #fff;">Google Play Store</strong> on your Android device and install your preferred IPTV app (TiviMate, IPTV Smarters, or IBO Player Pro).</li>
                    <li>Launch the app and choose <strong style="color: #fff;">Xtream Codes API</strong> login. Enter the server URL, username, and password provided by SecureOnePlan.</li>
                    <li>The app will connect to our servers and load your channel list. Set up your favorites, configure EPG, and start watching in 4K quality.</li>
                </ol>
            </div>

            <!-- iPhone / iPad -->
            <div class="install-card">
                <h2>
                    <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="#007AFF" stroke-width="1.5" aria-hidden="true"><rect x="5" y="2" width="14" height="20" rx="2"/><line x1="12" y1="18" x2="12" y2="18"/></svg>
                    iPhone / iPad (iOS)
                </h2>
                <p style="margin-bottom: 16px;">Compatible apps: <span class="app-tag">IPTV Smarters</span> <span class="app-tag">IBO Player Pro</span> <span class="app-tag">Smartone Player</span></p>
                <ol class="step-list">
                    <li>Open the <strong style="color: #fff;">App Store</strong> on your iPhone or iPad. Search for and download <strong style="color: #fff;">IPTV Smarters</strong> or <strong style="color: #fff;">IBO Player Pro</strong>.</li>
                    <li>Open the app and select <strong style="color: #fff;">Xtream Codes API</strong>. Enter the login credentials (server URL, username, and password) sent to you by SecureOnePlan via WhatsApp.</li>
                    <li>Once connected, browse channels by category, access the VOD library, and stream your favorite content on the go. Supports AirPlay for casting to Apple TV.</li>
                </ol>
            </div>

            <!-- Windows / Mac PC -->
            <div class="install-card">
                <h2>
                    <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="#007AFF" stroke-width="1.5" aria-hidden="true"><rect x="2" y="3" width="20" height="14" rx="2"/><path d="M8 21h8M12 17v4"/></svg>
                    Windows / Mac PC
                </h2>
                <p style="margin-bottom: 16px;">Compatible apps: <span class="app-tag">IPTV Smarters</span> <span class="app-tag">VLC Player</span></p>
                <ol class="step-list">
                    <li>Download and install <strong style="color: #fff;">IPTV Smarters</strong> for Windows/Mac from the official website, or use <strong style="color: #fff;">VLC Media Player</strong> (free and open source).</li>
                    <li>For IPTV Smarters: select Xtream Codes API and enter your credentials. For VLC: go to <strong style="color: #fff;">Media &gt; Open Network Stream</strong> and paste the M3U URL provided by SecureOnePlan.</li>
                    <li>Your channels will load and you can start streaming. VLC supports picture-in-picture mode for multitasking while watching.</li>
                </ol>
            </div>

            <!-- MAG Device -->
            <div class="install-card">
                <h2>
                    <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="#007AFF" stroke-width="1.5" aria-hidden="true"><rect x="2" y="3" width="20" height="14" rx="2"/><path d="M8 21h8M12 17v4"/></svg>
                    MAG Device
                </h2>
                <ol class="step-list">
                    <li>On your MAG device, go to <strong style="color: #fff;">Settings &gt; System Settings &gt; Servers &gt; Portals</strong>.</li>
                    <li>In <strong style="color: #fff;">Portal 1</strong>, enter the portal URL provided by SecureOnePlan. You can also set a portal name for easy identification.</li>
                    <li>Save the settings, restart the device, and the portal will load with your full channel list, VOD library, and EPG guide.</li>
                </ol>
            </div>

            <!-- CTA -->
            <div class="install-card" style="text-align: center; border-color: var(--accent); background: rgba(0, 122, 255, 0.05);">
                <h2 style="justify-content: center;">Need Help With Installation?</h2>
                <p style="margin-bottom: 20px;">Our support team is available 24/7 to help you set up SecureOnePlan on any device. We provide free remote installation assistance via WhatsApp.</p>
                <a href="https://wa.me/<?= WHATSAPP_NUMBER ?>?text=<?= rawurlencode('Hello, I need help installing SecureOnePlan on my device.') ?>" class="whatsapp-btn" style="max-width: 360px; margin: 0 auto;" target="_blank" rel="noopener noreferrer">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z"/></svg>
                    Get Free Installation Help
                </a>
            </div>

        </article>
    </main>

    <!-- HowTo JSON-LD Schema (Firestick) -->
    <script type="application/ld+json">
    {
        "@context": "https://schema.org",
        "@type": "HowTo",
        "name": "How to Install IPTV on Amazon Firestick",
        "description": "Step-by-step guide to install SecureOnePlan IPTV on your Amazon Firestick or Fire TV device.",
        "totalTime": "PT10M",
        "supply": [
            {
                "@type": "HowToSupply",
                "name": "Amazon Firestick or Fire TV"
            },
            {
                "@type": "HowToSupply",
                "name": "SecureOnePlan IPTV subscription"
            }
        ],
        "tool": [
            {
                "@type": "HowToTool",
                "name": "TiviMate or IBO Player Pro app"
            }
        ],
        "step": [
            {
                "@type": "HowToStep",
                "position": 1,
                "name": "Enable Unknown Sources",
                "text": "From the Firestick home screen, go to Settings > My Fire TV > Developer Options and enable Apps from Unknown Sources."
            },
            {
                "@type": "HowToStep",
                "position": 2,
                "name": "Install Downloader App",
                "text": "Install the Downloader app from the Amazon App Store. Open it and enter the download URL for your preferred IPTV app such as TiviMate or IBO Player Pro."
            },
            {
                "@type": "HowToStep",
                "position": 3,
                "name": "Enter IPTV Credentials",
                "text": "Open the IPTV app and select Xtream Codes API or M3U URL as the playlist type. Enter the credentials provided by SecureOnePlan via WhatsApp."
            },
            {
                "@type": "HowToStep",
                "position": 4,
                "name": "Start Watching",
                "text": "Wait for the channel list to load, then enjoy your premium IPTV experience. Organize your favorites and set up the EPG guide."
            }
        ]
    }
    </script>

<?php echo renderFooter($geo); ?>
