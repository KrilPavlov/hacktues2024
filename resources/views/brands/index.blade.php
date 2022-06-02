@extends('layouts.master')

@section('title', 'Автоаксесоари по Марка Автомобил | '.config('app.name'))
@section('description', 'Изберете автоаксесоар по марка автомобил в 【MaxAuto24】 Обадете се на ✆ 0895 536 988 ✈ Сигурна и бърза доставка до 48 часа.')

@section('content')

<!-- Custom css  -->
<link rel="stylesheet" href="{{ asset('css/headline.css') }}">
<link rel="stylesheet" href="{{ asset('css/brands.css') }}">

<main class="cookie">
<section class="headline">
		<div class="breadcrumbs">
			<span class="count">
				<ul>
					<li><a href="{{ route('home') }}">Начало</a><p></p></li>
					<li>Съвместимост</li>
				</ul>
			</span></div>

        <span class="count"><h1><strong>Всички </strong>марки</h1></span>
    </section>
    <section class="page">
        <span class="count wdt">
            @foreach($brands as $singleBrand)
            <a href="{{ route('compatibility.brand', ['brand' => $singleBrand->url]) }}" class="manufacturer">{{ $singleBrand->name }}<p></p></a>
            @endforeach
            <div class="cleall"></div>
        </span>
    </section>
</main>
@endsection
