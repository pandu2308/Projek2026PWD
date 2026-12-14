@echo off
setlocal EnableExtensions DisableDelayedExpansion
cd /d "%~dp0"
title DompetKu - koneksi PostgreSQL lokal
if not exist "mulai.php" goto salahfolder
if not exist "php84\php.exe" goto salahfolder
if not exist "php-windows.ini" goto salahfolder
if not exist "backend\vendor\autoload.php" goto salahfolder
if not exist "koneksi.ini" goto salahfolder
set "DOMPET_PHP=%CD%\php84\php.exe"
set "DOMPET_EXT=%CD%\php84\ext"
set "PHPRC=%CD%\php-windows.ini"
set "PHP_INI_SCAN_DIR="
echo.
echo DompetKu - peluncur alternatif untuk akun postgres lokal
echo.
echo Gunakan kata sandi PostgreSQL yang berlaku untuk akun postgres.
echo Lihat jendela permintaan kata sandi. Jika tertutup jendela lain gunakan Alt+Tab.
echo Setelah database terhubung, buka http://127.0.0.1:8000/
echo.
powershell.exe -NoLogo -NoProfile -Command "$ErrorActionPreference='Stop'; $c=Get-Credential -UserName 'postgres' -Message 'Masukkan kata sandi PostgreSQL lokal untuk DompetKu. Gunakan akun postgres.'; if($null -eq $c -or $c.Password.Length -eq 0){Write-Host 'Kata sandi belum diisi. Proses dibatalkan.'; exit 2}; $info=New-Object System.Diagnostics.ProcessStartInfo; $info.FileName=$env:DOMPET_PHP; $info.Arguments='mulai.php'; $info.WorkingDirectory=(Get-Location).Path; $info.UseShellExecute=$false; $info.EnvironmentVariables['DOMPETKU_DB_PASS']=$c.GetNetworkCredential().Password; $info.EnvironmentVariables['DB_PASSWORD']=$info.EnvironmentVariables['DOMPETKU_DB_PASS']; try {$app=[System.Diagnostics.Process]::Start($info)} finally {$info.EnvironmentVariables.Remove('DOMPETKU_DB_PASS'); $info.EnvironmentVariables.Remove('DB_PASSWORD'); $c.Password.Dispose()}; $app.WaitForExit(); exit $app.ExitCode"
if errorlevel 1 goto gagal
exit /b 0
:salahfolder
echo Ekstrak MULAI_LOKAL.bat di folder DompetKu yang berisi JALANKAN.bat,
echo mulai.php, koneksi.ini dan folder php84 yang sudah terpasang.
:gagal
echo.
echo Selalu rahasiakan kata sandi dan token. Jangan kirim foto dialog login.
pause
exit /b 1
