<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class LinsonmotoProduct extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'category',
        'price',
        'in_stock',
        'brand',
        'options',
        'description',
        'main_image',
        'other_images',
        'linsonmoto_id'
    ];
}
