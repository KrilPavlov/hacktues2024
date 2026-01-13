<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Log;

class B2bCart extends Model
{
    use HasFactory;

    // Relations
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // Helper functions
    public function add($id, $name = null, $qty = null, $price = null, $weight = 0, array $options = [])
    {
        $b2bCartItem = new B2bCartItem($id, $name, $price, $weight, $options);
        $b2bCartItem->setQuantity($qty);

        $content = $this->getContent();
        // check if product exists
        if ($content->has($b2bCartItem->rowId)) {
            $b2bCartItem->qty += $content->get($b2bCartItem->rowId)->qty;
        }
        // add the product to the content
        $content->put($b2bCartItem->rowId, $b2bCartItem);
        $this->setContent($content);
        $this->save();

        return $b2bCartItem;
    }

    public function setContent($content)
    {
        $this->content = serialize($content);
    }

    public function getContent()
    {
        return collect(unserialize($this->content));
    }

    public function content()
    {
        return $this->getContent();
    }

    public function count()
    {
        return $this->getContent()->sum('qty');
    }

    public function total($decimals = null, $decimalPoint = null, $thousandSeperator = null)
    {
        return $this->numberFormat($this->totalFloat(), $decimals, $decimalPoint, $thousandSeperator);
    }

    public function totalFloat()
    {
        return $this->getContent()->reduce(function ($total, $cartItem) {
            return $total + $cartItem->total;
        }, 0);
    }

    public function originalTotal()
    {
        $originalTotal = 0;

        foreach ($this->getContent() as $rowId => $cartProduct) {
            $originalTotal += $cartProduct->options['original_price']*$cartProduct->qty;
        }

        return $originalTotal;
    }

    public function weight()
    {
        return $this->getContent()->reduce(function ($weight, $cartItem) {
            return $weight + $cartItem->weight * $cartItem->qty;
        }, 0);
    }

    public function clear()
    {
        $this->setContent([]);
        $this->save();
    }

    public function get($rowId)
    {
        $content = $this->getContent();

        if (!$content->has($rowId)) {
            throw new \Exception("The cart does not contain rowId {$rowId}.");
        }

        return $content->get($rowId);
    }

    public function updateItem($rowId, $qty)
    {
        $content = $this->getContent();

        if (!$content->has($rowId)) {
            throw new \Exception("The cart does not contain rowId {$rowId}.");
        }

        $cartItem = $content->get($rowId);
        if(isB2b() && $cartItem){
            $item = Item::withoutGlobalScopes()->find($cartItem->id);
            if($item && $item->hasCartonDiscount()){
                $cartItem->price = priceFormat($item->getFinalPriceB2bFloat($qty));
            }
        }

        $cartItem->qty = $qty;


        if ($rowId !== $cartItem->rowId) {
            $itemOldIndex = $content->keys()->search($rowId);

            $content->pull($rowId);

            if ($content->has($cartItem->rowId)) {
                $existingCartItem = $this->get($cartItem->rowId);
                $cartItem->setQuantity($existingCartItem->qty + $cartItem->qty);
            }
        }

        if ($cartItem->qty <= 0) {
            $this->remove($cartItem->rowId);

            return;
        } else {
            if (isset($itemOldIndex)) {
                $content = $content->slice(0, $itemOldIndex)
                    ->merge([$cartItem->rowId => $cartItem])
                    ->merge($content->slice($itemOldIndex));
            } else {
                Log::debug('cartItem->rowId: '.$cartItem->rowId);
                $content->put($cartItem->rowId, $cartItem);
            }
        }

        $this->setContent($content);
        $this->save();

        return $cartItem;
    }

    public function remove($rowId)
    {
        $content = $this->getContent();

        if (!$content->has($rowId)) {
            // Item doesn't exist, nothing to remove
            return;
        }

        $cartItem = $content->get($rowId);

        $content->pull($cartItem->rowId);

        $this->setContent($content);
        $this->save();
    }

    private function numberFormat($value, $decimals, $decimalPoint, $thousandSeperator)
    {
        if (is_null($decimals)) {
            $decimals = config('cart.format.decimals', 2);
        }

        if (is_null($decimalPoint)) {
            $decimalPoint = config('cart.format.decimal_point', '.');
        }

        if (is_null($thousandSeperator)) {
            $thousandSeperator = config('cart.format.thousand_separator', ',');
        }

        return number_format($value, $decimals, $decimalPoint, $thousandSeperator);
    }
}
