<?php

namespace App\Http\Controllers\Data;

use App\Http\Controllers\Controller;
use App\Http\Resources\Select\BrandModelResource;
use App\Http\Resources\Select\BrandModelYearResource;
use App\Http\Resources\Select\BrandResource;
use App\Models\Brand;
use App\Models\BrandModel;
use App\Models\BrandModelYear;
use App\Models\Item;
use App\Services\PaginationService;
use App\Services\SeoService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cookie;

class BrandController extends Controller
{
    /**
     * The item model service layer.
     *
     * @var App\Services\PaginationService
     *
     */
    protected $paginationService;

    /**
     * The item model service layer.
     *
     * @var App\Services\SeoService
     *
     */
    protected $seoService;

    public function __construct(PaginationService $paginationService, SeoService $seoService)
    {
        $this->paginationService = $paginationService;
        $this->seoService = $seoService;
    }

    public function index()
    {
        $brands = Brand::where([
            ['class', 0]
        ])->orderBy('name')->get();

        return view('manufacturers.index', compact("brands"));
    }

    public function show(Request $request, Brand $brand, $page = 1)
    {
        $page = $request->page ?? 1;
        $listType = Cookie::get('types');

        $showOptions = [20, 40, 60];
        $show = Cookie::get('shows') ?? 20;
        $offset = ($page - 1) * $show;

        $sortOptions = [
            1 => 'А-Я възходящо',
            2 => 'Я-А низходящо',
            3 => 'Цена възходящо',
            4 => 'Цена низходящо',
            5 => 'Нови продукти',
            6 => 'Намалени продукти'
        ];

        $sort = Cookie::get('order') ?? 0;

        $allItems = Item::published()
            ->where('manufacturer', $brand->id)
            ->count();

        $allPages = ceil($allItems / $show);
        $pages = $this->paginationService->getPages($page, $allPages);

        $items = Item::published()
            ->select('items.*')
            ->where('manufacturer', $brand->id)
            ->offset($offset)
            ->limit($show)
            ->customOrder($sort)
            ->get();

        $altCount = 1;

        $seo = $this->seoService->manufacturerSeo($brand);

        return view('manufacturers.show', compact("brand", "pages", "allPages", "page", "items", "altCount", "showOptions", "show", "listType", "sort", "sortOptions", "seo"));
    }

    public function  getBrands()
    {
        return Brand::where([
            ['type', 1],
            ['class', 1]
        ])->orderBy('name')->get();
    }

    public function getModels(Brand $brand)
    {
        return $brand->models;
    }

    public function getYears(BrandModel $brandModel)
    {
        return $brandModel->years;
    }

    public function getSelectBrands(Request $request)
    {
        $brands = Brand::where([
            ['type', 1],
            ['class', 1]
        ])->where('name', 'LIKE', "%$request->term%")
            ->orderBy('name')->get();

        return BrandResource::collection($brands);
    }

    public function getSelectModels(Request $request)
    {
        $brands = $request->brands;

        $models = BrandModel::whereIn('brand', $brands)
        ->where('name', 'LIKE', "%$request->search%")
        ->orderBy('name')->get();

        return BrandModelResource::collection($models);
    }

    public function getSelectModelYears(Request $request)
    {
        $models = $request->models;

        $years = BrandModelYear::whereIn('model', $models)
        ->where('year', 'LIKE', "%$request->search%")
        ->orderBy('year')->get();

        return BrandModelYearResource::collection($years);
    }
}
