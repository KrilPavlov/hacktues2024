<?php

namespace App\Http\Controllers;

use App\Models\Setting;
use App\Models\State;
use App\Notifications\ContactNotification;
use App\Notifications\NewFastOrderNotification;
use App\Traits\Settings;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Notification;

class ContactController extends Controller
{
    use Settings;

    public function index()
    {
        $emails = Setting::where('name', 'email')->first();
        $emails = unserialize($emails->value);

        $phones = Setting::where('name', 'phone')->first();
        $phones = unserialize($phones->value);

        $social = Setting::where('name', 'social')->first();
        $social = unserialize($social->value);

        if(!empty($phones['call'])) $phone = $phones['call'];
        elseif(!empty($phones['gsm'])) $phone = $phones['gsm'];
        elseif(!empty($phones['stationary'])) $phone = $phones['stationary'];
        elseif(!empty($phones['fax'])) $phone = $phones['fax'];

        if(!empty($emails['send']['mail'])) $email = $emails['send']['mail'];
        elseif(!empty($emails['sales']['mail'])) $email = $emails['sales']['mail'];
        elseif(!empty($emails['support']['mail'])) $email = $emails['support']['mail'];
        elseif(!empty($emails['deliveries']['mail'])) $email = $emails['deliveries']['mail'];

        $states = State::orderBy('name')->get();

        return view('contacts.contacts', compact("email", "phones", "phone", "emails", "social", "states"));
    }

    public function store(Request $request)
    {
//        dd($request->all());

        /*$recaptcha = new \App\Libraries\Recaptcha;
        $response = $recaptcha->verify($request->input('g-recaptcha-response'));
        if (!$response->success) {
            Log::debug('Recaptcha error');
            return redirect()->back()->with('error', 'Възникна грешка');
        }*/
        /*if (!$request->input('g-recaptcha-response')) {
            Log::debug('Recaptcha error');
            return redirect()->back()->with('error', 'Възникна грешка');
        }*/

        if($request->theme == 1){
            if($request->subject == 1) $title = 'Продукти | Запитване за продукт';
            elseif($request->subject == 2) $title = 'Продукти | Промоционални продукти';
            elseif($request->subject == 3) $title = 'Продукти | Нови продукти';
            elseif($request->subject == 4) $title = 'Продукти | Поръчване на продукт';
            else $title = 'Продукти | Друго | ' . $request->other;
        } else if($request->theme == 2){
            if($request->subject == 1) $title = 'Поръчки | Запитване за поръчка';
            elseif($request->subject == 2) $title = 'Поръчки | Запитване за доставка';
            elseif($request->subject == 3) $title = 'Поръчки | Проблем с поръчка';
            elseif($request->subject == 4) $title = 'Поръчки | Проблем с доставка';
            else $title = 'Поръчки | Друго | ' . $request->other;
        } else if($request->theme == 3){
            if($request->subject == 1) $title = 'Профил | Проблеми с профила';
            elseif($request->subject == 2) $title = 'Профил | Закриване на профил' ;
            elseif($request->subject == 3) $title = 'Профил | Откраднат профил';
            elseif($request->subject == 4) $title = 'Профил | Помощ за профила';
            else $title = 'Профил | Друго | ' . $request->other;
        } else if($request->theme == 4){
            if($request->subject == 1) $title = 'Рекламации | Повреден продукт';
            elseif($request->subject == 2) $title = 'Рекламации | Объркан продукт';
            elseif($request->subject == 3) $title = 'Рекламации | Замяна на продукт';
            elseif($request->subject == 4) $title = 'Рекламации | Връщане на продукт';
            else $title = 'Рекламации | Друго | ' . $request->other;
        } else {
            if($request->subject == 1) $title = 'Проблеми | С продуктите';
            elseif($request->subject == 2) $title = 'Проблеми | С поръчка';
            elseif($request->subject == 3) $title = 'Проблеми | С профила';
            elseif($request->subject == 4) $title = 'Проблеми | Със сайта';
            else $title = 'Проблеми | Друго | ' . $request->other;
        }

        // Disable product questions
        if ($request->theme == 1 && $request->subject == 1) {
            return redirect()->back();
        }

        // Mail to maxauto
        Notification::route('mail', $this->getSettings('email')['send']['mail'])->notify(new ContactNotification($title, $request->email, $request->name, $request->all()));

        return redirect()->back()->with('success', 'Запитването е успешно изпратено!');
    }
}
