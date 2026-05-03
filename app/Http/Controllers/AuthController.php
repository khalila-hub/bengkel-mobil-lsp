<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function login()
    {
        return view('auth.login');
    }

    public function register()
    {
        return view('auth.register');
    }

    public function registerProses(Request $request)
    {
        $request->validate([
            'name'     => 'required|string|max:255',
            'email'    => 'required|email|unique:users',
            'password' => 'required|min:6|confirmed',
            'photo'    => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        $photoPath = null;
        if ($request->hasFile('photo')) {
            $photoPath = $request->file('photo')->store('photos', 'public');
        }

        User::create([
            'name'     => $request->name,
            'email'    => $request->email,
            'password' => Hash::make($request->password),
            'role'     => 'customer',
            'photo'    => $photoPath,
        ]);

        return redirect('/login')->with('success', 'Akun berhasil dibuat! Silakan login.');
    }

    public function loginProses(Request $request)
    {
        $defaultUsers = [
            ['name' => 'Admin Bengkel',  'email' => 'admin@gmail.com',    'password' => '123456', 'role' => 'admin'],
            ['name' => 'Customer Demo',  'email' => 'customer@gmail.com', 'password' => '123456', 'role' => 'customer'],
            ['name' => 'Mekanik Handal', 'email' => 'mekanik@gmail.com',  'password' => '123456', 'role' => 'mekanik'],
            ['name' => 'Kasir Rapi',     'email' => 'kasir@gmail.com',    'password' => '123456', 'role' => 'kasir'],
            ['name' => 'Owner Utama',    'email' => 'owner@gmail.com',    'password' => '123456', 'role' => 'owner'],
        ];

        foreach ($defaultUsers as $u) {
            if (!User::where('email', $u['email'])->exists()) {
                User::create([
                    'name'     => $u['name'],
                    'email'    => $u['email'],
                    'password' => Hash::make($u['password']),
                    'role'     => $u['role'],
                ]);
            }
        }

        if (Auth::attempt($request->only('email', 'password'), $request->boolean('remember'))) {
            $request->session()->regenerate();

            $role = Auth::user()->role;

            return match ($role) {
                'admin'    => redirect('/admin'),
                'mekanik'  => redirect('/mekanik'),
                'kasir'    => redirect('/kasir'),
                'owner'    => redirect('/owner'),
                'customer' => redirect('/customer'),
                default    => redirect('/dashboard'),
            };
        }

        return back()->withErrors(['email' => 'Email atau password salah.'])->withInput();
    }

    public function logout()
    {
        Auth::logout();
        request()->session()->invalidate();
        request()->session()->regenerateToken();
        return redirect('/login')->with('success', 'Berhasil logout.');
    }
}