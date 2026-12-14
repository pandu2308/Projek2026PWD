<?php

namespace App\Support;

use Firebase\JWT\JWT;
use Firebase\JWT\Key;
use RuntimeException;
use UnexpectedValueException;

class Tokens
{
    private const ISSUER = 'dompetku-api';
    private const AUDIENCE = 'dompetku-api-local';
    public const TTL = 3600;

    private static function key(): string
    {
        $configured = (string) config('app.key');
        $raw = str_starts_with($configured, 'base64:') ? base64_decode(substr($configured, 7), true) : $configured;
        if ($raw === false || strlen($raw) < 32) {
            throw new RuntimeException('Jalankan php artisan key:generate pada server.');
        }
        return hash_hkdf('sha256', $raw, 32, 'dompetku-m2-jwt');
    }

    public static function issue(object $user): string
    {
        $now = time();
        return JWT::encode(['iss' => self::ISSUER, 'aud' => self::AUDIENCE, 'sub' => (string) $user->id,
            'ver' => (int) $user->token_version, 'iat' => $now, 'exp' => $now + self::TTL],
            self::key(), 'HS256');
    }

    public static function verify(string $token): object
    {
        // Hanya terima tiga segmen JWT bertanda tangan dengan ukuran terbatas.
        abort_unless(strlen($token) <= 4096 &&
            preg_match('/^[A-Za-z0-9_-]+\.[A-Za-z0-9_-]+\.[A-Za-z0-9_-]+$/D', $token), 401);
        $key = new Key(self::key(), 'HS256');
        $headers = new \stdClass();
        try {
            $claims = JWT::decode($token, $key, $headers);
        } catch (UnexpectedValueException | \DomainException | \TypeError $exception) {
            abort(401);
        }
        // Library memeriksa tanda tangan dan waktu. Periksa kontrak token aplikasi juga.
        abort_unless(($headers->typ ?? null) === 'JWT'
            && ($claims->iss ?? null) === self::ISSUER
            && ($claims->aud ?? null) === self::AUDIENCE
            && is_int($claims->iat ?? null) && is_int($claims->exp ?? null)
            && $claims->exp - $claims->iat === self::TTL
            && is_int($claims->ver ?? null) && $claims->ver > 0 && is_string($claims->sub ?? null)
            && preg_match('/^[1-9][0-9]{0,17}$/D', $claims->sub), 401);
        return $claims;
    }
}
