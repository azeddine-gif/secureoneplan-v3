<?php return [
    'title' => 'Record IPTV Streams Guide 2026 | DVR & Catch-Up TV',
    'h1' => 'Record <span>IPTV Streams</span> Guide',
    'description' => 'Learn how to record IPTV streams and use catch-up TV features. DVR setup for TiviMate, Kodi, and other apps. Never miss your favorite shows again.',
    'keywords' => 'record IPTV streams, IPTV DVR setup, IPTV catch-up TV, TiviMate recording, IPTV timeshift, save IPTV streams',
    'toc' => [
        ['recording-options', 'IPTV Recording Options'],
        ['tivimate-recording', 'Recording with TiviMate'],
        ['catchup-tv', 'Using Catch-Up TV'],
        ['kodi-recording', 'Recording with Kodi PVR'],
        ['storage-tips', 'Storage and File Management'],
        ['recording-tips', 'Recording Tips and Best Practices'],
    ],
    'sections' => [
        [
            'id' => 'recording-options',
            'heading' => 'IPTV Recording Options: DVR vs Catch-Up',
            'body' => '<p>There are two main ways to save IPTV content for later viewing: local DVR recording and server-side catch-up TV. Each has advantages and limitations.</p>
<p><strong>Local DVR recording:</strong> Your IPTV app saves the stream directly to a storage device (USB drive, external hard drive, or network storage). You control what gets recorded and keep the files as long as you want. Requires a compatible app and sufficient storage space.</p>
<p><strong>Catch-up TV (server-side):</strong> The IPTV server stores recent broadcasts for a set period (typically 24-72 hours). You can go back and watch anything that aired during that window without needing local storage. Not all channels support catch-up — it depends on the provider.</p>
<p><strong>When to use DVR recording:</strong></p>
<ul>
<li>You want to keep content permanently</li>
<li>The channel does not support catch-up</li>
<li>You want to watch offline (without internet)</li>
<li>You need to skip through content (fast forward/rewind)</li>
</ul>
<p><strong>When to use catch-up TV:</strong></p>
<ul>
<li>You want to rewatch something from the past 1-3 days</li>
<li>You do not want to manage storage or files</li>
<li>You are on a device without recording support</li>
<li>You missed a live event and want to watch it quickly</li>
</ul>
<div class="blog-info-box"><strong>Pro Tip:</strong> SecureOnePlan supports catch-up TV on many popular channels. Look for the catch-up icon in your EPG — channels with this feature let you go back up to 72 hours without any recording setup required.</div>'
        ],
        [
            'id' => 'tivimate-recording',
            'heading' => 'How to Record IPTV with TiviMate',
            'body' => '<p>TiviMate Premium is the best IPTV app for recording streams. Here is how to set it up:</p>
<div class="blog-step"><div class="blog-step-num">1</div><div class="blog-step-body"><h3>Prepare Storage</h3><p>Connect a USB drive or external hard drive to your Firestick, Android TV box, or Shield. The drive should have at least 32GB of free space. For Firestick, you need an OTG cable or a USB hub with an ethernet adapter.</p></div></div>
<div class="blog-step"><div class="blog-step-num">2</div><div class="blog-step-body"><h3>Configure Recording Path</h3><p>In TiviMate, go to Settings &gt; Recording &gt; Recording Path. Select your connected USB drive or network storage location. If the drive does not appear, check that it is formatted as FAT32, exFAT, or NTFS.</p></div></div>
<div class="blog-step"><div class="blog-step-num">3</div><div class="blog-step-body"><h3>Record a Live Channel</h3><p>While watching a channel, press the Record button (red circle icon) in the player controls. TiviMate will begin recording immediately. Press the button again to stop recording.</p></div></div>
<div class="blog-step"><div class="blog-step-num">4</div><div class="blog-step-body"><h3>Schedule a Recording</h3><p>Open the EPG, navigate to a future program, and long-press on it. Select "Record" from the menu. TiviMate will automatically start and stop recording at the scheduled program times.</p></div></div>
<div class="blog-step"><div class="blog-step-num">5</div><div class="blog-step-body"><h3>Access Your Recordings</h3><p>Go to the Recordings section in TiviMate\'s main menu. All your recorded programs are listed with titles, dates, and durations. Select any recording to play it back with full fast-forward and rewind support.</p></div></div>
<div class="blog-warn-box"><strong>Important:</strong> TiviMate recording is a Premium feature. The free version does not support recording. The Premium subscription is required for DVR functionality, scheduled recordings, and recording management.</div>'
        ],
        [
            'id' => 'catchup-tv',
            'heading' => 'How to Use Catch-Up TV on IPTV',
            'body' => '<p>Catch-up TV lets you go back in time and watch programs that have already aired. No recording or storage is needed — the content is stored on the IPTV server.</p>
<div class="blog-step"><div class="blog-step-num">1</div><div class="blog-step-body"><h3>Identify Catch-Up Channels</h3><p>In your IPTV app\'s EPG, channels with catch-up support are usually marked with a special icon (a clock or rewind symbol). Not all channels support this feature.</p></div></div>
<div class="blog-step"><div class="blog-step-num">2</div><div class="blog-step-body"><h3>Browse Past Programs</h3><p>Open the EPG and navigate to a catch-up enabled channel. Scroll back in time to see programs that have already aired. Past programs on supported channels are selectable.</p></div></div>
<div class="blog-step"><div class="blog-step-num">3</div><div class="blog-step-body"><h3>Select and Play</h3><p>Click on a past program and select "Catch-up" or "Watch from Start." The program will begin playing from the beginning, and you can fast-forward through it just like a recorded file.</p></div></div>
<p><strong>Catch-up in different apps:</strong></p>
<ul>
<li><strong>TiviMate:</strong> Full catch-up support with EPG integration. Past programs are highlighted in the grid. Long-press to play from the start.</li>
<li><strong>IPTV Smarters:</strong> Catch-up available through the "Catch Up" section in the main menu. Browse by channel and date.</li>
<li><strong>OTT Navigator:</strong> Excellent catch-up implementation with an archive feature that shows all available past content.</li>
</ul>
<div class="blog-info-box"><strong>Pro Tip:</strong> Catch-up is perfect for sports fans in different time zones. If a match aired at 3 AM in your time zone, use catch-up to watch it the next morning without needing to set up a recording in advance.</div>'
        ],
        [
            'id' => 'kodi-recording',
            'heading' => 'Recording IPTV with Kodi PVR',
            'body' => '<p>Kodi offers IPTV recording through its PVR (Personal Video Recorder) backend. This method is more technical but works on a wider range of devices:</p>
<div class="blog-step"><div class="blog-step-num">1</div><div class="blog-step-body"><h3>Install PVR IPTV Simple Client</h3><p>In Kodi, go to Add-ons &gt; Install from Repository &gt; PVR Clients &gt; PVR IPTV Simple Client. Install and configure it with your M3U URL and EPG source from SecureOnePlan.</p></div></div>
<div class="blog-step"><div class="blog-step-num">2</div><div class="blog-step-body"><h3>Install a Recording Backend</h3><p>Kodi needs a backend service for recording. TVHeadend and NextPVR are popular options. Install the corresponding PVR add-on and configure it to connect to your backend service.</p></div></div>
<div class="blog-step"><div class="blog-step-num">3</div><div class="blog-step-body"><h3>Configure Recording Storage</h3><p>In the PVR backend settings, specify where recordings should be saved. Use a local drive with ample free space or a network-attached storage (NAS) device.</p></div></div>
<div class="blog-step"><div class="blog-step-num">4</div><div class="blog-step-body"><h3>Record from the TV Guide</h3><p>Open Kodi\'s TV Guide (accessible from the TV section in the main menu). Navigate to a current or future program, right-click, and select "Record." For series, select "Record Series" to automatically record all episodes.</p></div></div>
<div class="blog-warn-box"><strong>Important:</strong> Kodi PVR recording is more complex to set up than TiviMate. It requires a separate backend service running on your device or network. This method is best for advanced users or those running Kodi on a dedicated media server like a Raspberry Pi or NAS.</div>'
        ],
        [
            'id' => 'storage-tips',
            'heading' => 'Storage Requirements and File Management',
            'body' => '<p>Understanding storage requirements helps you plan your recording setup effectively:</p>
<p><strong>Storage space per hour of recording:</strong></p>
<ul>
<li>SD quality (480p): approximately 1-1.5 GB per hour</li>
<li>HD quality (720p): approximately 2-3 GB per hour</li>
<li>Full HD (1080p): approximately 3-5 GB per hour</li>
<li>4K / UHD: approximately 7-10 GB per hour</li>
</ul>
<p><strong>Recommended storage sizes:</strong></p>
<ul>
<li>32 GB USB drive: 6-10 hours of HD content — good for occasional recording</li>
<li>128 GB USB drive: 25-40 hours of HD content — suitable for regular recording</li>
<li>1 TB external drive: 200-300 hours of HD content — ideal for heavy recording</li>
<li>Network NAS: Expandable storage for dedicated recording setups</li>
</ul>
<p><strong>File management tips:</strong></p>
<ul>
<li>Set TiviMate to automatically delete recordings older than a set number of days</li>
<li>IPTV recordings are saved as .ts or .mp4 files and can be played on any media player</li>
<li>Transfer recordings to a computer or NAS for long-term storage</li>
<li>Use a file manager app on your device to browse and delete old recordings manually</li>
</ul>
<div class="blog-info-box"><strong>Pro Tip:</strong> Format your USB drive as exFAT before using it for IPTV recording. exFAT supports files larger than 4GB (unlike FAT32) and works on both Android devices and computers for easy file transfer.</div>'
        ],
        [
            'id' => 'recording-tips',
            'heading' => 'Recording Tips and Best Practices',
            'body' => '<p>Get the most out of IPTV recording with these practical tips:</p>
<p><strong>Add buffer time to scheduled recordings:</strong> Live broadcasts do not always start and end exactly on schedule. Add 5 minutes before and 15-30 minutes after the scheduled end time, especially for sports events that may run into overtime.</p>
<p><strong>Record the highest quality available:</strong> Since you are saving the stream for later viewing, record from the highest quality source. You cannot improve quality after recording, so always choose HD or Full HD streams when available.</p>
<p><strong>Avoid recording during peak hours if possible:</strong> If your internet connection struggles during peak viewing times, recordings made during these periods may have quality drops or gaps. Schedule important recordings for off-peak hours when available.</p>
<p><strong>Do not watch the same channel while recording:</strong> On some apps and devices, watching the channel you are recording can cause issues. If you need to watch TV while recording, switch to a different channel.</p>
<p><strong>Test your recording setup:</strong> Before relying on scheduled recordings for important content, do a test recording of a few minutes to verify everything works: storage is connected, recordings are saved properly, and playback works correctly.</p>
<div class="blog-warn-box"><strong>Important:</strong> IPTV recordings are for personal use only. Do not redistribute or share recorded streams. Respect content copyright and use recordings only for personal time-shifting purposes.</div>
<div class="blog-info-box"><strong>Pro Tip:</strong> For the best recording reliability with SecureOnePlan, use TiviMate Premium on a Firestick 4K Max or Nvidia Shield connected via ethernet. This combination provides the most stable recording experience with minimal risk of dropped frames or failed recordings.</div>'
        ],
    ],
];
