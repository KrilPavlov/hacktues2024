<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class HomeSlider extends Model
{
    use HasFactory;

    // Helper functions
    public function getImagePath()
    {
        if ($this->image) {
            return asset('storage/slider_images/'.$this->image);
        }

        // TODO placeholder image
        return '';
    }

    public function getImageMobilePath()
    {
        if ($this->image_mobile) {
            return asset('storage/slider_images/'.$this->image_mobile);
        }

        // TODO placeholder image
        return '';
    }

    public function deleteImage()
    {
        if (Storage::disk('slider_images')->exists($this->image)) {
            Storage::disk('slider_images')->delete($this->image);
        }

        return true;
    }

    public function deleteImageMobile()
    {
        if (Storage::disk('slider_images')->exists($this->image_mobile)) {
            Storage::disk('slider_images')->delete($this->image_mobile);
        }

        return true;
    }
}
