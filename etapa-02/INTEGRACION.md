# Etapa 2 — Integración real sobre v22

Este cambio **reemplaza** la etapa 1 del video; no deben cargarse \`cinema.js\`, \`cinema.css\` ni el video \`dms-intro-10s.mp4\`.

El ZIP local de esta conversación contiene el código original v22 ya editado. Para aplicar el cambio manualmente:

1. Copiar \`dms-redesign-demo/assets/js/skeleton.js\` y \`assets/css/skeleton.css\` a la carpeta del plugin original.
2. En \`templates/dms-redesign-demo.php\`, añadir tras el CSS original:
   \`\`\`php
   <link rel="stylesheet" href="<?php echo esc_url($assets_url); ?>css/skeleton.css">
   \`\`\`
3. En el inicio de \`<head>\` usar esta clase de mejora progresiva y guardia:
   \`\`\`html
   <script>
   document.documentElement.classList.add('dms-skeleton-loading');
   window.setTimeout(function(){document.documentElement.classList.remove('dms-skeleton-loading');},3500);
   </script>
   \`\`\`
4. Después de \`wp_body_open()\` y **antes** del header de v22, insertar el skeleton (estructura semántica solo decorativa):
   \`\`\`html
   <div id="dms-skeleton" class="dms-skeleton" aria-hidden="true">
    <div class="dms-skeleton__header"><div class="dms-skeleton__container"><span class="dms-skeleton__logo dms-skeleton__bar"></span><div class="dms-skeleton__nav"><span class="dms-skeleton__bar"></span><span class="dms-skeleton__bar"></span><span class="dms-skeleton__bar"></span><span class="dms-skeleton__bar"></span></div></div></div>
    <div class="dms-skeleton__hero"><div class="dms-skeleton__container dms-skeleton__hero-inner"><div class="dms-skeleton__copy"><span class="dms-skeleton__bar dms-skeleton__eyebrow"></span><span class="dms-skeleton__bar dms-skeleton__title"></span><span class="dms-skeleton__bar dms-skeleton__title"></span><span class="dms-skeleton__bar dms-skeleton__title dms-skeleton__title--short"></span><span class="dms-skeleton__bar dms-skeleton__subtitle"></span><span class="dms-skeleton__bar dms-skeleton__cta"></span></div><div class="dms-skeleton__visual"><span class="dms-skeleton__visual-grid"></span></div></div></div>
   </div>
   \`\`\`
5. En el footer de la plantilla, cargar \`skeleton.js\` **antes de** \`main.js\`:
   \`\`\`php
   <script defer src="<?php echo esc_url($assets_url); ?>js/skeleton.js"></script>
   \`\`\`
6. El carrusel usa \`<picture>\` con \`<source media="(max-width: 767px)" srcset=".../hero-intro-mobile.webp">\` en la primera imagen, y \`clientes-mobile.webp\` en la segunda. En escritorio usar el WebP original \`clientes-dms.webp\`. Los archivos originales son \`movil.webp\` y \`Clientes movil.webp\`, ambos dentro del ZIP de entrega.
7. Eliminar de \`assets/js/main.js\` la condición \`document.documentElement.classList.contains('dms-cinema-start')\` y el listener \`dms:intro-finished\`. Mantener el carrusel activado en móvil; las excepciones CSS están en \`skeleton.css\`.

Todas las cadenas corporativas, consultas WordPress, permisos, Contact Form 7, login y páginas interiores se mantienen. No se publica en producción todavía.

## QA de la entrega local

- PHP y JS sin errores de sintaxis
- 320, 375, 768, 1024, 1440 y 1920 px: sin desbordamiento horizontal
- Carrusel móvil slide 2: imagen vertical 1143 × 2048 visible y completa
- Sin errores JS en Chromium de validación local con HTML y recursos integrados
- La validación de WordPress y contacto real continúa pendiente de staging