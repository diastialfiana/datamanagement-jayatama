<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class RedirectBasedOnRole
{
    public function handle(Request $request, Closure $next)
    {
        // Jika user sudah login
        if (Auth::check()) {
            $user = Auth::user();
            
            // Redirect berdasarkan role
            if ($user->isSuperAdmin()) {
                // Super Admin diarahkan ke admin routes
                if ($request->routeIs('register')) {
                    return redirect()->route('home')->with('info', 'Super Admin tidak bisa mendaftar sebagai user.');
                }
            } else {
                // User biasa tidak boleh akses admin-only routes
                $adminRoutes = ['users.*', 'documents.create', 'documents.edit', 'documents.destroy'];
                
                foreach ($adminRoutes as $route) {
                    if ($request->routeIs($route)) {
                        abort(403, 'Akses ditolak. Hanya Super Admin yang dapat mengakses halaman ini.');
                    }
                }
            }
        }
        
        return $next($request);
    }
}