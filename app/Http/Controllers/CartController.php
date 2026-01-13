<?php

namespace App\Http\Controllers;

use App\Models\B2bCart;
use App\Models\DbCart;
use App\Models\Item;
use App\Models\QuantityDiscount;
use Gloudemans\Shoppingcart\Exceptions\InvalidRowIDException;
use Gloudemans\Shoppingcart\Facades\Cart;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class CartController extends Controller
{
    private function getB2bCart()
    {
        // load from DB
        if (B2bCart::where('user_id', Auth::id())->exists()) {
            $cart = B2bCart::where('user_id', Auth::id())->first();
        } else {
            // Only the first time
            $cart = new B2bCart;
            $cart->user()->associate(Auth::user());
            $cart->setContent([]);
            $cart->save();
        }

        return $cart;
    }

    public function get()
    {
        if (isB2b()) {
            $cart = $this->getB2bCart();

            return $this->b2bCartResponse();
        }

        return $this->cartResponse();
    }

    public function add(Request $request, Item $item)
    {
        // try {
        $quantity = 1; // Default quantity is 1
        $in_cart = 0;
        if ($request->quantity && $request->quantity > 0) {
            $quantity = $request->quantity;
        }


        if (isB2b()) {
            if ($request->cartonQuantity) {
                $quantity += $request->cartonQuantity * $item->carton_quantity;
            }
            $cart = $this->getB2bCart();
            $items = $cart->getContent();
            $cart_item = $items->firstWhere('id', $item->id);
            if ($cart_item) {
                $in_cart = $cart_item->qty;
            }

            $curr_warehouse_quantity = Auth::user()->getRelatedWarehouseItemQuantity($item);
            if (!$item->canOrder() || $quantity > $curr_warehouse_quantity - $in_cart) {
                return response()->json(['success' => false, 'message' => 'Недостатъчно количество']);
            }
        } else {
            $cart_item = Cart::content()->first(function ($cartItem) use ($item) {
                return $cartItem->id == $item->id;
            });
            if ($cart_item) {
                $in_cart = $cart_item->qty;
            }
            if ($quantity > $item->quantity - $in_cart) {
                return response()->json(['success' => false, 'message' => 'Недостатъчно количество']);
            }
        }

        $itemTypes = DB::table('items_types')->whereIn('id', $request->type)->get();
        $itemColor = DB::table('items_types')->where('id', $request->color)->first();

        $typesSum = $itemTypes->sum('price');
        if (isB2b()) {
            $price = $item->getFinalPriceB2b(false, $quantity) + $typesSum;
        } else {
            $final_price = $item->getFinalPrice();
                $quantity_discount = $item->getQuantityDiscount($quantity, $final_price);
                $price = ($final_price - $quantity_discount) + $typesSum;
        }
        $price = priceFormat($price);

            // Weight
            if ($item->delivery) {
                $delivery = $item->delivery;
            } else {
                $delivery = 0;
            }

        if (isB2b()) {
            $cart = $this->getB2bCart();

            $cart->add($item->id, $item->name, $quantity, $price, $delivery, [
                'image' => $item->getImagePath('Small'),
                'weight' => $delivery,
                'types' => $itemTypes,
                'color' => $itemColor,
                'original_price' => $item->value,
                'code' => $item->code,
                'price_in_eur' => $price // Post-EUR: no conversion needed
            ]);

            return $this->b2bCartResponse($item->name, $item->id, $price, $item->getCategoryForExport());
        }

        Cart::add($item->id, $item->name, $quantity, $price, $delivery, [
            'image' => $item->getImagePath('Small'),
            'weight' => $delivery,
            'types' => $itemTypes,
            'color' => $itemColor,
            'original_price' => $item->value,
            'code' => $item->code,
            'price_in_eur' => $price // Post-EUR: no conversion needed
        ]);

        return $this->cartResponse($item->name, $item->id, $price, $item->getCategoryForExport());
        // } catch (\Exception $e) {
        //     return response()->json(['success' => false, 'message' => 'Продуктът не може да бъде добавен в количката']);
        // }
    }

    public function remove(Request $request)
    {
        try {
            if (isB2b()) {
                $cart = $this->getB2bCart();

                $cart->remove($request->row_id);

                return $this->b2bCartResponse();
            }

            Cart::remove($request->row_id);

            return $this->cartResponse();
        } catch (InvalidRowIDException $e) {
            // Item doesn't exist, return current cart state
            return isB2b() ? $this->b2bCartResponse() : $this->cartResponse();
        } catch (\Exception $e) {
            // Item doesn't exist (B2bCart), return current cart state
            return isB2b() ? $this->b2bCartResponse() : $this->cartResponse();
        }
    }

    public function removeQty(Request $request)
    {
        try {
            if (isB2b()) {
                $cart = $this->getB2bCart();

                $cartItem = $cart->get($request->row_id);

                $cart->updateItem($request->row_id, --$cartItem->qty);

                return $this->b2bCartResponse();
            }

            $cartItem = Cart::get($request->row_id);

            Cart::update($request->row_id, --$cartItem->qty);

            return $this->cartResponse();
        } catch (InvalidRowIDException $e) {
            // Item doesn't exist, return current cart state
            return isB2b() ? $this->b2bCartResponse() : $this->cartResponse();
        } catch (\Exception $e) {
            // Item doesn't exist (B2bCart), return current cart state
            return isB2b() ? $this->b2bCartResponse() : $this->cartResponse();
        }
    }

    public function addQty(Request $request)
    {
        try {
            if (isB2b()) {
                $cart = $this->getB2bCart();

                $cartItem = $cart->get($request->row_id);

                $curr_item = $cartItem ? Item::find($cartItem->id) : null;
                $curr_warehouse_quantity = Auth::user()->getRelatedWarehouseItemQuantity($curr_item);

                if (!$curr_item || !$curr_item->canOrder() || $cartItem->qty + 1 > $curr_warehouse_quantity) {
                    return response()->json(['success' => false]);
                }
                $cart->updateItem($request->row_id, ++$cartItem->qty);

                return $this->b2bCartResponse();
            }

            $cartItem = Cart::get($request->row_id);

            Cart::update($request->row_id, ++$cartItem->qty);

            return $this->cartResponse();
        } catch (InvalidRowIDException $e) {
            // Item doesn't exist, return current cart state
            return isB2b() ? $this->b2bCartResponse() : $this->cartResponse();
        } catch (\Exception $e) {
            // Item doesn't exist (B2bCart), return current cart state
            return isB2b() ? $this->b2bCartResponse() : $this->cartResponse();
        }
    }

    public function updateQty(Request $request)
    {
        try {
            if (isB2b()) {
                $cart = $this->getB2bCart();
                $items = $cart->getContent();
                $basket_item = isset($items[$request->row_id]) ? $items[$request->row_id] : null;
                $curr_item = $basket_item ? Item::find($basket_item->id) : null;

                if(!$curr_item){
                    return response()->json(['success' => false, 'message' => 'Продуктът не съществува!']);
                }
                $curr_warehouse_quantity = Auth::user()->getRelatedWarehouseItemQuantity($curr_item);

                if (!$curr_item->canOrder() || $request->quantity > $curr_warehouse_quantity) {
                    return response()->json(['success' => false, 'max_quantity' => $curr_warehouse_quantity]);
                }
                $cart->updateItem($request->row_id, $request->quantity);
                return $this->b2bCartResponse();
            }
            $basket_item = Cart::get($request->row_id);
            $curr_item = $basket_item ? Item::find($basket_item->id) : null;
            if ($request->quantity > $curr_item->quantity) {
                return response()->json(['success' => false]);
            }
            Cart::update($request->row_id, $request->quantity);
            return $this->cartResponse();
        } catch (InvalidRowIDException $e) {
            // Item doesn't exist, return current cart state
            return isB2b() ? $this->b2bCartResponse() : $this->cartResponse();
        } catch (\Exception $e) {
            // Item doesn't exist (B2bCart), return current cart state
            return isB2b() ? $this->b2bCartResponse() : $this->cartResponse();
        }
    }

    public function addFavorites(Request $request)
    {
        $items = Auth::user()->favoriteItems;
        $items = $items->filter(function ($item, $key) {
            return $item->canOrder();
        });

        if (isB2b()) {
            $cart = $this->getB2bCart();

            foreach ($items as $item) {
                $price = $item->getFinalPriceB2b();
                $price = priceFormat($price);
                $quantity = 1;

                $cart->add($item->id, $item->name, $quantity, $price, $item->delivery, [
                    'image' => $item->getImagePath('Small'),
                    'weight' => $item->delivery,
                    'types' => collect([]),
                    'color' => null,
                    'original_price' => $item->value
                ]);
            }
        } else {
            foreach ($items as $item) {
                $price = $item->getFinalPrice();
                $price = priceFormat($price);
                $quantity = 1;

                Cart::add($item->id, $item->name, $quantity, $price, $item->delivery, [
                    'image' => $item->getImagePath('Small'),
                    'weight' => $item->delivery,
                    'types' => collect([]),
                    'color' => null,
                    'original_price' => $item->value
                ]);
            }
        }

        return redirect()->back()->with('success', 'Продуктите бяха добавени в количката');
    }

    private function cartResponse($productName = null, $productId = null, $productPrice = null, $productCategory = null)
    {
        $cartTotal = Cart::total(2, '.', '');

        // Delivery pricess
        $weight = round($this->getTotalWeight(), 2);

        $originalTotal = 0;
        $quantityDiscount = 0;

        $contentProducts = [];
        foreach (Cart::content() as $rowId => $cartProduct) {
            $originalTotal += $cartProduct->options->original_price * $cartProduct->qty;
            $quantityDiscount = $this->getQuantityDiscountValue($cartProduct);
            $contentProducts[$rowId] = ['id' => $cartProduct->id, 'qty' => $cartProduct->qty, 'color' => $cartProduct->options->color, 'types' => $cartProduct->options->types];
        }
        $cartTotal -= $quantityDiscount;

        // Calculate VAT
        $vat = number_format(round($cartTotal / 120, 2), 2, '.', '');
        $vat *= 20;
        $vat = number_format(round($vat, 2), 2, '.', '');
        // Update the cart
        if (isB2b()) {
            $cart = DbCart::where('user', Auth::id())->first();

            if (!$cart) {
                $cart = new DbCart;
                $cart->user = Auth::id();
            }

            $cart->content = serialize($contentProducts);
            $cart->save();
        }

        // get free delivery
        $free = getFree() || hasFreeDelivery();

        return [
            'success' => true,
            'productsCount' => Cart::count(),
            'products' => Cart::content(),
            'total' => priceFormat($cartTotal),
            'total_in_eur' => priceFormat($cartTotal), // Post-EUR: no conversion needed
            'original_total' => priceFormat($originalTotal),
            'original_total_in_eur' => priceFormat($originalTotal), // Post-EUR: no conversion needed
            'quantityDiscount' => priceFormat($quantityDiscount),
            'quantityDiscount_in_eur' => priceFormat($quantityDiscount), // Post-EUR: no conversion needed
            'tax' => $vat,
            'tax_in_eur' => $vat, // Post-EUR: no conversion needed
            'weight' => $weight,
            'addedProductName' => $productName,
            'addedProductId' => $productId,
            'addedProductPrice' => $productPrice,
            'addedProductPrice_in_eur' => $productPrice, // Post-EUR: no conversion needed
            'addedProductCategory' => $productCategory,
            'free' => $free
        ];
    }

    public function getQuantityDiscountModel($cartItem)
    {
        return QuantityDiscount::where('item_id', $cartItem->id)
            ->where('from', '<=', $cartItem->qty)
            ->where('to', '>=', $cartItem->qty)
            ->first();
    }

    public function getQuantityDiscountValue($cartItem): float
    {
        $item = Item::find($cartItem->id);
        if ($item && !$item->hasPromo()) {
            $discount = $this->getQuantityDiscountModel($cartItem);
            if ($discount) {
                if ($discount->is_percent) {
                    $total = $cartItem->price * $cartItem->qty;
                    return $total * ($discount->value / 100);
                }
                return $cartItem->qty * $discount->value;
            }
        }
        return 0;
    }

    private function b2bCartResponse($productName = null, $productId = null, $productPrice = null, $productCategory = null)
    {
        $cart = B2bCart::where('user_id', Auth::id())->first();

        // Calculate VAT
        $cartTotal = $cart->total(2, '.', '');
        $vat = number_format(round($cartTotal / 120, 2), 2, '.', '');
        $vat *= 20;
        $vat = number_format(round($vat, 2), 2, '.', '');

        $free = getFree();

        return [
            'success' => true,
            'productsCount' => $cart->count(),
            'products' => $cart->content(),
            'total' => $cartTotal,
            'original_total' => priceFormat($cart->originalTotal()),
            'tax' => $vat,
            'weight' => $cart->weight(),
            'addedProductName' => $productName,
            'addedProductId' => $productId,
            'addedProductPrice' => $productPrice,
            'addedProductCategory' => $productCategory,
            'free' => $free
        ];
    }

    private function getTotalWeight()
    {
        return Cart::weightFloat();
        /*return Cart::content()->sum(function($item) {
            return $item->options->weight * $item->qty;
        });*/
    }
}
