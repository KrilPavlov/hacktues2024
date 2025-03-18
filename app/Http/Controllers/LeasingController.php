<?php

namespace App\Http\Controllers;

use App\Libraries\TBI\TBI;
use App\Models\Item;
use App\Models\ItemType;
use Gloudemans\Shoppingcart\Facades\Cart;
use Illuminate\Http\Request;

class LeasingController extends Controller
{
    public function getTbiVariants(Request $request)
    {
        $item = Item::find($request->item_id);
        if ($item) {
            $tbi = new TBI($item);
            return response()->json(['success' => true, 'data' => $tbi->getCalculation($request->price)]);
        }else{
            $tbi = new TBI;
            return response()->json(['success' => true, 'data' => $tbi->getCalculation($request->price)]);
        }
    }

    public function tbiFormSubmit(Request $request)
    {
        if ($request->item_id) {
            $item = Item::find($request->item_id);
            $item_color = null;
            $all_characteristics = null;
            $quantity = $request->quantity ?? 1;
            $down_payment = $request->downPayment;
            $leasing_scheme = $request->month;
            $price = $item->getFinalPrice();
            if ($request->characteristicId || $request->typeId) {
                $req_types = $request->typeId ?? [];
                $req_characteristics = $request->characteristicId ?? [];
                $all_characteristics = array_merge($req_types, $req_characteristics);
                $all_characteristics = ItemType::whereIn('id', $all_characteristics)->get();
                $price += $all_characteristics->sum();
            }
            if ($request->colorId) {
                $item_color = ItemType::where('id', $request->colorId)->first();
                $price += $item_color->price;
            }
            if ($request->accessoriesId) {
                $accessories = Item::whereIn('id', $request->accessoriesId)->get();
                foreach ($accessories as $accessory) {
                    Cart::add($accessory->id, $accessory->name, 1, $price, $accessory->delivery, [
                        'image' => $accessory->getImagePath('Small'),
                        'weight' => $accessory->delivery,
                        'original_price' => $accessory->price,
                        'code' => $accessory->code
                    ]);
                }
            }
            Cart::add($item->id, $item->name, $quantity, $price, $item->delivery, [
                'image' => $item->getImagePath('Small'),
                'weight' => $item->delivery,
                'types' => $all_characteristics,
                'color' => $item_color,
                'original_price' => $item->price,
                'code' => $item->code
            ]);
        }

        return response()->json(['success' => true, 'link' => route('checkout', ['bank_leasing' => 'tbi', 'down_payment' => $down_payment, 'leasing_scheme' => $leasing_scheme])]);
    }

    
}
