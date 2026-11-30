@echo off
setlocal
cd /d "%~dp0"
if not exist ".git" (
  echo.
  echo Esta carpeta aun no es un clon Git.
  echo Ejecuta primero PUBLICAR-REPO-UNA-VEZ.bat o clona la rama del repositorio.
  echo.
  pause
  exit /b 1
)
where git >nul 2>&1
if errorlevel 1 (
  echo Instala Git para Windows: https://git-scm.com/download/win
  pause
  exit /b 1
)
echo Actualizando Pagina-DMS desde GitHub...
git pull --ff-only
if errorlevel 1 (
  echo No se pudo actualizar. Revisa tus cambios locales o el estado de Git.
  pause
  exit /b 1
)
echo.
echo Actualizacion correcta. Recarga el navegador con Ctrl+F5.
pause
exit /b 0
