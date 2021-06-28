<?php

namespace App\Http\Controllers;

use App\Models\Brand;
use App\Models\BrandModel;
use App\Models\Category;
use App\Models\Item;
use App\Models\ItemType;
use App\Scopes\ItemSortScope;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cookie;
use Illuminate\Support\Facades\DB;

class CategoryController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        //
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\Category  $category
     * @return \Illuminate\Http\Response
     */
    public function show(Request $request, Category $category, $page = 1)
    {
        $showOptions = [20, 40, 60];
        $show = Cookie::get('shows') ?? 20;
        $offset = ($page - 1) * $show;

        $filterBrands = [];
        if (Cookie::has('brand')) {
            $filterBrands = json_decode(Cookie::get('brand'), true);
        }

        $filterModels = [];
        if (Cookie::has('model')) {
            $filterModels = json_decode(Cookie::get('model'), true);
        }

        $filterRating = [];
        if (Cookie::has('reating')) {
            $filterRating = json_decode(Cookie::get('reating'), true);
        }

        $categoryIds = $category->children->pluck('id')->toArray();
        $categoryIds[] = $category->id;

        $allItems = Item::whereNotNull('manufacturer')->whereRaw('items.id in (select item from items_categories where category in ('.implode(',', $categoryIds).'))')
            ->get(['manufacturer', 'id']);
        $allItemIds = $allItems->pluck('id')->toArray();

        $manufacturers = $allItems->pluck('manufacturer')->unique()->toArray();
        $manufacturers = Brand::whereIn('id', $manufacturers)->get();

        $brands = DB::table('items_compatibles')->whereIn('item', $allItemIds)->get();
        $brands = $brands->pluck('brand')->unique();
        $brands = Brand::whereIn('id', $brands->toArray())->orderBy('name')->get();

        $models = BrandModel::whereIn('brand', $filterBrands)->orderBy('name')->get();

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
                ->get();

            $additionalFilters[$type->value] = $filters;
        }

        $itemsOnPages = Item::whereRaw('items.id in (select item from items_categories where category in ('.implode(',', $categoryIds).'))')
            ->whereHas('brandCompatibles', function($query) use ($filterBrands) {
                if (!empty($filterBrands)) {
                    $query->whereIn('brands.id', $filterBrands);
                }
            })
            ->whereHas('modelCompatibles', function($query) use ($filterModels) {
                if (!empty($filterModels)) {
                    $query->whereIn('brands_models.id', $filterModels);
                }
            })
            ->count();
        $allPages = ceil($itemsOnPages / $show);

        if(in_array($page, array(1,2))) $pages = array(1,5);
        elseif($page >= $allPages-2) $pages = array($allPages-4, $allPages);
        else $pages = array($page-2, $page+2);

        if($pages[0] < 1) $pages[0] = 1;
        if($pages[1] > $allPages) $pages[1] = $allPages;

        $items = Item::whereRaw('items.id in (select item from items_categories where category in ('.implode(',', $categoryIds).'))')
            ->whereHas('brandCompatibles', function($query) use ($filterBrands) {
                if (!empty($filterBrands)) {
                    $query->whereIn('brands.id', $filterBrands);
                }
            })
            ->whereHas('modelCompatibles', function($query) use ($filterModels) {
                if (!empty($filterModels)) {
                    $query->whereIn('brands_models.id', $filterModels);
                }
            })
            ->when(!empty($filterRating), function($query) use ($filterRating) {
                return $query->whereIn('reating', $filterRating);
            })
            ->offset($offset)
            ->limit($show)
            ->get();

        return view('categories.show', compact("category", "items", "manufacturers", "brands", "showOptions", "show", "filterBrands", "models", "filterModels", "page", "pages", "allPages", "filterRating", "additionalFilters"));
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\Category  $category
     * @return \Illuminate\Http\Response
     */
    public function edit(Category $category)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\Category  $category
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, Category $category)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\Category  $category
     * @return \Illuminate\Http\Response
     */
    public function destroy(Category $category)
    {
        //
    }
}
