<?php

namespace App\Http\Controllers;

use App\Support\Input;
use App\Support\Ledger;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\ValidationException;

class TransactionController
{
    public function index(Request $request)
    {
        $filters = Validator::make($request->query(), ['kind' => ['sometimes','string','in:income,expense,transfer'],
            'wallet_id' => ['sometimes','integer','min:1','max:999999999999999999']])->validate();
        $q = Ledger::owned($request, 'transactions')->whereNull('deleted_at');
        if (array_diff(array_keys($request->query()), ['month', 'kind', 'wallet_id'])) {
            throw ValidationException::withMessages(['query' => 'Filter transaksi tidak dikenal.']);
        }
        if ($request->query->has('month')) {
            $start = Input::month($request);
            $q->where('occurred_on', '>=', $start)->where('occurred_on', '<', date('Y-m-d', strtotime($start.' +1 month')));
        }
        if (isset($filters['kind'])) {
            $q->where('kind', $filters['kind']);
        }
        if (isset($filters['wallet_id'])) {
            $id = $filters['wallet_id'];
            $q->where(fn ($sub) => $sub->where('wallet_id',$id)->orWhere('destination_wallet_id',$id));
        }
        return Ledger::data($q->orderByDesc('occurred_on')->orderByDesc('id')->get());
    }

    public function show(Request $request, string $id)
    {
        return Ledger::data(Ledger::row($request, 'transactions', $id));
    }

    private function readInput(Request $request, ?object $old = null): array
    {
        $rules = ['kind' => ['required','in:income,expense,transfer'], 'wallet_id' => ['required','integer','min:1'],
            'destination_wallet_id' => ['nullable','integer','min:1'], 'category_id' => ['nullable','integer','min:1'],
            'occurred_on' => Input::day(), 'amount' => Input::money(), 'note' => Input::plain(500, true)];
        $data = Input::fields($request, $rules, $old !== null);
        // PATCH memvalidasi hasil penggabungan dengan kolom transaksi sebelumnya.
        $values = $data + array_intersect_key((array) $old, $rules) + ['destination_wallet_id' => null, 'category_id' => null];
        $wallet = Ledger::ref($request, 'wallets', $values['wallet_id'], 'wallet_id');
        $earliest = $wallet->opening_date;
        if ($values['kind'] === 'transfer') {
            if ($values['destination_wallet_id'] === null || (int) $values['destination_wallet_id'] === (int) $wallet->id
                || $values['category_id'] !== null) {
                throw ValidationException::withMessages(['destination_wallet_id' => 'Transfer perlu dua dompet berbeda dan category_id kosong.']);
            }
            $to = Ledger::ref($request, 'wallets', $values['destination_wallet_id'], 'destination_wallet_id');
            $earliest = max($earliest, $to->opening_date);
        } else {
            if ($values['destination_wallet_id'] !== null || $values['category_id'] === null) {
                throw ValidationException::withMessages(['category_id' => 'Pilih kategori dan kosongkan dompet tujuan.']);
            }
            $category = Ledger::ref($request, 'categories', $values['category_id'], 'category_id');
            if ($category->kind !== $values['kind']) {
                throw ValidationException::withMessages(['category_id' => 'Jenis kategori harus sama dengan jenis transaksi.']);
            }
        }
        if ($values['occurred_on'] < $earliest) {
            throw ValidationException::withMessages(['occurred_on' => 'Tanggal mendahului saldo awal dompet.']);
        }
        return $data;
    }

    public function store(Request $request)
    {
        $data = $this->readInput($request);
        $id = Ledger::owned($request, 'transactions')->insertGetId($data + ['user_id' => $request->user()->id]);
        Ledger::checkBalances($request);
        return $this->show($request, (string) $id)->setStatusCode(201);
    }

    public function update(Request $request, string $id)
    {
        $old = Ledger::row($request, 'transactions', $id);
        $data = $this->readInput($request, $old);
        Ledger::owned($request, 'transactions')->where('id', $id)->update($data + ['updated_at' => now()]);
        Ledger::checkBalances($request);
        return $this->show($request, $id);
    }

    public function destroy(Request $request, string $id)
    {
        Ledger::row($request, 'transactions', $id);
        Ledger::owned($request, 'transactions')->where('id', $id)->update(['deleted_at' => now(), 'updated_at' => now()]);
        Ledger::checkBalances($request);
        return response()->noContent();
    }
}
