<?php

namespace App\Http\Controllers\Data;

use App\Http\Controllers\Controller;
use App\Models\Brand;
use App\Models\BrandModel;
use App\Models\Item;
use App\Services\PaginationService;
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

    public function __construct(PaginationService $paginationService)
    {
        $this->paginationService = $paginationService;
    }

    public function index()
    {
        $brands = Brand::where([
            ['type', 1],
            ['class', 0]
        ])->orderBy('name')->get();

        return view('manufacturers.index', compact("brands"));
    }

    public function show(Brand $brand, $page = 1)
    {
        $listType = Cookie::get('types');

        $showOptions = [20, 40, 60];
        $show = Cookie::get('shows') ?? 20;
        $offset = ($page - 1) * $show;

        $allItems = Item::published()
            ->where('manufacturer', $brand->id)
            ->count();

        $allPages = ceil($allItems / $show);
        $pages = $this->paginationService->getPages($page, $allPages);

        $items = Item::published()
            ->where('manufacturer', $brand->id)
            ->orderBy('status')
            ->orderBy('sort')
            ->offset($offset)
            ->limit($show)
            ->get();

        $altCount = 1;

        return view('manufacturers.show', compact("brand", "pages", "allPages", "page", "items", "altCount", "showOptions", "show", "listType"));
    }

    public function getBrands()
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
}
