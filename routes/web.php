<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\MessageController;
use App\Http\Controllers\ChatController;
use App\Http\Controllers\AdminChatController;

// Edit dan hapus user

// Detail user
Route::get('/admin/user/{id}/detail', [AdminController::class, 'detailUser'])->name('admin.user.detail');
// Edit dan hapus user
Route::get('/admin/user/{id}/edit', [AdminController::class, 'editUser'])->name('admin.user.edit');
Route::put('/admin/user/{id}', [AdminController::class, 'updateUser'])->name('admin.user.update');
Route::delete('/admin/user/{id}', [AdminController::class, 'deleteUser'])->name('admin.user.delete');

// Chat customer di admin
Route::get('/admin/chat-customer', [AdminChatController::class, 'index'])->name('admin.chat.customer');
Route::get('/admin/chat-customer/{userId}', [AdminChatController::class, 'room'])->name('admin.chat.room');
Route::post('/admin/chat-customer/{userId}/reply', [AdminChatController::class, 'reply'])->name('admin.chat.reply');

// Kirim pesan user ke admin
Route::post('/product/{id}/message', [MessageController::class, 'store'])->name('product.message');

// Room chat user dengan admin
Route::get('/chat-admin', [ChatController::class, 'userRoom'])->name('user.chat.room');
Route::post('/chat-admin/send', [ChatController::class, 'send'])->name('user.chat.send');

// Halaman kirim pesan user ke admin
Route::get('/kirim-pesan', function() {
    $user = null;
    if(session()->has('user_id')) {
        $user = \App\Models\User::find(session('user_id'));
    }
    return view('home.send-message', compact('user'));
})->name('user.message.form');
// Proses kirim pesan user ke admin
Route::post('/kirim-pesan', [App\Http\Controllers\MessageController::class, 'store'])->name('user.message.send');

// Logout
Route::post('/logout', [App\Http\Controllers\AuthController::class, 'logout'])->name('logout');
// Register admin
Route::get('/admin/register', [App\Http\Controllers\AuthController::class, 'showRegisterAdmin'])->name('admin.register.form');
Route::post('/admin/register', [App\Http\Controllers\AuthController::class, 'registerAdmin'])->name('admin.register');

// Tentang Kami
Route::get('/tentang-kami', function() {
    return view('home.tentang-kami');
})->name('tentang-kami');

// Route profil user/admin
Route::get('/profile', [App\Http\Controllers\AuthController::class, 'profile'])->name('profile');
Route::get('/home', [HomeController::class, 'HomePage'])->name('home');
Route::get('/admin', function() {
    if (!session()->has('user_id')) {
        return redirect()->route('login');
    }
    $user = \App\Models\User::find(session('user_id'));
    if (!$user || $user->role_id != 2) {
        return redirect()->route('home')->with('error', 'Hanya admin yang bisa mengakses dashboard');
    }
    return app(\App\Http\Controllers\AdminController::class)->adminPage();
})->name('dashboard');
Route::get('/admin/user', [AdminController::class, 'userManagement'])->name('admin.user');
Route::get('/product', [ProductController::class, 'product'])->name('product');
Route::get('/product/{id}', [ProductController::class, 'detail'])->name('product.detail');
Route::get('/product/{id}/edit', [ProductController::class, 'edit'])->name('product.edit');
Route::post('/product/{id}/update', [ProductController::class, 'update'])->name('product.update');
Route::get('/category', [CategoryController::class, 'category'])->name('category');
Route::get('/category/{id}/edit', [CategoryController::class, 'edit'])->name('category.edit');
Route::put('/category/{id}', [CategoryController::class, 'update'])->name('category.update');
Route::delete('/category/{id}', [CategoryController::class, 'destroy'])->name('category.destroy');
Route::get('/create-category', [CategoryController::class, 'create_category'])->name('category.create');
Route::post('/store-category', [CategoryController::class, 'store'])->name('category.store');
Route::get('/create-product', [ProductController::class, 'create_product'])->name('create-product');
Route::post('/product/store', [ProductController::class, 'store'])->name('product.store');
Route::delete('/product/{id}', [ProductController::class, 'destroy'])->name('product.destroy');

Route::get('/', function () {
    return view('welcome');
});

Route::get('/login', function() {
    return view('auth.login');
})->name('login');
// Route POST untuk proses login
Route::post('/login', [App\Http\Controllers\AuthController::class, 'login'])->name('login.post');

Route::get('/register', function() {
    return view('auth.register');
})->name('register');

// Route POST untuk proses register
Route::post('/register', [App\Http\Controllers\AuthController::class, 'register'])->name('register.post');