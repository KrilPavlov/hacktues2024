<?php

namespace App\Models;

use App\Scopes\CategoryVisibilityScope;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    use HasFactory;

    public $timestamps = false;

    protected $fillable = ['visit_count'];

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
     * Retrieve the model for a bound value.
     *
     * @param  mixed  $value
     * @param  string|null  $field
     * @return \Illuminate\Database\Eloquent\Model|null
     */
    public function resolveRouteBinding($value, $field = null)
    {
        if (request()->is('admin/*')) {
            return $this->withoutGlobalScopes()->where('url', $value)->firstOrFail();
        }

        return parent::resolveRouteBinding($value, $field);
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

    /**
     * Increment the visit count for this category
     */
    public function incrementVisits()
    {
        $this->increment('visit_count');
    }

    /**
     * Get most popular categories
     *
     * @param int $limit
     * @return \Illuminate\Database\Eloquent\Collection
     */
    public static function getMostPopular($limit = 4)
    {
        return static::published()
            ->orderByDesc('visit_count')
            ->limit($limit)
            ->get(['id', 'name', 'url', 'visit_count']);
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

    public function freeDelivery()
    {
        return $this->hasOne(FreeDelivery::class, 'product_id')->where('type', 2);
    }

    // Helper functions
    public function getImagePath()
    {
        return asset('Images/Categories/Images/' . $this->image);
    }
    public function getHeaderIcon()
    {
        return asset('Images/Categories/Icons/Small/' . $this->header_icon);
    }
    public function getIcon()
    {
        return asset('Images/Categories/Icons/Big/' . $this->icon);
    }

    public function getCategoryFirstProductImage($size = 'BIG')
    {
        if ($this->items->count() > 0) {
            return $this->items->first()->getImagePath($size);
        }
        return asset('images/paolo.png');
    }

    public function getParents()
    {
        $parents = collect([]);

        $parent = $this->parent;

        while (!is_null($parent)) {
            $parents->push($parent);
            $parent = $parent->parent;
        }

        return $parents->reverse();
    }

    public function getTreeName()
    {
        return $this->getParents()->implode('name', ' > ');
    }

    public function getPromoProducts($limit = 8)
    {
        return $this->items()->inRandomOrder()->limit($limit)->get();
    }

    public function getBlackFridayProducts($limit = 8)
    {
        return $this->items()->where('is_in_black_friday', true)->inRandomOrder()->limit($limit)->get();
    }
    public function gatNameSpanned()
    {
        $name = null;
        $nameParts = explode(' ', $this->name);
        $name = array_shift($nameParts);
        $name .= '<span>' . implode(' ', $nameParts) . '</span>';
        return $name;
    }

    public function getTypeName()
    {
        return Type::findOrFail($this->type)->name;
    }

    public function getVisibilityName()
    {
        switch ($this->visibility) {
            case 0:
                return 'Всички';
            case 1:
                return 'MaxAuto24';
            case 2:
                return 'B2b';
        }
    }
}
