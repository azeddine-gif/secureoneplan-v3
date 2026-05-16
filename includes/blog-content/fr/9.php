<?php return [
    'title' => 'Configurer IPTV sur MAG Box 2026 | Guide portail',
    'h1' => 'Configurer <span>l&rsquo;IPTV sur MAG Box</span> &mdash; Guide de configuration du portail',
    'description' => 'Guide complet pour configurer l&rsquo;IPTV sur MAG Box en 2026. Configurez l&rsquo;URL du portail, g&eacute;rez les param&egrave;tres et commencez &agrave; streamer. Tutoriel &eacute;tape par &eacute;tape.',
    'keywords' => 'MAG Box IPTV, configurer MAG Box, URL portail IPTV, MAG 254 IPTV, MAG 322 configuration, portail MAG Box, Infomir MAG IPTV France',
    'toc' => [
        ['about-mag', '&Agrave; propos des MAG Box IPTV'],
        ['initial-setup', 'Configuration initiale du MAG Box'],
        ['configure-portal', 'Configurer l&rsquo;URL du portail IPTV'],
        ['navigate-interface', 'Naviguer dans l&rsquo;interface MAG Box'],
        ['advanced-settings', 'Param&egrave;tres avanc&eacute;s MAG Box'],
        ['mag-troubleshooting', 'D&eacute;pannage MAG Box'],
    ],
    'sections' => [
        [
            'id' => 'about-mag',
            'heading' => '&Agrave; propos des d&eacute;codeurs MAG Box IPTV',
            'body' => '<p>Les MAG Box sont des d&eacute;codeurs IPTV d&eacute;di&eacute;s fabriqu&eacute;s par Infomir. Ils comptent parmi les appareils mat&eacute;riels les plus fiables et les plus utilis&eacute;s pour le streaming IPTV dans le monde. Contrairement aux appareils de streaming g&eacute;n&eacute;ralistes, les MAG Box sont con&ccedil;us exclusivement pour l&rsquo;IPTV, ce qui garantit des performances optimis&eacute;es et un processus de configuration simple.</p>
<p>Parmi les mod&egrave;les MAG Box populaires, on trouve les MAG 254, MAG 256, MAG 322, MAG 324, MAG 420 et la s&eacute;rie MAG 524 plus r&eacute;cente. Chaque mod&egrave;le prend en charge diff&eacute;rentes r&eacute;solutions vid&eacute;o et fonctionnalit&eacute;s, mais le processus de configuration est similaire pour tous.</p>
<div class="blog-info-box"><strong>Comment fonctionnent les MAG Box&nbsp;:</strong> Contrairement aux lecteurs IPTV bas&eacute;s sur des applications, les MAG Box se connectent &agrave; un portail IPTV via une URL de serveur. Le portail fournit la liste des cha&icirc;nes, l&rsquo;EPG et l&rsquo;interface de contenu. Votre fournisseur IPTV (comme SecureOnePlan) h&eacute;berge ce portail, et vous n&rsquo;avez qu&rsquo;&agrave; y pointer votre MAG Box.</div>
<div class="blog-app-card"><strong>S&eacute;rie MAG Box</strong><br>Fabricant&nbsp;: Infomir<br>Syst&egrave;me d&rsquo;exploitation&nbsp;: Bas&eacute; sur Linux (middleware Ministra/Stalker)<br>M&eacute;thode de configuration&nbsp;: Configuration de l&rsquo;URL du portail<br>Id&eacute;al pour&nbsp;: Streaming IPTV d&eacute;di&eacute; avec stabilit&eacute; maximale</div>'
        ],
        [
            'id' => 'initial-setup',
            'heading' => 'Configuration mat&eacute;rielle initiale du MAG Box',
            'body' => '<p>Avant de configurer le portail IPTV, vous devez installer physiquement votre MAG Box et le connecter &agrave; votre r&eacute;seau.</p>
<div class="blog-step"><div class="blog-step-num">1</div><div class="blog-step-body"><h3>D&eacute;baller et connecter</h3><p>Sortez le MAG Box de son emballage. Connectez le c&acirc;ble HDMI du MAG Box &agrave; votre t&eacute;l&eacute;viseur. Branchez l&rsquo;adaptateur secteur et connectez un c&acirc;ble Ethernet de votre routeur au MAG Box. Bien que le Wi-Fi soit pris en charge sur certains mod&egrave;les, l&rsquo;Ethernet est fortement recommand&eacute; pour un streaming IPTV stable.</p></div></div>
<div class="blog-step"><div class="blog-step-num">2</div><div class="blog-step-body"><h3>Allumer l&rsquo;appareil</h3><p>Allumez votre t&eacute;l&eacute;viseur et s&eacute;lectionnez l&rsquo;entr&eacute;e HDMI correcte. Allumez le MAG Box. L&rsquo;appareil d&eacute;marrera et affichera l&rsquo;&eacute;cran de chargement. Le premier d&eacute;marrage peut prendre une &agrave; deux minutes.</p></div></div>
<div class="blog-step"><div class="blog-step-num">3</div><div class="blog-step-body"><h3>Noter votre adresse MAC</h3><p>Pendant le processus de d&eacute;marrage ou dans les param&egrave;tres de l&rsquo;appareil, notez l&rsquo;adresse MAC de votre MAG Box. Elle est g&eacute;n&eacute;ralement imprim&eacute;e sur une &eacute;tiquette sous l&rsquo;appareil. Votre fournisseur IPTV a besoin de cette adresse MAC pour activer votre abonnement. Envoyez cette adresse MAC &agrave; SecureOnePlan si ce n&rsquo;est pas d&eacute;j&agrave; fait.</p></div></div>
<div class="blog-step"><div class="blog-step-num">4</div><div class="blog-step-body"><h3>V&eacute;rifier la connexion r&eacute;seau</h3><p>Une fois le MAG Box d&eacute;marr&eacute;, allez dans <strong>Param&egrave;tres &gt; R&eacute;seau</strong> et confirmez que votre appareil a une connexion internet active. Vous devriez voir une adresse IP assign&eacute;e &agrave; votre appareil.</p></div></div>
<div class="blog-info-box"><strong>Important&nbsp;:</strong> De nombreux fournisseurs IPTV, dont SecureOnePlan, n&eacute;cessitent l&rsquo;adresse MAC de votre MAG Box pour mettre votre appareil en liste blanche sur leur serveur. Assurez-vous de fournir cette adresse MAC lors de la commande de votre abonnement ou via le support client.</div>'
        ],
        [
            'id' => 'configure-portal',
            'heading' => 'Configurer l&rsquo;URL du portail IPTV sur MAG Box',
            'body' => '<p>L&rsquo;URL du portail est le point de connexion entre votre MAG Box et le serveur de votre fournisseur IPTV. C&rsquo;est l&rsquo;&eacute;tape de configuration la plus importante.</p>
<div class="blog-step"><div class="blog-step-num">1</div><div class="blog-step-body"><h3>Acc&eacute;der aux param&egrave;tres syst&egrave;me</h3><p>Depuis le menu principal du MAG Box, allez dans <strong>Param&egrave;tres</strong> (ou <strong>Param&egrave;tres syst&egrave;me</strong> selon votre version de firmware). Acc&eacute;dez &agrave; <strong>Serveurs</strong> ou <strong>Portails</strong>.</p></div></div>
<div class="blog-step"><div class="blog-step-num">2</div><div class="blog-step-body"><h3>Entrer l&rsquo;URL du Portail 1</h3><p>Dans le champ <strong>URL Portail 1</strong>, entrez l&rsquo;adresse du portail fournie par SecureOnePlan. L&rsquo;URL du portail ressemble g&eacute;n&eacute;ralement &agrave;&nbsp;: <strong>http://portail.exemple.com/c/</strong>. Assurez-vous de la saisir exactement comme fournie, y compris les barres obliques finales ou les chemins.</p></div></div>
<div class="blog-step"><div class="blog-step-num">3</div><div class="blog-step-body"><h3>D&eacute;finir le nom du Portail 1 (optionnel)</h3><p>Dans le champ <strong>Nom Portail 1</strong>, entrez un nom convivial comme <strong>SecureOnePlan</strong>. Cela aide &agrave; identifier le portail si vous ajoutez plusieurs portails ult&eacute;rieurement.</p></div></div>
<div class="blog-step"><div class="blog-step-num">4</div><div class="blog-step-body"><h3>Enregistrer et red&eacute;marrer</h3><p>Appuyez sur <strong>OK</strong> ou <strong>Enregistrer</strong> pour stocker vos param&egrave;tres de portail. Le MAG Box vous invitera &agrave; red&eacute;marrer. S&eacute;lectionnez <strong>Oui</strong> pour red&eacute;marrer l&rsquo;appareil et appliquer la nouvelle configuration du portail.</p></div></div>
<div class="blog-step"><div class="blog-step-num">5</div><div class="blog-step-body"><h3>Se connecter &agrave; votre service IPTV</h3><p>Apr&egrave;s le red&eacute;marrage, le MAG Box se connectera automatiquement &agrave; l&rsquo;URL du portail. Si votre adresse MAC a &eacute;t&eacute; enregistr&eacute;e aupr&egrave;s de votre fournisseur, le portail se chargera et affichera votre liste de cha&icirc;nes et votre biblioth&egrave;que de contenu.</p></div></div>
<div class="blog-info-box"><strong>Portail 2&nbsp;:</strong> Les MAG Box prennent en charge une deuxi&egrave;me URL de portail. C&rsquo;est utile pour ajouter un portail de secours ou un service IPTV secondaire. Vous pouvez basculer entre les portails depuis le menu des param&egrave;tres du MAG Box.</div>'
        ],
        [
            'id' => 'navigate-interface',
            'heading' => 'Naviguer dans l&rsquo;interface IPTV du MAG Box',
            'body' => '<p>Une fois connect&eacute; &agrave; votre portail IPTV, le MAG Box pr&eacute;sente une interface &eacute;pur&eacute;e con&ccedil;ue pour la navigation &agrave; la t&eacute;l&eacute;commande. Voici comment utiliser les fonctionnalit&eacute;s principales&nbsp;:</p>
<h3>TV en direct</h3>
<p>S&eacute;lectionnez <strong>TV</strong> dans le menu principal pour acc&eacute;der aux cha&icirc;nes en direct. Les cha&icirc;nes sont organis&eacute;es par cat&eacute;gories (Sports, Actualit&eacute;s, Divertissement, Films, etc.). Utilisez les fl&egrave;ches haut et bas de votre t&eacute;l&eacute;commande pour parcourir les cha&icirc;nes et appuyez sur OK pour s&eacute;lectionner. Le num&eacute;ro de cha&icirc;ne et les informations du programme en cours s&rsquo;affichent &agrave; l&rsquo;&eacute;cran.</p>
<h3>Guide &eacute;lectronique des programmes</h3>
<p>Appuyez sur le bouton <strong>EPG</strong> de votre t&eacute;l&eacute;commande MAG (ou acc&eacute;dez &agrave; la section EPG) pour afficher la grille des programmes. Le guide montre les programmes en cours et &agrave; venir pour chaque cha&icirc;ne, vous permettant de planifier votre visionnage.</p>
<h3>Vid&eacute;o &agrave; la demande</h3>
<p>S&eacute;lectionnez <strong>Vid&eacute;oth&egrave;que</strong> ou <strong>VOD</strong> dans le menu principal pour parcourir la biblioth&egrave;que de films et s&eacute;ries &agrave; la demande. Le contenu est organis&eacute; par genre, ann&eacute;e de sortie et popularit&eacute;. S&eacute;lectionnez n&rsquo;importe quel titre pour voir les d&eacute;tails et lancer la lecture.</p>
<h3>Favoris</h3>
<p>Pendant le visionnage d&rsquo;une cha&icirc;ne, appuyez sur le bouton &eacute;toile ou favoris de votre t&eacute;l&eacute;commande pour l&rsquo;ajouter &agrave; votre liste de favoris. Acc&eacute;dez &agrave; vos favoris depuis le menu principal pour un acc&egrave;s rapide &agrave; vos cha&icirc;nes les plus regard&eacute;es.</p>
<div class="blog-info-box"><strong>Raccourcis t&eacute;l&eacute;commande&nbsp;:</strong> La plupart des t&eacute;l&eacute;commandes MAG ont des boutons d&eacute;di&eacute;s pour les actions courantes &mdash; CH+/CH- pour changer de cha&icirc;ne, VOL+/VOL- pour le volume, INFO pour les d&eacute;tails du programme en cours et RETOUR pour revenir &agrave; l&rsquo;&eacute;cran pr&eacute;c&eacute;dent.</div>'
        ],
        [
            'id' => 'advanced-settings',
            'heading' => 'Param&egrave;tres avanc&eacute;s du MAG Box',
            'body' => '<p>Affinez votre MAG Box pour des performances optimales avec ces options de configuration avanc&eacute;es&nbsp;:</p>
<h3>Param&egrave;tres de sortie vid&eacute;o</h3>
<ul>
<li><strong>R&eacute;solution&nbsp;:</strong> Allez dans Param&egrave;tres &gt; Vid&eacute;o pour d&eacute;finir la r&eacute;solution de sortie. Faites correspondre celle-ci &agrave; la r&eacute;solution de votre TV (1080p pour Full HD, 2160p pour 4K sur les mod&egrave;les compatibles).</li>
<li><strong>Format d&rsquo;image&nbsp;:</strong> R&eacute;glez sur <strong>16:9 Auto</strong> pour les TV &eacute;cran large. Utilisez 4:3 uniquement pour les anciens &eacute;crans de d&eacute;finition standard.</li>
<li><strong>R&eacute;solution graphique&nbsp;:</strong> R&eacute;glez pour correspondre &agrave; votre r&eacute;solution de sortie vid&eacute;o afin d&rsquo;obtenir les menus et l&rsquo;EPG les plus nets.</li>
</ul>
<h3>Param&egrave;tres r&eacute;seau</h3>
<ul>
<li><strong>Ethernet&nbsp;:</strong> Pour la meilleure stabilit&eacute;, utilisez toujours une connexion Ethernet filaire. Allez dans Param&egrave;tres &gt; R&eacute;seau pour v&eacute;rifier l&rsquo;&eacute;tat de votre connexion.</li>
<li><strong>Configuration Wi-Fi&nbsp;:</strong> Si l&rsquo;Ethernet n&rsquo;est pas possible, acc&eacute;dez &agrave; Param&egrave;tres &gt; R&eacute;seau &gt; Wi-Fi et s&eacute;lectionnez votre r&eacute;seau sans fil. Entrez votre mot de passe Wi-Fi et connectez-vous.</li>
<li><strong>Serveur NTP&nbsp;:</strong> D&eacute;finissez le serveur NTP (heure) pour assurer des horaires EPG pr&eacute;cis. Utilisez <strong>pool.ntp.org</strong> ou votre serveur de temps local.</li>
</ul>
<h3>Fuseau horaire</h3>
<p>Allez dans Param&egrave;tres &gt; Fuseau horaire et s&eacute;lectionnez votre r&eacute;gion correcte. Des param&egrave;tres de fuseau horaire incorrects feront afficher des horaires erron&eacute;s dans la grille EPG.</p>'
        ],
        [
            'id' => 'mag-troubleshooting',
            'heading' => 'D&eacute;pannage IPTV sur MAG Box',
            'body' => '<h3>Erreur de chargement du portail / &Eacute;cran noir apr&egrave;s le d&eacute;marrage</h3>
<ul>
<li>V&eacute;rifiez que l&rsquo;URL du portail est saisie correctement, sans espaces suppl&eacute;mentaires ni caract&egrave;res manquants</li>
<li>Confirmez que votre adresse MAC a &eacute;t&eacute; enregistr&eacute;e aupr&egrave;s de votre fournisseur IPTV</li>
<li>V&eacute;rifiez votre connexion internet en allant dans Param&egrave;tres &gt; R&eacute;seau</li>
<li>Essayez de red&eacute;marrer le MAG Box en le d&eacute;branchant pendant 30 secondes, puis en le rallumant</li>
</ul>
<h3>Aucune cha&icirc;ne n&rsquo;appara&icirc;t</h3>
<ul>
<li>Votre adresse MAC n&rsquo;est peut-&ecirc;tre pas activ&eacute;e sur le serveur. Contactez le support SecureOnePlan avec votre adresse MAC pour v&eacute;rifier l&rsquo;activation.</li>
<li>Le serveur du portail est peut-&ecirc;tre en maintenance. Attendez quelques minutes et r&eacute;essayez.</li>
<li>Effectuez un red&eacute;marrage complet du MAG Box depuis le menu syst&egrave;me.</li>
</ul>
<h3>Mise en m&eacute;moire tampon ou gel pendant la lecture</h3>
<ul>
<li>Passez du Wi-Fi &agrave; une connexion Ethernet filaire</li>
<li>Effectuez un test de d&eacute;bit depuis un autre appareil pour v&eacute;rifier votre vitesse internet</li>
<li>R&eacute;duisez temporairement la r&eacute;solution de sortie vid&eacute;o pour tester si le probl&egrave;me est li&eacute; &agrave; la bande passante</li>
<li>Essayez une autre cha&icirc;ne pour d&eacute;terminer si le probl&egrave;me est sp&eacute;cifique &agrave; une cha&icirc;ne</li>
</ul>
<h3>La t&eacute;l&eacute;commande ne r&eacute;pond pas</h3>
<ul>
<li>Remplacez les piles de votre t&eacute;l&eacute;commande MAG</li>
<li>Assurez-vous qu&rsquo;il n&rsquo;y a pas d&rsquo;obstacle entre la t&eacute;l&eacute;commande et le capteur infrarouge du MAG Box</li>
<li>Essayez d&rsquo;appairer &agrave; nouveau la t&eacute;l&eacute;commande si votre mod&egrave;le utilise le Bluetooth</li>
</ul>
<div class="blog-info-box"><strong>Support expert&nbsp;:</strong> SecureOnePlan offre un support d&eacute;di&eacute; pour la configuration des MAG Box. Si vous avez besoin d&rsquo;aide pour configurer votre URL de portail ou r&eacute;soudre des probl&egrave;mes de connectivit&eacute;, contactez l&rsquo;&eacute;quipe de support pour une assistance sp&eacute;cifique &agrave; votre mod&egrave;le de MAG Box.</div>'
        ],
    ],
];
