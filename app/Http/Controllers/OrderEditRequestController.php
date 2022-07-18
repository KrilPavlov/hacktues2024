<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\OrderEditRequest;
use Illuminate\Http\Request;

class OrderEditRequestController extends Controller
{
    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request, Order $order)
    {
        $orderEditRequest = new OrderEditRequest;
        $orderEditRequest->order()->associate($order);
        $orderEditRequest->message = $request->message;
        $orderEditRequest->save();

        return redirect()->back()->with('success', 'Заявката за редакция е изпратена');
    }
}
