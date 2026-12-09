<?php

namespace App\Http\Controllers;

use App\Support\Input;
use App\Support\Ledger;
use App\Support\Tokens;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;

class AuthController
{
    private function profile(object $user): array
    {
        return ['id' => $user->id, 'nama' => $user->nama, 'email' => $user->email];
    }

    public function register(Request $request)
    {
        $data = Input::fields($request, ['nama' => Input::plain(120),
            'email' => ['required','string','email:rfc','max:255'], 'password' => Input::password()]);
        $email = strtolower($data['email']);
        $id = DB::table('users')->insertGetId(['nama' => $data['nama'], 'email' => $email,
            'password_hash' => Hash::make($data['password'])]);
        return Ledger::data(['id' => $id, 'nama' => $data['nama'], 'email' => $email], 201);
    }

    public function login(Request $request)
    {
        $data = Input::fields($request, ['email' => ['required','string','email:rfc','max:255'],
            'password' => ['required','string','max:256']]);
        $user = DB::table('users')->where('email', strtolower($data['email']))->where('is_active', true)->first();
        abort_unless($user && strlen($data['password']) <= 72 && !str_contains($data['password'], "\0") && Hash::check($data['password'], $user->password_hash), 401);
        return Ledger::data(['access_token' => Tokens::issue($user), 'token_type' => 'Bearer',
            'expires_in' => Tokens::TTL, 'user' => $this->profile($user)]);
    }

    public function me(Request $request)
    {
        return Ledger::data($this->profile($request->user()));
    }

    public function update(Request $request)
    {
        $data = Input::fields($request, ['nama' => Input::plain(120),
            'email' => ['required','string','email:rfc','max:255']], true);
        if (isset($data['email'])) {
            $data['email'] = strtolower($data['email']);
        }
        $query = DB::table('users')->where('id', $request->user()->id);
        $query->update($data + ['updated_at' => now()]);
        return Ledger::data($this->profile($query->first()));
    }

    public function changePassword(Request $request)
    {
        $data = Input::fields($request, ['current_password' => ['required','string','max:256'],
            'password' => Input::password()]);
        if (str_contains($data['current_password'], "\0") || !Hash::check($data['current_password'], $request->user()->password_hash)) {
            throw ValidationException::withMessages(['current_password' => 'Password saat ini keliru.']);
        }
        DB::table('users')->where('id', $request->user()->id)->increment('token_version', 1,
            ['password_hash' => Hash::make($data['password']), 'updated_at' => now()]);
        return response()->noContent();
    }

    public function logout(Request $request)
    {
        Input::fields($request, []);
        DB::table('users')->where('id', $request->user()->id)->increment('token_version', 1, ['updated_at' => now()]);
        return response()->noContent();
    }
}
