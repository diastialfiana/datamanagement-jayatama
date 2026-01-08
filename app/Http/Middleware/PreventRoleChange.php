<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class PreventRoleChange
{
    public function handle(Request $request, Closure $next)
    {
        // Jika user mencoba mengakses register padahal sudah login
        if ($request->route()->named('register') && auth()->check()) {
            return redirect()->route('home')->with('error', 'Anda sudah login. Logout terlebih dahulu untuk membuat akun baru.');
        }

        return $next($request);
    }
}