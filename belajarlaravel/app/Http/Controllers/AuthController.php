<?php

namespace App\Http\Controllers;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;


class AuthController extends Controller
{
    public function loginForm() {
        return view('auth.login');
    }


    public function registerForm() {
        return view('auth.register');
    }


    public function register(Request $request) {
        $request->validate([
            'name' => 'required',
            'email' => 'required|email|unique:users',
            'password' => 'required|confirmed|min:6',
            'role' => 'required|in:penjaga,pembeli'
        ]);


        User::create([
            'name' => $request->name,
            'email' => $request->email,
            'role' => $request->role,
            'password' => Hash::make($request->password),
        ]);


        return redirect()->route('login')->with('success', 'Pendaftaran berhasil');
    }


    public function login(Request $request) {
        $credentials = $request->validate([
            'email' => 'required',
            'password' => 'required'
        ]);


        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();
            $role = auth()->user()->role;


            return match ($role) {
                'admin' => redirect()->route('admin.dashboard'),
                'penjaga' => redirect()->route('product'),
                'pembeli' => redirect()->route('pembeli.dashboard'),
                default => redirect('/login'),
            };
        }


        return back()->withErrors(['email' => 'Login gagal'])->withInput();
    }


    public function logout(Request $request) {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect('/login');
    }
}
