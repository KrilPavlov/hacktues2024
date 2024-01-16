<?php

namespace App\Models;

use App\Scopes\CategoryVisibilityScope;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    use HasFactory;

    public $timestamps = false;

    public function getRouteKeyName()
    {
        return 'url';
    }

    /**
     * The "booted" method of the model.
     *
     * @return void
     */
    protected static function booted()
    {
        static::addGlobalScope(new CategoryVisibilityScope());
    }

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

    public function scopeFromType($query, Type $type)
    {
        $query->where('type', $type->id);
    }

    // Relations
    public function typeRelation()
    {
        return $this->belongsTo(Type::class, 'type');
    }

    public function parent()
    {
        return $this->belongsTo(Category::class, 'sub');
    }

    public function children()
    {
        return $this->hasMany(Category::class, 'sub')->published()->orderBy('sort');
    }

    public function items()
    {
        return $this->belongsToMany(Item::class, 'items_categories', 'category', 'item');
    }

    // Helper functions
    public function getImagePath()
    {
        return asset('Images/Categories/Images/'.$this->image);
    }

    public function getCategoryFirstProductImage($size = 'BIG')
    {
        if($this->items->count() > 0){
            return $this->items->first()->getImagePath($size);
        }
    }

    public function getParents()
    {
        $parents = collect([]);

        $parent = $this->parent;

        while(!is_null($parent)) {
            $parents->push($parent);
            $parent = $parent->parent;
        }

        return $parents->reverse();
    }

    public function getTreeName()
    {
        return $this->getParents()->implode('name', ' > ');
    }

    public function getPromoProducts()
    {
        return $this->items()->inRandomOrder()->limit(8)->get();
    }

    public function gatNameSpanned()
    {
        $name = null;
        $nameParts = explode(' ', $this->name);

        $name = array_shift($nameParts);

        $name .= '<span>'.implode( ' ', $nameParts).'</span>';

        return $name;
    }
}
