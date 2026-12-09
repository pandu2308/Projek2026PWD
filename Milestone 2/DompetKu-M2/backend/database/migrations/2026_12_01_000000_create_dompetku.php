<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration {
    public function up(): void
    {
        DB::unprepared(file_get_contents(database_path('sql/dompetku.sql')));
    }

    public function down(): void
    {
        DB::unprepared('DROP VIEW budget_usage, monthly_summary, wallet_balances');
        DB::unprepared('DROP TABLE budgets, transactions, categories, wallets, users');
    }
};
