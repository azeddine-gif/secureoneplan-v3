<?php return [
    'title' => 'Guide EPG IPTV 2026 | Configurer le guide des programmes',
    'h1' => 'Tutoriel de configuration du <span>guide EPG</span> IPTV',
    'description' => 'Apprenez &agrave; configurer le Guide &Eacute;lectronique des Programmes (EPG) pour l&rsquo;IPTV. Configurez le guide TV sur TiviMate, Smarters et autres applis.',
    'keywords' => 'configurer EPG IPTV, guide &eacute;lectronique des programmes IPTV, tutoriel EPG, guide TV IPTV France, EPG XML configuration, guide programmes IPTV',
    'toc' => [
        ['what-is-epg', 'Qu&rsquo;est-ce que l&rsquo;EPG&nbsp;?'],
        ['epg-sources', 'Sources de donn&eacute;es EPG'],
        ['setup-epg', 'Configurer l&rsquo;EPG sur les applis populaires'],
        ['fix-epg-issues', 'R&eacute;soudre les probl&egrave;mes EPG courants'],
        ['epg-tips', 'Astuces EPG'],
    ],
    'sections' => [
        [
            'id' => 'what-is-epg',
            'heading' => 'Qu&rsquo;est-ce que l&rsquo;EPG et pourquoi en avez-vous besoin&nbsp;?',
            'body' => '<p>EPG signifie Guide &Eacute;lectronique des Programmes. C&rsquo;est le guide TV &agrave; l&rsquo;&eacute;cran qui vous montre ce qui est actuellement diffus&eacute;, ce qui arrive ensuite et la grille compl&egrave;te des programmes pour chaque cha&icirc;ne. Sans EPG, vous ne voyez que les noms des cha&icirc;nes &mdash; avec l&rsquo;EPG, vous obtenez une grille famili&egrave;re montrant les titres des programmes, les descriptions, les horaires et les genres.</p>
<p>Un EPG correctement configur&eacute; transforme l&rsquo;exp&eacute;rience IPTV. Au lieu de zapper entre les cha&icirc;nes &agrave; l&rsquo;aveugle, vous pouvez parcourir la grille, d&eacute;finir des rappels pour les &eacute;missions &agrave; venir et utiliser les fonctions de rattrapage pour regarder les programmes d&eacute;j&agrave; diffus&eacute;s.</p>
<p><strong>Ce qu&rsquo;incluent les donn&eacute;es EPG&nbsp;:</strong></p>
<ul>
<li>Titres des programmes et noms d&rsquo;&eacute;pisodes</li>
<li>Heures de d&eacute;but et de fin pour chaque &eacute;mission</li>
<li>Br&egrave;ves descriptions et cat&eacute;gories de genre</li>
<li>Num&eacute;ros d&rsquo;&eacute;pisode pour les contenus en s&eacute;rie</li>
<li>Visuels et affiches de programmes (sur les applications compatibles)</li>
</ul>
<div class="blog-info-box"><strong>Astuce&nbsp;:</strong> Les abonnements SecureOnePlan incluent automatiquement les donn&eacute;es EPG. Lorsque vous vous connectez via Xtream Codes, le guide se charge sans aucune configuration suppl&eacute;mentaire. Les utilisateurs M3U peuvent avoir besoin d&rsquo;ajouter l&rsquo;URL EPG s&eacute;par&eacute;ment.</div>'
        ],
        [
            'id' => 'epg-sources',
            'heading' => 'D&rsquo;o&ugrave; proviennent les donn&eacute;es EPG&nbsp;?',
            'body' => '<p>Les donn&eacute;es EPG sont transmises &agrave; votre application IPTV via un fichier XML ou XMLTV h&eacute;berg&eacute; en ligne. Votre fournisseur IPTV g&eacute;n&egrave;re ces donn&eacute;es et vous fournit une URL &agrave; charger dans votre lecteur.</p>
<p><strong>EPG du fournisseur (recommand&eacute;)&nbsp;:</strong> Votre service IPTV fournit une URL EPG correspondant &agrave; votre liste de cha&icirc;nes. C&rsquo;est l&rsquo;option la plus fiable car les identifiants de cha&icirc;nes sont pr&eacute;-associ&eacute;s aux donn&eacute;es du guide. SecureOnePlan fournit cette URL dans votre e-mail de bienvenue.</p>
<p><strong>Sources EPG tierces&nbsp;:</strong> Certains utilisateurs compl&egrave;tent l&rsquo;EPG de leur fournisseur avec des sources externes pour une meilleure couverture de cha&icirc;nes r&eacute;gionales sp&eacute;cifiques. Cela n&eacute;cessite une association manuelle cha&icirc;ne-EPG dans votre application.</p>
<p><strong>Comment fonctionne le chargement EPG&nbsp;:</strong></p>
<div class="blog-step"><div class="blog-step-num">1</div><div class="blog-step-body"><h3>T&eacute;l&eacute;chargement initial</h3><p>Lorsque vous ajoutez une URL EPG, votre application t&eacute;l&eacute;charge le fichier XML. Ce fichier peut &ecirc;tre volumineux (50-200 Mo) selon le nombre de cha&icirc;nes et de jours de donn&eacute;es couverts.</p></div></div>
<div class="blog-step"><div class="blog-step-num">2</div><div class="blog-step-body"><h3>Analyse et association</h3><p>L&rsquo;application associe chaque cha&icirc;ne de votre playlist &agrave; l&rsquo;entr&eacute;e EPG correspondante en utilisant les identifiants de cha&icirc;nes. Les cha&icirc;nes associ&eacute;es affichent les informations des programmes dans le guide.</p></div></div>
<div class="blog-step"><div class="blog-step-num">3</div><div class="blog-step-body"><h3>Actualisation automatique</h3><p>La plupart des applications actualisent p&eacute;riodiquement les donn&eacute;es EPG (toutes les 12-24 heures) pour maintenir le guide &agrave; jour. Vous pouvez &eacute;galement d&eacute;clencher une actualisation manuelle dans les param&egrave;tres de l&rsquo;application.</p></div></div>
<div class="blog-warn-box"><strong>Important&nbsp;:</strong> Les fichiers EPG sont volumineux. Le t&eacute;l&eacute;chargement initial peut prendre plusieurs minutes sur les connexions plus lentes. Ne fermez pas l&rsquo;application pendant la premi&egrave;re synchronisation EPG sinon vous devrez recommencer.</div>'
        ],
        [
            'id' => 'setup-epg',
            'heading' => 'Comment configurer l&rsquo;EPG sur les applications IPTV populaires',
            'body' => '<p>Le processus de configuration de l&rsquo;EPG varie selon l&rsquo;application. Voici comment le configurer sur les lecteurs IPTV les plus populaires&nbsp;:</p>
<p><strong>TiviMate&nbsp;:</strong></p>
<div class="blog-step"><div class="blog-step-num">1</div><div class="blog-step-body"><h3>M&eacute;thode Xtream Codes</h3><p>Si vous vous &ecirc;tes connect&eacute; via Xtream Codes, l&rsquo;EPG se charge automatiquement. Allez dans Param&egrave;tres &gt; EPG et confirmez que la &laquo;&nbsp;Source EPG&nbsp;&raquo; est d&eacute;finie sur votre fournisseur. R&eacute;glez l&rsquo;intervalle de mise &agrave; jour sur 12 heures.</p></div></div>
<div class="blog-step"><div class="blog-step-num">2</div><div class="blog-step-body"><h3>M&eacute;thode M3U</h3><p>Allez dans Param&egrave;tres &gt; Playlists &gt; s&eacute;lectionnez votre playlist &gt; EPG. Appuyez sur &laquo;&nbsp;Ajouter une source EPG&nbsp;&raquo; et collez l&rsquo;URL EPG de SecureOnePlan. Appuyez sur &laquo;&nbsp;Mettre &agrave; jour l&rsquo;EPG&nbsp;&raquo; pour d&eacute;clencher le premier t&eacute;l&eacute;chargement.</p></div></div>
<p><strong>IPTV Smarters Pro&nbsp;:</strong></p>
<ul>
<li>Xtream Codes&nbsp;: L&rsquo;EPG se charge automatiquement lors de la connexion. Aucune configuration suppl&eacute;mentaire n&eacute;cessaire.</li>
<li>M3U&nbsp;: Lors de l&rsquo;ajout de la playlist, il y a un champ pour l&rsquo;&laquo;&nbsp;URL EPG&nbsp;&raquo;. Collez-y l&rsquo;URL de votre guide. Si vous l&rsquo;avez saut&eacute; lors de la configuration, allez dans Param&egrave;tres &gt; EPG pour l&rsquo;ajouter.</li>
</ul>
<p><strong>IBO Player&nbsp;:</strong></p>
<ul>
<li>L&rsquo;EPG se configure via le portail d&rsquo;activation web (iboplayerpro.com). Entrez votre URL EPG dans le champ correspondant lors de l&rsquo;activation de votre appareil.</li>
</ul>
<p><strong>Kodi (PVR IPTV Simple Client)&nbsp;:</strong></p>
<ul>
<li>Allez dans Extensions &gt; PVR IPTV Simple Client &gt; Configurer &gt; Param&egrave;tres EPG. D&eacute;finissez l&rsquo;&laquo;&nbsp;URL XMLTV&nbsp;&raquo; sur votre lien EPG et activez &laquo;&nbsp;Mettre en cache les donn&eacute;es EPG&nbsp;&raquo;.</li>
</ul>'
        ],
        [
            'id' => 'fix-epg-issues',
            'heading' => 'R&eacute;soudre les probl&egrave;mes EPG courants',
            'body' => '<p>Les probl&egrave;mes d&rsquo;EPG figurent parmi les probl&egrave;mes IPTV les plus fr&eacute;quemment signal&eacute;s. Voici les solutions aux plus courants&nbsp;:</p>
<p><strong>L&rsquo;EPG affiche &laquo;&nbsp;Pas d&rsquo;information&nbsp;&raquo; pour toutes les cha&icirc;nes&nbsp;:</strong></p>
<ul>
<li>V&eacute;rifiez que l&rsquo;URL EPG est correcte et accessible (essayez de l&rsquo;ouvrir dans un navigateur)</li>
<li>Forcez une mise &agrave; jour manuelle de l&rsquo;EPG dans les param&egrave;tres de votre application</li>
<li>Attendez 5-10 minutes apr&egrave;s avoir ajout&eacute; l&rsquo;URL &mdash; les gros fichiers EPG prennent du temps &agrave; analyser</li>
<li>Si vous utilisez M3U, assurez-vous que l&rsquo;URL EPG correspond au fournisseur de votre liste de cha&icirc;nes</li>
</ul>
<p><strong>L&rsquo;EPG affiche des horaires incorrects&nbsp;:</strong></p>
<ul>
<li>V&eacute;rifiez les param&egrave;tres de fuseau horaire de votre appareil &mdash; ils doivent &ecirc;tre correctement d&eacute;finis</li>
<li>Dans votre application IPTV, cherchez un param&egrave;tre &laquo;&nbsp;D&eacute;calage EPG&nbsp;&raquo; ou &laquo;&nbsp;Offset EPG&nbsp;&raquo;</li>
<li>Ajustez le d&eacute;calage par incr&eacute;ments d&rsquo;1 heure jusqu&rsquo;&agrave; ce que les horaires correspondent &agrave; votre heure locale</li>
<li>Activez la d&eacute;tection automatique du fuseau horaire sur votre appareil si disponible</li>
</ul>
<p><strong>L&rsquo;EPG fonctionne pour certaines cha&icirc;nes mais pas d&rsquo;autres&nbsp;:</strong></p>
<ul>
<li>Cela arrive lorsque les identifiants de cha&icirc;ne de la playlist ne correspondent pas aux donn&eacute;es EPG</li>
<li>Certaines applications (TiviMate, OTT Navigator) vous permettent d&rsquo;associer manuellement les sources EPG &agrave; des cha&icirc;nes individuelles</li>
<li>Contactez le support SecureOnePlan avec les noms des cha&icirc;nes manquantes pour investigation</li>
</ul>
<p><strong>L&rsquo;EPG ne se met plus &agrave; jour&nbsp;:</strong></p>
<ul>
<li>Videz le cache de l&rsquo;application et forcez un nouveau t&eacute;l&eacute;chargement EPG</li>
<li>V&eacute;rifiez que l&rsquo;intervalle de mise &agrave; jour automatique est d&eacute;fini (recommand&eacute;&nbsp;: toutes les 12 heures)</li>
<li>Red&eacute;marrez votre appareil et rouvrez l&rsquo;application</li>
</ul>
<div class="blog-warn-box"><strong>Important&nbsp;:</strong> Si votre EPG cesse soudainement de fonctionner pour toutes les cha&icirc;nes, le serveur EPG est peut-&ecirc;tre temporairement indisponible. Attendez une heure et essayez de rafra&icirc;chir avant d&rsquo;apporter des modifications de configuration.</div>'
        ],
        [
            'id' => 'epg-tips',
            'heading' => 'Astuces EPG pour une meilleure exp&eacute;rience',
            'body' => '<p>Une fois votre EPG fonctionnel, ces astuces vous aideront &agrave; en tirer le meilleur parti&nbsp;:</p>
<p><strong>Utilisez la vue en grille&nbsp;:</strong> La plupart des applications IPTV offrent &agrave; la fois une simple liste de cha&icirc;nes et une vue EPG en grille. La vue en grille affiche plusieurs cha&icirc;nes et cr&eacute;neaux horaires simultan&eacute;ment, facilitant grandement la recherche de contenu &agrave; regarder.</p>
<p><strong>Programmez la mise &agrave; jour EPG la nuit&nbsp;:</strong> Planifiez les actualisations EPG pendant les heures o&ugrave; vous ne regardez pas. Les grosses mises &agrave; jour EPG peuvent bri&egrave;vement ralentir l&rsquo;application et interrompre la lecture.</p>
<p><strong>Utilisez la recherche et les filtres&nbsp;:</strong> Des applications comme TiviMate vous permettent de rechercher dans l&rsquo;EPG par nom de programme. Si vous voulez savoir quand une &eacute;mission ou un film sp&eacute;cifique est diffus&eacute;, utilisez la fonction de recherche au lieu de parcourir la grille.</p>
<p><strong>Les favoris apparaissent en premier&nbsp;:</strong> Ajoutez vos cha&icirc;nes les plus regard&eacute;es aux favoris. Dans la grille EPG, les favoris sont g&eacute;n&eacute;ralement affich&eacute;s en haut, vous n&rsquo;avez donc pas besoin de d&eacute;filer &agrave; travers des centaines de cha&icirc;nes.</p>
<p><strong>Activez les indicateurs de rattrapage&nbsp;:</strong> Les cha&icirc;nes avec support de rattrapage sont g&eacute;n&eacute;ralement marqu&eacute;es d&rsquo;une ic&ocirc;ne sp&eacute;ciale dans l&rsquo;EPG. Cela vous indique que vous pouvez revenir en arri&egrave;re et regarder des programmes d&eacute;j&agrave; diffus&eacute;s &mdash; une fonctionnalit&eacute; particuli&egrave;rement utile pour le sport et les &eacute;v&eacute;nements en direct.</p>
<div class="blog-info-box"><strong>Astuce&nbsp;:</strong> Dans TiviMate, maintenez un appui long sur un programme futur dans l&rsquo;EPG pour d&eacute;finir un rappel. L&rsquo;application vous notifiera quand le programme est sur le point de commencer, pour ne jamais manquer vos &eacute;missions pr&eacute;f&eacute;r&eacute;es.</div>'
        ],
    ],
];
