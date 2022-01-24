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
            <h1><strong>Потребителски </strong>профил</h1>
        </span>
    </section>
    <section class="page">
    <span class="count">
        <strong>Здравей, {{ Auth::user()->name }} !</strong><br><br>От потребителския профил на твоя акаунт имаш възможност да видиш и редактираш потребителските си данни, харесаните от теб продукти, а също така да следиш направените от теб поръчки и техния текущ статус.<br><br>
        <small id="outresult"></small>
        <a id="logout" class="button" onclick="event.preventDefault(); document.getElementById('logout-form').submit();">Изход</a><br><br>
        <hr>
        <aside>
            <div class="h4">Гараж</div>
            Лесен начин за търсене на авто аксесоари съвместими с Вашият автомобил. Може да добавяте и редактирате автомобили задавайки прецизно модел и година за абсольтно точен резултат.
        </aside>
        <a href="https://maxauto24.com/garazh/" class="button">Провери</a>
        <div class="cleall"></div>
        <hr>
        <aside>
            <div class="h4">Любими</div>
            Лесен начин за достъп до всички харесани от Вас продукти или оставени за разглеждане по-късно. Може да добавяте и редактирате продуктите от списъка спрямо Вашите потребности и желания във всеки един момент.
        </aside>
        <a href="{{ route('favorite') }}" class="button">Разгледай</a>
        <div class="cleall"></div>
        <hr>
        <aside>
            <div class="h4">Поръчки и връщания</div>
            Вижте информацията и статуса на Вашите поръчки. Освен това можете да анулирате поръчката, да ги заявите за връщане или да изтеглите фактурата за всяка от Вашите покупки в PDF формат.
        </aside>
        <a href="{{ route('profile.orders') }}" class="button">Управление</a>
        <div class="cleall"></div>
        <hr>
        <aside>
            <div class="h4">Адресен указател</div>
            Използвайте адресния указател, за да съхраните толкова адреси, колкото пожелаете (на Вашия дом, офис, семейна вила и др.). Това означава, че няма да се налага да попълвате адреса за доставка или фактуриране всеки път, когато правите поръчка.
        </aside>
        <a href="{{ route('profile.address') }}" class="button">Подробно</a>
        <div class="cleall"></div>
        <hr>
        <aside>
            <div class="h4">Лични данни</div>
            Можете да влизате и да променяте личните данни (име, телефонен номер и т.н.), за да ускорите бъдещите си покупки и да ни уведомите за промени в данните Ви за контакт.
        </aside>
        <a href="{{ route('personal_info') }}" class="button">Редактирай</a>
        <div class="cleall"></div>
        <hr>
        <aside>
            <div class="h4">Данни за достъп</div>
            Можете да промените своите данни за достъп. Не забравяйте, че сигурността на Вашите лични данни е важна. Трябва да използвате сигурна парола и да я променяте от време на време.
        </aside>
        <a href="https://maxauto24.com/profil/dostap/" class="button">Смени</a>
        <div class="cleall"></div>
        <hr>
        <aside>
            <div class="h4">Е-бюлетин</div>
            Задайте бюлетините, които желаете да получавате на своя имейл адрес.
        </aside>
        <a href="{{ route('newsletter.edit') }}" class="button">Промени</a>
        <div class="cleall"></div>
    </span>
</section>

</main>
@endsection
