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
					<li><a href="{{ route('login') }}">Профил</a>
						<p></p>
					</li>
					<!-- <li>Поръчки и връщания</li> -->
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
        @forelse($orders as $order)
			<div class="h5">Последно извършени поръчки</div>Вижте информацията и статуса на Вашите поръчки. Освен това можете да изтеглите фактурата за всяка от Вашите покупки в PDF формат.<br>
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
						<td align="left" valign="middle" class="trc3">{!! $order->getClientNameHtml() !!}</td>
						<td align="center" valign="middle" class="trc4">{{ number_format($order->amount, 2) }} лв.</td>
						<td align="center" valign="middle" class="trc5"><span style="color:{{ $order->statusRelation->color }}">{{ $order->statusRelation->name }}</span></td>
						<td align="center" valign="middle" class="trc6">
                            <a href="{{ route('profile.orders.show', $order->number) }}">
								<p></p><em>разгледай</em>
							</a>
                        </td>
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
