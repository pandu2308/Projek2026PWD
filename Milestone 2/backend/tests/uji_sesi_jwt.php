<?php
declare(strict_types=1);

// Uji integrasi pada API lokal. Dua akun uji acak akan tetap ada di database uji.
if (PHP_SAPI !== 'cli') {
    http_response_code(404);
    exit;
}
if (($argv[1] ?? '') !== '--db-uji') {
    fwrite(STDERR, "Gunakan database uji lalu jalankan php uji_sesi_jwt.php --db-uji\n");
    exit(2);
}

final class GangguanUji extends RuntimeException {}
$internal = ($argv[2] ?? '') === '--laravel';
const API = 'http://127.0.0.1:8000/api';
$jumlah = 0;

function cek(bool $benar, string $pesan): void
{
    if (!$benar) {
        throw new GangguanUji($pesan);
    }
}

/** Mode HTTP. Satu pengiriman per permintaan, tanpa proxy atau pengalihan. */
function kirimHttp(string $metode, string $rute, ?string $token, ?string $json): array
{
    cek(extension_loaded('curl'), 'Ekstensi cURL belum aktif pada PHP CLI.');
    $headers = ['Accept: application/json', 'Connection: close', 'Expect:'];
    if ($json !== null) $headers[] = 'Content-Type: application/json';
    if ($token !== null) $headers[] = 'Authorization: Bearer '.$token;
    $curl = curl_init(API.$rute);
    curl_setopt_array($curl, [
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_CONNECTTIMEOUT => 6,
        CURLOPT_TIMEOUT => 60,
        CURLOPT_FOLLOWLOCATION => false,
        CURLOPT_PROXY => '',
        CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
        CURLOPT_HTTPHEADER => $headers,
        CURLOPT_CUSTOMREQUEST => $metode,
    ]);
    if ($json !== null) curl_setopt($curl, CURLOPT_POSTFIELDS, $json);
    $hasil = curl_exec($curl);
    $nomor = curl_errno($curl);
    $status = (int) curl_getinfo($curl, CURLINFO_RESPONSE_CODE);
    if ($hasil === false || $status === 0) {
        $sebab = match ($nomor) {
            7 => 'API lokal di port 8000 tidak dapat dihubungi.',
            28 => 'Batas waktu koneksi atau respons API lokal terlewati.',
            52 => 'Server menutup koneksi tanpa mengirim respons.',
            55, 56 => 'Koneksi terputus saat mengirim atau menerima data.',
            default => 'Tidak ada respons HTTP lengkap dari API lokal.',
        };
        throw new GangguanUji("$metode $rute, cURL $nomor. $sebab");
    }
    return [$status, $hasil];
}

/** Mode Laravel. Gunakan aplikasi dan middleware asli tanpa membuka port. */
function kirimLaravel(string $metode, string $rute, ?string $token, ?string $json): array
{
    static $kernel = null;
    if ($kernel === null) {
        $root = is_file(dirname(__DIR__).'/bootstrap/app.php') ? dirname(__DIR__) : getcwd();
        cek(is_file($root.'/vendor/autoload.php') && is_file($root.'/bootstrap/app.php'),
            'Backend Laravel tidak ditemukan. Jalankan dari folder backend.');
        cek(getenv('DB_DATABASE') === 'dompetku_uji_sesi' && getenv('DB_HOST') === '127.0.0.1'
            && !is_file($root.'/bootstrap/cache/config.php'), 'Periksa pengaturan database khusus uji.');
        require $root.'/vendor/autoload.php';
        $app = require $root.'/bootstrap/app.php';
        $kernel = $app->make(\Illuminate\Contracts\Http\Kernel::class);
        $kernel->bootstrap();
        $db = $app->make('db')->connection();
        cek($db->getConfig('host') === '127.0.0.1' && $db->getDatabaseName() === 'dompetku_uji_sesi'
            && $db->selectOne('select current_database() as db')->db === 'dompetku_uji_sesi',
            'Database Laravel tidak sesuai dengan database uji. Dibatalkan.');
    }
    $server = ['HTTP_ACCEPT' => 'application/json', 'REMOTE_ADDR' => '127.0.0.1'];
    if ($token !== null) $server['HTTP_AUTHORIZATION'] = 'Bearer '.$token;
    if ($json !== null) {
        $server['CONTENT_TYPE'] = 'application/json';
        $server['CONTENT_LENGTH'] = (string) strlen($json);
    }
    $req = \Illuminate\Http\Request::create(API.$rute, $metode, [], [], [], $server, $json);
    $resp = $kernel->handle($req);
    $kernel->terminate($req, $resp);
    return [$resp->getStatusCode(), $resp->getContent()];
}

function panggil(string $judul, string $metode, string $rute, int $harapan,
                  ?string $token = null, ?array $isi = null, ?callable $validasi = null): array
{
    global $jumlah, $internal;
    $json = ($isi !== null || $metode === 'POST') ? json_encode((object) $isi, JSON_THROW_ON_ERROR) : null;
    [$status, $hasil] = $internal
        ? kirimLaravel($metode, $rute, $token, $json)
        : kirimHttp($metode, $rute, $token, $json);
    cek($status === $harapan, "$judul. HTTP $status, seharusnya $harapan.");
    $data = [];
    if ($status === 204) {
        cek($hasil === '', "$judul. Respons seharusnya kosong.");
    } else {
        $res = json_decode($hasil, true, 32, JSON_THROW_ON_ERROR);
        cek(is_array($res), "$judul. JSON tidak sesuai.");
        if ($status === 401) {
            cek(!isset($res['data']['email'])
                && !isset($res['data']['id']), "$judul. Profil ikut terkirim.");
        } else {
            cek(is_array($res['data'] ?? null), "$judul. Data tidak ditemukan.");
            $data = $res['data'];
        }
    }
    if ($validasi) {
        $validasi($data);
    }
    printf("LULUS %02d   HTTP %d   %s\n", ++$jumlah, $status, $judul);
    return $data;
}

function daftar(string $label): array
{
    $akun = ['email' => 'sesi-'.bin2hex(random_bytes(10)).'@example.test',
             'password' => bin2hex(random_bytes(18))];
    $data = panggil("Daftar akun $label", 'POST', '/auth/register', 201, null,
        ['nama' => 'Uji Sesi '.$label] + $akun, function ($data) use ($akun) {
            cek(isset($data['id']) && ($data['email'] ?? '') === $akun['email'], 'Data pendaftaran tidak sesuai.');
        });
    return $akun + ['id' => $data['id']];
}

function masuk(array $akun, string $label): string
{
    $data = panggil("Masuk $label", 'POST', '/auth/login', 200, null,
        ['email' => $akun['email'], 'password' => $akun['password']], function ($d) use ($akun) {
            cek(($d['user']['id'] ?? null) === $akun['id'] && ($d['token_type'] ?? '') === 'Bearer'
                && ($d['expires_in'] ?? null) === 3600 && is_string($d['access_token'] ?? null)
                && substr_count($d['access_token'], '.') === 2, 'Respons login tidak sesuai.');
        });
    return $data['access_token'];
}

function profil(array $akun, string $token, string $judul): void
{
    panggil($judul, 'GET', '/me', 200, $token, null, function ($d) use ($akun) {
        cek(($d['id'] ?? null) === $akun['id'] && ($d['email'] ?? '') === $akun['email'],
            'Profil tidak sesuai pemilik sesi.');
        foreach (['password', 'password_hash', 'token_version', 'access_token'] as $kunci) {
            cek(!array_key_exists($kunci, $d), 'Profil memuat data internal.');
        }
    });
}

try {
    echo $internal ? "MODE   Laravel internal (tanpa koneksi HTTP ke port 8000)\n"
                   : "MODE   HTTP lokal via cURL (127.0.0.1:8000)\n";
    echo "Memeriksa GET /api/me tanpa token sebelum pendaftaran ...\n";
    [$cekStatus, $cekBody] = $internal
        ? kirimLaravel('GET', '/me', null, null)
        : kirimHttp('GET', '/me', null, null);
    cek($cekStatus === 401 && is_string($cekBody) && is_array(json_decode($cekBody, true)),
        "Pemeriksaan awal /api/me mendapat HTTP $cekStatus. Seharusnya 401 dengan JSON.");
    echo "API siap. HTTP 401 tanpa token sesuai harapan. Memulai 16 langkah ...\n";
    $a = daftar('A');
    $b = daftar('B');
    $a1 = masuk($a, 'A1');
    // Token memakai waktu terbit dalam detik. Tunggu agar dua sesi bisa dibedakan.
    sleep(1);
    $a2 = masuk($a, 'A2');
    cek($a1 !== $a2, 'Dua sesi tidak dapat dibedakan.');
    $b1 = masuk($b, 'B1');
    profil($a, $a1, 'Sesi pertama A aktif');
    profil($a, $a2, 'Sesi kedua A aktif');
    profil($b, $b1, 'Sesi B aktif');
    panggil('Keluar dari sesi pertama A', 'POST', '/auth/logout', 204, $a1);
    panggil('Sesi pertama A sudah ditolak', 'GET', '/me', 401, $a1);
    panggil('Sesi kedua A juga ditolak', 'GET', '/me', 401, $a2);
    profil($b, $b1, 'Sesi B tetap aktif');
    $a3 = masuk($a, 'A3');
    profil($a, $a3, 'Sesi baru A aktif');
    panggil('Tutup sesi A3', 'POST', '/auth/logout', 204, $a3);
    panggil('Tutup sesi B1', 'POST', '/auth/logout', 204, $b1);
    echo "SELESAI   $jumlah/16 langkah lulus.\n";
} catch (Throwable $e) {
    $pesan = $e instanceof GangguanUji ? $e->getMessage() : 'Periksa konfigurasi PHP 8.4.1+ dan respons JSON API.';
    fwrite(STDERR, "GAGAL setelah $jumlah langkah. $pesan\n");
    exit(1);
}
