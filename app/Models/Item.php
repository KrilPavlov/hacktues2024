<?php

namespace App\Models;

use App\Scopes\ItemSortScope;
use App\Scopes\ItemStatusScope;
use Barryvdh\Debugbar\Facades\Debugbar;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cookie;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Cache;


class Item extends Model
{
    use HasFactory;

    protected $current_warehouse_qty = null;

    // Setter
    public function setCurrentWarehouseQty($qty)
    {
        $this->current_warehouse_qty = $qty;
    }

    // Getter
    public function getCurrentWarehouseQty()
    {
        return $this->current_warehouse_qty;
    }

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
            $termWithWildcard = '%' . $term . '%';

            // Convert Cyrillic to Latin and vice versa for comprehensive search
            $latinTerm = '%' . bgToLatin($term) . '%';
            $cyrillicTerm = '%' . latinToBg($term) . '%';

            $query->where(function ($query) use ($termWithWildcard, $latinTerm, $cyrillicTerm) {
                // Search name field with all variations
                $query->where('name', 'like', $termWithWildcard)
                    ->orWhere('name', 'like', $latinTerm)
                    ->orWhere('name', 'like', $cyrillicTerm)
                    // Search text field with all variations
                    ->orWhere('text', 'like', $termWithWildcard)
                    ->orWhere('text', 'like', $latinTerm)
                    ->orWhere('text', 'like', $cyrillicTerm)
                    // Code fields only need original term (alphanumeric)
                    ->orWhere('code', 'like', $termWithWildcard)
                    ->orWhere('s_code', 'like', $termWithWildcard)
                    // Search brand with all variations
                    ->orWhereHas('brand', function ($query) use ($termWithWildcard, $latinTerm, $cyrillicTerm) {
                        $query->where('name', 'like', $termWithWildcard)
                            ->orWhere('name', 'like', $latinTerm)
                            ->orWhere('name', 'like', $cyrillicTerm);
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

    /**
     * Scope a query to order items so that exhausted items are at the end.
     * Exhausted items are those where getStatusClassName() returns 'exhausted'.
     * Uses the same logic as getStatusData()/getB2bStatusData().
     *
     * @param  \Illuminate\Database\Eloquent\Builder  $query
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function scopeOrderByExhaustedLast($query)
    {
        if (isB2b() && Auth::check() && Auth::user()->operatorRelation) {
            $userWarehouse = Auth::user()->operatorRelation->warehouse;

            // Мапинг на user warehouse към warehouse status field
            $warehouseStatusField = match ($userWarehouse) {
                1 => 'warehouse_1_status',
                2 => 'warehouse_9_status',
                3 => 'warehouse_plovdiv_status',
                default => null,
            };

            // Мапинг на user warehouse към ключа в JSON-а
            $warehouseMap = [
                1 => "СКЛАД 1",                         // Склад Д-град
                2 => "СКЛАД СОФИЯ - БАЛЧО НЕЙКОВ",     // Склад София
                3 => "СКЛАД ПЛОВДИВ",                   // Склад Пловдив
            ];

            $currentWarehouseKey = $warehouseMap[$userWarehouse] ?? null;

            if ($warehouseStatusField && $currentWarehouseKey) {
                // B2B логика: следва getB2bStatusData()
                // Exhausted ако: warehouse_X_status == 1 ИЛИ warehouse quantity < 1 ИЛИ qty < 1
                return $query->orderByRaw("
                    CASE
                        WHEN {$warehouseStatusField} = 1 THEN 1
                        WHEN CAST(JSON_UNQUOTE(JSON_EXTRACT(warehouse, '$.\"{$currentWarehouseKey}\"')) AS UNSIGNED) < 1 THEN 1
                        WHEN qty < 1 THEN 1
                        ELSE 0
                    END ASC
                ");
            }

            // Fallback B2B: qty < 1
            return $query->orderByRaw("
                CASE
                    WHEN qty < 1 THEN 1
                    ELSE 0
                END ASC
            ");
        }

        // Public логика: следва getStatusData()
        // Exhausted ако: status IN (3, 4)
        return $query->orderByRaw("
            CASE
                WHEN status IN (3, 4) THEN 1
                ELSE 0
            END ASC
        ");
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
        $user = Auth::user();

        // Return query without warehouse-specific ordering if user or operatorRelation is null
        if (!$user || !$user->operatorRelation) {
            return $query->orderByRaw("
                CASE
                    WHEN status_delivery_on_request = 1 THEN 0
                    WHEN qty < 1 THEN 1
                    ELSE 0
                END
            ");
        }

        $userWarehouse = $user->operatorRelation->warehouse;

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

    public function linsonmotoProduct()
    {
        return $this->hasOne(LinsonmotoProduct::class, 'linsonmoto_id', 'linsonmoto_id');
    }

    public function getRelatedProducts()
    {
        $relatedItems = ItemRelated::where('item', $this->id)->get()->pluck('product')->toArray();
        return Item::whereIn('id', $relatedItems)->get();
    }

    // Helper functions
    public function getImage()
    {
        $media = $this->media()
            ->orderBy('sort')
            ->value('image');

        return $media ?: 'no-image.png';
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

    public function hasPromo(): bool
    {
        $user = Auth::user();

        // Ако има потребител с отстъпка (и не е админ)
        if ($user && $user->discount > 0 && !$user->isAdmin()) {
            return true;
        }

        // Проверка за промо от производител или продукт
        return $this->hasManufacturerPromo() || $this->hasProductPromo();
    }

    public function hasManufacturerPromo(): bool
    {
        if (!$this->manufacturer) {
            return false;
        }

        $brand = $this->getRelationValue('brand')
            ?? Brand::find($this->manufacturer);

        $user = Auth::user();

        if ($brand && $brand->discount > 0) {
            return true;
        }

        if ($user && !$user->isAdmin() && $user->hasDiscountToSpecificManufacturer($this->manufacturer) > 0) {
            return true;
        }

        return false;
    }
    public function hasProductPromo()
    {
        if (!filled($this->promo)) {
            return false;
        }

        $now = time();
        $from = $this->fdate;
        $to   = $this->tdate;

        if (!filled($from) && !filled($to)) {
            return true;
        }

        return match (true) {
            filled($from) && !filled($to) && $now >= $from => true,
            !filled($from) && filled($to) && $now <= $to => true,
            filled($from) && filled($to) && $now >= $from && $now <= $to => true,
            default => false,
        };
    }

    public function getPromoDifference($currency = 'EUR')
    {
        // Post-EUR: always return EUR formatted
        return number_format($this->price - $this->getFinalPrice(), 2);
    }

    protected function calculatePromo(): array
    {
        $price = $this->price;
        $user = Auth::user();
        $bestDiscountPercent = 0;

        // Brand discount
        $brand = null;

        if ($this->manufacturer) {
            $brand = $this->getRelationValue('brand')
                ?? Brand::find($this->manufacturer);
        }
        if ($brand && $brand->discount) {
            $bestDiscountPercent = max($bestDiscountPercent, $brand->discount);
        }

        // User-specific brand discount
        if ($user && !$user->isAdmin() && $brand) {
            $userBrandDiscount = $user->hasDiscountToSpecificManufacturer($this->manufacturer);
            $bestDiscountPercent = max($bestDiscountPercent, $userBrandDiscount);
        }

        // User general discount
        if ($user && !$user->isAdmin() && $user->discount > 0) {
            $bestDiscountPercent = max($bestDiscountPercent, $user->discount);
        }

        // Product promo discount
        $productPromoPercent = $this->getProductPromoPercent();
        $bestDiscountPercent = max($bestDiscountPercent, $productPromoPercent);

        // Пресмятаме крайната промо цена
        $promoPrice = removePercent($price, $bestDiscountPercent);

        // Ако имаме product-specific промо, може да е още по-ниска
        // if (filled($this->promo) && $this->promo < $promoPrice) {
        //     $promoPrice = $this->promo;
        //     $bestDiscountPercent = round(100 - (($this->promo / $price) * 100));
        // }

        return [
            'price' => $promoPrice,
            'percent' => $bestDiscountPercent,
        ];
    }


    public function getPromoPercent()
    {
        return $this->calculatePromo()['percent'];
    }

    private function getProductPromoPercent(): float
    {
        if (!$this->hasProductPromo() || !$this->promo) {
            return 0;
        }

        return round(100 - (($this->promo / $this->price) * 100));
    }
    public function getQuantityDiscount($qty = 0, $final_price = 0)
    {
        if (!$qty || !$final_price) {
            return 0;
        }
        $discounts = $this->quantityDiscount;
        if ($discounts) {
            foreach ($discounts as $discount) {
                if ($discount->value && $qty >= $discount->from && $qty <= $discount->to) {
                    if ($discount->is_percent) {
                        return $final_price * ($discount->value / 100);
                    }
                    return $discount->value;
                }
            }
        }
        return 0;
    }

    private function getProductPromoPrice()
    {
        return $this->calculatePromo()['price'];
    }

    public function getDifferenceB2b($convert = false)
    {
        return priceFormat($this->getFinalValue($convert) - $this->getFinalPriceB2b($convert));
    }

    public function getFinalPrice()
    {
        if ($this->hasProductPromo() && ($this->getPromoPercent() == $this->getProductPromoPercent())) {
            return $this->promo;
        }
        return removePercent($this->price, $this->getPromoPercent());
    }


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
        $discountedB2bPrice = $this->getFinalPriceB2bFloat($quantity);
        // Post-EUR: no conversion needed, $convert param ignored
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
    protected function getB2bStatusHtml(): string
    {
        $qty = $this->getQty();

        return match (true) {
            $qty < 1 => '<p class="out-of-stock">Изчерпан</p>',
            $qty <= 10 => '<p class="exhausted">Последни бройки</p>',
            $qty <= 20 => '<p class="exhausted">На изчерпване</p>',
            default => '<p class="in-stock">Налично</p>',
        };
    }

    protected function getB2bBadgeHtml(): string
    {
        $user = Auth::user();
        $warehouseStatus = null;

        if ($user?->operatorRelation) {
            $warehouse = $user->operatorRelation->warehouse;
            $statusField = match ($warehouse) {
                1 => 'warehouse_1_status',
                2 => 'warehouse_9_status',
                3 => 'warehouse_plovdiv_status',
                default => null,
            };

            if ($statusField && $this->{$statusField} == 1) {
                return '<em class="exhausted"></em>Изчерпан';
            }
        }

        $qty = $this->getQty();

        return match (true) {
            $qty < 1 => '<em class="exhausted"></em>Изчерпан',
            $qty <= 10 => '<em class="warning"></em>Последни бройки',
            $qty <= 20 => '<em class="warning"></em>На изчерпване',
            default => '<em class="available"></em>Налично',
        };
    }

    public function getStatusHtml()
    {
        $status = $this->getStatusData();
        return "<p class=\"{$status['class']}\">{$status['label']}</p>";
    }

    public function getStatusBadgeHtml()
    {
        $status = $this->getStatusData();
        return "<em class=\"{$status['class']}\"></em>{$status['label']}";
    }
    protected function getB2bStatusClass(): string
    {
        $user = Auth::user();

        // Проверка по склад
        if ($user?->operatorRelation) {
            $warehouse = $user->operatorRelation->warehouse;
            $statusField = match ($warehouse) {
                1 => 'warehouse_1_status',
                2 => 'warehouse_9_status',
                3 => 'warehouse_plovdiv_status',
                default => null,
            };

            if ($statusField && $this->{$statusField} == 1) {
                return 'exhausted';
            }
        }

        // Проверка по количество
        $qty = $this->getQty();

        return match (true) {
            $qty < 1 => 'exhausted',
            $qty <= 20 => 'warning',
            default => 'available',
        };
    }

    public function getStatusClassName()
    {
        return $this->getStatusData()['class'];
    }

    protected function getB2bStatusData(): array
    {
        $user = Auth::user();
        if (!$this->canOrder()) {
            return ['class' => 'exhausted', 'label' => 'Изчерпан'];
        }
        // Проверка по склад
        if ($user?->operatorRelation) {
            $warehouse = $user->operatorRelation->warehouse;
            $statusField = match ($warehouse) {
                1 => 'warehouse_1_status',
                2 => 'warehouse_9_status',
                3 => 'warehouse_plovdiv_status',
                default => null,
            };

            if ($statusField && $this->{$statusField} == 1) {
                return ['class' => 'exhausted', 'label' => 'Изчерпан'];
            }
        }

        // Проверка по количество
        $qty = $this->getQty();

        return match (true) {
            $qty < 1 => ['class' => 'exhausted', 'label' => 'Изчерпан'],
            $qty <= 10 => ['class' => 'warning', 'label' => 'Последни бройки'],
            $qty <= 20 => ['class' => 'warning', 'label' => 'На изчерпване'],
            default => ['class' => 'available', 'label' => 'Налично'],
        };
    }

    protected function getStatusData(): array
    {
        // доставка по заявка
        if ($this->status_delivery_on_request) {
            return [
                'class' => 'warning',
                'label' => 'доставка по заявка',
            ];
        }

        // B2B логика
        if (isB2b()) {
            return $this->getB2bStatusData();
        }

        // Публична логика
        return match ($this->status) {
            1 => ['class' => 'available', 'label' => 'Налично'],
            2 => ['class' => 'warning', 'label' => 'На изчерпване'],
            3 => ['class' => 'exhausted', 'label' => 'Временно изчерпан'],
            4 => ['class' => 'exhausted', 'label' => 'Изчерпан'],
            default => ['class' => 'unknown', 'label' => 'Неизвестен статус'],
        };
    }

    public function getRatingHtml($wrapper = true)
    {
        if ($wrapper) {
            $rating = '<div class="reating">';
        } else {
            $rating = '';
        }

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

    public function hasFreeDelivery(): bool
    {
        return Cache::remember("product:{$this->id}:free_delivery", now()->addHours(6), function () {
            $ids = array_filter([
                'product' => $this->id,
                'categories' => $this->getCategoryIds(),
                'brand' => $this->brand instanceof \App\Models\Brand
                    ? $this->brand->id
                    : (is_int($this->brand) ? $this->brand : null),
            ]);

            return FreeDelivery::where(function ($query) use ($ids) {
                $query->where(function ($q) use ($ids) {
                    $q->where('type', 1)->where('product_id', $ids['product']);
                });

                if (!empty($ids['categories'])) {
                    $query->orWhere(function ($q) use ($ids) {
                        $q->where('type', 2)->whereIn('product_id', $ids['categories']);
                    });
                }

                if (!empty($ids['brand'])) {
                    $query->orWhere(function ($q) use ($ids) {
                        $q->where('type', 3)->where('product_id', $ids['brand']);
                    });
                }
            })->exists();
        });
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
        if (!Auth::check()) {
            return $this->quantity > 0;
        }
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
        // dd($whInfo, $warehouseModel->name);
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

    public function getSyncedAt()
    {
        if ($this->synced_at) {
            return \Carbon\Carbon::parse($this->synced_at)->format('d.m.Y H:i');
        }
    }

    public function hasBlackFridayBadge()
    {
        if (!isB2b()) {
            if (BlackFriday::active()->exists() && $this->is_in_black_friday) {
                return true;
            }
        }
        return false;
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
