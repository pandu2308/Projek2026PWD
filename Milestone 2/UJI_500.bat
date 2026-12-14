@echo off
setlocal EnableExtensions DisableDelayedExpansion
cd /d "%~dp0"
if not exist "backend\vendor\autoload.php" (
  echo Buka paket Windows lengkap atau jalankan composer install di backend.
  pause
  exit /b 1
)
set "M2_PHP=php.exe"
if not exist "php84\php.exe" goto ready
set "M2_PHP=%CD%\php84\php.exe"
set "DOMPET_EXT=%CD%\php84\ext"
set "PHPRC=%CD%\php-windows.ini"
set "PHP_INI_SCAN_DIR="
:ready

title DompetKu - Server khusus uji HTTP 500
cd backend
if exist "bootstrap\cache\config.php" (
 echo Konfigurasi masih di-cache. Jalankan php artisan config:clear di backend.
 pause
 exit /b 1
)
echo Server 8001 hanya untuk folder 07. Biarkan server 8000 berjalan.
echo Tekan Ctrl+C setelah pengujian. PostgreSQL asli tetap aktif.
set "APP_DEBUG=false"
set "DB_URL=pgsql://127.0.0.1:1/db_uji_tidak_tersedia"
set "DB_HOST=127.0.0.1"
set "DB_PORT=1"
set "DB_DATABASE=db_uji_tidak_tersedia"
set "DB_USERNAME=dompetku_uji"
set "DB_PASSWORD=khusus-simulasi"
"%M2_PHP%" -S 127.0.0.1:8001 -t public public/index.php
if errorlevel 1 pause
