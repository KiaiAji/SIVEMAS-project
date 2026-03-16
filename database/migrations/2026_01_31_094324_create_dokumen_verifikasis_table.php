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
        Schema::create('dokumen_verifikasis', function (Blueprint $table) {
            $table->id();

            // Relasi ke tabel media_massas
            $table->foreignId('media_massa_id')
                  ->constrained('media_massas')
                  ->onDelete('cascade');

            // Nama dokumen/verifikasi (misal: "Terdaftar di Dewan Pers")
            $table->string('nama_dokumen');

            // Status verifikasi (PENTING: Hanya menerima 'ada' atau 'tidak')
            $table->enum('status', ['ada', 'tidak'])->default('tidak');

            // Petugas/verifikator (user yang login)
            $table->foreignId('verifier_id')
                  ->nullable()
                  ->constrained('users')
                  ->nullOnDelete();

            // Tanggal kapan diverifikasi
            $table->timestamp('tanggal_verifikasi')->nullable();

            $table->timestamps();
        });
    }

    /**
     * Balikkan migration.
     */
    public function down(): void
    {
        Schema::dropIfExists('dokumen_verifikasis');
    }
};