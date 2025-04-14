@extends('layouts.master')

@section('meta_robots')
    <meta name="robots" content="noindex, follow" />
@endsection

@push('head_scripts')
    <script src="https://www.google.com/recaptcha/api.js"></script>
@endpush

@section('content')

<!-- Custom css  -->
<link rel="stylesheet" href="{{ asset('css/headline.css') }}">
<link rel="stylesheet" href="{{ asset('css/login.css') }}">
<link rel="stylesheet" href="{{ asset('css/styleb2b.css') }}">

<main class="cookie">
    <section class="headline">
        <div class="breadcrumbs">
            <span class="count">
                <ul>
                    <li><a href="{{ route('home') }}">Начало</a>
                        <p></p>
                    </li>
                    <li>Профил</li>
                </ul>
            </span>
        </div>
        <span class="count">
            <h1><strong>Потребителски </strong>профил</h1>
        </span>
    </section>
    <section class="page">
			<span class="count">
				<div class="login">
					<div class="h3">Регистрирани клиенти</div>Имате регистриран акаунт в нашия сайт, моля влезте в него.<br><br>
					<input type="text" id="user" placeholder="E-mail адрес">
					<input type="password" id="pass" placeholder="Парола">
					<span id="lresult"></span>
					<a id="lsend" class="button">Вход</a>
					<a class="forgot">Забравена парола за достъп?</a>
					<div class="clear"></div>
					<div id="forgot" class="password">
						<div class="h3">Забравен достъп</div>Въведете вашия E-mail адрес от регистрацията и ще получите новата си парола за достъп на него.
						<input type="text" id="email" placeholder="Вашият e-mail адрес">
						<span id="fresult"></span>
						<a id="psend" class="button">Изпрати</a>
					</div>
				</div>
				<div class="social">
					<div class="h3">Социални профили</div>Използвайте Вашите социални профили за мигновен вход и регистрация в сайта единствено и само с няколко кликвания.<br>
					<a href="https://www.facebook.com/v2.3/dialog/oauth?client_id=570833946803966&amp;redirect_uri=https%3A%2F%2Fmaxauto24.com%2Fprofil%2F&amp;state=ba2c580ff893c11e9fc4877bc1bbb80d&amp;sdk=php-sdk-4.0.23&amp;scope=email%2Cpublic_profile" class="facebook"><p></p>Достъп през Facebook</a>
				</div>
				<div class="sigin">
					<div class="h3">Нови клиенти</div>Създавайки акаунт в нашия сайт, Вие ще можете да поръчвате по-бързо запазвайки Вашите лични данни и данните Ви за доставка на поръчаните продукти, данни за фактуриране, харесани от Вас продукти, а също така ще може да проследявате поръчките си и тяхното състояние.<br>
					<div id="registration" class="registration">
						<div class="h4">Създай персонален акаунт</div>Въведените данни ще бъдат запазени във Вашия акаунт за да улеснят бъдещите Ви покупки в нашия сайт.<br><br>
						<input type="text" id="name" placeholder="Вашето име">
						<input type="text" id="mail" placeholder="E-mail">
						<input type="text" id="phone" placeholder="Телефон"><br>
						<input type="password" id="password" placeholder="Парола">
						<input type="password" id="again" placeholder="Повтори паролата">
						<div class="checkbox"><input type="checkbox" id="subscrib" name="check"><label for="subscrib"></label></div><label for="subscrib" class="txt">Запиши се за e-бюлетина ни</label>
						<div class="cleall"></div><br>
						<div class="checkbox"><input type="checkbox" id="accept" name="check"><label for="accept"></label></div>
						<label class="accept" for="accept">Прочетох и приемам <a href="{{ route('terms') }}">Общи условия</a>, <a href="{{ route('cookies') }}">Бисквитки</a> и <a href="{{ route('privacy_policy') }}">Политика на поверителност</a></label>
						<div class="clear"></div><br>
						<strong id="code">Код за сигурност: </strong>
						{{-- <div class="g-recaptcha mt-3" data-sitekey="{{ config('website.captcha_key') }}"></div> --}}
					</div>
					<span id="sresult"></span>
					<a class="button regist ">Регистриране</a>
					<a class="button acc">Създай акаунт</a>
				</div>
{{-- 
				<div class="b2b-login">
				<div class="login b2b">
					<div class="h3">Вход за Търговци</div>Имате регистриран акаунт в нашия сайт, моля влезте в него.<br><br>
					<input type="text" id="b2b-user" placeholder="E-mail адрес">
					<input type="password" id="b2b-pass" placeholder="Парола">
					<span id="lresult-b2b"></span>
					<a id="lsend-b2b" class="button">Вход</a>
					<a class="forgot-b2b">Забравена парола за достъп?</a>
					<div class="clear"></div>
					<div id="forgot-b2b" class="password">
						<div class="h3">Забравен достъп</div>Въведете вашия E-mail адрес от регистрацията и ще получите новата си парола за достъп на него.
						<input type="text" id="email-b2b" placeholder="Вашият e-mail адрес">
						<span id="fresult-b2b"></span>
						<a id="psend-b2b" class="button">Изпрати</a>
					</div>
				</div>
				<div class="sigin b2b">
					<div class="h3">ЗАЯВКА ЗА РЕГИСТРАЦИЯ В B2B</div>Създавайки акаунт в нашия сайт, Вие ще можете да поръчвате по-бързо запазвайки Вашите лични данни и данните Ви за доставка на поръчаните продукти, данни за фактуриране, харесани от Вас продукти, а също така ще може да проследявате поръчките си и тяхното състояние.<br>
					<div id="registration-b2b" class="registration-b2b" @if($errors->b2b->any()) style="display: block;" @endif>
					<form action="{{ route('b2b.register') }}" method="POST" id="b2b-reg-form">
							@csrf
							<div class="h4">Създай персонален акаунт</div>Въведените данни ще бъдат запазени във Вашия акаунт за да улеснят бъдещите Ви покупки в нашия сайт.<br><br>
							<input @if($errors->b2b->has('first_name')) class="error" @endif type="text" id="first-name" name="first_name" placeholder="Име" value="{{ old('first_name') }}">
								@if($errors->b2b->has('first_name')) <span class="error">{{ $errors->b2b->first('first_name') }}</span> @endif
							<input @if($errors->b2b->has('last_name')) class="error" @endif type="text" id="last-name" name="last_name" placeholder="Фамилия" value="{{ old('last_name') }}">
								@if($errors->b2b->has('last_name')) <span class="error">{{ $errors->b2b->first('last_name') }}</span> @endif
							<input 	@if($errors->b2b->has('mail')) class="error" @endif type="email" id="mail" name="mail" placeholder="E-mail" value="{{ old('mail') }}">
								@if($errors->b2b->has('mail')) <span class="error">{{ $errors->b2b->first('mail') }}</span> @endif
							<input @if($errors->b2b->has('phone')) class="error" @endif type="tel" id="phone" placeholder="Телефон" name="phone" value="{{ old('phone') }}">
								@if($errors->b2b->has('phone')) <span class="error">{{ $errors->b2b->first('phone') }}</span> @endif
								<br>
							<input @if($errors->b2b->has('company')) class="error" @endif type="text" id="company" placeholder="Фирма" name="company" value="{{ old('company') }}">
								@if($errors->b2b->has('company')) <span class="error">{{ $errors->b2b->first('company') }}</span> @endif
							<input @if($errors->b2b->has('vat')) class="error" @endif type="text" id="vat" placeholder="ЕИК" name="vat" value="{{ old('vat') }}">
								@if($errors->b2b->has('vat')) <span class="error">{{ $errors->b2b->first('vat') }}</span> @endif
							<div class="clear"></div>
							<strong id="code">Код за сигурност: </strong>
							{{-- <div class="g-recaptcha mt-3" data-sitekey="{{ config('website.captcha_key') }}"></div> --}}
					{{-- </form>
					</div>
					<span id="sresult-b2b"></span>
					<a class="button regist-b2b ">ЗАЯВИ</a>
					<a class="button acc-b2b" onclick="event.preventDefault(); document.getElementById('b2b-reg-form').submit();">ЗАЯВИ</a>
				</div>
				</div>
				 --}}
				<div class="clear"></div>
				<hr style="border-color:#D8D8D8">
				<div class="b2b-banner">
					<div class="b2b-banner-logo-holder">
						<img src="{{asset('assets/media/logos/paolo-logo.webp')}}" alt="paolo-car-accessories-logo">
					</div>
					<h2 class="b2b-banner-heading">СТАНИ ЧАСТ ОТ НАШАТА ТЪРГОВСКА МРЕЖА</h2>
					<a class="b2b-banner-btn" href="https://paolo.ltd/">ВХОД B2B</a>
				</div>
			</span>
		</section>
</main>
@endsection
