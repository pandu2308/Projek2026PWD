<?php

namespace App\Support;

use Firebase\JWT\JWT;
use Firebase\JWT\Key;
use RuntimeException;
use UnexpectedValueException;

class Tokens
{
    private const ISSUER = 'dompetku-api';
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
        return JWT::encode(['iss' => self::ISSUER, 'sub' => (string) $user->id,
            'ver' => (int) $user->token_version, 'iat' => $now, 'exp' => $now + self::TTL],
            self::key(), 'HS256');
    }

    public static function verify(string $token): object
    {
        $key = new Key(self::key(), 'HS256');
        try {
            $claims = JWT::decode($token, $key);
        } catch (UnexpectedValueException | \DomainException | \TypeError $exception) {
            abort(401);
        }
        abort_unless(($claims->iss ?? null) === self::ISSUER && is_int($claims->exp ?? null)
            && is_int($claims->ver ?? null) && is_string($claims->sub ?? null)
            && preg_match('/^[1-9][0-9]{0,17}$/D', $claims->sub), 401);
        return $claims;
    }
}
