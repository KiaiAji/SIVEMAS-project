<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Menghapus tabel lama jika ada agar benar-benar bersih
        Schema::dropIfExists('media_massas');

        Schema::create('media_massas', function (Blueprint $table) {
            $table->id();
            $table->string('nama_perusahaan')->nullable(); // PT / Badan Hukum
            $table->string('nama'); // Nama Media (Contoh: Rakyat Bengkulu)
            $table->enum('jenis_media', ['Online', 'Cetak', 'Elektronik']);
            $table->string('nama_pimpinan')->nullable();
            $table->string('telp', 25)->nullable();
            $table->string('link_media')->nullable(); // Website URL
            $table->text('alamat')->nullable();
            $table->string('periode')->default('2026');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('media_massas');
    }
};