<?php

namespace App\Http\Controllers;

use App\Support\Input;
use App\Support\Ledger;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;

class WalletController
{
    private function rules(): array
    {
        return ['nama' => Input::plain(80), 'wallet_type' => ['required','in:cash,bank,ewallet'],
            'opening_date' => Input::day(), 'opening_balance' => Input::money(true)];
    }

    private function balances(Request $request)
    {
        return Ledger::owned($request, 'wallet_balances')->join('wallets as w', 'w.id', '=', 'wallet_balances.wallet_id')
            ->select('wallet_balances.wallet_id as id', 'w.nama', 'w.wallet_type', 'w.opening_date',
                'w.opening_balance','w.is_active','wallet_balances.current_balance');
    }

    public function index(Request $request)
    {
        return Ledger::data($this->balances($request)->orderBy('w.id')->get());
    }

    public function show(Request $request, string $id)
    {
        return Ledger::data($this->balances($request)->where('w.id', $id)->first() ?? abort(404));
    }

    public function store(Request $request)
    {
        $data = Input::fields($request, $this->rules());
        $id = Ledger::owned($request, 'wallets')->insertGetId($data + ['user_id' => $request->user()->id]);
        return $this->show($request, (string) $id)->setStatusCode(201);
    }

    public function update(Request $request, string $id)
    {
        Ledger::row($request, 'wallets', $id);
        $data = Input::fields($request, $this->rules() + ['is_active' => ['required','boolean']], true);
        if (isset($data['opening_date'])) {
            $earlier = Ledger::owned($request, 'transactions')->whereNull('deleted_at')
                ->where('occurred_on','<',$data['opening_date'])
                ->where(fn ($q) => $q->where('wallet_id',$id)->orWhere('destination_wallet_id',$id))->exists();
            if ($earlier) {
                throw ValidationException::withMessages(['opening_date' => 'Ada transaksi sebelum tanggal saldo awal yang baru.']);
            }
        }
        Ledger::owned($request, 'wallets')->where('id',$id)->update($data + ['updated_at' => now()]);
        Ledger::checkBalances($request);
        return $this->show($request, $id);
    }

    public function destroy(Request $request, string $id)
    {
        Ledger::row($request, 'wallets', $id);
        Ledger::owned($request, 'wallets')->where('id',$id)->update(['is_active' => false, 'updated_at' => now()]);
        return response()->noContent();
    }
}
