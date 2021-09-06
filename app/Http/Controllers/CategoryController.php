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
use App\Services\SeoService;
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
     * The pagination service layer.
     *
     * @var App\Services\PaginationService
     *
     */
    protected $paginationService;
    /**
     * @var SeoService
     */
    private $seoService;

    public function __construct(ItemService $itemService, PaginationService $paginationService, SeoService $seoService)
     {
         $this->itemService = $itemService;
         $this->paginationService = $paginationService;
         $this->seoService = $seoService;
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
        if (session('find') != $category->id) {
            cleanFilters($category->id);
        }

        $listType = Cookie::get('types');

        $showOptions = [20, 40, 60];
        $show = Cookie::get('shows') ?? 20;
        $offset = ($page - 1) * $show;

        $sortOptions = [
            1 => 'А-Я възходящо',
            2 => 'Я-А низходящо',
            3 => 'Цена възходящо',
            4 => 'Цена низходящо',
            5 => 'Нови продукти'
        ];

        if ($category->url != 'promotsii') {
            $sortOptions[6] = 'Намалени продукти';
        }

        $sort = Cookie::get('order') ?? 0;

        // Filter data
        $filterManufacturers = $this->itemService->getFilterManufacturers();
        $filterBrands = $this->itemService->getFilterBrands();
        $filterModels = $this->itemService->getFilterModels();
        $filterRating = $this->itemService->getFilterRating();
//        $filterAdditional = $this->itemService->getFilterAdditional();

        // Get all categories ids in order to fetch the products when the category has children
        $categoryIds = $category->children->pluck('id')->toArray();
        $categoryIds[] = $category->id;

        $allItems = DB::table('items')
            ->selectRaw('manufacturer, id, coalesce(promo, price) as total')
            ->whereRaw('items.id in (select item from items_categories where category in ('.implode(',', $categoryIds).'))')
            ->where('published', 1)
            ->whereIn('visibility', [0, 1])
            ->get(['manufacturer', 'id', 'total']);
        $allItemIds = $allItems->pluck('id')->toArray();

        $manufacturers = $this->itemService->getManufacturers($allItems);
        $brands = $this->itemService->getBrands($allItemIds);
        $models = $this->itemService->getModels($filterBrands);
        $additionalFilters = $this->itemService->getAdditionalFilters($allItemIds);

        $filterAdditional = [];
        $filterAdditionalValues = [];
        foreach ($additionalFilters as $additionalFilter) {
            foreach ($additionalFilter as $filterValue) {
                if (Cookie::has('f'.$filterValue->id) && Cookie::get('f'.$filterValue->id) != "[]") {
                    $filterAdditional[] = $filterValue->id;
                    $filterAdditionalValues[$filterValue->value] = $filterValue->name;
                }
            }
        }

        $allPages = $this->itemService->getAllPages($categoryIds, $filterManufacturers, $filterBrands, $filterModels, $filterAdditionalValues, $show);
        $pages = $this->paginationService->getPages($page, $allPages);

        $items = $this->itemService->getCategoryItems($categoryIds, $filterManufacturers, $filterBrands, $filterModels, $filterRating, $filterAdditionalValues, $offset, $show, $sort);

        $altCount = 1;

        $min = $allItems->min('total');
        $max = $allItems->max('total');
        $seo = $this->seoService->getCategorySeo($category, $page, $min, $max);
        $h1 = $category->name;

        $routeName = 'categories.show';
        $routeParams = ['category' => $category->url];

//        dd($additionalFilters);

        return view('categories.show', compact("category", "items", "manufacturers", "brands", "showOptions", "show", "filterManufacturers", "filterBrands", "models", "filterModels", "page", "pages", "allPages", "filterRating", "additionalFilters", "listType", "sortOptions", "sort", "filterAdditional", "altCount", "seo", "h1", "routeName", "routeParams"));
    }

    public function showBrandFiltered(Request $request, Category $category, Brand $brand, $page = 1)
    {
        if (session('find') != $category->id) {
            cleanFilters($category->id);
        }

        $listType = Cookie::get('types');

        $showOptions = [20, 40, 60];
        $show = Cookie::get('shows') ?? 20;
        $offset = ($page - 1) * $show;

        $sortOptions = [
            1 => 'А-Я възходящо',
            2 => 'Я-А низходящо',
            3 => 'Цена възходящо',
            4 => 'Цена низходящо',
            5 => 'Нови продукти'
        ];

        if ($category->url != 'promotsii') {
            $sortOptions[6] = 'Намалени продукти';
        }

        $sort = Cookie::get('order') ?? 0;

        // Filter data
        $filterManufacturers = $this->itemService->getFilterManufacturers();
        $filterBrands = [$brand->id];
        $filterModels = $this->itemService->getFilterModels();
        $filterRating = $this->itemService->getFilterRating();
//        $filterAdditional = $this->itemService->getFilterAdditional();

        // Get all categories ids in order to fetch the products when the category has children
        $categoryIds = $category->children->pluck('id')->toArray();
        $categoryIds[] = $category->id;

        $allItems = DB::table('items')
            ->selectRaw('manufacturer, id, coalesce(promo, price) as total')
            ->whereRaw('items.id in (select item from items_categories where category in ('.implode(',', $categoryIds).'))')
            ->where('published', 1)
            ->whereIn('visibility', [0, 1])
            ->get(['manufacturer', 'id', 'total']);
        $allItemIds = $allItems->pluck('id')->toArray();

        $manufacturers = $this->itemService->getManufacturers($allItems);
        $brands = $this->itemService->getBrands($allItemIds);
        $models = $this->itemService->getModels($filterBrands);
        $additionalFilters = $this->itemService->getAdditionalFilters($allItemIds);

        $filterAdditional = [];
        $filterAdditionalValues = [];
        foreach ($additionalFilters as $additionalFilter) {
            foreach ($additionalFilter as $filterValue) {
                if (Cookie::has('f'.$filterValue->id) && Cookie::get('f'.$filterValue->id) != "[]") {
                    $filterAdditional[] = $filterValue->id;
                    $filterAdditionalValues[$filterValue->value] = $filterValue->name;
                }
            }
        }

        $allPages = $this->itemService->getAllPages($categoryIds, $filterManufacturers, $filterBrands, $filterModels, $filterAdditionalValues, $show);
        $pages = $this->paginationService->getPages($page, $allPages);

        $items = $this->itemService->getCategoryItems($categoryIds, $filterManufacturers, $filterBrands, $filterModels, $filterRating, $filterAdditionalValues, $offset, $show, $sort);

        $altCount = 1;

        $min = $allItems->min('total');
        $max = $allItems->max('total');
        $seo = $this->seoService->getBrandFilterCategorySeo($category, $brand, $page, $min, $max, $show);
        $h1 = $seo['h1'];

        $routeName = 'categories.show.brand-filter';
        $routeParams = ['category' => $category->url, 'brand' => $brand->url];

        return view('categories.show', compact("category", "items", "manufacturers", "brands", "showOptions", "show", "filterManufacturers", "filterBrands", "models", "filterModels", "page", "pages", "allPages", "filterRating", "additionalFilters", "listType", "sortOptions", "sort", "filterAdditional", "altCount", "seo", "h1", "brand", "routeName", "routeParams"));
    }

    public function showSizeFiltered(Request $request, Category $category, $size, $page = 1)
    {
        if (session('find') != $category->id) {
            cleanFilters($category->id);
        }

        $listType = Cookie::get('types');

        $showOptions = [20, 40, 60];
        $show = Cookie::get('shows') ?? 20;
        $offset = ($page - 1) * $show;

        $sortOptions = [
            1 => 'А-Я възходящо',
            2 => 'Я-А низходящо',
            3 => 'Цена възходящо',
            4 => 'Цена низходящо',
            5 => 'Нови продукти'
        ];

        if ($category->url != 'promotsii') {
            $sortOptions[6] = 'Намалени продукти';
        }

        $sort = Cookie::get('order') ?? 0;

        // Filter data
        $filterManufacturers = $this->itemService->getFilterManufacturers();
        $filterBrands = $this->itemService->getFilterBrands();
        $filterModels = $this->itemService->getFilterModels();
        $filterRating = $this->itemService->getFilterRating();
//        $filterAdditional = $this->itemService->getFilterAdditional();

        // Get all categories ids in order to fetch the products when the category has children
        $categoryIds = $category->children->pluck('id')->toArray();
        $categoryIds[] = $category->id;

        $allItems = DB::table('items')
            ->selectRaw('manufacturer, id, coalesce(promo, price) as total')
            ->whereRaw('items.id in (select item from items_categories where category in ('.implode(',', $categoryIds).'))')
            ->where('published', 1)
            ->whereIn('visibility', [0, 1])
            ->get(['manufacturer', 'id', 'total']);
        $allItemIds = $allItems->pluck('id')->toArray();

        $manufacturers = $this->itemService->getManufacturers($allItems);
        $brands = $this->itemService->getBrands($allItemIds);
        $models = $this->itemService->getModels($filterBrands);
        $additionalFilters = $this->itemService->getAdditionalFilters($allItemIds);

        $filterAdditional = [];
        $filterAdditionalValues = [];
        foreach ($additionalFilters as $additionalFilter) {
            foreach ($additionalFilter as $filterValue) {
                if ($filterValue->value != 'Размер' && Cookie::has('f'.$filterValue->id) && Cookie::get('f'.$filterValue->id) != "[]") {
                    $filterAdditional[] = $filterValue->id;
                    $filterAdditionalValues[$filterValue->value] = $filterValue->name;
                }
            }
        }

        $sizeFilter = $additionalFilters['Размер']->firstWhere('name', $size);
        $filterAdditional[] = $sizeFilter->id;
        $filterAdditionalValues['Размер'] = $size;

        $allPages = $this->itemService->getAllPages($categoryIds, $filterManufacturers, $filterBrands, $filterModels, $filterAdditionalValues, $show);
        $pages = $this->paginationService->getPages($page, $allPages);

        $items = $this->itemService->getCategoryItems($categoryIds, $filterManufacturers, $filterBrands, $filterModels, $filterRating, $filterAdditionalValues, $offset, $show, $sort);

        $altCount = 1;

        $min = $allItems->min('total');
        $max = $allItems->max('total');
        $seo = $this->seoService->getSizeFilterCategorySeo($category, $size, $page, $min, $max, $show);
        $h1 = $seo['h1'];

        $routeName = 'categories.show.size-filter';
        $routeParams = ['category' => $category->url, 'size' => $size];

        return view('categories.show', compact("category", "items", "manufacturers", "brands", "showOptions", "show", "filterManufacturers", "filterBrands", "models", "filterModels", "page", "pages", "allPages", "filterRating", "additionalFilters", "listType", "sortOptions", "sort", "filterAdditional", "altCount", "seo", "h1", "routeName", "routeParams"));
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
