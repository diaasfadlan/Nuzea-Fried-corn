<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Support\Facades\Auth;

class AdminMiddleware
{
    public function handle($request, Closure $next)
    {
        if (!Auth::check()) {
            return redirect('/login_admin')->withErrors(['login' => 'Silakan login terlebih dahulu.']);
        }

        if (Auth::user()->role !== 'admin') {
            Auth::logout();
            return redirect('/login_admin')->withErrors(['role' => 'Akses ditolak. Anda bukan admin.']);
        }

        return $next($request);
    }
}
