<?php

namespace App\Support;

use Illuminate\Database\Query\Builder;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class Ledger
{
    public static function owned(Request $request, string $table): Builder
    {
        // Nama tabel berasal dari controller, sedangkan nilai pemilik diikat sebagai parameter.
        if (!in_array($table, ['wallets', 'categories', 'transactions', 'budgets',
            'wallet_balances', 'monthly_summary', 'budget_usage'], true)) {
            throw new \LogicException('Tabel tidak dikenal.');
        }
        return DB::table($table)->where($table.'.user_id', $request->user()->id);
    }

    public static function row(Request $request, string $table, string|int $id): object
    {
        $query = self::owned($request, $table)->where('id', $id);
        if ($table === 'transactions') {
            $query->whereNull('deleted_at');
        }
        return $query->first() ?? abort(404);
    }

    public static function ref(Request $request, string $table, int|string $id, string $field): object
    {
        $row = self::owned($request, $table)->where('id', $id)->where('is_active', true)->first();
        if (!$row) {
            throw ValidationException::withMessages([$field => 'Pilihan tidak tersedia untuk akun ini.']);
        }
        return $row;
    }

    public static function checkBalances(Request $request): void
    {
        // Hitung kembali saldo dengan baris versi transaksi yang akan di-commit.
        if (self::owned($request, 'wallet_balances')->where('current_balance', '<', 0)->exists()) {
            throw ValidationException::withMessages(['amount' => 'Perubahan membuat saldo dompet negatif.']);
        }
    }

    public static function data(mixed $value, int $status = 200)
    {
        return response()->json(['data' => $value], $status);
    }
}
