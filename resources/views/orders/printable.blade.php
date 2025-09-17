<!doctype html>
<html lang="bg">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
    <title>Поръчка номер: {{ $order->number }}</title>
</head>

<body>
    <table width="100%" border="0" cellspacing="0" cellpadding="20px" style="margin-bottom: 30px;">
        <tr>
            <td align="left">
                <h1 style="width:245px; height:50px; display:block; text-align:left; padding:0px; margin:0px;">
                    <img src="{{ public_path('images/maxauto.png') }}" width="245px" height="50px" border="0" alt="{{ config('app.name') }}" style="border:0px;" />
            </td>
            <td align="right">
                <span style="font-size:14px;"><b>Номер на поръчка: </b>{{$order->number }}</span><br>
                <span style="font-size:14px;"><b>Дата: </b>{{strftime("%d.%m.%Y %H:%M", $order->date) }}</span>
            </td>
        </tr>

    </table>

    <table width="100%" border="0" cellspacing="0" cellpadding="20px">
        <tr>
            <td>
                <table width="100%" border="0" cellspacing="0" cellpadding="20px">
                    <tr> <strong><span style="background-color: #858585; color: #FFFFFF; ">Информация за лицето: </span></strong></tr>
                    <tr><span style="font-size:14px;"><b>Име: </b>{{ $order->orderUser->name }} {{ $order->orderUser->surname }}</span></tr>

                    @if($order->orderUser->phone)
                    <tr>
                        <span style="font-size:14px;"><b>Телефон: </b>{{ $order->orderUser->phone }} </span>
                    </tr>
                    @endif
                    @if($order->orderUser->email)
                    <tr>
                        <span style="font-size:14px;"><b>E-mail адрес: </b>{{ $order->orderUser->email }} </span>
                    </tr>
                    @endif
                </table>

            </td>

            <td width="45%">
                <table width="100%" border="0" cellspacing="5" cellpadding="20px">
                    <tr> <strong><span style="background-color: #858585; color: #FFFFFF; ">Данни за доставка: </span></strong></tr>
                    <tr> <span style="font-size:14px;"><b>Адрес: </b>{{$order->getOrderDeliveryDetails()}}</span></tr>
                    <tr> <strong><span style="font-size:14px;"><b>Начин на плащане:</b></span></strong><br>
                        @switch($order->payment)
                        @case(1)
                        <span style="font-size:12px; color:#000000; text-decoration:none; text-align:left; line-height:14px; padding:10px; margin:0px;">Плащане при доставка
                            @break

                            @case(2)
                            <span style="font-size:12px; color:#000000; text-decoration:none; text-align:left; line-height:14px; padding:10px; margin:0px;">Банков превод
                                @break

                                @case(3)
                                <span style="font-size:12px; color:#000000; text-decoration:none; text-align:left; line-height:14px; padding:10px; margin:0px;">Чрез системата на PayPal
                                    @break

                                    @case(4)
                                    <span style="font-size:12px; color:#000000; text-decoration:none; text-align:left; line-height:14px; padding:10px; margin:0px;">Кредитна или дебитна карта
                                        @break

                                        @case(5)
                                        <span style="font-size:12px; color:#000000; text-decoration:none; text-align:left; line-height:14px; padding:10px; margin:0px;">През офис на EasyPay
                                            @break

                                            @default
                                            <span style="font-size:12px; color:#000000; text-decoration:none; text-align:left; line-height:14px; padding:10px; margin:0px;">Плащане при доставка
                                                @endswitch
                    </tr>
                    @if($order->getInvData())
                    <tr>
                        <table width="100%" border="0" cellspacing="0" cellpadding="20px">
                            <tr> <strong><span style="background-color: #858585; color: #FFFFFF; ">Данни за фактура: </span></strong></tr>
                            <tr><span style="font-size:14px;"><b>Фирма: </b>{{$order->getInvData()->company}}</span></tr>

                            @if($order->orderUser->phone)
                            <tr>
                                <span style="font-size:14px;"><b>Булстат: </b>{{ $order->getInvData()->vat }} </span>
                            </tr>
                            @endif
                            @if($order->orderUser->email)
                            <tr>
                                <span style="font-size:14px;"><b>Адрес: </b>{{$order->getInvData()->city}}, @if($order->getInvData()->zip){{$order->getInvData()->zip}} , @endif {{$order->getInvData()->address}} </span>
                            </tr>
                            @endif
                        </table>
                    </tr>
                    @endif
                </table>
            </td>
        </tr><br>
        <tr style="margin-top: 15px;">
            <td>
                <strong><span style="background-color: #858585; color: #FFFFFF; ">Съобщение</span></strong><br>
                @if($order->message)
                <span style="font-size:12px; color:#000000; text-decoration:none; text-align:left; line-height:20px; padding:10px; margin:0px;">{{$order->message}}</span>
                @else
                <span style="font-size:12px; color:#000000; text-decoration:none; text-align:left; line-height:20px; padding:10px; margin:0px;">/празно/</span>
                @endif
            </td>

            <td>
                <strong><span style="background-color: #858585; color: #FFFFFF; ">Бележки</span></strong><br>
                @if($order->admin_note)
                <span style="font-size:12px; color:#000000; text-decoration:none; text-align:left; line-height:20px; padding:10px; margin:0px;">{{$order->admin_note}}</span>
                @else
                <span style="font-size:12px; color:#000000; text-decoration:none; text-align:left; line-height:20px; padding:10px; margin:0px;">/празно/</span>
                @endif
            </td>
        </tr>
    </table><br>


    <strong><span style="background-color: #858585; color: #FFFFFF; ">Закупени продукти</span></strong>

    @foreach($order->itemsRelation as $orderItem)
    <h5 style="font-size:14px; color:#333333; text-decoration:none; font-weight:normal; text-transform:uppercase; padding:0px; margin:0px;">{{ $loop->iteration }}. {{ $orderItem->getItemName() }}</h5>
    <table width="100%" border="0" cellpadding="0" cellspacing="5px" align="left" valign="middle" style="font-size:14px; color:#000000; text-decoration:none; text-align:left; vertical-align:middle; line-height:20px; padding:0px; margin:0px;">
        <tr>
            <td width="40%" bgcolor="#e9eaeb" style="background-color:#e9eaeb; font-size:14px; color:#000000; text-decoration:none; text-align:left; vertical-align:middle; line-height:14px; padding:10px; margin:0px;">
                {{ $orderItem->itemRelation->code }} {!! $orderItem->getItemOptions() !!}
            </td>
            <td width="15%" bgcolor="#e9eaeb" style="background-color:#e9eaeb; font-size:14px; color:#000000; text-decoration:none; text-align:center; vertical-align:middle; line-height:14px; padding:10px; margin:0px; white-space:nowrap">{{ number_format($orderItem->price, 2) }} лв. / {{convertInEur($orderItem->price)}}</td>
            <td width="7%" bgcolor="#e9eaeb" style="background-color:#e9eaeb; font-size:14px; color:#000000; text-decoration:none; text-align:center; vertical-align:middle; line-height:14px; padding:10px; margin:0px;">{{ $orderItem->quantity }}</td>
            <td width="20%" bgcolor="#e9eaeb" style="background-color:#e9eaeb; font-size:14px; color:#000000; text-decoration:none; text-align:center; vertical-align:middle; line-height:14px; padding:10px; margin:0px; white-space:nowrap"><strong>{{ $orderItem->getTotalPrice() }} лв. / {{convertInEur($orderItem->price * $orderItem->quantity)}}</strong></td>
        </tr>
    </table>
    @endforeach
    <table width="100%" border="0" cellspacing="0" cellpadding="20px" style="margin-top: 10px;">
        <tr>
            <td width="55%">
                <table>

                </table>
            </td>
            <td align="right" valign="top" style="padding:30px 0px 40px 50px; margin:0px;" width="55%">
                <table width="100%" border="0" cellpadding="0" cellspacing="0">
                    <tr>
                        <td style="font-size:13px; color:#000000; text-decoration:none; text-align:center; vertical-align:top; line-height:20px; padding:5px;">Обща сума:</td>
                        <td style="font-size:13px; color:#000000; text-decoration:none; text-align:center; vertical-align:top; line-height:20px; padding:5px; white-space:nowrap"><strong>{{ $order->getProductsTotal() }} лв. / {{$order->getProductsTotal('EUR')}}</strong></td>
                    </tr>
                    <tr>
                        <td style="font-size:13px; color:#000000; text-decoration:none; text-align:center; vertical-align:top; line-height:20px; padding:5px;">Доставка:</td>
                        <td style="font-size:13px; color:#000000; text-decoration:none; text-align:center; vertical-align:top; line-height:20px; padding:5px; white-space:nowrap"><strong>@if($order->free_delivery) Безплатна @else{{ number_format($deliveryPrice, 2) }} лв. / {{convertInEur($deliveryPrice)}} @endif</strong></td>
                    </tr>
                    <tr>
                        <td style="font-size:13px; color:#000000; text-decoration:none; text-align:center; vertical-align:top; line-height:20px; padding:5px;">ДДС 20% (включено):</td>
                        <td style="font-size:13px; color:#000000; text-decoration:none; text-align:center; vertical-align:top; line-height:20px; padding:5px; white-space:nowrap" ><strong>{{ number_format(round($order->amount - ($order->amount/1.2), 2), 2) }} лв. / {{convertInEur(round($order->amount - ($order->amount/1.2), 2))}}</strong></td>
                    </tr>
                    @if($order->admin_discount)
                    <tr>
                        <td style="font-size:13px; color:#000000; text-decoration:none; text-align:center; vertical-align:top; line-height:20px; padding:5px;">Ръчно въведена отстъпка:</td>
                        <td style="font-size:13px; color:#000000; text-decoration:none; text-align:center; vertical-align:top; line-height:20px; padding:5px; white-space:nowrap"><strong>-{{$order->admin_discount}} лв. / {{convertInEur($order->admin_discount)}}</strong></td>
                    </tr>
                    @endif
                    @if($order->getPromocodeName())
                    <tr>
                        <td style="font-size:13px; color:#000000; text-decoration:none; text-align:center; vertical-align:top; line-height:20px; padding:5px;">
                            <div class="fs-7  text-dark">Промокод: {{$order->getPromocodeName()}}</div>
                        </td>
                        <td style="font-size:13px; color:#000000; text-decoration:none; text-align:center; vertical-align:top; line-height:20px; padding:5px; white-space:nowrap"><strong>-{{number_format($order->getPromocodeValue(), 2)}} лв. / {{convertInEur($order->getPromocodeValue())}}</strong></td>
                    </tr>
                    @endif
                    <tr>
                        <td colspan="2">&nbsp;</td>
                    </tr>
                    <tr>
                        <td bgcolor="#858585" style="background-color:#858585; font-size:13px; color:#FFFFFF; text-decoration:none; text-align:center; vertical-align:top; line-height:20px; padding:5px;">Крайно салдо</td>
                        <td bgcolor="#858585" style="background-color:#858585; font-size:13px; color:#FFFFFF; text-decoration:none; text-align:center; vertical-align:top; line-height:20px; padding:5px; white-space:nowrap"><strong>{{ number_format($order->amount, 2) }} лв. / {{convertInEur($order->amount)}}</strong></td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>

</body>

</html>