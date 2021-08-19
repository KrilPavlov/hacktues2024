<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Blog extends Model
{
    use HasFactory;

    protected $table = 'blog';

    public function getRouteKeyName()
    {
        return 'url';
    }

    // Relations
    public function media()
    {
        return $this->hasMany(BlogMedia::class, 'item');
    }

    // Helpers
    public function getImage()
    {
        return $this->media->sortBy('sort')->first()->image;
    }

    public function getTextCutted()
    {
        return substr(strip_tags($this->text), 0, 130).'...';
    }
}
