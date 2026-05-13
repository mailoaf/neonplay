<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'description',
        'category',
        'image',
        'price_per_day',
        'stock',
        'status',
        'specs',
        'games',
    ];

    protected $casts = [
        'specs' => 'array',
        'games' => 'array',
    ];
}
