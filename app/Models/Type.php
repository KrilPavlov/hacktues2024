<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Type extends Model
{
    use HasFactory;

    /**
     * Scope a query to only include published types.
     *
     * @param  \Illuminate\Database\Eloquent\Builder  $query
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function scopePublished($query)
    {
        return $query->where('published', 1);
    }

    // Relations
    public function parentCategories()
    {
        return $this->hasMany(Category::class, 'type')->published()->whereNull('sub')->orderBy('sort');
    }

    public function children()
    {
        return $this->hasMany(Category::class, 'type')->published()->orderBy('sort');
    }
}
