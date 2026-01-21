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
</main>
@endsection
