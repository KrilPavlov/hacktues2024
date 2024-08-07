<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Blog extends Model
{
    use HasFactory;

    protected $table = 'blog';
    public $timestamps = false;

    public function getRouteKeyName()
    {
        return 'url';
    }

    /**
     * Scope a query to only include published items.
     *
     * @param  \Illuminate\Database\Eloquent\Builder  $query
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function scopePublished($query)
    {
        return $query->where('published', 1);
    }

    // Relations
    public function media()
    {
        return $this->hasMany(BlogMedia::class, 'blog');
    }

    // Helpers
    public function getImage()
    {
        $media = $this->media->sortBy('sort')->first();
        return $media ? $media->image : null;
    }

    public function getTextCutted()
    {
        return mb_substr(strip_tags($this->text), 0, 130).'...';
    }

    public function getImagePath(){
        return asset('Images/Blog/Small/' . $this->getImage());
    }

    public function getDate()
    {
        return date('d.m.Y', $this->date);
    }
}
