# Página DMS — desarrollo por etapas

**Base:** versión 22 del plugin \`dms-redesign-demo\` proporcionada por DMS; no se mezclan rediseños posteriores. El objetivo es revisar cada sección con un ZIP ejecutable en Windows antes de empaquetar el plugin final de WordPress.

## Etapa 2 actual: skeleton y carrusel móvil

- Se **eliminó** la introducción de video y su bloqueo de desplazamiento.
- El primer slide abre directamente con las imágenes proporcionadas para escritorio y móvil.
- El slide de clientes vuelve a mostrarse en móvil (la CSS original v22 escondía el segundo slide).
- El segundo slide utiliza la foto de clientes original en escritorio y la versión vertical exacta proporcionada por el usuario en móvil, sin alterar marcas.
- Un skeleton breve ocupa únicamente la fase de carga inicial y se desvanece conforme termina la carga del primer hero y las fuentes (tope aproximado 1,9 s).
- No se inventa ni sustituye texto del sitio. Todas las páginas interiores, publicaciones, Contact Form 7 y login conservan su lógica.

### Archivos de esta etapa

- \`dms-redesign-demo/assets/js/skeleton.js\`
- \`dms-redesign-demo/assets/css/skeleton.css\`
- \`etapa-02/INTEGRACION.md\`

**Contenido completo para PC:** el ZIP \`DMS-Etapa-2-Skeleton-Clientes-Movil-Local.zip\` entregado en ChatGPT contiene el plugin PHP v22 modificado, copia íntegra de las imágenes aportadas, vista estática local y respaldo de v22. Los binarios y la plantilla v22 completa todavía no se han versionado dentro de este repositorio; la implementación comprobable de la etapa está en el ZIP.

**Estado:** PR en borrador, sin modificar \`main\` ni producción. El WordPress instalable se entregará al terminar todas las etapas del rediseño.