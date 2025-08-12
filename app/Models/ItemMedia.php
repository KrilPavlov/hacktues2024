<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ItemMedia extends Model
{
    use HasFactory;

    protected $table = 'items_media';
    public $timestamps = false;

    protected $fillable = [
        'item',
        'image',
        'alt',
        'sort'
    ];

    // Relations
    public function item()
    {
        return $this->belongsTo(Item::class, 'item');
    }

    // Helper functions
    public function getBig()
    {
        return asset('Images/Items/Big/' . $this->image);
    }

    public function getImagePath($size = 'Medium')
    {
        $item = Item::find($this->item);
        if ($item && $item->linsonmoto_id) {
            return $this->image;
        }
        return asset('Images/Items/' . $size . '/' . $this->image);
    }
    public function deleteImage()
    {
        if (file_exists($this->getImagePath())) {
            unlink($this->getImagePath());
        }
        if (file_exists($this->getImagePath('Small'))) {
            unlink($this->getImagePath('Small'));
        }
        if (file_exists($this->getImagePath('Big'))) {
            unlink($this->getImagePath('Big'));
        }
        return true;
    }
}
