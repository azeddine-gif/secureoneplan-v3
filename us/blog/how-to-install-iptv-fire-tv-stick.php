<?php
declare(strict_types=1);

require_once __DIR__ . '/../../includes/config.php';
require_once __DIR__ . '/../../includes/geo.php';
require_once __DIR__ . '/../../includes/head.php';
require_once __DIR__ . '/../../includes/header.php';
require_once __DIR__ . '/../../includes/footer.php';
require_once __DIR__ . '/../../includes/pricing.php';
require_once __DIR__ . '/../../includes/whatsapp.php';

$geo = GEO_CONFIG['US'];
$lang = 'en';

echo renderHead([
    'title' => 'How to Install IPTV on Fire TV Stick 2026 - Complete Setup Guide | SecureOnePlan',
    'description' => 'Step-by-step guide to install IPTV on Fire TV Stick and Nvidia Shield in 2026. Setup TiviMate, IPTV Smarters Pro, IBO Player Pro & Smartone Player. Free 24h trial available.',
    'canonical' => SITE_URL . '/us/blog/how-to-install-iptv-fire-tv-stick',
    'lang' => 'en',
    'keywords' => 'How to install IPTV on Fire TV Stick, Best IPTV for Firestick 2026 setup, IPTV for Nvidia Shield USA, USA IPTV free trial 24 hours, TiviMate setup Firestick, IPTV Smarters Pro Fire TV, IBO Player Pro setup, Smartone Player Firestick',
    'geo' => $geo,
    'page_type' => 'blog',
    'article_title' => 'How to Install IPTV on Fire TV Stick 2026 - Complete Setup Guide',
    'date_published' => '2026-05-01',
]);

echo renderHeader($geo, 'blog');
$ctaLink = htmlspecialchars(buildWhatsAppLink('Blog Inquiry', 'Fire TV Stick IPTV Setup', 'United States'), ENT_QUOTES, 'UTF-8');
?>

    <main>
        <section class="hero" style="padding: 140px 0 40px;">
            <div class="container" style="max-width: 800px;">
                <div style="display:flex; gap:8px; margin-bottom:16px; justify-content:center;">
                    <span style="background: var(--accent); color:#fff; padding:4px 12px; border-radius:20px; font-size:0.75rem; font-weight:600;">GUIDE 2026</span>
                    <span style="background: var(--card-bg); color:var(--text-muted); padding:4px 12px; border-radius:20px; font-size:0.75rem; border:1px solid var(--card-border);">FIRE TV STICK</span>
                </div>
                <h1 style="font-size: clamp(2rem, 5vw, 3rem);">How to Install IPTV on Fire TV Stick: <span>Complete 2026 Guide</span></h1>
                <p class="text-muted" style="margin-top:16px;">Updated <?= date('m/d/Y') ?> &bull; Reading time: 12 min</p>
            </div>
        </section>

        <article class="container" style="max-width: 800px; padding-bottom: 60px;">

            <div style="background: var(--card-bg); border: 1px solid var(--card-border); border-radius: var(--radius); padding: 24px; margin-bottom: 40px;">
                <h2 style="font-size: 1rem; font-weight: 600; margin-bottom: 12px;">Table of Contents</h2>
                <ol style="color: var(--text-muted); font-size: 0.9rem; padding-left: 20px; display: flex; flex-direction: column; gap: 6px;">
                    <li><a href="#preparation" style="color: var(--accent); text-decoration: none;">Fire TV Stick Preparation</a></li>
                    <li><a href="#downloader" style="color: var(--accent); text-decoration: none;">Installing via Downloader App</a></li>
                    <li><a href="#smarters" style="color: var(--accent); text-decoration: none;">IPTV Smarters Pro Setup</a></li>
                    <li><a href="#tivimate" style="color: var(--accent); text-decoration: none;">TiviMate Setup with Xtream Codes</a></li>
                    <li><a href="#ibo-player" style="color: var(--accent); text-decoration: none;">IBO Player Pro Setup</a></li>
                    <li><a href="#smartone" style="color: var(--accent); text-decoration: none;">Smartone Player Setup</a></li>
                    <li><a href="#nvidia-shield" style="color: var(--accent); text-decoration: none;">Nvidia Shield Setup</a></li>
                    <li><a href="#optimize" style="color: var(--accent); text-decoration: none;">Optimizing 4K Streaming Quality</a></li>
                    <li><a href="#free-trial" style="color: var(--accent); text-decoration: none;">Free 24-Hour Trial</a></li>
                    <li><a href="#troubleshooting" style="color: var(--accent); text-decoration: none;">Troubleshooting Common Issues</a></li>
                    <li><a href="#why-secureoneplan" style="color: var(--accent); text-decoration: none;">Why Choose SecureOnePlan</a></li>
                    <li><a href="#faq" style="color: var(--accent); text-decoration: none;">FAQ</a></li>
                </ol>
            </div>

            <!-- Introduction -->
            <section style="margin-bottom: 48px;">
                <p style="color: var(--text-muted); line-height: 1.8; margin-bottom: 16px;">
                    Looking for the easiest way to <strong>install IPTV on your Fire TV Stick</strong> in 2026? You've come to the right place. Amazon's Fire TV Stick remains the most popular streaming device in the United States, and pairing it with a premium IPTV service like <strong>SecureOnePlan</strong> unlocks access to over <strong>40,000 live channels</strong>, <strong>55,000+ movies and series</strong>, and all your favorite sports in stunning <strong>4K Ultra HD</strong>.
                </p>
                <p style="color: var(--text-muted); line-height: 1.8; margin-bottom: 16px;">
                    This comprehensive guide walks you through every step of the installation process, from preparing your Fire TV Stick to configuring the best IPTV apps. Whether you're using a <strong>Fire TV Stick 4K Max</strong>, <strong>Fire TV Stick Lite</strong>, <strong>Fire TV Cube</strong>, or even an <strong>Nvidia Shield</strong>, we've got you covered with detailed instructions for each major IPTV player application.
                </p>
                <p style="color: var(--text-muted); line-height: 1.8;">
                    By the end of this guide, you'll be streaming live TV, sports, movies, and international content on your television with crystal-clear quality and zero buffering. Let's get started.
                </p>
            </section>

            <!-- Section 1: Preparation -->
            <section id="preparation" style="margin-bottom: 48px;">
                <h2 style="font-size: 1.5rem; font-weight: 700; margin-bottom: 16px;">Step 1: Preparing Your Fire TV Stick</h2>
                <p style="color: var(--text-muted); line-height: 1.8; margin-bottom: 16px;">
                    Before you can install any third-party IPTV application on your Fire TV Stick, you need to enable a specific setting that allows installations from sources outside the Amazon Appstore. This process is safe and takes less than a minute.
                </p>

                <h3 style="font-size: 1.2rem; font-weight: 600; margin-bottom: 12px;">Enable Apps from Unknown Sources</h3>
                <p style="color: var(--text-muted); line-height: 1.8; margin-bottom: 16px;">
                    Follow these steps to enable sideloading on your Fire TV Stick:
                </p>

                <?php
                $prepSteps = [
                    ['title' => 'Open Settings', 'desc' => 'From the Fire TV Stick home screen, navigate to the top menu bar and select "Settings" (the gear icon on the far right).'],
                    ['title' => 'Go to My Fire TV', 'desc' => 'Scroll right and select "My Fire TV" (on some models, this may appear as "Device" or "System").'],
                    ['title' => 'Open Developer Options', 'desc' => 'Select "Developer Options." If you don\'t see this option, go to About > click on your Fire TV name 7 times rapidly to unlock Developer Options.'],
                    ['title' => 'Enable Install Unknown Apps', 'desc' => 'Toggle "Install Unknown Apps" or "Apps from Unknown Sources" to ON. On newer Fire OS versions, you\'ll need to enable this per-app (enable it for the Downloader app once it\'s installed).'],
                ];
                foreach ($prepSteps as $i => $step):
                    $num = $i + 1;
                ?>
                <div style="display: flex; gap: 16px; margin-bottom: 24px; align-items: flex-start;">
                    <div style="min-width: 40px; height: 40px; background: var(--accent); border-radius: 50%; display: flex; align-items: center; justify-content: center; font-weight: 700; font-size: 1.1rem;"><?= $num ?></div>
                    <div>
                        <h3 style="font-weight: 600; margin-bottom: 4px;"><?= htmlspecialchars($step['title'], ENT_QUOTES, 'UTF-8') ?></h3>
                        <p style="color: var(--text-muted); font-size: 0.9rem;"><?= htmlspecialchars($step['desc'], ENT_QUOTES, 'UTF-8') ?></p>
                    </div>
                </div>
                <?php endforeach; ?>

                <div style="background: linear-gradient(135deg, rgba(255,165,0,0.1), rgba(255,165,0,0.05)); border: 1px solid rgba(255,165,0,0.3); border-radius: var(--radius); padding: 20px; margin-top: 16px;">
                    <p style="color: var(--text-muted); font-size: 0.9rem; line-height: 1.6;">
                        <strong style="color: var(--accent);">Pro Tip:</strong> Make sure your Fire TV Stick is connected to a stable Wi-Fi network with at least <strong>25 Mbps</strong> download speed for HD streaming, or <strong>50 Mbps+</strong> for 4K content. A wired Ethernet connection via an adapter is recommended for the best experience.
                    </p>
                </div>
            </section>

            <!-- Section 2: Downloader App -->
            <section id="downloader" style="margin-bottom: 48px;">
                <h2 style="font-size: 1.5rem; font-weight: 700; margin-bottom: 16px;">Step 2: Installing the Downloader App</h2>
                <p style="color: var(--text-muted); line-height: 1.8; margin-bottom: 16px;">
                    The <strong>Downloader app</strong> by AFTVnews is the most reliable and popular tool for sideloading applications onto Fire TV devices. It's available directly from the Amazon Appstore, making the initial installation simple and safe.
                </p>

                <?php
                $dlSteps = [
                    ['title' => 'Search for Downloader', 'desc' => 'From the Fire TV home screen, select the search icon (magnifying glass) and type "Downloader." Select the app by AFTVnews with the orange icon.'],
                    ['title' => 'Install the App', 'desc' => 'Click "Get" or "Download" to install the Downloader app. It\'s completely free and takes about 30 seconds to install.'],
                    ['title' => 'Open Downloader', 'desc' => 'Launch the Downloader app. On first launch, it will request various permissions — accept all to allow the app to function properly.'],
                    ['title' => 'Enable Unknown Apps for Downloader', 'desc' => 'If prompted, go back to Settings > My Fire TV > Developer Options > Install Unknown Apps and toggle ON for the Downloader app specifically.'],
                ];
                foreach ($dlSteps as $i => $step):
                    $num = $i + 1;
                ?>
                <div style="display: flex; gap: 16px; margin-bottom: 24px; align-items: flex-start;">
                    <div style="min-width: 40px; height: 40px; background: var(--accent); border-radius: 50%; display: flex; align-items: center; justify-content: center; font-weight: 700; font-size: 1.1rem;"><?= $num ?></div>
                    <div>
                        <h3 style="font-weight: 600; margin-bottom: 4px;"><?= htmlspecialchars($step['title'], ENT_QUOTES, 'UTF-8') ?></h3>
                        <p style="color: var(--text-muted); font-size: 0.9rem;"><?= htmlspecialchars($step['desc'], ENT_QUOTES, 'UTF-8') ?></p>
                    </div>
                </div>
                <?php endforeach; ?>

                <p style="color: var(--text-muted); line-height: 1.8;">
                    With the Downloader app installed, you're now ready to install any IPTV player application. Below we cover the four best IPTV apps for Fire TV Stick in 2026, with complete setup instructions for each.
                </p>
            </section>

            <!-- Section 3: IPTV Smarters Pro -->
            <section id="smarters" style="margin-bottom: 48px;">
                <h2 style="font-size: 1.5rem; font-weight: 700; margin-bottom: 16px;">IPTV Smarters Pro - Complete Setup</h2>
                <p style="color: var(--text-muted); line-height: 1.8; margin-bottom: 16px;">
                    <strong>IPTV Smarters Pro</strong> is one of the most versatile and user-friendly IPTV applications available. It supports both <strong>Xtream Codes API</strong> and <strong>M3U playlist</strong> formats, making it compatible with virtually every IPTV service, including SecureOnePlan.
                </p>

                <h3 style="font-size: 1.1rem; font-weight: 600; margin-bottom: 12px;">Installation Steps</h3>
                <?php
                $smartersSteps = [
                    ['title' => 'Open Downloader', 'desc' => 'Launch the Downloader app and make sure you\'re on the "Home" tab with the URL input field visible.'],
                    ['title' => 'Enter the Download URL', 'desc' => 'In the URL field, type the download link for IPTV Smarters Pro APK. You can find the latest link on the official IPTV Smarters website, or contact SecureOnePlan support on WhatsApp for the direct link.'],
                    ['title' => 'Download and Install', 'desc' => 'Click "Go" to start the download. Once downloaded, a prompt will appear — click "Install" to install the application. After installation, click "Done" (not Open).'],
                    ['title' => 'Delete the APK', 'desc' => 'Downloader will ask if you want to delete the APK file. Click "Delete" to free up storage space on your Fire TV Stick.'],
                ];
                foreach ($smartersSteps as $i => $step):
                    $num = $i + 1;
                ?>
                <div style="display: flex; gap: 16px; margin-bottom: 20px; align-items: flex-start;">
                    <div style="min-width: 36px; height: 36px; background: var(--card-bg); border: 2px solid var(--accent); border-radius: 50%; display: flex; align-items: center; justify-content: center; font-weight: 700; font-size: 0.9rem; color: var(--accent);"><?= $num ?></div>
                    <div>
                        <h4 style="font-weight: 600; margin-bottom: 4px; font-size: 0.95rem;"><?= htmlspecialchars($step['title'], ENT_QUOTES, 'UTF-8') ?></h4>
                        <p style="color: var(--text-muted); font-size: 0.9rem;"><?= htmlspecialchars($step['desc'], ENT_QUOTES, 'UTF-8') ?></p>
                    </div>
                </div>
                <?php endforeach; ?>

                <h3 style="font-size: 1.1rem; font-weight: 600; margin-bottom: 12px; margin-top: 24px;">Configuring IPTV Smarters Pro with SecureOnePlan</h3>
                <p style="color: var(--text-muted); line-height: 1.8; margin-bottom: 16px;">
                    Once installed, open IPTV Smarters Pro and follow these configuration steps:
                </p>
                <div style="background: var(--card-bg); border: 1px solid var(--card-border); border-radius: var(--radius); padding: 24px; margin-bottom: 16px;">
                    <ol style="color: var(--text-muted); font-size: 0.9rem; line-height: 2; padding-left: 20px;">
                        <li>Accept the Terms of Service on first launch</li>
                        <li>Select <strong>"Login with Xtream Codes API"</strong> (recommended for SecureOnePlan)</li>
                        <li>Enter a name for your playlist (e.g., "SecureOnePlan")</li>
                        <li>Enter the <strong>Server URL</strong> provided by SecureOnePlan</li>
                        <li>Enter your <strong>Username</strong> and <strong>Password</strong></li>
                        <li>Click <strong>"Add User"</strong> and wait for the channels to load</li>
                        <li>Select <strong>"Live TV"</strong> to browse all 40,000+ channels</li>
                    </ol>
                </div>
                <p style="color: var(--text-muted); line-height: 1.8;">
                    IPTV Smarters Pro organizes channels by category (Sports, Entertainment, News, Movies, Kids, etc.) and by country, making it easy to find your favorite US channels like ESPN, Fox Sports, CNN, HBO, and local affiliates.
                </p>
            </section>

            <!-- Section 4: TiviMate -->
            <section id="tivimate" style="margin-bottom: 48px;">
                <h2 style="font-size: 1.5rem; font-weight: 700; margin-bottom: 16px;">TiviMate Setup with Xtream Codes</h2>
                <p style="color: var(--text-muted); line-height: 1.8; margin-bottom: 16px;">
                    <strong>TiviMate</strong> is widely regarded as the <strong>best IPTV player for Fire TV Stick</strong> in 2026. Its sleek, modern interface resembles traditional cable TV guides, making it intuitive for everyone. TiviMate supports EPG (Electronic Program Guide), recording, catch-up TV, and multi-playlist management.
                </p>

                <h3 style="font-size: 1.1rem; font-weight: 600; margin-bottom: 12px;">Installing TiviMate on Fire TV Stick</h3>
                <div style="background: var(--card-bg); border: 1px solid var(--card-border); border-radius: var(--radius); padding: 24px; margin-bottom: 16px;">
                    <ol style="color: var(--text-muted); font-size: 0.9rem; line-height: 2; padding-left: 20px;">
                        <li>Open the <strong>Downloader</strong> app on your Fire TV Stick</li>
                        <li>Enter the TiviMate APK download URL (contact SecureOnePlan support for the latest link)</li>
                        <li>Click "Go" to download, then click <strong>"Install"</strong> when prompted</li>
                        <li>Once installed, open TiviMate from your Apps list</li>
                    </ol>
                </div>

                <h3 style="font-size: 1.1rem; font-weight: 600; margin-bottom: 12px; margin-top: 24px;">Configuring TiviMate with Xtream Codes</h3>
                <p style="color: var(--text-muted); line-height: 1.8; margin-bottom: 16px;">
                    TiviMate works beautifully with SecureOnePlan's Xtream Codes credentials. Here's how to set it up:
                </p>
                <?php
                $tiviSteps = [
                    ['title' => 'Add Playlist', 'desc' => 'On the welcome screen, click "Add Playlist." Select "Xtream Codes" as the playlist type for the best experience with SecureOnePlan.'],
                    ['title' => 'Enter Server Details', 'desc' => 'Input the Server URL, Port, Username, and Password provided by SecureOnePlan. These credentials are sent to you immediately after subscribing.'],
                    ['title' => 'Load Channels', 'desc' => 'Click "Next" and wait for TiviMate to process your playlist. With 40,000+ channels, this may take 1-2 minutes on the first load.'],
                    ['title' => 'Configure EPG', 'desc' => 'TiviMate will automatically detect the EPG source from your Xtream Codes connection. Click "Next" to load the electronic program guide with full TV listings.'],
                    ['title' => 'Start Watching', 'desc' => 'You\'re all set! Browse channels by category, use the EPG grid view, or search for specific channels. Set your favorites for quick access.'],
                ];
                foreach ($tiviSteps as $i => $step):
                    $num = $i + 1;
                ?>
                <div style="display: flex; gap: 16px; margin-bottom: 20px; align-items: flex-start;">
                    <div style="min-width: 36px; height: 36px; background: var(--card-bg); border: 2px solid var(--accent); border-radius: 50%; display: flex; align-items: center; justify-content: center; font-weight: 700; font-size: 0.9rem; color: var(--accent);"><?= $num ?></div>
                    <div>
                        <h4 style="font-weight: 600; margin-bottom: 4px; font-size: 0.95rem;"><?= htmlspecialchars($step['title'], ENT_QUOTES, 'UTF-8') ?></h4>
                        <p style="color: var(--text-muted); font-size: 0.9rem;"><?= htmlspecialchars($step['desc'], ENT_QUOTES, 'UTF-8') ?></p>
                    </div>
                </div>
                <?php endforeach; ?>

                <h3 style="font-size: 1.1rem; font-weight: 600; margin-bottom: 12px; margin-top: 24px;">TiviMate Premium Features Worth Knowing</h3>
                <div class="features-grid" style="padding: 16px 0;">
                    <div class="feature-card">
                        <h3 class="text-accent">EPG Grid View</h3>
                        <p class="text-muted">Full electronic program guide with past, current, and upcoming shows. Navigate like a traditional cable box with the remote.</p>
                    </div>
                    <div class="feature-card">
                        <h3 class="text-accent">Recording</h3>
                        <p class="text-muted">Record live TV to external USB storage. Schedule recordings in advance or record on-the-fly with one button press.</p>
                    </div>
                    <div class="feature-card">
                        <h3 class="text-accent">Favorites</h3>
                        <p class="text-muted">Create custom channel groups and favorites lists. Quickly access your most-watched US channels without scrolling.</p>
                    </div>
                    <div class="feature-card">
                        <h3 class="text-accent">Catch-up TV</h3>
                        <p class="text-muted">Watch programs you missed from the last 7 days. Supported on most SecureOnePlan channels for maximum flexibility.</p>
                    </div>
                </div>
            </section>

            <!-- Section 5: IBO Player Pro -->
            <section id="ibo-player" style="margin-bottom: 48px;">
                <h2 style="font-size: 1.5rem; font-weight: 700; margin-bottom: 16px;">IBO Player Pro Setup</h2>
                <p style="color: var(--text-muted); line-height: 1.8; margin-bottom: 16px;">
                    <strong>IBO Player Pro</strong> is an excellent choice for users who want a clean, straightforward interface without complicated settings. It's particularly popular among users who are transitioning from traditional cable TV and want a familiar, easy-to-navigate experience.
                </p>

                <h3 style="font-size: 1.1rem; font-weight: 600; margin-bottom: 12px;">Installation and Configuration</h3>
                <div style="background: var(--card-bg); border: 1px solid var(--card-border); border-radius: var(--radius); padding: 24px; margin-bottom: 16px;">
                    <ol style="color: var(--text-muted); font-size: 0.9rem; line-height: 2; padding-left: 20px;">
                        <li>Open the <strong>Downloader</strong> app and enter the IBO Player Pro APK URL</li>
                        <li>Download and install the application</li>
                        <li>Open IBO Player Pro and note the <strong>Device ID</strong> and <strong>Device Key</strong> displayed on screen</li>
                        <li>Send these details to <strong>SecureOnePlan support via WhatsApp</strong></li>
                        <li>Our team will activate your device within minutes</li>
                        <li>Restart IBO Player Pro and your channels will load automatically</li>
                    </ol>
                </div>

                <p style="color: var(--text-muted); line-height: 1.8; margin-bottom: 16px;">
                    IBO Player Pro features a built-in EPG, automatic channel sorting, and support for both live TV and VOD content. The app is optimized for Fire TV Stick's remote control, making navigation smooth and responsive. It handles SecureOnePlan's entire catalog including all US channels, sports packages, and the complete movie and series library.
                </p>

                <div style="background: linear-gradient(135deg, rgba(255,165,0,0.1), rgba(255,165,0,0.05)); border: 1px solid rgba(255,165,0,0.3); border-radius: var(--radius); padding: 20px;">
                    <p style="color: var(--text-muted); font-size: 0.9rem; line-height: 1.6;">
                        <strong style="color: var(--accent);">Note:</strong> IBO Player Pro uses a device-based activation system rather than username/password login. This makes it more secure and prevents unauthorized access to your subscription. SecureOnePlan's support team handles activation instantly via WhatsApp.
                    </p>
                </div>
            </section>

            <!-- Section 6: Smartone Player -->
            <section id="smartone" style="margin-bottom: 48px;">
                <h2 style="font-size: 1.5rem; font-weight: 700; margin-bottom: 16px;">Smartone Player Setup</h2>
                <p style="color: var(--text-muted); line-height: 1.8; margin-bottom: 16px;">
                    <strong>Smartone IPTV Player</strong> is a next-generation IPTV application that has been rapidly gaining popularity in 2026. It's specifically optimized for <strong>4K streaming</strong> and includes premium features like multi-screen viewing, parental controls, and an advanced catch-up TV system.
                </p>

                <h3 style="font-size: 1.1rem; font-weight: 600; margin-bottom: 12px;">How to Install Smartone Player on Fire TV Stick</h3>
                <?php
                $smartoneSteps = [
                    ['title' => 'Download via Downloader', 'desc' => 'Open the Downloader app and enter the Smartone Player APK download link. Contact SecureOnePlan on WhatsApp to get the latest verified download URL.'],
                    ['title' => 'Install the APK', 'desc' => 'After downloading, click "Install" and wait for the installation to complete. The app requires approximately 45 MB of storage space.'],
                    ['title' => 'Launch and Activate', 'desc' => 'Open Smartone Player. You\'ll see a Device MAC address and a Device Key on the screen. Send these to SecureOnePlan support for instant activation.'],
                    ['title' => 'Enjoy Premium Features', 'desc' => 'Once activated, you\'ll have full access to all channels, VOD content, EPG, and Smartone\'s exclusive features including multi-screen and parental controls.'],
                ];
                foreach ($smartoneSteps as $i => $step):
                    $num = $i + 1;
                ?>
                <div style="display: flex; gap: 16px; margin-bottom: 20px; align-items: flex-start;">
                    <div style="min-width: 36px; height: 36px; background: var(--card-bg); border: 2px solid var(--accent); border-radius: 50%; display: flex; align-items: center; justify-content: center; font-weight: 700; font-size: 0.9rem; color: var(--accent);"><?= $num ?></div>
                    <div>
                        <h4 style="font-weight: 600; margin-bottom: 4px; font-size: 0.95rem;"><?= htmlspecialchars($step['title'], ENT_QUOTES, 'UTF-8') ?></h4>
                        <p style="color: var(--text-muted); font-size: 0.9rem;"><?= htmlspecialchars($step['desc'], ENT_QUOTES, 'UTF-8') ?></p>
                    </div>
                </div>
                <?php endforeach; ?>

                <h3 style="font-size: 1.1rem; font-weight: 600; margin-bottom: 12px; margin-top: 24px;">Smartone Player Key Features</h3>
                <div style="background: var(--card-bg); border: 1px solid var(--card-border); border-radius: var(--radius); padding: 24px;">
                    <ul style="color: var(--text-muted); font-size: 0.9rem; line-height: 2; padding-left: 20px;">
                        <li><strong>4K Optimization:</strong> Built from the ground up for 4K streaming with hardware acceleration</li>
                        <li><strong>Multi-Screen:</strong> Watch two channels simultaneously in picture-in-picture mode</li>
                        <li><strong>Parental Controls:</strong> PIN-protected content categories to keep kids safe</li>
                        <li><strong>Catch-up TV:</strong> Access 7 days of past programming on supported channels</li>
                        <li><strong>Auto-Update:</strong> Smartone Player updates itself automatically to the latest version</li>
                        <li><strong>Favorites System:</strong> Organize your channels with custom groups and quick-access lists</li>
                    </ul>
                </div>
            </section>

            <!-- Section 7: Nvidia Shield -->
            <section id="nvidia-shield" style="margin-bottom: 48px;">
                <h2 style="font-size: 1.5rem; font-weight: 700; margin-bottom: 16px;">IPTV on Nvidia Shield - Setup Guide</h2>
                <p style="color: var(--text-muted); line-height: 1.8; margin-bottom: 16px;">
                    The <strong>Nvidia Shield TV</strong> and <strong>Nvidia Shield TV Pro</strong> are the most powerful Android TV streaming devices on the market. If you own one, you're already set up for the best possible IPTV experience with <strong>4K HDR</strong> support, Dolby Atmos audio, and AI-enhanced upscaling.
                </p>

                <h3 style="font-size: 1.1rem; font-weight: 600; margin-bottom: 12px;">Installing IPTV Apps on Nvidia Shield</h3>
                <p style="color: var(--text-muted); line-height: 1.8; margin-bottom: 16px;">
                    The Nvidia Shield runs Android TV, so the installation process is very similar to the Fire TV Stick. However, you have an additional advantage: direct access to the <strong>Google Play Store</strong>.
                </p>

                <div style="background: var(--card-bg); border: 1px solid var(--card-border); border-radius: var(--radius); padding: 24px; margin-bottom: 16px;">
                    <h4 style="font-weight: 600; margin-bottom: 12px;">Method 1: Google Play Store (Easiest)</h4>
                    <ol style="color: var(--text-muted); font-size: 0.9rem; line-height: 2; padding-left: 20px;">
                        <li>Open the <strong>Google Play Store</strong> on your Nvidia Shield</li>
                        <li>Search for <strong>"TiviMate"</strong>, <strong>"IPTV Smarters Pro"</strong>, or <strong>"Smartone Player"</strong></li>
                        <li>Click "Install" and wait for the download to complete</li>
                        <li>Open the app and configure it with your SecureOnePlan credentials</li>
                    </ol>
                </div>

                <div style="background: var(--card-bg); border: 1px solid var(--card-border); border-radius: var(--radius); padding: 24px; margin-bottom: 16px;">
                    <h4 style="font-weight: 600; margin-bottom: 12px;">Method 2: Sideloading (For apps not on Play Store)</h4>
                    <ol style="color: var(--text-muted); font-size: 0.9rem; line-height: 2; padding-left: 20px;">
                        <li>Go to <strong>Settings > Device Preferences > Security & Restrictions</strong></li>
                        <li>Enable <strong>"Unknown Sources"</strong></li>
                        <li>Install the <strong>Downloader</strong> app from the Play Store</li>
                        <li>Use Downloader to install your preferred IPTV app (same process as Fire TV Stick)</li>
                    </ol>
                </div>

                <h3 style="font-size: 1.1rem; font-weight: 600; margin-bottom: 12px; margin-top: 24px;">Nvidia Shield Advantages for IPTV</h3>
                <p style="color: var(--text-muted); line-height: 1.8; margin-bottom: 16px;">
                    The Nvidia Shield offers several advantages over the Fire TV Stick for IPTV streaming:
                </p>
                <ul style="color: var(--text-muted); font-size: 0.9rem; line-height: 2; padding-left: 20px; margin-bottom: 16px;">
                    <li><strong>More Processing Power:</strong> Tegra X1+ processor handles 4K streams effortlessly with zero buffering</li>
                    <li><strong>AI Upscaling:</strong> Nvidia's AI upscaling technology enhances HD content to near-4K quality</li>
                    <li><strong>Gigabit Ethernet:</strong> Built-in Gigabit Ethernet port for the most stable connection possible</li>
                    <li><strong>USB Storage:</strong> Connect external drives for recording live TV and storing content</li>
                    <li><strong>Dolby Vision & Atmos:</strong> Full HDR and spatial audio support for a cinematic IPTV experience</li>
                    <li><strong>Plex Media Server:</strong> Built-in Plex server capability for additional media management</li>
                </ul>
            </section>

            <!-- Section 8: Optimize Quality -->
            <section id="optimize" style="margin-bottom: 48px;">
                <h2 style="font-size: 1.5rem; font-weight: 700; margin-bottom: 16px;">Optimizing Your 4K Streaming Quality</h2>
                <p style="color: var(--text-muted); line-height: 1.8; margin-bottom: 16px;">
                    Getting the best picture quality from your IPTV service requires a combination of proper device settings, network optimization, and app configuration. Follow these recommendations to ensure you're getting the full <strong>4K Ultra HD</strong> experience with SecureOnePlan.
                </p>

                <div class="features-grid" style="padding: 16px 0;">
                    <div class="feature-card">
                        <h3 class="text-accent">Internet Speed</h3>
                        <p class="text-muted">Minimum 25 Mbps for HD, 50 Mbps for 4K. Use a speed test app on your Fire TV Stick to verify. A wired Ethernet adapter is strongly recommended for 4K.</p>
                    </div>
                    <div class="feature-card">
                        <h3 class="text-accent">Display Settings</h3>
                        <p class="text-muted">Set your Fire TV Stick resolution to 4K 60Hz in Settings > Display & Sounds. Enable HDR if your TV supports it. Match frame rate when available.</p>
                    </div>
                    <div class="feature-card">
                        <h3 class="text-accent">App Video Settings</h3>
                        <p class="text-muted">In TiviMate or Smarters, set the video player to "Hardware" decoder for best performance. Choose the ExoPlayer engine for most stable 4K playback.</p>
                    </div>
                    <div class="feature-card">
                        <h3 class="text-accent">Buffer Settings</h3>
                        <p class="text-muted">Increase the buffer size in your IPTV app to 2-5 seconds. This provides a small cushion against network fluctuations without adding noticeable delay.</p>
                    </div>
                </div>

                <h3 style="font-size: 1.1rem; font-weight: 600; margin-bottom: 12px; margin-top: 24px;">Network Optimization Tips</h3>
                <div style="background: var(--card-bg); border: 1px solid var(--card-border); border-radius: var(--radius); padding: 24px;">
                    <ul style="color: var(--text-muted); font-size: 0.9rem; line-height: 2; padding-left: 20px;">
                        <li>Use <strong>5GHz Wi-Fi</strong> instead of 2.4GHz for faster speeds and less interference</li>
                        <li>Position your router within clear line-of-sight of your streaming device if possible</li>
                        <li>Consider a <strong>Wi-Fi 6 router</strong> for the best wireless streaming performance</li>
                        <li>Use a <strong>USB Ethernet adapter</strong> for Fire TV Stick for the most reliable connection</li>
                        <li>Close bandwidth-heavy applications on other devices while streaming 4K content</li>
                        <li>Set <strong>QoS (Quality of Service)</strong> on your router to prioritize streaming traffic</li>
                    </ul>
                </div>
            </section>

            <!-- Section 9: Free Trial -->
            <section id="free-trial" style="margin-bottom: 48px;">
                <h2 style="font-size: 1.5rem; font-weight: 700; margin-bottom: 16px;">Free 24-Hour IPTV Trial</h2>
                <p style="color: var(--text-muted); line-height: 1.8; margin-bottom: 16px;">
                    Not sure if IPTV is right for you? <strong>SecureOnePlan</strong> offers a <strong>free 24-hour trial</strong> so you can test the full service before committing to a subscription. The trial includes complete access to all 40,000+ channels, the entire VOD library, EPG, and 4K streaming quality.
                </p>

                <div style="background: linear-gradient(135deg, var(--card-bg), rgba(255,165,0,0.1)); border: 2px solid var(--accent); border-radius: var(--radius); padding: 32px; text-align: center; margin-bottom: 24px;">
                    <h3 style="font-size: 1.3rem; font-weight: 700; margin-bottom: 12px;">Get Your Free 24h Trial Now</h3>
                    <p style="color: var(--text-muted); margin-bottom: 20px;">Full access to all channels, VOD, and 4K quality. No credit card required.</p>
                    <a href="<?= $ctaLink ?>" class="hero-cta" target="_blank" rel="noopener noreferrer" style="display:inline-flex;">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z"/></svg>
                        Start Free Trial on WhatsApp
                    </a>
                </div>

                <h3 style="font-size: 1.1rem; font-weight: 600; margin-bottom: 12px;">What's Included in the Free Trial?</h3>
                <ul style="color: var(--text-muted); font-size: 0.9rem; line-height: 2; padding-left: 20px;">
                    <li><strong>40,000+ live TV channels</strong> from the US and 100+ countries worldwide</li>
                    <li><strong>55,000+ movies and series</strong> in the VOD library, including latest releases</li>
                    <li><strong>4K Ultra HD</strong> streaming quality on supported channels</li>
                    <li><strong>Full EPG</strong> (Electronic Program Guide) with 7-day listings</li>
                    <li><strong>All sports channels</strong> including ESPN, Fox Sports, NBC Sports, and PPV events</li>
                    <li><strong>Multi-device support</strong> — test on your Fire TV Stick, phone, tablet, or computer</li>
                    <li><strong>24/7 WhatsApp support</strong> throughout your trial period</li>
                </ul>
            </section>

            <!-- Section 10: Troubleshooting -->
            <section id="troubleshooting" style="margin-bottom: 48px;">
                <h2 style="font-size: 1.5rem; font-weight: 700; margin-bottom: 16px;">Troubleshooting Common Issues</h2>
                <p style="color: var(--text-muted); line-height: 1.8; margin-bottom: 24px;">
                    Even with the best IPTV setup, you may occasionally encounter minor issues. Here are solutions to the most common problems users face on Fire TV Stick and Nvidia Shield devices.
                </p>

                <div style="background: var(--card-bg); border: 1px solid var(--card-border); border-radius: var(--radius); padding: 24px; margin-bottom: 16px;">
                    <h3 style="font-size: 1.1rem; font-weight: 600; margin-bottom: 12px; color: var(--accent);">Buffering Issues</h3>
                    <p style="color: var(--text-muted); font-size: 0.9rem; line-height: 1.8; margin-bottom: 12px;">Buffering is usually caused by network issues rather than the IPTV service itself. Try these fixes:</p>
                    <ul style="color: var(--text-muted); font-size: 0.9rem; line-height: 1.8; padding-left: 20px;">
                        <li>Switch from 2.4GHz to 5GHz Wi-Fi, or use a wired Ethernet adapter</li>
                        <li>Restart your router and Fire TV Stick</li>
                        <li>Clear the cache of your IPTV app (Settings > Applications > Manage Installed Applications)</li>
                        <li>Increase the buffer size in your IPTV app's player settings</li>
                        <li>Close other streaming apps running in the background</li>
                        <li>Contact SecureOnePlan support — our anti-freeze technology can be optimized for your connection</li>
                    </ul>
                </div>

                <div style="background: var(--card-bg); border: 1px solid var(--card-border); border-radius: var(--radius); padding: 24px; margin-bottom: 16px;">
                    <h3 style="font-size: 1.1rem; font-weight: 600; margin-bottom: 12px; color: var(--accent);">EPG Not Loading</h3>
                    <p style="color: var(--text-muted); font-size: 0.9rem; line-height: 1.8; margin-bottom: 12px;">If the Electronic Program Guide is not displaying or shows outdated information:</p>
                    <ul style="color: var(--text-muted); font-size: 0.9rem; line-height: 1.8; padding-left: 20px;">
                        <li>Force refresh the EPG in your app settings (TiviMate: Settings > EPG > Update EPG)</li>
                        <li>Check that the EPG URL is correctly configured (contact support if unsure)</li>
                        <li>Set EPG to auto-update every 12-24 hours for the freshest listings</li>
                        <li>Clear the app cache and reload the playlist to re-fetch EPG data</li>
                    </ul>
                </div>

                <div style="background: var(--card-bg); border: 1px solid var(--card-border); border-radius: var(--radius); padding: 24px; margin-bottom: 16px;">
                    <h3 style="font-size: 1.1rem; font-weight: 600; margin-bottom: 12px; color: var(--accent);">App Crashes or Freezes</h3>
                    <p style="color: var(--text-muted); font-size: 0.9rem; line-height: 1.8; margin-bottom: 12px;">If your IPTV app is crashing or freezing frequently:</p>
                    <ul style="color: var(--text-muted); font-size: 0.9rem; line-height: 1.8; padding-left: 20px;">
                        <li>Force stop the app and relaunch (Settings > Applications > Manage Installed Applications)</li>
                        <li>Clear the app's cache and data, then re-enter your credentials</li>
                        <li>Check if an app update is available — older versions may have bugs</li>
                        <li>Restart your Fire TV Stick completely (Settings > My Fire TV > Restart)</li>
                        <li>If the issue persists, try an alternative IPTV app (switch from Smarters to TiviMate, for example)</li>
                        <li>Ensure your Fire TV Stick has at least 500 MB of free storage space</li>
                    </ul>
                </div>

                <div style="background: var(--card-bg); border: 1px solid var(--card-border); border-radius: var(--radius); padding: 24px;">
                    <h3 style="font-size: 1.1rem; font-weight: 600; margin-bottom: 12px; color: var(--accent);">Audio/Video Sync Issues</h3>
                    <p style="color: var(--text-muted); font-size: 0.9rem; line-height: 1.8; margin-bottom: 12px;">If audio and video are out of sync:</p>
                    <ul style="color: var(--text-muted); font-size: 0.9rem; line-height: 1.8; padding-left: 20px;">
                        <li>Switch the video player/decoder in your IPTV app between Hardware and Software modes</li>
                        <li>Try changing the audio track (some channels offer multiple audio options)</li>
                        <li>Disable Dolby audio passthrough if your TV doesn't fully support it</li>
                        <li>Change the channel and switch back — this often resolves temporary sync issues</li>
                    </ul>
                </div>
            </section>

            <!-- Section 11: Why SecureOnePlan -->
            <section id="why-secureoneplan" style="margin-bottom: 48px;">
                <h2 style="font-size: 1.5rem; font-weight: 700; margin-bottom: 16px;">Why SecureOnePlan is the Best IPTV Provider for Fire TV Stick</h2>
                <p style="color: var(--text-muted); line-height: 1.8; margin-bottom: 16px;">
                    When it comes to choosing an IPTV provider that works flawlessly with your Fire TV Stick or Nvidia Shield, <strong>SecureOnePlan</strong> stands above the competition. Here's why thousands of users across the United States trust us for their streaming needs:
                </p>

                <div class="features-grid" style="padding: 16px 0;">
                    <div class="feature-card">
                        <h3 class="text-accent">Anti-Freeze Technology</h3>
                        <p class="text-muted">Our proprietary anti-freeze technology ensures smooth, uninterrupted streaming even during peak hours. No more buffering during the big game.</p>
                    </div>
                    <div class="feature-card">
                        <h3 class="text-accent">40,000+ Channels</h3>
                        <p class="text-muted">Every major US network, sports channel, news outlet, and entertainment channel plus international content from 100+ countries.</p>
                    </div>
                    <div class="feature-card">
                        <h3 class="text-accent">Free Installation Help</h3>
                        <p class="text-muted">Our 24/7 WhatsApp support team will walk you through the entire setup process for free. We'll get you streaming in minutes.</p>
                    </div>
                    <div class="feature-card">
                        <h3 class="text-accent">All Apps Supported</h3>
                        <p class="text-muted">Compatible with TiviMate, IPTV Smarters, IBO Player Pro, Smartone Player, and every major IPTV application.</p>
                    </div>
                </div>

                <div style="text-align: center; margin-top: 24px;">
                    <a href="<?= $ctaLink ?>" class="hero-cta" target="_blank" rel="noopener noreferrer" style="display:inline-flex;">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z"/></svg>
                        Get Started — Contact Us on WhatsApp
                    </a>
                </div>
            </section>

            <!-- Pricing Section -->
            <section style="margin-bottom: 48px;">
                <h2 style="font-size: 1.5rem; font-weight: 700; margin-bottom: 16px;">SecureOnePlan USA Pricing 2026</h2>
                <?= renderPricingGrid($geo) ?>
            </section>

            <!-- FAQ Section -->
            <section id="faq" style="margin-bottom: 48px;">
                <h2 style="font-size: 1.5rem; font-weight: 700; margin-bottom: 24px;">Frequently Asked Questions</h2>

                <?php
                $faqs = [
                    ['q' => 'Can I install IPTV on any Fire TV Stick model?', 'a' => 'Yes, you can install IPTV apps on all Fire TV Stick models, including the Fire TV Stick Lite, Fire TV Stick 4K, Fire TV Stick 4K Max, and Fire TV Cube. The setup process is the same for all models. For the best 4K experience, we recommend the Fire TV Stick 4K Max or Fire TV Cube.'],
                    ['q' => 'Is it legal to use IPTV on Fire TV Stick in the USA?', 'a' => 'Installing IPTV applications on your Fire TV Stick is completely legal. The apps themselves are legitimate media players. SecureOnePlan provides a premium streaming service with reliable servers and 24/7 customer support.'],
                    ['q' => 'Which IPTV app is best for Fire TV Stick?', 'a' => 'TiviMate is widely considered the best IPTV app for Fire TV Stick due to its modern interface, built-in EPG, recording features, and excellent performance. However, IPTV Smarters Pro is also excellent and easier for beginners. Both work perfectly with SecureOnePlan.'],
                    ['q' => 'How do I get a free 24-hour IPTV trial?', 'a' => 'Simply contact SecureOnePlan on WhatsApp and request a free 24-hour trial. You\'ll receive your credentials within minutes. No credit card is required. The trial includes full access to all 40,000+ channels and the entire VOD library.'],
                    ['q' => 'Why is my IPTV buffering on Fire TV Stick?', 'a' => 'Buffering is typically caused by slow internet speeds or Wi-Fi interference. Ensure you have at least 25 Mbps for HD and 50 Mbps for 4K streaming. Switch to 5GHz Wi-Fi or use an Ethernet adapter. Also, clear the app cache and increase buffer settings in your IPTV player.'],
                    ['q' => 'Can I use IPTV on Nvidia Shield?', 'a' => 'Absolutely! The Nvidia Shield is one of the best devices for IPTV. You can install TiviMate, IPTV Smarters Pro, IBO Player Pro, and Smartone Player directly from the Google Play Store or via sideloading. The powerful hardware ensures smooth 4K streaming.'],
                    ['q' => 'How many devices can I use with one SecureOnePlan subscription?', 'a' => 'SecureOnePlan offers multi-device support with every subscription. You can connect multiple devices simultaneously, including Fire TV Stick, Nvidia Shield, smartphones, tablets, and computers. Contact our support team for specific device limits on your plan.'],
                    ['q' => 'Does SecureOnePlan include local US channels?', 'a' => 'Yes, SecureOnePlan includes major local US network affiliates including ABC, CBS, NBC, and Fox for most metropolitan areas, plus all national cable channels like ESPN, CNN, MSNBC, Fox News, and more.'],
                ];
                foreach ($faqs as $i => $faq):
                ?>
                <div style="background: var(--card-bg); border: 1px solid var(--card-border); border-radius: var(--radius); margin-bottom: 12px;">
                    <button onclick="this.parentElement.classList.toggle('open')" style="width: 100%; padding: 20px 24px; background: none; border: none; cursor: pointer; display: flex; justify-content: space-between; align-items: center; color: var(--text); font-size: 1rem; font-weight: 600; text-align: left;">
                        <?= htmlspecialchars($faq['q'], ENT_QUOTES, 'UTF-8') ?>
                        <span style="font-size: 1.5rem; transition: transform 0.3s; color: var(--accent);">+</span>
                    </button>
                    <div style="max-height: 0; overflow: hidden; transition: max-height 0.3s ease;">
                        <p style="padding: 0 24px 20px; color: var(--text-muted); line-height: 1.8; font-size: 0.9rem;"><?= htmlspecialchars($faq['a'], ENT_QUOTES, 'UTF-8') ?></p>
                    </div>
                </div>
                <?php endforeach; ?>
            </section>

            <!-- Internal Links -->
            <section style="margin-bottom: 48px;">
                <h2 style="font-size: 1.5rem; font-weight: 700; margin-bottom: 16px;">Explore More</h2>
                <div style="display: flex; flex-direction: column; gap: 12px;">
                    <a href="/us" style="color: var(--accent); text-decoration: none; font-size: 0.95rem;">SecureOnePlan USA — Home Page</a>
                    <a href="/us/blog/best-iptv-usa-2026" style="color: var(--accent); text-decoration: none; font-size: 0.95rem;">Best IPTV USA 2026 — Complete Guide</a>
                    <a href="/us/blog/best-iptv-sports-usa-local-channels" style="color: var(--accent); text-decoration: none; font-size: 0.95rem;">Best IPTV for Sports & Local Channels USA</a>
                </div>
            </section>

        </article>

        <style>
            .open > div:last-child { max-height: 500px !important; }
            .open > button span { transform: rotate(45deg); }
        </style>

        <script type="application/ld+json">
        {
            "@context": "https://schema.org",
            "@type": "Article",
            "headline": "How to Install IPTV on Fire TV Stick 2026 - Complete Setup Guide",
            "description": "Step-by-step guide to install IPTV on Fire TV Stick and Nvidia Shield in 2026. Setup TiviMate, IPTV Smarters Pro, IBO Player Pro and Smartone Player.",
            "author": {"@type": "Organization", "name": "SecureOnePlan"},
            "publisher": {"@type": "Organization", "name": "SecureOnePlan", "url": "https://secureoneplan.com"},
            "datePublished": "2026-05-01",
            "dateModified": "<?= date('Y-m-d') ?>",
            "mainEntityOfPage": "https://secureoneplan.com/us/blog/how-to-install-iptv-fire-tv-stick",
            "inLanguage": "en"
        }
        </script>

        <script type="application/ld+json">
        {
            "@context": "https://schema.org",
            "@type": "FAQPage",
            "mainEntity": [
                <?php foreach ($faqs as $i => $faq): ?>
                {
                    "@type": "Question",
                    "name": <?= json_encode($faq['q']) ?>,
                    "acceptedAnswer": {
                        "@type": "Answer",
                        "text": <?= json_encode($faq['a']) ?>
                    }
                }<?= $i < count($faqs) - 1 ? ',' : '' ?>
                <?php endforeach; ?>
            ]
        }
        </script>
    </main>

<?php echo renderFooter($geo); ?>
