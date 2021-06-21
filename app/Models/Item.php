<?php

namespace App\Models;

use App\Scopes\ItemSortScope;
use App\Scopes\ItemStatusScope;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Item extends Model
{
    use HasFactory;

    /**
     * The "booted" method of the model.
     *
     * @return void
     */
    protected static function booted()
    {
        static::addGlobalScope(new ItemStatusScope());
        static::addGlobalScope(new ItemSortScope());
    }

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
    public function categories()
    {
        return $this->belongsToMany(Category::class, 'items_categories', 'item', 'category');
    }

    public function media()
    {
        return $this->hasMany(ItemMedia::class, 'item');
    }

    // Helper functions
    public function getImage()
    {
        return $this->media->sortBy('sort')->first()->image;
    }
}
