<?php

namespace App\Http\Controllers;

use App\Models\Item;
use App\Models\ItemType;
use App\Models\OrderFast;
use App\Notifications\NewFastOrderNotification;
use App\Traits\Settings;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Notification;

class OrderController extends Controller
{
    use Settings;

    public function fast(Request $request)
    {
        // TODO extract mail logic and body in the notification class
        if (!empty($request->id) && !empty($request->name) && !empty($request->phone) && $request->quantity > 0) {
            $names = explode(' ', $request->name);
            if(count($names) < 2){
                return redirect()->back()->with('error', 'Моля въведете поне 2 имена.');
            }
            $options = json_decode($request->options, true);
            $item = Item::findOrFail($request->id);

            $body = '<h3 style="display:block; font-family:Arial, Helvetica, sans-serif; font-size:24px; color:#c30027; text-decoration:none; text-align:left; vertical-align:top; line-height:33px; padding:0px; margin:0px;">Бърза поръчка</h3><br /><br /><strong style="color:#000000; text-decoration:none;">' . $request->person . '</strong> с телефонен номер <strong style="color:#000000; text-decoration:none;">' . $request->number . '</strong> желае да закупи продукт: <br /><br /><a href="' . route('items.show', $item->url) . '" style="color:#c30027; text-decoration:none;">' . $item->name . '</a>' . ((!empty($item->code)) ? '<strong> [' . $item->code . ']</strong>' : '') . '<br />';

            $optionsSql = null;
            if (!empty($request->options) && $request->options != '[]') {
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
            Notification::route('mail', $this->getSettings('email')['send']['mail'])->notify(new NewFastOrderNotification($request->number, $body));
            return redirect()->back()->with('success', 'Вашата поръчка беше изпратена успешно. Ще се свържем с Вас в най-кратък срок.');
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
