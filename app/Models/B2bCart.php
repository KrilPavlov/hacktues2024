<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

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
        // TODO check if product exists
        dd($content);
        // TODO add the product to the content
        // TODO save the content
    }

    public function setContent($content)
    {
        $this->content = serialize($content);
    }

    public function getContent()
    {
        return collect(unserialize($this->content));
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

    public function clear()
    {
        $this->setContent([]);
    }
}
