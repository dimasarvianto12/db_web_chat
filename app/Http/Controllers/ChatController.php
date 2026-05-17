<?php

namespace App\Http\Controllers;

use App\Models\Message;
use App\Models\User;
use App\Events\MessageSent;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ChatController extends Controller
{
    // Menampilkan halaman chat utama dan daftar user
    public function index()
    {
        $users = User::where('id', '!=', Auth::id())->get();
        return view('dashboard', compact('users'));
    }

    // Mengambil chat antara user yang login dengan user lain
    public function getMessages($receiver_id)
    {
        $messages = Message::where(function($q) use ($receiver_id) {
            $q->where('sender_id', Auth::id())->where('receiver_id', $receiver_id);
        })->orWhere(function($q) use ($receiver_id) {
            $q->where('sender_id', $receiver_id)->where('receiver_id', Auth::id());
        })->get();

        return response()->json($messages);
    }

    // Menyimpan pesan baru dan mentrigger WebSocket
    public function sendMessage(Request $request)
    {
        $message = Message::create([
            'sender_id' => Auth::id(),
            'receiver_id' => $request->receiver_id,
            'message' => $request->message
        ]);

        // Kirim via WebSocket
        broadcast(new MessageSent($message))->toOthers();

        return response()->json(['status' => 'Message sent!', 'message' => $message]);
    }
}