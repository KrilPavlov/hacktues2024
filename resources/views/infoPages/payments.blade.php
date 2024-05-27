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
					<li><a href="https://maxauto24.com/">Начало</a>
						<p></p>
					</li>
					<li><a href="https://maxauto24.com/polezno/">Полезно</a>
						<p></p>
					</li>
					<li>Методи на плащане</li>
				</ul>
			</span>
		</div>
		<span class="count">
			<h1><strong>Начини </strong>на плащане</h1>
		</span>
	</section>
	<section class="page">
		<span class="count">За максимално удовлетворение и улеснение на своите клиенти Онлайн Магазин <strong>www.maxauto24.com</strong> предлага различни методи на плащане.<br>
			Всеки клиент има възможността да избере подходящия за него метод на плащане съобразно индивидуалните си нужди и желания.<div class="cleall"></div>
			<div class="tabs"><a href="#tab1" id="tabtn1" class="select">
					<p class="icon1"></p><em>Чрез Кредитна<br>или дебитна карта</em>
					<div class="clear"></div>
				</a><a href="#tab2" id="tabtn2" class="">
					<p class="icon2"></p><em>Наложен<br>платеж</em>
					<div class="clear"></div>
				</a><a href="#tab3" id="tabtn3" class="">
					<p class="icon3"></p><em>Банков<br>превод</em>
					<div class="clear"></div>
				</a>
				<div class="clear"></div>
			</div>
			<div id="tab1" data-id="1" class="content" style="display: block;">
				{!! App\Models\Info::where('id', 12)->first()->text !!}
			</div>
			<div id="tab2" data-id="2" class="content" style="display: none;">
				{!! App\Models\Info::where('id', 13)->first()->text !!}
			</div>
			<div id="tab3" data-id="3" class="content" style="display: none;">
				{!! App\Models\Info::where('id', 14)->first()->text !!}
			</div>
			<div class="cleall"></div>
		</span>
	</section>

</main>
@endsection