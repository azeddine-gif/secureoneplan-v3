<?php return [
    'title' => 'Gu&iacute;a configuraci&oacute;n Xtream Codes IPTV 2026 | Tutorial API',
    'h1' => 'Xtream Codes <span>Configuraci&oacute;n IPTV</span> Gu&iacute;a',
    'description' => 'Tutorial completo de configuraci&oacute;n Xtream Codes API para IPTV. Con&eacute;ctate usando URL del servidor, usuario y contrase&ntilde;a en cualquier dispositivo.',
    'keywords' => 'Xtream Codes IPTV, configurar Xtream Codes API, inicio sesi&oacute;n API IPTV, tutorial Xtream Codes, configurar URL servidor IPTV Espa&ntilde;a',
    'toc' => [
        ['what-is-xtream', '&iquest;Qu&eacute; es Xtream Codes API?'],
        ['xtream-vs-m3u', 'Xtream Codes vs Lista M3U'],
        ['setup-xtream', 'Configuraci&oacute;n paso a paso'],
        ['xtream-apps', 'Mejores apps para Xtream Codes'],
        ['advanced-settings', 'Ajustes avanzados de Xtream'],
        ['xtream-troubleshoot', 'Soluci&oacute;n de problemas de conexi&oacute;n'],
    ],
    'sections' => [
        [
            'id' => 'what-is-xtream',
            'heading' => '&iquest;Qu&eacute; es la API de Xtream Codes?',
            'body' => '<p>Xtream Codes es un protocolo API utilizado por proveedores IPTV para entregar TV en directo, v&iacute;deo bajo demanda y series de TV a apps de reproducci&oacute;n compatibles. En lugar de cargar una sola URL como M3U, introduces tres credenciales separadas: una URL de servidor, un nombre de usuario y una contrase&ntilde;a.</p>
<p>La API se comunica directamente con el servidor IPTV, lo que da a tu app de reproducci&oacute;n acceso en tiempo real a actualizaciones de canales, datos EPG, TV en diferido y categor&iacute;as de contenido, todo sin necesidad de actualizar o reintroducir URLs.</p>
<div class="blog-info-box"><strong>Consejo:</strong> SecureOnePlan proporciona tanto credenciales Xtream Codes como M3U con cada suscripci&oacute;n. Puedes usar el m&eacute;todo que mejor funcione para tu dispositivo y app preferida.</div>'
        ],
        [
            'id' => 'xtream-vs-m3u',
            'heading' => 'Xtream Codes vs M3U: &iquest;Cu&aacute;l deber&iacute;as usar?',
            'body' => '<p>Ambos m&eacute;todos te conectan a los mismos canales, pero difieren en funcionalidad y compatibilidad con apps:</p>
<p><strong>Ventajas de Xtream Codes:</strong></p>
<ul>
<li>Integraci&oacute;n EPG autom&aacute;tica sin URL de gu&iacute;a independiente</li>
<li>Soporte integrado de catch-up y timeshift</li>
<li>Categor&iacute;as organizadas para TV en directo, Pel&iacute;culas y Series</li>
<li>Carga de canales m&aacute;s r&aacute;pida ya que la app consulta el servidor directamente</li>
<li>Actualizaciones autom&aacute;ticas cuando se a&ntilde;aden nuevos canales</li>
</ul>
<p><strong>Ventajas de M3U:</strong></p>
<ul>
<li>Funciona con una gama m&aacute;s amplia de apps y dispositivos</li>
<li>Compatible con VLC, Kodi y otros reproductores multimedia generales</li>
<li>Configuraci&oacute;n m&aacute;s sencilla: solo una URL para pegar</li>
</ul>
<div class="blog-info-box"><strong>Consejo:</strong> Para la mejor experiencia en TiviMate, IPTV Smarters e IBO Player, usa siempre el m&eacute;todo Xtream Codes. Estas apps est&aacute;n dise&ntilde;adas para aprovechar al m&aacute;ximo las funciones de la API.</div>'
        ],
        [
            'id' => 'setup-xtream',
            'heading' => 'Configuraci&oacute;n paso a paso de Xtream Codes',
            'body' => '<p>Sigue estos pasos para conectarte usando Xtream Codes en cualquier app de reproducci&oacute;n IPTV compatible:</p>
<div class="blog-step"><div class="blog-step-num">1</div><div class="blog-step-body"><h3>Localizar tus credenciales</h3><p>Despu&eacute;s de suscribirte a SecureOnePlan, busca en tu correo electr&oacute;nico tres datos: la URL del servidor (ej. <code>http://provider.com:port</code>), tu nombre de usuario y tu contrase&ntilde;a.</p></div></div>
<div class="blog-step"><div class="blog-step-num">2</div><div class="blog-step-body"><h3>Abrir tu app IPTV</h3><p>Inicia tu app IPTV preferida (TiviMate, Smarters Pro, IBO Player, etc.) y busca la opci&oacute;n para a&ntilde;adir una nueva lista o proveedor.</p></div></div>
<div class="blog-step"><div class="blog-step-num">3</div><div class="blog-step-body"><h3>Seleccionar Xtream Codes API</h3><p>Elige &quot;Xtream Codes&quot; o &quot;Xtream Codes API&quot; como m&eacute;todo de inicio de sesi&oacute;n. No selecciones URL M3U, ya que son dos pantallas de entrada diferentes.</p></div></div>
<div class="blog-step"><div class="blog-step-num">4</div><div class="blog-step-body"><h3>Introducir tus credenciales</h3><p>Escribe o pega la URL del servidor, nombre de usuario y contrase&ntilde;a en los campos correspondientes. Aseg&uacute;rate de que la URL del servidor incluya el n&uacute;mero de puerto (los n&uacute;meros despu&eacute;s de los dos puntos).</p></div></div>
<div class="blog-step"><div class="blog-step-num">5</div><div class="blog-step-body"><h3>Conectar y cargar canales</h3><p>Pulsa &quot;Iniciar sesi&oacute;n&quot; o &quot;A&ntilde;adir&quot;. La app se conectar&aacute; al servidor y cargar&aacute; tu lista de canales, biblioteca VOD y cat&aacute;logo de series. Esto puede tardar de 30 a 90 segundos en la primera carga.</p></div></div>
<div class="blog-warn-box"><strong>Importante:</strong> Introduce la URL del servidor exactamente como se proporciona. No a&ntilde;adas una barra final ni modifiques el n&uacute;mero de puerto. Los errores m&aacute;s comunes incluyen a&ntilde;adir &quot;https&quot; cuando la URL usa &quot;http&quot; u omitir el puerto por completo.</div>'
        ],
        [
            'id' => 'xtream-apps',
            'heading' => 'Mejores apps para inicio de sesi&oacute;n por Xtream Codes',
            'body' => '<p>Estas apps proporcionan la mejor experiencia al conectarse mediante la API de Xtream Codes:</p>
<div class="blog-app-card"><h4>TiviMate</h4><p>El reproductor IPTV m&aacute;s pulido con soporte completo de Xtream Codes. Cuenta con una cuadr&iacute;cula EPG limpia, favoritos, grabaci&oacute;n y vista multipantalla. Se recomienda la versi&oacute;n Premium para m&uacute;ltiples listas.</p><span class="blog-meta">Dispositivos: Android, Firestick, Android TV, Google TV</span></div>
<div class="blog-app-card"><h4>IPTV Smarters Pro</h4><p>App multiplataforma con inicio de sesi&oacute;n nativo por Xtream Codes. Organiza el contenido autom&aacute;ticamente en pesta&ntilde;as de TV en directo, Pel&iacute;culas y Series. Versi&oacute;n gratuita disponible con todas las funciones esenciales.</p><span class="blog-meta">Dispositivos: Android, iOS, Firestick, Windows, Mac, Smart TVs</span></div>
<div class="blog-app-card"><h4>IBO Player / IBO Pro</h4><p>Reproductor ligero popular en Samsung y LG TVs. Admite Xtream Codes con un sistema de activaci&oacute;n por dispositivo. Excelente para usuarios de Smart TV.</p><span class="blog-meta">Dispositivos: Samsung Tizen, LG WebOS, Android, iOS</span></div>
<div class="blog-app-card"><h4>XCIPTV Player</h4><p>Reproductor Android rico en funciones con soporte Xtream Codes, EPG integrado, TV en diferido y controles parentales. Gratuito con funciones premium opcionales.</p><span class="blog-meta">Dispositivos: Android, Firestick, Android TV</span></div>'
        ],
        [
            'id' => 'advanced-settings',
            'heading' => 'Ajustes avanzados de Xtream Codes',
            'body' => '<p>Una vez conectado, estos ajustes pueden mejorar tu experiencia de visualizaci&oacute;n:</p>
<p><strong>User Agent:</strong> Algunas apps te permiten establecer una cadena de user agent personalizada. Si los streams no se reproducen, prueba a cambiar el user agent a una cadena de navegador com&uacute;n o d&eacute;jalo por defecto.</p>
<p><strong>Formato de stream:</strong> Normalmente puedes elegir entre la salida MPEG-TS (.ts) y HLS (.m3u8). Usa TS para la mayor&iacute;a de dispositivos Android y HLS para dispositivos Apple y reproductores web.</p>
<p><strong>Desfase EPG:</strong> Si tu gu&iacute;a de programas muestra horarios incorrectos, ajusta la configuraci&oacute;n de desfase EPG. Esto se mide normalmente en horas y corrige las diferencias de zona horaria.</p>
<p><strong>Tama&ntilde;o del b&uacute;fer:</strong> En apps como TiviMate, puedes ajustar el tama&ntilde;o del b&uacute;fer en los ajustes del reproductor. Aumentar el b&uacute;fer a 3-5 segundos puede reducir las interrupciones de reproducci&oacute;n en conexiones m&aacute;s lentas.</p>
<div class="blog-info-box"><strong>Consejo:</strong> En TiviMate, ve a Ajustes &gt; Reproductor &gt; Tama&ntilde;o del b&uacute;fer y config&uacute;ralo en &quot;Muy grande&quot; si experimentas buffering frecuente. Esto precarga m&aacute;s contenido antes de que comience la reproducci&oacute;n.</div>'
        ],
        [
            'id' => 'xtream-troubleshoot',
            'heading' => 'Soluci&oacute;n de problemas de conexi&oacute;n Xtream Codes',
            'body' => '<p>Si no puedes conectarte o los canales no se cargan, sigue estos pasos de soluci&oacute;n de problemas:</p>
<p><strong>Error &quot;Servidor no encontrado&quot;:</strong> Verifica que la URL del servidor sea correcta, incluyendo el protocolo (http o https) y el n&uacute;mero de puerto. Intenta acceder a la URL en un navegador web; deber&iacute;as ver una p&aacute;gina de respuesta del servidor.</p>
<p><strong>Error &quot;Autenticaci&oacute;n fallida&quot;:</strong> Revisa tu nombre de usuario y contrase&ntilde;a. Son sensibles a may&uacute;sculas/min&uacute;sculas. C&oacute;pialos y p&eacute;galos directamente desde tu correo de bienvenida de SecureOnePlan para evitar errores tipogr&aacute;ficos.</p>
<p><strong>Los canales se cargan pero no se reproducen:</strong> Tu ISP puede estar bloqueando el tr&aacute;fico IPTV. Prueba a conectarte a trav&eacute;s de una VPN para evitar posibles limitaciones. Tambi&eacute;n intenta cambiar el formato de salida de stream en los ajustes de la app.</p>
<p><strong>La app se congela durante el inicio de sesi&oacute;n:</strong> Borra la cach&eacute; y los datos de la app, luego int&eacute;ntalo de nuevo. En Firestick, ve a Ajustes &gt; Aplicaciones &gt; Gestionar aplicaciones instaladas &gt; selecciona tu app &gt; Borrar cach&eacute;.</p>
<p><strong>Solo se carga la TV en directo, no el VOD:</strong> Esto puede ocurrir si el servidor est&aacute; temporalmente sobrecargado. Espera unos minutos y recarga la lista. Si el problema persiste, contacta con el soporte de SecureOnePlan.</p>
<div class="blog-warn-box"><strong>Importante:</strong> Nunca introduzcas tus credenciales IPTV en sitios web o apps en los que no conf&iacute;es. Los sitios de phishing pueden intentar recopilar datos de inicio de sesi&oacute;n. Usa solo las apps recomendadas por tu proveedor.</div>'
        ],
    ],
];
