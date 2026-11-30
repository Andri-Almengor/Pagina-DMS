DMS Redesign v0.9.0
===================

Plugin WordPress para el rediseño público de Digital Management Systems, S.A.
Continúa usando WordPress como CMS y no sustituye publicaciones, usuarios,
roles, permisos, medios ni autenticación.

Cambios principales de v0.9.0
-----------------------------
- Corrige la causa de contenido invisible en /contacto/, /blog/, /login/ y
  detalle: interior.js ahora se carga correctamente y las animaciones son
  mejora progresiva (el contenido permanece visible si JavaScript falla).
- Elimina el capturador global de wheel que usaba preventDefault() y restaura
  scroll nativo para rueda, touchpad, teclado y touch.
- Refuerza la resolución directa de /blog/, /contacto/ y /login/ incluso si
  Bluehost/permalinks/caché no marcan is_page() como se esperaba.
- Contact Form 7: prioriza el formulario histórico ID 1474; si el ID cambia,
  busca conservadoramente un formulario Contacto y fuerza la carga de assets
  de CF7 porque el shortcode está en una plantilla del plugin.
- Si CF7 no está disponible o no hay un formulario válido, conserva un
  formulario de respaldo mediante wp_mail sin afectar WordPress.
- Mejora la presentación de CF7 (inputs, textarea, select, focus, estados,
  errores, submit y respuesta) sin reemplazar su funcionalidad.
- El mapa permanece no interactivo por defecto para no capturar el scroll y
  se activa explícitamente con “Interactuar con el mapa”.
- Agrega enlaces oficiales externos a los ocho fabricantes, con target=_blank
  y rel=noopener noreferrer, manteniendo descripciones publicadas por DMS.
- Usa filemtime para versionar CSS/JS interiores y el CSS/JS principal del Home.
- Añade wp_head(), wp_body_open() y wp_footer() al Home del rediseño para una
  integración WordPress más correcta.
- Añade ajustes responsive para formulario, mapa, artículos, fabricantes,
  toolbar de novedades, login y pantallas de 320–1024 px.
- Mantiene últimas 3 novedades dinámicas mediante WP_Query y el archivo /blog/
  paginado, con búsqueda y categoría.

Rutas administradas
-------------------
/               Home cuando la página usa “DMS Redesign — Home”.
/blog/          Archivo de novedades WordPress.
/contacto/      Contacto + mapa + Contact Form 7.
/login/         Login real de WordPress.
Permalinks post Detalle editorial de entradas WordPress.

Contact Form 7
--------------
El plugin intenta reutilizar primero [contact-form-7 id="1474"]. Si ese registro
ya no existe, busca un formulario cuyo título/slug contenga “contact/contacto”;
si solo existe uno, lo utiliza. No se modifican destinatarios, SMTP, reCAPTCHA,
validaciones ni automatizaciones de Contact Form 7.

Instalación
-----------
WordPress > Plugins > Añadir nuevo > Subir plugin > seleccionar ZIP.
WordPress puede solicitar reemplazar la versión anterior: confirmar reemplazo.


DMS Redesign v0.10.0 / paquete v10
- Corrige scroll nativo de rueda/touchpad en Home aislando JS/CSS del tema antiguo.
- Elimina reglas base que ocultaban la barra de scroll y restauran overflow/touch-action normales.
- Hace visible la navegación principal desde 1024px y mejora proporciones del Logo.png.
- Compacta la sección Soluciones: la tarjeta derecha ya no se estira a la altura de las seis pestañas.
- Mantiene menú móvil, animaciones, WordPress, Blog, Contacto, Login y publicaciones existentes.
