<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Message;
use App\Models\User;

class ChatController extends Controller
{
    public function userRoom()
    {
        $userId = session('user_id');
        $productId = session('product_id');
        // Ambil pesan hanya untuk user yang sedang login
        // Reset notifCount: tandai semua pesan yang sudah dibalas admin sebagai sudah dibaca
        Message::where('user_id', $userId)->whereNotNull('reply')->update(['is_read' => true]);
        $messages = Message::where('user_id', $userId)->orderBy('created_at')->get();
        $user = User::find($userId);
        return view('home.chat-room', compact('messages', 'user', 'productId'));
    }

    public function send(Request $request)
    {
        $userId = session('user_id');
        $user = User::find($userId);
        if (!$user) {
            return redirect()->route('login')->with('error', 'Silakan login terlebih dahulu.');
        }
        Message::create([
            'user_id' => $userId,
            'name' => $user->name,
            'email' => $user->email,
            'message' => $request->message,
        ]);
        return redirect()->route('user.chat.room')->with('success', 'Pesan berhasil dikirim!');
    }
}
