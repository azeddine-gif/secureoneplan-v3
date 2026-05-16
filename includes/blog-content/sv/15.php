<?php return [
    'title' => 'IPTV EPG-guide inst&auml;llning 2026 | Programguide',
    'h1' => 'IPTV <span>EPG-guide</span> inst&auml;llningsguide',
    'description' => 'L&auml;r dig st&auml;lla in Electronic Program Guide (EPG) f&ouml;r IPTV. Konfigurera TV-guidedata p&aring; TiviMate, Smarters och andra appar. Komplett EPG-guide.',
    'keywords' => 'IPTV EPG inst&auml;llning, Electronic Program Guide IPTV, EPG guide Sverige, IPTV TV-guide, EPG XML inst&auml;llning, IPTV programguide 2026',
    'toc' => [
        ['what-is-epg', 'Vad &auml;r EPG?'],
        ['epg-sources', 'EPG-datak&auml;llor'],
        ['setup-epg', 'St&auml;ll in EPG p&aring; popul&auml;ra appar'],
        ['fix-epg-issues', '&Aring;tg&auml;rda vanliga EPG-problem'],
        ['epg-tips', 'EPG-tips och tricks'],
    ],
    'sections' => [
        [
            'id' => 'what-is-epg',
            'heading' => 'Vad &auml;r EPG och varf&ouml;r beh&ouml;ver du det?',
            'body' => '<p>EPG st&aring;r f&ouml;r Electronic Program Guide. Det &auml;r den digitala TV-guiden p&aring; sk&auml;rmen som visar vad som spelas just nu, vad som kommer h&auml;rn&auml;st och det fullst&auml;ndiga schemat f&ouml;r varje kanal. Utan EPG ser du bara kanalnamn &mdash; med EPG f&aring;r du en bekant rutn&auml;tslayout som visar programtitlar, beskrivningar, tider och genrer.</p>
<p>En korrekt konfigurerad EPG f&ouml;rvandlar IPTV-upplevelsen. Ist&auml;llet f&ouml;r att byta kanaler blint kan du bl&auml;ddra i schemat, st&auml;lla in p&aring;minnelser f&ouml;r kommande program och anv&auml;nda catch-up-funktioner f&ouml;r att se program som redan har s&auml;nts.</p>
<p><strong>Vad EPG-data inneh&aring;ller:</strong></p>
<ul>
<li>Programtitlar och avsnittnamn</li>
<li>Start- och sluttider f&ouml;r varje program</li>
<li>Korta beskrivningar och genrekategorier</li>
<li>Avsnittnummer f&ouml;r serieinneh&aring;ll</li>
<li>Programbilder och affischer (p&aring; appar som st&ouml;der det)</li>
</ul>
<div class="blog-info-box"><strong>Professionellt tips:</strong> SecureOnePlan-abonnemang inkluderar EPG-data automatiskt. N&auml;r du ansluter via Xtream Codes laddas guiden utan extra konfiguration. M3U-anv&auml;ndare kan beh&ouml;va l&auml;gga till EPG-URL separat.</div>'
        ],
        [
            'id' => 'epg-sources',
            'heading' => 'Var kommer EPG-data ifr&aring;n?',
            'body' => '<p>EPG-data levereras till din IPTV-app genom en XML- eller XMLTV-fil som &auml;r v&auml;rd online. Din IPTV-leverant&ouml;r genererar denna data och ger dig en URL att ladda in i din spelarapp.</p>
<p><strong>Leverant&ouml;rs-EPG (rekommenderas):</strong> Din IPTV-tj&auml;nst tillhandah&aring;ller en EPG-URL som matchar din kanallista. Detta &auml;r det mest p&aring;litliga alternativet eftersom kanal-ID:n &auml;r f&ouml;rmappade till guidedata. SecureOnePlan tillhandah&aring;ller denna URL i ditt v&auml;lkomstmail.</p>
<p><strong>Tredjepartsk&auml;llor f&ouml;r EPG:</strong> Vissa anv&auml;ndare kompletterar sin leverant&ouml;rs-EPG med externa k&auml;llor f&ouml;r b&auml;ttre t&auml;ckning av specifika regionala kanaler. Dessa kr&auml;ver manuell kanal-till-EPG-mappning i din app.</p>
<p><strong>Hur EPG-laddning fungerar:</strong></p>
<div class="blog-step"><div class="blog-step-num">1</div><div class="blog-step-body"><h3>Initial nedladdning</h3><p>N&auml;r du l&auml;gger till en EPG-URL laddar din app ner XML-filen. Denna fil kan vara stor (50-200MB) beroende p&aring; hur m&aring;nga kanaler och dagar med data den t&auml;cker.</p></div></div>
<div class="blog-step"><div class="blog-step-num">2</div><div class="blog-step-body"><h3>Tolkning och mappning</h3><p>Appen matchar varje kanal i din spellista med motsvarande EPG-post med hj&auml;lp av kanal-ID:n. Matchade kanaler visar programinformation i guiden.</p></div></div>
<div class="blog-step"><div class="blog-step-num">3</div><div class="blog-step-body"><h3>Automatisk uppdatering</h3><p>De flesta appar uppdaterar EPG-data periodiskt (var 12-24:e timme) f&ouml;r att h&aring;lla guiden aktuell. Du kan ocks&aring; utl&ouml;sa en manuell uppdatering i appens inst&auml;llningar.</p></div></div>
<div class="blog-warn-box"><strong>Viktigt:</strong> EPG-filer &auml;r stora. Den initiala nedladdningen kan ta flera minuter p&aring; l&aring;ngsammare anslutningar. St&auml;ng inte appen under den f&ouml;rsta EPG-synkroniseringen annars m&aring;ste du b&ouml;rja om.</div>'
        ],
        [
            'id' => 'setup-epg',
            'heading' => 'Hur man st&auml;ller in EPG p&aring; popul&auml;ra IPTV-appar',
            'body' => '<p>EPG-inst&auml;llningsprocessen varierar beroende p&aring; app. H&auml;r &auml;r hur du konfigurerar det p&aring; de mest popul&auml;ra IPTV-spelarna:</p>
<p><strong>TiviMate:</strong></p>
<div class="blog-step"><div class="blog-step-num">1</div><div class="blog-step-body"><h3>Xtream Codes-metoden</h3><p>Om du ansluter via Xtream Codes laddas EPG automatiskt. G&aring; till Settings &gt; EPG och bekr&auml;fta att &rdquo;EPG Source&rdquo; &auml;r inst&auml;llt p&aring; din leverant&ouml;r. St&auml;ll in uppdateringsintervallet till 12 timmar.</p></div></div>
<div class="blog-step"><div class="blog-step-num">2</div><div class="blog-step-body"><h3>M3U-metoden</h3><p>G&aring; till Settings &gt; Playlists &gt; v&auml;lj din spellista &gt; EPG. Tryck p&aring; &rdquo;Add EPG Source&rdquo; och klistra in EPG-URL fr&aring;n SecureOnePlan. Tryck p&aring; &rdquo;Update EPG&rdquo; f&ouml;r att utl&ouml;sa den f&ouml;rsta nedladdningen.</p></div></div>
<p><strong>IPTV Smarters Pro:</strong></p>
<ul>
<li>Xtream Codes: EPG laddas automatiskt vid inloggning. Ingen ytterligare inst&auml;llning beh&ouml;vs.</li>
<li>M3U: N&auml;r du l&auml;gger till spellistan finns ett f&auml;lt f&ouml;r &rdquo;EPG URL&rdquo;. Klistra in din guide-URL d&auml;r. Om du hoppade &ouml;ver det under inst&auml;llningen, g&aring; till Settings &gt; EPG och l&auml;gg till den.</li>
</ul>
<p><strong>IBO Player:</strong></p>
<ul>
<li>EPG konfigureras genom webbaktiveringsportalen (iboplayerpro.com). Ange din EPG-URL i motsvarande f&auml;lt n&auml;r du aktiverar din enhet.</li>
</ul>
<p><strong>Kodi (PVR IPTV Simple Client):</strong></p>
<ul>
<li>G&aring; till Add-ons &gt; PVR IPTV Simple Client &gt; Configure &gt; EPG Settings. St&auml;ll in &rdquo;XMLTV URL&rdquo; till din EPG-l&auml;nk och aktivera &rdquo;Cache EPG data&rdquo;.</li>
</ul>'
        ],
        [
            'id' => 'fix-epg-issues',
            'heading' => '&Aring;tg&auml;rda vanliga EPG-problem',
            'body' => '<p>EPG-problem &auml;r bland de vanligaste rapporterade IPTV-problemen. H&auml;r &auml;r l&ouml;sningar f&ouml;r de mest f&ouml;rekommande:</p>
<p><strong>EPG visar &rdquo;Ingen information&rdquo; f&ouml;r alla kanaler:</strong></p>
<ul>
<li>Verifiera att EPG-URL &auml;r korrekt och &aring;tkomlig (f&ouml;rs&ouml;k &ouml;ppna den i en webbl&auml;sare)</li>
<li>Tvinga en manuell EPG-uppdatering i appens inst&auml;llningar</li>
<li>V&auml;nta 5-10 minuter efter att du lagt till URL &mdash; stora EPG-filer tar tid att tolka</li>
<li>Om du anv&auml;nder M3U, se till att EPG-URL matchar din kanallistas leverant&ouml;r</li>
</ul>
<p><strong>EPG visar felaktiga tider:</strong></p>
<ul>
<li>Kontrollera enhetens tidszonsinst&auml;llningar &mdash; de m&aring;ste vara korrekt inst&auml;llda</li>
<li>I din IPTV-app, leta efter inst&auml;llningen &rdquo;EPG Timeshift&rdquo; eller &rdquo;EPG Offset&rdquo;</li>
<li>Justera f&ouml;rskjutningen i steg om 1 timme tills tiderna st&auml;mmer med din lokala tid</li>
<li>Aktivera automatisk tidszonsdetektering p&aring; din enhet om det &auml;r tillg&auml;ngligt</li>
</ul>
<p><strong>EPG fungerar f&ouml;r vissa kanaler men inte andra:</strong></p>
<ul>
<li>Detta h&auml;nder n&auml;r kanal-ID:n i spellistan inte matchar EPG-datan</li>
<li>Vissa appar (TiviMate, OTT Navigator) l&aring;ter dig manuellt tilldela EPG-k&auml;llor till enskilda kanaler</li>
<li>Kontakta SecureOnePlans support med namnen p&aring; de saknade kanalerna f&ouml;r utredning</li>
</ul>
<p><strong>EPG slutar uppdatera:</strong></p>
<ul>
<li>Rensa appens cache och tvinga en ny EPG-nedladdning</li>
<li>Kontrollera att automatiskt uppdateringsintervall &auml;r inst&auml;llt (rekommenderat: var 12:e timme)</li>
<li>Starta om din enhet och &ouml;ppna appen igen</li>
</ul>
<div class="blog-warn-box"><strong>Viktigt:</strong> Om din EPG pl&ouml;tsligt slutar fungera f&ouml;r alla kanaler kan EPG-servern vara tillf&auml;lligt nere. V&auml;nta en timme och f&ouml;rs&ouml;k uppdatera igen innan du g&ouml;r n&aring;gra konfigurerings&auml;ndringar.</div>'
        ],
        [
            'id' => 'epg-tips',
            'heading' => 'EPG-tips och tricks f&ouml;r en b&auml;ttre upplevelse',
            'body' => '<p>N&auml;r din EPG fungerar hj&auml;lper dessa tips dig att f&aring; ut det mesta av den:</p>
<p><strong>Anv&auml;nd rutn&auml;tsvyn:</strong> De flesta IPTV-appar erbjuder b&aring;de en enkel kanallista och en rutn&auml;ts-EPG-vy. Rutn&auml;tsvyn visar flera kanaler och tidsluckor samtidigt, vilket g&ouml;r det mycket enklare att hitta n&aring;got att titta p&aring;.</p>
<p><strong>St&auml;ll in EPG att uppdatera &ouml;ver natten:</strong> Schemal&auml;gg EPG-uppdateringar under timmar n&auml;r du inte tittar. Stora EPG-uppdateringar kan kortvarigt sakta ner appen och avbryta uppspelning.</p>
<p><strong>Anv&auml;nd s&ouml;k och filter:</strong> Appar som TiviMate l&aring;ter dig s&ouml;ka i EPG efter programnamn. Om du vill hitta n&auml;r ett specifikt program eller en film s&auml;nds, anv&auml;nd s&ouml;kfunktionen ist&auml;llet f&ouml;r att bla igenom rutn&auml;tet.</p>
<p><strong>Favoritkanaler visas f&ouml;rst:</strong> L&auml;gg till dina mest tittade kanaler i favoriter. I EPG-rutn&auml;tet visas favoriter vanligtvis &ouml;verst, s&aring; du beh&ouml;ver inte bla igenom hundratals kanaler.</p>
<p><strong>Aktivera catch-up-indikatorer:</strong> Kanaler med catch-up-st&ouml;d markeras vanligtvis med en speciell ikon i EPG. Detta talar om f&ouml;r dig att du kan g&aring; tillbaka och titta p&aring; program som redan har s&auml;nts &mdash; en funktion som &auml;r s&auml;rskilt anv&auml;ndbar f&ouml;r sport och liveevenemang.</p>
<div class="blog-info-box"><strong>Professionellt tips:</strong> I TiviMate, tryck och h&aring;ll p&aring; ett framtida program i EPG f&ouml;r att st&auml;lla in en p&aring;minnelse. Appen meddelar dig n&auml;r programmet &auml;r p&aring; v&auml;g att b&ouml;rja, s&aring; du missar aldrig dina favoritprogram.</div>'
        ],
    ],
];