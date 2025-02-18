<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\Request;

class CheckLockedOrderStatus extends Controller
{
    public function __invoke(Order $order)
    {
        $lockHolder = $order->lockHolder;
        return response()->json([
           'orderIsLocked' => $order->isLocked(),
            'lockedByAuth' => $lockHolder && $lockHolder->id === auth()->id(),
            'lockedBy' => $lockHolder ? $lockHolder->getFullName() : null
        ]);
    }
}
