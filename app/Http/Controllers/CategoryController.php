<?php

namespace App\Http\Controllers;

use App\Models\Brand;
use App\Models\BrandModel;
use App\Models\Category;
use App\Models\Item;
use App\Models\ItemType;
use App\Models\Seo;
use App\Models\Type;
use App\Scopes\ItemSortScope;
use App\Services\ItemService;
use App\Services\PaginationService;
use App\Services\SeoService;
use Barryvdh\Debugbar\Facades\Debugbar;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cookie;
use Illuminate\Support\Facades\DB;
use TypesHelper;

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
        $page = $request->page ?? 1;
        if ($category->url == 'novi-predlozheniya') {
            return isB2b() ? redirect('https://maxauto24.com/produkti-b2b/novi-predlozheniya', 301) : redirect('https://maxauto24.com/produkti/novi-predlozheniya', 301);
        }
        if ($category->typeRelation) {
            $type = $request->segment(1);

            if ($category->typeRelation->url && $type != $category->typeRelation->url) {
                return redirect(TypesHelper::getTypeUrl($category->typeRelation->url, $category->url), 301);
            } else if (is_null($category->typeRelation->url)) {
                $types = Type::published()->whereNotNull('url')->get()->pluck('url')->toArray();

                if (in_array($type, $types)) {
                    return redirect(TypesHelper::getTypeUrl($category->typeRelation->url, $category->url), 301);
                }
            }
        }

        if ($category->typeRelation && !$category->typeRelation->url && $request->segment(1) != $category->url) {
            return redirect(TypesHelper::getTypeUrl($category->typeRelation->url, $category->url), 301);
        }

        // Increment visit count for this category
        $category->incrementVisits();

        if (session('find') != $category->id) {
            cleanFilters($category->id);
        }

        $listType = Cookie::get('types');

        $showOptions = [20, 40, 60];
        $show = (int) (Cookie::get('shows') ?? 20);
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

        $sort = Cookie::get('order') ?? 5;

        // Filter data
        $filterManufacturers = $request->manufacturer ?? []; // $this->itemService->getFilterManufacturers();
        $filterBrands = $request->brand ?? [];  //$this->itemService->getFilterBrands();
        $filterModels = $request->model ?? []; //$this->itemService->getFilterModels();
        $filterYears = $request->years ?? []; //$this->itemService->getFilterYears();
        $filterRating = $request->reating ?? []; //$this->itemService->getFilterRating();
        //        $filterAdditional = $this->itemService->getFilterAdditional();

        // Get all categories ids in order to fetch the products when the category has children
        $categoryIds = $category->children->pluck('id')->toArray();
        $categoryIds[] = $category->id;

        $allItems = DB::table('items')
            ->selectRaw('manufacturer, id, coalesce(promo, price) as total')
            ->whereRaw('items.id in (select item from items_categories where category in (' . implode(',', $categoryIds) . '))')
            ->where('published', 1)
            ->whereIn('visibility', getItemVisibility())
            ->get(['manufacturer', 'id', 'total']);
        $allItemIds = $allItems->pluck('id')->toArray();

        $manufacturers = $this->itemService->getManufacturers($allItems);
        $brands = $this->itemService->getBrands($allItemIds);
        $models = $this->itemService->getModels($filterBrands);
        $years = $this->itemService->getYears($filterModels);

        $additionalFilters = $this->itemService->getAdditionalFilters($allItemIds);

        // Normalize filter arrays to flat arrays before array_intersect
        // Ensure arrays are flat and contain only scalar values
        $filterManufacturers = is_array($filterManufacturers) ? array_values(Arr::flatten($filterManufacturers)) : [];
        $filterBrands = is_array($filterBrands) ? array_values(Arr::flatten($filterBrands)) : [];
        $filterModels = is_array($filterModels) ? array_values(Arr::flatten($filterModels)) : [];
        $filterYears = is_array($filterYears) ? array_values(Arr::flatten($filterYears)) : [];

        $filterManufacturers = array_intersect($filterManufacturers, $manufacturers->pluck('id')->toArray());
        $filterBrands = array_intersect($filterBrands, $brands->pluck('id')->toArray());
        $filterModels = array_intersect($filterModels, $models->pluck('id')->toArray());
        $filterYears = array_intersect($filterYears, $years->pluck('id')->toArray());

        $filterAdditional = [];
        $filterAdditionalValues = [];
        foreach ($additionalFilters as $additionalFilter) {
            foreach ($additionalFilter as $filterValue) {
                if ($request->has('f' . $filterValue->id) && $request->get('f' . $filterValue->id) != "[]") {
                    $filterAdditional[] = $filterValue->id;
                    if (array_key_exists($filterValue->value, $filterAdditionalValues)) {
                        $filterAdditionalValues[$filterValue->value][] = $filterValue->name;
                    } else {
                        $filterAdditionalValues[$filterValue->value] = [$filterValue->name];
                    }
                }
            }
        }

        $allPages = $this->itemService->getAllPages($categoryIds, $filterManufacturers, $filterBrands, $filterModels, $filterYears, $filterAdditionalValues, $show);
        $pages = $this->paginationService->getPages($page, $allPages);

        $items = $this->itemService->getCategoryItems($categoryIds, $filterManufacturers, $filterBrands, $filterModels, $filterYears, $filterRating, $filterAdditionalValues, $offset, $show, $sort);

        $altCount = 1;

        $min = $allItems->min('total');
        $max = $allItems->max('total');
        $seo = $this->seoService->getCategorySeo($category, $page, $min, $max);
        $h1 = $category->name;
        if ($category->type != 1 && $category->typeRelation->url != 'kumping-i-gradina') {
            $h1 .= ' за ' . $category->typeRelation->name;
        }
        if ($page > 1) {
            $h1 .= ' - страница ' . $page;
        }

        $routeName = 'categories.show';
        $pageRouteName = $routeName;
        $routeParams = ['category' => $category->url];
        $page_description = $category->text;

        return view('categories.show', compact("category", "items", "manufacturers", "brands", "showOptions", "show", "filterManufacturers", "filterBrands", "filterYears", "models", "filterModels", "page", "pages", "allPages", "filterRating", "additionalFilters", "listType", "sortOptions", "sort", "filterAdditional", "altCount", "seo", "h1", "routeName", "routeParams", "pageRouteName", "page_description", "years"));
    }

    public function showManufacturerFiltered(Request $request, Category $category, $manufacturerSlug, $page = 1)
    {
        $page = $request->page ?? 1;
        if (session('find') != $category->id) {
            cleanFilters($category->id);
        }

        $brand = Brand::where('url', $manufacturerSlug)->firstOrFail();

        $listType = Cookie::get('types');

        $showOptions = [20, 40, 60];
        $show = (int) (Cookie::get('shows') ?? 20);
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
        $filterManufacturers = [$brand->id];
        $filterBrands = $request->brand ?? [];  //$this->itemService->getFilterBrands();
        $filterModels = $request->model ?? []; //$this->itemService->getFilterModels();
        $filterYears = $request->years ?? []; //$this->itemService->getFilterYears();
        $filterRating = $request->reating ?? []; //$this->itemService->getFilterRating();
        //        $filterAdditional = $this->itemService->getFilterAdditional();

        // Get all categories ids in order to fetch the products when the category has children
        $categoryIds = $category->children->pluck('id')->toArray();
        $categoryIds[] = $category->id;

        $allItems = DB::table('items')
            ->selectRaw('manufacturer, id, coalesce(promo, price) as total')
            ->whereRaw('items.id in (select item from items_categories where category in (' . implode(',', $categoryIds) . '))')
            ->where('published', 1)
            ->whereIn('visibility', [0, 1])
            ->get(['manufacturer', 'id', 'total']);
        $allItemIds = $allItems->pluck('id')->toArray();

        $manufacturers = $this->itemService->getManufacturers($allItems);
        $brands = $this->itemService->getBrands($allItemIds);
        $models = $this->itemService->getModels($filterBrands);
        $years = $this->itemService->getYears($filterModels);
        $additionalFilters = $this->itemService->getAdditionalFilters($allItemIds);

        $filterAdditional = [];
        $filterAdditionalValues = [];
        foreach ($additionalFilters as $additionalFilter) {
            foreach ($additionalFilter as $filterValue) {
                if ($request->has('f' . $filterValue->id) && $request->get('f' . $filterValue->id) != "[]") {
                    $filterAdditional[] = $filterValue->id;
                    if (array_key_exists($filterValue->value, $filterAdditionalValues)) {
                        $filterAdditionalValues[$filterValue->value][] = $filterValue->name;
                    } else {
                        $filterAdditionalValues[$filterValue->value] = [$filterValue->name];
                    }
                }
            }
        }

        $allPages = $this->itemService->getAllPages($categoryIds, $filterManufacturers, $filterBrands, $filterModels, $filterYears, $filterYears, $filterAdditionalValues, $show);
        $pages = $this->paginationService->getPages($page, $allPages);

        $items = $this->itemService->getCategoryItems($categoryIds, $filterManufacturers, $filterBrands, $filterModels, $filterYears, $filterRating, $filterAdditionalValues, $offset, $show, $sort);

        Debugbar::info($items);
        Debugbar::info($filterManufacturers);
        Debugbar::info($filterBrands);
        Debugbar::info($filterModels);
        Debugbar::info($filterAdditionalValues);

        $altCount = 1;

        $min = $allItems->min('total');
        $max = $allItems->max('total');
        $seo = $this->seoService->getBrandFilterCategorySeo($category, $brand, $page, $min, $max, $show);
        $h1 = $seo['h1'];

        $routeName = 'categories.show.manufacturer-filter';
        $pageRouteName = $routeName;
        $routeParams = ['category' => $category->url, 'manufacturer' => $brand->url];
        $page_description = $category->text;

        return view('categories.show', compact("category", "items", "manufacturers", "brands", "showOptions", "show", "filterManufacturers", "filterBrands", "models", "years", "filterYears", "filterModels", "page", "pages", "allPages", "filterRating", "additionalFilters", "listType", "sortOptions", "sort", "filterAdditional", "altCount", "seo", "h1", "brand", "routeName", "routeParams", "pageRouteName", "page_description"));
    }

    public function showBrandFiltered(Request $request, Category $category, Brand $brand, $page = 1)
    {
        $page = $request->page ?? 1;
        if (session('find') != $category->id) {
            cleanFilters($category->id);
        }

        $listType = Cookie::get('types');

        $showOptions = [20, 40, 60];
        $show = (int) (Cookie::get('shows') ?? 20);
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
        $filterManufacturers = $request->manufacturer ?? []; // $this->itemService->getFilterManufacturers();
        $filterBrands = [$brand->id] ?? [];  //$this->itemService->getFilterBrands();
        $filterModels = $request->model ?? []; //$this->itemService->getFilterModels();
        $filterYears = $request->years ?? []; //$this->itemService->getFilterYears();
        $filterRating = $request->reating ?? []; //$this->itemService->getFilterRating();
        //        $filterAdditional = $this->itemService->getFilterAdditional();

        // Get all categories ids in order to fetch the products when the category has children
        $categoryIds = $category->children->pluck('id')->toArray();
        $categoryIds[] = $category->id;

        $allItems = DB::table('items')
            ->selectRaw('manufacturer, id, coalesce(promo, price) as total')
            ->whereRaw('items.id in (select item from items_categories where category in (' . implode(',', $categoryIds) . '))')
            ->where('published', 1)
            ->whereIn('visibility', [0, 1])
            ->get(['manufacturer', 'id', 'total']);
        $allItemIds = $allItems->pluck('id')->toArray();

        $manufacturers = $this->itemService->getManufacturers($allItems);
        $brands = $this->itemService->getBrands($allItemIds);
        $models = $this->itemService->getModels($filterBrands);
        $years = $this->itemService->getYears($filterModels);
        $additionalFilters = $this->itemService->getAdditionalFilters($allItemIds);

        $filterAdditional = [];
        $filterAdditionalValues = [];
        foreach ($additionalFilters as $additionalFilter) {
            foreach ($additionalFilter as $filterValue) {
                if ($request->has('f' . $filterValue->id) && $request->get('f' . $filterValue->id) != "[]") {
                    $filterAdditional[] = $filterValue->id;
                    if (array_key_exists($filterValue->value, $filterAdditionalValues)) {
                        $filterAdditionalValues[$filterValue->value][] = $filterValue->name;
                    } else {
                        $filterAdditionalValues[$filterValue->value] = [$filterValue->name];
                    }
                }
            }
        }

        $allPages = $this->itemService->getAllPages($categoryIds, $filterManufacturers, $filterBrands, $filterModels, $filterYears, $filterAdditionalValues, $show);
        $pages = $this->paginationService->getPages($page, $allPages);

        $items = $this->itemService->getCategoryItems($categoryIds, $filterManufacturers, $filterBrands, $filterModels, $filterYears, $filterRating, $filterAdditionalValues, $offset, $show, $sort);

        Debugbar::info($items);
        Debugbar::info($filterManufacturers);
        Debugbar::info($filterBrands);
        Debugbar::info($filterModels);
        Debugbar::info($filterAdditionalValues);

        $altCount = 1;

        $min = $allItems->min('total');
        $max = $allItems->max('total');
        $seo = $this->seoService->getBrandFilterCategorySeo($category, $brand, $page, url()->current(), $min, $max, $show);
        $h1 = $seo['h1'];
        $page_description = $seo['page_description'];

        $routeName = 'categories.show.brand-filter';
        $pageRouteName = $routeName;
        $routeParams = ['category' => $category->url, 'brand' => $brand->url];

        return view('categories.show', compact("category", "items", "manufacturers", "brands", "years", "filterYears", "showOptions", "show", "filterManufacturers", "filterBrands", "models", "filterModels", "page", "pages", "allPages", "filterRating", "additionalFilters", "listType", "sortOptions", "sort", "filterAdditional", "altCount", "seo", "h1", "brand", "routeName", "routeParams", "pageRouteName", "page_description"));
    }

    public function showSizeFiltered(Request $request, Category $category, $size, $page = 1)
    {
        $page = $request->page ?? 1;
        if (session('find') != $category->id) {
            cleanFilters($category->id);
        }

        $listType = Cookie::get('types');

        $showOptions = [20, 40, 60];
        $show = (int) (Cookie::get('shows') ?? 20);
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
        $filterManufacturers = $request->manufacturer ?? []; // $this->itemService->getFilterManufacturers();
        $filterBrands = $request->brand ?? [];  //$this->itemService->getFilterBrands();
        $filterModels = $request->model ?? []; //$this->itemService->getFilterModels();
        $filterYears = $request->years ?? []; //$this->itemService->getFilterYears();
        $filterRating = $request->reating ?? []; //$this->itemService->getFilterRating();
        //        $filterAdditional = $this->itemService->getFilterAdditional();

        // Get all categories ids in order to fetch the products when the category has children
        $categoryIds = $category->children->pluck('id')->toArray();
        $categoryIds[] = $category->id;

        $allItems = Item::selectRaw('manufacturer, id, coalesce(promo, price) as total')
            ->whereRaw('items.id in (select item from items_categories where category in (' . implode(',', $categoryIds) . '))')
            ->where('published', 1)
            /*->whereIn('visibility', [0, 1])*/
            ->get(['manufacturer', 'id', 'total']);
        $allItemIds = $allItems->pluck('id')->toArray();

        $manufacturers = $this->itemService->getManufacturers($allItems);
        $brands = $this->itemService->getBrands($allItemIds);
        $models = $this->itemService->getModels($filterBrands);
        $years = $this->itemService->getYears($filterModels);
        $additionalFilters = $this->itemService->getAdditionalFilters($allItemIds);

        $filterAdditional = [];
        $filterAdditionalValues = [];
        foreach ($additionalFilters as $additionalFilter) {
            foreach ($additionalFilter as $filterValue) {
                if ($filterValue->value != 'Размер' && $request->has('f' . $filterValue->id) && $request->get('f' . $filterValue->id) != "[]") {
                    $filterAdditional[] = $filterValue->id;
                    if (array_key_exists($filterValue->value, $filterAdditionalValues)) {
                        $filterAdditionalValues[$filterValue->value][] = $filterValue->name;
                    } else {
                        $filterAdditionalValues[$filterValue->value] = [$filterValue->name];
                    }
                }
            }
        }

        $sizeFilter = $additionalFilters['Размер']->firstWhere('name', $size);
        if ($sizeFilter) {
            $filterAdditional[] = $sizeFilter->id;
        }
        $filterAdditionalValues['Размер'] = $size;

        $allPages = $this->itemService->getAllPages($categoryIds, $filterManufacturers, $filterBrands, $filterModels, $filterYears, $filterAdditionalValues, $show);
        $pages = $this->paginationService->getPages($page, $allPages);

        $items = $this->itemService->getCategoryItems($categoryIds, $filterManufacturers, $filterBrands, $filterModels, $filterYears, $filterRating, $filterAdditionalValues, $offset, $show, $sort);

        $altCount = 1;

        $min = $allItems->min('total');
        $max = $allItems->max('total');
        $seo = $this->seoService->getSizeFilterCategorySeo($category, $size, $page, url()->current(), $min, $max, $show);
        $h1 = $seo['h1'];

        $routeName = 'categories.show.size-filter';
        $pageRouteName = $routeName;
        $routeParams = ['category' => $category->url, 'size' => $size];
        $page_description = $seo['page_description'];

        return view('categories.show', compact("category", "items", "manufacturers", "brands", "years", "filterYears", "showOptions", "show", "filterManufacturers", "filterBrands", "models", "filterModels", "page", "pages", "allPages", "filterRating", "additionalFilters", "listType", "sortOptions", "sort", "filterAdditional", "altCount", "seo", "h1", "routeName", "routeParams", "pageRouteName", "page_description"));
    }

    public function showTypeFiltered(Request $request, Category $category, $type, $page = 1)
    {
        $page = $request->page ?? 1;
        if (session('find') != $category->id) {
            cleanFilters($category->id);
        }

        $listType = Cookie::get('types');

        $showOptions = [20, 40, 60];
        $show = (int) (Cookie::get('shows') ?? 20);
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
        $filterManufacturers = $request->manufacturer ?? []; // $this->itemService->getFilterManufacturers();
        $filterBrands = $request->brand ?? [];  //$this->itemService->getFilterBrands();
        $filterModels = $request->model ?? []; //$this->itemService->getFilterModels();
        $filterYears = $request->years ?? []; //$this->itemService->getFilterYears();
        $filterRating = $request->reating ?? []; //$this->itemService->getFilterRating();
        //        $filterAdditional = $this->itemService->getFilterAdditional();

        // Get all categories ids in order to fetch the products when the category has children
        $categoryIds = $category->children->pluck('id')->toArray();
        $categoryIds[] = $category->id;

        $allItems = DB::table('items')
            ->selectRaw('manufacturer, id, coalesce(promo, price) as total')
            ->whereRaw('items.id in (select item from items_categories where category in (' . implode(',', $categoryIds) . '))')
            ->where('published', 1)
            ->whereIn('visibility', [0, 1])
            ->get(['manufacturer', 'id', 'total']);
        $allItemIds = $allItems->pluck('id')->toArray();

        $manufacturers = $this->itemService->getManufacturers($allItems);
        $brands = $this->itemService->getBrands($allItemIds);
        $models = $this->itemService->getModels($filterBrands);
        $years = $this->itemService->getYears($filterModels);
        $additionalFilters = $this->itemService->getAdditionalFilters($allItemIds);

        $filterAdditional = [];
        $filterAdditionalValues = [];
        foreach ($additionalFilters as $additionalFilter) {
            foreach ($additionalFilter as $filterValue) {

                if ($filterValue->value != 'Тип' && $request->has('f' . $filterValue->id) && $request->get('f' . $filterValue->id) != "[]") {
                    $filterAdditional[] = $filterValue->id;
                    if (array_key_exists($filterValue->value, $filterAdditionalValues)) {
                        $filterAdditionalValues[$filterValue->value][] = $filterValue->name;
                    } else {
                        $filterAdditionalValues[$filterValue->value] = [$filterValue->name];
                    }
                }
            }
        }

        if (isset($additionalFilters['Тип'])) {
            $typeFilter = $additionalFilters['Тип']->firstWhere('name', $type);
            if ($typeFilter) {
                $filterAdditional[] = $typeFilter->id;
            }
        }
        $filterAdditionalValues['Тип'] = $type;

        $allPages = $this->itemService->getAllPages($categoryIds, $filterManufacturers, $filterBrands, $filterModels, $filterYears, $filterAdditionalValues, $show);
        $pages = $this->paginationService->getPages($page, $allPages);

        $items = $this->itemService->getCategoryItems($categoryIds, $filterManufacturers, $filterBrands, $filterModels, $filterYears, $filterRating, $filterAdditionalValues, $offset, $show, $sort);

        $altCount = 1;

        $min = $allItems->min('total');
        $max = $allItems->max('total');
        $seo = $this->seoService->getTypeFilterCategorySeo($category, $type, $page, url()->current(), $min, $max, $show);
        $h1 = $seo['h1'];

        $routeName = 'categories.show.type-filter';
        $pageRouteName = $routeName;
        $routeParams = ['category' => $category->url, 'type' => $type];
        $page_description = $seo['page_description'];

        return view('categories.show', compact("category", "items", "manufacturers", "brands", "years", "filterYears", "showOptions", "show", "filterManufacturers", "filterBrands", "models", "filterModels", "page", "pages", "allPages", "filterRating", "additionalFilters", "listType", "sortOptions", "sort", "filterAdditional", "altCount", "seo", "h1", "routeName", "routeParams", "pageRouteName", "page_description"));
    }

    public function showKindFiltered(Request $request, Category $category, $kind, $page = 1)
    {
        $page = $request->page ?? 1;
        if (session('find') != $category->id) {
            cleanFilters($category->id);
        }

        $listType = Cookie::get('types');

        $showOptions = [20, 40, 60];
        $show = (int) (Cookie::get('shows') ?? 20);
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
        $filterManufacturers = $request->manufacturer ?? []; // $this->itemService->getFilterManufacturers();
        $filterBrands = $request->brand ?? [];  //$this->itemService->getFilterBrands();
        $filterModels = $request->model ?? []; //$this->itemService->getFilterModels();
        $filterYears = $request->years ?? []; //$this->itemService->getFilterYears();
        $filterRating = $request->reating ?? []; //$this->itemService->getFilterRating();
        //        $filterAdditional = $this->itemService->getFilterAdditional();

        // Get all categories ids in order to fetch the products when the category has children
        $categoryIds = $category->children->pluck('id')->toArray();
        $categoryIds[] = $category->id;

        $allItems = DB::table('items')
            ->selectRaw('manufacturer, id, coalesce(promo, price) as total')
            ->whereRaw('items.id in (select item from items_categories where category in (' . implode(',', $categoryIds) . '))')
            ->where('published', 1)
            ->whereIn('visibility', [0, 1])
            ->get(['manufacturer', 'id', 'total']);
        $allItemIds = $allItems->pluck('id')->toArray();

        $manufacturers = $this->itemService->getManufacturers($allItems);
        $brands = $this->itemService->getBrands($allItemIds);
        $models = $this->itemService->getModels($filterBrands);
        $years = $this->itemService->getYears($filterModels);
        $additionalFilters = $this->itemService->getAdditionalFilters($allItemIds);

        $filterAdditional = [];
        $filterAdditionalValues = [];
        foreach ($additionalFilters as $additionalFilter) {
            foreach ($additionalFilter as $filterValue) {
                if ($filterValue->value != 'Вид' && $request->has('f' . $filterValue->id) && $request->get('f' . $filterValue->id) != "[]") {
                    $filterAdditional[] = $filterValue->id;
                    if (array_key_exists($filterValue->value, $filterAdditionalValues)) {
                        $filterAdditionalValues[$filterValue->value][] = $filterValue->name;
                    } else {
                        $filterAdditionalValues[$filterValue->value] = [$filterValue->name];
                    }
                }
            }
        }

        if (isset($additionalFilters['Вид']) && $additionalFilters['Вид']->isNotEmpty()) {
            $typeFilter = $additionalFilters['Вид']->firstWhere('name', $kind);
            if ($typeFilter) {
                $filterAdditional[] = $typeFilter->id;
                $filterAdditionalValues['Вид'] = $kind;
            }
        }

        $allPages = $this->itemService->getAllPages($categoryIds, $filterManufacturers, $filterBrands, $filterModels, $filterYears, $filterAdditionalValues, $show);
        $pages = $this->paginationService->getPages($page, $allPages);

        $items = $this->itemService->getCategoryItems($categoryIds, $filterManufacturers, $filterBrands, $filterModels, $filterYears, $filterRating, $filterAdditionalValues, $offset, $show, $sort);

        $altCount = 1;

        $min = $allItems->min('total');
        $max = $allItems->max('total');
        $seo = $this->seoService->getTypeFilterCategorySeo($category, $kind, $page, url()->current(), $min, $max, $show);
        $h1 = $seo['h1'];

        $routeName = 'categories.show.kind-filter';
        $pageRouteName = $routeName;
        $routeParams = ['category' => $category->url, 'kind' => $kind];
        $page_description = $seo['page_description'];

        return view('categories.show', compact("category", "items", "manufacturers", "brands", "years", "filterYears", "showOptions", "show", "filterManufacturers", "filterBrands", "models", "filterModels", "page", "pages", "allPages", "filterRating", "additionalFilters", "listType", "sortOptions", "sort", "filterAdditional", "altCount", "seo", "h1", "routeName", "routeParams", "pageRouteName", "page_description"));
    }

    public function showManufacturerBrandFilter(Request $request, Category $category, $manufacturerSlug, $brandSlug = null, $page = 1)
    {
        $page = $request->page ?? 1;
        $manufacturer = Brand::where([
            ['url', $manufacturerSlug],
            ['class', 0]
        ])->first();
        // If brand is not set, the filter is only one. example: /niken
        if ($brandSlug === null) {
            // If the first filter does not match any manufacturer, then it is a brand. example: /audi
            if (!$manufacturer) {
                $brand = Brand::where([
                    ['url', $manufacturerSlug],
                    ['class', 1]
                ])->firstOrFail();
            } else {
                $brand = null;
            }
        } else if (is_numeric($brandSlug)) {
            // If brand is integer, then it is the page param. example: /niken/stranitsa/2
            $page = intval($brandSlug);
            $brand = null;
        } else {

            // If brand is set, then both manufacturer and brand filters are set. example: /niken/audi
            $brand = Brand::where([
                ['url', $brandSlug],
                ['class', 1]
            ])->firstOrFail();
        }


        if (session('find') != $category->id) {
            cleanFilters($category->id);
        }

        $listType = Cookie::get('types');

        $showOptions = [20, 40, 60];
        $show = (int) (Cookie::get('shows') ?? 20);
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
        if ($manufacturer instanceof Brand) {
            $filterManufacturers = [$manufacturer->id];
        } else{
            $filterManufacturers = $request->has('manufacturer') ? $request->manufacturer : []; //$this->itemService->getFilterManufacturers();
        }
        if ($brand instanceof Brand) {
            $filterBrands = [$brand->id];
        } else {
            $filterBrands = $request->brand ?? []; //$this->itemService->getFilterBrands();
        }
        $filterModels = $request->model ?? []; //$this->itemService->getFilterModels();
        $filterYears = $request->years ?? []; //$this->itemService->getFilterYears();
        $filterRating = $request->reating ?? []; //$this->itemService->getFilterRating();
        //        $filterAdditional = $this->itemService->getFilterAdditional();

        // Get all categories ids in order to fetch the products when the category has children
        $categoryIds = $category->children->pluck('id')->toArray();
        $categoryIds[] = $category->id;

        $allItems = DB::table('items')
            ->selectRaw('manufacturer, id, coalesce(promo, price) as total')
            ->whereRaw('items.id in (select item from items_categories where category in (' . implode(',', $categoryIds) . '))')
            ->where('published', 1)
            ->whereIn('visibility', [0, 1])
            ->get(['manufacturer', 'id', 'total']);
        $allItemIds = $allItems->pluck('id')->toArray();

        $manufacturers = $this->itemService->getManufacturers($allItems);
        $brands = $this->itemService->getBrands($allItemIds);
        $models = $this->itemService->getModels($filterBrands);
        $years = $this->itemService->getYears($filterModels);
        $additionalFilters = $this->itemService->getAdditionalFilters($allItemIds);

        $filterAdditional = [];
        $filterAdditionalValues = [];
        foreach ($additionalFilters as $additionalFilter) {
            foreach ($additionalFilter as $filterValue) {

                if ($filterValue->value != 'Размер' && $request->has('f' . $filterValue->id) && $request->get('f' . $filterValue->id) != "[]") {
                    $filterAdditional[] = $filterValue->id;
                    if (array_key_exists($filterValue->value, $filterAdditionalValues)) {
                        $filterAdditionalValues[$filterValue->value][] = $filterValue->name;
                    } else {
                        $filterAdditionalValues[$filterValue->value] = [$filterValue->name];
                    }
                }
            }
        }

        $allPages = $this->itemService->getAllPages($categoryIds, $filterManufacturers, $filterBrands, $filterModels, $filterYears, $filterAdditionalValues, $show);
        $pages = $this->paginationService->getPages($page, $allPages);

        $items = $this->itemService->getCategoryItems($categoryIds, $filterManufacturers, $filterBrands, $filterModels, $filterYears, $filterRating, $filterAdditionalValues, $offset, $show, $sort);

        $altCount = 1;

        $min = $allItems->min('total');
        $max = $allItems->max('total');
        $seoBrand = $manufacturer ?? $brand;
        $seo = $this->seoService->getBrandFilterCategorySeo($category, $seoBrand, $page, url()->current(), $min, $max, $show);
        $h1 = $seo['h1'];
        $page_description = $seo['page_description'];

        $routeName = 'categories.show.manufacturer-brand';
        if ($brandSlug && $brand) {
            $pageRouteName = $routeName;
        } else {
            $pageRouteName = 'categories.show.manufacturer';
        }
        $routeParams = ['category' => $category->url];

        if ($manufacturer) {
            $routeParams['manufacturer'] = $manufacturer->url;
        } else {
            $routeParams['manufacturer'] = $brand->url;
        }
        $viewManufacturer = $manufacturer;
        if ($manufacturer && $brand) {
            $routeParams['brand'] = $brand->url;
        }

        return view('categories.show', compact("category", "items", "manufacturers", "brands", "years", "filterYears", "showOptions", "show", "filterManufacturers", "filterBrands", "models", "filterModels", "page", "pages", "allPages", "filterRating", "additionalFilters", "listType", "sortOptions", "sort", "filterAdditional", "altCount", "seo", "h1", "routeName", "routeParams", "viewManufacturer", "brand", "pageRouteName", "page_description"));
    }

    public function showBrandViskoFilter(Request $request, Category $category, $brandSlug, $viskoSlug = null, $page = 1)
    {
        $page = $request->page ?? 1;
        $brand = Brand::where([
            ['url', $brandSlug],
            ['class', 0]
        ])->first();

        // If viskozitet is not set, the filter is only one. example: /audi
        if ($viskoSlug === null) {
            // If the first filter does not match any brand, then it is a viskozitet. example: /15w40
            if (!$brand) {
                $viskozitet = $brandSlug;
            } else {
                $viskozitet = null;
            }
        } else if (is_numeric($viskoSlug)) {
            // If brand is integer, then it is the page param. example: /niken/stranitsa/2
            $page = intval($viskoSlug);
            $viskozitet = null;
        } else {
            // If viskozitet is set, then both brand and viskozitet filters are set. example: /audi/15w40
            $viskozitet = $viskoSlug;
        }

        if (session('find') != $category->id) {
            cleanFilters($category->id);
        }

        $listType = Cookie::get('types');

        $showOptions = [20, 40, 60];
        $show = (int) (Cookie::get('shows') ?? 20);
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
        if ($brand instanceof Brand) {
            $filterManufacturers = [$brand->id];
        } else {
            $filterManufacturers = $request->manufacturer ?? []; //$this->itemService->getFilterManufacturers();
        }
        $filterBrands = $request->brand ?? []; //$this->itemService->getFilterBrands();
        $filterModels = $request->model ?? []; //$this->itemService->getFilterModels();
        $filterYears = $request->years ?? []; //$this->itemService->getFilterYears();
        $filterRating = $request->reating ?? []; //$this->itemService->getFilterRating();
        //        $filterAdditional = $this->itemService->getFilterAdditional();

        // Get all categories ids in order to fetch the products when the category has children
        $categoryIds = $category->children->pluck('id')->toArray();
        $categoryIds[] = $category->id;

        $allItems = DB::table('items')
            ->selectRaw('manufacturer, id, coalesce(promo, price) as total')
            ->whereRaw('items.id in (select item from items_categories where category in (' . implode(',', $categoryIds) . '))')
            ->where('published', 1)
            ->whereIn('visibility', [0, 1])
            ->get(['manufacturer', 'id', 'total']);
        $allItemIds = $allItems->pluck('id')->toArray();

        $manufacturers = $this->itemService->getManufacturers($allItems);
        $brands = $this->itemService->getBrands($allItemIds);
        $models = $this->itemService->getModels($filterBrands);
        $years = $this->itemService->getYears($filterModels);
        $additionalFilters = $this->itemService->getAdditionalFilters($allItemIds);

        $filterAdditional = [];
        $filterAdditionalValues = [];
        foreach ($additionalFilters as $additionalFilter) {
            foreach ($additionalFilter as $filterValue) {


                if ($viskozitet) {
                    if ($filterValue->value != 'Вискозитет' && $request->has('f' . $filterValue->id) && $request->get('f' . $filterValue->id) != "[]") {
                        $filterAdditional[] = $filterValue->id;
                        if (array_key_exists($filterValue->value, $filterAdditionalValues)) {
                            $filterAdditionalValues[$filterValue->value][] = $filterValue->name;
                        } else {
                            $filterAdditionalValues[$filterValue->value] = [$filterValue->name];
                        }
                    }
                } else {
                    if ($request->has('f' . $filterValue->id) && $request->get('f' . $filterValue->id) != "[]") {
                        $filterAdditional[] = $filterValue->id;
                        if (array_key_exists($filterValue->value, $filterAdditionalValues)) {
                            $filterAdditionalValues[$filterValue->value][] = $filterValue->name;
                        } else {
                            $filterAdditionalValues[$filterValue->value] = [$filterValue->name];
                        }
                    }
                }
            }
        }

        if ($viskozitet) {
            $typeFilter = $additionalFilters['Вискозитет']->firstWhere('name', $viskozitet);
            $filterAdditional[] = $typeFilter->id;
            $filterAdditionalValues['Вискозитет'] = $viskozitet;
        }

        $allPages = $this->itemService->getAllPages($categoryIds, $filterManufacturers, $filterBrands, $filterModels, $filterYears, $filterAdditionalValues, $show);
        $pages = $this->paginationService->getPages($page, $allPages);

        $items = $this->itemService->getCategoryItems($categoryIds, $filterManufacturers, $filterBrands, $filterModels, $filterYears, $filterRating, $filterAdditionalValues, $offset, $show, $sort);

        $altCount = 1;

        $min = $allItems->min('total');
        $max = $allItems->max('total');
        $seoBrand = $brand ?? $viskozitet;
        $seo = $this->seoService->getBrandViskoFilterCategorySeo($category, $seoBrand, $page, url()->current(), $min, $max, $show);
        $h1 = $seo['h1'];
        $page_description = $seo['page_description'];

        $routeName = 'categories.show.brand-visko';
        if ($viskoSlug && $viskozitet) {
            $pageRouteName = $routeName;
        } else {
            $pageRouteName = 'categories.show.brand';
        }
        $routeParams = ['category' => $category->url];

        if ($brand) {
            $routeParams['brand_slug'] = $brand->url;
        } else {
            $routeParams['brand_slug'] = $viskozitet;
        }
        $viewBrand = $brand;
        if ($brand && $viskozitet) {
            $routeParams['viskozitet'] = $viskozitet;
        }

        return view('categories.show', compact("category", "items", "manufacturers", "brands", "years", "filterYears", "showOptions", "show", "filterManufacturers", "filterBrands", "models", "filterModels", "page", "pages", "allPages", "filterRating", "additionalFilters", "listType", "sortOptions", "sort", "filterAdditional", "altCount", "seo", "h1", "routeName", "routeParams", "viewBrand", "viskozitet", "pageRouteName", "page_description"));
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
    private function setSeo($data, $category)
    {
        $seo = Seo::where('type', 7)->where('value', $category->id)->first();
        if (!$seo) {
            $seo = new Seo;
            $seo->value = $category->id;
            $seo->type = 7;
        }
        $seo_keys = json_decode($data['seo_keys'], true);
        if ($seo_keys) {
            $valuesArray = array_column($seo_keys, 'value');
            $seo->seok = implode(', ', $valuesArray);
        }
        $seo->seot = $data['seo_title'];
        $seo->seod = $data['seo_description'];
        $seo->save();
    }
}
