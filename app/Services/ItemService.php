<?php


namespace App\Services;


use App\Models\Brand;
use App\Models\BrandModel;
use App\Models\Item;
use Illuminate\Support\Facades\Cookie;
use Illuminate\Support\Facades\DB;

class ItemService
{
    public function getFilterBrands()
    {
        $filterBrands = [];
        if (Cookie::has('brand')) {
            $filterBrands = json_decode(Cookie::get('brand'), true);
        }

        return $filterBrands;
    }

    public function getFilterModels()
    {
        $filterModels = [];
        if (Cookie::has('model')) {
            $filterModels = json_decode(Cookie::get('model'), true);
        }

        return $filterModels;
    }

    public function getFilterRating()
    {
        $filterRating = [];
        if (Cookie::has('reating')) {
            $filterRating = json_decode(Cookie::get('reating'), true);
        }

        return $filterRating;
    }

    public function getFilterAdditional()
    {
        $filterAdditional = [];

        if (Cookie::has('f*')) {
            $filterAdditional = json_decode(Cookie::get('f+'), true);
        }

        return $filterAdditional;
    }

    public function getManufacturers($allItems)
    {
        $manufacturers = $allItems->pluck('manufacturer')->unique()->toArray();
        $manufacturers = Brand::whereIn('id', $manufacturers)->get();

        return $manufacturers;
    }

    public function getBrands($allItemIds)
    {
        $brands = DB::table('items_compatibles')->whereIn('item', $allItemIds)->get();
        $brands = $brands->pluck('brand')->unique();
        $brands = Brand::whereIn('id', $brands->toArray())->orderBy('name')->get();

        return $brands;
    }

    public function getModels($filterBrands)
    {
        return BrandModel::whereIn('brand', $filterBrands)->orderBy('name')->get();
    }

    public function getAdditionalFilters($allItemIds)
    {
        $types = DB::table('items_types')
            ->select('value')
            ->whereIn('item', $allItemIds)
            ->where('class', '!=', 1)
            ->orderBy('value')
            ->groupBy('value')
            ->get();

        $additionalFilters = [];
        foreach ($types as $type) {
            $filters = DB::table('items_types')
                ->whereIn('item', $allItemIds)
                ->where('class', '!=', 1)
                ->where('value', $type->value)
                ->orderBy('name')
                ->get()
                ->unique('name');

            $additionalFilters[$type->value] = $filters;
        }

        return $additionalFilters;
    }

    public function getAllPages($categoryIds, $filterBrands, $filterModels, $filterAdditionalValues, $show)
    {
        $itemsOnPages = Item::whereRaw('items.id in (select item from items_categories where category in ('.implode(',', $categoryIds).'))')
            ->when(!empty($filterBrands), function($query) use ($filterBrands) {
                return $query->whereHas('brandCompatibles', function($query) use ($filterBrands) {
                    $query->whereIn('brands.id', $filterBrands);
                });
            })
            ->when(!empty($filterModels), function ($query) use ($filterModels) {
                return $query->whereHas('modelCompatibles', function($query) use ($filterModels) {
                    $query->whereIn('brands_models.id', $filterModels);
                });
            })
            ->when(!empty($filterAdditionalValues), function($query) use ($filterAdditionalValues) {
                return $query->whereHas('itemTypes', function($query) use ($filterAdditionalValues) {
                    $values = array_keys($filterAdditionalValues);

                    $query->whereIn('value', $values)->whereIn('name', $filterAdditionalValues);
                });
            })
            ->count();
        $allPages = ceil($itemsOnPages / $show);

        return $allPages;
    }
}
