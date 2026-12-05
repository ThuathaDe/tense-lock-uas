<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Leaderboard extends Model
{
    protected $fillable = [
        'player_name',
        'mode_slug',
        'mode_label',
        'score',
        'accuracy',
        'duration_seconds',
        'won',
    ];

    protected $casts = [
        'won' => 'boolean',
    ];
}