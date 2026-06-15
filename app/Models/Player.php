<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Player extends Model
{
    /**
     * Pintu keamanan: Gabungkan semua kolom menjadi SATU array saja.
     */
    protected $fillable = [
        'nickname',
        'name',
        'role',
        'game',
        'nationality',
        'image',
        'favorite_heroes',
        'signature_heroes',
        'age',
        'origin',
        'current_club',
        'career_start',
        'instagram',
        'twitter',
        'achievements',
        'dob',
        'win_rate' // 👈 Pastikan 2 ini ada!
    ];
    /**
     * Casting agar data JSON dari Figma terbaca sebagai Array di React.
     */
    protected $casts = [
        'signature_heroes' => 'array',
        'achievements' => 'array',
    ];
}
