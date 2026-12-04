<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    // tampilkan halaman login (view: resources/views/auth/login.blade.php — huruf kecil!)
    public function index()
    {
        return view('auth.login');
    }

    // proses login
    public function authenticate(Request $request)
    {
        $credentials = $request->validate([
            'email'    => 'required|email',
            'password' => 'required',
        ], [
            'email.required'    => 'Email wajib diisi.',
            'email.email'       => 'Format email belum benar.',
            'password.required' => 'Password wajib diisi.',
        ]);

        // checkbox "Ingat saya" -> remember token
        if (Auth::attempt($credentials, $request->boolean('remember'))) {
            $request->session()->regenerate();

            // belum isi biodata -> arahkan ke profil
            if (! Auth::user()->profile) {
                return redirect()->route('profile.edit');
            }

            return redirect()->intended(route('home'));
        }

        // onlyInput: email tetap terisi, password tidak dikembalikan
        return back()
            ->withErrors(['email' => 'Email atau password salah.'])
            ->onlyInput('email');
    }

    // logout
    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }
}
