<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ItemMediaB2b extends Model
{
    use HasFactory;

    protected $table = 'items_b2b_media';
    public $timestamps = false;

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

    public function getImagePath()
    {
        return asset("Images/Items/$this->image");
    }
    public function deleteImage()
    {
        if (file_exists($this->getImagePath())) {
            unlink($this->getImagePath());
        }
        if (file_exists($this->getBig())) {
            unlink($this->getBig());
        }
        return true;
    }
}
