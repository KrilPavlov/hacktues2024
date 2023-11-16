<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Brand;
use App\Models\Category;
use App\Models\Item;
use App\Http\Resources\Select\Item as ItemResource;
use App\Models\Status;
use App\Models\Type;
use App\Models\Warehouse;
use App\Services\Admin\ItemService;
use Illuminate\Http\Request;
use Yajra\DataTables\DataTables;
use App\Models\Seo;

class ProductController extends Controller
{
    /**
     * @var ItemService
     */
    private $itemService;

    public function __construct(ItemService $itemService)
    {
        $this->middleware('admin');
        $this->itemService = $itemService;
    }

    public function getDatatable(Request $request)
    {
        $items = Item::withoutGlobalScopes()->when($request->search, function ($query, $search) {
            return $query->where('name', 'like', '%' . $search . '%')->orWhere('code', 'like', '%' . $search . '%');
        })->when($request->category, function ($query, $category) {
            if ($category != 'all') {
                $categoryModel = Category::find($category);
                $categoryIds = $categoryModel->children->pluck('id')->toArray();
                $categoryIds[] = $categoryModel->id;

                return $query->whereRaw('items.id in (select item from items_categories where category in (' . implode(',', $categoryIds) . '))');
            }
            return $query;
        })->when($request->manufacturer, function ($query, $manufacturer) {
            if ($manufacturer != 'all') {
                return $query->where('manufacturer', $manufacturer);
            }

            return $query;
        })->when(filled($request->published), function ($query) use ($request) {
            if ($request->published != 'all') {
                return $query->where('published', $request->published);
            }

            return $query;
        });

        return DataTables::of($items)
            ->setRowId(function ($item) {
                return 'item-' . $item->id;
            })->editColumn('name', function (Item $item) {
                return $item->name;
            })->editColumn('promo', function (Item $item) {
                return $item->promo ? $item->getPromoPercent() . '%' : '0 %';
            })->editColumn('manufacturer', function (Item $item) {
                return $item->brand ? $item->brand->name : null;
            })->editColumn('price', function (Item $item) {
                $value = $item->price;
                $route = route('admin.products.update-price', $item->id);
                $class = 'price-input';

                return view('components.admin.datatables.input', compact("value", "route", "class"));
            })->addColumn('promo_price', function (Item $item) {
                $value = $item->promo;
                $route = route('admin.products.update-promo', $item->id);
                $class = 'promo-input';

                return view('components.admin.datatables.input', compact("value", "route", "class"));
            })->editColumn('quantity', function (Item $item) {
                $value = $item->quantity;
                $route = route('admin.products.update-quantity', $item->id);
                $class = 'quantity-input';

                return view('components.admin.datatables.input', compact("value", "route", "class"));
            })/*->addColumn('actions', function(Item $item) {
                $deleteRoute = route('admin.products.destroy', $item->url);
                $editRoute = route('admin.products.edit', $item->url);
                $rowId = 'item-'.$item->id;
                return view('components.admin.datatables.actions', compact("editRoute", "deleteRoute", "rowId"));
            })*/->toJson();
    }

    public function index()
    {
        $categories = Category::withoutGlobalScopes()->get();
        $manufacturers = Brand::all();

        return view('admin.items.index', compact("categories", "manufacturers"));
    }

    public function edit($item)
    {
        $seo = Seo::where('type' , 8)->where('value', 4)->first();
        $items = Item::all();
        $item = Item::withoutGlobalScopes()->find($item);
        $statuses = [
            1 => 'В наличност',
            2 => 'На изчерпване',
            3 => 'Временно изчерпан',
            4 => 'Изчерпан'
        ];
        $brands = Brand::all();
        $types = Type::all();
        $categories = Category::published()->get();
        $label = unserialize($item->label);
        dd($label);
        $warehouses = Warehouse::all();
        $item_warehouses = unserialize($item->warehouse);

        return view('admin.items.edit', compact("item", "statuses", "brands", "types", "categories", "label", "warehouses", "item_warehouses", "items", "seo"));
    }

    public function update(Request $request, $item)
    {
        dd($request->all());
        $item = Item::withoutGlobalScopes()->find($item);
        $this->itemService->update($request->all(), $item);
    }

    public function updatePrice(Request $request, $item)
    {
        $item = Item::withoutGLobalScopes()->find($item);
        $item->price = $request->price;
        $item->save();

        return response()->json(['success' => true, 'message' => 'Цената беше редактирана']);
    }

    public function updatePromo(Request $request, $item)
    {
        $item = Item::withoutGLobalScopes()->find($item);
        $item->promo = $request->promo;
        $item->save();

        return response()->json(['success' => true, 'message' => 'Цената беше редактирана']);
    }

    public function updateQuantity(Request $request, $item)
    {
        $item = Item::withoutGLobalScopes()->find($item);
        $item->quantity = $request->quantity;
        $item->save();

        return response()->json(['success' => true, 'message' => 'Количеството беше редактирано']);
    }

    public function getSelectData(Request $request)
    {
        if ($request->has('q') && $request->q) {
            $items = Item::select('id', 'name')->where('name', 'like', '%' . $request->q . '%')->get();
        } else {
            $items = Item::select('id', 'name')->get();
        }

        return ItemResource::collection($items);
    }
}
