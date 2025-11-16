<?php

namespace App\Http\Controllers\Admin\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AdminLoginController extends Controller
{
    public function showLoginForm()
    {
        return view('admin.auth.login');
    }

    public function login(Request $request)
    {
        // Validasi input
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        // Coba login (email & password)
        if (Auth::attempt($credentials, $request->filled('remember'))) {
            $request->session()->regenerate();

            $user = Auth::user();

            // Cek role user
            if ($user->role === 'admin') {
                return redirect()->intended(route('admin.dashboard'));
            }

            // Kalau bukan admin → logout lagi
            Auth::logout();
            return back()->withErrors([
                'email' => 'Akun ini bukan admin.',
            ])->onlyInput('email');
        }

        // Kalau login gagal
        return back()->withErrors([
            'email' => 'Login gagal. Email atau password salah.',
        ])->onlyInput('email');
    }
}
