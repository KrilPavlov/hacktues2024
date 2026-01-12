<?php


namespace App\Services;


use App\Models\Brand;
use App\Models\BrandModel;
use App\Models\BrandModelYear;
use App\Models\Item;
use App\Models\ItemType;
use App\Models\Order;
use App\Models\Status;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cookie;
use Illuminate\Support\Facades\DB;

class ItemService
{
    public function getFilterManufacturers($request = null)
    {
        if ($request && isset($request['manufacturer'])) {
            return $request['manufacturer'];
        }
        $filterManufacturers = [];
        if (Cookie::has('manufacturer')) {
            $filterManufacturers = json_decode(Cookie::get('manufacturer'), true);
        }

        return $filterManufacturers;
    }

    public function getFilterBrands($request = null)
    {
        if ($request && isset($request['brand'])) {
            return $request['brand'];
        }
        $filterBrands = [];
        if (Cookie::has('brand')) {
            $filterBrands = json_decode(Cookie::get('brand'), true);
        }

        return $filterBrands;
    }

    public function getFilterModels($request = null)
    {
        if ($request && isset($request['model'])) {
            return $request['model'];
        }
        $filterModels = [];
        if (Cookie::has('model')) {
            $filterModels = json_decode(Cookie::get('model'), true);
        }

        return $filterModels;
    }

    public function getFilterYears($request = null)
    {
        if ($request && isset($request['years'])) {
            return $request['years'];
        }
        $filterYears = [];
        if (Cookie::has('years')) {
            $rawCookie = Cookie::get('years');
            $filterYears = json_decode(Cookie::get('years'), true);
        }

        return $filterYears;
    }

    public function getFilterRating($request = null)
    {
        if ($request && isset($request['reating'])) {
            return $request['reating'];
        }
        $filterRating = [];
        if (Cookie::has('reating')) {
            $filterRating = json_decode(Cookie::get('reating'), true);
        }

        return $filterRating;
    }

    public function getFilterAdditional($request = null)
    {
        $filterAdditional = [];

        if (Cookie::has('f*')) {
            $filterAdditional = json_decode(Cookie::get('f+'), true);
        }

        return $filterAdditional;
    }

    public function getManufacturers($allItems)
    {
        $manufacturers = $allItems->pluck('manufacturer')->unique()->toArray();
        $manufacturers = Brand::whereIn('id', $manufacturers)->get();

        return $manufacturers;
    }

    public function getBrands($allItemIds)
    {
        $brands = DB::table('items_compatibles')->whereIn('item', $allItemIds)->get();
        $brands = $brands->pluck('brand')->unique();
        $brands = Brand::whereIn('id', $brands->toArray())->orderBy('name')->get();

        return $brands;
    }

    public function getModels($filterBrands)
    {
        return BrandModel::whereIn('brand', $filterBrands)->orderBy('name')->get();
    }

    public function getYears($modelId)
    {
        $years = BrandModelYear::where('model', $modelId)
            ->select('id', 'year')
            ->groupBy('id', 'year')
            ->orderBy('year', 'asc')
            ->get();

        return $years;
    }


    public function getAdditionalFilters($allItemIds)
    {
        $types = DB::table('items_types')
            ->select('value')
            ->whereIn('item', $allItemIds)
            ->where('class', '!=', 1)
            ->orderBy('value')
            ->groupBy('value')
            ->get();

        $additionalFilters = [];
        foreach ($types as $type) {
            $filters = DB::table('items_types')
                ->whereIn('item', $allItemIds)
                ->where('class', '!=', 1)
                ->where('value', $type->value)
                ->orderBy('name')
                ->get()
                ->unique('name');

            $additionalFilters[$type->value] = $filters;
        }

        return $additionalFilters;
    }

    public function getAllPages(array $categoryIds, array $filterManufacturers, array $filterBrands, $filterModels, $filterYears, $filterAdditionalValues, $show)
    {
        $itemsQuery = Item::select('items.id')
            ->whereRaw('items.id in (select item from items_categories where category in (' . implode(',', $categoryIds) . '))')
            ->when(!empty($filterManufacturers), function ($query) use ($filterManufacturers) {
                return $query->whereIn('manufacturer', $filterManufacturers);
            })
            ->when(!empty($filterBrands) && empty($filterModels), function ($query) use ($filterBrands) {
                return $query->join('items_compatibles', 'items_compatibles.item', '=', 'items.id')
                    ->whereIn('items_compatibles.brand', $filterBrands);
            })
            ->when(!empty($filterBrands) && !empty($filterModels), function ($query) use ($filterModels, $filterBrands) {
                return $query->join('items_compatibles', 'items_compatibles.item', '=', 'items.id')
                    ->whereIn('items_compatibles.brand', $filterBrands)
                    ->whereIn('items_compatibles.model', $filterModels);
            })
            ->when(!empty($filterBrands) && !empty($filterModels) && !empty($filterYears), function ($query) use ($filterModels, $filterBrands, $filterYears) {
                return $query->join('items_compatibles as ic', 'ic.item', '=', 'items.id')
                    ->whereIn('ic.brand', $filterBrands)
                    ->whereIn('ic.model', $filterModels)
                    ->whereIn('ic.year', $filterYears);
            })
            ->when(!empty($filterAdditionalValues), function ($query) use ($filterAdditionalValues) {
                $values = array_keys($filterAdditionalValues);
                $names = Arr::flatten($filterAdditionalValues);
                return $query->join('items_types', 'items_types.item', '=', 'items.id')
                    ->whereIn('items_types.value', $values)
                    ->whereIn('items_types.name', $names);
            })
            ->groupBy('items.id');
        
        // Count grouped items to avoid counting duplicates from JOINs
        // We need to count the grouped results, so we use a subquery
        $subquery = $itemsQuery->toSql();
        $bindings = $itemsQuery->getBindings();
        $itemsOnPages = DB::selectOne("SELECT COUNT(*) as count FROM ($subquery) as grouped_items", $bindings);
        $itemsOnPages = $itemsOnPages->count ?? 0;
        $show = (int) $show;
        if ($show <= 0) {
            $show = 1;
        }
        $allPages = ceil($itemsOnPages / $show);

        return $allPages;
    }

    public function getCategoryItems(array $categoryIds, array $filterManufacturers, array $filterBrands, $filterModels, $filterYears, $filterRating, $filterAdditionalValues, $offset, $show, $sort)
    {
        $itemsQuery = Item::select('items.*')
            ->whereRaw('items.id in (select item from items_categories where category in (' . implode(',', $categoryIds) . '))')
            ->when(!empty($filterManufacturers), function ($query) use ($filterManufacturers) {
                return $query->whereIn('manufacturer', $filterManufacturers);
            })
            ->when(!empty($filterBrands) && empty($filterModels), function ($query) use ($filterBrands) {
                return $query->addSelect('items_compatibles.brand')
                    ->join('items_compatibles', 'items_compatibles.item', '=', 'items.id')
                    ->whereIn('items_compatibles.brand', $filterBrands);
            })
            ->when(!empty($filterBrands) && !empty($filterModels), function ($query) use ($filterModels, $filterBrands) {
                return $query->addSelect('items_compatibles.model')
                    ->join('items_compatibles', 'items_compatibles.item', '=', 'items.id')
                    ->whereIn('items_compatibles.brand', $filterBrands)
                    ->whereIn('items_compatibles.model', $filterModels);
            })
            ->when(!empty($filterBrands) && !empty($filterModels) && !empty($filterYears), function ($query) use ($filterModels, $filterBrands, $filterYears) {
                return $query->addSelect('ic.model')
                    ->join('items_compatibles as ic', 'ic.item', '=', 'items.id')
                    ->whereIn('ic.brand', $filterBrands)
                    ->whereIn('ic.model', $filterModels)
                    ->whereIn('ic.year', $filterYears);
            })
            ->when(!empty($filterRating), function ($query) use ($filterRating) {
                return $query->whereIn('reating', $filterRating);
            })
            ->when(!empty($filterAdditionalValues), function ($query) use ($filterAdditionalValues) {
                $values = array_keys($filterAdditionalValues);
                $names = Arr::flatten($filterAdditionalValues);
                return $query->addSelect('items_types.value as item_type_value', 'items_types.name as item_type_name')
                    ->join('items_types', 'items_types.item', '=', 'items.id')
                    ->whereIn('items_types.value', $values)
                    ->whereIn('items_types.name', $names);
            })
            ->when(Cookie::has('fprice'), function ($query) {
                return $query->whereRaw('COALESCE(promo, items.price) >= ?', [Cookie::get('fprice')]);
            })
            ->when(Cookie::has('tprice'), function ($query) {
                return $query->whereRaw('COALESCE(promo, items.price) <= ?', [Cookie::get('tprice')]);
            })
            ->groupBy('items.id');

        // 1️⃣ Определяме контекста на склада ПРЕДИ да вземем елементите
        $currentWarehouseKey = null;
        $userWarehouse = null;
        $warehouseMap = [
            1 => "СКЛАД 1",
            2 => "СКЛАД СОФИЯ - БАЛЧО НЕЙКОВ",
            3 => "СКЛАД ПЛОВДIV",
            4 => "СКЛАД 10 МАГАЗИН",
        ];

        if (isB2b() && Auth::check() && Auth::user()->operatorRelation) {
            $userWarehouse = Auth::user()->operatorRelation->warehouse;
            $currentWarehouseKey = $warehouseMap[$userWarehouse] ?? null;
        }

        // 2️⃣ Прилагаме customOrder сортиране за потребители без складова логика
        if (!$currentWarehouseKey) {
            $itemsQuery = $itemsQuery->customOrder($sort);
        }

        // 3️⃣ Взимаме елементите от базата (БЕЗ pagination)
        $items = $itemsQuery->get();

        // 4️⃣ Попълваме количеството за текущия склад и сортираме по него (само за B2B със склад)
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

        // 5️⃣ Прилагаме pagination след сортирането
        $items = $items->slice($offset, $show)->values();

        return $items;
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



    public function updateQuantities($cartProduct)
    {
        if ($cartProduct->options->types) {
            foreach ($cartProduct->options->types as $type) {
                $itemType = ItemType::find($type->id);
                if ($itemType) {
                    $quantity = $itemType->quantity - $cartProduct->qty;
                    if ($quantity < 0) {
                        $quantity = 0;
                    }
                    $itemType->quantity -= $quantity;
                    $itemType->save();
                }
            }
        } else {
            $item = Item::find($cartProduct->id);
            if ($item) {
                $quantity = $item->quantity - $cartProduct->qty;
                if ($quantity < 0) {
                    $quantity = 0;
                }
                $item->quantity = $quantity;
                $item->save();
            }
        }

        // Update status of item in case it is out of quantities
        $item = Item::find($cartProduct->id);
        $optionQuantities = DB::table('items_types')->where('item', $cartProduct->id)->sum('quantity');
        $optionQuantities = intval($optionQuantities);
        $total = (empty($optionQuantities)) ? $item->quantity : $optionQuantities;

        if ($total <= 0) {
            if (in_array($item->status, [3, 4])) {
                $itemStatus = $item->status;
            } else {
                $itemStatus = 3;
            }
        } else if ($total > 0 && $total <= 5) {
            $itemStatus = 2;
        } else {
            $itemStatus = 1;
        }

        if (intval($optionQuantities) <= 0) {
            $itemStatus = Status::find($itemStatus);
            if ($item) {
                $item->status = $itemStatus->id;
                $item->save();
            }
        }
    }

    public function updateSold($cartProduct)
    {
        $item = Item::find($cartProduct->id);
        if ($item) {
            $item->sold += 1;
            $item->save();
        }
    }
}
