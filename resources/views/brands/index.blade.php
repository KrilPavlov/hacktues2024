@extends('layouts.master')
@section('content')

<!-- Custom css  -->
<link rel="stylesheet" href="{{ asset('css/headline.css') }}">
<link rel="stylesheet" href="{{ asset('css/brands.css') }}">

<main>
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
