<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Slider extends Model
{
    use HasFactory;

    // Helper functions
    public function getImagePath()
    {
        return asset('Images/Sliders/'.$this->image);
    }

    public function getImageMobilePath()
    {
        return asset('Images/Sliders/'.$this->image_mobile);
    }
}
