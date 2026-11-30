@echo off
setlocal
cd /d "%~dp0"
echo.
echo ==========================================
echo  DMS - Vista local (base WordPress v22)
echo ==========================================
echo.
if not exist "vista-local\index.html" (
 echo ERROR: Falta vista-local\index.html
 pause
 exit /b 1
)
where py >nul 2>&1
if not errorlevel 1 (
 start "Servidor DMS (cerrar para detener)" cmd /k "py -3 -m http.server 8765 --bind 127.0.0.1 --directory vista-local"
 goto ABRIR
)
where python >nul 2>&1
if not errorlevel 1 (
 start "Servidor DMS (cerrar para detener)" cmd /k "python -m http.server 8765 --bind 127.0.0.1 --directory vista-local"
 goto ABRIR
)
echo Python no esta instalado. Abriendo archivo HTML sin servidor.
start "" "vista-local\index.html"
exit /b 0
:ABRIR
timeout /t 2 /nobreak >nul
start "" "http://127.0.0.1:8765/"
exit /b 0
