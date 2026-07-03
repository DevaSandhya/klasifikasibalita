<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller {

    // REGISTER
    public function register(Request $request) {

        $request->validate([
            'name' => 'required',
            'email' => 'required|unique:users', // hapus |email
            'password' => 'required|confirmed|min:6'
        ]);

        User::create([
            'name' => $request->name,
            'email' => $request->email, // sekarang berfungsi sebagai username
            'password' => Hash::make($request->password)
        ]);

        return redirect('/login')
            ->with('success', 'Registrasi berhasil, silakan login');
    }

    // LOGIN
    public function login(Request $request) {

        $credentials = $request->only('email', 'password');

        if (!Auth::attempt($credentials)) {
            return back()
                ->withErrors([
                    'email' => 'Username atau password salah'
                ])
                ->withInput();
        }

        return redirect('/dashboard');
    }

    // LOGOUT
    public function logout(Request $request) {

        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/');
    }
}