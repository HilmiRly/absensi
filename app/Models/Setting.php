<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Setting extends Model
{
    use HasFactory;

    // Tambahkan ini
    protected $fillable = [
        'jam_masuk_kantor',
        'jam_pulang_kantor',
    ];
}