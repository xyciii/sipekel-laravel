<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('penilaians', function (Blueprint $table) {
            $table->id();
            // Menghubungkan ke tabel kelas (Wajib menurut modul)
            $table->foreignId('kelas_id')->constrained('kelas')->onDelete('cascade');
            // Menghubungkan ke tabel users (siapa penilainya)
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade'); 
            $table->integer('skor_total'); // Sesuai modul, bukan skor_kebersihan
            $table->text('catatan')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('penilaians');
    }
};