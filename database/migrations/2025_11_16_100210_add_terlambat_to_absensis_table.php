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
    // Mengubah kolom ENUM untuk menambahkan 'Terlambat'
    // 'Hadir', 'Sakit', 'Izin' -> 'Hadir', 'Sakit', 'Izin', 'Terlambat'
    DB::statement("ALTER TABLE absensis MODIFY COLUMN status ENUM('Hadir', 'Sakit', 'Izin', 'Terlambat') NOT NULL");
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
    // Mengembalikan ke kondisi semula
    DB::statement("ALTER TABLE absensis MODIFY COLUMN status ENUM('Hadir', 'Sakit', 'Izin') NOT NULL");
    }
};
