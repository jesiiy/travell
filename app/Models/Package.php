<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Package extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'destination',
        'price',
        'duration_days',
        'rating',
        'tags',
        'description',
    ];

    protected $casts = [
        'tags' => 'array',
        'price' => 'float',
        'rating' => 'float',
        'duration_days' => 'integer',
    ];
}

