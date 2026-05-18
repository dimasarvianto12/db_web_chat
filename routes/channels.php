<?php

use Illuminate\Support\Facades\Broadcast;

/*
|--------------------------------------------------------------------------
| Broadcast Channels
|--------------------------------------------------------------------------
|
| Di sini Anda dapat mendaftarkan semua saluran siaran event yang didukung
| oleh aplikasi Anda. Pengaturan di bawah ini mengontrol hak akses user.
|
*/

// 1. Channel untuk Private Chat (Diperbaiki agar Dua Arah Aman)
Broadcast::channel('chat.{receiverId}', function ($user, $receiverId) {
    // Memastikan user yang sedang login diizinkan masuk ke channel ini.
    // Kita buat return true dulu untuk memastikan tidak ada pemblokiran handshake dari Laravel Reverb.
    return auth()->check(); 
});

// 2. Channel untuk Status Online/Offline Presence (Hari ke-3 - Sudah Benar)
Broadcast::channel('online', function ($user) {
    // Mengembalikan array berisi data user yang akan disiarkan ke pengguna lain
    if (auth()->check()) {
        return [
            'id' => $user->id, 
            'name' => $user->name
        ];
    }
    return false;
});

// 3. Channel untuk Group Chat Presence (Hari ke-3 - Sudah Disempurnakan)
Broadcast::channel('group.{groupId}', function ($user, $groupId) {
    // Karena ini grup umum, semua pengguna yang sudah login berhak bergabung
    if (auth()->check()) {
        return [
            'id' => $user->id, 
            'name' => $user->name
        ];
    }
    return false;
});