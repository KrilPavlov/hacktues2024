@extends('layouts.master')

@section('content')
{{--  TODO SEO  --}}

    <!-- Custom CSS  -->
    <link rel="stylesheet" href="{{ asset('css/headline.css') }}">
    <link rel="stylesheet" href="{{ asset('css/success.css') }}">

<main>
<section class="headline">
    <div class="breadcrumbs">
        <span class="count">
            <ul>
                <li>
                    <a href="{{ route('home') }}">Начало</a>
                    <p></p>
                </li>
                <li>
                    <a href="{{ route('checkout') }}">Поръчване</a>
                    <p></p>
                </li>
                <li>Изпратена поръчка</li>
            </ul>
        </span>
    </div>
    <span class="count">
        <h1><strong>Изпратена </strong>поръчка</h1>
    </span>
</section>
<section class="page">
    <span class="count">
        <div class="thanks"><span class="success"></span>
            <div class="h3">Благодарим Ви за извършената поръчка!</div><br><br>Скоро ще получите обаждане от наш служител<br>за потвърждение на Вашата поръчка.<br><br>
            <div class="orderinfo">
                <img src="https://chart.googleapis.com/chart?cht=qr&amp;chs=90x90&amp;chld=L|0&amp;chl=https://maxauto24.com/profil/porachki/494632966/&amp;choe=UTF-8" alt="Изпратена поръчка" title="Изпратена поръчкаMaxAuto24.com">
                <span>Номер на поръчката: <strong>494632966</strong><br>Тотал: <strong>9.99 лв.</strong><br>Метод на плащане: <strong>Плащане при доставка</strong><br>Стокова разписка ще бъде изпратена на e-mail: <a href="mailto:test@gmail.com">test@gmail.com</a></span>
                <p class="clear"></p>
            </div>
            <div class="d-flex align-items-center justify-content-center">
                <a href="https://maxauto24.com/" class="btn">Начало</a>
                <a href="https://maxauto24.com/profil/" class="button">Профил</a>
            </div>
        </div>
        <div class="clear"></div>
    </span>
</section>
</main>

@endsection
