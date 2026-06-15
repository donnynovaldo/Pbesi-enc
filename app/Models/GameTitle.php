<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class GameTitle extends Model
{
    // Pastikan fillable sudah mendefinisikan semua kolom yang akan diisi
    protected $fillable = [
        'title',
        'genre',
        'description',
        'image'
    ];
}
