<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Jalankan migration.
     */
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            // Tambahkan kolom "role" setelah kolom email
            $table->string('role')->default('user')->after('email');
        });
    }

    /**
     * Balikkan perubahan migration.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            // Hapus kolom "role" jika rollback
            $table->dropColumn('role');
        });
    }
};
