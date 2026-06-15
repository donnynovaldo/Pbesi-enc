<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class HeroBanner extends Model
{
    protected $fillable = [
        'eventDate',
        'location',
        'headlineMain',
        'headlineAccent',
        'subtitle',
        'backgroundImage',
        'ctaNewsLabel',
        'ctaDetailsLabel'
    ];
}
