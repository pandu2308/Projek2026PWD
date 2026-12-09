<?php

namespace App\Http\Controllers;

use App\Support\Input;
use App\Support\Ledger;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;

class BudgetController
{
    private function usage(Request $request)
    {
        return Ledger::owned($request, 'budget_usage')->select('budget_id as id', 'category_id', 'category_name',
            'period_start','budget_amount as amount','spent','remaining','used_percent');
    }

    public function index(Request $request)
    {
        $q = $this->usage($request);
        if ($request->query->has('month')) {
            $q->where('period_start', Input::month($request));
        }
        return Ledger::data($q->orderByDesc('period_start')->orderBy('budget_id')->get());
    }

    public function show(Request $request, string $id)
    {
        return Ledger::data($this->usage($request)->where('budget_id', $id)->first() ?? abort(404));
    }

    private function readInput(Request $request, bool $patch = false): array
    {
        $data = Input::fields($request, ['category_id' => ['required','integer','min:1'],
            'period_start' => ['required','date_format:Y-m-d','regex:/^[1-9][0-9]{3}-[0-9]{2}-01$/D'],
            'amount' => Input::money()], $patch);
        if (isset($data['category_id'])) {
            $category = Ledger::ref($request, 'categories', $data['category_id'], 'category_id');
            if ($category->kind !== 'expense') {
                throw ValidationException::withMessages(['category_id' => 'Anggaran membutuhkan kategori pengeluaran.']);
            }
        }
        return $data;
    }

    public function store(Request $request)
    {
        $data = $this->readInput($request);
        $id = Ledger::owned($request, 'budgets')->insertGetId($data + ['user_id' => $request->user()->id]);
        return $this->show($request, (string) $id)->setStatusCode(201);
    }

    public function update(Request $request, string $id)
    {
        Ledger::row($request, 'budgets', $id);
        $data = $this->readInput($request, true);
        Ledger::owned($request, 'budgets')->where('id',$id)->update($data + ['updated_at' => now()]);
        return $this->show($request, $id);
    }

    public function destroy(Request $request, string $id)
    {
        Ledger::row($request, 'budgets', $id);
        Ledger::owned($request, 'budgets')->where('id',$id)->delete();
        return response()->noContent();
    }
}
