@extends('layouts.master')
@section('content')
<!-- Custom CSS  -->
<link rel="stylesheet" href="{{ asset('css/infoPages.css') }}">
<link rel="stylesheet" href="{{ asset('css/headline.css') }}">

<main class="cookie">
<section class="headline">
	<div class="breadcrumbs">
		<span class="count">
			<ul>
				<li><a href="{{ route('home') }}">Начало</a><p></p></li>
				<li><a href="{{ route('info') }}">Полезно</a><p></p></li>
				<li>Доставки и срокове</li>
			</ul>
		</span>
	</div>
    <span class="count"><h1><strong>Видове </strong>доставки</h1></span>
</section>
@if(!empty($delivery->text))
<section class="page">
    <span class="count">
        {!! $delivery->text !!}
        <div class="cleall"></div>
    </span>
</section>
@endif
@if($deliveries->count())
<section class="deliveries">
        <span class="count">
            <div class="title"><strong>Куриерска </strong>тарифа</div>
            <div class="subtitle">Предлаганите куриерски услуги и терифите за тях</div>
            <table width="100%" border="0" cellpadding="0" cellspacing="0">
                <tbody><tr>
                    <th align="left" class="pt1">Наименование</th>
                    <th align="left" class="pt2">Тарифиране на услугата</th>
                    <th align="left" class="pt3">Срок за доставяне</th>
                    <th align="left" class="pt4">Тегло и размери</th>
                    <th class="pt5">Стойност</th>
                </tr>
                @foreach($deliveries as $shipment)
                <tr>
                    <td class="pt1">{{ $shipment->name }}</td>
                    <td class="pt2">{!! !empty($shipment->text) ? $shipment->text : '&nbsp;' !!}</td>
                    <td class="pt3">{!! !empty($shipment->time) ? '<strong>'.$shipment->time.'</strong> работни дни' : '&nbsp;' !!} </td>
                    <td class="pt4">До <strong>{{ $shipment->weight }}</strong> кг.</td>
                    <td align="center" class="pt5">{!! !empty($shipment->price) ? '<strong>'.$shipment->price.' лв.</strong>' : '&nbsp;' !!}</td>
                </tr>
                @endforeach
                </tbody>
            </table>
        </span>
    </section>
    @endif

</main>
@endsection
