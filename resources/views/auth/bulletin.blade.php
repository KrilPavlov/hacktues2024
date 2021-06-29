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
			<div class="login">
				<div class="checkbox">
					<input type="checkbox" id="news1" name="check">
					<label for="news1"></label>
				</div>
				<label for="news1" class="txt">Оферти и акции</label><br>
				<div class="checkbox">
					<input type="checkbox" id="news2" name="check">
					<label for="news2"></label>
				</div>
				<label for="news2" class="txt">Нови продукти</label><br>
				<div class="checkbox">
					<input type="checkbox" id="news3" name="check">
					<label for="news3"></label>
				</div>
				<label for="news3" class="txt">Други</label><br><br>
				<small id="newsresult"></small>
				<a id="news" class="button">Редактирай</a>
			</div>
			<div class="clear"></div>
		</span>
	</section>
</main>
@endsection