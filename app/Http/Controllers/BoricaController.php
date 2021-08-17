<?php

namespace App\Http\Controllers;

use App\Library\TrustedShop;
use App\Mail\NewOrderClientMail;
use App\Mail\NewOrderMail;
use App\Models\Order;
use App\Models\Status;
use App\Modules\Contacts\Models\Contacts;
use App\Modules\Shop\Models\Basket;
use App\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class BoricaController extends Controller
{
    private $errorMessages = [
        '-1' => 'В заявката не е попълнено задължително поле',
        '-2' => 'Заявката съдържа поле с некоректно име',
        '-3' => 'Авторизационният хост не отговаря или форматът на отговора е неправилен',
        '-4' => 'Няма връзка с авторизационният хост',
        '-9' => 'Грешна дата на валидност на картата',
        '-12' => 'Грешен идентификатор на търговец',
        '-15' => 'Грешка в поле "RRN" в заявката',
        '-17' => 'Отказан достъп до платежния сървър',
        '-19' => 'Грешка в искането за автентикация или неуспешна автентикация',
        '-20' => 'Разрешената разлика времето на сървъра на търговеца и e-Gateway сървъра е надвишена',
        '-21' => 'Транзакцията вече е била изпълнена',
        '-24' => 'Заявката съдържа стойности за полета, които не могат да бъдат обработени. Например валутата е различна от валутата на терминала',
        '-25' => 'Транзакцията е отказана (напр. от картодържателя)',
        '-27' => 'Неправилно име на търговеца',
        '-32' => 'Дублирана/отказана транзакция',
        '01' => 'Refer to card issuer',
        '04' => 'PICK UP',
        '05' => 'Do not Honour',
        '06' => 'Error',
        '12' => 'Invalid transaction',
        '13' => 'Invalid amount',
        '14' => 'No such card',
        '15' => 'No such issuer',
        '17' => 'Customer cancellation',
        '30' => 'Format error',
        '35' => 'Pick-up, card acceptor contact acquirer',
        '36' => 'Pick up, card restricted',
        '37' => 'Pick up, call acquirer security',
        '38' => 'Pick up, Allowable PIN tries exceeded',
        '39' => 'No credit account',
        '40' => 'Requested function not supported',
        '41' => 'Pick up, lost card',
        '42' => 'No universal account',
        '43' => 'Pick up, stolen card',
        '54' => 'Expired card / target',
        '55' => 'Incorrect PIN',
        '56' => 'No card record',
        '57' => 'Transaction not permitted to cardholder',
        '58' => 'Transaction not permitted to terminal',
        '59' => 'Suspected fraud',
        '85' => 'No reason to decline',
        '88' => 'Cryptographic failure',
        '89' => 'Authentication failure',
        '91' => 'Issuer ot switch is inoperative',
        '95' => 'Reconcile error/ Auth not found',
        '96' => 'System malfunction'
    ];

    public function pay(Request $request)
    {
        // verify response
        $validPayment = $this->verifyResponse($request);

        // get the basket
        $orderNumber = ltrim($request->ORDER, '0');
        $order = Order::find($orderNumber);

        if ($validPayment) {
            // finish the order
            $status = Status::where('type', 6)->first();
            $bank = $request->all();

            if ($status) {
                $order->status = $status->id;
                $order->bank = serialize($bank);
                $order->save();
            }

            // redirect to success
//            return redirect()->route('basket.success', $basket->id);

            // show success view
            return view('checkout.borica_success', [
                'order' => $order,
                'action' => $request->ACTION,
                'card' => $request->CARD,
                'rrn' => $request->RRN,
                'int_ref' => $request->INT_REF
            ]);
        }

        // redirect with errors
//        Log::debug('Borica error: '. json_encode($request->all()));
        $message = 'Възникна грешка при плащането.';
        if ($request->has('STATUSMSG')) {
            $message = $request->STATUSMSG;
        } else {
            if (array_key_exists($request->RC, $this->errorMessages)) {
                $message = $this->errorMessages[$request->RC];
            }
        }

        return redirect()->route('basket.delivery')->withErrors([$message]);
    }

    private function verifyResponse(Request $request)
    {
        $ACTION = strlen($request->ACTION) > 0 ? strlen($request->ACTION).$request->ACTION : "-";
        $RC = strlen($request->RC) > 0 ? strlen($request->RC).$request->RC : "-";
        $APPROVAL = strlen($request->APPROVAL) > 0 ? strlen($request->APPROVAL).$request->APPROVAL : "-";
        $TERMINAL = strlen($request->TERMINAL) > 0 ? strlen($request->TERMINAL).$request->TERMINAL : "-";
        $TRTYPE = strlen($request->TRTYPE) > 0 ? strlen($request->TRTYPE).$request->TRTYPE : "-";
        $AMOUNT = strlen($request->AMOUNT) > 0 ? strlen($request->AMOUNT).$request->AMOUNT : "-";
        $CURRENCY = strlen($request->CURRENCY) > 0 ? strlen($request->CURRENCY).$request->CURRENCY : "-";
        $ORDER = strlen($request->ORDER) > 0 ? strlen($request->ORDER).$request->ORDER : "-";
        $RRN = strlen($request->RRN) > 0 ? strlen($request->RRN).$request->RRN : "-";
        $INT_REF = strlen($request->INT_REF) > 0 ? strlen($request->INT_REF).$request->INT_REF : "-";
        $PARES_STATUS = strlen($request->PARES_STATUS) > 0 ? strlen($request->PARES_STATUS).$request->PARES_STATUS : "-";
        $ECI = strlen($request->ECI) > 0 ? strlen($request->ECI).$request->ECI : "-";
        $TIMESTAMP = strlen($request->TIMESTAMP) > 0 ? strlen($request->TIMESTAMP).$request->TIMESTAMP : "-";
        $NONCE = strlen($request->NONCE) > 0 ? strlen($request->NONCE).$request->NONCE : "-";
        // data & p_sign
        $DATA = $ACTION.$RC.$APPROVAL.$TERMINAL.$TRTYPE.$AMOUNT.$CURRENCY.$ORDER.$RRN.$INT_REF.$PARES_STATUS.$ECI.$TIMESTAMP.$NONCE;
        $DATA = rtrim($DATA,"-"); // Fix FW: update Borica EMV 3DS ver 2.2 from 22.10.2020
        // Сигнатура
        $P_SIGN = hex2bin($request->P_SIGN);

        $public_key = $this->getCertificate();

        // Подписване на съобщението с цифров сертификат
        $public_key_id = openssl_get_publickey($public_key);
        $ssl_verification = openssl_verify($DATA, $P_SIGN, $public_key_id, OPENSSL_ALGO_SHA256);
        openssl_free_key($public_key_id);

        // Проверка за валидност?
        if($ssl_verification != 1) {
            // Log error
            Log::debug('Borica error: '. json_encode($request->all()));
            return redirect()->route('basket.delivery')->withErrors(['SSL Verification Error!']);
        }

        Log::debug('Borica response: '. json_encode($request->all()));
        return $request->RC == "00";
    }

    /**
     * Read a key / certificate file and return its contents.
     *
     * @return string
     */
    private function getCertificate()
    {
        $cert = config('borica.public_certificate');
        $read = Storage::disk('certificates')->get($cert);

        return $read;
    }
}
