<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\User;

class AuthController extends Controller
{
    // =======================
    // SHOW LOGIN PAGE
    // =======================
    public function showLogin()
    {
        return view('auth.login');
    }

    // =======================
    // PROCESS LOGIN
    // =======================
    public function login(Request $request)
    {
        $request->validate([
            'email'    => 'required|email',
            'password' => 'required'
        ]);

        $credentials = $request->only('email', 'password');

        if (Auth::attempt($credentials)) {

            $request->session()->regenerate();

            return redirect()->route('dashboard');
        }

        return back()->withErrors([
            'email' => 'Email atau password salah!'
        ]);
    }

    // =======================
    // SHOW REGISTER PAGE
    // =======================
    public function showRegister()
    {
        return view('auth.register');
    }

    // =======================
    // PROCESS REGISTER
    // =======================
    public function register(Request $request)
    {
        $request->validate([
            'name'     => 'required|string|max:255',
            'email'    => 'required|email|unique:users,email',
            'password' => 'required|min:6|confirmed'
        ]);

        $user = User::create([
            'name'     => $request->name,
            'email'    => $request->email,
            'password' => bcrypt($request->password)
        ]);

        // Tidak otomatis login kalau mau diarahkan ke login dulu:
        // return redirect()->route('login')->with('success', 'Registrasi berhasil! Silakan login.');

        Auth::login($user); // Kalau mau langsung masuk dashboard

        return redirect()->route('dashboard');
    }

    // =======================
    // LOGOUT
    // =======================
    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }
}