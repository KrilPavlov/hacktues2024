<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;

class HomeProductSlider extends Model
{
    use HasFactory;

    /**
     * Scope a query to only include active items.
     *
     * @param  \Illuminate\Database\Eloquent\Builder  $query
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function scopeActive($query)
    {
        return $query->where('active', 1);
    }

    // Relations
    public function items()
    {
        return $this->belongsToMany(Item::class, 'home_product_slider_product');
    }

    public function category()
    {
        return $this->belongsTo(Category::class, 'category_id');
    }

    // Helper functions
    public function getItems()
    {
        $cacheKey = "items_{$this->id}_{$this->type}";
        $ttl = now()->addHour();

        return Cache::remember($cacheKey, $ttl, function () {
            switch ($this->type) {
                case 'category':
                    return $this->getItemsByCategory();
                case 'custom':
                    return $this->getItemsByProducts();
                case 'brand':
                    return $this->getItemsByBrand();
                case 'promo':
                    return $this->getPromoItems();
                default:
                    return collect([]);
            }
        });
    }

    private function getItemsByCategory()
    {
        $items = collect([]);
        $category = Category::find($this->category_id);
        if ($category) {
            $items = $category->items()->available()->inRandomOrder()->limit($this->products_count)->get();
        }

        return $items;
    }

    private function getItemsByProducts()
    {
        $items = Item::whereIn('id', $this->items->pluck('id')->toArray())->available()->limit($this->products_count)->get();

        return $items;
    }

    private function getItemsByBrand()
    {
        $items = collect([]);
        $brand = Brand::find($this->brand_id);
        if ($brand) {
            $items = $brand->items()->available()->inRandomOrder()->limit($this->products_count)->get();
        }

        return $items;
    }

    private function getPromoItems()
    {
        $currentTime = time(); // Get the current Unix timestamp

        return Item::where(function (Builder $query) use ($currentTime) {
            $query->whereNotNull('promo')
                ->where('promo', '<>', 0)
                ->where(function (Builder $subQuery) use ($currentTime) {
                    $subQuery->where(function (Builder $timeQuery) use ($currentTime) {
                        $timeQuery->where('fdate', '<=', $currentTime)
                            ->orWhereNull('fdate');
                    })
                        ->where(function (Builder $timeQuery) use ($currentTime) {
                            $timeQuery->where('tdate', '>=', $currentTime)
                                ->orWhereNull('tdate');
                        });
                });
        })
            ->available()
            ->inRandomOrder()
            ->limit($this->products_count)
            ->get();
    }
}
