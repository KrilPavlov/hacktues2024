<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Brand;
use App\Models\Category;
use App\Models\FreeDelivery;
use App\Models\Item;
use Carbon\Carbon;
use Yajra\DataTables\DataTables;
use Illuminate\Http\Request;

class FreeDeliveryController extends Controller
{
    public function index()
    {
        $free_cart_delivery = FreeDelivery::where('product_id', 0)->where('type', 0)->first();
        return view('admin.free_delivery.index', compact('free_cart_delivery'));
    }

    // Products

    public function productsIndex(Request $request)
    {
        return view('admin.free_delivery.products');
    }

    public function getProductsDatatable(Request $request)
    {
        // $free_deliveries = Item::join('free_deliveries', 'items.id', '=', 'free_deliveries.product_id')
        //     ->where('free_deliveries.type', 1)
        // ->select('items.*')
        $free_deliveries = FreeDelivery::where('type', 1)
            ->when($request->search_name, function ($query, $search) {
                return $query->where('name', 'like', '%' . $search . '%');
            })
            ->orderBy('id', 'desc')
            ->get();

        return DataTables::of($free_deliveries)
            ->setRowId(function ($free_delivery) {
                return 'item-' . $free_delivery->id;
            })->editColumn('name', function ($free_delivery) {
                $addItem = $free_delivery->product;
                $visibility = $addItem->getVisibilityName();
                $warehouses = unserialize($addItem->warehouse);

                $warehouse[0] = "Склад Д-град : ";
                $warehouse[1] = isset($warehouses["СКЛАД 1"]) ? $warehouses["СКЛАД 1"] : 0;

                $warehouse[2] = "Склад Пловдив : ";
                $warehouse[3] = isset($warehouses["СКЛАД ПЛОВДИВ"]) ? $warehouses["СКЛАД ПЛОВДИВ"] : 0;

                $warehouse[4] = "Склад София : ";
                $warehouse[5] = isset($warehouses["СКЛАД СОФИЯ - БАЛЧО НЕЙКОВ"]) ? $warehouses["СКЛАД СОФИЯ - БАЛЧО НЕЙКОВ"] : 0;

                $warehouse[6] = "Магазин Д-град: ";
                $warehouse[7] =  isset($warehouses["СКЛАД 10 МАГАЗИН"]) ? $warehouses["СКЛАД 10 МАГАЗИН"] : 0;
                return view('components.admin.datatables.items_list_to_add', compact('addItem', 'visibility', 'warehouse'));
            })->editColumn('category', function ($free_delivery) {
                return $free_delivery->product->getCategoryNames();
            })->editColumn('manufacturer', function ($free_delivery) {
                return $free_delivery->product->brand ? $free_delivery->product->brand->name : null;
            })->addColumn('from', function ($free_delivery) {

                return $free_delivery->from ?? ' -- ';
            })->editColumn('to', function ($free_delivery) {
                return $free_delivery->to ?? '--';
            })->addColumn('actions', function ($free_delivery) {
                $rowId = $free_delivery->id;
                $deleteRoute = route('admin.free-delivery.remove', $free_delivery);
                return view('components.admin.datatables.actions', compact("deleteRoute", "rowId"));
            })->rawColumns(['actions'])->toJson();
    }

    public function productSearch(Request $request)
    {
        $products = Item::whereDoesntHave('freeDelivery')
            ->where('name', 'like', '%' . $request->search . '%')
            ->orWhere('code', 'like', '%' . $request->search . '%')
            ->take(5)->get();

        $products = $products->map(function ($product) {
            return [
                'id' => $product->id,
                'image_url' => $product->getImagePath(),
                'name' => $product->name,
                'code' => $product->code
            ];
        });

        return response()->json(['success' => true, 'products' => $products]);
    }
    public function productAdd(Request $request)
    {
        if ($request->product_id) {
            if (FreeDelivery::where('type', 1)->where('product_id', $request->product_id)->exists()) {
                return response()->json(['success' => false, 'message' => 'Продуктът вече е добавен.']);
            }
            $free_delivery = new FreeDelivery;
            $free_delivery->product_id = $request->product_id;
            $free_delivery->type = 1;
            $free_delivery->save();
            return response()->json(['success' => true, 'message' => 'Продуктът беше добавен успешно!']);
        }
        return response()->json(['success' => false, 'message' => 'Възникна грешка при добавяне на продукта']);
    }

    public function destroy(FreeDelivery $free_delivery)
    {
        if ($free_delivery) {
            $free_delivery->delete();
            return response()->json(['success' => true, 'msgTitle' => 'Изпълнено', 'message' => 'Успешно премахнахте безплатната доставка.']);
        }
        return response()->json(['success' => true, 'message' => 'Възникна грешка.']);
    }

    // Categories
    public function categoriesIndex(Request $request)
    {
        return view('admin.free_delivery.categories');
    }

    public function getCategoriesDatatable(Request $request)
    {
        $free_deliveries = FreeDelivery::where('type', 2)
            ->when($request->search_name, function ($query, $search) {
                return $query->where('name', 'like', '%' . $search . '%');
            })
            ->orderBy('id', 'desc')
            ->get();

        return DataTables::of($free_deliveries)
            ->setRowId(function ($free_delivery) {
                return 'category-' . $free_delivery->id;
            })->editColumn('name', function ($free_delivery) {
                $category = $free_delivery->category;
                return $category->name;
            })->editColumn('parent_category', function ($free_delivery) {
                return $free_delivery->category->parent ? $free_delivery->category->parent->name : '--';
            })->addColumn('from', function ($free_delivery) {
                return $free_delivery->from ?? ' -- ';
            })->editColumn('to', function ($free_delivery) {
                return $free_delivery->to ?? '--';
            })->addColumn('actions', function ($free_delivery) {
                $rowId = $free_delivery->id;
                $deleteRoute = route('admin.free-delivery.remove', $free_delivery);
                return view('components.admin.datatables.actions', compact("deleteRoute", "rowId"));
            })->rawColumns(['actions'])->toJson();
    }

    public function categorySearch(Request $request)
    {
        $categories = Category::whereDoesntHave('freeDelivery')
            ->where('name', 'like', '%' . $request->search . '%')
            ->take(5)->get();

        $categories = $categories->map(function ($product) {
            return [
                'id' => $product->id,
                'parent' => $product->parent ? $product->parent->name : '--',
                'name' => $product->name,
            ];
        });

        return response()->json(['success' => true, 'products' => $categories]);
    }

    public function categoryAdd(Request $request)
    {
        if ($request->product_id) {
            if (FreeDelivery::where('type', 2)->where('product_id', $request->product_id)->exists()) {
                return response()->json(['success' => false, 'message' => 'Категорията вече е добавена.']);
            }
            $free_delivery = new FreeDelivery;
            $free_delivery->product_id = $request->product_id;
            $free_delivery->type = 2;
            $free_delivery->save();
            return response()->json(['success' => true, 'message' => 'Категорията беше добавена успешно!']);
        }
        return response()->json(['success' => false, 'message' => 'Възникна грешка при добавяне на категория.']);
    }

    // Manufacturer
    public function manufacturerIndex()
    {
        return view('admin.free_delivery.manufacturers');
    }
    public function getManufacturersDatatable(Request $request)
    {
        $free_deliveries = FreeDelivery::where('type', 3)
            ->when($request->search_name, function ($query, $search) {
                return $query->where('name', 'like', '%' . $search . '%');
            })
            ->orderBy('id', 'desc')
            ->get();

        return DataTables::of($free_deliveries)
            ->setRowId(function ($free_delivery) {
                return 'category-' . $free_delivery->id;
            })->editColumn('name', function ($free_delivery) {
                $manufaturer = $free_delivery->manufaturer;
                return $manufaturer->name;
            })->addColumn('from', function ($free_delivery) {
                return $free_delivery->from ?? ' -- ';
            })->editColumn('to', function ($free_delivery) {
                return $free_delivery->to ?? '--';
            })->addColumn('actions', function ($free_delivery) {
                $rowId = $free_delivery->id;
                $deleteRoute = route('admin.free-delivery.remove', $free_delivery);
                return view('components.admin.datatables.actions', compact("deleteRoute", "rowId"));
            })->rawColumns(['actions'])->toJson();
    }
    public function manufacturerSearch(Request $request)
    {
        $categories = Brand::whereDoesntHave('freeDelivery')
            ->where('name', 'like', '%' . $request->search . '%')
            ->take(5)->get();

        $categories = $categories->map(function ($product) {
            return [
                'id' => $product->id,
                'name' => $product->name,
            ];
        });

        return response()->json(['success' => true, 'products' => $categories]);
    }

    public function manufacturerAdd(Request $request)
    {
        if ($request->product_id) {
            if (FreeDelivery::where('type', 3)->where('product_id', $request->product_id)->exists()) {
                return response()->json(['success' => false, 'message' => 'Производителят вече е добавен.']);
            }
            $free_delivery = new FreeDelivery;
            $free_delivery->product_id = $request->product_id;
            $free_delivery->type = 3;
            $free_delivery->save();
            return response()->json(['success' => true, 'message' => 'Производителят беше добавен успешно!']);
        }
        return response()->json(['success' => false, 'message' => 'Възникна грешка при добавяне на производителя.']);
    }

    // Cart value

    public function cartValueIndex()
    {
        return view('admin.free_delivery.cart-value');
    }

    public function cartValueStore(Request $request)
    {
        $delivery = FreeDelivery::updateOrCreate(
            ['product_id' => 0, 'type' => 0],
            [
                'from' => $request->fdate ? $request->fdate : null,
                'to' => $request->tdate ? $request->tdate : null,
                'value' => $request->cartValue
            ]
        );
        return redirect()->back()->with('success', 'Промените бяха запазени.');
    }
}
