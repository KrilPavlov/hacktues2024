<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class HomeBanner extends Model
{
    use HasFactory;

    public function scopeActive(Builder $query): void
    {
        $query->where('active', true);
    }

    // Helper functions
    public function getImagePath()
    {
        if ($this->image) {
            return asset('storage/banner_images/'.$this->image);
        }

        // TODO placeholder image
        return '';
    }

    public function getImageMobilePath()
    {
        if ($this->image_mobile) {
            return asset('storage/banner_images/'.$this->image_mobile);
        }

        // TODO placeholder image
        return '';
    }

    public function deleteImage()
    {
        if (Storage::disk('banner_images')->exists($this->image)) {
            Storage::disk('banner_images')->delete($this->image);
        }

        return true;
    }

    public function deleteImageMobile()
    {
        if (Storage::disk('banner_images')->exists($this->image_mobile)) {
            Storage::disk('banner_images')->delete($this->image_mobile);
        }

        return true;
    }
}
