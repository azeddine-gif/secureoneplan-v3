<?php return [
    'title' => 'Guide Xtream Codes IPTV 2026 | Tutoriel API',
    'h1' => 'Xtream Codes <span>Guide de configuration</span> IPTV',
    'description' => 'Tutoriel complet de configuration Xtream Codes API pour l&rsquo;IPTV. Connectez-vous avec URL serveur, identifiant et mot de passe sur tous les appareils.',
    'keywords' => 'Xtream Codes IPTV, configurer API Xtream Codes, connexion API IPTV, tutoriel Xtream Codes, configurer URL serveur IPTV France, connexion Xtream',
    'toc' => [
        ['what-is-xtream', 'Qu&rsquo;est-ce que l&rsquo;API Xtream Codes&nbsp;?'],
        ['xtream-vs-m3u', 'Xtream Codes vs playlist M3U'],
        ['setup-xtream', 'Configuration &eacute;tape par &eacute;tape'],
        ['xtream-apps', 'Meilleures applis pour Xtream Codes'],
        ['advanced-settings', 'Param&egrave;tres Xtream avanc&eacute;s'],
        ['xtream-troubleshoot', 'D&eacute;pannage des probl&egrave;mes de connexion'],
    ],
    'sections' => [
        [
            'id' => 'what-is-xtream',
            'heading' => 'Qu&rsquo;est-ce que l&rsquo;API Xtream Codes&nbsp;?',
            'body' => '<p>Xtream Codes est un protocole API utilis&eacute; par les fournisseurs IPTV pour diffuser la TV en direct, la vid&eacute;o &agrave; la demande et les s&eacute;ries TV vers des applications de lecture compatibles. Au lieu de charger une seule URL comme avec M3U, vous entrez trois identifiants s&eacute;par&eacute;s&nbsp;: une URL de serveur, un nom d&rsquo;utilisateur et un mot de passe.</p>
<p>L&rsquo;API communique directement avec le serveur IPTV, ce qui donne &agrave; votre application un acc&egrave;s en temps r&eacute;el aux mises &agrave; jour des cha&icirc;nes, aux donn&eacute;es EPG, &agrave; la TV en rattrapage et aux cat&eacute;gories de contenu &mdash; le tout sans avoir besoin de rafra&icirc;chir ou de re-saisir les URL.</p>
<div class="blog-info-box"><strong>Astuce&nbsp;:</strong> SecureOnePlan fournit &agrave; la fois des identifiants Xtream Codes et M3U avec chaque abonnement. Vous pouvez utiliser la m&eacute;thode qui fonctionne le mieux pour votre appareil et votre application pr&eacute;f&eacute;r&eacute;e.</div>'
        ],
        [
            'id' => 'xtream-vs-m3u',
            'heading' => 'Xtream Codes vs M3U&nbsp;: lequel choisir&nbsp;?',
            'body' => '<p>Les deux m&eacute;thodes vous connectent aux m&ecirc;mes cha&icirc;nes, mais elles diff&egrave;rent en termes de fonctionnalit&eacute;s et de compatibilit&eacute; avec les applications&nbsp;:</p>
<p><strong>Avantages de Xtream Codes&nbsp;:</strong></p>
<ul>
<li>Int&eacute;gration EPG automatique sans URL de guide s&eacute;par&eacute;e</li>
<li>Support int&eacute;gr&eacute; du rattrapage et du d&eacute;calage temporel</li>
<li>Cat&eacute;gories organis&eacute;es pour la TV en direct, les films et les s&eacute;ries</li>
<li>Chargement plus rapide des cha&icirc;nes car l&rsquo;application interroge le serveur directement</li>
<li>Mises &agrave; jour automatiques lorsque de nouvelles cha&icirc;nes sont ajout&eacute;es</li>
</ul>
<p><strong>Avantages de M3U&nbsp;:</strong></p>
<ul>
<li>Fonctionne avec un plus grand nombre d&rsquo;applications et d&rsquo;appareils</li>
<li>Compatible avec VLC, Kodi et d&rsquo;autres lecteurs multim&eacute;dia g&eacute;n&eacute;raux</li>
<li>Configuration plus simple &mdash; une seule URL &agrave; coller</li>
</ul>
<div class="blog-info-box"><strong>Astuce&nbsp;:</strong> Pour la meilleure exp&eacute;rience sur TiviMate, IPTV Smarters et IBO Player, utilisez toujours la m&eacute;thode Xtream Codes. Ces applications sont con&ccedil;ues pour tirer pleinement parti des fonctionnalit&eacute;s de l&rsquo;API.</div>'
        ],
        [
            'id' => 'setup-xtream',
            'heading' => 'Configuration Xtream Codes &eacute;tape par &eacute;tape',
            'body' => '<p>Suivez ces &eacute;tapes pour vous connecter via Xtream Codes sur toute application IPTV compatible&nbsp;:</p>
<div class="blog-step"><div class="blog-step-num">1</div><div class="blog-step-body"><h3>Localiser vos identifiants</h3><p>Apr&egrave;s vous &ecirc;tre abonn&eacute; &agrave; SecureOnePlan, v&eacute;rifiez votre e-mail pour trois informations&nbsp;: l&rsquo;URL du serveur (ex. <code>http://fournisseur.com:port</code>), votre nom d&rsquo;utilisateur et votre mot de passe.</p></div></div>
<div class="blog-step"><div class="blog-step-num">2</div><div class="blog-step-body"><h3>Ouvrir votre application IPTV</h3><p>Lancez votre application IPTV pr&eacute;f&eacute;r&eacute;e (TiviMate, Smarters Pro, IBO Player, etc.) et cherchez l&rsquo;option pour ajouter une nouvelle playlist ou un nouveau fournisseur.</p></div></div>
<div class="blog-step"><div class="blog-step-num">3</div><div class="blog-step-body"><h3>S&eacute;lectionner Xtream Codes API</h3><p>Choisissez &laquo;&nbsp;Xtream Codes&nbsp;&raquo; ou &laquo;&nbsp;Xtream Codes API&nbsp;&raquo; comme m&eacute;thode de connexion. Ne s&eacute;lectionnez pas URL M3U &mdash; ce sont deux &eacute;crans de saisie diff&eacute;rents.</p></div></div>
<div class="blog-step"><div class="blog-step-num">4</div><div class="blog-step-body"><h3>Entrer vos identifiants</h3><p>Tapez ou collez votre URL de serveur, nom d&rsquo;utilisateur et mot de passe dans les champs correspondants. Assurez-vous que l&rsquo;URL du serveur inclut le num&eacute;ro de port (les chiffres apr&egrave;s les deux-points).</p></div></div>
<div class="blog-step"><div class="blog-step-num">5</div><div class="blog-step-body"><h3>Se connecter et charger les cha&icirc;nes</h3><p>Appuyez sur &laquo;&nbsp;Connexion&nbsp;&raquo; ou &laquo;&nbsp;Ajouter&nbsp;&raquo;. L&rsquo;application se connectera au serveur et chargera votre liste de cha&icirc;nes, biblioth&egrave;que VOD et catalogue de s&eacute;ries. Cela peut prendre 30 &agrave; 90 secondes au premier chargement.</p></div></div>
<div class="blog-warn-box"><strong>Important&nbsp;:</strong> Entrez l&rsquo;URL du serveur exactement comme fournie. N&rsquo;ajoutez pas de barre oblique finale et ne modifiez pas le num&eacute;ro de port. Les erreurs courantes incluent l&rsquo;ajout de &laquo;&nbsp;https&nbsp;&raquo; quand l&rsquo;URL utilise &laquo;&nbsp;http&nbsp;&raquo; ou l&rsquo;omission compl&egrave;te du port.</div>'
        ],
        [
            'id' => 'xtream-apps',
            'heading' => 'Meilleures applications pour la connexion Xtream Codes',
            'body' => '<p>Ces applications offrent la meilleure exp&eacute;rience lors de la connexion via l&rsquo;API Xtream Codes&nbsp;:</p>
<div class="blog-app-card"><h4>TiviMate</h4><p>Le lecteur IPTV le plus soign&eacute; avec un support complet de Xtream Codes. Grille EPG &eacute;l&eacute;gante, favoris, enregistrement et vue multi-&eacute;cran. Version Premium recommand&eacute;e pour les playlists multiples.</p><span class="blog-meta">Appareils&nbsp;: Android, Firestick, Android TV, Google TV</span></div>
<div class="blog-app-card"><h4>IPTV Smarters Pro</h4><p>Application multiplateforme avec connexion Xtream Codes native. Organise automatiquement le contenu en onglets TV en direct, Films et S&eacute;ries. Version gratuite disponible avec toutes les fonctionnalit&eacute;s essentielles.</p><span class="blog-meta">Appareils&nbsp;: Android, iOS, Firestick, Windows, Mac, Smart TV</span></div>
<div class="blog-app-card"><h4>IBO Player / IBO Pro</h4><p>Lecteur l&eacute;ger populaire sur les TV Samsung et LG. Support Xtream Codes avec un syst&egrave;me d&rsquo;activation par appareil. Excellent pour les utilisateurs de Smart TV.</p><span class="blog-meta">Appareils&nbsp;: Samsung Tizen, LG WebOS, Android, iOS</span></div>
<div class="blog-app-card"><h4>XCIPTV Player</h4><p>Lecteur Android riche en fonctionnalit&eacute;s avec support Xtream Codes, EPG int&eacute;gr&eacute;, TV en rattrapage et contr&ocirc;le parental. Gratuit avec fonctionnalit&eacute;s premium optionnelles.</p><span class="blog-meta">Appareils&nbsp;: Android, Firestick, Android TV</span></div>'
        ],
        [
            'id' => 'advanced-settings',
            'heading' => 'Param&egrave;tres avanc&eacute;s Xtream Codes',
            'body' => '<p>Une fois connect&eacute;, ces param&egrave;tres peuvent am&eacute;liorer votre exp&eacute;rience de visionnage&nbsp;:</p>
<p><strong>User Agent&nbsp;:</strong> Certaines applications vous permettent de d&eacute;finir une cha&icirc;ne user agent personnalis&eacute;e. Si les flux ne se lisent pas, essayez de changer le user agent pour une cha&icirc;ne de navigateur courante ou laissez-le par d&eacute;faut.</p>
<p><strong>Format de flux&nbsp;:</strong> Vous pouvez souvent choisir entre MPEG-TS (.ts) et HLS (.m3u8). Utilisez TS pour la plupart des appareils Android et HLS pour les appareils Apple et les lecteurs web.</p>
<p><strong>D&eacute;calage EPG&nbsp;:</strong> Si votre guide des programmes affiche des horaires incorrects, ajustez le param&egrave;tre de d&eacute;calage EPG. Celui-ci est g&eacute;n&eacute;ralement mesur&eacute; en heures et corrige les diff&eacute;rences de fuseau horaire.</p>
<p><strong>Taille du tampon&nbsp;:</strong> Dans des applications comme TiviMate, vous pouvez ajuster la taille du tampon dans les param&egrave;tres du lecteur. Augmenter le tampon &agrave; 3-5 secondes peut r&eacute;duire les interruptions de lecture sur les connexions plus lentes.</p>
<div class="blog-info-box"><strong>Astuce&nbsp;:</strong> Dans TiviMate, allez dans Param&egrave;tres &gt; Lecteur &gt; Taille du tampon et r&eacute;glez-le sur &laquo;&nbsp;Tr&egrave;s grand&nbsp;&raquo; si vous rencontrez des mises en m&eacute;moire tampon fr&eacute;quentes. Cela pr&eacute;charge davantage de contenu avant le d&eacute;but de la lecture.</div>'
        ],
        [
            'id' => 'xtream-troubleshoot',
            'heading' => 'D&eacute;pannage des probl&egrave;mes de connexion Xtream Codes',
            'body' => '<p>Si vous ne parvenez pas &agrave; vous connecter ou si les cha&icirc;nes ne se chargent pas, suivez ces &eacute;tapes de d&eacute;pannage&nbsp;:</p>
<p><strong>Erreur &laquo;&nbsp;Serveur introuvable&nbsp;&raquo;&nbsp;:</strong> V&eacute;rifiez que l&rsquo;URL du serveur est correcte, y compris le protocole (http ou https) et le num&eacute;ro de port. Essayez d&rsquo;acc&eacute;der &agrave; l&rsquo;URL dans un navigateur web &mdash; vous devriez voir une page de r&eacute;ponse du serveur.</p>
<p><strong>Erreur &laquo;&nbsp;&Eacute;chec d&rsquo;authentification&nbsp;&raquo;&nbsp;:</strong> Rev&eacute;rifiez votre nom d&rsquo;utilisateur et mot de passe. Ils sont sensibles &agrave; la casse. Copiez-les et collez-les directement depuis votre e-mail de bienvenue SecureOnePlan pour &eacute;viter les fautes de frappe.</p>
<p><strong>Les cha&icirc;nes se chargent mais ne se lisent pas&nbsp;:</strong> Votre FAI bloque peut-&ecirc;tre le trafic IPTV. Essayez de vous connecter via un VPN pour contourner un &eacute;ventuel bridage. Essayez &eacute;galement de changer le format de sortie du flux dans les param&egrave;tres de l&rsquo;application.</p>
<p><strong>L&rsquo;application se fige pendant la connexion&nbsp;:</strong> Videz le cache et les donn&eacute;es de l&rsquo;application, puis r&eacute;essayez. Sur Firestick, allez dans Param&egrave;tres &gt; Applications &gt; G&eacute;rer les applications install&eacute;es &gt; s&eacute;lectionnez votre application &gt; Vider le cache.</p>
<p><strong>Seule la TV en direct se charge, pas le VOD&nbsp;:</strong> Cela peut arriver si le serveur est temporairement surcharg&eacute;. Attendez quelques minutes et rechargez la playlist. Si le probl&egrave;me persiste, contactez le support SecureOnePlan.</p>
<div class="blog-warn-box"><strong>Important&nbsp;:</strong> N&rsquo;entrez jamais vos identifiants IPTV sur des sites web ou applications auxquels vous ne faites pas confiance. Des sites de phishing peuvent tenter de collecter vos identifiants. N&rsquo;utilisez que les applications recommand&eacute;es par votre fournisseur.</div>'
        ],
    ],
];
