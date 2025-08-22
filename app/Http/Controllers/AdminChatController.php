<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Message;
use App\Models\User;

class AdminChatController extends Controller
{
    public function index()
    {
        $users = User::whereHas('messages')->get();
        // Hitung pesan belum dibaca per user
        $unreadCounts = [];
        foreach ($users as $user) {
            $unreadCounts[$user->id] = Message::where('user_id', $user->id)->whereNull('reply')->count();
        }
        return view('admin.chat-customer', compact('users', 'unreadCounts'));
    }

    public function room($userId)
    {
        $users = User::whereHas('messages')->get();
        $selectedUser = User::find($userId);
        $chatMessages = Message::where('user_id', $userId)->orderBy('created_at')->get();
        // Hitung pesan belum dibaca per user
        $unreadCounts = [];
        foreach ($users as $user) {
            $unreadCounts[$user->id] = Message::where('user_id', $user->id)->whereNull('reply')->count();
        }
        // Tandai semua pesan user ini sebagai sudah dibaca (reply = '') jika belum dibalas
        Message::where('user_id', $userId)->whereNull('reply')->update(['reply' => '']);
        return view('admin.chat-customer', compact('users', 'selectedUser', 'chatMessages', 'unreadCounts'));
    }

    public function reply(Request $request, $userId)
    {
        $request->validate(['reply' => 'required|string']);
        // Balas pesan terakhir user
        $lastMsg = Message::where('user_id', $userId)->latest()->first();
        if($lastMsg) {
            $lastMsg->reply = $request->reply;
            $lastMsg->save();
        }
        return redirect()->route('admin.chat.room', $userId)->with('success', 'Balasan berhasil dikirim!');
    }
}
