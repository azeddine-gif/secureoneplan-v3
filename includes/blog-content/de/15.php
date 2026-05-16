<?php return [
    'title' => 'IPTV EPG Programmf&uuml;hrer einrichten 2026 | Anleitung',
    'h1' => 'IPTV <span>EPG Programmf&uuml;hrer</span> einrichten',
    'description' => 'Erfahren Sie, wie Sie den Elektronischen Programmf&uuml;hrer (EPG) f&uuml;r IPTV einrichten. EPG auf TiviMate, Smarters und anderen Apps konfigurieren.',
    'keywords' => 'IPTV EPG einrichten, Elektronischer Programmf&uuml;hrer IPTV, EPG Anleitung, IPTV TV Guide, EPG XML einrichten, IPTV Programmf&uuml;hrer, IPTV Deutschland',
    'toc' => [
        ['what-is-epg', 'Was ist EPG?'],
        ['epg-sources', 'EPG-Datenquellen'],
        ['setup-epg', 'EPG in beliebten Apps einrichten'],
        ['fix-epg-issues', 'H&auml;ufige EPG-Probleme beheben'],
        ['epg-tips', 'EPG Tipps und Tricks'],
    ],
    'sections' => [
        [
            'id' => 'what-is-epg',
            'heading' => 'Was ist EPG und warum brauchen Sie es?',
            'body' => '<p>EPG steht f&uuml;r Electronic Program Guide (Elektronischer Programmf&uuml;hrer). Es ist der Bildschirm-TV-Guide, der Ihnen zeigt, was gerade l&auml;uft, was als N&auml;chstes kommt und den vollst&auml;ndigen Zeitplan f&uuml;r jeden Kanal. Ohne EPG sehen Sie nur Kanalnamen &mdash; mit EPG erhalten Sie ein vertrautes Rasterlayout mit Programmtiteln, Beschreibungen, Zeiten und Genres.</p>
<p>Ein richtig konfigurierter EPG verwandelt das IPTV-Erlebnis. Anstatt blind durch Kan&auml;le zu zappen, k&ouml;nnen Sie den Zeitplan durchst&ouml;bern, Erinnerungen f&uuml;r kommende Sendungen setzen und Catch-up-Funktionen nutzen, um bereits ausgestrahlte Programme anzusehen.</p>
<p><strong>Was EPG-Daten beinhalten:</strong></p>
<ul>
<li>Programmtitel und Episodennamen</li>
<li>Start- und Endzeiten f&uuml;r jede Sendung</li>
<li>Kurzbeschreibungen und Genre-Kategorien</li>
<li>Episodennummern f&uuml;r Serieninhalte</li>
<li>Programm-Artwork und Poster (in unterst&uuml;tzten Apps)</li>
</ul>
<div class="blog-info-box"><strong>Profi-Tipp:</strong> SecureOnePlan-Abonnements beinhalten EPG-Daten automatisch. Wenn Sie sich &uuml;ber Xtream Codes verbinden, l&auml;dt der Programmf&uuml;hrer ohne zus&auml;tzliche Konfiguration. M3U-Nutzer m&uuml;ssen die EPG-URL m&ouml;glicherweise separat hinzuf&uuml;gen.</div>'
        ],
        [
            'id' => 'epg-sources',
            'heading' => 'Woher kommen die EPG-Daten?',
            'body' => '<p>EPG-Daten werden &uuml;ber eine XML- oder XMLTV-Datei an Ihre IPTV-App geliefert, die online gehostet wird. Ihr IPTV-Anbieter generiert diese Daten und gibt Ihnen eine URL, um sie in Ihre Player-App zu laden.</p>
<p><strong>Anbieter-EPG (empfohlen):</strong> Ihr IPTV-Dienst stellt eine EPG-URL bereit, die auf Ihre Kanalliste abgestimmt ist. Dies ist die zuverl&auml;ssigste Option, da die Kanal-IDs bereits den Programmf&uuml;hrer-Daten zugeordnet sind. SecureOnePlan stellt diese URL in Ihrer Willkommens-E-Mail bereit.</p>
<p><strong>Drittanbieter-EPG-Quellen:</strong> Einige Nutzer erg&auml;nzen ihren Anbieter-EPG mit externen Quellen f&uuml;r bessere Abdeckung bestimmter regionaler Kan&auml;le. Diese erfordern eine manuelle Kanal-zu-EPG-Zuordnung in Ihrer App.</p>
<p><strong>Wie das EPG-Laden funktioniert:</strong></p>
<div class="blog-step"><div class="blog-step-num">1</div><div class="blog-step-body"><h3>Erstmaliger Download</h3><p>Wenn Sie eine EPG-URL hinzuf&uuml;gen, l&auml;dt Ihre App die XML-Datei herunter. Diese Datei kann gro&szlig; sein (50-200 MB), je nachdem wie viele Kan&auml;le und Tage an Daten sie abdeckt.</p></div></div>
<div class="blog-step"><div class="blog-step-num">2</div><div class="blog-step-body"><h3>Analyse und Zuordnung</h3><p>Die App ordnet jeden Kanal in Ihrer Playlist dem entsprechenden EPG-Eintrag anhand von Kanal-IDs zu. Zugeordnete Kan&auml;le zeigen Programminformationen im F&uuml;hrer an.</p></div></div>
<div class="blog-step"><div class="blog-step-num">3</div><div class="blog-step-body"><h3>Automatische Aktualisierung</h3><p>Die meisten Apps aktualisieren EPG-Daten periodisch (alle 12-24 Stunden), um den Programmf&uuml;hrer aktuell zu halten. Sie k&ouml;nnen auch eine manuelle Aktualisierung in den App-Einstellungen ausl&ouml;sen.</p></div></div>
<div class="blog-warn-box"><strong>Wichtig:</strong> EPG-Dateien sind gro&szlig;. Der erstmalige Download kann bei langsameren Verbindungen mehrere Minuten dauern. Schlie&szlig;en Sie die App w&auml;hrend der ersten EPG-Synchronisierung nicht, sonst m&uuml;ssen Sie von vorne beginnen.</div>'
        ],
        [
            'id' => 'setup-epg',
            'heading' => 'EPG in beliebten IPTV-Apps einrichten',
            'body' => '<p>Der EPG-Einrichtungsprozess variiert je nach App. So konfigurieren Sie ihn in den beliebtesten IPTV-Playern:</p>
<p><strong>TiviMate:</strong></p>
<div class="blog-step"><div class="blog-step-num">1</div><div class="blog-step-body"><h3>Xtream Codes-Methode</h3><p>Wenn Sie sich &uuml;ber Xtream Codes verbunden haben, l&auml;dt der EPG automatisch. Gehen Sie zu Einstellungen &gt; EPG und best&auml;tigen Sie, dass die &bdquo;EPG-Quelle&ldquo; auf Ihren Anbieter eingestellt ist. Setzen Sie das Aktualisierungsintervall auf 12 Stunden.</p></div></div>
<div class="blog-step"><div class="blog-step-num">2</div><div class="blog-step-body"><h3>M3U-Methode</h3><p>Gehen Sie zu Einstellungen &gt; Playlists &gt; Ihre Playlist ausw&auml;hlen &gt; EPG. Tippen Sie auf &bdquo;EPG-Quelle hinzuf&uuml;gen&ldquo; und f&uuml;gen Sie die EPG-URL von SecureOnePlan ein. Tippen Sie auf &bdquo;EPG aktualisieren&ldquo;, um den ersten Download auszul&ouml;sen.</p></div></div>
<p><strong>IPTV Smarters Pro:</strong></p>
<ul>
<li>Xtream Codes: EPG l&auml;dt automatisch bei der Anmeldung. Keine zus&auml;tzliche Einrichtung erforderlich.</li>
<li>M3U: Beim Hinzuf&uuml;gen der Playlist gibt es ein Feld f&uuml;r &bdquo;EPG-URL&ldquo;. F&uuml;gen Sie dort Ihre Programmf&uuml;hrer-URL ein. Wenn Sie es bei der Einrichtung &uuml;bersprungen haben, gehen Sie zu Einstellungen &gt; EPG und f&uuml;gen Sie sie hinzu.</li>
</ul>
<p><strong>IBO Player:</strong></p>
<ul>
<li>Der EPG wird &uuml;ber das Web-Aktivierungsportal (iboplayerpro.com) konfiguriert. Geben Sie Ihre EPG-URL im entsprechenden Feld bei der Aktivierung Ihres Ger&auml;ts ein.</li>
</ul>
<p><strong>Kodi (PVR IPTV Simple Client):</strong></p>
<ul>
<li>Gehen Sie zu Add-ons &gt; PVR IPTV Simple Client &gt; Konfigurieren &gt; EPG-Einstellungen. Setzen Sie &bdquo;XMLTV URL&ldquo; auf Ihren EPG-Link und aktivieren Sie &bdquo;EPG-Daten cachen&ldquo;.</li>
</ul>'
        ],
        [
            'id' => 'fix-epg-issues',
            'heading' => 'H&auml;ufige EPG-Probleme beheben',
            'body' => '<p>EPG-Probleme geh&ouml;ren zu den am h&auml;ufigsten gemeldeten IPTV-Problemen. Hier sind L&ouml;sungen f&uuml;r die g&auml;ngigsten:</p>
<p><strong>EPG zeigt &bdquo;Keine Informationen&ldquo; f&uuml;r alle Kan&auml;le:</strong></p>
<ul>
<li>&Uuml;berpr&uuml;fen Sie, ob die EPG-URL korrekt und erreichbar ist (versuchen Sie, sie in einem Browser zu &ouml;ffnen)</li>
<li>Erzwingen Sie eine manuelle EPG-Aktualisierung in Ihren App-Einstellungen</li>
<li>Warten Sie 5-10 Minuten nach dem Hinzuf&uuml;gen der URL &mdash; gro&szlig;e EPG-Dateien brauchen Zeit zum Analysieren</li>
<li>Stellen Sie bei M3U-Nutzung sicher, dass die EPG-URL zu Ihrem Kanallisten-Anbieter passt</li>
</ul>
<p><strong>EPG zeigt falsche Zeiten:</strong></p>
<ul>
<li>&Uuml;berpr&uuml;fen Sie die Zeitzoneneinstellungen Ihres Ger&auml;ts &mdash; diese m&uuml;ssen korrekt eingestellt sein</li>
<li>Suchen Sie in Ihrer IPTV-App nach einer &bdquo;EPG-Zeitversatz&ldquo; oder &bdquo;EPG-Offset&ldquo; Einstellung</li>
<li>Passen Sie den Versatz in 1-Stunden-Schritten an, bis die Zeiten mit Ihrer lokalen Zeit &uuml;bereinstimmen</li>
<li>Aktivieren Sie die automatische Zeitzonenerkennung auf Ihrem Ger&auml;t, falls verf&uuml;gbar</li>
</ul>
<p><strong>EPG funktioniert f&uuml;r einige Kan&auml;le, aber nicht f&uuml;r andere:</strong></p>
<ul>
<li>Dies passiert, wenn Kanal-IDs in der Playlist nicht mit den EPG-Daten &uuml;bereinstimmen</li>
<li>Einige Apps (TiviMate, OTT Navigator) erlauben die manuelle Zuweisung von EPG-Quellen zu einzelnen Kan&auml;len</li>
<li>Kontaktieren Sie den SecureOnePlan-Support mit den fehlenden Kanalnamen zur Untersuchung</li>
</ul>
<p><strong>EPG h&ouml;rt auf zu aktualisieren:</strong></p>
<ul>
<li>App-Cache leeren und einen frischen EPG-Download erzwingen</li>
<li>Pr&uuml;fen Sie, ob das Auto-Update-Intervall eingestellt ist (empfohlen: alle 12 Stunden)</li>
<li>Ger&auml;t neu starten und die App erneut &ouml;ffnen</li>
</ul>
<div class="blog-warn-box"><strong>Wichtig:</strong> Wenn Ihr EPG pl&ouml;tzlich f&uuml;r alle Kan&auml;le nicht mehr funktioniert, ist der EPG-Server m&ouml;glicherweise vor&uuml;bergehend ausgefallen. Warten Sie eine Stunde und versuchen Sie erneut zu aktualisieren, bevor Sie Konfigurations&auml;nderungen vornehmen.</div>'
        ],
        [
            'id' => 'epg-tips',
            'heading' => 'EPG Tipps und Tricks f&uuml;r ein besseres Erlebnis',
            'body' => '<p>Sobald Ihr EPG funktioniert, helfen Ihnen diese Tipps, das Beste daraus zu machen:</p>
<p><strong>Rasteransicht verwenden:</strong> Die meisten IPTV-Apps bieten sowohl eine einfache Kanalliste als auch eine EPG-Rasteransicht. Die Rasteransicht zeigt mehrere Kan&auml;le und Zeitfenster gleichzeitig, was es viel einfacher macht, etwas zum Ansehen zu finden.</p>
<p><strong>EPG-Aktualisierung nachts planen:</strong> Planen Sie EPG-Aktualisierungen f&uuml;r Zeiten, in denen Sie nicht fernsehen. Gro&szlig;e EPG-Updates k&ouml;nnen die App kurzzeitig verlangsamen und die Wiedergabe unterbrechen.</p>
<p><strong>Suche und Filter nutzen:</strong> Apps wie TiviMate erlauben die Suche im EPG nach Programmname. Wenn Sie wissen m&ouml;chten, wann eine bestimmte Sendung oder ein Film l&auml;uft, verwenden Sie die Suchfunktion, anstatt durch das Raster zu scrollen.</p>
<p><strong>Favoritenkan&auml;le erscheinen zuerst:</strong> F&uuml;gen Sie Ihre meistgesehenen Kan&auml;le zu Favoriten hinzu. Im EPG-Raster werden Favoriten normalerweise oben angezeigt, sodass Sie nicht durch Hunderte von Kan&auml;len scrollen m&uuml;ssen.</p>
<p><strong>Catch-up-Indikatoren aktivieren:</strong> Kan&auml;le mit Catch-up-Unterst&uuml;tzung sind im EPG normalerweise mit einem speziellen Symbol gekennzeichnet. Dies zeigt Ihnen, dass Sie zur&uuml;ckgehen und bereits ausgestrahlte Sendungen ansehen k&ouml;nnen &mdash; besonders n&uuml;tzlich f&uuml;r Sport und Live-Events.</p>
<div class="blog-info-box"><strong>Profi-Tipp:</strong> Dr&uuml;cken Sie in TiviMate lange auf ein zuk&uuml;nftiges Programm im EPG, um eine Erinnerung zu setzen. Die App benachrichtigt Sie, wenn das Programm gleich beginnt, damit Sie Ihre Lieblingssendungen nie verpassen.</div>'
        ],
    ],
];
