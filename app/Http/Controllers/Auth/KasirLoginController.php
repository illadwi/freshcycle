<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class KasirLoginController extends Controller
{
    public function showLoginForm()
    {
        return view('kasir.login');
    }

    public function login(Request $request)
    {
        $credentials = $request->only('email', 'password');

        if (Auth::attempt($credentials)) {
           return redirect()->route('kasir.dashboard');; // sesuaikan halaman dashboard kasir
        }

        return back()->withErrors([
            'email' => 'Email atau password salah.',
        ])->onlyInput('email');
    }

    public function logout(Request $request)
{
    Auth::logout(); // logout user saat ini
    $request->session()->invalidate();
    $request->session()->regenerateToken();

    return redirect('/kasir/login'); // arahkan ke halaman login kasir
}

}
