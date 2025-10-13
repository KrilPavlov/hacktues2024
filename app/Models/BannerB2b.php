<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BannerB2b extends Model
{
    use HasFactory;

    protected $connection = 'b2b_admin';
    protected $table = 'banners';

    public function scopeActive(Builder $query): void
    {
        $query->where('active', true);
        // $query;
    }

    // Helper functions
    public function getImagePath()
    {
        return asset('b2b_banner_images/'.$this->image);
    }
}
