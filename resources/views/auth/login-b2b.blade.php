@extends('layouts.master')
@section('content')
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
            <div class="h3">Забравен достъп</div>Въведете вашия E-mail адрес от регистрацията и ще получите новата
            си парола за достъп на него.
            <input type="text" id="email-b2b" placeholder="Вашият e-mail адрес">
            <span id="fresult-b2b"></span>
            <a id="psend-b2b" class="button">Изпрати</a>
        </div>
    </div>
    <div class="sigin b2b">
        <div class="h3">ЗАЯВКА ЗА РЕГИСТРАЦИЯ В B2B</div>Създавайки акаунт в нашия сайт, Вие ще можете да поръчвате
        по-бързо запазвайки Вашите лични данни и данните Ви за доставка на поръчаните продукти, данни за фактуриране,
        харесани от Вас продукти, а също така ще може да проследявате поръчките си и тяхното състояние.<br>
        <div id="registration-b2b" class="registration-b2b"
            @if ($errors->b2b->any()) style="display: block;" @endif>
            <form action="{{ route('b2b.register') }}" method="POST" id="b2b-reg-form">
                @csrf
                <div class="h4">Създай персонален акаунт</div>Въведените данни ще бъдат запазени във Вашия акаунт за
                да улеснят бъдещите Ви покупки в нашия сайт.<br><br>
                <input @if ($errors->b2b->has('first_name')) class="error" @endif type="text" id="first-name"
                    name="first_name" placeholder="Име" value="{{ old('first_name') }}">
                @if ($errors->b2b->has('first_name'))
                    <span class="error">{{ $errors->b2b->first('first_name') }}</span>
                @endif
                <input @if ($errors->b2b->has('last_name')) class="error" @endif type="text" id="last-name"
                    name="last_name" placeholder="Фамилия" value="{{ old('last_name') }}">
                @if ($errors->b2b->has('last_name'))
                    <span class="error">{{ $errors->b2b->first('last_name') }}</span>
                @endif
                <input @if ($errors->b2b->has('mail')) class="error" @endif type="email" id="mail"
                    name="mail" placeholder="E-mail" value="{{ old('mail') }}">
                @if ($errors->b2b->has('mail'))
                    <span class="error">{{ $errors->b2b->first('mail') }}</span>
                @endif
                <input @if ($errors->b2b->has('phone')) class="error" @endif type="tel" id="phone"
                    placeholder="Телефон" name="phone" value="{{ old('phone') }}">
                @if ($errors->b2b->has('phone'))
                    <span class="error">{{ $errors->b2b->first('phone') }}</span>
                @endif
                <br>
                <input @if ($errors->b2b->has('company')) class="error" @endif type="text" id="company"
                    placeholder="Фирма" name="company" value="{{ old('company') }}">
                @if ($errors->b2b->has('company'))
                    <span class="error">{{ $errors->b2b->first('company') }}</span>
                @endif
                <input @if ($errors->b2b->has('vat')) class="error" @endif type="text" id="vat"
                    placeholder="ЕИК" name="vat" value="{{ old('vat') }}">
                @if ($errors->b2b->has('vat'))
                    <span class="error">{{ $errors->b2b->first('vat') }}</span>
                @endif
                <div class="clear"></div>
                <strong id="code">Код за сигурност: </strong>
                <div class="g-recaptcha mt-3" data-sitekey="{{ config('website.captcha_key') }}"></div>
            </form>
        </div>
        <span id="sresult-b2b"></span>
        <a class="button regist-b2b ">ЗАЯВИ</a>
        <a class="button acc-b2b" onclick="event.preventDefault(); document.getElementById('b2b-reg-form').submit();">ЗАЯВИ</a>
    </div>
    </div>
@endsection
