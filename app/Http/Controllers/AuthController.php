<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    // Proses logout
    public function logout(Request $request)
    {
        $request->session()->forget('user_id');
        $request->session()->flush();
        return redirect()->route('home')->with('success', 'Berhasil logout!');
    }
    // Tampilkan form register admin
    public function showRegisterAdmin()
    {
        return view('admin.register-admin');
    }

    // Proses register admin
    public function registerAdmin(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|string|min:6|confirmed',
        ]);
        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => bcrypt($request->password),
            'role_id' => 2 // role admin
        ]);
        return redirect()->route('admin.user')->with('success', 'Admin berhasil didaftarkan!');
    }
    // Halaman profil user/admin
    public function profile()
    {
        $user = null;
        if (session()->has('user_id')) {
            $user = User::find(session('user_id'));
        }
        if (!$user) {
            return redirect()->route('login')->withErrors(['email' => 'Silakan login terlebih dahulu']);
        }
        if ($user->role_id == 1) {
            return view('profile', compact('user'));
        } else {
            return view('profile-admin', compact('user'));
        }
    }
    // Proses login user
    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        $user = User::where('email', $request->email)->first();
        if ($user && Hash::check($request->password, $user->password)) {
            // Simpan session login sederhana
            session(['user_id' => $user->id]);
            // Redirect sesuai role
            if (isset($user->role_id) && $user->role_id == 1) {
                // Role user
                return redirect()->route('home')->with('success', 'Anda berhasil login!');
            } else {
                // Role admin
                return redirect()->route('dashboard')->with('success', 'Login berhasil sebagai admin!');
            }
        }
        return back()->withErrors(['email' => 'Email atau password salah']);
    }

    // Proses registrasi user
    public function register(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255|unique:users,name',
            'email' => 'required|string|email|max:255|unique:users,email',
            'password' => 'required|string|min:6|confirmed',
        ]);

        // Cari ID role 'user'
        $roleUser = \App\Models\Role::where('name', 'user')->first();
        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role_id' => $roleUser ? $roleUser->id : 1, // default 1 jika tidak ditemukan
        ]);

        // Simpan session login sederhana
        session(['user_id' => $user->id]);
        // Redirect ke halaman home setelah register
        return redirect()->route('home')->with('success', 'Berhasil membuat akun!');
    }
}