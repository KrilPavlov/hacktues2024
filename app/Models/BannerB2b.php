<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BannerB2b extends Model
{
    use HasFactory;

    protected $connection = 'b2b_admin';
    protected $table = 'banners';

    // Helper functions
    public function getImagePath()
    {
        return asset('banner_images/'.$this->image);
    }
}
