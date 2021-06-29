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
                    <li>Лични данни</li>
                </ul>
            </span>
        </div>
        <span class="count">
            <h1><strong>Лични </strong>данни</h1>
        </span>
    </section>
    <section class="page">
		<span class="count">Можете да влизате и да променяте личните данни (име, телефонен номер и т.н.), за да ускорите бъдещите си покупки и да ни уведомите за промени в данните Ви за контакт.<br><br>
			<div class="login">
				<input type="text" id="name" placeholder="Име" value="Weband">
				<input type="text" id="surname" placeholder="Фамилия" value="">
				<input type="text" id="mail" placeholder="E-mail адрес" value="a.miladinov.97@gmail.com" disabled="">
				<input type="text" id="phone" placeholder="Телефон за връзка" value="08888888">
				<small id="cresult"></small>
				<a id="edit" class="button">Редактирай</a>
			</div>
			<div class="clear"></div>
		</span>
	</section>
</main>
@endsection