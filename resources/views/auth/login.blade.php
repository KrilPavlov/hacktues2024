@extends('layouts.master')
@section('content')

<!-- Custom css  -->
<link rel="stylesheet" href="{{ asset('css/headline.css') }}">
<link rel="stylesheet" href="{{ asset('css/login.css') }}">

<main>
    <section class="headline">
        <div class="breadcrumbs">
            <span class="count">
                <ul>
                    <li><a href="https://maxauto24.com/">Начало</a>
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
					<small id="lresult"></small>
					<a id="lsend" class="button">Вход</a>
					<a class="forgot">Забравена парола за достъп?</a>
					<div class="clear"></div>
					<div id="forgot" class="password">
						<div class="h3">Забравен достъп</div>Въведете вашия E-mail адрес от регистрацията и ще получите новата си парола за достъп на него.
						<input type="text" id="email" placeholder="Вашият e-mail адрес">
						<small id="fresult"></small>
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
						<label class="accept" for="accept">Прочетох и приемам <a href="https://maxauto24.com/obshti-usloviya/">Общи условия</a>, <a href="https://maxauto24.com/biskvitki/">Бисквитки</a> и <a href="https://maxauto24.com/poveritelnost/">Политика на поверителност</a></label>
						<div class="clear"></div><br>
						<strong id="code">Код за сигурност: </strong><div class="g-recaptcha" data-sitekey="6Lddt9AUAAAAAA0ZtXJEG2FxmFBa4Flqu9k8nHfV"><div style="width: 304px; height: 78px;"><div><iframe title="reCAPTCHA" src="https://www.google.com/recaptcha/api2/anchor?ar=1&amp;k=6Lddt9AUAAAAAA0ZtXJEG2FxmFBa4Flqu9k8nHfV&amp;co=aHR0cHM6Ly9tYXhhdXRvMjQuY29tOjQ0Mw..&amp;hl=en&amp;v=eKRIyK-9MtX6JxeZcNZIkfUq&amp;size=normal&amp;cb=46t8238y2p7l" width="304" height="78" role="presentation" name="a-sz8pylejadsr" frameborder="0" scrolling="no" sandbox="allow-forms allow-popups allow-same-origin allow-scripts allow-top-navigation allow-modals allow-popups-to-escape-sandbox"></iframe></div><textarea id="g-recaptcha-response" name="g-recaptcha-response" class="g-recaptcha-response" style="width: 250px; height: 40px; border: 1px solid rgb(193, 193, 193); margin: 10px 25px; padding: 0px; resize: none; display: none;"></textarea></div><iframe style="display: none;"></iframe></div>
					</div>
					<small id="sresult"></small>
					<a class="button regist ">Регистриране</a>
					<a class="button acc">Създай акаунт</a>
				</div>
				<div class="clear"></div>
			</span>
		</section>
</main>
@endsection