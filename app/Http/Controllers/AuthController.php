<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    public function showLoginForm()
    {
        if (Auth::check()) {
            return redirect()->route('arsip.index');
        }

        return view('auth.login');
    }

    public function login(Request $request)
    {
        $request->validate([
            'login'    => ['required', 'string'],
            'password' => ['required', 'string'],
        ]);

        $loginInput = trim($request->input('login'));
        $password = $request->input('password');
        $remember = $request->boolean('remember');

        // Check if input is email or username
        $isEmail = filter_var($loginInput, FILTER_VALIDATE_EMAIL);

        $attemptCredentials = $isEmail
            ? ['email' => $loginInput, 'password' => $password]
            : ['username' => $loginInput, 'password' => $password];

        if (Auth::attempt($attemptCredentials, $remember)) {
            $request->session()->regenerate();
            return redirect()->intended(route('arsip.index'))
                ->with('success', 'Selamat datang di Sistem Informasi Pelacakan Akte Cerai PA Sumber.');
        }

        // Fallback attempt: if they entered username as email or vice-versa
        if (!$isEmail && Auth::attempt(['email' => $loginInput, 'password' => $password], $remember)) {
            $request->session()->regenerate();
            return redirect()->intended(route('arsip.index'))
                ->with('success', 'Selamat datang di Sistem Informasi Pelacakan Akte Cerai PA Sumber.');
        }

        return back()->withErrors([
            'login' => 'Username / Email atau kata sandi tidak sesuai.',
        ])->onlyInput('login');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login')->with('success', 'Anda telah berhasil keluar dari sistem.');
    }
}
