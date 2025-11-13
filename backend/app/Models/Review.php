<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Review extends Model
{
    protected $fillable = [
        'author_name',
        'rating',
        'review_text',
        'published_at',
        'yandex_review_hash',
    ];

    protected $casts = [
        'published_at' => 'datetime',
        'rating' => 'integer',
    ];
}
