<?php

namespace App\Models;

use App\Scopes\ItemSortScope;
use App\Scopes\ItemStatusScope;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cookie;
use Illuminate\Support\Str;

class Item extends Model
{
    use HasFactory;

    protected $casts = [
        'is_in_black_friday' => 'boolean'
    ];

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

    public function resolveRouteBinding($value, $field = null)
    {
        if (request()->is('admin/*')) {
            return $this->withoutGlobalScopes()->where('url', $value)->firstOrFail();
        }

        return parent::resolveRouteBinding($value, $field);
    }

    public function getRouteKeyName()
    {
        return 'url';
    }

    public function checkUrl($url, $item = null)
    {
        if ($item) {
            return Item::where('url', $url)->where('id', '!=', $item->id)->exists();
        }
        return Item::where('url', $url)->exists();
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

    /**
     * Scope a query to only include new items.
     *
     * @param  \Illuminate\Database\Eloquent\Builder  $query
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function scopeNew($query)
    {
        return $query->where('new', '>=', time());
    }

    public function scopeUp($query)
    {
        return $query->where('up', '>=', time());
    }

    public function scopeSpecialB2b($query)
    {
        return $query->where('b2b_special', '>=', time());
    }

    public function scopeSearch($query, $term = null)
    {
        collect(explode('-_-', $term))->filter()->each(function ($term) use ($query) {
            $term = '%' . $term . '%';

            $query->where(function ($query) use ($term) {
                $query->where('name', 'like', $term)
                    ->orWhere('text', 'like', $term)
                    ->orWhere('code', 'like', $term)
                    ->orWhereHas('brand', function ($query) use ($term) {
                        $query->where('name', 'like', $term);
                    });
            });
        });
    }

    public function scopeFromType($query, Type $type)
    {
        $query->whereHas('categories', function ($query) use ($type) {
            $query->where('type', $type->id);
        });
    }

    /**
     * Scope a query to order items based on value.
     *
     * @param  \Illuminate\Database\Eloquent\Builder  $query
     * @param  mixed  $value
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function scopeCustomOrder($query, $value)
    {
        switch ($value) {
            case 1:
                return $query->orderBy('name', 'asc')->orderBy('status');
                break;
            case 2:
                return $query->orderBy('name', 'desc')->orderBy('status');
                break;
            case 3:
                return $query->addSelect('items.*')->selectRaw('coalesce(promo, items.price) as total')->orderBy('total', 'asc')->orderBy('status');
                break;
            case 4:
                return $query->addSelect('items.*')->selectRaw('coalesce(promo, items.price) as total')->orderBy('total', 'desc')->orderBy('status');
                break;
            case 5:
                return $query->orderBy('id', 'desc')->orderBy('status');
                break;
            default:
                return $query;
        }
    }

    public function scopeAvailable($query)
    {
        return $query->where('quantity', '>', 0);
    }
    public function scopeB2bAvailable($query)
    {
        return $query->where('qty', '>', 0);
    }

    public function scopeB2bWarehouseOrder($query)
    {
        $userWarehouse = Auth::user()->operatorRelation->warehouse;

        return $query->orderByRaw("
        CASE 
            WHEN status_delivery_on_request = 1 THEN 0
            WHEN warehouse_1_status = 1 AND {$userWarehouse} = 1 THEN 1
            WHEN warehouse_9_status = 1 AND {$userWarehouse} = 2 THEN 1
            WHEN warehouse_plovdiv_status = 1 AND {$userWarehouse} = 3 THEN 1
            WHEN qty < 1 THEN 1
            ELSE 0 
        END
    ");
    }
    public function scopeWarehouseOrder($query)
    {
        return $query->orderByRaw("
        CASE 
            WHEN status > 2 THEN 1
            ELSE 0
        END
    ");
    }

    // Relations
    public function categories()
    {
        return $this->belongsToMany(Category::class, 'items_categories', 'item', 'category');
    }

    public function seo()
    {
        return $this->belongsTo(Seo::class, 'seo', 'value');
    }

    public function media()
    {
        return $this->hasMany(ItemMedia::class, 'item');
    }

    public function mediaB2b()
    {
        return $this->hasMany(ItemMediaB2b::class, 'item');
    }

    public function brand()
    {
        return $this->belongsTo(Brand::class, 'manufacturer');
    }

    public function brandCompatibles()
    {
        return $this->belongsToMany(Brand::class, 'items_compatibles', 'item', 'brand');
    }

    public function modelCompatibles()
    {
        return $this->belongsToMany(BrandModel::class, 'items_compatibles', 'item', 'model');
    }

    public function yearCompatibles()
    {
        return $this->belongsToMany(BrandModelYear::class, 'items_compatibles', 'item', 'year');
    }

    public function itemTypes()
    {
        return $this->hasMany(ItemType::class, 'item');
    }

    public function compatibles()
    {
        return $this->hasMany(ItemCompatible::class, 'item');
    }

    public function types()
    {
        return $this->hasMany(ItemType::class, 'item');
        // return $this->hasMany(Type::class, 'item');
    }

    public function reviews()
    {
        return $this->hasMany(ItemReview::class, 'item');
    }

    public function freeDelivery()
    {
        return $this->hasOne(FreeDelivery::class, 'product_id')->where('type', 1);
    }

    public function getRelatedProducts()
    {
        $relatedItems = ItemRelated::where('item', $this->id)->get()->pluck('product')->toArray();
        return Item::whereIn('id', $relatedItems)->get();
    }

    // Helper functions
    public function getImage()
    {
        if ($this->media->count()) {
            return $this->media->sortBy('sort')->first()->image;
        }
        return 'no-image.png';
    }

    public function getImagePath($size = 'Medium')
    {
        $image = $this->getImage();

        return str_contains($image, 'https://linsonmoto.bg/') ? $image : asset('Images/Items/' . $size . '/' . $image);
    }

    public function getImagesSeo()
    {
        $images = [];
        foreach ($this->media as $media) {
            $images[] = '"' . asset('Images/Small/' . $media->image) . '"';
        }

        return implode(',', $images);
    }

    public function getShortDescriptionSeo()
    {
        $string = strip_tags($this->description);
        $showDescription = str_replace(array("\n", "\r"), '', $string);

        return $showDescription;
    }

    public function hasPromo()
    {
        if (Auth::check() && Auth::user()->discount > 0 && !Auth::user()->isAdmin()) {
            return true;
        }

        if ($this->manufacturer) {
            $brand = Brand::find($this->manufacturer);
            if ($brand && $brand->discount) {
                return true;
            }
            if (Auth::check() && !Auth::user()->isAdmin() && (Auth::user()->hasDiscountToSpecificManufacturer($this->manufacturer) > 0)) {
                return true;
            }
        }
        return $this->hasProductPromo();
    }

    public function hasProductPromo()
    {
        if (filled($this->promo)) {
            $now = time();
            if (filled($this->fdate) || filled($this->tdate)) {
                if (filled($this->fdate) && !filled($this->tdate)) {
                    if ($now >= $this->fdate) {
                        return true;
                    }
                } elseif (!filled($this->fdate) && filled($this->tdate)) {
                    if ($now <= $this->tdate) {
                        return true;
                    }
                } elseif ($now >= $this->fdate && $now <= $this->tdate) {
                    return true;
                }
            } else {
                return true;
            }
        }

        return false;
    }

    public function getPromoDifference($currency = 'BGN')
    {
        return $currency == 'BGN'
            ? number_format($this->price - $this->getFinalPrice(), 2)
            : convertInEur($this->price - $this->getFinalPrice());
    }

    public function getPromoPercent()
    {
        $promoPercent = 0;

        // Check if this product has brand discount
        $brand = $this->manufacturer ? Brand::find($this->manufacturer) : null;
        if ($brand && $brand->discount) {
            $promoPercent = $brand->discount;
        }

        //Check if user has brand discount
        if (Auth::check() && !Auth::user()->isAdmin() && $brand && Auth::user()->hasDiscountToSpecificManufacturer($this->manufacturer)) {
            $user_brand_discount = Auth::user()->hasDiscountToSpecificManufacturer($this->manufacturer);
            $promoPercent = ($promoPercent > $user_brand_discount) ? $promoPercent : $user_brand_discount;
        }

        //Check if user has all products discount
        if (Auth::check() && !Auth::user()->isAdmin() && Auth::user()->discount > 0) {
            if (Auth::user()->discount > $promoPercent) {
                $promoPercent = Auth::user()->discount;
            }
        }
        // Check if product has own discount
        return $this->getProductPromoPercent() > $promoPercent ? $this->getProductPromoPercent() : $promoPercent;
    }

    private function getProductPromoPercent()
    {
        if ($this->hasProductPromo()) {
            return $this->promo ? round(100 - (($this->promo / $this->price) * 100)) : 0;
        }
        return 0;
    }

    public function getDifferenceB2b($convert = false)
    {
        return priceFormat($this->getFinalValue($convert) - $this->getFinalPriceB2b($convert));
    }

    public function getFinalPrice()
    {
        // if (Auth::check() && Auth::user()->discount > 0) {
        //     $priceWithUserDiscount = removePercent($this->price, Auth::user()->discount);

        //     if ($this->hasProductPromo() && $this->promo < $priceWithUserDiscount) {
        //         return priceFormat($this->promo);
        //     }

        //     return priceFormat($priceWithUserDiscount);
        // }

        // if ($this->hasPromo()) {
        //     return priceFormat($this->getProductPromoPrice());
        // }
        // return priceFormat($this->price);
        $promo_percent = $this->getPromoPercent();

        if ($this->hasProductPromo() && $this->getPromoPercent() == $this->getProductPromoPercent()) {
            return $this->promo;
        }
        return removePercent($this->price, $this->getPromoPercent());
    }

    private function getProductPromoPrice()
    {
        $brand_discount = $this->price;
        $brand = $this->manufacturer ? Brand::find($this->manufacturer) : null;

        // Check if this product manufacturer has discount
        if ($brand && $brand->discount) {
            $brand_discount = removePercent($this->price, $brand->discount);
        }

        // Check if logged user has brand(manufacturer discount) of this product
        if (Auth::check() && !Auth::user()->isAdmin() && $this->manufacturer) {
            $user_brand_discount = Auth::user()->hasDiscountToSpecificManufacturer($this->manufacturer);
            $user_brand_discount = removePercent($this->price, $user_brand_discount);
            $brand_discount = $user_brand_discount < $brand_discount ? $user_brand_discount : $brand_discount;
        }
        if ($this->promo < $brand_discount) {
            return $this->promo;
        }
        return $brand_discount;
    }

    // public function getPercentage()
    // {
    //     $category_discount = $this->categories->where('b2b_discount', '>', '0')->max('b2b_discount');
    //     return Auth::user()->percentage + ($category_discount ?? 0);
    // }


    // Get the highest category discount for this product in B2b
    public function getB2bCategoriesDiscount()
    {
        return $this->categories()->where('b2b_discount', '>', 0)->max('b2b_discount');
    }

    public function getB2bBrandDiscount()
    {
        if (is_object($this->brand) && $this->brand->b2b_discount) {
            return $this->brand->b2b_discount;
        }
        return 0;
    }

    public function getB2bAdditionalDiscount()
    {
        $category_discount = $this->getB2bCategoriesDiscount();
        $brand_discount = $this->getB2bBrandDiscount();

        return $category_discount > $brand_discount ? $category_discount : $brand_discount;
    }

    public function getFinalPriceB2bFloat($quantity = 0)
    {
        $discount = Auth::user()->percentage;
        if (isB2b()) {
            $additional_discount = $this->getB2bAdditionalDiscount();
            if ($additional_discount && $additional_discount > $discount) {
                $discount = $additional_discount > $discount ? $additional_discount : $discount;
            }

            $carton_discount = $this->getCartonDiscount($quantity);
            if ($carton_discount) {
                $discount = $carton_discount > $discount ? $carton_discount : $discount;
            }
            $discountedB2bPrice = removePercent($this->value, $discount);
            return $discountedB2bPrice;
        }
        return $this->value;
    }

    public function getCartonDiscount($quantity = 0)
    {
        if ($quantity && $this->hasCartonDiscount() && $this->carton_quantity <= $quantity) {
            return $this->carton_product_discount;
        }
        return 0;
    }
    public function getFinalPriceB2b($convert = false, $quantity = 0)
    {
        $currency = getCurrency();
        $discountedB2bPrice = $this->getFinalPriceB2bFloat($quantity);

        if ($convert) {
            return priceFormat(convertCurrency($discountedB2bPrice, $currency));
        }
        return priceFormat($discountedB2bPrice);
    }

    public function getFinalValue($convert = false)
    {
        $currency = getCurrency();

        if ($convert) {
            return priceFormat(convertCurrency($this->value, $currency));
        }

        return priceFormat($this->value);
    }

    public function getAverageRating()
    {
        if ($this->reviews->count()) {
            $rating = $this->reviews()->sum('vote') / $this->reviews->count();
            return number_format($rating, 2, '.', '');
        }

        return 0;
    }

    public function saveAverageRating()
    {
        $this->reating = $this->getAverageRating();
        $this->save();
    }

    public function getStatusHtml()
    {
        if ($this->status_delivery_on_request) {
            return '<em class="warning"></em>доставка по заявка';
        }

        if (isB2b()) {
            $qty = $this->getQty();
            if ($qty < 1) {
                return '<p class="out-of-stock">Изчерпан</p>';
            } else if ($qty >= 1 && $qty <= 10) {
                return '<p class="exhausted">Последни бройки</p>';
            } else if ($qty > 10 && $qty <= 20) {
                return '<p class="exhausted">На изчерпване</p>';
            } else if ($qty > 20) {
                return '<p class="in-stock">Налично</p>';
            }
        }

        $statuses = [
            1 => '<p class="in-stock">Налично</p>',
            2 => '<p class="exhausted">На изчерпване</p>',
            3 => '<p class="exhausted">Временно изчерпан</p>',
            4 => '<p class="out-of-stock">Изчерпан</p>'
        ];

        return $statuses[$this->status];
    }

    public function getStatusBadgeHtml()
    {
        if ($this->status_delivery_on_request) {
            return '<em class="warning"></em>доставка по заявка';
        }

        if (isB2b()) {
            // Warehouse 1 - dimitrovgrad, Warehouse 9 - sofia
            if (Auth::user()->operatorRelation) {
                if (Auth::user()->operatorRelation->warehouse == 1) {
                    if ($this->warehouse_1_status == 1) {
                        return '<em class="exhausted"></em>Изчерпан';
                    }
                } else if (Auth::user()->operatorRelation->warehouse == 2) {
                    if ($this->warehouse_9_status == 1) {
                        return '<em class="exhausted"></em>Изчерпан';
                    }
                } else if (Auth::user()->operatorRelation->warehouse == 3) {
                    if ($this->warehouse_plovdiv_status == 1) {
                        return '<em class="exhausted"></em>Изчерпан';
                    }
                }
            }
            $qty = $this->getQty();
            if ($qty < 1) {
                return '<em class="exhausted"></em>Изчерпан';
            } else if ($qty >= 1 && $qty <= 10) {
                return '<em class="warning"></em>Последни бройки';
            } else if ($qty > 10 && $qty <= 20) {
                return '<em class="warning"></em>На изчерпване';
            } else if ($qty > 20) {
                return '<em class="available"></em>Налично';
            }
        }

        if ($this->status == 1) {
            return '<em class="available"></em>в наличност';
        } else if ($this->status == 2) {
            return '<em class="warning"></em>на изчерпване';
        } else if ($this->status == 3) {
            return '<em class="exhausted"></em>временно изчерпан';
        } else if ($this->status == 4) {
            return '<em class="exhausted"></em>изчерпан';
        }

        return null;
    }

    public function getStatusClassName()
    {
        if ($this->status_delivery_on_request) {
            return 'warning';
        }

        if (isB2b()) {
            // Warehouse 1 - dimitrovgrad, Warehouse 9 - sofia
            if (Auth::user()->operatorRelation) {
                if (Auth::user()->operatorRelation->warehouse == 1) {
                    if ($this->warehouse_1_status == 1) {
                        return 'exhausted';
                    }
                } else if (Auth::user()->operatorRelation->warehouse == 2) {
                    if ($this->warehouse_9_status == 1) {
                        return 'exhausted';
                    }
                } else if (Auth::user()->operatorRelation->warehouse == 3) {
                    if ($this->warehouse_plovdiv_status == 1) {
                        return 'exhausted';
                    }
                }
            }
            $qty = $this->getQty();
            if ($qty < 1) {
                return 'exhausted';
            } else if ($qty >= 1 && $qty <= 10) {
                return 'warning';
            } else if ($qty > 10 && $qty <= 20) {
                return 'warning';
            } else if ($qty > 20) {
                return 'available';
            }
        }

        if ($this->status == 1) {
            return 'available';
        } else if ($this->status == 2) {
            return 'warning';
        } else if ($this->status == 3) {
            return 'exhausted';
        } else if ($this->status == 4) {
            return 'exhausted';
        }

        return null;
    }

    public function getRatingHtml($wrapper = true)
    {
        if ($wrapper) {
            $rating = '<div class="reating">';
        } else {
            $rating = '';
        }

        // why reverse ?
        //        for ($i = 5; $i > 0; $i--) {
        //            if ($i > $this->reating) {
        //                $rating .= '<em class="null"></em>';
        //            } else {
        //                $rating .= '<em class="full"></em>';
        //            }
        //        }

        for ($i = 1; $i <= 5; $i++) {
            if ($i <= $this->reating) {
                $rating .= '<em class="full"></em>';
            } else {
                $rating .= '<em class="null"></em>';
            }
        }

        if ($wrapper) {
            $rating .= '</div>';
        }

        return $rating;
    }

    // public function seoTextCutted(){
    // return substr(strip_tags($this->description), 0, 150).'...';
    // }

    public function getTextCutted()
    {
        return substr(strip_tags($this->text), 0, 860) . '...';
    }

    public function getCategoryNames()
    {
        return $this->categories->implode('name', ', ');
    }
    public function getCategoryIds()
    {
        return $this->categories->pluck('id');
    }

    public function hasFreeDelivery()
    {
        if (FreeDelivery::where('type', 1)->where('product_id', $this->id)->exists()) {
            return true;
        }
        $categories_ids = $this->getCategoryIds();
        if (FreeDelivery::where('type', 2)->whereIn('product_id', $categories_ids)->exists()) {
            return true;
        }
        if ($this->brand && is_object($this->brand) && FreeDelivery::where('type', 3)->where('product_id', $this->brand->id)->exists()) {
            return true;
        }
        return false;
    }

    public function getSimilarProducts()
    {
        $categories_id =  $this->categories->pluck('id');
        return Item::whereHas('categories', function ($query) use ($categories_id) {
            $query->whereIn('id', $categories_id);
        })->where('id', '!=', $this->id)
            ->inRandomOrder()
            ->take(15)
            ->get();
    }

    public function getColors()
    {
        return $this->types()->where('class', 1)->where('quantity', '>', 0)->orderBy('sort')->get();
    }

    public function getTypes()
    {
        return $this->types()->where('class', '!=', 1)->orderBy('sort')->get();
    }

    public function hasColors()
    {
        return $this->types()->where('class', 1)->where('quantity', '>', 0)->orderBy('sort')->count() > 0;
    }

    public function hasTypes()
    {
        return $this->types()->where('class', '!=', 1)->where('is_filter_only', false)->orderBy('sort')->count() > 0;
    }

    public function getSeoStatus()
    {
        if ($this->status == 1 || $this->status == 2) {
            return 'InStock';
        } else {
            return 'OutOfStock';
        }
    }

    public function getSeoPrice()
    {
        $seoPrice = $this->price;
        if ($this->promo) {
            $seoPrice = $this->promo;
        }

        return $seoPrice;
    }

    public function getPriceValidUntil()
    {
        $priceValidUntil = "";
        if ($this->tdate != null) {
            $priceValidUntil = date('Y-m-d', $this->tdate);
        }

        return $priceValidUntil;
    }

    public function getCategoryForExport()
    {
        $categories = $this->categories;

        $text = [];

        foreach ($categories as $category) {
            $cats = $category->getParents();
            $cats->push($category);
            $text[] = $cats->implode('name', ' > ');
        }

        return implode(' | ', $text);
    }

    public function getDescriptionForExport()
    {
        return decode_string($this->text . '<br><br>' . $this->description);
    }

    public function getMedia($limit = 1)
    {
        return $this->media()->orderBy('sort')->limit($limit)->get();
    }

    public function isNew()
    {
        return $this->new > time();
    }

    public function isUp()
    {
        return $this->up > time();
    }

    public function getLabelsHtml()
    {
        $labels = '';
        if (isB2b()) {
            if ($this->isUp()) {
                $labels .= '<span class="new">ново</span>';
            }
        } else {
            if ($this->hasPromo()) {
                $labels .= '<span class="promo">намален</span>';
            }
            if ($this->isNew()) {
                $labels .= '<span class="new">ново</span>';
            }
        }

        $itemLabel = unserialize($this->label);
        if (!empty($itemLabel['text'])) {
            $labels .= '<span class="top" style="background-color:' . $itemLabel['color']  . ';">' . $itemLabel['text']  . '</span>';
        }

        return $labels;
    }

    public function getLabel()
    {
        $itemLabel = unserialize($this->label);
        if (!empty($itemLabel['text'])) {
            return $itemLabel['text'];
        }

        return null;
    }

    public function getDeliveryTime()
    {
        if ($this->types()->count()) {
            $quantity = $this->types()->sum('quantity');

            if ($quantity > 0 && $this->status != 3) {
                return '2 работни дни';
            }

            return 'NO';
        }

        if ($this->quantity > 0 && $this->status != 3) {
            return '2 работни дни';
        }

        return 'NO';
    }

    public function canOrder()
    {
        if (isB2b()) {
            // Warehouse 1 - dimitrovgrad, Warehouse 9 - sofiq
            // TODO remove Auth dependency
            if (Auth::user()->operatorRelation) {
                if (Auth::user()->operatorRelation->warehouse == 1) {
                    if ($this->warehouse_1_status == 1) {
                        return false;
                    }
                } else if (Auth::user()->operatorRelation->warehouse == 2) {
                    if ($this->warehouse_9_status == 1) {
                        return false;
                    }
                } else if (Auth::user()->operatorRelation->warehouse == 3) {
                    if ($this->warehouse_plovdiv_status == 1) {
                        return false;
                    }
                }
            }

            /*if ($this->station == 1) {
                return false;
            }*/

            return $this->getWarehouseQty(Auth::user()->getWarehouse()) > 0;
        }

        return $this->quantity > 0;
    }

    public function canOrderSingle()
    {
        if (isB2b()) {
            // Warehouse 1 - dimitrovgrad, Warehouse 9 - sofiq
            if (Auth::user()->operatorRelation) {
                if (Auth::user()->operatorRelation->warehouse == 1) {
                    if ($this->warehouse_1_status == 1) {
                        return false;
                    }
                } else if (Auth::user()->operatorRelation->warehouse == 2) {
                    if ($this->warehouse_9_status == 1) {
                        return false;
                    }
                } else if (Auth::user()->operatorRelation->warehouse == 3) {
                    if ($this->warehouse_plovdiv_status == 1) {
                        return false;
                    }
                }
            }

            if ($this->station == 1) {
                return false;
            }

            if ($this->minimum_quantity > 1) {
                return false;
            }

            return $this->getQty() > 0;
        }

        return $this->quantity > 0;
    }

    public function getWarehousesAvailability()
    {
        $warehouses = collect([]);
        // dimitrovgrad
        if ($this->warehouse_1_status != 1) {
            $warehouses->push(Warehouse::find(1));
        }

        // sofiq
        if ($this->warehouse_9_status != 1) {
            $warehouses->push(Warehouse::find(2));
        }

        if ($this->warehouse_plovdiv_status != 1) {
            $warehouses->push(Warehouse::find(3));
        }

        if ($warehouses->count()) {
            $warehouse = unserialize($this->warehouse);

            $av = [];

            if (!empty($warehouse)) {
                foreach ($warehouse as $name => $qty) {
                    $modelWarehouse = $warehouses->where('name', $name)->first();
                    if ($modelWarehouse) {
                        $finalQty = $this->getWarehouseQty($modelWarehouse->id);
                    } else {
                        $finalQty = $qty;
                    }
                    if ($finalQty > 0) {
                        $wh = $modelWarehouse;
                        if ($wh) {
                            $av[] = $modelWarehouse->short;
                        }
                    }
                }
            }

            return $av;
        }

        return null;
    }

    public function getAvailabilityForFacebookExport()
    {
        if (($this->total > 0 || $this->quantity > 0) && $this->status != 3) {
            return 'in stock';
        }

        return 'out of stock';
    }

    public function isAvailableInWarehouse($warehouse)
    {
        $warehouseInfo = unserialize($this->warehouse);
        if ($warehouse == 1) {
            if ($this->warehouse_1_status == 1) {
                return false;
            }

            if (!empty($warehouseInfo)) {
                if (array_key_exists('СКЛАД 1', $warehouseInfo)) {
                    return $warehouseInfo['СКЛАД 1'];
                }
            }
        } else if ($warehouse == 9) {
            if ($this->warehouse_9_status == 1) {
                return false;
            }

            if (!empty($warehouseInfo)) {
                if (array_key_exists('СКЛАД СОФИЯ - БАЛЧО НЕЙКОВ', $warehouseInfo)) {
                    return $warehouseInfo['СКЛАД СОФИЯ - БАЛЧО НЕЙКОВ'];
                }
            }
        } else if ($warehouse == 3) {
            if ($this->warehouse_plovdiv_status == 1) {
                return false;
            }
            if (!empty($warehouseInfo)) {
                if (array_key_exists('СКЛАД ПЛОВДИВ', $warehouseInfo)) {
                    return $warehouseInfo['СКЛАД ПЛОВДИВ'];
                }
            }
        }

        return $this->qty > 0;
    }

    public function getBrandName()
    {
        if ($this->brand) {
            return $this->brand->name;
        }

        return '';
    }

    public function getFirstCategory()
    {
        return $this->categories->first();
    }

    public function getPromodates($timestamp)
    {
        return date('d.m.Y', $timestamp);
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

    public function setQuantityStatus()
    {
        if ($this->quantity <= 0) {
            if (in_array($this->status, [3, 4])) {
                $itemStatus = $this->status;
            } else {
                $itemStatus = 3;
            }
        } else if ($this->quantity > 0 && $this->quantity <= 5) {
            $itemStatus = 2;
        } else {
            $itemStatus = 1;
        }
        $this->status = $itemStatus;
        $this->save();
    }

    // Returns the quantity of the item in waiting orders. It is to be used for substraction from the total qty.
    private function getWaitingOrdersQty($warehouse = null)
    {
        $waitingOrdersQty = 0;

        if ($warehouse) {
            $waitingOrders = Order::whereHas('user', function ($query) use ($warehouse) {
                $query->whereHas('operatorRelation', function ($query) use ($warehouse) {
                    $query->where('warehouse', $warehouse);
                });
            })
                ->whereIn('status', [6, 7])
                ->where('type', 1)
                ->whereHas('itemsRelation', function ($query) {
                    $query->where('item', $this->id);
                })
                ->get();
        } else {
            $waitingOrders = Order::whereIn('status', [6, 7])
                ->where('type', 1)
                ->whereHas('itemsRelation', function ($query) {
                    $query->where('item', $this->id);
                })
                ->get();
        }



        foreach ($waitingOrders as $order) {
            foreach ($order->itemsRelation as $orderTtem) {
                if ($orderTtem->item == $this->id) {
                    $waitingOrdersQty += $orderTtem->quantity;
                }
            }
        }

        return $waitingOrdersQty;
    }

    public function getQty()
    {
        return $this->qty - $this->getWaitingOrdersQty();
    }

    public function getWarehouseQty($warehouse)
    {
        $warehouseModel = Warehouse::find($warehouse);
        if (!$warehouseModel) {
            return 0;
        }
        // get waiting orders for the warehouse
        $waitingOrdersQty = $this->getWaitingOrdersQty($warehouse);
        // get the qty for the warehouse
        $whInfo = unserialize($this->warehouse);
        if (is_array($whInfo) && array_key_exists($warehouseModel->name, $whInfo)) {
            $warehouseQty = (int)unserialize($this->warehouse)[$warehouseModel->name] ?? 0;
        } else {
            $warehouseQty = 0;
        }

        return $warehouseQty - $waitingOrdersQty;
    }

    public function hasVariants()
    {
        return $this->hasColors() || $this->hasTypes();
    }

    public function priceForEmag()
    {
        $increasedPrice = $this->price * 1.20;
        return $increasedPrice;
    }

    public function quantityDiscount()
    {
        return $this->hasMany(QuantityDiscount::class);
    }

    public function getWarehouseQuantity($warehouse_number)
    {
        $warehouse_quantity = 0;
        $warehouses = [
            1 => 'СКЛАД 1',
            2 => 'СКЛАД СОФИЯ - БАЛЧО НЕЙКОВ',
            3 => 'СКЛАД ПЛОВДИВ'
        ];

        $db_warehouses = unserialize($this->warehouse);
        if ($db_warehouses && isset($db_warehouses[$warehouses[$warehouse_number]])) {
            $warehouse_quantity = $db_warehouses[$warehouses[$warehouse_number]];
        }
        return $warehouse_quantity;
    }

    public function hasCartonDiscount()
    {
        $has_carton_quantity = $this->carton_quantity && $this->carton_quantity > 0;
        $has_carton_discount = $this->carton_product_discount && $this->carton_product_discount > 0;

        return $has_carton_quantity && $has_carton_discount;
    }

    public function getCartonQuantity()
    {
        return $this->carton_quantity ?? 0;
    }

    // The discount of carton is in %
    public function getCartonDiscountValue()
    {
        if ($this->hasCartonDiscount()) {
            return removePercent($this->value, $this->carton_product_discount);
        }
        // return $this->getFinalPriceB2bFloat();
        return $this->value;
    }
    public function getDiscountPercentage()
    {
        return $this->carton_product_discount;
    }
}
