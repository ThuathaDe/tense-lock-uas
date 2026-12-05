<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Material extends Model
{
    protected $fillable = [
        'category_slug',
        'category_title',
        'slide_ref',
        'title',
        'subtitle',
        'formula',
        'content',
        'sort_order',
    ];

    protected $casts = [
        'content' => 'array',
    ];
}
