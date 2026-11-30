# Instrucciones de integración sobre v22

Archivos de v22 a editar:

1. \`templates/dms-redesign-demo.php\`: incorporar \`assets/css/cinema.css\` después de \`styles.css\`, \`assets/js/cinema.js\` antes de \`main.js\`, y añadir al \`<head>\`:
   \`\`\`html
   <script>if(!matchMedia('(prefers-reduced-motion: reduce)').matches){document.documentElement.classList.add('dms-cinema-start')}</script>
   \`\`\`
2. Inmediatamente después de \`wp_body_open()\` y antes del header, colocar:
   \`\`\`html
   <div id="dms-cinema" class="dms-cinema" aria-label="Introducción audiovisual DMS">
     <video id="dms-cinema-video" class="dms-cinema__video" muted playsinline preload="none" poster="[URL DE hero-intro-desktop.webp]" data-mobile-poster="[URL DE hero-intro-mobile.webp]" aria-hidden="true">
       <source data-src="[URL DE dms-intro-10s.mp4]" type="video/mp4">
     </video>
     <div class="dms-cinema__shade" aria-hidden="true"></div>
     <button type="button" id="dms-cinema-skip" class="dms-cinema__skip" aria-label="Omitir introducción y mostrar el carrusel"><span aria-hidden="true">→</span></button>
   </div>
   \`\`\`
   Las URL deben construirse con \`esc_url($assets_url)\` del template v22.
3. Slide 0: sustituir solo la foto por \`<picture>\` con \`hero-intro-desktop.webp\` y \`hero-intro-mobile.webp\`. **Mantener exactamente el h1 y el botón originales**.
4. Slide 1: mantener \`clientes-dms.webp/png\` de v22 en escritorio y añadir \`clientes-mobile.webp\` bajo \`<source media="(max-width:767px)">\`. No regenerar logotipos.
5. \`assets/js/main.js\` función \`initHeroCarousel\`: quitar el bloqueo móvil que fuerza \`show(0)\` y el \`return\` móvil del click del punto. Pausar el temporizador mientras la clase \`dms-cinema-start\` esté presente y reiniciarlo al evento \`dms:intro-finished\`.
6. Añadir a assets las imágenes originales proporcionadas y el MP4 H.264 optimizado, sin audio. Conservar \`hero-home.jpg\` y \`clientes-dms.png\` originales sin borrarlos.

**No cambiar** array de servicios, textos, datos de clientes, fabricantes, valores, funciones WP_Query, Contact Form 7, URLs, inicio de sesión, pies de página ni plantillas interiores.

El ZIP local de la conversación incluye el resultado exacto aplicado a v22. Este documento permite repetir la modificación sobre el plugin original sin mezclar versiones.
