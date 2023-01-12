<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class HomeBannerB2b extends Model
{
    use HasFactory;

    protected $connection = 'b2b_admin';
    protected $table = 'home_banners';

    // Helper functions
    public function getImagePath()
    {
        return asset('home_banner_images/'.$this->image);
    }

    public function getImageMobilePath()
    {
        return asset('home_banner_images/'.$this->image_mobile);
    }
}
