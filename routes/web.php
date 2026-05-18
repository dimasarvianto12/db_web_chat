<?php

use App\Http\Controllers\ChatController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Kumpulan rute web untuk aplikasi chat real-time.
|
*/

// 1. Rute Halaman Depan (Welcome)
Route::get('/', function () {
    return view('welcome');
});

// 2. KUMPULAN RUTE YANG WAJIB LOGIN (AUTH)
Route::middleware(['auth', 'verified'])->group(function () {
    
    // Rute utama dashboard (Hanya satu dan langsung mengarah ke Controller)
    Route::get('/dashboard', [ChatController::class, 'index'])->name('dashboard');
    
    // Rute kirim pesan baru (POST)
    Route::post('/messages', [ChatController::class, 'sendMessage']);
    
    // Rute ambil riwayat grup (Harus di atas rute berparameter id)
    Route::get('/group-messages', [ChatController::class, 'getGroupMessages']);
    
    // Rute ambil riwayat pesan pribadi (Ditaruh di paling bawah agar tidak bentrok)
    Route::get('/messages/{receiver_id}', [ChatController::class, 'getMessages']);

    // Rute Manajemen Profil User (Bawaan Laravel Breeze)
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
    Route::get('/messages/{receiver_id}', [ChatController::class, 'getMessages']);
    Route::get('/group-messages/{group_id}', [ChatController::class, 'getGroupMessages']); // Diubah agar dinamis {group_id}
    Route::post('/messages', [ChatController::class, 'sendMessage']);
    
    // Rute Baru Fitur Managemen Grup
    Route::post('/groups', [ChatController::class, 'createGroup'])->name('groups.create');
    Route::post('/groups/{groupId}/add-user', [ChatController::class, 'addUserToGroup']);
});

// Memuat rute autentikasi bawaan Laravel Breeze (Login, Register, dll)
require __DIR__.'/auth.php';