<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ItemMedia extends Model
{
    use HasFactory;

    protected $table = 'items_media';

    // Relations
    public function item()
    {
        return $this->belongsTo(Item::class, 'item');
    }

    // Helper functions
    public function getBig()
    {
        return asset('Images/Items/Big/'.$this->image);
    }
}
