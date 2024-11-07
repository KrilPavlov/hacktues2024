<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BlackFriday extends Model
{
    use HasFactory;

    protected $fillable = [
        'start_date',
        'end_date',
        'limit',
        'title'
    ];

    protected $casts = [
        'start_date' => 'datetime',
        'end_date' => 'datetime',
    ];

    protected $table = 'black_friday';

    // Scopes
    public function scopeActive($query)
    {
        return $query->where('start_date', '<=', now())->where('end_date', '>=', now());
    }
}
