<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AdminLoginController extends Controller
{
    public function show()
    {
        if (Auth::check()) {
            return redirect('/admin');
        }

        return view('auth.login');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'username' => ['required', 'string'],
            'password' => ['required', 'string'],
        ]);

        // Nama pengguna "admin" otomatis menjadi admin@smp6.sch.id
        $login = trim($data['username']);
        $email = str_contains($login, '@') ? $login : $login.'@smp6.sch.id';

        // Hanya akun admin yang diizinkan masuk
        $adminEmail = 'admin@smp6.sch.id';

        if ($email === $adminEmail && Auth::attempt(['email' => $adminEmail, 'password' => $data['password']])) {
            $request->session()->regenerate();

            return redirect()->intended('/admin');
        }

        return back()
            ->withErrors(['username' => 'Nama pengguna atau kata sandi salah.'])
            ->withInput($request->only('username'));
    }
}
