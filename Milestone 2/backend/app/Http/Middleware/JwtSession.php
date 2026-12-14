<?php

namespace App\Http\Middleware;

use App\Support\Tokens;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Throwable;

class JwtSession
{
    public function handle(Request $request, Closure $next)
    {
        $authorization = (string) $request->header('Authorization', '');
        abort_unless(preg_match('/^Bearer +([^\s,]+)$/iD', $authorization, $match), 401);
        $claims = Tokens::verify($match[1]);
        $write = !$request->isMethodSafe();
        if ($write) {
            DB::beginTransaction();
        }
        try {
            $query = DB::table('users')->where('id', $claims->sub)->where('is_active', true);
            // Satu penulis per akun menjaga saldo, referensi, dan versi sesi tetap konsisten.
            $user = ($write ? $query->lockForUpdate() : $query)->first();
            abort_unless($user && (int) $user->token_version === $claims->ver, 401);
            $request->setUserResolver(fn () => $user);
            $response = $next($request);
            if ($write) {
                if ($response->isSuccessful()) {
                    DB::commit();
                } else {
                    DB::rollBack();
                }
            }
            return $response;
        } catch (Throwable $e) {
            if ($write && DB::transactionLevel() > 0) {
                DB::rollBack();
            }
            throw $e;
        }
    }
}
