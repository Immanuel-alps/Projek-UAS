<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('beasiswas', function (Blueprint $table) {
            $table->id();
            $table->string('judul'); // Judul Program Beasiswa
            $table->text('deskripsi_singkat')->nullable(); 
            $table->longText('deskripsi_lengkap')->nullable(); // Detail Rinci
            $table->date('tanggal_buka');
            $table->date('tanggal_tutup');
            $table->string('status', 20)->default('Aktif'); // Aktif/Tutup
            $table->string('gambar')->nullable(); // Nama file gambar/banner
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('beasiswas');
    }
};