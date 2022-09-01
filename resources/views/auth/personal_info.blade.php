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
				<form action="{{ route('profile.update') }}" method="POST" id="profile-form">
                    @csrf
                    <input type="text" id="name" name="name" placeholder="Име" value="{{ Auth::user()->name }}">
                    <input type="text" id="surname" name="surname" placeholder="Фамилия" value="{{ Auth::user()->surname }}">
                    <input type="text" id="mail" name="mail" placeholder="E-mail адрес" value="{{ Auth::user()->email }}" disabled="">
                    <input type="text" id="phone" name="phone" placeholder="Телефон за връзка" value="{{ Auth::user()->phone }}">
                    <small id="cresult"></small>
                    <a href="javascript:;" onclick="event.preventDefault(); document.getElementById('profile-form').submit();" id="edit" class="button">Редактирай</a>
                </form>
			</div>
			<div class="clear"></div>
		</span>
	</section>
</main>
@endsection
