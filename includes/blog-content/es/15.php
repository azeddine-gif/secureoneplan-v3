<?php return [
    'title' => 'Tutorial configuraci&oacute;n EPG IPTV 2026 | Gu&iacute;a programas',
    'h1' => 'IPTV <span>Gu&iacute;a EPG</span> Tutorial de configuraci&oacute;n',
    'description' => 'Aprende a configurar la Gu&iacute;a Electr&oacute;nica de Programas (EPG) para IPTV. Configura datos de la gu&iacute;a TV en TiviMate, Smarters y otras apps.',
    'keywords' => 'configurar EPG IPTV, Gu&iacute;a Electr&oacute;nica Programas IPTV, tutorial gu&iacute;a EPG, gu&iacute;a TV IPTV, configurar EPG XML, gu&iacute;a programas IPTV Espa&ntilde;a',
    'toc' => [
        ['what-is-epg', '&iquest;Qu&eacute; es el EPG?'],
        ['epg-sources', 'Fuentes de datos EPG'],
        ['setup-epg', 'Configurar EPG en apps populares'],
        ['fix-epg-issues', 'Solucionar problemas de EPG'],
        ['epg-tips', 'Consejos y trucos del EPG'],
    ],
    'sections' => [
        [
            'id' => 'what-is-epg',
            'heading' => '&iquest;Qu&eacute; es el EPG y por qu&eacute; lo necesitas?',
            'body' => '<p>EPG son las siglas de Gu&iacute;a Electr&oacute;nica de Programas (Electronic Program Guide). Es la gu&iacute;a de TV en pantalla que te muestra lo que se est&aacute; emitiendo actualmente, lo que viene a continuaci&oacute;n y la programaci&oacute;n completa de cada canal. Sin EPG, solo ves nombres de canales; con EPG, obtienes una disposici&oacute;n familiar en cuadr&iacute;cula que muestra t&iacute;tulos de programas, descripciones, horarios y g&eacute;neros.</p>
<p>Un EPG correctamente configurado transforma la experiencia IPTV. En lugar de cambiar de canal a ciegas, puedes explorar la programaci&oacute;n, configurar recordatorios para pr&oacute;ximos programas y usar funciones de catch-up para ver programas ya emitidos.</p>
<p><strong>Lo que incluyen los datos EPG:</strong></p>
<ul>
<li>T&iacute;tulos de programas y nombres de episodios</li>
<li>Horarios de inicio y fin de cada programa</li>
<li>Descripciones breves y categor&iacute;as de g&eacute;nero</li>
<li>N&uacute;meros de episodio para contenido de series</li>
<li>Im&aacute;genes y p&oacute;sters de programas (en apps compatibles)</li>
</ul>
<div class="blog-info-box"><strong>Consejo:</strong> Las suscripciones de SecureOnePlan incluyen datos EPG autom&aacute;ticamente. Cuando te conectas usando Xtream Codes, la gu&iacute;a se carga sin ninguna configuraci&oacute;n adicional. Los usuarios de M3U pueden necesitar a&ntilde;adir la URL del EPG por separado.</div>'
        ],
        [
            'id' => 'epg-sources',
            'heading' => '&iquest;De d&oacute;nde provienen los datos EPG?',
            'body' => '<p>Los datos EPG se entregan a tu app IPTV a trav&eacute;s de un archivo XML o XMLTV alojado en l&iacute;nea. Tu proveedor IPTV genera estos datos y te proporciona una URL para cargarlos en tu app de reproducci&oacute;n.</p>
<p><strong>EPG del proveedor (recomendado):</strong> Tu servicio IPTV proporciona una URL de EPG que coincide con tu lista de canales. Esta es la opci&oacute;n m&aacute;s fiable porque los IDs de canal est&aacute;n premapeados con los datos de la gu&iacute;a. SecureOnePlan proporciona esta URL en tu correo de bienvenida.</p>
<p><strong>Fuentes EPG de terceros:</strong> Algunos usuarios complementan el EPG de su proveedor con fuentes externas para una mejor cobertura de canales regionales espec&iacute;ficos. Estas requieren mapeo manual de canal a EPG en tu app.</p>
<p><strong>C&oacute;mo funciona la carga del EPG:</strong></p>
<div class="blog-step"><div class="blog-step-num">1</div><div class="blog-step-body"><h3>Descarga inicial</h3><p>Cuando a&ntilde;ades una URL de EPG, tu app descarga el archivo XML. Este archivo puede ser grande (50-200MB) dependiendo de cu&aacute;ntos canales y d&iacute;as de datos cubre.</p></div></div>
<div class="blog-step"><div class="blog-step-num">2</div><div class="blog-step-body"><h3>An&aacute;lisis y mapeo</h3><p>La app empareja cada canal de tu lista con la entrada EPG correspondiente usando IDs de canal. Los canales emparejados muestran informaci&oacute;n de programas en la gu&iacute;a.</p></div></div>
<div class="blog-step"><div class="blog-step-num">3</div><div class="blog-step-body"><h3>Actualizaci&oacute;n autom&aacute;tica</h3><p>La mayor&iacute;a de las apps actualizan los datos EPG peri&oacute;dicamente (cada 12-24 horas) para mantener la gu&iacute;a actualizada. Tambi&eacute;n puedes activar una actualizaci&oacute;n manual en los ajustes de la app.</p></div></div>
<div class="blog-warn-box"><strong>Importante:</strong> Los archivos EPG son grandes. La descarga inicial puede tardar varios minutos en conexiones m&aacute;s lentas. No cierres la app durante la primera sincronizaci&oacute;n del EPG o tendr&aacute;s que empezar de nuevo.</div>'
        ],
        [
            'id' => 'setup-epg',
            'heading' => 'C&oacute;mo configurar el EPG en apps IPTV populares',
            'body' => '<p>El proceso de configuraci&oacute;n del EPG var&iacute;a seg&uacute;n la app. Aqu&iacute; te explicamos c&oacute;mo configurarlo en los reproductores IPTV m&aacute;s populares:</p>
<p><strong>TiviMate:</strong></p>
<div class="blog-step"><div class="blog-step-num">1</div><div class="blog-step-body"><h3>M&eacute;todo Xtream Codes</h3><p>Si te conectaste por Xtream Codes, el EPG se carga autom&aacute;ticamente. Ve a Ajustes &gt; EPG y confirma que la &quot;Fuente EPG&quot; est&aacute; configurada con tu proveedor. Establece el intervalo de actualizaci&oacute;n en 12 horas.</p></div></div>
<div class="blog-step"><div class="blog-step-num">2</div><div class="blog-step-body"><h3>M&eacute;todo M3U</h3><p>Ve a Ajustes &gt; Listas &gt; selecciona tu lista &gt; EPG. Pulsa &quot;A&ntilde;adir fuente EPG&quot; y pega la URL del EPG de SecureOnePlan. Pulsa &quot;Actualizar EPG&quot; para activar la primera descarga.</p></div></div>
<p><strong>IPTV Smarters Pro:</strong></p>
<ul>
<li>Xtream Codes: El EPG se carga autom&aacute;ticamente durante el inicio de sesi&oacute;n. No se necesita configuraci&oacute;n adicional.</li>
<li>M3U: Al a&ntilde;adir la lista, hay un campo para &quot;URL de EPG&quot;. Pega tu URL de gu&iacute;a all&iacute;. Si lo omitiste durante la configuraci&oacute;n, ve a Ajustes &gt; EPG y a&ntilde;&aacute;delo.</li>
</ul>
<p><strong>IBO Player:</strong></p>
<ul>
<li>El EPG se configura a trav&eacute;s del portal de activaci&oacute;n web (iboplayerpro.com). Introduce tu URL de EPG en el campo correspondiente al activar tu dispositivo.</li>
</ul>
<p><strong>Kodi (PVR IPTV Simple Client):</strong></p>
<ul>
<li>Ve a Complementos &gt; PVR IPTV Simple Client &gt; Configurar &gt; Ajustes EPG. Establece la &quot;URL XMLTV&quot; con tu enlace EPG y activa &quot;Cachear datos EPG&quot;.</li>
</ul>'
        ],
        [
            'id' => 'fix-epg-issues',
            'heading' => 'Solucionar problemas comunes del EPG',
            'body' => '<p>Los problemas de EPG est&aacute;n entre los problemas IPTV m&aacute;s frecuentemente reportados. Aqu&iacute; tienes soluciones para los m&aacute;s comunes:</p>
<p><strong>El EPG muestra &quot;Sin informaci&oacute;n&quot; en todos los canales:</strong></p>
<ul>
<li>Verifica que la URL del EPG sea correcta y accesible (intenta abrirla en un navegador)</li>
<li>Fuerza una actualizaci&oacute;n manual del EPG en los ajustes de tu app</li>
<li>Espera 5-10 minutos despu&eacute;s de a&ntilde;adir la URL; los archivos EPG grandes tardan en analizarse</li>
<li>Si usas M3U, aseg&uacute;rate de que la URL del EPG coincida con el proveedor de tu lista de canales</li>
</ul>
<p><strong>El EPG muestra horarios incorrectos:</strong></p>
<ul>
<li>Comprueba los ajustes de zona horaria de tu dispositivo; deben estar configurados correctamente</li>
<li>En tu app IPTV, busca un ajuste de &quot;Desfase EPG&quot; o &quot;Compensaci&oacute;n horaria EPG&quot;</li>
<li>Ajusta el desfase en incrementos de 1 hora hasta que los horarios coincidan con tu hora local</li>
<li>Activa la detecci&oacute;n autom&aacute;tica de zona horaria en tu dispositivo si est&aacute; disponible</li>
</ul>
<p><strong>El EPG funciona para algunos canales pero no para otros:</strong></p>
<ul>
<li>Esto ocurre cuando los IDs de canal en la lista no coinciden con los datos EPG</li>
<li>Algunas apps (TiviMate, OTT Navigator) te permiten asignar manualmente fuentes EPG a canales individuales</li>
<li>Contacta con el soporte de SecureOnePlan con los nombres de los canales sin informaci&oacute;n para que lo investiguen</li>
</ul>
<p><strong>El EPG deja de actualizarse:</strong></p>
<ul>
<li>Borra la cach&eacute; de la app y fuerza una nueva descarga del EPG</li>
<li>Comprueba que el intervalo de actualizaci&oacute;n autom&aacute;tica est&eacute; configurado (recomendado: cada 12 horas)</li>
<li>Reinicia tu dispositivo y vuelve a abrir la app</li>
</ul>
<div class="blog-warn-box"><strong>Importante:</strong> Si tu EPG deja de funcionar repentinamente en todos los canales, es posible que el servidor EPG est&eacute; temporalmente ca&iacute;do. Espera una hora e intenta actualizar de nuevo antes de hacer cambios en la configuraci&oacute;n.</div>'
        ],
        [
            'id' => 'epg-tips',
            'heading' => 'Consejos y trucos del EPG para una mejor experiencia',
            'body' => '<p>Una vez que tu EPG est&eacute; funcionando, estos consejos te ayudar&aacute;n a sacarle el m&aacute;ximo partido:</p>
<p><strong>Usa la vista de cuadr&iacute;cula:</strong> La mayor&iacute;a de las apps IPTV ofrecen tanto una lista simple de canales como una vista de cuadr&iacute;cula EPG. La vista de cuadr&iacute;cula muestra m&uacute;ltiples canales y franjas horarias simult&aacute;neamente, facilitando mucho encontrar algo para ver.</p>
<p><strong>Programa la actualizaci&oacute;n del EPG durante la noche:</strong> Programa las actualizaciones del EPG durante las horas en las que no est&eacute;s viendo. Las actualizaciones grandes del EPG pueden ralentizar brevemente la app e interrumpir la reproducci&oacute;n.</p>
<p><strong>Usa b&uacute;squeda y filtros:</strong> Apps como TiviMate te permiten buscar en el EPG por nombre de programa. Si quieres saber cu&aacute;ndo se emite un programa o pel&iacute;cula espec&iacute;fica, usa la funci&oacute;n de b&uacute;squeda en lugar de desplazarte por la cuadr&iacute;cula.</p>
<p><strong>Los canales favoritos aparecen primero:</strong> A&ntilde;ade tus canales m&aacute;s vistos a favoritos. En la cuadr&iacute;cula EPG, los favoritos normalmente se muestran arriba del todo, por lo que no necesitas desplazarte entre cientos de canales.</p>
<p><strong>Activa los indicadores de catch-up:</strong> Los canales con soporte de catch-up suelen estar marcados con un icono especial en el EPG. Esto te indica que puedes retroceder y ver programas que ya se emitieron, una funci&oacute;n especialmente &uacute;til para deportes y eventos en directo.</p>
<div class="blog-info-box"><strong>Consejo:</strong> En TiviMate, mant&eacute;n pulsado un programa futuro en el EPG para configurar un recordatorio. La app te notificar&aacute; cuando el programa est&eacute; a punto de empezar, para que nunca te pierdas tus programas favoritos.</div>'
        ],
    ],
];
