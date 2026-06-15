<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MatchSchedule extends Model
{
    protected $fillable = [
        'team1',
        'team2',
        'date',
        'time',
        'stage',
        'status',
        'stream_link',
        'game',
        'group',
        'score1',
        'score2',
        'description',
        'venue',
        'patch',
        'referee',
        'mvp',
        'attendance',
        'viewership',
        'logo1',
        'logo2' // Tambahkan ini
    ];
}
