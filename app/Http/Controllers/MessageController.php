<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Message;
use App\Models\Product;
use Illuminate\Support\Facades\Auth;

class MessageController extends Controller
{
    public function store(Request $request, $productId)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email',
            'message' => 'required|string',
        ]);
        $userId = session('user_id');
        Message::create([
            'user_id' => $userId,
            'product_id' => $productId,
            'name' => $request->name,
            'email' => $request->email,
            'message' => $request->message,
        ]);
        return back()->with('success', 'Pesan berhasil dikirim ke admin!');
    }

    public function index()
    {
        $messages = Message::with('user', 'product')->latest()->get();
        return view('admin.messages', compact('messages'));
    }
}
