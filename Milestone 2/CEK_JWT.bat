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

cd backend
"%M2_PHP%" tests\check_jwt.php
set "hasil=%ERRORLEVEL%"
pause
exit /b %hasil%
