<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\ProductStore;
use App\Http\Requests\StoreItemRequest;
use App\Http\Requests\UpdateItemRequest;
use App\Models\Brand;
use App\Models\BrandModelYear;
use App\Models\Category;
use App\Models\Item;
use App\Http\Resources\Select\Item as ItemResource;
use App\Models\BrandModel;
use App\Models\ItemCompatible;
use App\Models\ItemMedia;
use App\Models\ItemMediaB2b;
use App\Models\ItemRelated;
use App\Models\ItemType;
use App\Models\ItemVariationType;
use App\Models\Status;
use App\Models\Type;
use App\Models\Warehouse;
use App\Services\Admin\EmagService;
use App\Services\Admin\ItemService;
use Illuminate\Http\Request;
use Yajra\DataTables\DataTables;
use App\Models\Seo;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Validator;
use App\Traits\Image;
use Carbon\Carbon;

class ProductController extends Controller
{
    use Image;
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
        // Ограничаване на паметта: при "All" (-1) или > 500 принудително макс. 500 реда
        $length = (int) $request->input('length', 10);
        if ($length === -1 || $length > 500) {
            $request->merge(['length' => 500]);
        }

        $items = Item::withoutGlobalScopes()
            ->select([
                'id', 'name', 'code', 'url', 'promo', 'price', 'quantity',
                'manufacturer', 'visibility', 'warehouse', 'fdate', 'tdate', 'synced_at',
            ])
            ->with('brand')
            ->when(
                $request->search,
                fn($query, $search) =>
                $query->where(function ($q) use ($search) {
                    $q->where('name', 'like', "%{$search}%")
                        ->orWhere('code', 'like', "%{$search}%");
                })
            )
            ->when($request->category && $request->category !== 'all', function ($query) use ($request) {
                $category = Category::withoutGlobalScopes()->findOrFail($request->category);
                $categoryIds = $category->children->pluck('id')->push($category->id)->toArray();

                return $query->whereIn('id', function ($q) use ($categoryIds) {
                    $q->select('item')
                        ->from('items_categories')
                        ->whereIn('category', $categoryIds);
                });
            })
            ->when(
                $request->manufacturer && $request->manufacturer !== 'all',
                fn($query) =>
                $query->where('manufacturer', $request->manufacturer)
            )
            ->when(
                $request->has('published') && $request->published !== 'all',
                fn($query) =>
                $query->where('published', intval($request->published))
            )
            ->when(
                $request->has('visibility') && $request->visibility !== 'all',
                fn($query) =>
                $query->where('visibility', $request->visibility)
            )
            ->when(
                $request->weight === '0',
                fn($query) =>
                $query->where(function ($q) {
                    $q->where('delivery', 0)
                        ->orWhereNull('delivery');
                })
            )
            ->when(
                $request->weight === '1',
                fn($query) =>
                $query->whereNotNull('delivery')
                    ->where('delivery', '!=', 0)
            )
            ->when(
                $request->outofstock === 'true',
                fn($query) =>
                $query->where('quantity', 0)
            )
            ->when(
                $request->blackFriday === 'true',
                fn($query) =>
                $query->where('is_in_black_friday', 1)
            )
            ->when(
                $request->wrongUrl === 'true',
                fn($query) =>
                $query->whereRaw('url NOT REGEXP "^pr-"')
            )
            ->orderByDesc('id');

        return DataTables::of($items)
            ->setRowId(function ($item) {
                return 'item-' . $item->id;
            })->editColumn('name', function (Item $item) {
                $addItem = $item;
                $visibility = $item->getVisibilityName();
                $warehouses = unserialize($item->warehouse);

                $warehouse[0] = "Склад Д-град : ";
                $warehouse[1] = isset($warehouses["СКЛАД 1"]) ? $warehouses["СКЛАД 1"] : 0;

                $warehouse[2] = "Склад Пловдив : ";
                $warehouse[3] = isset($warehouses["СКЛАД ПЛОВДИВ"]) ? $warehouses["СКЛАД ПЛОВДИВ"] : 0;

                $warehouse[4] = "Склад София : ";
                $warehouse[5] = isset($warehouses["СКЛАД СОФИЯ - БАЛЧО НЕЙКОВ"]) ? $warehouses["СКЛАД СОФИЯ - БАЛЧО НЕЙКОВ"] : 0;

                $warehouse[6] = "Магазин Д-град: ";
                $warehouse[7] =  isset($warehouses["СКЛАД 10 МАГАЗИН"]) ? $warehouses["СКЛАД 10 МАГАЗИН"] : 0;

                return view('components.admin.datatables.items_list_to_add', compact('addItem', 'visibility', 'warehouse'));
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
            })->addColumn('actions', function (Item $item) {
                $deleteRoute = route('admin.products.destroy', $item);
                $editRoute = route('admin.products.edit', $item);
                $rowId = 'item-' . $item->id;
                return view('components.admin.datatables.actions', compact("editRoute", "deleteRoute", "rowId"));
            })->rawColumns(['actions'])->toJson();
    }

    public function index()
    {
        $wrongUrl = $this->cntWrongURL();
        $categories = Category::withoutGlobalScopes()->orderBy('id', 'desc')->get();
        $manufacturers = Brand::orderBy('id', 'desc')->get();
        return view('admin.items.index', compact("categories", "manufacturers", "wrongUrl"));
    }

    public function create()
    {
        $this->deleteStorageImages("dropzone_images");
        $categories = Category::withoutGlobalScopes()->get();
        $manufacturers = Brand::all();
        $items = Item::all();
        $colors_options = ItemVariationType::where('type', 'color')->get();
        $sizes_options = ItemVariationType::where('type', 'size')->get();
        $statuses = [
            1 => 'В наличност',
            2 => 'На изчерпване',
            3 => 'Временно изчерпан',
            4 => 'Изчерпан'
        ];
        $types = Type::all();
        $brands = Brand::all();
        $categories = Category::published()->get();
        $warehouses = Warehouse::all();
        $dropzone_images_folder = time() . Str::random(5);
        return view('admin.items.create', compact('categories', 'manufacturers', 'items', 'statuses', 'types', 'categories', 'warehouses', 'brands', 'colors_options', 'sizes_options', 'dropzone_images_folder'));
    }

    public function edit(Item $product)
    {
        $compatibles = ItemCompatible::where('item', $product->id)->get();
        $compatible_brands = [];
        $compatible_models = [];
        $compatible_years = [];
        if ($compatibles->count() > 0) {
            $compatible_brands = $product->brandCompatibles->unique('id');
            $compatible_models = $product->modelCompatibles->unique('id');
            $compatible_years = $product->yearCompatibles->unique('id');
        }

        if ($product)
            $this->deleteStorageImages("dropzone_images");
        $item = $product;
        $seo = Seo::where('type', 8)->where('value', $item->id)->first();
        if (!$seo) {
            $seo = new Seo;
            $seo->value = $item->id;
            $seo->type = 8;
            $seo->save();
        }
        $items = Item::withoutGlobalScopes();
        $statuses = [
            1 => 'В наличност',
            2 => 'На изчерпване',
            3 => 'Временно изчерпан',
            4 => 'Изчерпан'
        ];
        $brands = Brand::all();
        $types = Type::all();
        $categories = Category::published()->get();
        $item_categories_id = $item->categories->pluck('id')->toArray();
        $item_related_is = ItemRelated::where('item', $item->id)->pluck('product')->toArray();
        $item_related = Item::withoutGlobalScopes()->whereIn('id', $item_related_is)->get();
        $label = unserialize($item->label);
        $warehouses = Warehouse::all();
        $item_warehouses = unserialize($item->warehouse);
        $item_colors = ItemType::where('item', $product->id)->where('class', 1)->get();
        $item_sizes = ItemType::where('item', $product->id)->where('class', 2)->where('value', 'Размер')->get();
        $item_variations = ItemType::where('item', $product->id)->where('class', 2)->where(function ($q) {
            $q->where('value', '!=', 'Размер');
        })->get();
        $media = $product->media->sortBy('sort');

        $dropzone_images_folder = time() . Str::random(5);

        return view('admin.items.edit', compact("item", "statuses", "brands", "types", "categories", "item_categories_id", "item_related", "label", "warehouses", "item_warehouses", "items", "seo", "item_colors", "item_sizes", "item_variations", "media", "compatible_brands", "compatible_models", "compatible_years", "dropzone_images_folder"));
    }

    public function store(StoreItemRequest $request)
    {
        $item = new Item;
        $emag_sync = $this->itemService->store($request->all(), $item);
        $this->storeProductImages($item, $request->dropzone_images_folder);
        $this->storeProductB2bImages($item, $request->dropzone_images_folder);
        if (isset($emag_sync['isError']) && $emag_sync['isError'] == true) {
            return redirect()->back()->with('error', 'EMAG error: ' . $emag_sync['messages'][0]);
        }
        return redirect()->route('admin.products.index')->with('success',  'Продуктът беше успешно създаден.');
    }

    public function destroy(Item $product)
    {
        if ($product) {
            ItemCompatible::where('item', $product->id)->delete();
            $seo = Seo::where('type', 8)->where('value', $product->id)->delete();
            if ($product->categories()->exists()) {
                $product->categories()->detach();
            }
            ItemRelated::where('item', $product->id)->delete();

            $item_media = $product->media;
            if ($item_media) {
                foreach ($item_media as $image) {
                    $this->deleteMedia($image);
                }
            }
            $item_b2b_media = $product->mediaB2b;
            if ($item_b2b_media) {
                foreach ($item_b2b_media as $image) {
                    $this->deleteMediaB2b($image);
                }
            }
            if ($product->emag) {
                $emag = new EmagService();
                $emag->makeInactive($product);
            }
            $product->delete();
            return response()->json(['success' => true, 'message' => 'Успешно изтри продукта.']);
        }
        return response()->json(['success' => false, 'message' => 'Неуспешна операция.']);
    }

    public function update(UpdateItemRequest $request, Item $product)
    {
        $this->storeProductImages($product, $request->dropzone_images_folder);
        $this->storeProductB2bImages($product, $request->dropzone_images_folder);
        $emag_sync = $this->itemService->update($request->all(), $product);
        if (isset($emag_sync['isError']) && $emag_sync['isError'] == true) {
            return redirect()->back()->with('error', 'EMAG error: ' . $emag_sync['messages'][0]);
        } else if (isset($request->save_and_close)) {
            return redirect()->route('admin.products.index')->with('success',  'Промените бяха запазени.');
        }
        return redirect()->route('admin.products.edit', $product->{$product->getRouteKeyName()})->with('success',  'Промените бяха запазени.');
    }

    public function clone(Item $product)
    {
        $this->itemService->clone($product);
        if ($this->itemService) {
            return redirect()->route('admin.products.index')->with('success', 'Продуктът беше клониран.');
        }
        return redirect()->route('admin.products.index')->with('error', 'Възникна грешка.');
    }

    public function updatePrice(Request $request, $item)
    {
        if (!$request->price) {
            return response()->json(['success' => false, 'message' => 'Не може да зададете празна стойност като цена!']);
        }
        $item = Item::withoutGLobalScopes()->find($item);
        $item->price = $request->price;
        if ($item->emag) {
            $emag = new EmagService();
            try {
                $response = $emag->updateProductPrice($item);
                if (isset($response) && $response['isError'] == true) {
                    return response()->json(['success' => false, 'message' => $response['messages'][0]]);
                }
            } catch (\Exception $e) {
                $item->emag = 0;
            }
        }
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
        if (!ItemType::where('item', $item->id)->where('is_filter_only', 0)->get()->isEmpty()) {
            return response()->json(['success' => false, 'message' => 'Продуктът съдържа няколко разновидности. Моля редактирайте ги поотделно.']);
        }
        if ($item->emag) {
            $emag = new EmagService();

            try {
                $response = $emag->updateStock($item);
                if (isset($response) && $response['isError'] == true) {
                    return response()->json(['success' => false, 'message' => $response['messages'][0]]);
                }
            } catch (\Exception $e) {
                $item->emag = 0;
            }
        }

        $item->save();
        $item->setQuantityStatus();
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

    public function getUrl(Request $request)
    {
        if ($request->title) {
            return response()->json(['slug' => 'pr-' . Str::slug($request->title)]);
        }
    }

    public function generateSeoDescription(Request $request)
    {
        if (isset($request->description)) {
            return response()->json(['seod' => substr(strip_tags($request->description), 0, 150) . '...']);
        }
    }

    public function storeColor(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'color_name' => 'required|string|unique:item_variation_types,name',
            'color_color' => 'required|unique:item_variation_types,value|regex:/^#[a-fA-F0-9]{6}$/',
        ], [
            'color_name.required' => 'Полето за име цвят е празно.',
            'color_name.unique' => 'Вече има създаден такъв цвят.',
            'color_color.unique' => 'Вече има създаден такъв цвят.',
            'color_color.required' => 'Не сте посочили цвят.',
            'color_color.regex' => 'Форматът на цвета не е правилен.'
        ]);

        if ($validator->fails()) {
            $errors = $validator->errors();

            if ($errors->has('color_name')) {
                $errorMsg = $errors->first('color_name');
            } elseif ($errors->has('color_color')) {
                $errorMsg = $errors->first('color_color');
            } else {
                $errorMsg = 'Грешка при валидацията на формата.';
            }

            return response()->json(['error' => $errorMsg], 422);
        }
        $color = new ItemVariationType;
        $color->name = $request->input('color_name');
        $color->value = $request->input('color_color');
        $color->type = 'color';
        $color->save();

        return response()->json(['success' => true]);
    }

    public function getProducts(Request $request)
    {
        $searchTerm = $request->input('q');
        $products = Item::withoutGlobalScopes()->when($searchTerm, function ($query, $searchTerm) {
            return $query->where('name', 'like', "%$searchTerm%");
        })
            ->orderByDesc('id')
            ->limit(10)
            ->get();
        return response()->json($products);
    }

    public function getBrands(Request $request)
    {
        $searchTerm = $request->input('q');
        $brands = Brand::where([
            ['type', 1],
            ['class', 1]
        ])->when($searchTerm, function ($query, $searchTerm) {
            return $query->where('name', 'like', "%$searchTerm%");
        })
            ->orderBy('name')
            ->get();

        $processedBrands = $brands->map(function ($brand) {

            return [
                'id' => $brand->id,
                'name' => $brand->name,
            ];
        });
        return response()->json($processedBrands);
    }

    public function getModels(Request $request)
    {
        $searchTerm = $request->input('q');
        $processedModels = null;

        if (isset($request->brands) && is_array($request->brands)) {
            $models = BrandModel::withoutGlobalScopes()->when($searchTerm, function ($query, $searchTerm) {
                return $query->where('name', 'like', "%$searchTerm%");
            })->whereIn('brand', $request->brands)
                ->orderByDesc('id')
                ->limit(10)
                ->get();
            $processedModels = $models->map(function ($model) {

                return [
                    'id' => $model->id,
                    'name' => $model->getBrand()->name . ' -> ' . $model->name,
                ];
            });
        } else {
            $models = BrandModel::withoutGlobalScopes()->when($searchTerm, function ($query, $searchTerm) {
                return $query->where('name', 'like', "%$searchTerm%");
            })->where('brand', $request->brands)
                ->orderByDesc('id')
                ->limit(10)
                ->get();
            $processedModels = $models->map(function ($model) {

                return [
                    'id' => $model->id,
                    'name' => $model->getBrand()->name . ' -> ' . $model->name,
                ];
            });
            return response()->json($processedModels);
        }
    }
    public function getYears(Request $request)
    {
        $searchTerm = $request->input('q');
        $years = BrandModelYear::withoutGlobalScopes()->when($searchTerm, function ($query, $searchTerm) {
            return $query->where('name', 'like', "%$searchTerm%");
        })->whereIn('model', $request->models)
            ->orderByDesc('id')
            ->limit(10)
            ->get();
        $processedModels = $years->map(function ($year) {

            return [
                'id' => $year->id,
                'name' => $year->getModel()->name . ' -> ' . $year->year,
            ];
        });
        return response()->json($processedModels);
    }

    public function deleteMedia(ItemMedia $image)
    {
        if ($image->count() != 0) {
            if (ItemMedia::where('image', $image->image)->count() < 2) {
                $image->deleteImage();
            }
            $image->delete();
            return response()->json(['success' => true]);
        }
    }
    public function deleteMediaB2b(ItemMediaB2b $image)
    {
        if ($image->count() != 0) {
            if (ItemMediaB2b::where('image', $image->image)->count() < 2) {
                $image->deleteImage();
            }
            $image->delete();
            return response()->json(['success' => true]);
        }
    }

    public function deletevariations($variation)
    {
        $variation = ItemType::findOrFail($variation);
        $item_id = null;
        if ($variation) {
            $item_id = $variation->item;
            $variation->delete();
            $item = Item::withoutGlobalScopes()->find($item_id);
            if ($item) {
                $item->quantity = ItemType::where('item', $item->id)->sum('quantity');
                $item->save();
                $item->setQuantityStatus();
            }
            return response()->json(['success' => true]);
        }
        return response()->json(['success' => false]);
    }
    public function setMediaSort(Request $request, $image)
    {
        $image = ItemMedia::findOrFail(intval($image));
        $image->sort = $request->sort;
        $image->save();
        return response()->json(['success' => true]);
    }

    public function setB2bMediaSort(Request $request, $image)
    {
        $image = ItemMediaB2b::findOrFail(intval($image));
        $image->sort = $request->sort;
        $image->save();
        return response()->json(['success' => true]);
    }

    public function setMediaAlt(Request $request, $image)
    {
        $image = ItemMedia::findOrFail(intval($image));
        $image->alt = $request->alt;
        $image->save();
        return response()->json(['success' => true]);
    }
    public function setB2bMediaAlt(Request $request, $image)
    {
        $image = ItemMediaB2b::findOrFail(intval($image));
        $image->alt = $request->alt;
        $image->save();
        return response()->json(['success' => true]);
    }

    public function getProductVariations(Item $item)
    {
        if ($item) {
            $colors = ItemType::where('item', $item->id)->where('class', 1)->where('quantity', '>', 0)->get();
            $result = $colors->map(function ($type) {
                return [
                    'id' => $type->id,
                    'text' => $type->name,
                    'quantity' => $type->quantity,
                ];
            });
            return response()->json($result);
        }
    }

    public function getProductSizes(Item $item)
    {
        if ($item) {
            $sizes = ItemType::where('item', $item->id)
                ->where('class', 2)
                ->where('value', 'Размер')
                ->where('quantity', '>', 0)
                ->get();

            $result = $sizes->map(function ($size) {
                return [
                    'id' => $size->id,
                    'text' => $size->name,
                    'quantity' => $size->quantity,
                ];
            });
            return response()->json($result);
        }
    }
    public function getProductCustoms(Item $item)
    {
        if ($item) {
            $variants = ItemType::where('item', $item->id)
                ->where('class', 2)
                ->where('value', '!=', 'Размер')
                ->where('quantity', '>', 0)
                ->get();

            $result = $variants->map(function ($variant) {
                return [
                    'id' => $variant->id,
                    'text' => $variant->name,
                    'quantity' => $variant->quantity,
                    'value' => $variant->value
                ];
            });
            return response()->json($result);
        }
    }

    public function setNote(Request $request, $item_id = null)
    {
        $item = Item::find($item_id);
        if ($item) {
            $item->admin_note = $request->admin_note;
            $item->save();
            return response()->json(['success' => true, 'message' => 'Бележката беше вписана.']);
        }
        return redirect()->back()->with('error', 'Неуспешно вписване на бележка.');
    }

    public function markAsNew(Request $request, Item $item)
    {
        // $category = Category::where('url', 'novi-predlozheniya')->first();
        if ($item) {
            $new = Carbon::now()->addMonth()->timestamp;

            if ($request->is_b2b == 1) {
                $item->up = $new;
            } else {
                $item->new = $new;
            }
            // if ($category && !$item->categories->contains($category)) {
            //     $item->categories()->attach($category->id);
            // }
            $item->save();
            return response()->json(['success' => true, 'message' => "Успешно маркирахте продукта като нов", "link" => route('admin.products.index')]);
        }
    }
    public function unmarkAsNew(Request $request, Item $item)
    {
        // $category = Category::where('url', 'novi-predlozheniya')->first();
        if ($item) {
            if ($request->is_b2b == 1) {
                $item->up = null;
            } else {
                $item->new = null;
            }
            // if ($category && $item->categories->contains($category)) {
            //     $item->categories()->detach($category->id);
            // }
            $item->save();
            return response()->json(['success' => true, 'message' => "Успешно отмаркирахте продукта като нов", "link" => route('admin.products.index')]);
        }
    }

    public function productsSorting()
    {
        $categories = Category::whereHas('items')->get();
        return view('admin.items.sort', compact('categories'));
    }

    public function getCategoriesProducts($id)
    {
        $data = [];
        $category = Category::find($id);
        $products = $category->items;
        foreach ($products as $product) {
            $data[] = ['product_name' => $product->name, 'product_id' => $product->id];
        }
        return response()->json(['success' => true, 'data' => $data]);
    }

    public function updateProductsOrder(Request $request)
    {
        foreach ($request->products as $order => $product) {
            $product = Item::find($product['product_id']);
            $product->sort = $order;
            $product->save();
        }

        return response()->json(['success' => true, 'message' => 'Продуктите бяха подредени.']);
    }

    private function urlChecker($url)
    {
        if ($url && preg_match('/^pr-/', $url)) {
            return true;
        }
        return false;
    }

    public function isValidUrl(Request $request)
    {
        if ($this->urlChecker($request->url)) {
            return response()->json(['success' => true]);
        }
        return response()->json(['success' => false, 'message' => 'URL-ът на продукта трябва да започва с "pr-"']);
    }

    private function cntWrongURL()
    {
        $wrongUrl = Item::withoutGlobalScopes()->whereRaw('url NOT REGEXP "^pr-"')->count();
        return $wrongUrl;
    }
}
