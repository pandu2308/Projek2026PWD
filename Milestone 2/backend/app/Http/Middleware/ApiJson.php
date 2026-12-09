<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class ApiJson
{
    public function handle(Request $request, Closure $next)
    {
        if (in_array($request->method(), ['POST', 'PUT', 'PATCH'], true)) {
            abort_unless($request->isJson(), 415, 'Gunakan Content-Type application/json.');
            $raw = $request->getContent();
            abort_if(strlen($raw) > 65536, 413, 'Isi permintaan terlalu besar.');
            $body = json_decode($raw);
            abort_unless(is_object($body) && json_last_error() === JSON_ERROR_NONE, 400, 'Kirim objek JSON yang valid.');
        }
        $response = $next($request);
        $response->headers->set('X-Content-Type-Options', 'nosniff');
        $response->headers->set('Cache-Control', 'no-store');
        return $response;
    }
}
