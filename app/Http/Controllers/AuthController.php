<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;

class AuthController extends Controller
{
    /**
     * Menampilkan form login
     */
    public function loginForm()
    {
        // Jika user sudah login, redirect ke home
        if (auth()->check()) {
            return redirect()->route('home');
        }

        return view('auth.login');
    }

    /**
     * Proses login
     */
    public function login(Request $request)
    {
        // Validasi input
        $validator = Validator::make($request->all(), [
            'email' => 'required|email',
            'password' => 'required|min:6',
        ], [
            'email.required' => 'Email harus diisi',
            'email.email' => 'Format email tidak valid',
            'password.required' => 'Password harus diisi',
            'password.min' => 'Password minimal 6 karakter',
        ]);

        // Jika validasi gagal
        if ($validator->fails()) {
            return redirect()->route('loginForm')
                ->withErrors($validator)
                ->withInput($request->except('password'));
        }

        $credentials = $request->only('email', 'password');
        $remember = $request->has('remember');

        // Attempt login
        if (Auth::attempt($credentials, $remember)) {
            $request->session()->regenerate();

            // Redirect intended atau ke home
            return redirect()->intended(route('home'))
                ->with('success', 'Login berhasil! Selamat datang kembali.');
        }

        return redirect()->route('loginForm')
            ->with('error', 'Email atau password salah. Silakan coba lagi.')
            ->withInput($request->except('password'));
    }

    /**
     * Proses logout
     */
    public function logout(Request $request)
    {
        // Log activity sebelum logout
        \Log::info('User logged out', [
            'user_id' => Auth::id(),
            'email' => Auth::user()->email ?? 'Unknown',
            'ip_address' => $request->ip()
        ]);

        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('home')
            ->with('success', 'Anda telah berhasil logout.');
    }

}
