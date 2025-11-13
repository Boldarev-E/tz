<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ParserSetting extends Model
{
    protected $fillable = [
        'yandex_url',
        'organization_name',
        'is_active',
        'last_parsed_at',
        'total_reviews_count',
        'average_rating',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'last_parsed_at' => 'datetime',
        'average_rating' => 'decimal:2',
        'total_reviews_count' => 'integer',
    ];
}
