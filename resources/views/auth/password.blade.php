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
					<li><a href="https://maxauto24.com/">Начало</a><p></p></li>
					<li><a href="https://maxauto24.com/profil/">Профил</a><p></p></li>
					<li>Данни за достъп</li>
				</ul>
			</span>
		</div>
		<span class="count"><h1><strong>Данни  </strong>за достъп</h1></span>
	</section>
    <section class="page">
		<span class="count"><strong>Можете да промените своите данни за достъп.</strong><br>Не забравяйте, че сигурността на Вашите лични данни е важна. Трябва да използвате сигурна парола и да я променяте от време на време.<br><br>
			<div class="login">
				<input type="password" id="oldpass" placeholder="Стара парола">
				<input type="password" id="newpass" placeholder="Нова парола">
				<input type="password" id="againpass" placeholder="Повтори новата парола">
				<small id="presult"></small>
				<a id="change" class="button">Смени</a>
			</div>
			<div class="clear"></div>
		</span>
	</section>
</main>
@endsection