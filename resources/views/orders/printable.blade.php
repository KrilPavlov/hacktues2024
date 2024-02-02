<!doctype html>
<html lang="bg">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
    <title>Поръчка номер: {{ $order->number }}</title>
</head>

<body>
    <h1 style="width:245px; height:50px; display:block; text-align:left; padding:0px; margin:0px;">
        <img src="{{ public_path('images/maxauto.png') }}" width="245px" height="50px" border="0" alt="{{ config('app.name') }}" style="border:0px;" />
    </h1><br />

    <table width="100%" border="0" cellspacing="0" cellpadding="20px">
        <tr>
            <td width="55%" align="left" valign="top" colspan="2" style="font-size:14px; color:#000000; text-decoration:none; text-align:left; vertical-align:top; line-height:20px; padding:0px 0px 60px 50px; margin:0px;">
                Получател<br />
                <h2 style="font-size:18px; color:#111111; text-decoration:none; line-height:20px; padding:0px; margin:0px;">{{ $order->orderUser->name }} {{ $order->orderUser->surname }}</h2>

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

            <td width="45%">
                Поръчка: <br />
                <h2 style="font-size:16px; color:#111111; text-decoration:none;  padding:0px; margin:0px;">{{ $order->number }}</h2><br />
                <h4 style="font-size:14px; color:#111111; text-decoration:none;  padding:0px; margin:0px;">Дата: {{ strftime("%d.%m.%Y %H:%M", $order->date) }}</h4>
                <h2 style="font-size:14px; color:#111111; text-decoration:none;  padding:0px; margin:0px;"> Тотал: <b>{{ number_format($order->amount, 2) }} лв.</b></h2>
            </td>
        </tr>
    </table>

    <table width="100%" border="0" cellspacing="0" cellpadding="20px">
        <tr>
            <td width="55%">
                <table width="100%" border="0" cellspacing="0" cellpadding="20px">
                    <tr>
                        <strong><span style="background-color: #CCCCCC; color: #FFFFFF; padding: 5px;">Данни за доставка: </span></strong>
                    </tr>
                    <tr> <span style="font-size:12px; color:#000000; text-decoration:none; text-align:left; line-height:20px; padding:10px; margin:0px;">{{$order->getOrderDeliveryDetails()}}</span></tr>

                </table>
            </td>
            <td width="45%">
                <table width="100%" border="0" cellspacing="0" cellpadding="20px">

                    <tr>
                        <strong><span style="background-color: #CCCCCC; color: #FFFFFF; padding: 5px;">Метод на плащане: </span></strong>
                    </tr>
                    <tr>
                        @switch($order->payment)
                        @case(1)
                        Плащане при доставка
                        <span style="font-size:12px; color:#000000; text-decoration:none; text-align:left; line-height:20px; padding:10px; margin:0px;">Плащане при доставка
                            @break

                            @case(2)
                            <span style="font-size:12px; color:#000000; text-decoration:none; text-align:left; line-height:20px; padding:10px; margin:0px;">Банков превод
                                @break

                                @case(3)
                                <span style="font-size:12px; color:#000000; text-decoration:none; text-align:left; line-height:20px; padding:10px; margin:0px;">Чрез системата на PayPal
                                    @break

                                    @case(4)
                                    <span style="font-size:12px; color:#000000; text-decoration:none; text-align:left; line-height:20px; padding:10px; margin:0px;">Кредитна или дебитна карта
                                        @break

                                        @case(5)
                                        <span style="font-size:12px; color:#000000; text-decoration:none; text-align:left; line-height:20px; padding:10px; margin:0px;">През офис на EasyPay
                                            @break

                                            @default
                                            <span style="font-size:12px; color:#000000; text-decoration:none; text-align:left; line-height:20px; padding:10px; margin:0px;">Плащане при доставка
                                                @endswitch
                    </tr>
                </table>
            </td>
        </tr style="margin-bottom: 5px;">
    </table>
    <div class="separator border-5 my-10"></div>

    @foreach($order->itemsRelation as $orderItem)
    <h5 style="font-size:14px; color:#333333; text-decoration:none; font-weight:normal; text-transform:uppercase; padding:0px; margin:0px;">{{ $loop->iteration }}. {{ $orderItem->getItemName() }}</h5>
    <table width="100%" border="0" cellpadding="0" cellspacing="5px" align="left" valign="middle" style="font-size:13px; color:#000000; text-decoration:none; text-align:left; vertical-align:middle; line-height:20px; padding:0px; margin:0px;">
        <tr>
            <td width="40%" bgcolor="#e9eaeb" style="background-color:#e9eaeb; font-size:13px; color:#666666; text-decoration:none; text-align:left; vertical-align:middle; line-height:20px; padding:10px; margin:0px;">
                {{ $orderItem->itemRelation->code }} {!! $orderItem->getItemOptions() !!}
            </td>
            <td width="15%" bgcolor="#e9eaeb" style="background-color:#e9eaeb; font-size:13px; color:#666666; text-decoration:none; text-align:center; vertical-align:middle; line-height:20px; padding:10px; margin:0px;">{{ number_format($orderItem->price, 2) }} лв.</td>
            <td width="7%" bgcolor="#e9eaeb" style="background-color:#e9eaeb; font-size:13px; color:#666666; text-decoration:none; text-align:center; vertical-align:middle; line-height:20px; padding:10px; margin:0px;">{{ $orderItem->quantity }}</td>
            <td width="20%" bgcolor="#e9eaeb" style="background-color:#e9eaeb; font-size:13px; color:#666666; text-decoration:none; text-align:center; vertical-align:middle; line-height:20px; padding:10px; margin:0px;"><strong>{{ $orderItem->getTotalPrice() }} лв.</strong></td>
        </tr>
    </table>
    @endforeach
    <table width="100%" border="0" cellspacing="0" cellpadding="20px" style="margin-top: 10px;">
        <tr>
            <td width="55%">

                <table>
                    <tr>
                        <strong><span style="background-color: #CCCCCC; color: #FFFFFF; padding: 5px;">Съобщение: </span></strong>
                    </tr>
                    <tr style="margin-bottom: 10px;">
                        @if($order->message)
                        <span style="font-size:12px; color:#000000; text-decoration:none; text-align:left; line-height:20px; padding:10px; margin:0px;">{{$order->message}}</span>
                        @else
                        <span style="font-size:12px; color:#000000; text-decoration:none; text-align:left; line-height:20px; padding:10px; margin:0px;">/празно/</span>
                        @endif
                    </tr>
                    <tr>
                        <strong><span style="background-color: #CCCCCC; color: #FFFFFF; padding: 5px;">Бележки: </span></strong>
                    </tr>
                    <tr>
                        @if($order->admin_note)
                        <span style="font-size:12px; color:#000000; text-decoration:none; text-align:left; line-height:20px; padding:10px; margin:0px;">{{$order->admin_note}}</span>
                        @else
                        <span style="font-size:12px; color:#000000; text-decoration:none; text-align:left; line-height:20px; padding:10px; margin:0px;">/празно/</span>
                        @endif
                    </tr>
                </table>
            </td>
            <td align="right" valign="top" style="padding:30px 0px 40px 50px; margin:0px;">
                <table width="100%" border="0" cellpadding="0" cellspacing="0">
                    <tr>
                        <td style="font-size:13px; color:#000000; text-decoration:none; text-align:center; vertical-align:top; line-height:20px; padding:5px;">Обща сума:</td>
                        <td style="font-size:13px; color:#000000; text-decoration:none; text-align:center; vertical-align:top; line-height:20px; padding:5px;"><strong>{{ $order->getProductsTotal() }} лв.</strong></td>
                    </tr>
                    <tr>
                        <td style="font-size:13px; color:#000000; text-decoration:none; text-align:center; vertical-align:top; line-height:20px; padding:5px;">Доставка:</td>
                        <td style="font-size:13px; color:#000000; text-decoration:none; text-align:center; vertical-align:top; line-height:20px; padding:5px;"><strong>{{ number_format($deliveryPrice, 2) }} лв.</strong></td>
                    </tr>
                    <tr>
                        <td style="font-size:13px; color:#000000; text-decoration:none; text-align:center; vertical-align:top; line-height:20px; padding:5px;">ДДС 20% (включено):</td>
                        <td style="font-size:13px; color:#000000; text-decoration:none; text-align:center; vertical-align:top; line-height:20px; padding:5px;"><strong>{{ number_format(round($order->amount - ($order->amount/1.2), 2), 2) }} лв.</strong></td>
                    </tr>
                    <tr>
                        <td colspan="2">&nbsp;</td>
                    </tr>
                    <tr>
                        <td bgcolor="#CCCCCC" style="background-color:#CCCCCC; font-size:13px; color:#FFFFFF; text-decoration:none; text-align:center; vertical-align:top; line-height:20px; padding:5px;">Крайно салдо</td>
                        <td bgcolor="#CCCCCC" style="background-color:#CCCCCC; font-size:13px; color:#FFFFFF; text-decoration:none; text-align:center; vertical-align:top; line-height:20px; padding:5px;"><strong>{{ number_format($order->amount, 2) }} лв.</strong></td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>

</body>

</html>