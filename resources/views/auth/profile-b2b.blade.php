@extends('layouts.master')

@section('canonical')@endsection
@section('meta_robots')
    <meta name="robots" content="noindex, follow" />
@endsection

@section('content')

<!-- Custom CSS  -->
<link rel="stylesheet" href="{{ asset('css/profile.css') }}">
<link rel="stylesheet" href="{{ asset('css/headline.css') }}">

<main class="cookie">
    <section class="headline">
        <div class="breadcrumbs">
            <span class="count">
                <ul>
                    <li>
                        <a href="{{ route('login') }}">Начало</a>
                        <p></p>
                    </li>
                    <li>Профил</li>
                </ul>
            </span>
        </div>
        <span class="count">
            <h1><strong>Потребителски профил</strong> на търговец</h1>
        </span>
    </section>
    <section class="page">
    <span class="count">
        <strong>Здравей, {{ Auth::user()->name }} !</strong><br><br>От потребителския профил на твоя акаунт имаш възможност да видиш и редактираш потребителските си данни, харесаните от теб продукти, а също така да следиш направените от теб поръчки и техния текущ статус.<br><br>
        <small id="outresult"></small>
        <a id="logout" class="button" onclick="event.preventDefault(); document.getElementById('logout-form').submit();">Изход</a><br><br>
        <hr>
        <aside>
            <div class="h4">ОБЩА ИНФОРМАЦИЯ</div>
            От потребителския профил на вашият акаунт имате възможност да видите и редактирате потребителските си данни, харесаните от теб продукти, а също така да следите направените от Вас поръчки и техния текущ статус.
        </aside>
        <a href="{{ route('terms-b2b') }}" class="button">Разгледай</a>
        <div class="cleall"></div>
        <hr>
        <aside>
            <div class="h4">ПОРЪЧКИ</div>
            От потребителския профил на вашият акаунт имате възможност да видите и редактирате потребителските си данни, харесаните от теб продукти, а също така да следите направените от Вас поръчки и техния текущ статус.
        </aside>
        <a href="{{ route('profile.orders') }}" class="button">УПРАВЛЕНИЕ</a>
        <div class="cleall"></div>
        <hr>
        <aside>
            <div class="h4">ДОКУМЕНТИ</div>
            От потребителския профил на вашият акаунт имате възможност да видите и редактирате потребителските си данни, харесаните от теб продукти, а също така да следите направените от Вас поръчки и техния текущ статус.
        </aside>
        <a href="{{ route('profile.address') }}" class="button">Редактирай</a>
        <div class="cleall"></div>
        <hr>
        <aside>
            <div class="h4">НЕ ПЛАТЕНИ ДОКУМЕНТИ</div>
            От потребителския профил на вашият акаунт имате възможност да видите и редактирате потребителските си данни, харесаните от теб продукти, а също така да следите направените от Вас поръчки и техния текущ статус.
        </aside>
        <a href="{{ route('personal_info') }}" class="button">Редактирай</a>
        <div class="cleall"></div>
        <hr>
        <aside>
            <div class="h4">АДРЕС ЗА ДОСТАВКА</div>
            От потребителския профил на вашият акаунт имате възможност да видите и редактирате потребителските си данни, харесаните от теб продукти, а също така да следите направените от Вас поръчки и техния текущ статус.
        </aside>
        <a href="https://maxauto24.com/profil/dostap/" class="button">ПОДРОБНО</a>
        <div class="cleall"></div>
        <hr>
        <aside>
            <div class="h4">Заявка за редактиране на поръчка</div>
            От потребителския профил на вашият акаунт имате възможност да видите и редактирате потребителските си данни, харесаните от теб продукти, а също така да следите направените от Вас поръчки и техния текущ статус.
        </aside>
        <a href="{{ route('newsletter.edit') }}" class="button">Редактирай</a>
        <div class="cleall"></div>
        <hr>
        <aside>
            <div class="h4">Избрани продукти</div>
            От потребителския профил на вашият акаунт имате възможност да видите и редактирате потребителските си данни, харесаните от теб продукти, а също така да следите направените от Вас поръчки и техния текущ статус.
        </aside>
        <a href="{{ route('favorite-b2b') }}" class="button">Редактирай</a>
        <div class="cleall"></div>
        <hr>
    </span>
</section>

</main>
@endsection
