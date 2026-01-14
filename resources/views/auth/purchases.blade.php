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
					<li>Поръчки</li>
				</ul>
			</span>
		</div>
		<span class="count">
			<h1><strong>Вашите </strong>поръчки</h1>
		</span>
	</section>

    <section class="page">
		<span class="count">
			<div class="h5">Последно извършени поръчки</div>Вижте информацията и статуса на Вашите поръчки. Освен това можете да изтеглите фактурата за всяка от Вашите покупки в PDF формат.<br>
			@forelse($orders as $order)
			<table width="100%" border="0" cellpadding="0" cellspacing="0">
				<tbody>
					<tr>
						<th width="80px" align="center" valign="middle" class="trc1">Поръчка </th>
						<th width="110px" align="center" valign="middle" class="trc2">Дата</th>
						<th align="left" valign="middle" class="trc3">Извършител</th>
						<th width="100px" align="center" valign="middle" class="trc4">Крайна сума</th>
						<th width="80px" align="center" valign="middle" class="trc5">Статус</th>
						<th width="90px" class="trc6">&nbsp;</th>
					</tr>
					<tr>
						<td align="center" valign="middle" class="trc1"><strong>{{ $order->number }}</strong></td>
						<td align="center" valign="middle" class="trc2">{{ strftime("%d/%m/%y %H:%M", $order->date) }}</td>
						<td align="left" valign="middle" class="trc3"><strong>{!! $order->getClientNameHtml() !!}</strong></td>
						<td align="center" valign="middle" class="trc4">{{ dualPriceFormat($order->amount) }}</td>
						<td align="center" valign="middle" class="trc5">
						@if($order->statusRelation)
							<span style="color:{{ $order->statusRelation->color }}">{{ $order->statusRelation->name }}</span>
						@else
							<span>Неизвестен</span>
						@endif
					</td>
						<td align="center" valign="middle" class="trc6">
							<a href="{{ route('profile.orders.show', $order->number) }}">
							<svg class="mr-3" xmlns="http://www.w3.org/2000/svg" width="13.604" height="14.09" viewBox="0 0 13.604 14.09">
              <path id="search_2_" data-name="search (2)" d="M14.381,12.834,11.027,9.346a5.687,5.687,0,1,0-4.354,2.032,5.628,5.628,0,0,0,3.259-1.029l3.379,3.514a.742.742,0,1,0,1.07-1.029ZM6.673,1.484a4.2,4.2,0,1,1-4.2,4.2A4.21,4.21,0,0,1,6.673,1.484Z" transform="translate(-0.984)" fill="#3292ef"/>
              </svg>разгледай</a></td>
					</tr>
				</tbody>
			</table>
			<div class="clear"></div>
			@empty
			<div align="center"><strong>Нямате извършени поръчки!</strong><br>Може, да направите първата си покупка във всеки един момент.</div>
			<div class="clear"></div>
			@endforelse
		</span>
    </section>
</main>
@endsection
