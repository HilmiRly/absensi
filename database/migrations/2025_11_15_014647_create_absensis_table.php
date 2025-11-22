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
    Schema::create('absensis', function (Blueprint $table) {
            $table->id();
            // Menghubungkan ke tabel 'users'
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->date('tanggal_absensi');
            $table->time('jam_masuk')->nullable(); // Bisa NULL
            $table->time('jam_pulang')->nullable(); // Bisa NULL
            $table->enum('status', ['Hadir', 'Sakit', 'Izin']);
            $table->string('bukti')->nullable(); // Untuk path gambar
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('absensis');
    }
};
