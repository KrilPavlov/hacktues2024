<!doctype html>
<html lang="bg">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
    <title>Поръчка номер: {{ $order->number }}</title>
</head>

<body>
    <table width="100%" border="0" cellspacing="0" cellpadding="20px">
        <tr>
            <td align="left" valign="top" colspan="2" style="font-size:14px; color:#000000; text-decoration:none; text-align:left; vertical-align:top; line-height:20px; padding:0px 0px 60px 50px; margin:0px;">
                <h1 style="width:245px; height:50px; display:block; text-align:left; padding:0px; margin:0px;">
                    <img src="{{ public_path('images/maxauto.png') }}" width="245px" height="50px" border="0" alt="{{ config('app.name') }}" style="border:0px;" />
                </h1><br /><br /><br />
                Получател<br />
                <h2 style="font-size:24px; color:#111111; text-decoration:none; line-height:24px; padding:0px; margin:0px;">{{ $order->orderUser->name }} {{ $order->orderUser->surname }}</h2>

                @if($order->billing->company)
                <br /><strong style="color:#000000; text-decoration:none; font-weight:normal;">{{ $order->billing->company }}</strong><br />
                @endif
                @if($order->billing->vat)
                {{ $order->billing->vat }} <br>
                @endif

                @if($order->billing->zip || $order->billing->city || $order->billing->state)
                <br>
                @if($order->billing->zip)
                {{ $order->billing->zip }}&nbsp;
                @endif
                @if($order->billing->city)
                {{ $order->billing->city }}
                @endif

                @if($order->billing->stateRelation)
                , {{ $order->billing->stateRelation->name }}
                @endif
                @endif

                @if($order->billing->address)
                <br>
                {{ $order->billing->address }}
                @endif
                @if($order->orderUser->phone)
                <br>
                {{ $order->orderUser->phone }}
                @endif
                @if($order->orderUser->email)
                <br>
                {{ $order->orderUser->email }}
                @endif
            </td>
            <td align="right" colspan="2" style="font-size:14px; color:#000000; text-decoration:none; text-align:right; vertical-align:top; line-height:16px; padding:25px 50px 10px 0px;">
                <br /><br />Доставчик<br /><br />
                <strong>Паоло ЕООД</strong><br />BG126622996<br /><br />ул."Хасковско шосе" №9<br />6400 Димитровград<br />България<br /><br />
                {{ $email }} <br>
            </td>
        </tr>
        <tr>
            <td width="25%" align="center" valign="middle" bgcolor="#000000" style="background-color:#000000; border-right:10px solid #FFFFFF; font-size:20px; color:#FFFFFF; text-decoration:none; text-align:center; vertical-align:top; line-height:26px; font-weight:bold; text-transform:uppercase; padding:0px; margin:0px; white-space:nowrap;">Ст. разписка</td>
            <td width="35%" align="left" valign="middle" bgcolor="#000000" style="background-color:#000000; font-size:14px; color:#FFFFFF; text-decoration:none; text-align:left; vertical-align:top; line-height:16px; padding:0px; margin:0px;">Тотал //<br /><strong>{{ number_format($order->amount, 2) }} лв. / {{convertInEur($order->amount)}}</strong></td>
            <td width="20%" align="left" valign="middle" bgcolor="#000000" style="background-color:#000000; font-size:14px; color:#FFFFFF; text-decoration:none; text-align:left; vertical-align:top; line-height:16px; padding:0px; margin:0px;">Номер //<br /><strong>{{ $order->number }}</strong></td>
            <td width="20%" align="left" valign="middle" bgcolor="#000000" style="background-color:#000000; font-size:14px; color:#FFFFFF; text-decoration:none; text-align:left; vertical-align:top; line-height:16px; padding:0px; margin:0px;">Дата //<br /><strong>{{ strftime("%d.%m.%Y %H:%M", $order->date) }}</strong></td>
        </tr>
    </table>
    <table width="100%" border="0" cellpadding="0" cellspacing="5px" align="left" valign="middle" style="font-size:13px; color:#000000; text-decoration:none; text-align:left; vertical-align:middle; line-height:20px; padding:0px; margin:0px;">
        <tr>
            <td width="10%" style="font-size:13px; color:#000000; text-decoration:none; text-align:right; vertical-align:middle; line-height:20px; padding:10px; margin:0px;"><strong>#</strong></td>
            <td width="40%" style="font-size:13px; color:#000000; text-decoration:none; text-align:left; vertical-align:middle; line-height:20px; padding:10px; margin:0px;"><strong>Продукти</strong></td>
            <td width="15%" style="font-size:13px; color:#000000; text-decoration:none; text-align:center; vertical-align:middle; line-height:20px; padding:10px; margin:0px;"><strong>Ед. цена</strong></td>
            <td width="15%" style="font-size:13px; color:#000000; text-decoration:none; text-align:center; vertical-align:middle; line-height:20px; padding:10px; margin:0px;"><strong>Количество</strong></td>
            <td width="20%" style="font-size:13px; color:#000000; text-decoration:none; text-align:center; vertical-align:middle; line-height:20px; padding:10px; margin:0px;"><strong>Кр. цена</strong></td>
        </tr>
    </table>
    @foreach($order->itemsRelation as $orderItem)
    <table width="100%" border="0" cellpadding="0" cellspacing="5px" align="left" valign="middle" style="font-size:13px; color:#000000; text-decoration:none; text-align:left; vertical-align:middle; line-height:20px; padding:0px; margin:0px;">
        <tr>
            <td width="10%" bgcolor="#e9eaeb" style="background-color:#e9eaeb; font-size:13px; color:#666666; text-decoration:none; text-align:right; vertical-align:middle; line-height:20px; padding:10px; margin:0px;">{{ $loop->iteration }}</td>
            <td width="40%" bgcolor="#e9eaeb" style="background-color:#e9eaeb; font-size:13px; color:#666666; text-decoration:none; text-align:left; vertical-align:middle; line-height:20px; padding:10px; margin:0px;">
                <h5 style="font-size:14px; color:#333333; text-decoration:none; font-weight:normal; text-transform:uppercase; padding:0px; margin:0px;">{{ $orderItem->getItemName() }}</h5> {{ $orderItem->itemRelation->code }} {!! $orderItem->getItemOptions() !!}
            </td>
            <td width="15%" bgcolor="#e9eaeb" style="background-color:#e9eaeb; font-size:13px; color:#666666; text-decoration:none; text-align:center; vertical-align:middle; line-height:20px; padding:10px; margin:0px; white-space:nowrap">{{ number_format($orderItem->price, 2) }} лв. / {{convertInEur($orderItem->price)}}</td>
            <td width="15%" bgcolor="#e9eaeb" style="background-color:#e9eaeb; font-size:13px; color:#666666; text-decoration:none; text-align:center; vertical-align:middle; line-height:20px; padding:10px; margin:0px;">{{ $orderItem->quantity }}</td>
            <td width="20%" bgcolor="#e9eaeb" style="background-color:#e9eaeb; font-size:13px; color:#666666; text-decoration:none; text-align:center; vertical-align:middle; line-height:20px; padding:10px; margin:0px; white-space:nowrap"><strong>{{ $orderItem->getTotalPrice() }} лв. / {{convertInEur($orderItem->price * $orderItem->quantity)}}</strong></td>
        </tr>
    </table>
    @endforeach
    <table width="100%" border="0" cellspacing="0" cellpadding="20px">
        <tr>
            <td align="left" valign="middle" style="color:#000000; text-decoration:none; text-align:left; vertical-align:middle; line-height:20px; padding:30px 0px 40px 50px; margin:0px;">
                @switch($order->payment)
                @case(1)
                <strong>* Метод на плащане //</strong><br />Плащане при доставка<br /><br />
                @break

                @case(2)
                <strong>* Метод на плащане //</strong><br />Банков превод<br /><br />
                @break

                @case(3)
                <strong>* Метод на плащане //</strong><br />Чрез системата на PayPal<br /><br />
                @break

                @case(4)
                <strong>* Метод на плащане //</strong><br />Кредитна или дебитна карта<br /><br />
                @break

                @case(5)
                <strong>* Метод на плащане //</strong><br />През офис на EasyPay<br /><br />
                @break

                @default
                <strong>* Метод на плащане //</strong><br />Плащане при доставка<br /><br />
                @endswitch

                @if($order->message)
                <strong>* Съобщение //</strong><br>{{ $order->message }}<br><br>
                @endif
            </td>
            <td align="right" valign="top" style="padding:30px 0px 40px 50px; margin:0px;">
                <table width="80%" border="0" cellpadding="0" cellspacing="0">
                    <tr>
                        <td style="font-size:13px; color:#000000; text-decoration:none; text-align:center; vertical-align:top; line-height:20px; padding:5px;">Обща сума:</td>
                        <td style="font-size:13px; color:#000000; text-decoration:none; text-align:center; vertical-align:top; line-height:20px; padding:5px; white-space:nowrap"><strong>{{ $order->getProductsTotal() }} лв. / {{$order->getProductsTotal('EUR')}}</strong></td>
                    </tr>
                    <tr>
                        <td style="font-size:13px; color:#000000; text-decoration:none; text-align:center; vertical-align:top; line-height:20px; padding:5px;">Доставка:</td>
                        <td style="font-size:13px; color:#000000; text-decoration:none; text-align:center; vertical-align:top; line-height:20px; padding:5px; white-space:nowrap"><strong>@if($order->free_delivery) Безплатна @else{{ number_format($deliveryPrice, 2) }} лв./ {{convertInEur($deliveryPrice)}} @endif</strong></td>
                    </tr>
                    <tr>
                        <td style="font-size:13px; color:#000000; text-decoration:none; text-align:center; vertical-align:top; line-height:20px; padding:5px;">ДДС 20% (включено):</td>
                        <td style="font-size:13px; color:#000000; text-decoration:none; text-align:center; vertical-align:top; line-height:20px; padding:5px; white-space:nowrap"><strong>{{ number_format(round($order->amount - ($order->amount/1.2), 2), 2) }} лв. / {{convertInEur(round($order->amount - ($order->amount/1.2), 2))}}</strong></td>
                    </tr>
                    @if($order->admin_discount)
                    <tr>
                        <td style="font-size:13px; color:#000000; text-decoration:none; text-align:center; vertical-align:top; line-height:20px; padding:5px;">Ръчно въведена отстъпка:</td>
                        <td style="font-size:13px; color:#000000; text-decoration:none; text-align:center; vertical-align:top; line-height:20px; padding:5px;"><strong>-{{$order->admin_discount}} лв.</strong></td>
                    </tr>
                    @endif
                    @if($order->getPromocodeName())
                    <tr>
                        <td style="font-size:13px; color:#000000; text-decoration:none; text-align:center; vertical-align:top; line-height:20px; padding:5px;"><div class="fs-7  text-dark">Промокод: {{$order->getPromocodeName()}}</div>
                        </td>
                        <td style="font-size:13px; color:#000000; text-decoration:none; text-align:center; vertical-align:top; line-height:20px; padding:5px; white-space:nowrap"><strong>-{{number_format($order->getPromocodeValue(), 2)}} лв. / {{convertInEur($order->getPromocodeValue())}}</strong></td>
                    </tr>
                    @endif
                    <tr>
                        <td colspan="2">&nbsp;</td>
                    </tr>
                    <tr>
                        <td bgcolor="#000000" style="background-color:#000000; font-size:13px; color:#FFFFFF; text-decoration:none; text-align:center; vertical-align:top; line-height:20px; padding:5px;">Крайно салдо</td>
                        <td bgcolor="#000000" style="background-color:#000000; font-size:13px; color:#FFFFFF; text-decoration:none; text-align:center; vertical-align:top; line-height:20px; padding:5px; white-space:nowrap"><strong>{{ number_format($order->amount, 2) }} лв. / {{convertInEur($order->amount)}}</strong></td>
                    </tr>
                    <tr>
                        <td colspan="2" style="font-size:13px; color:#000000; text-decoration:none; text-align:center; vertical-align:top; line-height:20px; padding:25px 5px 5px 5px;"><br />Съставил<br />MaxAuto24</td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>

</body>

</html>
