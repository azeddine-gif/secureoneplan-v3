<?php return [
    'title' => 'IPTV EPG Guide Setup Tutorial 2026 | Program Guide',
    'h1' => 'IPTV <span>EPG Guide</span> Setup Tutorial',
    'description' => 'Learn how to set up the Electronic Program Guide (EPG) for IPTV. Configure TV guide data on TiviMate, Smarters, and other apps. Full EPG tutorial.',
    'keywords' => 'IPTV EPG setup, Electronic Program Guide IPTV, EPG guide tutorial, IPTV TV guide, EPG XML setup, IPTV program guide',
    'toc' => [
        ['what-is-epg', 'What Is EPG?'],
        ['epg-sources', 'EPG Data Sources'],
        ['setup-epg', 'Setup EPG on Popular Apps'],
        ['fix-epg-issues', 'Fix Common EPG Problems'],
        ['epg-tips', 'EPG Tips and Tricks'],
    ],
    'sections' => [
        [
            'id' => 'what-is-epg',
            'heading' => 'What Is EPG and Why Do You Need It?',
            'body' => '<p>EPG stands for Electronic Program Guide. It is the on-screen TV guide that shows you what is currently playing, what is coming up next, and the full schedule for each channel. Without EPG, you see only channel names — with EPG, you get a familiar grid layout showing program titles, descriptions, times, and genres.</p>
<p>A properly configured EPG transforms the IPTV experience. Instead of flipping through channels blindly, you can browse the schedule, set reminders for upcoming shows, and use catch-up features to watch programs that already aired.</p>
<p><strong>What EPG data includes:</strong></p>
<ul>
<li>Program titles and episode names</li>
<li>Start and end times for each show</li>
<li>Brief descriptions and genre categories</li>
<li>Episode numbers for series content</li>
<li>Program artwork and posters (on supported apps)</li>
</ul>
<div class="blog-info-box"><strong>Pro Tip:</strong> SecureOnePlan subscriptions include EPG data automatically. When you connect using Xtream Codes, the guide loads without any extra configuration. M3U users may need to add the EPG URL separately.</div>'
        ],
        [
            'id' => 'epg-sources',
            'heading' => 'Where Does EPG Data Come From?',
            'body' => '<p>EPG data is delivered to your IPTV app through an XML or XMLTV file hosted online. Your IPTV provider generates this data and gives you a URL to load it in your player app.</p>
<p><strong>Provider EPG (recommended):</strong> Your IPTV service provides an EPG URL matched to your channel list. This is the most reliable option because the channel IDs are pre-mapped to the guide data. SecureOnePlan provides this URL in your welcome email.</p>
<p><strong>Third-party EPG sources:</strong> Some users supplement their provider EPG with external sources for better coverage of specific regional channels. These require manual channel-to-EPG mapping in your app.</p>
<p><strong>How EPG loading works:</strong></p>
<div class="blog-step"><div class="blog-step-num">1</div><div class="blog-step-body"><h3>Initial Download</h3><p>When you add an EPG URL, your app downloads the XML file. This file can be large (50-200MB) depending on how many channels and days of data it covers.</p></div></div>
<div class="blog-step"><div class="blog-step-num">2</div><div class="blog-step-body"><h3>Parsing and Mapping</h3><p>The app matches each channel in your playlist to the corresponding EPG entry using channel IDs. Matched channels display program information in the guide.</p></div></div>
<div class="blog-step"><div class="blog-step-num">3</div><div class="blog-step-body"><h3>Automatic Refresh</h3><p>Most apps refresh EPG data periodically (every 12-24 hours) to keep the guide current. You can also trigger a manual refresh in app settings.</p></div></div>
<div class="blog-warn-box"><strong>Important:</strong> EPG files are large. The initial download may take several minutes on slower connections. Do not close the app during the first EPG sync or you will need to start over.</div>'
        ],
        [
            'id' => 'setup-epg',
            'heading' => 'How to Set Up EPG on Popular IPTV Apps',
            'body' => '<p>The EPG setup process varies by app. Here is how to configure it on the most popular IPTV players:</p>
<p><strong>TiviMate:</strong></p>
<div class="blog-step"><div class="blog-step-num">1</div><div class="blog-step-body"><h3>Xtream Codes Method</h3><p>If you connected via Xtream Codes, EPG loads automatically. Go to Settings &gt; EPG and confirm "EPG Source" is set to your provider. Set the update interval to 12 hours.</p></div></div>
<div class="blog-step"><div class="blog-step-num">2</div><div class="blog-step-body"><h3>M3U Method</h3><p>Go to Settings &gt; Playlists &gt; select your playlist &gt; EPG. Tap "Add EPG Source" and paste the EPG URL from SecureOnePlan. Tap "Update EPG" to trigger the first download.</p></div></div>
<p><strong>IPTV Smarters Pro:</strong></p>
<ul>
<li>Xtream Codes: EPG loads automatically during login. No additional setup needed.</li>
<li>M3U: When adding the playlist, there is a field for "EPG URL." Paste your guide URL there. If you skipped it during setup, go to Settings &gt; EPG and add it.</li>
</ul>
<p><strong>IBO Player:</strong></p>
<ul>
<li>EPG is configured through the web activation portal (iboplayerpro.com). Enter your EPG URL in the corresponding field when activating your device.</li>
</ul>
<p><strong>Kodi (PVR IPTV Simple Client):</strong></p>
<ul>
<li>Go to Add-ons &gt; PVR IPTV Simple Client &gt; Configure &gt; EPG Settings. Set "XMLTV URL" to your EPG link and enable "Cache EPG data."</li>
</ul>'
        ],
        [
            'id' => 'fix-epg-issues',
            'heading' => 'Fix Common EPG Problems',
            'body' => '<p>EPG issues are among the most frequently reported IPTV problems. Here are solutions for the most common ones:</p>
<p><strong>EPG shows "No Information" for all channels:</strong></p>
<ul>
<li>Verify the EPG URL is correct and accessible (try opening it in a browser)</li>
<li>Force a manual EPG update in your app settings</li>
<li>Wait 5-10 minutes after adding the URL — large EPG files take time to parse</li>
<li>If using M3U, make sure the EPG URL matches your channel list provider</li>
</ul>
<p><strong>EPG shows wrong times:</strong></p>
<ul>
<li>Check your device timezone settings — they must be set correctly</li>
<li>In your IPTV app, look for an "EPG Timeshift" or "EPG Offset" setting</li>
<li>Adjust the offset in 1-hour increments until the times match your local time</li>
<li>Enable automatic timezone detection on your device if available</li>
</ul>
<p><strong>EPG works for some channels but not others:</strong></p>
<ul>
<li>This happens when channel IDs in the playlist do not match the EPG data</li>
<li>Some apps (TiviMate, OTT Navigator) let you manually assign EPG sources to individual channels</li>
<li>Contact SecureOnePlan support with the missing channel names for investigation</li>
</ul>
<p><strong>EPG stops updating:</strong></p>
<ul>
<li>Clear the app cache and force a fresh EPG download</li>
<li>Check that the auto-update interval is set (recommended: every 12 hours)</li>
<li>Restart your device and reopen the app</li>
</ul>
<div class="blog-warn-box"><strong>Important:</strong> If your EPG suddenly stops working for all channels, the EPG server may be temporarily down. Wait an hour and try refreshing again before making any configuration changes.</div>'
        ],
        [
            'id' => 'epg-tips',
            'heading' => 'EPG Tips and Tricks for a Better Experience',
            'body' => '<p>Once your EPG is working, these tips will help you get the most out of it:</p>
<p><strong>Use the grid view:</strong> Most IPTV apps offer both a simple channel list and a grid EPG view. The grid view shows multiple channels and time slots simultaneously, making it much easier to find something to watch.</p>
<p><strong>Set EPG to update overnight:</strong> Schedule EPG refreshes during hours when you are not watching. Large EPG updates can briefly slow down the app and interrupt playback.</p>
<p><strong>Use search and filter:</strong> Apps like TiviMate let you search the EPG by program name. If you want to find when a specific show or movie is airing, use the search function instead of scrolling through the grid.</p>
<p><strong>Favorite channels appear first:</strong> Add your most-watched channels to favorites. In the EPG grid, favorites are usually shown at the top, so you do not need to scroll through hundreds of channels.</p>
<p><strong>Enable catch-up indicators:</strong> Channels with catch-up support are usually marked with a special icon in the EPG. This tells you that you can go back and watch programs that already aired — a feature especially useful for sports and live events.</p>
<div class="blog-info-box"><strong>Pro Tip:</strong> In TiviMate, press and hold on a future program in the EPG to set a reminder. The app will notify you when the program is about to start, so you never miss your favorite shows.</div>'
        ],
    ],
];
