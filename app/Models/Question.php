<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Question extends Model
{
    protected $fillable = [
        'room_id',
        'question_type',
        'context',
        'question_text',
        'visual_type',
        'options',
        'correct_index',
        'hint',
        'explanation',
    ];

    protected $casts = [
        'options' => 'array',
    ];

    public function room(): BelongsTo
    {
        return $this->belongsTo(Room::class);
    }
}
