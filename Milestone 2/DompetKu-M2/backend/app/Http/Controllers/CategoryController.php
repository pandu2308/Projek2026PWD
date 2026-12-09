<?php

namespace App\Http\Controllers;

use App\Support\Input;
use App\Support\Ledger;
use Illuminate\Http\Request;

class CategoryController
{
    public function index(Request $request)
    {
        return Ledger::data(Ledger::owned($request, 'categories')->orderBy('id')->get());
    }

    public function show(Request $request, string $id)
    {
        return Ledger::data(Ledger::row($request, 'categories', $id));
    }

    public function store(Request $request)
    {
        $data = Input::fields($request, ['nama' => Input::plain(80), 'kind' => ['required','in:income,expense']]);
        $id = Ledger::owned($request, 'categories')->insertGetId($data + ['user_id' => $request->user()->id]);
        return $this->show($request, (string) $id)->setStatusCode(201);
    }

    public function update(Request $request, string $id)
    {
        Ledger::row($request, 'categories', $id);
        $data = Input::fields($request, ['nama' => Input::plain(80), 'is_active' => ['required','boolean']], true);
        Ledger::owned($request, 'categories')->where('id',$id)->update($data + ['updated_at' => now()]);
        return $this->show($request, $id);
    }

    public function destroy(Request $request, string $id)
    {
        Ledger::row($request, 'categories', $id);
        Ledger::owned($request, 'categories')->where('id',$id)->update(['is_active' => false, 'updated_at' => now()]);
        return response()->noContent();
    }
}
