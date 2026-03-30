<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('chats', function (Blueprint $table) {
            // 1. Tambahkan kolom receiver_id (penerima pesan pribadi)
            $table->foreignId('receiver_id')
                ->nullable() // Nullable karena chat grup project tidak butuh receiver_id
                ->after('user_id')
                ->constrained('users')
                ->onDelete('cascade');

            // 2. Ubah project_id menjadi nullable
            // Ini agar kita bisa mengirim chat tanpa harus terikat ke sebuah project
            $table->foreignId('project_id')->nullable()->change();
        });
    }

    public function down(): void
    {
        Schema::table('chats', function (Blueprint $table) {
            $table->dropForeign(['receiver_id']);
            $table->dropColumn('receiver_id');
            $table->foreignId('project_id')->nullable(false)->change();
        });
    }
};
