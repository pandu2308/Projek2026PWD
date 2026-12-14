<?php
declare(strict_types=1);

use App\Support\Tokens;
use Firebase\JWT\JWT;
use Illuminate\Contracts\Console\Kernel;
use Symfony\Component\HttpKernel\Exception\HttpExceptionInterface;

if (PHP_SAPI !== 'cli') { exit; }
$root = dirname(__DIR__);
require $root.'/vendor/autoload.php';
$app = require $root.'/bootstrap/app.php';
$app->make(Kernel::class)->bootstrap();

// Pengujian ini hanya memakai kunci acak dalam proses CLI dan tidak memakai akun DB.
function checkResult(bool $ok, string $label): void {
    if (!$ok) { throw new RuntimeException('GAGAL  '.$label); }
    echo 'LULUS  '.$label.PHP_EOL;
}
function rejected(string $token): bool {
    try { Tokens::verify($token); }
    catch (HttpExceptionInterface $e) { return $e->getStatusCode() === 401; }
    return false;
}
$private = []; $public = [];
foreach ($app['router']->getRoutes() as $route) {
    if (!str_starts_with($route->uri(), 'api/')) { continue; }
    $name = $route->methods()[0].' '.$route->uri();
    if (in_array('jwt', $route->middleware(), true)) {
        $private[] = $name;
    } else {
        $public[] = $name;
    }
}
sort($public);
checkResult($public === ['POST api/auth/login', 'POST api/auth/register'], 'Hanya dua rute publik');
checkResult(count($private) === 26, '26 rute privat memakai middleware jwt');
$original=JWT::$timestamp;
try {
    config(['app.key' => 'base64:'.base64_encode(random_bytes(32))]);
    $token=Tokens::issue((object)['id'=>9,'token_version'=>1]);
    $claims=Tokens::verify($token);
    checkResult($claims->sub==='9' && $claims->ver===1 && $claims->exp-$claims->iat===3600,'Identitas, versi sesi dan TTL 3600 detik');
    JWT::$timestamp=$claims->exp-1;
    checkResult(Tokens::verify($token)->sub==='9','Token diterima satu detik sebelum kedaluwarsa');
    JWT::$timestamp=$claims->exp;
    checkResult(rejected($token),'Token ditolak tepat saat kedaluwarsa');
    JWT::$timestamp=$claims->iat+1;
    config(['app.key'=>'base64:'.base64_encode(random_bytes(32))]);
    checkResult(rejected($token),'Token dengan kunci berbeda ditolak');
    checkResult(rejected('bukan-token'),'Token yang tidak lengkap ditolak');
} finally { JWT::$timestamp=$original; }
