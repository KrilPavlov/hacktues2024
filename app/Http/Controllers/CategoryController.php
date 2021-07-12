<?php

namespace App\Http\Controllers;

use App\Models\Brand;
use App\Models\BrandModel;
use App\Models\Category;
use App\Models\Item;
use App\Models\ItemType;
use App\Scopes\ItemSortScope;
use App\Services\ItemService;
use App\Services\PaginationService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cookie;
use Illuminate\Support\Facades\DB;

class CategoryController extends Controller
{

    /**
     * The item model service layer.
     *
     * @var App\Services\ItemService
     *
     */
    protected $itemService;

    /**
     * The item model service layer.
     *
     * @var App\Services\PaginationService
     *
     */
    protected $paginationService;

     public function __construct(ItemService $itemService, PaginationService $paginationService)
     {
         $this->itemService = $itemService;
         $this->paginationService = $paginationService;
     }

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
        $listType = Cookie::get('types');

        $showOptions = [20, 40, 60];
        $show = Cookie::get('shows') ?? 20;
        $offset = ($page - 1) * $show;

        // Filter data
        $filterBrands = $this->itemService->getFilterBrands();
        $filterModels = $this->itemService->getFilterModels();
        $filterRating = $this->itemService->getFilterRating();

        // Get all categories ids in order to fetch the products when the category has children
//        $categoryIds = $category->children->pluck('id')->toArray();
        $categoryIds[] = $category->id;

        $allItems = Item::whereNotNull('manufacturer')->whereRaw('items.id in (select item from items_categories where category in ('.implode(',', $categoryIds).'))')
            ->get(['manufacturer', 'id']);
        $allItemIds = $allItems->pluck('id')->toArray();

        $manufacturers = $this->itemService->getManufacturers($allItems);
        $brands = $this->itemService->getBrands($allItemIds);
        $models = $this->itemService->getModels($filterBrands);
        $additionalFilters = $this->itemService->getAdditionalFilters($allItemIds);

        $allPages = $this->itemService->getAllPages($categoryIds, $filterBrands, $filterModels, $show);
        $pages = $this->paginationService->getPages($page, $allPages);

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

        return view('categories.show', compact("category", "items", "manufacturers", "brands", "showOptions", "show", "filterBrands", "models", "filterModels", "page", "pages", "allPages", "filterRating", "additionalFilters", "listType"));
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
