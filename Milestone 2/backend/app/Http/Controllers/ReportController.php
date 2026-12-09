<?php

namespace App\Http\Controllers;

use App\Support\Input;
use App\Support\Ledger;
use Illuminate\Http\Request;

class ReportController
{
    private function summary(Request $request, string $period)
    {
        return Ledger::owned($request, 'monthly_summary')->where('period_start', $period)
            ->first(['period_start','income','expense','net_cashflow'])
            ?? ['period_start' => $period, 'income' => '0.00', 'expense' => '0.00','net_cashflow' => '0.00'];
    }

    public function dashboard(Request $request)
    {
        $period = Input::month($request);
        return Ledger::data(['total_balance' => (string) Ledger::owned($request, 'wallet_balances')->sum('current_balance'),
            'summary' => $this->summary($request, $period),
            'budgets' => Ledger::owned($request, 'budget_usage')->where('period_start', $period)->orderBy('budget_id')->get()]);
    }

    public function monthly(Request $request)
    {
        $period = Input::month($request);
        $breakdown = Ledger::owned($request, 'transactions')->join('categories as c', 'transactions.category_id', '=', 'c.id')
            ->whereNull('transactions.deleted_at')->where('occurred_on','>=',$period)
            ->where('occurred_on','<',date('Y-m-d', strtotime($period.' +1 month')))
            ->groupBy('c.id','c.nama','c.kind')->orderBy('c.id')
            ->selectRaw('c.id as category_id, c.nama, c.kind, SUM(transactions.amount) as total')->get();
        return Ledger::data(['summary' => $this->summary($request, $period), 'categories' => $breakdown]);
    }
}
