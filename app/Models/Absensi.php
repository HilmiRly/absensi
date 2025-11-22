<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Absensi extends Model
{
    use HasFactory;

    // Kolom yang boleh diisi massal
    protected $fillable = [
        'user_id',
        'tanggal_absensi',
        'jam_masuk',
        'jam_pulang',
        'status',
        'bukti',
    ];

    /**
     * Relasi ke User
     * Satu absensi hanya dimiliki oleh satu user
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}