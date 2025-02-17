<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\Request;

class UnlockOrderController extends Controller
{
    public function __invoke(Order $order)
    {
        $order->unlock();
        logger('Unlock order from front-end');
        return response()->json('order is unlocked from the controller' . $order->number);
    }
}
