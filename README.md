# Página DMS · desarrollo por etapas

Este repositorio recibe los cambios **gradualmente**. La base es el plugin original \`dms-redesign-demo-v22(3).zip\`; NO se están integrando los rediseños v23–v26. No se modifica el sitio de producción.

## Etapa 1: introducción cinematográfica

- Se inicia con el video de 10 segundos proporcionado por DMS, pantalla completa, sin audio y con leve zoom.
- Al segundo 5 se desvanece el video y entran, suavemente, el encabezado y el carrusel v22.
- Scroll, teclado de desplazamiento, gesto táctil o control de omitir cancelan la introducción y muestran el carrusel sin saltos.
- Los dos slides siguen presentes; se seleccionan imágenes distintas en móvil y escritorio.
- El texto corporativo original, blog, contacto, login y demás secciones se mantienen tal como aparecen en v22.
- Respeta movimiento reducido y ahorro de datos, y contempla fallos de reproducción.

Los archivos \`etapa-01/cinema.js\` y \`etapa-01/cinema.css\` contienen el comportamiento y estilos aislados. \`etapa-01/INTEGRACION.md\` explica cómo incorporarlos al PHP/JS v22.

**Nota sobre archivos grandes:** el repositorio recién creado no contiene todavía los archivos binarios del plugin original ni el video. El ZIP local completo, entregado en esta conversación, sí contiene el plugin v22, fotos, video y vista previa ejecutable con Windows. Para reconstruir desde este repo, utiliza los originales que proporcionaste; no inventes ni descargues fotografías de terceros.

La versión de WordPress instalable en producción se preparará **al terminar todas las etapas**, como solicitaste.
