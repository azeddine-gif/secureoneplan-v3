<?php return [
    'title' => 'Xtream Codes IPTV Setup Guide 2026 | API Tutorial',
    'h1' => 'Xtream Codes <span>IPTV Setup</span> Guide',
    'description' => 'Complete Xtream Codes API setup tutorial for IPTV. Connect using server URL, username, and password on any device. Works with SecureOnePlan subscriptions.',
    'keywords' => 'Xtream Codes IPTV, Xtream Codes API setup, IPTV API login, Xtream Codes tutorial, IPTV server URL setup, Xtream player setup',
    'toc' => [
        ['what-is-xtream', 'What Is Xtream Codes API?'],
        ['xtream-vs-m3u', 'Xtream Codes vs M3U Playlist'],
        ['setup-xtream', 'Step-by-Step Xtream Setup'],
        ['xtream-apps', 'Best Apps for Xtream Codes'],
        ['advanced-settings', 'Advanced Xtream Settings'],
        ['xtream-troubleshoot', 'Troubleshooting Connection Issues'],
    ],
    'sections' => [
        [
            'id' => 'what-is-xtream',
            'heading' => 'What Is the Xtream Codes API?',
            'body' => '<p>Xtream Codes is an API protocol used by IPTV providers to deliver live TV, video on demand, and TV series to compatible player apps. Instead of loading a single URL like M3U, you enter three separate credentials: a server URL, a username, and a password.</p>
<p>The API communicates directly with the IPTV server, which gives your player app real-time access to channel updates, EPG data, catch-up TV, and content categories — all without needing to refresh or re-enter URLs.</p>
<div class="blog-info-box"><strong>Pro Tip:</strong> SecureOnePlan provides both Xtream Codes and M3U credentials with every subscription. You can use whichever method works best for your device and preferred app.</div>'
        ],
        [
            'id' => 'xtream-vs-m3u',
            'heading' => 'Xtream Codes vs M3U: Which Should You Use?',
            'body' => '<p>Both methods connect you to the same channels, but they differ in functionality and app compatibility:</p>
<p><strong>Xtream Codes advantages:</strong></p>
<ul>
<li>Automatic EPG integration without a separate guide URL</li>
<li>Built-in catch-up and timeshift support</li>
<li>Organized categories for Live TV, Movies, and Series</li>
<li>Faster channel loading since the app queries the server directly</li>
<li>Automatic updates when new channels are added</li>
</ul>
<p><strong>M3U advantages:</strong></p>
<ul>
<li>Works with a wider range of apps and devices</li>
<li>Compatible with VLC, Kodi, and other general media players</li>
<li>Simpler setup — just one URL to paste</li>
</ul>
<div class="blog-info-box"><strong>Pro Tip:</strong> For the best experience on TiviMate, IPTV Smarters, and IBO Player, always use the Xtream Codes method. These apps are designed to take full advantage of the API features.</div>'
        ],
        [
            'id' => 'setup-xtream',
            'heading' => 'Step-by-Step Xtream Codes Setup',
            'body' => '<p>Follow these steps to connect using Xtream Codes on any compatible IPTV player app:</p>
<div class="blog-step"><div class="blog-step-num">1</div><div class="blog-step-body"><h3>Locate Your Credentials</h3><p>After subscribing to SecureOnePlan, check your email for three pieces of information: the Server URL (e.g., <code>http://provider.com:port</code>), your Username, and your Password.</p></div></div>
<div class="blog-step"><div class="blog-step-num">2</div><div class="blog-step-body"><h3>Open Your IPTV App</h3><p>Launch your preferred IPTV app (TiviMate, Smarters Pro, IBO Player, etc.) and look for the option to add a new playlist or provider.</p></div></div>
<div class="blog-step"><div class="blog-step-num">3</div><div class="blog-step-body"><h3>Select Xtream Codes API</h3><p>Choose "Xtream Codes" or "Xtream Codes API" as the login method. Do not select M3U URL — these are two different input screens.</p></div></div>
<div class="blog-step"><div class="blog-step-num">4</div><div class="blog-step-body"><h3>Enter Your Credentials</h3><p>Type or paste your Server URL, Username, and Password into the corresponding fields. Make sure the Server URL includes the port number (the numbers after the colon).</p></div></div>
<div class="blog-step"><div class="blog-step-num">5</div><div class="blog-step-body"><h3>Connect and Load Channels</h3><p>Tap "Login" or "Add." The app will connect to the server and load your channel list, VOD library, and series catalog. This may take 30 to 90 seconds on the first load.</p></div></div>
<div class="blog-warn-box"><strong>Important:</strong> Enter the Server URL exactly as provided. Do not add a trailing slash or modify the port number. Common mistakes include adding "https" when the URL uses "http" or omitting the port entirely.</div>'
        ],
        [
            'id' => 'xtream-apps',
            'heading' => 'Best Apps for Xtream Codes Login',
            'body' => '<p>These apps provide the best experience when connecting via the Xtream Codes API:</p>
<div class="blog-app-card"><h4>TiviMate</h4><p>The most polished IPTV player with full Xtream Codes support. Features a clean EPG grid, favorites, recording, and multi-screen view. Premium version recommended for multiple playlists.</p><span class="blog-meta">Devices: Android, Firestick, Android TV, Google TV</span></div>
<div class="blog-app-card"><h4>IPTV Smarters Pro</h4><p>Cross-platform app with native Xtream Codes login. Organizes content into Live TV, Movies, and Series tabs automatically. Free version available with all essential features.</p><span class="blog-meta">Devices: Android, iOS, Firestick, Windows, Mac, Smart TVs</span></div>
<div class="blog-app-card"><h4>IBO Player / IBO Pro</h4><p>Lightweight player popular on Samsung and LG TVs. Supports Xtream Codes with a device-based activation system. Excellent for Smart TV users.</p><span class="blog-meta">Devices: Samsung Tizen, LG WebOS, Android, iOS</span></div>
<div class="blog-app-card"><h4>XCIPTV Player</h4><p>Feature-rich Android player with Xtream Codes support, built-in EPG, catch-up TV, and parental controls. Free with optional premium features.</p><span class="blog-meta">Devices: Android, Firestick, Android TV</span></div>'
        ],
        [
            'id' => 'advanced-settings',
            'heading' => 'Advanced Xtream Codes Settings',
            'body' => '<p>Once connected, these settings can improve your viewing experience:</p>
<p><strong>User Agent:</strong> Some apps let you set a custom user agent string. If streams fail to play, try changing the user agent to a common browser string or leave it as default.</p>
<p><strong>Stream Format:</strong> You can often choose between MPEG-TS (.ts) and HLS (.m3u8) output. Use TS for most Android devices and HLS for Apple devices and web players.</p>
<p><strong>EPG Timeshift:</strong> If your program guide shows incorrect times, adjust the EPG offset setting. This is usually measured in hours and corrects for timezone differences.</p>
<p><strong>Buffer Size:</strong> In apps like TiviMate, you can adjust the buffer size under player settings. Increasing the buffer to 3-5 seconds can reduce playback interruptions on slower connections.</p>
<div class="blog-info-box"><strong>Pro Tip:</strong> In TiviMate, go to Settings &gt; Player &gt; Buffer Size and set it to "Very Large" if you experience frequent buffering. This pre-loads more content before playback starts.</div>'
        ],
        [
            'id' => 'xtream-troubleshoot',
            'heading' => 'Troubleshooting Xtream Codes Connection Issues',
            'body' => '<p>If you cannot connect or channels fail to load, follow these troubleshooting steps:</p>
<p><strong>"Server not found" error:</strong> Verify the server URL is correct, including the protocol (http or https) and port number. Try accessing the URL in a web browser — you should see a server response page.</p>
<p><strong>"Authentication failed" error:</strong> Re-check your username and password. These are case-sensitive. Copy and paste them directly from your SecureOnePlan welcome email to avoid typos.</p>
<p><strong>Channels load but do not play:</strong> Your ISP may be blocking IPTV traffic. Try connecting through a VPN to bypass potential throttling. Also try switching the stream output format in app settings.</p>
<p><strong>App freezes during login:</strong> Clear the app cache and data, then try again. On Firestick, go to Settings &gt; Applications &gt; Manage Installed Applications &gt; select your app &gt; Clear Cache.</p>
<p><strong>Only Live TV loads, no VOD:</strong> This can happen if the server is temporarily overloaded. Wait a few minutes and reload the playlist. If the issue persists, contact SecureOnePlan support.</p>
<div class="blog-warn-box"><strong>Important:</strong> Never enter your IPTV credentials on websites or apps that you do not trust. Phishing sites may attempt to collect login details. Only use the apps recommended by your provider.</div>'
        ],
    ],
];
