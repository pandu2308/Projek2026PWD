<?php

namespace App\Support;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\ValidationException;

class Input
{
    public static function fields(Request $request, array $rules, bool $patch = false): array
    {
        $input = $request->json()->all();
        $unknown = array_diff(array_keys($input), array_keys($rules));
        if ($unknown || ($patch && !$input)) {
            throw ValidationException::withMessages(['body' => 'Kirim hanya kolom yang tercantum dalam kontrak API.']);
        }
        if ($patch) {
            foreach ($rules as &$rule) {
                array_unshift($rule, 'sometimes');
            }
            unset($rule);
        }
        return Validator::make($input, $rules)->validate();
    }

    public static function email(): array
    {
        return ['bail', ...self::plain(255), 'email:rfc'];
    }

    public static function plain(int $max, bool $optional = false): array
    {
        return [$optional ? 'nullable' : 'required', 'string', "max:$max", 'not_regex:/[<>\p{Cc}]/u'];
    }

    public static function money(bool $zeroAllowed = false): array
    {
        // String desimal menjaga nominal 18 digit tetap presisi dari klien ke PostgreSQL.
        return ['bail','required','string','regex:/^(0|[1-9][0-9]{0,15})(\.[0-9]{1,2})?$/D',
            function ($field, $value, $fail) use ($zeroAllowed) {
                if (!$zeroAllowed && !preg_match('/[1-9]/', $value)) {
                    $fail('Nominal harus lebih dari nol.');
                }
            }];
    }

    public static function password(): array
    {
        return ['bail','required','string','min:8', function ($field, $value, $fail) {
            if (strlen($value) > 72 || str_contains($value, "\0")) {
                $fail('Password maksimal 72 byte dan tidak boleh memuat karakter NUL.');
            }
        }];
    }

    public static function day(): array
    {
        return ['required', 'date_format:Y-m-d', 'after_or_equal:0001-01-01', 'before_or_equal:today'];
    }

    public static function month(Request $request): string
    {
        $month = $request->query('month', now()->format('Y-m'));
        Validator::make(['month' => $month], ['month' => ['required', 'date_format:Y-m',
            'regex:/^[1-9][0-9]{3}-(0[1-9]|1[0-2])$/D']])->validate();
        return $month.'-01';
    }
}
