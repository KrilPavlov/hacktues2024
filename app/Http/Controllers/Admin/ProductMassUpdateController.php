<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Item;
use App\Models\Order;
use App\Services\Admin\EmagService;
use App\Services\Admin\ItemService;
use App\Services\ItemService as ServicesItemService;
use Carbon\Carbon;
use Illuminate\Http\Request;

class ProductMassUpdateController extends Controller
{
    protected $emagService;
    public function __construct(EmagService $emagService)
    {
        $this->emagService = $emagService;
    }

    public function update(Request $request)
    {
        $products = Item::withoutGlobalScopes()->whereIn('id', $request->products)->get();

        foreach ($products as $product) {
            if ($request->quantity) {
                $product->quantity = $request->quantity;
            }
            if ($request->price && !$request->price_change) {
                $product->price = $request->price;
            }
            if ($request->promo_percent) {
                // calculate percent promotion
                $divide = round(100 / $request->promo_percent, 2);
                $promo = round($product->price / $divide, 2);
                $product->promo = $product->price - $promo;
                $product->save();
            }
            if ($product->promo) {
                if ($request->fdate) {
                    $fdate = Carbon::parse($request->fdate)->startOfDay()->timestamp;
                    $product->fdate = $fdate;
                }
                if ($request->tdate) {
                    $tdate = Carbon::parse($request->tdate)->endOfDay()->timestamp;
                    $product->tdate = $tdate;
                }
            }

            if ($request->price_change_mode && $request->price_change_method && $request->price_change_amount) {
                if ($request->price_change_method == 'percent') {
                    if ($request->price_change_mode == '+') {
                        $product->price = addPercent($product->price, $request->price_change_amount);
                    } else if ($request->price_change_mode == '-') {
                        $product->price = removePercent($product->price, $request->price_change_amount);
                    }
                } else if ($request->price_change_method == 'amount') {
                    if ($request->price_change_mode == '+') {
                        $product->price += $request->price_change_amount;
                    } else if ($request->price_change_mode == '-') {
                        $product->price -= $request->price_change_amount;
                    }
                }
            }

            if ($request->visibility != null) {
                $product->visibility = $request->visibility;
            }

            if ($request->blackFriday && $request->blackFriday == 'add') {
                $product->is_in_black_friday = true;
            }

            if ($request->blackFriday && $request->blackFriday == 'remove') {
                $product->is_in_black_friday = false;
            }

            $product->save();
            $product->setQuantityStatus();
        }

        return redirect()->back()->with('success', $products->count() . ' продукта бяха редактирани');
    }

    public function removePromo(Request $request)
    {
        $products = Item::withoutGlobalScopes()->whereIn('id', $request->products)->get();

        foreach ($products as $product) {
            $product->promo = null;
            $product->fdate = null;
            $product->tdate = null;
            $product->save();
        }

        return redirect()->back()->with('success', 'Промоциите на ' . $products->count() . ' продукта бяха премахнати');
    }

    public function remove(Request $request)
    {
        $products_ids = $request->products;
        $all_ok = true;
        foreach ($products_ids as $product) {
            $product = Item::withoutGlobalScopes()->findOrFail($product);
            if ($product) {
                $product_controller = new ProductController(new ItemService($this->emagService));
                $product_controller->destroy($product);
            } else {
                $all_ok = false;
            }
        }
        return $all_ok ? redirect()->route('admin.products.index')->with('success', 'Продуктите бяха изтрити.') : redirect()->route('admin.orders.index')->with('success', 'Не всички продукти бяха изтрити.');
    }

    public function clone(Request $request)
    {
        if ($request->products) {
            foreach ($request->products as $item) {
                $item = Item::withoutGlobalScopes()->find($item);
                if ($item) {
                    $itemService = new ItemService($this->emagService);
                    $item_controller = new ProductController($itemService);
                    $item_controller->clone($item);
                }
            }
        }
        return redirect()->back();
    }

    public function emagSend(Request $request)
    {
        if ($request->products) {
            $error_list = '';
            foreach ($request->products as $item) {
                $item = Item::withoutGlobalScopes()->find($item);
                if ($item) {
                    $response = $this->emagService->uploadProduct($item);
                    if (isset($response) && $response['isError'] == true) {
                        $error_list .= $item->name . ' - ' . $response['messages'][0] . '/\n';
                    } else {
                        $item->emag = 1;
                        $item->save();
                    }
                }
            }
        }
        if (!blank($error_list)) {
            return redirect()->back()->with('error', $error_list);
        }
        return redirect()->back()->with('success', 'Продуктите са успешно подадени към EMAG');
    }
}
