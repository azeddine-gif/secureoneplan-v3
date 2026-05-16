<?php return [
    'title' => 'Configurar IPTV en MAG Box 2026 | Gu&iacute;a Portal',
    'h1' => 'Configurar <span>IPTV en MAG Box</span> &mdash; Gu&iacute;a de configuraci&oacute;n del portal',
    'description' => 'Gu&iacute;a completa para configurar IPTV en dispositivos MAG Box en 2026. Configura la URL del portal, gestiona ajustes y empieza a ver con instrucciones paso a paso.',
    'keywords' => 'MAG Box IPTV, configurar MAG Box, URL portal IPTV, MAG 254 IPTV, MAG 322 configuraci&oacute;n, portal MAG Box, Infomir MAG IPTV Espa&ntilde;a',
    'toc' => [
        ['about-mag', 'Acerca de los dispositivos MAG Box'],
        ['initial-setup', 'Configuraci&oacute;n inicial del MAG Box'],
        ['configure-portal', 'Configurar la URL del portal IPTV'],
        ['navigate-interface', 'Navegar por la interfaz del MAG Box'],
        ['advanced-settings', 'Ajustes avanzados del MAG Box'],
        ['mag-troubleshooting', 'Soluci&oacute;n de problemas MAG Box'],
    ],
    'sections' => [
        [
            'id' => 'about-mag',
            'heading' => 'Acerca de los dispositivos MAG Box para IPTV',
            'body' => '<p>Los MAG Box son decodificadores IPTV dise&ntilde;ados espec&iacute;ficamente para este fin, fabricados por Infomir. Est&aacute;n entre los dispositivos de hardware m&aacute;s fiables y utilizados para streaming IPTV en todo el mundo. A diferencia de los dispositivos de streaming de prop&oacute;sito general, los MAG Box est&aacute;n dise&ntilde;ados exclusivamente para IPTV, lo que significa que ofrecen rendimiento optimizado y un proceso de configuraci&oacute;n directo.</p>
<p>Los modelos populares de MAG Box incluyen el MAG 254, MAG 256, MAG 322, MAG 324, MAG 420 y la nueva serie MAG 524. Cada modelo admite diferentes resoluciones de v&iacute;deo y caracter&iacute;sticas, pero el proceso de configuraci&oacute;n es similar en todos los modelos.</p>
<div class="blog-info-box"><strong>C&oacute;mo funcionan los MAG Box:</strong> A diferencia de los reproductores IPTV basados en apps, los MAG Box se conectan a un portal IPTV usando una URL de servidor. El portal proporciona la lista de canales, el EPG y la interfaz de contenido. Tu proveedor IPTV (como SecureOnePlan) aloja este portal, y t&uacute; simplemente apuntas tu MAG Box hacia &eacute;l.</div>
<div class="blog-app-card"><strong>Serie MAG Box</strong><br>Fabricante: Infomir<br>Sistema operativo: Basado en Linux (middleware Ministra/Stalker)<br>M&eacute;todo de configuraci&oacute;n: Configuraci&oacute;n de URL de portal<br>Ideal para: Streaming IPTV dedicado con m&aacute;xima estabilidad</div>'
        ],
        [
            'id' => 'initial-setup',
            'heading' => 'Configuraci&oacute;n inicial del hardware MAG Box',
            'body' => '<p>Antes de configurar el portal IPTV, necesitas configurar f&iacute;sicamente tu MAG Box y conectarlo a tu red.</p>
<div class="blog-step"><div class="blog-step-num">1</div><div class="blog-step-body"><h3>Desembalar y conectar</h3><p>Saca el MAG Box de su embalaje. Conecta el cable HDMI del MAG Box a tu TV. Enchuf el adaptador de corriente y conecta un cable ethernet desde tu router al MAG Box. Aunque algunos modelos admiten Wi-Fi, se recomienda encarecidamente ethernet para un streaming IPTV estable.</p></div></div>
<div class="blog-step"><div class="blog-step-num">2</div><div class="blog-step-body"><h3>Encender el dispositivo</h3><p>Enciende tu TV y selecciona la entrada HDMI correcta. Enciende el MAG Box. El dispositivo arrancar&aacute; y mostrar&aacute; la pantalla de carga. El primer arranque puede tardar uno o dos minutos.</p></div></div>
<div class="blog-step"><div class="blog-step-num">3</div><div class="blog-step-body"><h3>Anotar tu direcci&oacute;n MAC</h3><p>Durante el proceso de arranque o en los ajustes del dispositivo, anota la direcci&oacute;n MAC de tu MAG Box. Normalmente tambi&eacute;n est&aacute; impresa en una pegatina en la parte inferior del dispositivo. Tu proveedor IPTV necesita esta direcci&oacute;n MAC para activar tu suscripci&oacute;n. Env&iacute;a esta direcci&oacute;n MAC a SecureOnePlan si a&uacute;n no lo has hecho.</p></div></div>
<div class="blog-step"><div class="blog-step-num">4</div><div class="blog-step-body"><h3>Verificar la conexi&oacute;n de red</h3><p>Una vez que el MAG Box arranque, ve a <strong>Ajustes &gt; Red</strong> y confirma que tu dispositivo tiene una conexi&oacute;n a internet activa. Deber&iacute;as ver una direcci&oacute;n IP asignada a tu dispositivo.</p></div></div>
<div class="blog-info-box"><strong>Importante:</strong> Muchos proveedores IPTV, incluido SecureOnePlan, requieren la direcci&oacute;n MAC de tu MAG Box para incluir tu dispositivo en la lista blanca de su servidor. Aseg&uacute;rate de proporcionar esta direcci&oacute;n MAC al contratar tu suscripci&oacute;n o a trav&eacute;s del soporte al cliente.</div>'
        ],
        [
            'id' => 'configure-portal',
            'heading' => 'Configurar la URL del portal IPTV en MAG Box',
            'body' => '<p>La URL del portal es el punto de conexi&oacute;n entre tu MAG Box y el servidor de tu proveedor IPTV. Este es el paso de configuraci&oacute;n m&aacute;s importante.</p>
<div class="blog-step"><div class="blog-step-num">1</div><div class="blog-step-body"><h3>Acceder a Ajustes del sistema</h3><p>Desde el men&uacute; principal del MAG Box, ve a <strong>Ajustes</strong> (o <strong>Ajustes del sistema</strong> dependiendo de tu versi&oacute;n de firmware). Navega a <strong>Servidores</strong> o <strong>Portales</strong>.</p></div></div>
<div class="blog-step"><div class="blog-step-num">2</div><div class="blog-step-body"><h3>Introducir la URL del Portal 1</h3><p>En el campo <strong>URL Portal 1</strong>, introduce la direcci&oacute;n del portal proporcionada por SecureOnePlan. La URL del portal suele tener este aspecto: <strong>http://portal.example.com/c/</strong>. Aseg&uacute;rate de introducirla exactamente como se proporciona, incluyendo las barras finales o rutas.</p></div></div>
<div class="blog-step"><div class="blog-step-num">3</div><div class="blog-step-body"><h3>Establecer nombre del Portal 1 (Opcional)</h3><p>En el campo <strong>Nombre Portal 1</strong>, introduce un nombre descriptivo como <strong>SecureOnePlan</strong>. Esto ayuda a identificar el portal si a&ntilde;ades m&uacute;ltiples portales m&aacute;s adelante.</p></div></div>
<div class="blog-step"><div class="blog-step-num">4</div><div class="blog-step-body"><h3>Guardar y reiniciar</h3><p>Pulsa <strong>OK</strong> o <strong>Guardar</strong> para almacenar los ajustes del portal. El MAG Box te pedir&aacute; que reinicies. Selecciona <strong>S&iacute;</strong> para reiniciar el dispositivo y aplicar la nueva configuraci&oacute;n del portal.</p></div></div>
<div class="blog-step"><div class="blog-step-num">5</div><div class="blog-step-body"><h3>Conectar a tu servicio IPTV</h3><p>Despu&eacute;s de reiniciar, el MAG Box se conectar&aacute; autom&aacute;ticamente a la URL del portal. Si tu direcci&oacute;n MAC ha sido registrada con tu proveedor, el portal se cargar&aacute; y mostrar&aacute; tu lista de canales y biblioteca de contenido.</p></div></div>
<div class="blog-info-box"><strong>Portal 2:</strong> Los MAG Box admiten una segunda URL de portal. Esto es &uacute;til para a&ntilde;adir un portal de respaldo o un servicio IPTV secundario. Puedes cambiar entre portales desde el men&uacute; de ajustes del MAG Box.</div>'
        ],
        [
            'id' => 'navigate-interface',
            'heading' => 'Navegar por la interfaz IPTV del MAG Box',
            'body' => '<p>Una vez conectado a tu portal IPTV, el MAG Box presenta una interfaz limpia dise&ntilde;ada para la navegaci&oacute;n con mando a distancia. Aqu&iacute; te explicamos c&oacute;mo usar las funciones principales:</p>
<h3>TV en directo</h3>
<p>Selecciona <strong>TV</strong> desde el men&uacute; principal para acceder a los canales en directo. Los canales est&aacute;n organizados en categor&iacute;as (Deportes, Noticias, Entretenimiento, Pel&iacute;culas, etc.). Usa las flechas arriba y abajo del mando para explorar canales, y pulsa OK para seleccionar. El n&uacute;mero de canal y la informaci&oacute;n del programa actual se muestran en pantalla.</p>
<h3>Gu&iacute;a electr&oacute;nica de programas</h3>
<p>Pulsa el bot&oacute;n <strong>EPG</strong> en tu mando MAG (o navega a la secci&oacute;n EPG) para ver la programaci&oacute;n. La gu&iacute;a muestra los programas actuales y pr&oacute;ximos para cada canal, permiti&eacute;ndote planificar tu visualizaci&oacute;n.</p>
<h3>V&iacute;deo bajo demanda</h3>
<p>Selecciona <strong>Videoclub</strong> o <strong>VOD</strong> desde el men&uacute; principal para explorar la biblioteca de pel&iacute;culas y series bajo demanda. El contenido est&aacute; organizado por g&eacute;nero, a&ntilde;o de estreno y popularidad. Selecciona cualquier t&iacute;tulo para ver detalles e iniciar la reproducci&oacute;n.</p>
<h3>Favoritos</h3>
<p>Mientras ves un canal, pulsa el bot&oacute;n de estrella o favoritos en tu mando para a&ntilde;adirlo a tu lista de favoritos. Accede a tus favoritos desde el men&uacute; principal para acceso r&aacute;pido a tus canales m&aacute;s vistos.</p>
<div class="blog-info-box"><strong>Atajos del mando:</strong> La mayor&iacute;a de los mandos MAG tienen botones dedicados para acciones comunes &mdash; CH+/CH- para cambiar de canal, VOL+/VOL- para volumen, INFO para detalles del programa actual y BACK para volver a la pantalla anterior.</div>'
        ],
        [
            'id' => 'advanced-settings',
            'heading' => 'Ajustes avanzados del MAG Box',
            'body' => '<p>Afina tu MAG Box para un rendimiento &oacute;ptimo con estas opciones de configuraci&oacute;n avanzada:</p>
<h3>Ajustes de salida de v&iacute;deo</h3>
<ul>
<li><strong>Resoluci&oacute;n:</strong> Ve a Ajustes &gt; V&iacute;deo para configurar la resoluci&oacute;n de salida. Haz que coincida con la resoluci&oacute;n de tu TV (1080p para Full HD, 2160p para 4K en modelos compatibles).</li>
<li><strong>Relaci&oacute;n de aspecto:</strong> Configura en <strong>16:9 Auto</strong> para TVs panor&aacute;micos. Usa 4:3 solo para pantallas antiguas de definici&oacute;n est&aacute;ndar.</li>
<li><strong>Resoluci&oacute;n de gr&aacute;ficos:</strong> Configura para que coincida con tu resoluci&oacute;n de salida de v&iacute;deo para los men&uacute;s y EPG m&aacute;s n&iacute;tidos en pantalla.</li>
</ul>
<h3>Ajustes de red</h3>
<ul>
<li><strong>Ethernet:</strong> Para la mejor estabilidad, usa siempre una conexi&oacute;n ethernet por cable. Ve a Ajustes &gt; Red para verificar el estado de tu conexi&oacute;n.</li>
<li><strong>Configuraci&oacute;n Wi-Fi:</strong> Si ethernet no es posible, navega a Ajustes &gt; Red &gt; Wi-Fi y selecciona tu red inal&aacute;mbrica. Introduce tu contrase&ntilde;a Wi-Fi y con&eacute;ctate.</li>
<li><strong>Servidor NTP:</strong> Configura el servidor NTP (hora) para asegurar horarios EPG precisos. Usa <strong>pool.ntp.org</strong> o tu servidor de hora local.</li>
</ul>
<h3>Zona horaria</h3>
<p>Ve a Ajustes &gt; Zona horaria y selecciona tu regi&oacute;n correcta. Los ajustes de zona horaria incorrectos har&aacute;n que la programaci&oacute;n del EPG muestre horarios err&oacute;neos.</p>'
        ],
        [
            'id' => 'mag-troubleshooting',
            'heading' => 'Soluci&oacute;n de problemas del MAG Box IPTV',
            'body' => '<h3>Error al cargar portal / Pantalla en negro tras arranque</h3>
<ul>
<li>Verifica que la URL del portal est&eacute; introducida correctamente sin espacios extra o caracteres faltantes</li>
<li>Confirma que tu direcci&oacute;n MAC ha sido registrada con tu proveedor IPTV</li>
<li>Comprueba tu conexi&oacute;n a internet en Ajustes &gt; Red</li>
<li>Intenta reiniciar el MAG Box desenchuf&aacute;ndolo durante 30 segundos y volvi&eacute;ndolo a encender</li>
</ul>
<h3>No aparecen canales</h3>
<ul>
<li>Tu direcci&oacute;n MAC puede no estar activada en el servidor. Contacta con el soporte de SecureOnePlan con tu direcci&oacute;n MAC para verificar la activaci&oacute;n.</li>
<li>El servidor del portal puede estar en mantenimiento. Espera unos minutos e int&eacute;ntalo de nuevo.</li>
<li>Realiza un reinicio completo del MAG Box desde el men&uacute; del sistema.</li>
</ul>
<h3>Buffering o congelaci&oacute;n durante la reproducci&oacute;n</h3>
<ul>
<li>Cambia de Wi-Fi a una conexi&oacute;n ethernet por cable</li>
<li>Ejecuta un test de velocidad desde otro dispositivo para verificar tu velocidad de internet</li>
<li>Reduce temporalmente la resoluci&oacute;n de salida de v&iacute;deo para comprobar si el problema est&aacute; relacionado con el ancho de banda</li>
<li>Prueba un canal diferente para determinar si el problema es espec&iacute;fico de un canal</li>
</ul>
<h3>El mando a distancia no responde</h3>
<ul>
<li>Reemplaza las pilas de tu mando MAG</li>
<li>Aseg&uacute;rate de que haya l&iacute;nea de visi&oacute;n directa entre el mando y el sensor infrarrojo del MAG Box</li>
<li>Intenta emparejar el mando de nuevo si tu modelo usa Bluetooth</li>
</ul>
<div class="blog-info-box"><strong>Soporte especializado:</strong> SecureOnePlan ofrece soporte dedicado para la configuraci&oacute;n de MAG Box. Si necesitas ayuda para configurar tu URL de portal o solucionar problemas de conectividad, contacta con el equipo de soporte para asistencia espec&iacute;fica para tu modelo de MAG Box.</div>'
        ],
    ],
];
