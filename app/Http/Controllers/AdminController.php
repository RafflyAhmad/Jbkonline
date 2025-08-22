<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Category;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    // Tampilkan detail user
    public function detailUser($id)
    {
        $user = \App\Models\User::findOrFail($id);
        return view('admin.detail-user', compact('user'));
    }
    public function adminPage()
    {
        $user = \App\Models\User::find(session('user_id'));
        if (!$user || $user->role_id != 2) {
            return redirect()->route('home')->with('error', 'Hanya admin yang bisa mengakses dashboard');
        }
        $users = \App\Models\User::all();
        $products = \App\Models\Product::all();
        return view('admin.dashboard', compact('users', 'products'));
    }

    public function userManagement()
    {
        $users = \App\Models\User::all();
        return view('admin.user', compact('users'));
    }

    // Tampilkan form edit user
    public function editUser($id)
    {
        $user = \App\Models\User::findOrFail($id);
        return view('admin.edit-user', compact('user'));
    }

    // Update data user
    public function updateUser(Request $request, $id)
    {
        $user = \App\Models\User::findOrFail($id);
        $user->name = $request->name;
        $user->email = $request->email;
        $user->role_id = $request->role_id;
        $user->save();
        return redirect()->route('admin.user')->with('success', 'User berhasil diupdate');
    }

    // Hapus user
    public function deleteUser($id)
    {
        $user = \App\Models\User::findOrFail($id);
        $user->delete();
        return redirect()->route('admin.user')->with('success', 'User berhasil dihapus');
    }
}