<?php

use App\Http\Middleware\ApiJson;
use App\Http\Middleware\JwtSession;
use Illuminate\Database\QueryException;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;
use Symfony\Component\HttpKernel\Exception\HttpExceptionInterface;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(api: __DIR__.'/../routes/api.php')
    ->withMiddleware(function (Middleware $middleware) {
        $middleware->prepend(ApiJson::class);
        $middleware->alias(['jwt' => JwtSession::class]);
    })
    ->withExceptions(function (Exceptions $exceptions) {
        $exceptions->shouldRenderJsonWhen(fn () => true);
        $exceptions->respond(function ($response) {
            $response->headers->set('Cache-Control', 'no-store, private');
            $response->headers->set('X-Content-Type-Options', 'nosniff');
            if ($response->getStatusCode() === 401) {
                $response->headers->set('WWW-Authenticate', 'Bearer');
            }
            return $response;
        });
        $exceptions->render(function (Throwable $e, Request $request) {
            if ($e instanceof ValidationException) {
                return response()->json(['message' => 'Periksa isian formulir.', 'errors' => $e->errors()], 422);
            }
            if ($e instanceof QueryException && (string) $e->getCode() === '23505') {
                return response()->json(['message' => 'Data dengan kunci yang sama sudah ada.'], 409);
            }
            if ($e instanceof HttpExceptionInterface) {
                $status = $e->getStatusCode();
                $defaults = [401 => 'Silakan login.', 404 => 'Data atau rute tidak ditemukan.',
                    405 => 'Metode HTTP tidak didukung.', 429 => 'Terlalu banyak permintaan.'];
                $message = $defaults[$status] ?? ($status < 500 ? $e->getMessage() : 'Layanan sedang bermasalah.');
                return response()->json(['message' => $message], $status, $e->getHeaders());
            }
            return response()->json(['message' => 'Terjadi kesalahan di server.'], 500);
        });
    })->create();
