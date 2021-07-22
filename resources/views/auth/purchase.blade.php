@extends('layouts.master')
@section('content')

<!-- Custom CSS  -->
<link rel="stylesheet" href="{{ asset('css/profile.css') }}">
<link rel="stylesheet" href="{{ asset('css/headline.css') }}">

<main>
	<section class="headline">
		<div class="breadcrumbs">
			<span class="count">
				<ul>
					<li><a href="{{ route('home') }}">Начало</a>
						<p></p>
					</li>
					<li><a href="{{ route('profile') }}">Профил</a>
						<p></p>
					</li>
					<li><a href="{{ route('profile.orders') }}">Поръчки и връщания</a>
						<p></p>
					</li>
					<li>Поръчка {{ $order->number }}</li>
				</ul>
			</span>
		</div>
		<span class="count">
			<h1>
				<strong>Вашите </strong>поръчки<a id="print" class="btn">разпечатай</a><a href="https://maxauto24.com/profil/porachki/129749612/iztegli/" class="download"><em></em>Запази като <strong>PDF</strong></a>
			</h1>
		</span>
	</section>
	<section class="page purchase">
		<span class="count">
			<strong>Дата: </strong>{{ convert(strftime("%d %B %Y" . ' в ' . "%H:%M", $order->date)) }}<br>
			<strong>Статус: </strong><span style="color:{{ $order->statusRelation->color }};">{{ $order->statusRelation->name }}</span><hr>
			<article>
				<div class="h4">Данни за фактуриране</div>
                <hr>
                @if($order->billing->company)
                    <strong>Фирма: </strong>{{ $order->billing->company }}<br />
                @endif
                @if($order->billing->vat)
                    <strong>ЕИК: </strong>{{ $order->billing->vat }}<br /><br />
                @endif
                @if($order->billing->stateRelation)
                    <strong>Област: </strong>{{ $order->billing->stateRelation->name }}<br />
                @endif
                @if($order->billing->city)
                    <strong>Населено място: </strong>{{ $order->billing->city }}<br />
                @endif
                @if($order->billing->zip)
                    <strong>Пощенски код: </strong>{{ $order->billing->zip }}<br />
                @endif
                @if($order->billing->address)
                    <strong>Адрес: </strong>{{ $order->billing->address }}<br />
                @endif
                <div class="h5">Метод на плащане: </div>
                <br>
                @if($order->payment == 1)
                    Плащане при доставка<br>

                    @if($order->status > 4)
                        Моля, палатете на доставчика в момента на пристигане на Вашата поръчка.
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
                    През офис на EasyPay <br>

                    @if($order->status > 4)
                        Клиентски номер (КИН): {{ config('website.kin') }} <br>
                        Клиент: {{ config('app.name') }} <br>
                        Необходимо е да посочите номера на поръчката като основание на плащането.
                    @endif
                @endif
            </article>
			<article>
				<div class="h4">Данни за доставка</div>
                <strong>До офис на EKONT: </strong><br>
                СОФИЯ - МЛАДОСТ 1 (ЖК), гр. СОФИЯ жк МЛАДОСТ 1 бл. 12А МАГАЗИН 14, СТОЛИЧНА, СОФИЯ (СТОЛИЦА)<br><br>
                <hr>
                <div class="h5">Тип на доставка: </div><br>
				<strong>Speedy до офис</strong><br>
                Вашата поръчка трябва да пристигне до 1-2 работни дни след извършване на плащането.<br><br>
                Може да проследите пратката на страницата на доставчика: <a href="https://www.speedy.bg/bg/track-shipment?shipmentNumber=61449162426" target="_blank">Speedy</a><br>Н
                омер за проследяване: <strong>61449162426</strong>
            </article>
			<div class="clear"></div>
			<div class="h4">Закупени продукти</div>

			<table width="100%" border="0" cellpadding="0" cellspacing="0">
				<tbody><tr>
					<th align="left" valign="middle" class="trci1">Наименование на продукта</th>
					<th width="90px" align="center" valign="middle" class="trci2">Цена</th>
					<th width="50px" align="center" valign="middle" class="trci3">Количество</th>
					<th width="100px" align="center" valign="middle" class="trci4">Крайна цена</th>
				</tr><tr>
						<td align="left" valign="middle" class="trci1">
							<a href="https://maxauto24.com/pr-avarien-komplekt-za-mps-s-vazhe-0312/"><img width="120px" height="120px" alt="Вашите  поръчки" title="Вашите  поръчки - MaxAuto24.com" class="lazy" src="https://maxauto24.com/Images/Items/Small/35331.jpg" style=""><div class="h5">Авариен комплект за МПС с въже 0312</div>Код: <em>03028</em><div class="clear"></div>
							</a>
						</td>
						<td align="center" valign="middle" class="trci2">31.99 лв.</td>
						<td align="center" valign="middle" class="trci3">1</td>
						<td align="center" valign="middle" class="trci4">31.99 лв.</td>
					</tr></tbody></table>
			<span class="total">
				<strong>Обща сума</strong>31.99 лв.<br><strong>Доставка</strong>4.50 лв.<br>
				<strong>ДДС 20% (включено)</strong>7.30 лв.<br><br>
				<strong>Тотал</strong>36.49 лв.
			</span>
			<div class="cleall"></div>
		</span>
	</section>
</main>
@endsection
