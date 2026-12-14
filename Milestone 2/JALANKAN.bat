@echo off
setlocal EnableExtensions DisableDelayedExpansion
cd /d "%~dp0"
title DompetKu - Server uji M2
echo.
echo    DOMPETKU    /    Uji backend lokal
echo.
if not exist "backend\vendor\autoload.php" (
  echo Jalankan composer install di folder backend terlebih dahulu. Lihat BACA_DULU.txt.
  goto gagal
)
if exist "php84\php.exe" goto lokal
where.exe php.exe >nul 2>nul
if errorlevel 1 goto unduh
php.exe -r "exit(PHP_VERSION_ID >= 80401 && PHP_VERSION_ID < 90000 && extension_loaded('pdo_pgsql') && extension_loaded('mbstring') && extension_loaded('openssl') && extension_loaded('fileinfo') && extension_loaded('dom') ? 0 : 1);" >nul 2>nul
if errorlevel 1 goto unduh
set "DOMPET_PHP=php.exe"
goto mulai
:unduh
echo Proyek memerlukan PHP 8.4.1 atau lebih baru beserta ekstensi PostgreSQL.
echo PHP portabel disimpan di folder php84. XAMPP dan PATH tidak diubah.
choice /C YN /M "Unduh PHP 8.4 x64 dari downloads.php.net sekarang"
if errorlevel 2 goto manual
if errorlevel 1 goto ambil
goto manual
:ambil
powershell.exe -NoLogo -NoProfile -Command "$ErrorActionPreference='Stop'; $ProgressPreference='SilentlyContinue'; if(-not [Environment]::Is64BitOperatingSystem){throw 'Perlu Windows x64.'}; $base='https://downloads.php.net/~windows/releases/'; $spec=(Invoke-RestMethod -Uri ($base+'releases.json')).'8.4'.'nts-vs17-x64'.zip; if($spec.path -notmatch '^php-8\.4\.\d+-nts-Win32-vs17-x64\.zip$' -or $spec.sha256 -notmatch '^[0-9a-f]{64}$'){throw 'Data rilis tidak sesuai.'}; $file=Join-Path (Get-Location) ('php84-'+[guid]::NewGuid()+'.zip'); $tmp=Join-Path (Get-Location) ('.php-download-'+[guid]::NewGuid()); try { Write-Host ('Mengunduh '+$spec.path); Invoke-WebRequest -UseBasicParsing -Uri ($base+$spec.path) -OutFile $file; if((Get-FileHash -LiteralPath $file -Algorithm SHA256).Hash -ne $spec.sha256){throw 'SHA-256 tidak cocok.'}; Expand-Archive -LiteralPath $file -DestinationPath $tmp; if(Test-Path -LiteralPath 'php84'){throw 'Folder php84 sudah ada. Pastikan php.exe berada langsung di dalamnya.'}; Move-Item -LiteralPath $tmp -Destination 'php84' } finally { if(Test-Path -LiteralPath $file){Remove-Item -LiteralPath $file} }"
if errorlevel 1 goto manual
:lokal
set "DOMPET_PHP=%CD%\php84\php.exe"
set "DOMPET_EXT=%CD%\php84\ext"
set "PHPRC=%CD%\php-windows.ini"
set "PHP_INI_SCAN_DIR="
:mulai
"%DOMPET_PHP%" -v
if errorlevel 1 (
  echo Periksa Microsoft Visual C++ Redistributable x64 dan ekstraksi PHP.
  goto gagal
)
echo.
type koneksi.ini
echo.
echo Masukkan kata sandi akun PostgreSQL di atas. Input disamarkan.
echo Gunakan kata sandi server PostgreSQL, bukan kata sandi utama pgAdmin.
powershell.exe -NoLogo -NoProfile -Command "$ErrorActionPreference='Stop'; $s=Read-Host 'Kata sandi PostgreSQL' -AsSecureString; $credential=New-Object System.Net.NetworkCredential('local',$s); $env:DOMPETKU_DB_PASS=$credential.Password; try { & $env:DOMPET_PHP 'mulai.php'; $rc=$LASTEXITCODE } finally { $env:DOMPETKU_DB_PASS=$null; $s.Dispose() }; exit $rc"
if errorlevel 1 goto gagal
exit /b 0
:manual
echo Buka https://www.php.net/downloads.php?os=windows dan pilih PHP 8.4 x64 Non Thread Safe ZIP.
echo Ekstrak ke php84 sampai terlihat php84\php.exe, lalu jalankan kembali.
:gagal
echo.
echo Lihat BACA_DULU.txt untuk bantuan. Jangan bagikan kata sandi atau token.
pause
exit /b 1
