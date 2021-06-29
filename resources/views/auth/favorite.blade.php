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
                    <li>Любими</li>
                </ul>
            </span>
        </div>
        <span class="count">
            <h1><strong>Любими </strong>продукти</h1>
        </span>
    </section>
    <section class="page">
    <span class="count">
        <div class="filters">
            <a id="scount" class="button">Подредба</a>
            <div id="content" class="content">
                <div class="show">
                    <strong>Продукта: </strong>
                    <a dir="20" class="shows select">20</a>
                    <a dir="40" class="shows">40</a>
                    <a dir="60" class="shows">60</a>
                </div>
                <div class="type">
                    <strong>Покажи: </strong>
                    <a dir="0" class="types grile">Решетка</a>
                    <a dir="1" class="types list select">Списък</a>
                </div>
                <div class="order">
                    <strong>Подреди по: </strong>
                    <span class="slct">
                        <select id="order">
                            <option value="0" selected="">Подразбиране</option>
                            <option value="1">А-Я възходящо</option>
                            <option value="2">Я-А низходящо</option>
                            <option value="3">Цена възходящо</option>
                            <option value="4">Цена низходящо</option>
                            <option value="5">Нови продукти</option>
                            <option value="6">Намелени продукти</option>
                        </select>
                    </span>
                </div>
            </div>
            <div class="cleall"></div>
        </div><a href="https://maxauto24.com/pr-originalen-zaden-spoyler-mercedes-e-class-sedan-w213/" id="item10342" class="item list">
            <meta itemprop="position" content="1">
            <div class="img"><img width="244px" height="244px" alt="Любими продукти - 1" title="Любими продукти - 1 - MaxAuto24.com" itemprop="image" class="lazy" src="https://maxauto24.com/Images/Items/Medium/36980.jpg" style=""><big id="10342">премахни</big></div>
            <div class="info">
                <div class="name" itemprop="name">Оригинален заден спойлер Mercedes E-CLASS SEDAN W213</div>
                <p>Номер на артикул: <strong>121226</strong></p>
            </div>
            <div class="descrition"></div>
            <div class="price">999.99<sub> лв.</sub></div>
            <div class="status"><em class="available"></em>в наличност</div>
            <div class="reating"><em class="null"></em><em class="null"></em><em class="null"></em><em class="null"></em><em class="null"></em></div>
            <div class="cleall"></div>
            <div class="buy" data-id="10342" data-name="Оригинален заден спойлер Mercedes E-CLASS SEDAN W213" data-price="999.99">Закупи</div>
        </a><a href="https://maxauto24.com/pr-avtoalarma-2319/" id="item4783" class="item list">
            <meta itemprop="position" content="2">
            <div class="img"><img width="244px" height="244px" alt="Любими продукти - 2" title="Любими продукти - 2 - MaxAuto24.com" itemprop="image" class="lazy" src="https://maxauto24.com/Images/Items/Medium/21123.jpg" style=""><big id="4783">премахни</big></div>
            <div class="info">
                <div class="name" itemprop="name">Автоаларма 2319</div>
                <p>Номер на артикул: <strong>01007</strong></p>
            </div>
            <div class="descrition">Автоаларма 2319 разполага с два режима на работа, които може да избирате според Вашите предпочитания.</div>
            <div class="price">37.99<sub> лв.</sub></div>
            <div class="status"><em class="available"></em>в наличност</div>
            <div class="reating"><em class="null"></em><em class="null"></em><em class="null"></em><em class="null"></em><em class="null"></em></div>
            <div class="cleall"></div>
            <div class="buy" data-id="4783" data-name="Автоаларма 2319" data-price="37.99">Закупи</div>
        </a><a href="https://maxauto24.com/pr-gumeni-stelki-frogum-za-nissan-hb-200-2013/" id="item9737" class="item list">
            <meta itemprop="position" content="3">
            <div class="img">
                <div class="promotion">-15<sub>%</sub></div>
                <div class="label"><span class="promo">намален</span></div><img width="244px" height="244px" alt="Любими продукти - 3" title="Любими продукти - 3 - MaxAuto24.com" itemprop="image" class="lazy" src="https://maxauto24.com/Images/Items/Medium/35269.jpg" style=""><big id="9737">премахни</big>
            </div>
            <div class="info">
                <div class="name" itemprop="name">Гумени стелки Frogum за Nissan HB 200 2013-</div>
                <p>Номер на артикул: <strong>515275</strong></p>
            </div>
            <div class="descrition">Гумени стелки за Nissan HB 200 2013-. Изключително добро качество на изработка и перфектно пасване за Вашият модел автомобил.</div>
            <div class="price">35.70<sub> лв.</sub>
                <p>Вие спестявате <strong>6.30 лв.</strong></p>
            </div>
            <div class="status"><em class="available"></em>в наличност</div>
            <div class="reating"><em class="null"></em><em class="null"></em><em class="null"></em><em class="null"></em><em class="null"></em></div>
            <div class="cleall"></div>
            <div class="buy" data-id="9737" data-name="Гумени стелки Frogum за Nissan HB 200 2013-" data-price="35.7">Закупи</div>
        </a>

        <!-- Grid listing -->
         
          <!--  <a href="https://maxauto24.com/pr-originalen-zaden-spoyler-mercedes-e-class-sedan-w213/" id="item10342" class="item">
                <meta itemprop="position" content="1">
                <div class="img"><img width="244px" height="244px" alt="Любими продукти - 1" title="Любими продукти - 1 - MaxAuto24.com" itemprop="image" class="lazy" src="https://maxauto24.com/Images/Items/Medium/36980.jpg" style=""><big id="10342">премахни</big></div>
                <div class="info">
                    <div class="name" itemprop="name">Оригинален заден спойлер Mercedes E-CLASS SEDAN W213</div>
                    <p>Номер на артикул: <strong>121226</strong></p>
                </div>
                <div class="descrition"></div>
                <div class="price">999.99<sub> лв.</sub></div>
                <div class="status"><em class="available"></em>в наличност</div>
                <div class="reating"><em class="null"></em><em class="null"></em><em class="null"></em><em class="null"></em><em class="null"></em></div>
                <div class="cleall"></div>
                <div class="buy" data-id="10342" data-name="Оригинален заден спойлер Mercedes E-CLASS SEDAN W213" data-price="999.99">Закупи</div>
            </a><a href="https://maxauto24.com/pr-avtoalarma-2319/" id="item4783" class="item">
                <meta itemprop="position" content="2">
                <div class="img"><img width="244px" height="244px" alt="Любими продукти - 2" title="Любими продукти - 2 - MaxAuto24.com" itemprop="image" class="lazy" src="https://maxauto24.com/Images/Items/Medium/21123.jpg" style=""><big id="4783">премахни</big></div>
                <div class="info">
                    <div class="name" itemprop="name">Автоаларма 2319</div>
                    <p>Номер на артикул: <strong>01007</strong></p>
                </div>
                <div class="descrition">Автоаларма 2319 разполага с два режима на работа, които може да избирате според Вашите предпочитания.</div>
                <div class="price">37.99<sub> лв.</sub></div>
                <div class="status"><em class="available"></em>в наличност</div>
                <div class="reating"><em class="null"></em><em class="null"></em><em class="null"></em><em class="null"></em><em class="null"></em></div>
                <div class="cleall"></div>
                <div class="buy" data-id="4783" data-name="Автоаларма 2319" data-price="37.99">Закупи</div>
            </a> -->

        <div class="cleall"></div>
    </span>
</section>
</main>
@endsection