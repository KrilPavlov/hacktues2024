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
					<li><a href="https://maxauto24.com/">Начало</a>
						<p></p>
					</li>
					<li><a href="https://maxauto24.com/profil/">Профил</a>
						<p></p>
					</li>
					<li><a href="https://maxauto24.com/profil/porachki/">Поръчки и връщания</a>
						<p></p>
					</li>
					<li>Поръчка 129749612</li>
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
			<strong>Дата: </strong>30 Юни 2021 в 09:49<br>
			<strong>Статус: </strong><span style="color:#05abe8;">предадена на куриер</span><hr>
			<article>
				<div class="h4">Данни за фактуриране</div><hr><div class="h5">Метод на плащане: </div><br>Плащане при доставка<br>Моля, палатете на доставчика в момента на пристигане на Вашата поръчка.</article>
			<article>
				<div class="h4">Данни за доставка</div><strong>До офис на EKONT: </strong><br>СОФИЯ - МЛАДОСТ 1 (ЖК), гр. СОФИЯ жк МЛАДОСТ 1 бл. 12А МАГАЗИН 14, СТОЛИЧНА, СОФИЯ (СТОЛИЦА)<br><br><hr><div class="h5">Тип на доставка: </div><br>
				<strong>Speedy до офис</strong><br>Вашата поръчка трябва да пристигне до 1-2 работни дни след извършване на плащането.<br><br>Може да проследите пратката на страницата на доставчика: <a href="https://www.speedy.bg/bg/track-shipment?shipmentNumber=61449162426" target="_blank">Speedy</a><br>Номер за проследяване: <strong>61449162426</strong></article>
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