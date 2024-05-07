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
				<li><a href="https://maxauto24.com/">Начало</a><p></p></li>
			</ul>
		</span>
	</div>
    <span class="count"><h1>{{$page->name}}</h1></span>
</section>
<section class="page"><span class="count"><p class="MsoNormal"><span lang="EN-US" style="mso-ansi-language:EN-US">
    {!!$page->text!!}
    </span></p>
</section>
</main>
@endsection
