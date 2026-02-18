<?php

namespace App\Http\Controllers;

use App\Http\Requests\Product\ProductQuestionRequest;
use App\Libraries\TBI\TBI;
use App\Mail\ProductQuestion;
use App\Models\Brand;
use App\Models\BrandModel;
use App\Models\Category;
use App\Models\Item;
use App\Models\ItemCompatible;
use App\Models\ItemReview;
use App\Models\Order;
use App\Models\Type;
use App\Services\ItemService;
use App\Services\PaginationService;
use App\Services\SeoService;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cookie;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;

class ItemController extends Controller
{
    /**
     * @var PaginationService
     */
    private $paginationService;
    /**
     * @var ItemService
     */
    private $itemService;
    /**
     * @var SeoService
     */
    private $seoService;
    public function __construct(PaginationService $paginationService, ItemService $itemService, SeoService $seoService)
    {
        $this->paginationService = $paginationService;
        $this->itemService = $itemService;
        $this->seoService = $seoService;
    }

    /**
     * Сортиране по склад и pagination
     */
    private function sortByWarehouseAndPaginate($items, $offset, $show, $sort = true)
    {
        if(!$sort) {
            return $items->slice($offset, $show)->values();
        }
        // Попълваме количеството за текущия склад
        $currentWarehouseKey = null;
        $warehouseMap = [
            1 => "СКЛАД 1",
            2 => "СКЛАД СОФИЯ - БАЛЧО НЕЙКОВ",
            3 => "СКЛАД ПЛОВДИВ",
            4 => "СКЛАД 10 МАГАЗИН",
        ];

        if (isB2b() && Auth::check() && Auth::user()->operatorRelation) {
            $userWarehouse = Auth::user()->operatorRelation->warehouse;
            $currentWarehouseKey = $warehouseMap[$userWarehouse] ?? null;
        }

        if ($currentWarehouseKey) {
            foreach ($items as $item) {
                $warehouses = unserialize($item->warehouse); // ако е JSON
                $qty = $warehouses[$currentWarehouseKey] ?? 0;
                $waitingOrdersQty = $this->getWaitingOrdersQty($userWarehouse, $item) ?? 0;
                $final_qty = $qty - $waitingOrdersQty;
                $item->setCurrentWarehouseQty($final_qty);
            }

            // Сортираме по наличността в текущия склад
            $items = $items->sortByDesc(fn($item) => $item->getCurrentWarehouseQty());
        }

        // Прилагаме pagination след сортирането
        return $items->slice($offset, $show)->values();
    }

    private function getWaitingOrdersQty($warehouse = null, $item)
    {
        $waitingOrdersQty = 0;

        if ($warehouse) {
            $waitingOrders = Order::whereHas('user', function ($query) use ($warehouse) {
                $query->whereHas('operatorRelation', function ($query) use ($warehouse) {
                    $query->where('warehouse', $warehouse);
                });
            })
                ->whereIn('status', [6, 7])
                ->where('type', 1)
                ->whereHas('itemsRelation', function ($query) use ($item) {
                    $query->where('item', $item->id);
                })
                ->get();
        } else {
            $waitingOrders = Order::whereIn('status', [6, 7])
                ->where('type', 1)
                ->whereHas('itemsRelation', function ($query) use ($item) {
                    $query->where('item', $item->id);
                })
                ->get();
        }



        foreach ($waitingOrders as $order) {
            foreach ($order->itemsRelation as $orderTtem) {
                if ($orderTtem->item == $item->id) {
                    $waitingOrdersQty += $orderTtem->quantity;
                }
            }
        }

        return $waitingOrdersQty;
    }

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request, $page = 1)
    {
        $page = $request->page ?? 1;
        if (session('find') != 'all-products') {
            cleanFilters('all-products');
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
            5 => 'Нови продукти',
            6 => 'Намалени продукти'
        ];
        $sort = Cookie::get('order') ?? 5;

        // Filter data
        $filterManufacturers =  $this->itemService->getFilterManufacturers($request->all());
        $filterBrands = $this->itemService->getFilterBrands($request->all());
        $filterModels = $this->itemService->getFilterModels($request->all());
        $filterRating = $this->itemService->getFilterRating($request->all());

        $categories = Category::published()->doesntHave('parent')->orderBy('sort')->get();

        $allItems = DB::table('items')
            ->where('published', 1)
            ->whereIn('visibility', [0, 1])
            ->get(['manufacturer', 'id']);
        $allItemIds = $allItems->pluck('id')->toArray();

        $manufacturers = $this->itemService->getManufacturers($allItems);
        $brands = $this->itemService->getBrands($allItemIds);
        $models = $this->itemService->getModels($filterBrands);
        $additionalFilters = $this->itemService->getAdditionalFilters($allItemIds);

        $filterAdditional = [];
        $filterAdditionalValues = [];
        foreach ($additionalFilters as $additionalFilter) {
            foreach ($additionalFilter as $filterValue) {
                if ($request->has('f' . $filterValue->id) && $request->get('f' . $filterValue->id) != "[]") {
                    $filterAdditional[] = $filterValue->id;
                    $filterAdditionalValues[$filterValue->value] = $filterValue->name;
                }
            }
        }

        // Изчисляваме броя страници от същата заявка с филтрите
        $itemsQuery = Item::select('items.*')->published()->when(!empty($filterBrands), function ($query) use ($filterBrands) {
            return $query->whereHas('brandCompatibles', function ($query) use ($filterBrands) {
                $query->whereIn('brands.id', $filterBrands);
            });
        })
            ->when(!empty($filterManufacturers), function ($query) use ($filterManufacturers) {
                return $query->whereIn('manufacturer', $filterManufacturers);
            })
            ->when(!empty($filterModels), function ($query) use ($filterModels) {
                return $query->whereHas('modelCompatibles', function ($query) use ($filterModels) {
                    $query->whereIn('brands_models.id', $filterModels);
                });
            })
            ->when(!empty($filterRating), function ($query) use ($filterRating) {
                return $query->whereIn('reating', $filterRating);
            })
            ->when(!empty($filterAdditionalValues), function ($query) use ($filterAdditionalValues) {
                return $query->whereHas('itemTypes', function ($query) use ($filterAdditionalValues) {
                    $values = array_keys($filterAdditionalValues);

                    $query->whereIn('value', $values)->whereIn('name', $filterAdditionalValues);
                });
            })
            ->when(Cookie::has('fprice'), function ($query) {
                return $query->where(function ($query) {
                    $query->selectRaw('COALESCE(promo,price)');
                }, '>=', Cookie::get('fprice'));
            })
            ->when(Cookie::has('tprice'), function ($query) {
                return $query->where(function ($query) {
                    $query->selectRaw('COALESCE(promo,price)');
                }, '<=', Cookie::get('tprice'));
            });

        // Изчисляваме броя страници от същата заявка (ПРЕДИ сортирането)
        $itemsOnPages = (clone $itemsQuery)->count();
        $allPages = ceil($itemsOnPages / $show);
        $pages = $this->paginationService->getPages($page, $allPages);

        // Извличаме продуктите
        $items = (clone $itemsQuery)->customOrder($sort)->get();

        // Сортиране по склад и pagination
        $items = $this->sortByWarehouseAndPaginate($items, $offset, $show);

        $altCount = 1;

        return view('items.index', compact("items", "showOptions", "show", "listType", "altCount", "sort", "sortOptions", "categories", "page", "pages", "allPages", "filterBrands", "filterModels", "filterRating", "filterAdditional", "additionalFilters", "manufacturers", "brands", "models", "filterManufacturers"));
    }

    public function new(Request $request, $page = 1)
    {
        $page = $request->page ?? 1;
        $title = 'Нови предложения';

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

        // Filter data
        $filterManufacturers = $request->manufacturer ?? []; // $this->itemService->getFilterManufacturers();
        $filterBrands = $request->brand ?? [];  //$this->itemService->getFilterBrands();
        $filterModels = $request->model ?? []; //$this->itemService->getFilterModels();
        $filterRating = $request->reating ?? []; //$this->itemService->getFilterRating();

        $categories = Category::published()->doesntHave('parent')->orderBy('sort')->get();

        // $new_items_category = Category::withoutGlobalScopes()->where('url', 'novi-predlozheniya')->first();
        $allItems = Item::new()
            ->available()
            ->where('published', 1)
            ->whereIn('visibility', [0, 1])
            ->get(['manufacturer', 'id']);
        $allItemIds = $allItems->pluck('id')->toArray();

        $manufacturers = $this->itemService->getManufacturers($allItems);
        $brands = $this->itemService->getBrands($allItemIds);
        $models = $this->itemService->getModels($filterBrands);
        $additionalFilters = $this->itemService->getAdditionalFilters($allItemIds);

        $filterAdditional = [];
        $filterAdditionalValues = [];
        foreach ($additionalFilters as $additionalFilter) {
            foreach ($additionalFilter as $filterValue) {
                if ($request->has('f' . $filterValue->id) && $request->get('f' . $filterValue->id) != "[]") {
                    $filterAdditional[] = $filterValue->id;
                    $filterAdditionalValues[$filterValue->value] = $filterValue->name;
                }
            }
        }

        // Normalize filter arrays to flat arrays before array_intersect
        // Ensure arrays are flat and contain only scalar values
        $filterManufacturers = is_array($filterManufacturers) ? array_values(Arr::flatten($filterManufacturers)) : [];
        $filterBrands = is_array($filterBrands) ? array_values(Arr::flatten($filterBrands)) : [];
        $filterModels = is_array($filterModels) ? array_values(Arr::flatten($filterModels)) : [];

        $filterManufacturers = array_intersect($filterManufacturers, $manufacturers->pluck('id')->toArray());
        $filterBrands = array_intersect($filterBrands, $brands->pluck('id')->toArray());
        $filterModels = array_intersect($filterModels, $models->pluck('id')->toArray());

        // Изчисляваме броя страници от същата заявка с филтрите
        $itemsQuery = Item::published()
            ->new()
            ->available()
            ->when(!empty($filterManufacturers), function ($query) use ($filterManufacturers) {
                return $query->whereIn('manufacturer', $filterManufacturers);
            })
            ->when(!empty($filterBrands), function ($query) use ($filterBrands) {
                return $query->whereHas('brandCompatibles', function ($query) use ($filterBrands) {
                    $query->whereIn('brands.id', $filterBrands);
                });
            })
            ->when(!empty($filterModels), function ($query) use ($filterModels) {
                return $query->whereHas('modelCompatibles', function ($query) use ($filterModels) {
                    $query->whereIn('brands_models.id', $filterModels);
                });
            })
            ->when(!empty($filterRating), function ($query) use ($filterRating) {
                return $query->whereIn('reating', $filterRating);
            })
            ->when(!empty($filterAdditionalValues), function ($query) use ($filterAdditionalValues) {
                return $query->whereHas('itemTypes', function ($query) use ($filterAdditionalValues) {
                    $values = array_keys($filterAdditionalValues);

                    $query->whereIn('value', $values)->whereIn('name', $filterAdditionalValues);
                });
            })
            ->when(Cookie::has('fprice'), function ($query) {
                return $query->where(function ($query) {
                    $query->selectRaw('COALESCE(promo,price)');
                }, '>=', Cookie::get('fprice'));
            })
            ->when(Cookie::has('tprice'), function ($query) {
                return $query->where(function ($query) {
                    $query->selectRaw('COALESCE(promo,price)');
                }, '<=', Cookie::get('tprice'));
            });

        // Изчисляваме броя страници от същата заявка (ПРЕДИ сортирането)
        $itemsOnPages = (clone $itemsQuery)->count();
        $allPages = ceil($itemsOnPages / $show);
        $pages = $this->paginationService->getPages($page, $allPages);

        // Извличаме продуктите
        $items = (clone $itemsQuery)->customOrder($sort)->orderBy('new', 'desc')->get();

        // Сортиране по склад и pagination
        $items = $this->sortByWarehouseAndPaginate($items, $offset, $show);

        $altCount = 1;

        return view('items.new', compact("items", "showOptions", "title", "sortOptions", "sort", "altCount", "categories", "manufacturers", "brands", "models", "additionalFilters", "filterManufacturers", "filterBrands", "filterModels", "filterRating", "show", "listType", "page", "pages", "allPages"));
    }

    public function newB2b(Request $request, $page = 1)
    {
        $page = $request->page ?? 1;
        $title = 'Нови предложения';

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

        // Filter data
        $filterManufacturers = $request->manufacturer ?? []; // $this->itemService->getFilterManufacturers();
        $filterBrands = $request->brand ?? [];  //$this->itemService->getFilterBrands();
        $filterModels = $request->model ?? []; //$this->itemService->getFilterModels();
        $filterRating = $request->reating ?? []; //$this->itemService->getFilterRating();

        $categories = Category::published()->doesntHave('parent')->orderBy('sort')->get();

        // $new_items_category = Category::withoutGlobalScopes()->where('url', 'novi-predlozheniya')->first();
        $allItems = Item::up()
            ->b2bAvailable()
            ->published()
            ->whereIn('visibility', [0, 2])
            ->get(['manufacturer', 'id']);
        $allItemIds = $allItems->pluck('id')->toArray();
        $allItemsManufacturersIds = $allItems->pluck('manufacturer')->toArray();
        $manufacturers = Brand::whereIn('id', $allItemsManufacturersIds)->get();
        // $manufacturers = Brand::whereIn('id', function ($query) {
        //     $query->select('manufacturer')->from('items')->whereNotNull('manufacturer')->where('published', 1);
        // })
        //     ->where('class', 0)
        //     ->orderBy('name')
        //     ->get();

        $brands = $this->itemService->getBrands($allItemIds);
        $models = $this->itemService->getModels($filterBrands);
        $additionalFilters = $this->itemService->getAdditionalFilters($allItemIds);

        // Normalize filter arrays to flat arrays before array_intersect
        // Ensure arrays are flat and contain only scalar values
        $filterManufacturers = is_array($filterManufacturers) ? array_values(Arr::flatten($filterManufacturers)) : [];
        $filterBrands = is_array($filterBrands) ? array_values(Arr::flatten($filterBrands)) : [];
        $filterModels = is_array($filterModels) ? array_values(Arr::flatten($filterModels)) : [];

        $filterManufacturers = array_intersect($filterManufacturers, $manufacturers->pluck('id')->toArray());
        $filterBrands = array_intersect($filterBrands, $brands->pluck('id')->toArray());
        $filterModels = array_intersect($filterModels, $models->pluck('id')->toArray());

        $filterAdditional = [];
        $filterAdditionalValues = [];
        foreach ($additionalFilters as $additionalFilter) {
            foreach ($additionalFilter as $filterValue) {
                if ($request->has('f' . $filterValue->id) && $request->get('f' . $filterValue->id) != "[]") {
                    $filterAdditional[] = $filterValue->id;
                    $filterAdditionalValues[$filterValue->value] = $filterValue->name;
                }
            }
        }

        // Изчисляваме броя страници от същата заявка с филтрите
        $itemsQuery = Item::published()
            ->up()
            ->b2bAvailable()
            ->when(!empty($filterManufacturers), function ($query) use ($filterManufacturers) {
                return $query->whereIn('manufacturer', $filterManufacturers);
            })
            ->when(!empty($filterBrands), function ($query) use ($filterBrands) {
                return $query->whereHas('brandCompatibles', function ($query) use ($filterBrands) {
                    $query->whereIn('brands.id', $filterBrands);
                });
            })
            ->when(!empty($filterModels), function ($query) use ($filterModels) {
                return $query->whereHas('modelCompatibles', function ($query) use ($filterModels) {
                    $query->whereIn('brands_models.id', $filterModels);
                });
            })
            ->when(!empty($filterRating), function ($query) use ($filterRating) {
                return $query->whereIn('reating', $filterRating);
            })
            ->when(!empty($filterAdditionalValues), function ($query) use ($filterAdditionalValues) {
                return $query->whereHas('itemTypes', function ($query) use ($filterAdditionalValues) {
                    $values = array_keys($filterAdditionalValues);

                    $query->whereIn('value', $values)->whereIn('name', $filterAdditionalValues);
                });
            })
            ->when(Cookie::has('fprice'), function ($query) {
                return $query->where(function ($query) {
                    $query->selectRaw('COALESCE(promo,price)');
                }, '>=', Cookie::get('fprice'));
            })
            ->when(Cookie::has('tprice'), function ($query) {
                return $query->where(function ($query) {
                    $query->selectRaw('COALESCE(promo,price)');
                }, '<=', Cookie::get('tprice'));
            });

        // Изчисляваме броя страници от същата заявка (ПРЕДИ сортирането)
        $itemsOnPages = (clone $itemsQuery)->count();
        $allPages = ceil($itemsOnPages / $show);
        $pages = $this->paginationService->getPages($page, $allPages);

        // Извличаме продуктите
        $items = (clone $itemsQuery)->customOrder($sort)->orderBy('up', 'desc')->get();

        // Сортиране по склад и pagination
        $items = $this->sortByWarehouseAndPaginate($items, $offset, $show, false);

        $altCount = 1;

        return view('items.new-b2b', compact("items", "showOptions", "title", "sortOptions", "sort", "altCount", "categories", "manufacturers", "brands", "models", "additionalFilters", "filterManufacturers", "filterBrands", "filterModels", "filterRating", "show", "listType", "page", "pages", "allPages"));
    }

    public function specialB2b(Request $request, $page = 1)
    {
        $page = $request->page ?? 1;
        $title = 'Промоции';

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

        // Filter data
        $filterBrands = $request->brand ?? [];  //$this->itemService->getFilterBrands();
        $filterModels = $request->model ?? []; //$this->itemService->getFilterModels();
        $filterRating = $request->reating ?? []; //$this->itemService->getFilterRating();

        $allItems = DB::table('items')
            ->where('b2b_special', '>=', time())
            ->where('published', 1)
            ->whereIn('visibility', [0, 2])
            ->get(['manufacturer', 'id']);
        $allItemIds = $allItems->pluck('id')->toArray();

        $categories = Category::published()->doesntHave('parent')->whereHas('items', function ($q) use ($allItemIds) {
            $q->whereIn('id', $allItemIds);
        })
            ->orderBy('sort')->get();

        $manufacturers = Brand::whereIn('id', function ($query) {
            $query->select('manufacturer')->from('items')->whereNotNull('manufacturer')->where('published', 1);
        })
            ->where('class', 0)
            ->orderBy('name')
            ->get();

        $brands = $this->itemService->getBrands($allItemIds);
        $models = $this->itemService->getModels($filterBrands);
        $additionalFilters = $this->itemService->getAdditionalFilters($allItemIds);

        $filterAdditional = [];
        $filterAdditionalValues = [];
        foreach ($additionalFilters as $additionalFilter) {
            foreach ($additionalFilter as $filterValue) {
                if ($request->has('f' . $filterValue->id) && $request->get('f' . $filterValue->id) != "[]") {
                    $filterAdditional[] = $filterValue->id;
                    $filterAdditionalValues[$filterValue->value] = $filterValue->name;
                }
            }
        }

        // Изчисляваме броя страници от същата заявка с филтрите
        $itemsQuery = Item::select('items.*')
            ->published()
            ->specialB2b()
            ->when(!empty($filterBrands), function ($query) use ($filterBrands) {
                return $query->whereHas('brandCompatibles', function ($query) use ($filterBrands) {
                    $query->whereIn('brands.id', $filterBrands);
                });
            })
            ->when(!empty($filterModels), function ($query) use ($filterModels) {
                return $query->whereHas('modelCompatibles', function ($query) use ($filterModels) {
                    $query->whereIn('brands_models.id', $filterModels);
                });
            })
            ->when(!empty($filterRating), function ($query) use ($filterRating) {
                return $query->whereIn('reating', $filterRating);
            })
            ->when(!empty($filterAdditionalValues), function ($query) use ($filterAdditionalValues) {
                return $query->whereHas('itemTypes', function ($query) use ($filterAdditionalValues) {
                    $values = array_keys($filterAdditionalValues);

                    $query->whereIn('value', $values)->whereIn('name', $filterAdditionalValues);
                });
            })
            ->when(Cookie::has('fprice'), function ($query) {
                return $query->where(function ($query) {
                    $query->selectRaw('COALESCE(promo,price)');
                }, '>=', Cookie::get('fprice'));
            })
            ->when(Cookie::has('tprice'), function ($query) {
                return $query->where(function ($query) {
                    $query->selectRaw('COALESCE(promo,price)');
                }, '<=', Cookie::get('tprice'));
            });

        // Изчисляваме броя страници от същата заявка (ПРЕДИ сортирането)
        $itemsOnPages = (clone $itemsQuery)->count();
        $allPages = ceil($itemsOnPages / $show);
        $pages = $this->paginationService->getPages($page, $allPages);

        // Извличаме продуктите
        $items = (clone $itemsQuery)->customOrder($sort)->orderBy('b2b_special', 'desc')->get();

        // Сортиране по склад и pagination
        $items = $this->sortByWarehouseAndPaginate($items, $offset, $show);

        $altCount = 1;

        return view('items.special-b2b', compact("items", "showOptions", "title", "sortOptions", "sort", "altCount", "categories", "manufacturers", "brands", "models", "additionalFilters", "filterBrands", "filterModels", "filterRating", "show", "listType", "page", "pages", "allPages"));
    }
    public function stockAgain(Request $request, $page = 1)
    {
        $page = $request->page ?? 1;
        $title = 'Отново налични';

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

        // Filter data
        $filterBrands = $request->brand ?? [];  //$this->itemService->getFilterBrands();
        $filterModels = $request->model ?? []; //$this->itemService->getFilterModels();
        $filterRating = $request->reating ?? []; //$this->itemService->getFilterRating();

        $allItems = DB::table('items')
            ->where('stock_again', '>', 0)
            ->where('published', 1)
            ->whereIn('visibility', [0, 2])
            ->get(['manufacturer', 'id']);
        $allItemIds = $allItems->pluck('id')->toArray();

        $categories = Category::published()->doesntHave('parent')->whereHas('items', function ($q) use ($allItemIds) {
            $q->whereIn('id', $allItemIds);
        })
            ->orderBy('sort')->get();
        $manufacturers = Brand::whereIn('id', $allItems->pluck('manufacturer')->toArray())
            ->where('class', 0)
            ->orderBy('name')
            ->get();

        $brands = $this->itemService->getBrands($allItemIds);
        $models = $this->itemService->getModels($filterBrands);
        $additionalFilters = $this->itemService->getAdditionalFilters($allItemIds);

        $filterAdditional = [];
        $filterAdditionalValues = [];
        foreach ($additionalFilters as $additionalFilter) {
            foreach ($additionalFilter as $filterValue) {
                if ($request->has('f' . $filterValue->id) && $request->get('f' . $filterValue->id) != "[]") {
                    $filterAdditional[] = $filterValue->id;
                    $filterAdditionalValues[$filterValue->value] = $filterValue->name;
                }
            }
        }

        // Изчисляваме броя страници от същата заявка с филтрите
        $itemsQuery = Item::select('items.*')
            ->published()
            ->where('stock_again', '>', 0)
            ->when(!empty($filterBrands), function ($query) use ($filterBrands) {
                return $query->whereHas('brandCompatibles', function ($query) use ($filterBrands) {
                    $query->whereIn('brands.id', $filterBrands);
                });
            })
            ->when(!empty($filterModels), function ($query) use ($filterModels) {
                return $query->whereHas('modelCompatibles', function ($query) use ($filterModels) {
                    $query->whereIn('brands_models.id', $filterModels);
                });
            })
            ->when(!empty($filterRating), function ($query) use ($filterRating) {
                return $query->whereIn('reating', $filterRating);
            })
            ->when(!empty($filterAdditionalValues), function ($query) use ($filterAdditionalValues) {
                return $query->whereHas('itemTypes', function ($query) use ($filterAdditionalValues) {
                    $values = array_keys($filterAdditionalValues);

                    $query->whereIn('value', $values)->whereIn('name', $filterAdditionalValues);
                });
            })
            ->when(Cookie::has('fprice'), function ($query) {
                return $query->where(function ($query) {
                    $query->selectRaw('COALESCE(promo,price)');
                }, '>=', Cookie::get('fprice'));
            })
            ->when(Cookie::has('tprice'), function ($query) {
                return $query->where(function ($query) {
                    $query->selectRaw('COALESCE(promo,price)');
                }, '<=', Cookie::get('tprice'));
            });

        // Изчисляваме броя страници от същата заявка (ПРЕДИ сортирането)
        $itemsOnPages = (clone $itemsQuery)->count();
        $allPages = ceil($itemsOnPages / $show);
        $pages = $this->paginationService->getPages($page, $allPages);

        // Извличаме продуктите
        if ($sort == 0) {
            // По подразбиране сортираме по stock_again
            $items = (clone $itemsQuery)->orderBy('stock_again', 'desc')->get();
        } else {
            // При избрано сортиране, прилагаме customOrder и след това stock_again като втори критерий
            $items = (clone $itemsQuery)->customOrder($sort)->orderBy('stock_again', 'desc')->get();
        }

        // Сортиране по склад и pagination
        $items = $this->sortByWarehouseAndPaginate($items, $offset, $show, false);

        $altCount = 1;

        return view('items.special-b2b', compact("items", "showOptions", "title", "sortOptions", "sort", "altCount", "categories", "manufacturers", "brands", "models", "additionalFilters", "filterBrands", "filterModels", "filterRating", "show", "listType", "page", "pages", "allPages"));
    }

    public function showFromType(Request $request, $type, $page = 1)
    {
        $page = $request->page ?? 1;
        $type = Type::where('url', $type)->firstOrFail();

        if (session('find') != 'type-' . $type->id) {
            cleanFilters('type-' . $type->id);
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
            5 => 'Нови продукти',
            6 => 'Намалени продукти'
        ];
        $sort = Cookie::get('order') ?? 5;

        // Filter data
        $filterManufacturers = $request->manufacturer ?? [];
        $filterBrands = $request->brand ?? [];
        $filterModels = $request->model ?? [];
        $filterYears = $request->years ?? [];
        $filterRating = $request->reating ?? [];

        // All categories for this type (for querying products at any nesting level)
        $categoryIds = Category::published()->fromType($type)->pluck('id')->toArray();

        // Parent categories only (shown as image cards in header)
        $categories = Category::published()->fromType($type)->whereNull('sub')->orderBy('sort')->get();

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

        // Normalize filter arrays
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

        $seo = [
            'h1' => config('website.types_h1')[$type->url],
            'title' => config('website.types_titles')[$type->url],
            'description' => config('website.types_descriptions')[$type->url],
        ];

        $h1 = $seo['h1'];
        if ($page > 1) {
            $h1 .= ' - страница ' . $page;
        }

        $routeParams = ['type' => $type->url];

        return view('items.type', compact("items", "showOptions", "show", "listType", "altCount", "sort", "sortOptions", "categories", "page", "pages", "allPages", "filterRating", "filterManufacturers", "filterBrands", "filterModels", "filterYears", "manufacturers", "brands", "models", "years", "additionalFilters", "filterAdditional", "type", "seo", "h1", "routeParams"));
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
     * @param  \App\Models\Item  $item
     * @return \Illuminate\Http\Response
     */
    public function show(Item $item, Request $request)
    {
        $altCount = 1;

        $compatibles = ItemCompatible::where('item', $item->id)->get()
            ->groupBy(['brandRelation.name', 'modelRelation.id', 'yearRelation.year'])
            ->mapWithKeys(function ($compatibleGroup, $brandName) {
                $comp = $compatibleGroup->mapWithKeys(function ($compGroup, $model) {
                    $model = BrandModel::find($model);
                    if ($model) {
                        return [$model->name => ['years' => $compGroup->keys()->implode(', '), 'link' => route('compatibility.model', ['brand' => $model->brandRelation->url, 'brand_model' => $model->url])]];
                    }
                    return [];
                });
                return [$brandName => $comp];
            });

        $itemColors = $item->types()->where('class', 1)->where('quantity', '>', 0)->orderBy('sort')->get();
        $itemTypes = $item->types()->where('class', '!=', 1)->where('is_filter_only', false)->orderBy('value')->get()->unique('value');

        $bestSellers = Item::published()->where('id', '!=', $item->id)->orderBy('id', 'DESC')->where('quantity', '>', 0)->limit(200)->get();
        $bestSellers = $bestSellers->take(6);

        $userReview = null;

        if (Auth::check()) {
            $userReview = ItemReview::where('user', Auth::user()->id)->where('item', $item->id)->first();
        }

        $tbi = null;
        if ($item->getFinalPrice() >= 100 && !in_array($item->status, [3, 4])) {
            $tbi = new TBI($item);
        }

        $item->view++;
        $item->save();
        $relatedItems = $item->getRelatedProducts()->shuffle()->take(6);
        $seo = $this->seoService->getItemSeo($item);

        return view('items.show', compact("item", "altCount", "compatibles", "itemColors", "itemTypes", "bestSellers", "userReview", "tbi", "seo", "relatedItems"));
    }



    public function search(Request $request, $query, $page = 1)
    {
        $page = $request->page ?? 1;
        if (session('find') != 'all-products') {
            cleanFilters('all-products');
        }

        Cookie::queue('search', Str::replace('-_-', ' ', $query), 1440);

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
        $sort = Cookie::get('order') ?? 5;

        // Filter data
        $filterManufacturers = $this->itemService->getFilterManufacturers($request->all());
        $filterBrands = $this->itemService->getFilterBrands($request->all());
        $filterModels = $this->itemService->getFilterModels($request->all());
        $filterRating = $this->itemService->getFilterRating($request->all());

        $categories = Category::published()->doesntHave('parent')->orderBy('sort')->get();

        $allItems = Item::select('items.*')
            ->search($query)
            ->where('published', 1)
            ->whereIn('visibility', [0, 1])
            ->get(['manufacturer', 'id']);
        $allItemIds = $allItems->pluck('id')->toArray();

        $manufacturers = $this->itemService->getManufacturers($allItems);
        $brands = $this->itemService->getBrands($allItemIds);
        $models = $this->itemService->getModels($filterBrands);
        $additionalFilters = $this->itemService->getAdditionalFilters($allItemIds);

        $filterAdditional = [];
        $filterAdditionalValues = [];
        foreach ($additionalFilters as $additionalFilter) {
            foreach ($additionalFilter as $filterValue) {
                if ($request->has('f' . $filterValue->id) && $request->get('f' . $filterValue->id) != "[]") {
                    $filterAdditional[] = $filterValue->id;
                    $filterAdditionalValues[$filterValue->value] = $filterValue->name;
                }
            }
        }

        // Изчисляваме броя страници от същата заявка с филтрите
        $itemsQuery = Item::published()->search($query)->when(!empty($filterBrands), function ($query) use ($filterBrands) {
            return $query->whereHas('brandCompatibles', function ($query) use ($filterBrands) {
                $query->whereIn('brands.id', $filterBrands);
            });
        })
            ->when(!empty($filterManufacturers), function ($query) use ($filterManufacturers) {
                return $query->whereIn('manufacturer', $filterManufacturers);
            })
            ->when(!empty($filterModels), function ($query) use ($filterModels) {
                return $query->whereHas('modelCompatibles', function ($query) use ($filterModels) {
                    $query->whereIn('brands_models.id', $filterModels);
                });
            })
            ->when(!empty($filterRating), function ($query) use ($filterRating) {
                return $query->whereIn('reating', $filterRating);
            })
            ->when(!empty($filterAdditionalValues), function ($query) use ($filterAdditionalValues) {
                return $query->whereHas('itemTypes', function ($query) use ($filterAdditionalValues) {
                    $values = array_keys($filterAdditionalValues);

                    $query->whereIn('value', $values)->whereIn('name', $filterAdditionalValues);
                });
            })
            ->when(Cookie::has('fprice'), function ($query) {
                return $query->where(function ($query) {
                    $query->selectRaw('COALESCE(promo,price)');
                }, '>=', Cookie::get('fprice'));
            })
            ->when(Cookie::has('tprice'), function ($query) {
                return $query->where(function ($query) {
                    $query->selectRaw('COALESCE(promo,price)');
                }, '<=', Cookie::get('tprice'));
            });

        // Изчисляваме броя страници от същата заявка (ПРЕДИ сортирането)
        $itemsOnPages = (clone $itemsQuery)->count();
        $allPages = ceil($itemsOnPages / $show);
        $pages = $this->paginationService->getPages($page, $allPages);

        // Извличаме продуктите
        $items = (clone $itemsQuery)->customOrder($sort)->get();

        // Сортиране по склад и pagination
        $items = $this->sortByWarehouseAndPaginate($items, $offset, $show);

        $altCount = 1;

        $canonical = false;

        return view('items.search', compact("items", "showOptions", "show", "listType", "altCount", "sort", "sortOptions", "categories", "page", "pages", "allPages", "filterBrands", "filterModels", "filterRating", "filterAdditional", "additionalFilters", "manufacturers", "brands", "models", "query", "canonical", "filterManufacturers"));
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\Item  $item
     * @return \Illuminate\Http\Response
     */
    public function edit(Item $item)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\Item  $item
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, Item $item)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\Item  $item
     * @return \Illuminate\Http\Response
     */
    public function destroy(Item $item)
    {
        //
    }

    /**
     * @param ProductQuestionRequest $request
     * @param Item $item
     * @return mixed
     */
    public function sendQuestion(ProductQuestionRequest $request, $item)
    {
        // Add backend recaptcha validation
        $recaptcha = new \App\Libraries\Recaptcha;
        $response = $recaptcha->verify($request->recaptcha);
        if (!$response->success) {
            Log::debug('Recaptcha error', ['response' => json_encode($response)]);
            return redirect()->back()->with('error', 'Възникна грешка');
        }

        $item = Item::find($item);

        $emailTo = config('mail.from.address');

        $data = $request->validated();
        $data['emailTo'] = $emailTo;
        $data['item'] = $item;

        try {
            Mail::send(new ProductQuestion($data));
        } catch (\Throwable $e) {
            Log::error('Failed to send product question email', [
                'item_id' => $item->id ?? null,
                'email' => $data['email'] ?? null,
                'error' => $e->getMessage(),
            ]);
        }

        return redirect()->back()->with('success', 'Вашето запитване беше изпратено успешно');
    }

    public function getTbiMinPrice($final_price)
    {
        $tbi = new TBI;
        $vnoska = $tbi->getVnoska($final_price);
        // Post-EUR: no conversion needed
        return response()->json(['success' => true, 'price' => $vnoska,  'price_euro' => $vnoska]);
    }
}
