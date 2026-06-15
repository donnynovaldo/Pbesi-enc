<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class StoreItem extends Model
{
    protected $fillable = [
        'name',
        'subtitle',
        'price',
        'originalPrice',
        'category',
        'badge',
        'img',
        'sizes',
        'url'
    ];
}
