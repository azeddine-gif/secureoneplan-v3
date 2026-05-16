<?php
declare(strict_types=1);

require_once __DIR__ . '/../../includes/config.php';
require_once __DIR__ . '/../../includes/geo.php';
require_once __DIR__ . '/../../includes/head.php';
require_once __DIR__ . '/../../includes/header.php';
require_once __DIR__ . '/../../includes/footer.php';
require_once __DIR__ . '/../../includes/pricing.php';
require_once __DIR__ . '/../../includes/whatsapp.php';

$geo = GEO_CONFIG['SE'];
$lang = 'sv';

echo renderHead([
    'title' => 'TiviMate Inställningar Guide Sverige 2026 - Komplett Installation | SecureOnePlan',
    'description' => 'Komplett guide för att installera och konfigurera TiviMate i Sverige 2026. Xtream Codes setup, EPG-konfiguration, inspelning och alternativa appar som Smartone Player och IBO Player Pro.',
    'canonical' => SITE_URL . '/se/blog/tivimate-installning-guide-sverige',
    'lang' => 'sv',
    'keywords' => 'TiviMate Sverige inställningar guide, Smartone Player setup Sverige, Bästa IPTV tjänsten i Sverige 2026, Bästa IPTV Sverige test 2026, Billig IPTV Sverige stabilt, TiviMate Android TV, TiviMate Fire TV Stick, IPTV spelare Sverige',
    'geo' => $geo,
    'page_type' => 'blog',
    'article_title' => 'TiviMate Inställningar Guide Sverige 2026 - Komplett Installation',
    'date_published' => '2026-05-01',
]);

echo renderHeader($geo, 'blog');
$ctaLink = htmlspecialchars(buildWhatsAppLink('Blog Inquiry', 'TiviMate Guide Sverige', 'Sverige'), ENT_QUOTES, 'UTF-8');
?>

    <main>
        <section class="hero" style="padding: 140px 0 40px;">
            <div class="container" style="max-width: 800px;">
                <div style="display:flex; gap:8px; margin-bottom:16px; justify-content:center;">
                    <span style="background: var(--accent); color:#fff; padding:4px 12px; border-radius:20px; font-size:0.75rem; font-weight:600;">GUIDE 2026</span>
                    <span style="background: var(--card-bg); color:var(--text-muted); padding:4px 12px; border-radius:20px; font-size:0.75rem; border:1px solid var(--card-border);">TIVIMATE SVERIGE</span>
                </div>
                <h1 style="font-size: clamp(2rem, 5vw, 3rem);">TiviMate Inställningar Guide: <span>Komplett Installation 2026</span></h1>
                <p class="text-muted" style="margin-top:16px;">Uppdaterad <?= date('Y-m-d') ?> &bull; Lästid: 12 min</p>
            </div>
        </section>

        <article class="container" style="max-width: 800px; padding-bottom: 60px;">

            <div style="background: var(--card-bg); border: 1px solid var(--card-border); border-radius: var(--radius); padding: 24px; margin-bottom: 40px;">
                <h2 style="font-size: 1rem; font-weight: 600; margin-bottom: 12px;">Innehållsförteckning</h2>
                <ol style="color: var(--text-muted); font-size: 0.9rem; padding-left: 20px; display: flex; flex-direction: column; gap: 6px;">
                    <li><a href="#vad-ar-tivimate" style="color: var(--accent); text-decoration: none;">Vad är TiviMate och varför är det bäst?</a></li>
                    <li><a href="#ladda-ner" style="color: var(--accent); text-decoration: none;">Ladda ner och installera TiviMate</a></li>
                    <li><a href="#xtream-codes" style="color: var(--accent); text-decoration: none;">Konfigurera Xtream Codes-anslutning</a></li>
                    <li><a href="#epg" style="color: var(--accent); text-decoration: none;">EPG-konfiguration</a></li>
                    <li><a href="#favoriter" style="color: var(--accent); text-decoration: none;">Favoritkanaler och grupper</a></li>
                    <li><a href="#inspelning" style="color: var(--accent); text-decoration: none;">Inspelningsfunktionalitet</a></li>
                    <li><a href="#smartone" style="color: var(--accent); text-decoration: none;">Smartone Player som alternativ</a></li>
                    <li><a href="#ibo-player" style="color: var(--accent); text-decoration: none;">IBO Player Pro som alternativ</a></li>
                    <li><a href="#svenska-kanaler" style="color: var(--accent); text-decoration: none;">Svenska kanaler tillgängliga</a></li>
                    <li><a href="#felsökning" style="color: var(--accent); text-decoration: none;">Felsökning av vanliga problem</a></li>
                    <li><a href="#varfor-secureoneplan" style="color: var(--accent); text-decoration: none;">Varför välja SecureOnePlan</a></li>
                    <li><a href="#faq" style="color: var(--accent); text-decoration: none;">Vanliga frågor</a></li>
                </ol>
            </div>

            <!-- Introduction -->
            <section style="margin-bottom: 48px;">
                <p style="color: var(--text-muted); line-height: 1.8; margin-bottom: 16px;">
                    Letar du efter den bästa guiden för att installera och konfigurera <strong>TiviMate</strong> i Sverige? Du har kommit rätt. TiviMate är utan tvekan den mest populära och kraftfulla IPTV-spelaren för Android TV och Fire TV Stick, och i kombination med en premiumtjänst som <strong>SecureOnePlan</strong> får du tillgång till över <strong>40 000 livekanaler</strong>, <strong>55 000+ filmer och serier</strong> och alla dina favoritkanaler i fantastisk <strong>4K Ultra HD</strong>-kvalitet.
                </p>
                <p style="color: var(--text-muted); line-height: 1.8; margin-bottom: 16px;">
                    Denna kompletta guide tar dig genom varje steg i installationsprocessen, från nedladdning till avancerad konfiguration. Vi täcker också alternativa IPTV-spelare som <strong>Smartone Player</strong> och <strong>IBO Player Pro</strong> för dig som söker andra alternativ.
                </p>
                <p style="color: var(--text-muted); line-height: 1.8;">
                    Oavsett om du är nybörjare eller erfaren användare kommer denna guide att hjälpa dig att få ut det mesta av din IPTV-upplevelse i Sverige.
                </p>
            </section>

            <!-- What is TiviMate -->
            <section id="vad-ar-tivimate" style="margin-bottom: 48px;">
                <h2 style="font-size: 1.5rem; font-weight: 700; margin-bottom: 16px;">Vad är TiviMate och varför är det den bästa IPTV-spelaren?</h2>
                <p style="color: var(--text-muted); line-height: 1.8; margin-bottom: 16px;">
                    <strong>TiviMate</strong> är en avancerad IPTV-spelarapplikation som förvandlar din Android TV-enhet eller Fire TV Stick till en komplett TV-upplevelse. Till skillnad från andra IPTV-spelare erbjuder TiviMate ett modernt gränssnitt som liknar traditionella kabel-TV-guider, vilket gör det intuitivt och lättanvänt.
                </p>

                <div class="features-grid" style="padding: 16px 0;">
                    <div class="feature-card">
                        <h3 class="text-accent">Modernt Gränssnitt</h3>
                        <p class="text-muted">TiviMate har ett elegant och responsivt gränssnitt som är optimerat för TV-skärmar. Navigera snabbt mellan kanaler med fjärrkontroll eller mus.</p>
                    </div>
                    <div class="feature-card">
                        <h3 class="text-accent">Inbyggd EPG</h3>
                        <p class="text-muted">Fullständig elektronisk programguide med programöversikt för förflutna, nuvarande och kommande program. Se vad som sänds nu och planera ditt tittande.</p>
                    </div>
                    <div class="feature-card">
                        <h3 class="text-accent">Inspelning</h3>
                        <p class="text-muted">Spela in liveprogram till extern USB-lagring. Schemalägg inspelningar i förväg eller spela in direkt med ett knapptryck.</p>
                    </div>
                    <div class="feature-card">
                        <h3 class="text-accent">Flera Spellistor</h3>
                        <p class="text-muted">Hantera flera IPTV-leverantörer i samma app. Byt enkelt mellan olika prenumerationer och spellistor.</p>
                    </div>
                </div>

                <p style="color: var(--text-muted); line-height: 1.8; margin-top: 16px;">
                    TiviMate finns i en gratisversion med grundläggande funktioner och en premiumversion som låser upp alla avancerade funktioner som inspelning, catch-up TV, och multi-spellista-hantering. För den bästa IPTV-upplevelsen i Sverige rekommenderar vi TiviMate Premium tillsammans med SecureOnePlan.
                </p>
            </section>

            <!-- Download and Install -->
            <section id="ladda-ner" style="margin-bottom: 48px;">
                <h2 style="font-size: 1.5rem; font-weight: 700; margin-bottom: 16px;">Ladda ner och installera TiviMate</h2>
                <p style="color: var(--text-muted); line-height: 1.8; margin-bottom: 16px;">
                    Installationsprocessen varierar beroende på din enhet. Här täcker vi de vanligaste metoderna för svenska användare.
                </p>

                <h3 style="font-size: 1.2rem; font-weight: 600; margin-bottom: 12px;">Installation på Android TV</h3>
                <?php
                $androidSteps = [
                    ['title' => 'Öppna Google Play Store', 'desc' => 'Navigera till Google Play Store på din Android TV-enhet. TiviMate finns tillgänglig direkt i butiken.'],
                    ['title' => 'Sök efter TiviMate', 'desc' => 'Använd sökfunktionen och skriv "TiviMate". Välj appen "TiviMate IPTV Player" av Ar Mobile Dev.'],
                    ['title' => 'Installera appen', 'desc' => 'Klicka på "Installera" och vänta på att nedladdningen slutförs. Appen är gratis att ladda ner.'],
                    ['title' => 'Starta TiviMate', 'desc' => 'Öppna appen från din applista. Vid första starten kommer du att guidas genom grundkonfigurationen.'],
                ];
                foreach ($androidSteps as $i => $step):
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

                <h3 style="font-size: 1.2rem; font-weight: 600; margin-bottom: 12px; margin-top: 32px;">Installation på Fire TV Stick</h3>
                <?php
                $fireSteps = [
                    ['title' => 'Aktivera okända källor', 'desc' => 'Gå till Inställningar > Min Fire TV > Utvecklaralternativ > Installera okända appar. Aktivera för Downloader-appen.'],
                    ['title' => 'Installera Downloader', 'desc' => 'Sök efter "Downloader" i Amazon Appstore och installera den gratis appen av AFTVnews.'],
                    ['title' => 'Ladda ner TiviMate', 'desc' => 'Öppna Downloader och ange nedladdningslänken för TiviMate APK. Kontakta SecureOnePlan på WhatsApp för den senaste länken.'],
                    ['title' => 'Installera APK', 'desc' => 'Klicka på "Installera" när nedladdningen är klar. Radera sedan APK-filen för att spara lagringsutrymme.'],
                ];
                foreach ($fireSteps as $i => $step):
                    $num = $i + 1;
                ?>
                <div style="display: flex; gap: 16px; margin-bottom: 24px; align-items: flex-start;">
                    <div style="min-width: 40px; height: 40px; background: var(--card-bg); border: 2px solid var(--accent); border-radius: 50%; display: flex; align-items: center; justify-content: center; font-weight: 700; font-size: 1.1rem; color: var(--accent);"><?= $num ?></div>
                    <div>
                        <h3 style="font-weight: 600; margin-bottom: 4px;"><?= htmlspecialchars($step['title'], ENT_QUOTES, 'UTF-8') ?></h3>
                        <p style="color: var(--text-muted); font-size: 0.9rem;"><?= htmlspecialchars($step['desc'], ENT_QUOTES, 'UTF-8') ?></p>
                    </div>
                </div>
                <?php endforeach; ?>
            </section>

            <!-- Xtream Codes Setup -->
            <section id="xtream-codes" style="margin-bottom: 48px;">
                <h2 style="font-size: 1.5rem; font-weight: 700; margin-bottom: 16px;">Konfigurera Xtream Codes-anslutning</h2>
                <p style="color: var(--text-muted); line-height: 1.8; margin-bottom: 16px;">
                    <strong>Xtream Codes</strong> är det rekommenderade formatet för att ansluta TiviMate till SecureOnePlan. Det ger bättre prestanda, automatisk EPG-laddning och stöd för catch-up TV jämfört med M3U-spellistor.
                </p>

                <div style="background: var(--card-bg); border: 1px solid var(--card-border); border-radius: var(--radius); padding: 24px; margin-bottom: 16px;">
                    <h3 style="font-size: 1.1rem; font-weight: 600; margin-bottom: 16px;">Steg-för-steg-konfiguration</h3>
                    <ol style="color: var(--text-muted); font-size: 0.9rem; line-height: 2.2; padding-left: 20px;">
                        <li>Öppna TiviMate och klicka på <strong>"Lägg till spellista"</strong></li>
                        <li>Välj <strong>"Xtream Codes"</strong> som spellistetyp</li>
                        <li>Ange <strong>Server-URL</strong> som du fick från SecureOnePlan (t.ex. http://server.secureoneplan.com)</li>
                        <li>Ange <strong>Port</strong> (vanligtvis angiven i dina uppgifter)</li>
                        <li>Ange ditt <strong>Användarnamn</strong> som tilldelats av SecureOnePlan</li>
                        <li>Ange ditt <strong>Lösenord</strong> som tilldelats av SecureOnePlan</li>
                        <li>Klicka på <strong>"Nästa"</strong> och vänta medan TiviMate laddar din kanallista</li>
                        <li>Kanallistan med 40 000+ kanaler kommer att visas sorterade efter kategori och land</li>
                    </ol>
                </div>

                <div style="background: linear-gradient(135deg, rgba(255,165,0,0.1), rgba(255,165,0,0.05)); border: 1px solid rgba(255,165,0,0.3); border-radius: var(--radius); padding: 20px;">
                    <p style="color: var(--text-muted); font-size: 0.9rem; line-height: 1.6;">
                        <strong style="color: var(--accent);">Tips:</strong> Om du inte har dina Xtream Codes-uppgifter ännu, kontakta SecureOnePlan via WhatsApp. Du får dina inloggningsuppgifter inom minuter efter att du prenumererar. Vi erbjuder även en <strong>gratis 24-timmars testperiod</strong> så att du kan prova tjänsten innan du bestämmer dig.
                    </p>
                </div>
            </section>

            <!-- EPG Configuration -->
            <section id="epg" style="margin-bottom: 48px;">
                <h2 style="font-size: 1.5rem; font-weight: 700; margin-bottom: 16px;">EPG-konfiguration (Elektronisk Programguide)</h2>
                <p style="color: var(--text-muted); line-height: 1.8; margin-bottom: 16px;">
                    En av TiviMates största styrkor är dess kraftfulla <strong>EPG-system</strong> (Electronic Program Guide). Med korrekt konfigurerad EPG kan du se vad som sänds just nu, vad som kommer härnäst, och bläddra i programtablåer för kommande dagar.
                </p>

                <h3 style="font-size: 1.1rem; font-weight: 600; margin-bottom: 12px;">Automatisk EPG-konfiguration</h3>
                <p style="color: var(--text-muted); line-height: 1.8; margin-bottom: 16px;">
                    När du ansluter via Xtream Codes laddar TiviMate automatiskt EPG-data från SecureOnePlan. Inga ytterligare steg krävs vanligtvis. Men om du behöver manuellt konfigurera EPG, följ dessa steg:
                </p>

                <div style="background: var(--card-bg); border: 1px solid var(--card-border); border-radius: var(--radius); padding: 24px; margin-bottom: 16px;">
                    <ol style="color: var(--text-muted); font-size: 0.9rem; line-height: 2.2; padding-left: 20px;">
                        <li>Gå till <strong>Inställningar</strong> i TiviMate (kugghjulsikonen)</li>
                        <li>Välj <strong>"EPG"</strong> i inställningsmenyn</li>
                        <li>Kontrollera att EPG-källan är korrekt inställd (auto-detekterad med Xtream Codes)</li>
                        <li>Ställ in <strong>Auto-uppdatering</strong> till var 12:e eller 24:e timme</li>
                        <li>Klicka på <strong>"Uppdatera EPG"</strong> för att ladda programdata direkt</li>
                        <li>Gå tillbaka till kanalvyn och verifiera att programinformation visas</li>
                    </ol>
                </div>

                <h3 style="font-size: 1.1rem; font-weight: 600; margin-bottom: 12px; margin-top: 24px;">EPG-vyer i TiviMate</h3>
                <div class="features-grid" style="padding: 16px 0;">
                    <div class="feature-card">
                        <h3 class="text-accent">Rutnätsvy</h3>
                        <p class="text-muted">Klassisk TV-guide i rutnätsformat. Se kanaler vertikalt och tid horisontellt. Navigera enkelt med fjärrkontrollen.</p>
                    </div>
                    <div class="feature-card">
                        <h3 class="text-accent">Kanalvy</h3>
                        <p class="text-muted">Se programinformation för en specifik kanal. Bläddra fram och tillbaka i tid för att se vad som sänds och vad som kommer.</p>
                    </div>
                    <div class="feature-card">
                        <h3 class="text-accent">Tidslinjevy</h3>
                        <p class="text-muted">Visuell tidslinje som visar pågående program på alla favoritkanaler. Perfekt för att snabbt hitta något att titta på.</p>
                    </div>
                    <div class="feature-card">
                        <h3 class="text-accent">Sökfunktion</h3>
                        <p class="text-muted">Sök efter specifika program, filmer eller sportevnemang i EPG:n. Hitta exakt vad du letar efter direkt.</p>
                    </div>
                </div>
            </section>

            <!-- Favorites -->
            <section id="favoriter" style="margin-bottom: 48px;">
                <h2 style="font-size: 1.5rem; font-weight: 700; margin-bottom: 16px;">Favoritkanaler och grupper</h2>
                <p style="color: var(--text-muted); line-height: 1.8; margin-bottom: 16px;">
                    Med över 40 000 kanaler tillgängliga genom SecureOnePlan är det viktigt att organisera dina favoritkanaler för snabb åtkomst. TiviMate erbjuder ett kraftfullt favoritsystem som gör det enkelt att hitta dina mest tittade kanaler.
                </p>

                <div style="background: var(--card-bg); border: 1px solid var(--card-border); border-radius: var(--radius); padding: 24px; margin-bottom: 16px;">
                    <h3 style="font-size: 1.1rem; font-weight: 600; margin-bottom: 12px;">Så här skapar du favoritgrupper</h3>
                    <ol style="color: var(--text-muted); font-size: 0.9rem; line-height: 2; padding-left: 20px;">
                        <li>Navigera till en kanal du vill lägga till som favorit</li>
                        <li>Tryck länge på <strong>OK-knappen</strong> på fjärrkontrollen</li>
                        <li>Välj <strong>"Lägg till i favoriter"</strong> från popup-menyn</li>
                        <li>Välj en befintlig grupp eller skapa en ny (t.ex. "Svenska kanaler", "Sport", "Film")</li>
                        <li>Kanalen visas nu i din favoritgrupp för snabb åtkomst</li>
                    </ol>
                </div>

                <p style="color: var(--text-muted); line-height: 1.8;">
                    Du kan skapa obegränsat antal favoritgrupper och organisera dina kanaler precis som du vill. Populära grupper bland svenska användare inkluderar "Svenska kanaler", "Sportkanaler", "Nyheter", "Barnkanaler" och "Filmkanaler". TiviMate Premium låter dig även ändra ordningen på kanaler inom varje grupp.
                </p>
            </section>

            <!-- Recording -->
            <section id="inspelning" style="margin-bottom: 48px;">
                <h2 style="font-size: 1.5rem; font-weight: 700; margin-bottom: 16px;">Inspelningsfunktionalitet</h2>
                <p style="color: var(--text-muted); line-height: 1.8; margin-bottom: 16px;">
                    TiviMate Premium erbjuder en kraftfull inspelningsfunktion som låter dig spela in liveprogram och titta på dem senare. Detta är perfekt för när du inte kan titta på en match eller ett program i realtid.
                </p>

                <div style="background: var(--card-bg); border: 1px solid var(--card-border); border-radius: var(--radius); padding: 24px; margin-bottom: 16px;">
                    <h3 style="font-size: 1.1rem; font-weight: 600; margin-bottom: 12px;">Inspelningsinställningar</h3>
                    <ul style="color: var(--text-muted); font-size: 0.9rem; line-height: 2; padding-left: 20px;">
                        <li><strong>Direkt inspelning:</strong> Tryck på inspelningsknappen under pågående sändning för att börja spela in omedelbart</li>
                        <li><strong>Schemalagd inspelning:</strong> Välj ett program i EPG:n och schemalägg inspelning i förväg</li>
                        <li><strong>Seriesinspelning:</strong> Ställ in automatisk inspelning av alla avsnitt av en serie</li>
                        <li><strong>Lagring:</strong> Inspelningar sparas på extern USB-lagring (rekommenderat) eller intern lagring</li>
                        <li><strong>Lagringsformat:</strong> TS-format som kan spelas upp i de flesta mediaspelare</li>
                    </ul>
                </div>

                <div style="background: linear-gradient(135deg, rgba(255,165,0,0.1), rgba(255,165,0,0.05)); border: 1px solid rgba(255,165,0,0.3); border-radius: var(--radius); padding: 20px;">
                    <p style="color: var(--text-muted); font-size: 0.9rem; line-height: 1.6;">
                        <strong style="color: var(--accent);">Tips:</strong> Anslut en extern USB-hårddisk eller USB-minne till din Fire TV Stick eller Android TV-enhet för att ha tillräckligt med lagringsutrymme för inspelningar. En timmes HD-inspelning tar ungefär 3-5 GB lagringsutrymme.
                    </p>
                </div>
            </section>

            <!-- Smartone Player -->
            <section id="smartone" style="margin-bottom: 48px;">
                <h2 style="font-size: 1.5rem; font-weight: 700; margin-bottom: 16px;">Smartone Player som alternativ</h2>
                <p style="color: var(--text-muted); line-height: 1.8; margin-bottom: 16px;">
                    <strong>Smartone IPTV Player</strong> är ett utmärkt alternativ till TiviMate, särskilt om du söker en app som är specifikt optimerad för <strong>4K-streaming</strong>. Smartone Player har snabbt blivit en av de mest populära IPTV-spelarna i Sverige tack vare sitt moderna gränssnitt och premiumfunktioner.
                </p>

                <div style="background: var(--card-bg); border: 1px solid var(--card-border); border-radius: var(--radius); padding: 24px; margin-bottom: 16px;">
                    <h3 style="font-size: 1.1rem; font-weight: 600; margin-bottom: 12px;">Smartone Player - Installation och Setup</h3>
                    <ol style="color: var(--text-muted); font-size: 0.9rem; line-height: 2; padding-left: 20px;">
                        <li>Ladda ner Smartone Player via Downloader-appen eller Google Play Store</li>
                        <li>Öppna appen och notera <strong>Enhets-MAC</strong> och <strong>Enhetsnyckel</strong></li>
                        <li>Skicka dessa uppgifter till SecureOnePlan via WhatsApp</li>
                        <li>Vårt team aktiverar din enhet inom minuter</li>
                        <li>Starta om Smartone Player och njut av alla kanaler</li>
                    </ol>
                </div>

                <h3 style="font-size: 1.1rem; font-weight: 600; margin-bottom: 12px;">Smartone Player vs TiviMate</h3>
                <div style="background: var(--card-bg); border: 1px solid var(--card-border); border-radius: var(--radius); padding: 24px;">
                    <ul style="color: var(--text-muted); font-size: 0.9rem; line-height: 2; padding-left: 20px;">
                        <li><strong>4K-optimering:</strong> Smartone är byggt från grunden för 4K med hårdvaruacceleration</li>
                        <li><strong>Multi-skärm:</strong> Titta på två kanaler samtidigt i bild-i-bild-läge</li>
                        <li><strong>Föräldrakontroll:</strong> PIN-skyddade innehållskategorier för att skydda barn</li>
                        <li><strong>Automatisk uppdatering:</strong> Appen uppdaterar sig själv automatiskt</li>
                        <li><strong>Enklare setup:</strong> Enhetsbaserad aktivering kräver ingen manuell serverkonfiguration</li>
                    </ul>
                </div>
            </section>

            <!-- IBO Player Pro -->
            <section id="ibo-player" style="margin-bottom: 48px;">
                <h2 style="font-size: 1.5rem; font-weight: 700; margin-bottom: 16px;">IBO Player Pro som alternativ</h2>
                <p style="color: var(--text-muted); line-height: 1.8; margin-bottom: 16px;">
                    <strong>IBO Player Pro</strong> är det perfekta valet för användare som vill ha ett rent, enkelt gränssnitt utan komplicerade inställningar. Appen är särskilt populär bland Samsung Smart TV- och LG-användare i Sverige.
                </p>

                <div style="background: var(--card-bg); border: 1px solid var(--card-border); border-radius: var(--radius); padding: 24px; margin-bottom: 16px;">
                    <h3 style="font-size: 1.1rem; font-weight: 600; margin-bottom: 12px;">Varför välja IBO Player Pro?</h3>
                    <ul style="color: var(--text-muted); font-size: 0.9rem; line-height: 2; padding-left: 20px;">
                        <li><strong>Enkel aktivering:</strong> Enhetsbaserat system — inga komplicerade server-URL:er eller lösenord</li>
                        <li><strong>Stöd för Smart TV:</strong> Fungerar direkt på Samsung och LG Smart TV utan extra enheter</li>
                        <li><strong>Intuitiv design:</strong> Perfekt för nybörjare och äldre användare som vill ha enkelhet</li>
                        <li><strong>Automatisk kanalsortering:</strong> Kanaler sorteras automatiskt efter kategori och land</li>
                        <li><strong>VOD-stöd:</strong> Komplett stöd för filmer och serier direkt i appen</li>
                        <li><strong>EPG inbyggd:</strong> Programguide ingår utan behov av extra konfiguration</li>
                    </ul>
                </div>

                <p style="color: var(--text-muted); line-height: 1.8;">
                    För att komma igång med IBO Player Pro, ladda ner appen, skicka ditt enhets-ID till SecureOnePlan på WhatsApp, och du är redo att streama inom minuter. Vårt supportteam hanterar aktiveringen åt dig helt gratis.
                </p>
            </section>

            <!-- Swedish Channels -->
            <section id="svenska-kanaler" style="margin-bottom: 48px;">
                <h2 style="font-size: 1.5rem; font-weight: 700; margin-bottom: 16px;">Svenska kanaler tillgängliga via SecureOnePlan</h2>
                <p style="color: var(--text-muted); line-height: 1.8; margin-bottom: 24px;">
                    En av de stora fördelarna med SecureOnePlan för svenska användare är det omfattande utbudet av <strong>svenska och nordiska kanaler</strong>. Här är ett urval av vad som ingår:
                </p>

                <?php
                $channelGroups = [
                    ['name' => 'SVT (Sveriges Television)', 'channels' => 'SVT1, SVT2, SVT24, SVT Barn, SVT Kunskapskanalen, SVT Play-kanaler'],
                    ['name' => 'TV4-gruppen', 'channels' => 'TV4, TV4 Fakta, TV4 Film, Sjuan, TV12, TV4 Sport'],
                    ['name' => 'C More / Canal+', 'channels' => 'C More First, C More Hits, C More Series, C More Stars, C More Live, C More Sport, C More Hockey, C More Fotboll'],
                    ['name' => 'Viaplay / Viasat', 'channels' => 'Viaplay Sports 1, Viaplay Sports 2, Viaplay Xtra, TV3, TV6, TV8, TV10'],
                    ['name' => 'Sport', 'channels' => 'Eurosport 1, Eurosport 2, Discovery+, Kanal 5 Sport, Fox Sports, ESPN'],
                    ['name' => 'Nordiska kanaler', 'channels' => 'NRK (Norge), DR (Danmark), YLE (Finland), RUV (Island), alla nordiska sportkanaler'],
                ];
                foreach ($channelGroups as $group):
                ?>
                <div style="background: var(--card-bg); border: 1px solid var(--card-border); border-radius: var(--radius); padding: 24px; margin-bottom: 16px;">
                    <h3 style="font-size: 1.1rem; font-weight: 600; margin-bottom: 8px;"><?= htmlspecialchars($group['name'], ENT_QUOTES, 'UTF-8') ?></h3>
                    <p style="color: var(--text-muted); font-size: 0.9rem;"><?= htmlspecialchars($group['channels'], ENT_QUOTES, 'UTF-8') ?></p>
                </div>
                <?php endforeach; ?>

                <p style="color: var(--text-muted); line-height: 1.8; margin-top: 16px;">
                    Utöver svenska och nordiska kanaler inkluderar SecureOnePlan även tusentals internationella kanaler från USA, Storbritannien, Tyskland, Frankrike, Spanien, Arabvärlden och fler — totalt över <strong>40 000 kanaler</strong> från 100+ länder.
                </p>
            </section>

            <!-- Troubleshooting -->
            <section id="felsökning" style="margin-bottom: 48px;">
                <h2 style="font-size: 1.5rem; font-weight: 700; margin-bottom: 16px;">Felsökning av vanliga problem</h2>
                <p style="color: var(--text-muted); line-height: 1.8; margin-bottom: 24px;">
                    Här hittar du lösningar på de vanligaste problemen som svenska användare stöter på med TiviMate och andra IPTV-spelare.
                </p>

                <div style="background: var(--card-bg); border: 1px solid var(--card-border); border-radius: var(--radius); padding: 24px; margin-bottom: 16px;">
                    <h3 style="font-size: 1.1rem; font-weight: 600; margin-bottom: 12px; color: var(--accent);">Kanaler laddar inte</h3>
                    <ul style="color: var(--text-muted); font-size: 0.9rem; line-height: 1.8; padding-left: 20px;">
                        <li>Kontrollera att dina Xtream Codes-uppgifter är korrekt inmatade</li>
                        <li>Verifiera att din internetanslutning fungerar (minst 10 Mbps rekommenderas)</li>
                        <li>Testa att ladda om spellistan (Inställningar > Spellistor > Uppdatera)</li>
                        <li>Kontrollera att din prenumeration är aktiv genom att kontakta SecureOnePlan</li>
                    </ul>
                </div>

                <div style="background: var(--card-bg); border: 1px solid var(--card-border); border-radius: var(--radius); padding: 24px; margin-bottom: 16px;">
                    <h3 style="font-size: 1.1rem; font-weight: 600; margin-bottom: 12px; color: var(--accent);">Buffring och hackig bild</h3>
                    <ul style="color: var(--text-muted); font-size: 0.9rem; line-height: 1.8; padding-left: 20px;">
                        <li>Byt till 5GHz Wi-Fi eller använd en trådbunden Ethernet-adapter</li>
                        <li>Starta om din router och streamingenhet</li>
                        <li>Rensa appens cache (Inställningar > Appar > TiviMate > Rensa cache)</li>
                        <li>Öka buffertstorleken i TiviMate:s spelarinställningar</li>
                        <li>Byt videospelare till "ExoPlayer" i inställningarna</li>
                    </ul>
                </div>

                <div style="background: var(--card-bg); border: 1px solid var(--card-border); border-radius: var(--radius); padding: 24px;">
                    <h3 style="font-size: 1.1rem; font-weight: 600; margin-bottom: 12px; color: var(--accent);">EPG visar inte programinformation</h3>
                    <ul style="color: var(--text-muted); font-size: 0.9rem; line-height: 1.8; padding-left: 20px;">
                        <li>Tvinga en EPG-uppdatering via Inställningar > EPG > Uppdatera EPG</li>
                        <li>Kontrollera att EPG-källan är korrekt konfigurerad</li>
                        <li>Ställ in automatisk EPG-uppdatering var 12:e timme</li>
                        <li>Rensa appens data och konfigurera om anslutningen om problemet kvarstår</li>
                    </ul>
                </div>
            </section>

            <!-- Why SecureOnePlan -->
            <section id="varfor-secureoneplan" style="margin-bottom: 48px;">
                <h2 style="font-size: 1.5rem; font-weight: 700; margin-bottom: 16px;">Varför välja SecureOnePlan i Sverige</h2>
                <p style="color: var(--text-muted); line-height: 1.8; margin-bottom: 16px;">
                    <strong>SecureOnePlan</strong> är den ledande IPTV-leverantören för svenska användare. Oavsett om du använder TiviMate, Smartone Player eller IBO Player Pro, garanterar vi den bästa möjliga IPTV-upplevelsen.
                </p>

                <div class="features-grid" style="padding: 16px 0;">
                    <div class="feature-card">
                        <h3 class="text-accent">40 000+ Kanaler</h3>
                        <p class="text-muted">Alla svenska kanaler (SVT, TV4, C More, Viaplay) plus internationella kanaler från 100+ länder. Allt i en prenumeration.</p>
                    </div>
                    <div class="feature-card">
                        <h3 class="text-accent">4K Ultra HD</h3>
                        <p class="text-muted">Kristallklar bildkvalitet med anti-freeze-teknik. Ingen buffring, inga avbrott, oavsett tid på dygnet.</p>
                    </div>
                    <div class="feature-card">
                        <h3 class="text-accent">24/7 Support</h3>
                        <p class="text-muted">Gratis installationshjälp och felsökning via WhatsApp. Vi hjälper dig att konfigurera TiviMate eller valfri IPTV-app.</p>
                    </div>
                    <div class="feature-card">
                        <h3 class="text-accent">Från 109 kr/mån</h3>
                        <p class="text-muted">Oslagbara priser jämfört med Telia, Comhem, C More och Viaplay. Spara tusentals kronor per år.</p>
                    </div>
                </div>

                <div style="text-align: center; margin-top: 24px;">
                    <a href="<?= $ctaLink ?>" class="hero-cta" target="_blank" rel="noopener noreferrer" style="display:inline-flex;">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z"/></svg>
                        Gratis 24h Testperiod - Kontakta Oss
                    </a>
                </div>
            </section>

            <!-- Pricing -->
            <section style="margin-bottom: 48px;">
                <h2 style="font-size: 1.5rem; font-weight: 700; margin-bottom: 16px;">SecureOnePlan Priser Sverige 2026</h2>
                <?= renderPricingGrid($geo) ?>
            </section>

            <!-- FAQ -->
            <section id="faq" style="margin-bottom: 48px;">
                <h2 style="font-size: 1.5rem; font-weight: 700; margin-bottom: 24px;">Vanliga frågor</h2>

                <?php
                $faqs = [
                    ['q' => 'Är TiviMate gratis att använda?', 'a' => 'TiviMate finns i en gratisversion med grundläggande funktioner och en premiumversion (TiviMate Premium) som låser upp avancerade funktioner som inspelning, catch-up TV, och stöd för flera spellistor. Gratisversionen räcker för de flesta användare som bara vill titta på kanaler.'],
                    ['q' => 'Vilken IPTV-app är bäst för Sverige?', 'a' => 'TiviMate är den mest rekommenderade IPTV-appen för Android TV och Fire TV Stick tack vare sitt moderna gränssnitt och kraftfulla funktioner. Smartone Player är ett utmärkt alternativ för 4K-optimering, och IBO Player Pro är perfekt för Samsung och LG Smart TV-användare.'],
                    ['q' => 'Hur får jag mina Xtream Codes-uppgifter?', 'a' => 'När du prenumererar på SecureOnePlan får du dina Xtream Codes-uppgifter (server-URL, användarnamn och lösenord) via WhatsApp inom minuter. Kontakta oss för att komma igång eller för att begära en gratis 24-timmars testperiod.'],
                    ['q' => 'Kan jag titta på svenska kanaler som SVT och TV4?', 'a' => 'Ja, SecureOnePlan inkluderar alla stora svenska kanaler inklusive SVT1, SVT2, TV4, C More, Viaplay, TV3, Kanal 5 och många fler. Totalt har vi hundratals svenska och nordiska kanaler tillgängliga.'],
                    ['q' => 'Fungerar TiviMate på Samsung Smart TV?', 'a' => 'TiviMate är primärt designad för Android TV och Fire TV. För Samsung Smart TV rekommenderar vi istället IBO Player Pro eller Smartone Player, som båda fungerar utmärkt med SecureOnePlan och finns tillgängliga direkt i Samsung App Store.'],
                    ['q' => 'Hur löser jag buffringsproblem i TiviMate?', 'a' => 'Buffring beror vanligtvis på nätverksproblem. Prova att byta till 5GHz Wi-Fi, använda en Ethernet-adapter, starta om routern, rensa appens cache, och öka buffertinställningarna i TiviMate. Du kan också kontakta SecureOnePlan support för optimering av din anslutning.'],
                    ['q' => 'Erbjuder SecureOnePlan en gratis testperiod?', 'a' => 'Ja, vi erbjuder en helt gratis 24-timmars testperiod med full tillgång till alla 40 000+ kanaler, hela VOD-biblioteket och 4K-kvalitet. Inget kreditkort krävs. Kontakta oss på WhatsApp för att starta din testperiod.'],
                    ['q' => 'Kan jag använda TiviMate på flera enheter?', 'a' => 'TiviMate Premium stöder installation på flera enheter. SecureOnePlan erbjuder multi-enhetsstöd med varje prenumeration, så att du kan titta på TV på din Fire TV Stick, surfplatta och mobil samtidigt.'],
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
                <h2 style="font-size: 1.5rem; font-weight: 700; margin-bottom: 16px;">Utforska mer</h2>
                <div style="display: flex; flex-direction: column; gap: 12px;">
                    <a href="/se" style="color: var(--accent); text-decoration: none; font-size: 0.95rem;">SecureOnePlan Sverige — Startsida</a>
                    <a href="/se/blog/basta-iptv-sverige-2026" style="color: var(--accent); text-decoration: none; font-size: 0.95rem;">Bästa IPTV Sverige 2026 — Komplett Guide</a>
                    <a href="/se/blog/iptv-allsvenskan-live-stream-4k" style="color: var(--accent); text-decoration: none; font-size: 0.95rem;">IPTV Allsvenskan Live Stream 4K</a>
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
            "headline": "TiviMate Inställningar Guide Sverige 2026 - Komplett Installation",
            "description": "Komplett guide för att installera och konfigurera TiviMate i Sverige 2026. Xtream Codes setup, EPG-konfiguration och alternativa IPTV-appar.",
            "author": {"@type": "Organization", "name": "SecureOnePlan"},
            "publisher": {"@type": "Organization", "name": "SecureOnePlan", "url": "https://secureoneplan.com"},
            "datePublished": "2026-05-01",
            "dateModified": "<?= date('Y-m-d') ?>",
            "mainEntityOfPage": "https://secureoneplan.com/se/blog/tivimate-installning-guide-sverige",
            "inLanguage": "sv"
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
