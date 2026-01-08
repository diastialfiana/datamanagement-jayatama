<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Foundation\Auth\AuthenticatesUsers;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LoginController extends Controller
{
    use AuthenticatesUsers;

    protected $redirectTo = '/home';

    public function __construct()
    {
        $this->middleware('guest')->except('logout');
    }

    protected function authenticated(Request $request, $user)
    {
        // Custom redirect berdasarkan role
        if ($user->isSuperAdmin()) {
            return redirect()->route('home')->with('success', 'Selamat datang, Super Admin!');
        } else {
            return redirect()->route('home')->with('success', 'Selamat datang!');
        }
    }

    protected function credentials(Request $request)
    {
        // Tambahkan validasi tambahan jika perlu
        return $request->only($this->username(), 'password');
    }

    protected function sendFailedLoginResponse(Request $request)
    {
        return redirect()->back()
            ->withInput($request->only($this->username(), 'remember'))
            ->withErrors([
                $this->username() => 'Email atau password salah.',
            ])
            ->with('error', 'Login gagal. Periksa email dan password Anda.');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/')
            ->with('success', 'Anda telah logout. Sampai jumpa!');
    }
}