<?php return [
    'title' => 'IPTV EPG-gids instellen 2026 | Programmagids',
    'h1' => 'IPTV <span>EPG-gids</span> instelhandleiding',
    'description' => 'Leer hoe je de Elektronische Programmagids (EPG) instelt voor IPTV. Configureer TV-gidsdata op TiviMate, Smarters en andere apps. Volledige EPG-handleiding.',
    'keywords' => 'IPTV EPG instellen, Elektronische Programmagids IPTV, EPG gids handleiding, IPTV TV-gids, EPG XML instellen, IPTV programmagids Nederland 2026',
    'toc' => [
        ['what-is-epg', 'Wat is EPG?'],
        ['epg-sources', 'EPG-databronnen'],
        ['setup-epg', 'EPG instellen op populaire apps'],
        ['fix-epg-issues', 'Veelvoorkomende EPG-problemen oplossen'],
        ['epg-tips', 'EPG-tips en trucs'],
    ],
    'sections' => [
        [
            'id' => 'what-is-epg',
            'heading' => 'Wat is EPG en waarom heb je het nodig?',
            'body' => '<p>EPG staat voor Electronic Program Guide. Het is de digitale TV-gids op het scherm die laat zien wat er momenteel wordt afgespeeld, wat er hierna komt en het volledige schema voor elk kanaal. Zonder EPG zie je alleen kanaalnamen &mdash; met EPG krijg je een vertrouwde rasterweergave met programmatitels, beschrijvingen, tijden en genres.</p>
<p>Een correct geconfigureerde EPG transformeert de IPTV-ervaring. In plaats van blindelings door kanalen te zappen, kun je het schema doorbladeren, herinneringen instellen voor aankomende programma\'s en catch-up functies gebruiken om programma\'s te bekijken die al zijn uitgezonden.</p>
<p><strong>Wat EPG-data bevat:</strong></p>
<ul>
<li>Programmatitels en afleveringsnamen</li>
<li>Start- en eindtijden voor elk programma</li>
<li>Korte beschrijvingen en genrecategorie&euml;n</li>
<li>Afleveringsnummers voor serie-inhoud</li>
<li>Programmabeelden en posters (op ondersteunde apps)</li>
</ul>
<div class="blog-info-box"><strong>Tip:</strong> SecureOnePlan-abonnementen bevatten automatisch EPG-data. Wanneer je verbinding maakt via Xtream Codes, wordt de gids zonder extra configuratie geladen. M3U-gebruikers moeten mogelijk de EPG-URL apart toevoegen.</div>'
        ],
        [
            'id' => 'epg-sources',
            'heading' => 'Waar komt EPG-data vandaan?',
            'body' => '<p>EPG-data wordt aan je IPTV-app geleverd via een XML- of XMLTV-bestand dat online wordt gehost. Je IPTV-provider genereert deze data en geeft je een URL om deze in je speler-app te laden.</p>
<p><strong>Provider-EPG (aanbevolen):</strong> Je IPTV-dienst biedt een EPG-URL die overeenkomt met je kanalenlijst. Dit is de meest betrouwbare optie omdat de kanaal-ID\'s vooraf zijn gekoppeld aan de gidsdata. SecureOnePlan verstrekt deze URL in je welkomstmail.</p>
<p><strong>EPG-bronnen van derden:</strong> Sommige gebruikers vullen hun provider-EPG aan met externe bronnen voor betere dekking van specifieke regionale kanalen. Deze vereisen handmatige kanaal-naar-EPG-koppeling in je app.</p>
<p><strong>Hoe EPG-laden werkt:</strong></p>
<div class="blog-step"><div class="blog-step-num">1</div><div class="blog-step-body"><h3>Initi&euml;le download</h3><p>Wanneer je een EPG-URL toevoegt, downloadt je app het XML-bestand. Dit bestand kan groot zijn (50-200MB) afhankelijk van hoeveel kanalen en dagen met data het bevat.</p></div></div>
<div class="blog-step"><div class="blog-step-num">2</div><div class="blog-step-body"><h3>Verwerking en koppeling</h3><p>De app koppelt elk kanaal in je afspeellijst aan de bijbehorende EPG-vermelding met behulp van kanaal-ID\'s. Gekoppelde kanalen tonen programma-informatie in de gids.</p></div></div>
<div class="blog-step"><div class="blog-step-num">3</div><div class="blog-step-body"><h3>Automatisch vernieuwen</h3><p>De meeste apps vernieuwen EPG-data periodiek (elke 12-24 uur) om de gids actueel te houden. Je kunt ook een handmatige vernieuwing activeren in de app-instellingen.</p></div></div>
<div class="blog-warn-box"><strong>Belangrijk:</strong> EPG-bestanden zijn groot. De initi&euml;le download kan enkele minuten duren bij langzamere verbindingen. Sluit de app niet tijdens de eerste EPG-synchronisatie, anders moet je opnieuw beginnen.</div>'
        ],
        [
            'id' => 'setup-epg',
            'heading' => 'Hoe EPG in te stellen op populaire IPTV-apps',
            'body' => '<p>Het EPG-instelproces verschilt per app. Hier is hoe je het configureert op de meest populaire IPTV-spelers:</p>
<p><strong>TiviMate:</strong></p>
<div class="blog-step"><div class="blog-step-num">1</div><div class="blog-step-body"><h3>Xtream Codes-methode</h3><p>Als je verbinding hebt gemaakt via Xtream Codes, wordt EPG automatisch geladen. Ga naar Settings &gt; EPG en bevestig dat &ldquo;EPG Source&rdquo; is ingesteld op je provider. Stel het update-interval in op 12 uur.</p></div></div>
<div class="blog-step"><div class="blog-step-num">2</div><div class="blog-step-body"><h3>M3U-methode</h3><p>Ga naar Settings &gt; Playlists &gt; selecteer je afspeellijst &gt; EPG. Tik op &ldquo;Add EPG Source&rdquo; en plak de EPG-URL van SecureOnePlan. Tik op &ldquo;Update EPG&rdquo; om de eerste download te starten.</p></div></div>
<p><strong>IPTV Smarters Pro:</strong></p>
<ul>
<li>Xtream Codes: EPG wordt automatisch geladen bij het inloggen. Geen extra instelling nodig.</li>
<li>M3U: Bij het toevoegen van de afspeellijst is er een veld voor &ldquo;EPG URL&rdquo;. Plak daar je gids-URL. Als je dit hebt overgeslagen tijdens de installatie, ga naar Settings &gt; EPG en voeg het toe.</li>
</ul>
<p><strong>IBO Player:</strong></p>
<ul>
<li>EPG wordt geconfigureerd via het webactiveringsportaal (iboplayerpro.com). Voer je EPG-URL in het bijbehorende veld in bij het activeren van je apparaat.</li>
</ul>
<p><strong>Kodi (PVR IPTV Simple Client):</strong></p>
<ul>
<li>Ga naar Add-ons &gt; PVR IPTV Simple Client &gt; Configure &gt; EPG Settings. Stel &ldquo;XMLTV URL&rdquo; in op je EPG-link en schakel &ldquo;Cache EPG data&rdquo; in.</li>
</ul>'
        ],
        [
            'id' => 'fix-epg-issues',
            'heading' => 'Veelvoorkomende EPG-problemen oplossen',
            'body' => '<p>EPG-problemen behoren tot de meest gemelde IPTV-problemen. Hier zijn oplossingen voor de meest voorkomende:</p>
<p><strong>EPG toont &ldquo;Geen informatie&rdquo; voor alle kanalen:</strong></p>
<ul>
<li>Controleer of de EPG-URL correct en bereikbaar is (probeer deze te openen in een browser)</li>
<li>Forceer een handmatige EPG-update in je app-instellingen</li>
<li>Wacht 5-10 minuten na het toevoegen van de URL &mdash; grote EPG-bestanden hebben tijd nodig om te verwerken</li>
<li>Als je M3U gebruikt, zorg ervoor dat de EPG-URL overeenkomt met je kanalenlijst-provider</li>
</ul>
<p><strong>EPG toont verkeerde tijden:</strong></p>
<ul>
<li>Controleer de tijdzone-instellingen van je apparaat &mdash; deze moeten correct zijn ingesteld</li>
<li>Zoek in je IPTV-app naar de instelling &ldquo;EPG Timeshift&rdquo; of &ldquo;EPG Offset&rdquo;</li>
<li>Pas de verschuiving aan in stappen van 1 uur totdat de tijden overeenkomen met je lokale tijd</li>
<li>Schakel automatische tijdzonedetectie in op je apparaat als dit beschikbaar is</li>
</ul>
<p><strong>EPG werkt voor sommige kanalen maar niet voor andere:</strong></p>
<ul>
<li>Dit gebeurt wanneer kanaal-ID\'s in de afspeellijst niet overeenkomen met de EPG-data</li>
<li>Sommige apps (TiviMate, OTT Navigator) laten je handmatig EPG-bronnen toewijzen aan individuele kanalen</li>
<li>Neem contact op met de SecureOnePlan-ondersteuning met de namen van de ontbrekende kanalen voor onderzoek</li>
</ul>
<p><strong>EPG stopt met updaten:</strong></p>
<ul>
<li>Wis de app-cache en forceer een nieuwe EPG-download</li>
<li>Controleer of het automatische update-interval is ingesteld (aanbevolen: elke 12 uur)</li>
<li>Herstart je apparaat en open de app opnieuw</li>
</ul>
<div class="blog-warn-box"><strong>Belangrijk:</strong> Als je EPG plotseling stopt met werken voor alle kanalen, kan de EPG-server tijdelijk niet beschikbaar zijn. Wacht een uur en probeer opnieuw te vernieuwen voordat je configuratiewijzigingen aanbrengt.</div>'
        ],
        [
            'id' => 'epg-tips',
            'heading' => 'EPG-tips en trucs voor een betere ervaring',
            'body' => '<p>Zodra je EPG werkt, helpen deze tips je om er het meeste uit te halen:</p>
<p><strong>Gebruik de rasterweergave:</strong> De meeste IPTV-apps bieden zowel een eenvoudige kanalenlijst als een raster-EPG-weergave. De rasterweergave toont meerdere kanalen en tijdslots tegelijk, waardoor het veel gemakkelijker is om iets te vinden om te kijken.</p>
<p><strong>Stel EPG in om \'s nachts te updaten:</strong> Plan EPG-vernieuwingen in tijdens uren dat je niet kijkt. Grote EPG-updates kunnen de app kort vertragen en de weergave onderbreken.</p>
<p><strong>Gebruik zoeken en filteren:</strong> Apps zoals TiviMate laten je zoeken in de EPG op programmanaam. Als je wilt weten wanneer een specifiek programma of een film wordt uitgezonden, gebruik de zoekfunctie in plaats van door het raster te scrollen.</p>
<p><strong>Favoriete kanalen verschijnen bovenaan:</strong> Voeg je meest bekeken kanalen toe aan favorieten. In het EPG-raster worden favorieten meestal bovenaan weergegeven, zodat je niet door honderden kanalen hoeft te scrollen.</p>
<p><strong>Schakel catch-up indicators in:</strong> Kanalen met catch-up ondersteuning worden meestal gemarkeerd met een speciaal pictogram in de EPG. Dit vertelt je dat je terug kunt gaan en programma\'s kunt bekijken die al zijn uitgezonden &mdash; een functie die vooral handig is voor sport en live-evenementen.</p>
<div class="blog-info-box"><strong>Tip:</strong> In TiviMate, houd een toekomstig programma in de EPG ingedrukt om een herinnering in te stellen. De app waarschuwt je wanneer het programma op het punt staat te beginnen, zodat je nooit je favoriete programma\'s mist.</div>'
        ],
    ],
];