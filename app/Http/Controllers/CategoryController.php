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

        $allPages = $this->itemService->getAllPages($categoryIds, $filterBrands, $filterModels, $filterAdditionalValues, $show);
        $pages = $this->paginationService->getPages($page, $allPages);

        $items = Item::whereRaw('items.id in (select item from items_categories where category in ('.implode(',', $categoryIds).'))')
            ->when(!empty($filterManufacturers), function($query) use ($filterManufacturers) {
                return $query->whereHas('brandCompatibles', function($query) use ($filterManufacturers) {
                    $query->whereIn('brands.id', $filterManufacturers);
                });
            })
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
            ->when(!empty($filterRating), function($query) use ($filterRating) {
                return $query->whereIn('reating', $filterRating);
            })
            ->when(!empty($filterAdditionalValues), function($query) use ($filterAdditionalValues) {
                return $query->whereHas('itemTypes', function($query) use ($filterAdditionalValues) {
                    $values = array_keys($filterAdditionalValues);

                    $query->whereIn('value', $values)->whereIn('name', $filterAdditionalValues);
                });
            })
            ->when(Cookie::has('fprice'), function($query) {
                return $query->where(function($query) {
                    $query->selectRaw('COALESCE(promo,price)');
                }, '>=', Cookie::get('fprice'));
            })
            ->when(Cookie::has('tprice'), function($query) {
                return $query->where(function($query) {
                    $query->selectRaw('COALESCE(promo,price)');
                }, '<=', Cookie::get('tprice'));
            })
            ->offset($offset)
            ->limit($show)
            ->customOrder($sort)
            ->get();

        $altCount = 1;

        $min = $allItems->min('total');
        $max = $allItems->max('total');
        $seo = $this->seoService->getCategorySeo($category, $page, $min, $max);

        return view('categories.show', compact("category", "items", "manufacturers", "brands", "showOptions", "show", "filterManufacturers", "filterBrands", "models", "filterModels", "page", "pages", "allPages", "filterRating", "additionalFilters", "listType", "sortOptions", "sort", "filterAdditional", "altCount", "seo"));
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

        $allPages = $this->itemService->getAllPages($categoryIds, $filterBrands, $filterModels, $filterAdditionalValues, $show);
        $pages = $this->paginationService->getPages($page, $allPages);

        $items = Item::whereRaw('items.id in (select item from items_categories where category in ('.implode(',', $categoryIds).'))')
            ->when(!empty($filterManufacturers), function($query) use ($filterManufacturers) {
                return $query->whereHas('brandCompatibles', function($query) use ($filterManufacturers) {
                    $query->whereIn('brands.id', $filterManufacturers);
                });
            })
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
            ->when(!empty($filterRating), function($query) use ($filterRating) {
                return $query->whereIn('reating', $filterRating);
            })
            ->when(!empty($filterAdditionalValues), function($query) use ($filterAdditionalValues) {
                return $query->whereHas('itemTypes', function($query) use ($filterAdditionalValues) {
                    $values = array_keys($filterAdditionalValues);

                    $query->whereIn('value', $values)->whereIn('name', $filterAdditionalValues);
                });
            })
            ->when(Cookie::has('fprice'), function($query) {
                return $query->where(function($query) {
                    $query->selectRaw('COALESCE(promo,price)');
                }, '>=', Cookie::get('fprice'));
            })
            ->when(Cookie::has('tprice'), function($query) {
                return $query->where(function($query) {
                    $query->selectRaw('COALESCE(promo,price)');
                }, '<=', Cookie::get('tprice'));
            })
            ->offset($offset)
            ->limit($show)
            ->customOrder($sort)
            ->get();

        $altCount = 1;

        $min = $allItems->min('total');
        $max = $allItems->max('total');
        $seo = $this->seoService->getCategorySeo($category, $page, $min, $max);

        return view('categories.show', compact("category", "items", "manufacturers", "brands", "showOptions", "show", "filterManufacturers", "filterBrands", "models", "filterModels", "page", "pages", "allPages", "filterRating", "additionalFilters", "listType", "sortOptions", "sort", "filterAdditional", "altCount", "seo"));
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
