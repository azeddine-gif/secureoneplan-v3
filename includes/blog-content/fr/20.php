<?php return [
    'title' => 'Enregistrer les flux IPTV 2026 | DVR et TV en rattrapage',
    'h1' => 'Enregistrer les <span>flux IPTV</span> &mdash; Guide complet',
    'description' => 'Apprenez &agrave; enregistrer les flux IPTV et &agrave; utiliser la TV en rattrapage. Configuration DVR pour TiviMate, Kodi et autres. Ne manquez plus vos &eacute;missions.',
    'keywords' => 'enregistrer flux IPTV, DVR IPTV configuration, TV rattrapage IPTV, enregistrement TiviMate, IPTV timeshift, sauvegarder flux IPTV',
    'toc' => [
        ['recording-options', 'Options d&rsquo;enregistrement IPTV'],
        ['tivimate-recording', 'Enregistrer avec TiviMate'],
        ['catchup-tv', 'Utiliser la TV en rattrapage'],
        ['kodi-recording', 'Enregistrer avec Kodi PVR'],
        ['storage-tips', 'Stockage et gestion des fichiers'],
        ['recording-tips', 'Conseils et bonnes pratiques'],
    ],
    'sections' => [
        [
            'id' => 'recording-options',
            'heading' => 'Options d&rsquo;enregistrement IPTV&nbsp;: DVR vs rattrapage',
            'body' => '<p>Il existe deux fa&ccedil;ons principales de sauvegarder du contenu IPTV pour un visionnage ult&eacute;rieur&nbsp;: l&rsquo;enregistrement DVR local et la TV en rattrapage c&ocirc;t&eacute; serveur. Chacune a ses avantages et ses limites.</p>
<p><strong>Enregistrement DVR local&nbsp;:</strong> Votre application IPTV sauvegarde le flux directement sur un p&eacute;riph&eacute;rique de stockage (cl&eacute; USB, disque dur externe ou stockage r&eacute;seau). Vous contr&ocirc;lez ce qui est enregistr&eacute; et conservez les fichiers aussi longtemps que vous le souhaitez. N&eacute;cessite une application compatible et un espace de stockage suffisant.</p>
<p><strong>TV en rattrapage (c&ocirc;t&eacute; serveur)&nbsp;:</strong> Le serveur IPTV stocke les &eacute;missions r&eacute;centes pendant une p&eacute;riode d&eacute;finie (g&eacute;n&eacute;ralement 24 &agrave; 72 heures). Vous pouvez revenir en arri&egrave;re et regarder tout ce qui a &eacute;t&eacute; diffus&eacute; pendant cette fen&ecirc;tre sans avoir besoin de stockage local. Toutes les cha&icirc;nes ne supportent pas le rattrapage &mdash; cela d&eacute;pend du fournisseur.</p>
<p><strong>Quand utiliser l&rsquo;enregistrement DVR&nbsp;:</strong></p>
<ul>
<li>Vous voulez conserver le contenu de mani&egrave;re permanente</li>
<li>La cha&icirc;ne ne supporte pas le rattrapage</li>
<li>Vous voulez regarder hors ligne (sans internet)</li>
<li>Vous avez besoin de naviguer dans le contenu (avance rapide/retour arri&egrave;re)</li>
</ul>
<p><strong>Quand utiliser la TV en rattrapage&nbsp;:</strong></p>
<ul>
<li>Vous voulez revoir quelque chose des 1 &agrave; 3 derniers jours</li>
<li>Vous ne souhaitez pas g&eacute;rer le stockage ou les fichiers</li>
<li>Vous &ecirc;tes sur un appareil sans support d&rsquo;enregistrement</li>
<li>Vous avez manqu&eacute; un &eacute;v&eacute;nement en direct et voulez le regarder rapidement</li>
</ul>
<div class="blog-info-box"><strong>Astuce&nbsp;:</strong> SecureOnePlan supporte la TV en rattrapage sur de nombreuses cha&icirc;nes populaires. Recherchez l&rsquo;ic&ocirc;ne de rattrapage dans votre EPG &mdash; les cha&icirc;nes disposant de cette fonctionnalit&eacute; vous permettent de remonter jusqu&rsquo;&agrave; 72 heures sans aucune configuration d&rsquo;enregistrement requise.</div>'
        ],
        [
            'id' => 'tivimate-recording',
            'heading' => 'Comment enregistrer l&rsquo;IPTV avec TiviMate',
            'body' => '<p>TiviMate Premium est la meilleure application IPTV pour l&rsquo;enregistrement de flux. Voici comment la configurer&nbsp;:</p>
<div class="blog-step"><div class="blog-step-num">1</div><div class="blog-step-body"><h3>Pr&eacute;parer le stockage</h3><p>Connectez une cl&eacute; USB ou un disque dur externe &agrave; votre Firestick, box Android TV ou Shield. Le disque doit avoir au moins 32 Go d&rsquo;espace libre. Pour le Firestick, vous avez besoin d&rsquo;un c&acirc;ble OTG ou d&rsquo;un hub USB avec un adaptateur Ethernet.</p></div></div>
<div class="blog-step"><div class="blog-step-num">2</div><div class="blog-step-body"><h3>Configurer le chemin d&rsquo;enregistrement</h3><p>Dans TiviMate, allez dans Param&egrave;tres &gt; Enregistrement &gt; Chemin d&rsquo;enregistrement. S&eacute;lectionnez votre cl&eacute; USB connect&eacute;e ou l&rsquo;emplacement de stockage r&eacute;seau. Si le disque n&rsquo;appara&icirc;t pas, v&eacute;rifiez qu&rsquo;il est format&eacute; en FAT32, exFAT ou NTFS.</p></div></div>
<div class="blog-step"><div class="blog-step-num">3</div><div class="blog-step-body"><h3>Enregistrer une cha&icirc;ne en direct</h3><p>Pendant le visionnage d&rsquo;une cha&icirc;ne, appuyez sur le bouton Enregistrer (ic&ocirc;ne cercle rouge) dans les contr&ocirc;les du lecteur. TiviMate commencera l&rsquo;enregistrement imm&eacute;diatement. Appuyez &agrave; nouveau pour arr&ecirc;ter l&rsquo;enregistrement.</p></div></div>
<div class="blog-step"><div class="blog-step-num">4</div><div class="blog-step-body"><h3>Programmer un enregistrement</h3><p>Ouvrez l&rsquo;EPG, naviguez vers un programme futur et appuyez longuement dessus. S&eacute;lectionnez &laquo;&nbsp;Enregistrer&nbsp;&raquo; dans le menu. TiviMate d&eacute;marrera et arr&ecirc;tera automatiquement l&rsquo;enregistrement aux heures programm&eacute;es.</p></div></div>
<div class="blog-step"><div class="blog-step-num">5</div><div class="blog-step-body"><h3>Acc&eacute;der &agrave; vos enregistrements</h3><p>Allez dans la section Enregistrements du menu principal de TiviMate. Tous vos programmes enregistr&eacute;s sont list&eacute;s avec titres, dates et dur&eacute;es. S&eacute;lectionnez n&rsquo;importe quel enregistrement pour le lire avec support complet d&rsquo;avance rapide et de retour arri&egrave;re.</p></div></div>
<div class="blog-warn-box"><strong>Important&nbsp;:</strong> L&rsquo;enregistrement TiviMate est une fonctionnalit&eacute; Premium. La version gratuite ne supporte pas l&rsquo;enregistrement. L&rsquo;abonnement Premium est requis pour la fonctionnalit&eacute; DVR, les enregistrements programm&eacute;s et la gestion des enregistrements.</div>'
        ],
        [
            'id' => 'catchup-tv',
            'heading' => 'Comment utiliser la TV en rattrapage sur IPTV',
            'body' => '<p>La TV en rattrapage vous permet de remonter dans le temps et de regarder des programmes d&eacute;j&agrave; diffus&eacute;s. Aucun enregistrement ni stockage n&eacute;cessaire &mdash; le contenu est stock&eacute; sur le serveur IPTV.</p>
<div class="blog-step"><div class="blog-step-num">1</div><div class="blog-step-body"><h3>Identifier les cha&icirc;nes avec rattrapage</h3><p>Dans l&rsquo;EPG de votre application IPTV, les cha&icirc;nes supportant le rattrapage sont g&eacute;n&eacute;ralement marqu&eacute;es d&rsquo;une ic&ocirc;ne sp&eacute;ciale (une horloge ou un symbole de retour). Toutes les cha&icirc;nes ne supportent pas cette fonctionnalit&eacute;.</p></div></div>
<div class="blog-step"><div class="blog-step-num">2</div><div class="blog-step-body"><h3>Parcourir les programmes pass&eacute;s</h3><p>Ouvrez l&rsquo;EPG et naviguez vers une cha&icirc;ne avec rattrapage activ&eacute;. Faites d&eacute;filer en arri&egrave;re pour voir les programmes d&eacute;j&agrave; diffus&eacute;s. Les programmes pass&eacute;s sur les cha&icirc;nes support&eacute;es sont s&eacute;lectionnables.</p></div></div>
<div class="blog-step"><div class="blog-step-num">3</div><div class="blog-step-body"><h3>S&eacute;lectionner et lire</h3><p>Cliquez sur un programme pass&eacute; et s&eacute;lectionnez &laquo;&nbsp;Rattrapage&nbsp;&raquo; ou &laquo;&nbsp;Regarder depuis le d&eacute;but&nbsp;&raquo;. Le programme commencera depuis le d&eacute;but et vous pourrez naviguer dedans comme dans un fichier enregistr&eacute;.</p></div></div>
<p><strong>Rattrapage dans diff&eacute;rentes applications&nbsp;:</strong></p>
<ul>
<li><strong>TiviMate&nbsp;:</strong> Support complet du rattrapage avec int&eacute;gration EPG. Les programmes pass&eacute;s sont mis en &eacute;vidence dans la grille. Appuyez longuement pour lire depuis le d&eacute;but.</li>
<li><strong>IPTV Smarters&nbsp;:</strong> Rattrapage disponible via la section &laquo;&nbsp;Catch Up&nbsp;&raquo; du menu principal. Naviguez par cha&icirc;ne et par date.</li>
<li><strong>OTT Navigator&nbsp;:</strong> Excellente impl&eacute;mentation du rattrapage avec une fonction d&rsquo;archive qui affiche tout le contenu pass&eacute; disponible.</li>
</ul>
<div class="blog-info-box"><strong>Astuce&nbsp;:</strong> Le rattrapage est parfait pour les fans de sport dans diff&eacute;rents fuseaux horaires. Si un match a &eacute;t&eacute; diffus&eacute; &agrave; 3 h du matin dans votre fuseau horaire, utilisez le rattrapage pour le regarder le lendemain matin sans avoir besoin de programmer un enregistrement &agrave; l&rsquo;avance.</div>'
        ],
        [
            'id' => 'kodi-recording',
            'heading' => 'Enregistrer l&rsquo;IPTV avec Kodi PVR',
            'body' => '<p>Kodi offre l&rsquo;enregistrement IPTV via son backend PVR (Personal Video Recorder). Cette m&eacute;thode est plus technique mais fonctionne sur une plus grande vari&eacute;t&eacute; d&rsquo;appareils&nbsp;:</p>
<div class="blog-step"><div class="blog-step-num">1</div><div class="blog-step-body"><h3>Installer PVR IPTV Simple Client</h3><p>Dans Kodi, allez dans Extensions &gt; Installer depuis un d&eacute;p&ocirc;t &gt; Clients PVR &gt; PVR IPTV Simple Client. Installez et configurez-le avec votre URL M3U et votre source EPG de SecureOnePlan.</p></div></div>
<div class="blog-step"><div class="blog-step-num">2</div><div class="blog-step-body"><h3>Installer un backend d&rsquo;enregistrement</h3><p>Kodi a besoin d&rsquo;un service backend pour l&rsquo;enregistrement. TVHeadend et NextPVR sont des options populaires. Installez l&rsquo;extension PVR correspondante et configurez-la pour se connecter &agrave; votre service backend.</p></div></div>
<div class="blog-step"><div class="blog-step-num">3</div><div class="blog-step-body"><h3>Configurer le stockage d&rsquo;enregistrement</h3><p>Dans les param&egrave;tres du backend PVR, sp&eacute;cifiez o&ugrave; les enregistrements doivent &ecirc;tre sauvegard&eacute;s. Utilisez un disque local avec suffisamment d&rsquo;espace libre ou un p&eacute;riph&eacute;rique NAS (stockage en r&eacute;seau).</p></div></div>
<div class="blog-step"><div class="blog-step-num">4</div><div class="blog-step-body"><h3>Enregistrer depuis le guide TV</h3><p>Ouvrez le Guide TV de Kodi (accessible depuis la section TV du menu principal). Naviguez vers un programme en cours ou futur, faites un clic droit et s&eacute;lectionnez &laquo;&nbsp;Enregistrer&nbsp;&raquo;. Pour les s&eacute;ries, s&eacute;lectionnez &laquo;&nbsp;Enregistrer la s&eacute;rie&nbsp;&raquo; pour enregistrer automatiquement tous les &eacute;pisodes.</p></div></div>
<div class="blog-warn-box"><strong>Important&nbsp;:</strong> L&rsquo;enregistrement PVR Kodi est plus complexe &agrave; configurer que TiviMate. Il n&eacute;cessite un service backend s&eacute;par&eacute; fonctionnant sur votre appareil ou r&eacute;seau. Cette m&eacute;thode est id&eacute;ale pour les utilisateurs avanc&eacute;s ou ceux qui utilisent Kodi sur un serveur multim&eacute;dia d&eacute;di&eacute; comme un Raspberry Pi ou un NAS.</div>'
        ],
        [
            'id' => 'storage-tips',
            'heading' => 'Espace de stockage et gestion des fichiers',
            'body' => '<p>Comprendre les besoins en stockage vous aide &agrave; planifier efficacement votre configuration d&rsquo;enregistrement&nbsp;:</p>
<p><strong>Espace de stockage par heure d&rsquo;enregistrement&nbsp;:</strong></p>
<ul>
<li>Qualit&eacute; SD (480p)&nbsp;: environ 1 &agrave; 1,5 Go par heure</li>
<li>Qualit&eacute; HD (720p)&nbsp;: environ 2 &agrave; 3 Go par heure</li>
<li>Full HD (1080p)&nbsp;: environ 3 &agrave; 5 Go par heure</li>
<li>4K / UHD&nbsp;: environ 7 &agrave; 10 Go par heure</li>
</ul>
<p><strong>Tailles de stockage recommand&eacute;es&nbsp;:</strong></p>
<ul>
<li>Cl&eacute; USB 32 Go&nbsp;: 6 &agrave; 10 heures de contenu HD &mdash; bien pour l&rsquo;enregistrement occasionnel</li>
<li>Cl&eacute; USB 128 Go&nbsp;: 25 &agrave; 40 heures de contenu HD &mdash; adapt&eacute; pour l&rsquo;enregistrement r&eacute;gulier</li>
<li>Disque dur externe 1 To&nbsp;: 200 &agrave; 300 heures de contenu HD &mdash; id&eacute;al pour l&rsquo;enregistrement intensif</li>
<li>NAS r&eacute;seau&nbsp;: Stockage extensible pour les configurations d&rsquo;enregistrement d&eacute;di&eacute;es</li>
</ul>
<p><strong>Conseils de gestion des fichiers&nbsp;:</strong></p>
<ul>
<li>Configurez TiviMate pour supprimer automatiquement les enregistrements de plus d&rsquo;un certain nombre de jours</li>
<li>Les enregistrements IPTV sont sauvegard&eacute;s en fichiers .ts ou .mp4 et peuvent &ecirc;tre lus sur n&rsquo;importe quel lecteur multim&eacute;dia</li>
<li>Transf&eacute;rez les enregistrements vers un ordinateur ou un NAS pour le stockage &agrave; long terme</li>
<li>Utilisez un gestionnaire de fichiers sur votre appareil pour parcourir et supprimer manuellement les anciens enregistrements</li>
</ul>
<div class="blog-info-box"><strong>Astuce&nbsp;:</strong> Formatez votre cl&eacute; USB en exFAT avant de l&rsquo;utiliser pour l&rsquo;enregistrement IPTV. exFAT supporte les fichiers de plus de 4 Go (contrairement &agrave; FAT32) et fonctionne &agrave; la fois sur les appareils Android et les ordinateurs pour un transfert de fichiers facile.</div>'
        ],
        [
            'id' => 'recording-tips',
            'heading' => 'Conseils d&rsquo;enregistrement et bonnes pratiques',
            'body' => '<p>Tirez le meilleur parti de l&rsquo;enregistrement IPTV avec ces conseils pratiques&nbsp;:</p>
<p><strong>Ajoutez du temps tampon aux enregistrements programm&eacute;s&nbsp;:</strong> Les diffusions en direct ne commencent et ne se terminent pas toujours exactement &agrave; l&rsquo;heure pr&eacute;vue. Ajoutez 5 minutes avant et 15 &agrave; 30 minutes apr&egrave;s l&rsquo;heure de fin pr&eacute;vue, surtout pour les &eacute;v&eacute;nements sportifs qui peuvent aller en prolongation.</p>
<p><strong>Enregistrez avec la meilleure qualit&eacute; disponible&nbsp;:</strong> Puisque vous sauvegardez le flux pour un visionnage ult&eacute;rieur, enregistrez depuis la source de la meilleure qualit&eacute;. Vous ne pouvez pas am&eacute;liorer la qualit&eacute; apr&egrave;s l&rsquo;enregistrement, choisissez donc toujours les flux HD ou Full HD lorsqu&rsquo;ils sont disponibles.</p>
<p><strong>&Eacute;vitez d&rsquo;enregistrer aux heures de pointe si possible&nbsp;:</strong> Si votre connexion internet est difficile aux heures de forte audience, les enregistrements r&eacute;alis&eacute;s pendant ces p&eacute;riodes peuvent pr&eacute;senter des baisses de qualit&eacute; ou des coupures. Programmez les enregistrements importants en dehors des heures de pointe lorsque c&rsquo;est possible.</p>
<p><strong>Ne regardez pas la m&ecirc;me cha&icirc;ne pendant l&rsquo;enregistrement&nbsp;:</strong> Sur certaines applications et appareils, regarder la cha&icirc;ne que vous enregistrez peut causer des probl&egrave;mes. Si vous devez regarder la TV pendant l&rsquo;enregistrement, changez de cha&icirc;ne.</p>
<p><strong>Testez votre configuration d&rsquo;enregistrement&nbsp;:</strong> Avant de compter sur les enregistrements programm&eacute;s pour du contenu important, faites un enregistrement test de quelques minutes pour v&eacute;rifier que tout fonctionne&nbsp;: le stockage est connect&eacute;, les enregistrements sont bien sauvegard&eacute;s et la lecture fonctionne correctement.</p>
<div class="blog-warn-box"><strong>Important&nbsp;:</strong> Les enregistrements IPTV sont r&eacute;serv&eacute;s &agrave; un usage personnel uniquement. Ne redistribuez pas et ne partagez pas les flux enregistr&eacute;s. Respectez le droit d&rsquo;auteur et utilisez les enregistrements uniquement pour un visionnage diff&eacute;r&eacute; personnel.</div>
<div class="blog-info-box"><strong>Astuce&nbsp;:</strong> Pour la meilleure fiabilit&eacute; d&rsquo;enregistrement avec SecureOnePlan, utilisez TiviMate Premium sur un Firestick 4K Max ou Nvidia Shield connect&eacute; via Ethernet. Cette combinaison offre l&rsquo;exp&eacute;rience d&rsquo;enregistrement la plus stable avec un risque minimal d&rsquo;images perdues ou d&rsquo;enregistrements &eacute;chou&eacute;s.</div>'
        ],
    ],
];
