<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    use HasFactory;

    /**
     * Scope a query to only include published categories.
     *
     * @param  \Illuminate\Database\Eloquent\Builder  $query
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function scopePublished($query)
    {
        return $query->where('published', 1);
    }

    // Relations
    public function type()
    {
        return $this->belongsTo(Type::class, 'type');
    }

    public function children()
    {
        return $this->hasMany(Category::class, 'sub')->published()->orderBy('sort');
    }
}
