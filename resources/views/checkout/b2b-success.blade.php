@extends('layouts.master')

@section('content')
    <!-- Custom CSS  -->
    <link rel="stylesheet" href="{{ asset('css/headline.css') }}">
    <link rel="stylesheet" href="{{ asset('css/success.css') }}">

    <main class="cookie">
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
        <div class="thanks">
            @if(in_array($order->payment, [1,2,5]))
                <span class="success"></span>
                <div class="h3">Благодарим Ви за извършената поръчка!</div><br><br>
                @if($order->confirm)
                    Скоро ще получите обаждане от наш служител<br>за потвърждение на Вашата поръчка.<br><br>
                @else
                    Вашата поръчка ще бъде изпратена.<br><br>
                @endif
                <div class="orderinfo">
                    <img src="https://chart.googleapis.com/chart?cht=qr&amp;chs=90x90&amp;chld=L|0&amp;chl={{ route('profile.orders.show', $order->number) }}&amp;choe=UTF-8" alt="Изпратена поръчка" title="Изпратена поръчкаMaxAuto24.com">
                    <span>Номер на поръчката: <strong>{{ $order->number }}</strong><br>
                        Тотал: <strong>{{ number_format($order->amount, 2, '.', ' ') }} лв. / {{convertInEur($order->amount)}}</strong><br>
                        Метод на плащане: <strong>{{ $order->getPaymentMethodName() }}</strong><br>
                        Стокова разписка ще бъде изпратена на e-mail: <a href="mailto:{{ $order->orderUser->email }}">{{ $order->orderUser->email }}</a></span>
                    <p class="clear"></p>
                </div>
                <div class="d-flex align-items-center justify-content-center">
                    <a href="{{ route('home') }}" class="btn">Начало</a>
                    <a href="{{ route('login') }}" class="button">Профил</a>
                </div>
            @endif
        </div>
        <div class="clear"></div>
    </span>
        </section>
    </main>

@endsection
