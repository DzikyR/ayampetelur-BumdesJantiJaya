<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Validation\Rules\Password;

class PenggunaController extends Controller
{
    public function index()
    {
        return view('admin.pengguna', ['pengguna' => User::orderBy('name')->get()]);
    }

    public function store(Request $r)
    {
        $data = $r->validate([
            'name' => 'required|string|max:100',
            'email' => 'required|email|max:190|unique:users,email',
            'password' => ['required', Password::min(8)],
        ]);
        User::create($data);

        return back()->with('ok', 'Pengelola baru ditambahkan.');
    }

    public function sandi(Request $r)
    {
        $r->validate(['sandi_lama' => 'required|current_password', 'password' => ['required', 'confirmed', Password::min(8)]], ['sandi_lama.current_password' => 'Kata sandi lama salah.']);
        $r->user()->update(['password' => $r->password]);

        return back()->with('ok', 'Kata sandi Anda sudah diganti.');
    }

    public function destroy(Request $r, User $user)
    {
        if ($user->is($r->user())) {
            return back()->withErrors(['email' => 'Anda tidak bisa menghapus akun sendiri.']);
        }
        $user->delete();

        return back()->with('ok', 'Pengelola dihapus.');
    }
}
