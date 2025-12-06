@echo off
echo ========================================
echo   SISKOHATKES Development Server
echo ========================================
echo.
echo Starting PHP Built-in Server...
echo Server akan berjalan di: http://localhost:8000
echo.
echo Tekan Ctrl+C untuk stop server
echo ========================================
echo.

cd /d "%~dp0"
php -S localhost:8000

pause
