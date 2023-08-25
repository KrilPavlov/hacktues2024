<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\OrderEditRequest;
use App\Notifications\NewOrderEditRequestNotification;
use App\Traits\Settings;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Notification;

class OrderEditRequestController extends Controller
{
    use Settings;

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

        Notification::route('mail', config('b2b.email'))->notify(new NewOrderEditRequestNotification($orderEditRequest));
        Notification::route('mail', config('b2b.email_2'))->notify(new NewOrderEditRequestNotification($orderEditRequest));

        return redirect()->back()->with('success', 'Заявката за редакция е изпратена');
    }
}
