<?php

namespace App\Http\Controllers;

use App\Models\Guaranty;
use App\Notifications\GuarantyNotification;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\Log;


class GuarantyController extends Controller
{
    public function store(Request $request)
    {
        $data = $request->all();
        if (!$request->filled('check')) {
            return redirect()->back()->with('error', 'Моля прочетете общите условия.');
        }
        if ($data['g-recaptcha-response']) {
        $validatedData = $request->validate(
            [
                'reason' => 'required',
                'name' => 'required',
                'phone' => 'required',
                'mail' => 'required',
                'number' => 'required',
                'item' => 'required',
                'codenumber' => 'required',
                'reason_text' => 'required',
                'date' => 'required'
            ],
            [
                'reason.required' => 'Не сте посочили причина.',
                'name.required' => 'Не сте посочили име.',
                'phone.required' => 'Не сте посочили телефон',
                'mail.required' => "Не сте посочили E-mail адрес",
                'number.required' => "Не сте посочили номер на поръчка",
                'item.required' => 'Не сте посочили име на продукта',
                'codenumber.required' => 'Не сте посочили код на продукта',
                'reason_text.required' => "Не сте описали причина",
                'date.required' => 'Въведете дата на покупка'
            ]
        );
        $return = new Guaranty;
        $return->reason = $data['reason'];
        $return->name = $data['name'];
        $return->company = $data['company'];
        $return->phone = $data['phone'];
        $return->mail = $data['mail'];
        $return->time = $data['date'];
        $return->number = $data['number'];
        $return->item = $data['item'];
        $return->code = $data['codenumber'];
        $return->text = $data['reason_text'];
        $return->date = Carbon::now()->timestamp;
        $return->save();
        $data['reason'] = $this->getReasons()[$data['reason']];

        try {
            Notification::route('mail', $this->getSettings('email')['send']['mail'])->notify(new GuarantyNotification($data));
        } catch (\Throwable $e) {
            Log::error('Failed to send guaranty notification email', [
                'guaranty_id' => $return->id,
                'error' => $e->getMessage(),
            ]);
        }
        return redirect()->back()->with('success', 'Вашата заявка е приета.');
        }
        return redirect()->back()->with('error', 'Моля въведете код за сигурност.');
    }

    private function getReasons()
    {
        return
            [
                1 => 'Грешен продукт',
                2 => 'Грешка в поръчката',
                3 => 'Друга (моля, дайте детайли)',
                4 => 'Не работи',
                5 => 'С дефект (моля, дайте детайли)'
            ];
    }
}
