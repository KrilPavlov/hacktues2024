<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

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
        switch ($this->type) {
            case 'category':
                $items = $this->getItemsByCategory();
                break;
            case 'custom':
                $items = $this->getItemsByProducts();
                break;
            case 'brand':
                $items = $this->getItemsByBrand();
                break;
            case 'promo':
                $items = $this->getPromoItems();
                break;
            default:
                $items = collect([]);
                break;
        }

        return $items;
    }

    private function getItemsByCategory()
    {
        $items = collect([]);
        $category = Category::find($this->category_id);
        if ($category) {
            $items = $category->items()->inRandomOrder()->limit($this->products_count)->get();
        }

        return $items;
    }

    private function getItemsByProducts()
    {
        $items = Item::whereIn('id', $this->items->pluck('id')->toArray())->limit($this->products_count)->get();

        return $items;
    }

    private function getItemsByBrand()
    {
        $items = collect([]);
        $brand = Brand::find($this->brand_id);
        if ($brand) {
            $items = $brand->items()->inRandomOrder()->limit($this->products_count)->get();
        }

        return $items;
    }

    private function getPromoItems()
    {
        $today = Carbon::now()->toDateString();

        return Item::whereNotNull('promo')
            ->where('fdate', '<=', $today)
            ->where('tdate', '>=', $today)
            ->inRandomOrder()
            ->limit($this->products_count)
            ->get();
    }
}
