<?php
declare(strict_types=1);
if (PHP_SAPI !== 'cli') { exit; }
function stopLocal(string $s): never {fwrite(STDERR, PHP_EOL.$s.PHP_EOL); exit(1);}
if (PHP_VERSION_ID < 80401 || PHP_VERSION_ID >= 90000) stopLocal('Gunakan PHP 8.4.1 atau lebih baru dalam seri 8.x.');
foreach (['pdo_pgsql','mbstring','openssl','fileinfo','dom','xml','ctype','tokenizer','session'] as $ext) {
    if (!extension_loaded($ext)) stopLocal("Ekstensi PHP belum aktif: $ext. Periksa php-windows.ini atau instalasi PHP.");
}
$root=__DIR__.'/backend';
if (!is_file($root.'/vendor/autoload.php')) stopLocal('Ekstrak seluruh ZIP terlebih dahulu.');
if (file_exists($root.'/bootstrap/cache/config.php')) stopLocal('Konfigurasi Laravel tersimpan di cache. Jalankan php artisan config:clear dari folder backend.');
$db=@parse_ini_file(__DIR__.'/koneksi.ini',false,INI_SCANNER_RAW);
if (!$db || !isset($db['database'],$db['username'],$db['port'])) stopLocal('Periksa koneksi.ini.');
$name=trim($db['database']);
$user=trim($db['username']);
$port=filter_var($db['port'],FILTER_VALIDATE_INT,['options'=>['min_range'=>1,'max_range'=>65535]]);
if (!$port || !preg_match('/^[a-zA-Z0-9_-]{1,63}$/D',$name) || in_array(strtolower($name),['postgres','template0','template1'],true) || $user==='') stopLocal('Gunakan nama database khusus untuk DompetKu dan periksa port serta username di koneksi.ini.');
$pw=(string)getenv('DOMPETKU_DB_PASS');
putenv('DOMPETKU_DB_PASS');
$env=['APP_ENV'=>'local','APP_DEBUG'=>'false','DB_HOST'=>'127.0.0.1','DB_USERNAME'=>$user,'DB_DATABASE'=>$name,'DB_PORT'=>(string)$port,'DB_PASSWORD'=>$pw,'DB_CONNECTION'=>'pgsql','DB_URL'=>'','DB_SSLMODE'=>'prefer','DB_SEARCH_PATH'=>'public','LOG_CHANNEL'=>'single','APP_URL'=>'http://127.0.0.1:8000'];
foreach ($env as $k=>$v) {putenv($k.'='.$v);}
$server=@stream_socket_server('tcp://127.0.0.1:8000',$eno,$err);
if (!$server) stopLocal('Port 8000 sedang dipakai. Jika DompetKu sudah terbuka, gunakan jendela itu. Jika tidak, hentikan layanan pada port 8000 terlebih dahulu.');
fclose($server);
function localPg(string $database): PDO {
    global $port,$user,$pw;
    return new PDO("pgsql:host=127.0.0.1;port=$port;dbname=$database;connect_timeout=4", $user,$pw,[PDO::ATTR_ERRMODE=>PDO::ERRMODE_EXCEPTION]);
}
echo PHP_EOL."Memeriksa PostgreSQL di 127.0.0.1:$port dan database $name ...".PHP_EOL;
try {
    try {$pg=localPg($name);} catch (PDOException $e) {
        $maintenance=localPg('postgres');
        $q=$maintenance->prepare('SELECT 1 FROM pg_database WHERE datname = ?');
        $q->execute([$name]);
        if ($q->fetchColumn()) stopLocal('Database ditemukan, tetapi koneksi gagal. Periksa hak akses akun di pgAdmin.');
        echo "Database $name belum ditemukan. Buat database kosong $name? [Y/N] ";
        if (strtolower(trim((string)fgets(STDIN)))!=='y') stopLocal('Tidak ada database yang dibuat. Sesuaikan nama di koneksi.ini.');
        $maintenance->exec('CREATE DATABASE "'.$name.'"');
        $maintenance=null;
        $pg=localPg($name);
    }
    $tables=$pg->query("SELECT table_name FROM information_schema.tables WHERE table_schema='public'")->fetchAll(PDO::FETCH_COLUMN);
    $required=['users','wallets','categories','transactions','budgets','wallet_balances','monthly_summary','budget_usage','migrations'];
    if ($tables) {
        if (array_diff($required,$tables) || !$pg->query("SELECT 1 FROM public.migrations WHERE migration='2026_12_01_000000_create_dompetku'")->fetchColumn()) {
            stopLocal('Database sudah berisi tabel dan belum dikenali sebagai hasil migrasi DompetKu. Gunakan database uji kosong atau periksa koneksi.ini. Tidak ada tabel yang dihapus.');
        }
    }
} catch(PDOException $e) {
    $msg=$e->getMessage();
    if(str_contains($msg,'28P01') || str_contains($msg,'authentication failed') || str_contains($msg,'no password supplied')) stopLocal('Login PostgreSQL gagal. Periksa username di koneksi.ini dan ketik ulang kata sandi server.');
    if(str_contains($msg,'permission denied') || str_contains($msg,'42501')) stopLocal('Akun belum memiliki izin membuat database. Buat database uji kosong di pgAdmin lalu jalankan ulang.');
    stopLocal('Tidak dapat mengakses PostgreSQL. Cek layanan PostgreSQL, port, username dan kata sandi di pgAdmin. Pastikan server aktif.');
}
function phpLocal(array $args): int {
    global $root;
    $proc=proc_open(array_merge([PHP_BINARY],$args),[STDIN, STDOUT, STDERR],$pipes,$root,null,['bypass_shell'=>true]);
    if (!is_resource($proc)) stopLocal('PHP tidak dapat menjalankan proses server.');
    return proc_close($proc);
}
$envFile=$root.'/.env';
if (!file_exists($envFile)) {
    $template=file_get_contents($root.'/.env.example');
    $content=preg_replace('/^APP_KEY=\r?$/m','APP_KEY=base64:'.base64_encode(random_bytes(32)),$template);
    if (!$content || file_put_contents($envFile,$content,LOCK_EX)===false) stopLocal('Folder tidak bisa ditulis. Ekstrak ZIP ke folder pengguna.');
}
if (!preg_match('/^APP_KEY=.+/m',(string)file_get_contents($envFile))) stopLocal('APP_KEY di backend/.env masih kosong. Jalankan php artisan key:generate dari folder backend.');
if (!$tables) {
    echo "Database kosong. Membuat tabel dan view DompetKu ...".PHP_EOL;
    if (phpLocal(['artisan','migrate','--no-interaction','--no-ansi'])!==0) stopLocal('Migrasi gagal. Periksa izin membuat tabel pada skema public.');
}
try {
    foreach ($required as $table) $pg->query('SELECT 1 FROM public.'.$table.' LIMIT 0');
} catch (PDOException $e) {stopLocal('Skema belum lengkap. Periksa hasil migrasi di pgAdmin.');}
$pg=null;
echo PHP_EOL."Database $name terhubung. Buka http://127.0.0.1:8000/ di browser.".PHP_EOL;
echo "Biarkan jendela ini terbuka. Tekan Ctrl+C untuk berhenti.".PHP_EOL.PHP_EOL;
exit(phpLocal(['-S','127.0.0.1:8000','-t','public',__DIR__.'/router-lokal.php']));
