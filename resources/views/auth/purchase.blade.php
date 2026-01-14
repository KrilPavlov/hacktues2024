@extends('layouts.master')
@section('content')

<!-- Custom CSS  -->
<link rel="stylesheet" href="{{ asset('css/profile.css') }}">
<link rel="stylesheet" href="{{ asset('css/headline.css') }}">

<main class="cookie">
	<section class="headline">
		<div class="breadcrumbs">
			<span class="count">
				<ul>
					<li><a href="{{ route('home') }}">Начало</a>
						<p></p>
					</li>
                    @if(isB2b())
                    <li><a href="{{ route('b2b.profile') }}">Профил</a>
                    <p></p>
                    </li>
                    @else
                    <li><a href="{{ route('login') }}">Профил</a>
                    <p></p>
                    </li>
					@endif
					<li>
                        <a href="{{ route('profile.orders') }}">Поръчки</a>
						<p></p>
					</li>
					<li>Поръчка {{ $order->number }}</li>
				</ul>
			</span>
		</div>
		<span class="count">
			<h1>
				<strong>Вашите </strong>поръчки
			</h1>
            <div>
                @if(!empty($order->file))
                <a href="{{ route('profile.orders.pdf', $order->number) }}" class="download">
                    <em></em>Запази като <strong>PDF</strong>
                </a>
                @endif
                <a id="print" onclick="window.print()" class="btn p-3">разпечатай</a>
            </div>
		</span>
	</section>
	<section class="page purchase">
		<span class="count">
			<strong>Дата: </strong>{{ convert(strftime("%d %B %Y" . ' в ' . "%H:%M", $order->date)) }}<br>
			<strong>Статус: </strong>
			@if($order->statusRelation)
				<span style="color:{{ $order->statusRelation->color }};">{{ $order->statusRelation->name }}</span>
			@else
				<span>Неизвестен</span>
			@endif
			<hr>
			<article>
                @if($order->billing)
				<div class="h4">Данни за фактуриране</div>
                <hr>
                @if($order->billing?->company)
                    <strong>Фирма: </strong>{{ $order->billing->company }}<br />
                @endif
                @if($order->billing?->vat)
                    <strong>ЕИК: </strong>{{ $order->billing->vat }}<br /><br />
                @endif
                @if($order->billing?->stateRelation)
                    <strong>Област: </strong>{{ $order->billing->stateRelation->name }}<br />
                @endif
                @if($order->billing?->city)
                    <strong>Населено място: </strong>{{ $order->billing->city }}<br />
                @endif
                @if($order->billing?->zip)
                    <strong>Пощенски код: </strong>{{ $order->billing->zip }}<br />
                @endif
                @if($order->billing?->address)
                    <strong>Адрес: </strong>{{ $order->billing->address }}<br />
                @endif
                @endif

                <div class="h5">Метод на плащане: </div>
                <br>
                @if($order->payment == 1)
                    Плащане при доставка<br>

                    @if($order->status > 4)
                        Моля, платете на доставчика в момента на пристигане на Вашата поръчка.
                    @endif
                @elseif($order->payment == 2)
                    <strong>Банков превод</strong><br>

                    @if($order->status > 5)
                        Моля осъществете Вашето плащане посредством избрания метод използвайки следните данни: <br><br>
                        <strong>Титуляр: </strong>{{ config('app.name') }} <br>
                        <strong>IBAN: </strong>{{ config('website.iban') }} <br>
                        <strong>Основание: </strong>{{ $order->number }} <br>
                    @endif
                @elseif($order->payment == 3)
                    Чрез системата на PayPal <br>

                    @if($order->status != 2)
                        Моля, финализирайте успешно Вашето плащане: <br><br>
                        {{-- TODO --}}
                        {{--<ul>
							<li><a href="' . DIR . $url[15] . '/8/' . $row['id'] . '/">посредством Вашия акаун в PayPal</a><br /></li>
							<li><a href="' . DIR . $url[15] . '/8/' . $row['id'] . '/">чрез кредитна или дебитна карта през системата на PayPal</a><br /></li>
						</ul>--}}
                    @endif
                @elseif($order->payment == 4)
                    Кредитна или дебитна карта <br>

                    @if($order->bank != '00')
                        Моля, осъществете Вашето плащане: <a href="javascript:;">посредством Борика</a>
                    @endif
                @elseif($order->payment == 5)
                    На кредит с tbi <br>

                    @if($order->status > 4)
                        Клиентски номер (КИН): {{ config('website.kin') }} <br>
                        Клиент: {{ config('app.name') }} <br>
                        Необходимо е да посочите номера на поръчката като основание на плащането.
                    @endif
                @endif
            </article>
			<article>
				<div class="h4">Данни за доставка</div>
                @if(empty(unserialize($order->shipping?->office)['name']))
                    @if(!empty($order->shipping->stateRelation))
                        <strong>Област:</strong> {{ $order->shipping->stateRelation->name }} <br>
                    @endif
                    @if(!empty($order->shipping->city))
                        <strong>Населено място:</strong> {{ $order->shipping->city }} <br>
                    @endif
                    @if(!empty($order->shipping->zip))
                        <strong>Пощенски код:</strong> {{ $order->shipping->zip }} <br><br>
                    @endif
                    @if(!empty($order->shipping->address))
                        <strong>Адрес:</strong> {{ $order->shipping?->address }} <br><br>
                        <hr>
                    @endif
                @else
                    <strong>До офис на {{ $order->deliveryRelation?->type == 1 ? 'EKONT' : 'Speedy' }}: </strong><br>
                    {{ unserialize($order->shipping?->office)['name'] }}<br><br>
                    <hr>
                @endif

                <div class="h5">Тип на доставка: </div><br>
                <strong>{{ $order->deliveryRelation?->name }}</strong><br>
                @if(!empty($order->deliveryRelation->time))
                    Вашата поръчка трябва да пристигне до {{ $order->deliveryRelation->time }} работни дни след извършване на плащането.
                @endif
                @if(!empty($order->tracking))
                    @if($order->deliveryRelation->courier == 1 || $order->courier == 1)
                        <br><br> Може да проследите пратката на страницата на доставчика: <a href="https://www.econt.com/services/track-shipment" target="_blank">EKONT</a><br>
                    @elseif($order->deliveryRelation->courier == 2 || $order->courier == 2)
                        <br><br>
                        Може да проследите пратката на страницата на доставчика: <a href="https://www.speedy.bg/bg/track-shipment?shipmentNumber={{ $order->tracking }}" target="_blank">Speedy</a><br>
                    @endif
                        Номер за проследяване: <strong>{{ $order->tracking }}</strong>
                @endif

            </article>
			<div class="clear"></div>
			<div class="h4">Закупени продукти</div>

			<table width="100%" border="0" cellpadding="0" cellspacing="0">
				<tbody>
                <tr>
					<th align="left" valign="middle" class="trci1">Наименование на продукта</th>
					<th width="90px" align="center" valign="middle" class="trci2">Цена</th>
					<th width="50px" align="center" valign="middle" class="trci3">Количество</th>
					<th width="100px" align="center" valign="middle" class="trci4">Крайна цена</th>
				</tr>
                @foreach($order->itemsRelation as $item)
                <tr>
                    <td align="left" valign="middle" class="trci1">
                        @if($item->itemRelation && !empty($item->itemRelation->url))
                            <a href="{{ route('items.show', $item->itemRelation->url) }}">
                                <img class="mr-5" width="80px" height="80px" alt="Вашите поръчки" title="Вашите  поръчки - MaxAuto24.com" class="lazy" src="{{ asset('Images/Items/Small/'.$item->itemRelation->getImage()) }}">
                            <div>
                            <div class="h5 mb-2"><strong>{{ $item->getItemName() }}</strong></div>
                            @if(!empty($item->itemRelation->code))Код: <em>{{ $item->itemRelation->code }}</em> @endif
                            @foreach($item->getItemOptionsArray() as $option)
                                <br> {{ $option['type'] }} <em>{{ $option['name'] }}</em>
                            @endforeach
                            </div>
                            <div class="clear"></div>
                            </a>
                        @else
                            <div>
                            <div class="h5 mb-2"><strong>{{ $item->getItemName() }}</strong></div>
                            <em>Продуктът вече не е наличен</em>
                            @foreach($item->getItemOptionsArray() as $option)
                                <br> {{ $option['type'] }} <em>{{ $option['name'] }}</em>
                            @endforeach
                            </div>
                            <div class="clear"></div>
                        @endif
                    </td>
                    <td align="center" valign="middle" class="trci2">{{ dualPriceFormat($item->getPrice()) }}</td>
                    <td align="center" valign="middle" class="trci3">{{ $item->quantity }}</td>
                    <td align="center" valign="middle" class="trci4"><strong>{{ dualPriceFormat($item->getTotalPrice()) }}</strong></td>
                </tr>
                @endforeach
                </tbody></table>
			<span class="total">
				<strong>Обща сума</strong>{{ dualPriceFormat($order->getProductsTotal()) }}<br>
                <strong>Доставка</strong>{{ dualPriceFormat($order->deliveryRelation?->price) }}<br>
				<strong>ДДС 20% (включено)</strong>{{ dualPriceFormat($order->getVat()) }}<br>
			</span>
			<div class="cleall"></div>
		</span>
	</section>
</main>
<!-- Modal -->
<div class="modal" id="orders-editing" tabindex="-1" role="dialog" aria-labelledby="еditing" aria-hidden="true">
<div class="modal-dialog" role="document">
    <div class="modal-content">
    <div class="modal-header">
        <h5 class="modal-title">РЕДАКЦИЯ НА ПОРЪЧКАТА</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
        <span aria-hidden="true">&times;</span>
        </button>
    </div>
    <div class="modal-body">
    <form action="">
        <textarea name="" id="" cols="30" rows="10" placeholder="Напишете Вашите промени по поръчката тук (напр.: Смяна на кол. на продукт)"></textarea>
        <button class="primary-btn" type="submit">Изпрати</button>
    </form>
    </div>
    </div>
</div>
</div>
@endsection
