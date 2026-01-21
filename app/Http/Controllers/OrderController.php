<?php

namespace App\Http\Controllers;

use App\Http\Requests\FastOrderRequest;
use App\Models\Item;
use App\Models\ItemType;
use App\Models\OrderFast;
use App\Notifications\NewFastOrderNotification;
use App\Traits\Settings;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Notification;
use Debugbar;

class OrderController extends Controller
{
    use Settings;
    const OFFICE_IP = '130.204.77.144';

    public function fast(Request $request)
    {

        $recaptcha = new \App\Libraries\Recaptcha;
        $response = $recaptcha->verify($request->recaptcha);
        if (!$response->success) {
            return redirect()->back()->with('error', 'Възникна грешка - reCaptcha');
        }


        if (!empty($request->id) && !empty($request->name) && !empty($request->phone) && $request->quantity > 0) {
            $names = explode(' ', $request->name);
            if (count($names) < 2) {
                return redirect()->back()->with('error', 'Моля въведете поне 2 имена.');
            }
            $item = Item::findOrFail($request->id);
            $body = '<h3 style="display:block; font-family:Arial, Helvetica, sans-serif; font-size:24px; color:#c30027; text-decoration:none; text-align:left; vertical-align:top; line-height:33px; padding:0px; margin:0px;">Бърза поръчка</h3><br /><br /><strong style="color:#000000; text-decoration:none;">' . $request->name . '</strong> с телефонен номер <strong style="color:#000000; text-decoration:none;">' . $request->phone . '</strong> желае да закупи продукт: <br /><br /><a href="' . route('items.show', $item->url) . '" style="color:#c30027; text-decoration:none;">' . $item->name . '</a>' . ((!empty($item->code)) ? '<strong> [' . $item->code . ']</strong>' : '') . '<br />';

            $optionsSql = null;
            if ((!empty($request->options) && $request->options != '[]') || !empty($request->colors)) {
                $options = explode(',', $request->options);
                if (isset($request->colors)) {
                    array_push($options, $request->colors);
                }
                $optionsSql = serialize($options);

                foreach ($options as $get) {
                    $type = ItemType::find($get);
                    if ($type) {
                        $body .= '<br />' . (($type->class == 1) ? 'Цвят: ' : $type->value . ': ') . '<strong style="color:#000000; text-decoration:none;">' . $type->name . '</strong>';
                    }
                }
            }

            $orderFast = new OrderFast;
            $orderFast->item = $item->id;
            $orderFast->quantity = $request->quantity;
            $orderFast->options = $optionsSql;
            $orderFast->name = $request->name;
            $orderFast->phone = $request->phone;
            $orderFast->email = $request->email;
            $orderFast->address = $request->address;
            $orderFast->date = time();
            $orderFast->save();

            // Mail to maxauto
            try {
                Notification::route('mail', $this->getSettings('email')['send']['mail'])->notify(new NewFastOrderNotification($request->number, $body));
            } catch (\Throwable $e) {
                Log::error('Failed to send fast order notification email', [
                    'order_fast_id' => $orderFast->id,
                    'error' => $e->getMessage(),
                ]);
            }
            return redirect()->back()->with([
                'success' => 'Вашата поръчка беше изпратена успешно. Ще се свържем с Вас в най-кратък срок.',
                'fast_order' => $orderFast
            ]);
        }

        return redirect()->back()->with('error', 'Възникна грешка. Моля опитайте по-късно.');
    }

    public function success($item_id)
    {
        $order = OrderFast::where('item', $item_id)->orderBy('id', 'desc')->first();
        $item = Item::findOrFail($item_id);
        if ($order && $item) {
            $price = $item->getFinalPrice() * $order->quantity;
            return view('checkout.success_fast_order', compact('order', 'price', 'item'));
        }
        return redirect()->back()->with('error', "Възникна грешка. Моля опитайте по-късно.");
    }
}
