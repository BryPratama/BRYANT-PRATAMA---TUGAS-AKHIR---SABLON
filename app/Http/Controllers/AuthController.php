<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    public function showLogin() {
        return view('auth.login');
    }
    public function processLogin(Request $request) {
        $request->validate([
            'username' => 'required',
            'password' => 'required',
        ]);
        $kredensial = $request->only('username', 'password');

        if (Auth::attempt($kredensial)) {
            $request->session()->regenerate();
            $user = Auth::user();
            if ($user->role == 'ak') {
                return redirect()->route('ak.dashboard');
            } elseif ($user->role == 'pemilik') {
                return redirect()->route('pemilik.dashboard');
            } elseif ($user->role == 'pq') {
                return redirect()->route('pq.dashboard');
            }
        }
        return back()->withErrors([
            'username' => 'Username atau password salah!',
        ]);
    }
    public function logout(Request $request) {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect('/login');
    }
}