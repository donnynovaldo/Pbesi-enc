<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Standing extends Model
{
    // Buka gembok keamanan Laravel untuk kolom-kolom ini
    protected $fillable = [
        'rank',
        'team',
        'group',
        'played',
        'wins',
        'losses',
        'points',
        'status',
        'logo'
    ];
}
