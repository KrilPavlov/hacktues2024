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
										@if(Auth::check() && Auth::user()->isB2b())
                    <li><a href="{{ route('b2b.profile') }}">Профил</a>
                    <p></p>
                    </li>
                    @else
                    <li><a href="{{ route('login') }}">Профил</a>
                    <p></p>
                    </li>
                    @endif
                    <li>Е-бюлетин</li>
                </ul>
            </span>
        </div>
        <span class="count">
            <h1><strong>Електронен </strong>бюлетин</h1>
        </span>
    </section>
    <section class="page">
		<span class="count">
			<div class="h5">Задайте бюлетините, които желаете да получавате на своя имейл адрес.</div>
			<form action="{{ route('newsletter.update') }}" method="POST" id="newsletter-profile-form">
                @csrf
                @method('PUT')
                <div class="login">
				<div class="checkbox">
					<input type="checkbox" id="news1" value="1" name="check1" {{ in_array($newsletter->active, [1,2,3,5]) ? 'checked' : '' }}>
					<label for="news1"></label>
				</div>
				<label for="news1" class="txt">Оферти и акции</label><br>
				<div class="checkbox">
					<input type="checkbox" id="news2" value="2" name="check2" {{ in_array($newsletter->active, [1,2,4,6]) ? 'checked' : '' }}>
					<label for="news2"></label>
				</div>
				<label for="news2" class="txt">Нови продукти</label><br>
				<div class="checkbox">
					<input type="checkbox" id="news3" value="3" name="check3" {{ in_array($newsletter->active, [1,3,4,7]) ? 'checked' : '' }}>
					<label for="news3"></label>
				</div>
				<label for="news3" class="txt">Други</label><br><br>
				<small id="newsresult"></small>
				<a id="news" href="javascript:;" onclick="event.preventDefault(); document.getElementById('newsletter-profile-form').submit()" class="button">Редактирай</a>
			    </div>
            </form>
			<div class="clear"></div>
		</span>
	</section>
</main>
@endsection
