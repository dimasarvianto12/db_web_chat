<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
{
    // 1. Tabel untuk Group Chat
    Schema::create('groups', function (Blueprint $table) {
        $table->id();
        $table->string('name');
        $table->timestamps();
    });

    // 2. Tabel Pivot untuk menghubungkan User ke Group (Many-to-Many)
    Schema::create('group_user', function (Blueprint $table) {
        $table->id();
        $table->foreignId('group_id')->constrained()->onDelete('cascade');
        $table->foreignId('user_id')->constrained()->onDelete('cascade');
        $table->timestamps();
    });

    // 3. Tabel untuk Menyimpan Pesan (Private & Group)
    Schema::create('messages', function (Blueprint $table) {
        $table->id();
        $table->foreignId('sender_id')->constrained('users')->onDelete('cascade');
        
        // Jika keduannya di bawah ini nullable, sistem tahu tipe chat-nya:
        // Jika receiver_id terisi = Private Chat. Jika group_id terisi = Group Chat.
        $table->foreignId('receiver_id')->nullable()->constrained('users')->onDelete('cascade');
        $table->foreignId('group_id')->nullable()->constrained('groups')->onDelete('cascade');
        
        $table->text('message');
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('chats_and_groups_tables');
    }
};
