<h3 style="display:block; font-family:Arial, Helvetica, sans-serif; font-size:24px; color:#000000; text-decoration:none; text-align:left; vertical-align:top; line-height:33px; padding:0px; margin:0px;">@if(isset($status)) Статуса на поръчка {{$order->number}} е променена на {{$status}} @else Нова поръчка @endif</h3>
<table width="100%" border="0" cellspacing="0" cellpadding="0" bgcolor="#ffffff" style="background-color:#ffffff; margin:0px auto;">
    <tr>
        <td width="50%" align="left" valign="top" bgcolor="#ffffff" style="background-color:#ffffff; font-family:Arial, Helvetica, sans-serif; font-size:12px; color:#666666; text-decoration:none; text-align:left; vertical-align:top; line-height:16px; padding:30px 15px 0px 0px; margin:0px;">
            <h4 style="font-size:18px; color:#000000; text-decoration:none; font-weight:normal;">Обща информация</h4>
            <br />Номер: <strong style="color:#000000; text-decoration:none; font-weight:normal;">{{ $order->number }}</strong>
            <br />Дата на извършване: <strong style="color:#000000; text-decoration:none; font-weight:normal;">{{ strftime("%d/%m/%Y - %H:%M", $order->date) }}</strong>
            <br />Закупени продукти: <strong style="color:#000000; text-decoration:none; font-weight:normal;">{{ $order->itemsRelation->sum('quantity') }}</strong>
            <br />Обща сума: <strong style="color:#000000; text-decoration:none; font-weight:normal;">{{ $order->getProductsTotal() }} лв. / {{convertInEur($order->getProductsTotal())}}</strong>

            <br />Доставка: <strong style="color:#000000; text-decoration:none; font-weight:normal;">{{ number_format($deliveryPrice, 2) }} лв. / {{convertInEur($deliveryPrice)}}</strong>
            <br />ДДС 20% (включено): <strong style="color:#000000; text-decoration:none; font-weight:normal;">{{ number_format(round($order->amount - ($order->amount/1.2), 2), 2) }} лв. / {{convertInEur(round($order->amount - ($order->amount/1.2)))}}</strong>
            @if($order->code)<br />Промокод({{$order->getPromocodeName()}}): <strong style="color:#000000; text-decoration:none; font-weight:normal;">-{{ number_format($order->getPromocodeValue(), 2) }} лв./ {{convertInEur($order->getPromocodeValue())}}</strong>@endif
            <br />Крайно салдо: <strong style="color:#000000; text-decoration:none; font-weight:normal;">{{ number_format($order->amount, 2) }} лв. / {{convertInEur($order->amount)}}</strong>

            @if($order->payment == 1)
            <br /> Метод на плащане: <strong style="color:#000000; text-decoration:none; font-weight:normal;">Плащане при доставка</strong>
            @elseif($order->payment == 2)
            <br /> Метод на плащане: <strong style="color:#000000; text-decoration:none; font-weight:normal;">Банков превод</strong>
            @elseif($order->payment == 3)
            <br /> Метод на плащане: <strong style="color:#000000; text-decoration:none; font-weight:normal;">Чрез системата на PayPal</strong>
            @elseif($order->payment == 4)
            <br /> Метод на плащане: <strong style="color:#000000; text-decoration:none; font-weight:normal;">Кредитна или дебитна карта</strong>
            @elseif($order->payment == 5)
            <br /> Метод на плащане: <strong style="color:#000000; text-decoration:none; font-weight:normal;">През офис на EasyPay</strong>
            @endif

            <br />Статус на поръчката: <strong style="color:{{ $order->statusRelation->color }}; text-decoration:none; font-weight:normal;">{{ $order->statusRelation->name }}</strong>
        </td>
        <td width="50%" align="left" valign="top" bgcolor="#ffffff" style="background-color:#ffffff; font-family:Arial, Helvetica, sans-serif; font-size:12px; color:#666666; text-decoration:none; text-align:left; vertical-align:top; line-height:16px; padding:30px 0px 0px 15px; margin:0px;">
            <h4 style="font-size:18px; color:#000000; text-decoration:none; font-weight:normal;">Данни за връзка</h4>
            <br /><strong style="color:#000000; text-decoration:none; font-weight:normal;">Име: </strong>{{ $order->orderUser->name }}
            <br /><strong style="color:#000000; text-decoration:none; font-weight:normal;">Фамилия: </strong>{{ $order->orderUser->surname }}
            <br /><strong style="color:#000000; text-decoration:none; font-weight:normal;">E-mail: </strong>{{ $order->orderUser->email }}
            <br /><strong style="color:#000000; text-decoration:none; font-weight:normal;">Телефон: </strong>{{ $order->orderUser->phone }}
        </td>
    </tr>
    <tr>
        <td width="50%" align="left" valign="top" bgcolor="#ffffff" style="background-color:#ffffff; font-family:Arial, Helvetica, sans-serif; font-size:12px; color:#666666; text-decoration:none; text-align:left; vertical-align:top; line-height:16px; padding:30px 15px 0px 0px; margin:0px;">
            <h4 style="font-size:18px; color:#000000; text-decoration:none; font-weight:normal;">Данни за фактуриране</h4>

            @if($order->billing->company)
            <br />Фирма: <strong style="color:#000000; text-decoration:none; font-weight:normal;">{{ $order->billing->company }}</strong>
            @endif
            @if($order->billing->vat)
            <br />ЕИК: <strong style="color:#000000; text-decoration:none; font-weight:normal;">{{ $order->billing->vat }}</strong>
            @endif
            @if($order->billing->stateRelation)
            <br />Област: <strong style="color:#000000; text-decoration:none; font-weight:normal;">{{ $order->billing->stateRelation->name }}</strong>
            @endif

            <br />Населено място: <strong style="color:#000000; text-decoration:none; font-weight:normal;">{{ $order->billing->city }}</strong>
            <br />Пощенски код: <strong style="color:#000000; text-decoration:none; font-weight:normal;">{{ $order->billing->zip }}</strong>
            <br />Адрес: <strong style="color:#000000; text-decoration:none; font-weight:normal;">{{ $order->billing->address }}</strong>
        </td>
        <td width="50%" align="left" valign="top" bgcolor="#ffffff" style="background-color:#ffffff; font-family:Arial, Helvetica, sans-serif; font-size:12px; color:#666666; text-decoration:none; text-align:left; vertical-align:top; line-height:16px; padding:30px 0px 0px 15px; margin:0px;">
            <h4 style="font-size:18px; color:#000000; text-decoration:none; font-weight:normal;">Данни за доставка</h4>

            @if($order->shipping->office)
            @if((isset($order->shipping->courier) && $order->shipping->courier == "econt") || (isset($delivery->courier) && $delivery->courier == 1))
            <br />Куриер: <strong style="color:#000000; text-decoration:none; font-weight:normal;">EKONT</strong>
            @elseif((isset($order->shipping->courier) && $order->shipping->courier == "speedy") || (isset($delivery->courier) && $delivery->courier == 2))
            <br />Куриер: <strong style="color:#000000; text-decoration:none; font-weight:normal;">Speedy</strong>
            @endif

            <br />Услуга: <strong style="color:#000000; text-decoration:none; font-weight:normal;"> @if($order->shipping->office || $delivery->type == 1) до офис @else до адрес @endif</strong>
            <br />Офис: <strong style="color:#000000; text-decoration:none; font-weight:normal;">{{ $order->shipping->getOfficeName() }}</strong>
            @else
            @if($order->shipping->stateRelation)
            <br />Област: <strong style="color:#000000; text-decoration:none; font-weight:normal;">{{ $order->shipping->stateRelation->name }}</strong>
            @endif
            <br />Населено място: <strong style="color:#000000; text-decoration:none; font-weight:normal;">@if($order->shipping->city) {{ $order->shipping->city }} @endif</strong>
            <br />Пощенски код: <strong style="color:#000000; text-decoration:none; font-weight:normal;">@if($order->shipping->zip) {{ $order->shipping->zip }} @endif</strong>
            <br />Адрес: <strong style="color:#000000; text-decoration:none; font-weight:normal;">@if($order->shipping->address) {{ $order->shipping->address }} @endif</strong>
            @endif
        </td>
    </tr>
    <tr>
        <td align="left" valign="top" bgcolor="#ffffff" colspan="2" style="background-color:#ffffff; font-family:Arial, Helvetica, sans-serif; font-size:12px; color:#666666; text-decoration:none; text-align:left; vertical-align:top; line-height:16px; padding:30px 0px 0px 0px; margin:0px;">
            <h4 style="font-size:18px; color:#000000; text-decoration:none; font-weight:normal;">Закупени продукти</h4><br />
            <table width="100%" border="0" cellspacing="0" cellpadding="0">
                @foreach($order->itemsRelation as $orderItem)
                <tr>
                    <td width="60%" align="left" valign="middle">
                        <a href="{{ route('items.show', $orderItem->itemRelation->url) }}" style="font-size:12px; color:#666; text-decoration:none;">
                            <h5 style="font-size:14px; color:#333333; text-decoration:none; font-weight:normal; text-transform:uppercase; padding:0px; margin:0px;">{{ $orderItem->getItemName() }}</h5> {{ $orderItem->itemRelation->code }} {!! $orderItem->getItemOptions() !!}
                    </td>
                    <td width="15%" align="center" valign="middle"><strong style="color:#333333; text-decoration:none; font-weight:normal;">{{ number_format($orderItem->price, 2) }} лв. / {{convertInEur($orderItem->price)}}</strong></td>
                    <td width="10%" align="center" valign="middle">{{ $orderItem->quantity }}</td>
                    <td width="15%" align="center" valign="middle"><strong style="color:#333333; text-decoration:none; font-weight:normal;">{{ $orderItem->getTotalPrice() }} лв. / {{convertInEur($orderItem->getTotalPrice())}}</strong></td>
                </tr>
                @endforeach
            </table>
        </td>
    </tr>
</table>