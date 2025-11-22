<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('settings', function (Blueprint $table) {
        $table->id();
        $table->time('jam_masuk_kantor')->default('08:00:00'); // Jam default
        $table->time('jam_pulang_kantor')->default('17:00:00'); // Jam default
        $table->timestamps();
    });

    // PENTING: Isi data default untuk baris pertama
    DB::table('settings')->insert([
        'jam_masuk_kantor' => '08:00:00',
        'jam_pulang_kantor' => '17:00:00',
        'created_at' => now(),
        'updated_at' => now(),
    ]);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('settings');
    }
};
