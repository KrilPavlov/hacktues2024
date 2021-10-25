<?php

namespace App\Http\Controllers;

use App\Models\Brand;
use App\Models\BrandModel;
use App\Models\BrandModelYear;
use App\Models\Item;
use App\Services\PaginationService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cookie;

class CompatabilityController extends Controller
{
    /**
     * The pagination service layer.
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
            ['class', 1]
        ])->orderBy('name')->get();

        return view('brands.index', compact("brands"));
    }

    public function brand(Brand $brand, $page = 1)
    {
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

        $itemsOnPages = Item::join('items_compatibles', 'items_compatibles.item', '=', 'items.id')
            ->select('items.*', 'items_compatibles.brand')
            ->where('items_compatibles.brand', $brand->id)
            ->groupBy('items.id')
            ->get()
            ->count();
        $allPages = ceil($itemsOnPages / $show);

        $pages = $this->paginationService->getPages($page, $allPages);

        $items = Item::join('items_compatibles', 'items_compatibles.item', '=', 'items.id')
        ->select('items.*', 'items_compatibles.brand')
        ->where('items_compatibles.brand', $brand->id)
        ->groupBy('items.id')
        ->offset($offset)
        ->limit($show)
        ->customOrder($sort)
        ->get();

        $altCount = 1;

        return view('brands.models', compact("brand", "items", "page", "pages", "allPages", "itemsOnPages", "sortOptions", "showOptions", "show", "sort", "listType", "altCount"));
    }

    public function brandModel(Brand $brand, BrandModel $brandModel, $page = 1)
    {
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

        $itemsOnPages = Item::join('items_compatibles', 'items_compatibles.item', '=', 'items.id')
            ->where('items_compatibles.model', $brandModel->id)
            ->groupBy('items.id')
            ->count();
        $allPages = ceil($itemsOnPages / $show);

        $pages = $this->paginationService->getPages($page, $allPages);

        $items = Item::join('items_compatibles', 'items_compatibles.item', '=', 'items.id')
        ->select('items.*', 'items_compatibles.model', 'items_compatibles.year')
        ->where('items_compatibles.model', $brandModel->id)
        ->groupBy('items.id')
        ->offset($offset)
        ->limit($show)
        ->customOrder($sort)
        ->get();

        $altCount = 1;

        $brandModelYear = null;

        return view('brands.years', compact("brand", "brandModel", "items", "brandModelYear", "page", "pages", "allPages", "sortOptions", "sort", "showOptions", "show", "listType", "altCount"));
    }

    public function year(Brand $brand, BrandModel $brandModel, BrandModelYear $brandModelYear, $page = 1)
    {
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

        $itemsOnPages = Item::join('items_compatibles', 'items_compatibles.item', '=', 'items.id')
            ->select('items.*', 'items_compatibles.model', 'items_compatibles.year')
            ->where('items_compatibles.year', $brandModelYear->id)
            ->groupBy('items.id')
            ->count();
        $allPages = ceil($itemsOnPages / $show);

        $pages = $this->paginationService->getPages($page, $allPages);

        $items = Item::join('items_compatibles', 'items_compatibles.item', '=', 'items.id')
        ->select('items.*', 'items_compatibles.model', 'items_compatibles.year')
        ->where('items_compatibles.year', $brandModelYear->id)
        ->groupBy('items.id')
        ->offset($offset)
        ->limit($show)
        ->customOrder($sort)
        ->get();

        $altCount = 1;

        return view('brands.years', compact("brand", "page", "pages", "allPages", "sortOptions", "sort", "showOptions", "show", "listType", "brandModel", "brandModelYear", "items", "altCount"));
    }
}
