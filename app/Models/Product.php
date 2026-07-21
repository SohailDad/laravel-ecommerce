<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'category',
        'price',
        'old_price',
        'rating',
        'badge',
        'description',
        'image_url',
        'hover_image_url',
        'stock',
    ];
}
