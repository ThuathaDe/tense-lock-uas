<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Room extends Model
{
    protected $fillable = [
        'room_number',
        'badge',
        'title',
        'description',
        'code_digits',
    ];

    protected $casts = [
        'code_digits' => 'array',
    ];

    public function questions(): HasMany
    {
        return $this->hasMany(Question::class)->orderBy('id');
    }
}
