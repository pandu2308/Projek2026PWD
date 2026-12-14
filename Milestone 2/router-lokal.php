<?php
declare(strict_types=1);
if (PHP_SAPI !== 'cli-server') { exit; }
$path = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
$assets = [
    '/' => ['uji.html', 'text/html'],
    '/uji.js' => ['uji.js','application/javascript'],
    '/uji.css' => ['uji.css','text/css'],
];
if (isset($assets[$path]) && $_SERVER['REQUEST_METHOD'] === 'GET') {
    [$file,$type] = $assets[$path];
    header("Content-Type: $type; charset=utf-8");
    header('Cache-Control: no-store');
    header('X-Content-Type-Options: nosniff');
    header("Content-Security-Policy: default-src 'none'; style-src 'self'; script-src 'self'; connect-src 'self'; frame-ancestors 'none'; form-action 'none'; base-uri 'none'");
    readfile(__DIR__.'/'.$file);
    return;
}
require __DIR__.'/backend/public/index.php';
