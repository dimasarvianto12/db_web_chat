<?php

namespace App\Http\Controllers;

use App\Models\Message;
use App\Models\User;
use App\Models\Group;
use App\Events\MessageSent;
use App\Events\GroupMessageSent;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ChatController extends Controller
{
    public function index()
    {
        $users = User::where('id', '!=', Auth::id())->get();
        
        // Mengambil hanya grup yang diikuti oleh user yang sedang login
        $groups = Auth::user()->groups; 

        return view('dashboard', compact('users', 'groups'));
    }

    // Pembuatan Grup Baru
    public function createGroup(Request $request)
    {
        $request->validate(['name' => 'required|string|max:255']);

        // 1. Buat Grup Baru
        $group = Group::create([
            'name' => $request->name,
            'creator_id' => Auth::id()
        ]);

        // 2. Otomatis masukkan pembuat grup sebagai anggota pertama
        $group->users()->attach(Auth::id());

        return redirect()->back()->with('success', 'Grup berhasil dibuat!');
    }

    // Menambahkan Pengguna Lain ke Dalam Grup
    public function addUserToGroup(Request $request, $groupId)
    {
        $request->validate(['user_id' => 'required|exists:users,id']);
        
        $group = Group::findOrFail($groupId);

        // Validasi: Pastikan hanya pembuat grup (creator) yang bisa menambah anggota
        if ($group->creator_id !== Auth::id()) {
            return response()->json(['error' => 'Hanya admin pembuat grup yang bisa menambah anggota.'], 403);
        }

        // Cek apakah user tersebut sudah bergabung sebelumnya agar tidak duplikat
        if (!$group->users()->where('user_id', $request->user_id)->exists()) {
            $group->users()->attach($request->user_id);
        }

        return response()->json(['status' => 'Berhasil menambahkan pengguna ke grup!']);
    }

    public function getMessages($receiver_id)
    {
        $sender_id = Auth::id();
        $messages = Message::where(function($query) use ($sender_id, $receiver_id) {
            $query->where('sender_id', $sender_id)->where('receiver_id', $receiver_id);
        })->orWhere(function($query) use ($sender_id, $receiver_id) {
            $query->where('sender_id', $receiver_id)->where('receiver_id', $sender_id);
        })->orderBy('created_at', 'asc')->get();

        return response()->json($messages);
    }

    public function getGroupMessages($groupId)
    {
        // Memuat pesan berdasarkan ID grup yang dipilih secara dinamis
        $messages = Message::where('group_id', $groupId)->orderBy('created_at', 'asc')->get();
        return response()->json($messages);
    }

    public function sendMessage(Request $request)
    {
        $message = Message::create([
            'sender_id' => Auth::id(),
            'receiver_id' => $request->receiver_id,
            'group_id' => $request->group_id,
            'message' => $request->message,
        ]);

        if ($message->group_id) {
            broadcast(new GroupMessageSent($message))->toOthers();
        } else {
            broadcast(new MessageSent($message))->toOthers();
        }

        return response()->json(['status' => 'Message Sent!', 'message' => $message]);
    }
}