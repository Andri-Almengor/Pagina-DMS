# Página DMS — desarrollo local (base v22)

Repositorio de desarrollo del rediseño de **Digital Management Systems**. La fuente original es el plugin WordPress `dms-redesign-demo-v22(3).zip`, sin mezclar los rediseños posteriores.

## Para probar en Windows

**Requisitos:** Git y, de preferencia, Python 3. PHP y WordPress no son necesarios para la vista previa.

1. Clona la rama de trabajo una vez (cuando los archivos completos se hayan subido):

   ```powershell
   git clone -b feat/etapa-1-intro-video-v22 https://github.com/Andri-Almengor/Pagina-DMS.git
   cd Pagina-DMS
   ```

2. Haz doble clic en `INICIAR-DMS-LOCAL.bat` o ejecuta `python -m http.server 8765 --directory vista-local` y visita <http://127.0.0.1:8765/>.
3. Para recibir nuevos cambios, ejecuta `ACTUALIZAR-DMS.bat` o:

   ```powershell
   git pull --ff-only
   ```

El servidor local puede permanecer abierto durante un `git pull`: actualiza el navegador con **Ctrl+F5** para forzar los recursos nuevos.

> **Diferencias importantes:** `vista-local/` es una maqueta estática de la portada con contenido de ejemplo. `dms-redesign-demo/` contiene el plugin PHP real, sus plantillas interiores, enlaces WordPress, publicaciones dinámicas y Contact Form 7. Para validar esos flujos se necesita un WordPress local o staging. La maqueta no simula esos servicios reales.

## Estado de esta etapa

- Primer slide: imagen real `header-home.webp` en escritorio **y** móvil, sin video de introducción.
- Segundo slide: imagen original de clientes en escritorio y `clientes-mobile.webp` original en móviles.
- Carga: skeleton de transición; desaparece cuando cargan recursos esenciales o en un tiempo máximo.
- Otros textos y secciones del plugin: se mantienen exactamente como la versión 22.

## Organización

```text
Pagina-DMS/
  dms-redesign-demo/             # Plugin WordPress original v22 y cambios incrementales
    dms-redesign-demo.php
    templates/
    assets/css/
    assets/js/
    assets/images/
  vista-local/                    # Vista HTML + recursos autocontenidos para PC
    index.html
    assets/
  scripts/                       # Comprobaciones y herramientas de desarrollo
  INICIAR-DMS-LOCAL.bat          # Abrir entorno local
  ACTUALIZAR-DMS.bat             # git pull + abrir sitio
  .gitignore
  README.md
```

## Actualizaciones desde GitHub

Este repositorio contiene directamente el código completo, las imágenes y la vista previa. No necesitas descargar ni reemplazar ZIP en cada versión: después de clonar la rama indicada, basta con `git pull --ff-only` o `ACTUALIZAR-DMS.bat`.

**Importante:** mientras se revisa el diseño, trabajamos en la rama `feat/etapa-1-intro-video-v22` y su PR. Cuando se aprueben todas las etapas, se podrá fusionar a `main` y generar el ZIP instalable de WordPress.

## Revisión rápida

Ejecuta `python scripts/verificar_proyecto.py`. Comprueba archivos, recursos y rutas locales sin tocar WordPress ni producción.

## Próximas etapas

Cada ajuste se hará en una rama/PR hasta que apruebes el diseño. El ZIP para producción de WordPress se generará al terminar todos los cambios.
