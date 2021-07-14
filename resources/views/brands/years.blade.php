@extends('layouts.master')
@section('content')

<!-- Custom css  -->
<link rel="stylesheet" href="{{ asset('css/headline.css') }}">
<link rel="stylesheet" href="{{ asset('css/brands.css') }}">
<main>
    <section class="headline brands">
        <div class="breadcrumbs">
            <span class="count">
                <ul>
                    <li><a href="{{ route('home') }}">Начало</a>
                        <p></p>
                    </li>
                    <li><a href="{{ route('compatibility') }}">Съвместимост</a>
                        <p></p>
                    </li>
                    <li><a href="{{ route('compatibility', ['brand' => $brand->url]) }}">Audi</a>
                        <p></p>
                    </li>
                    <li>{{ $brandModel->name }}</li>
                </ul>
            </span>
        </div>
        <span class="count">
            <h1>Автоаксесоари и консумативи за {{ $brand->name }} {{ $brandModel->name }}</h1>
        </span>
    </section>

    <section class="warning">
        <span class="count">
            <div class="title"><strong>Година </strong>на модела<a id="more" class="button">виж</a></div>
            <div id="all" class="content">
                @foreach($brandModel->years as $year)
                    @if($brandModel->year)
                        <a href="{{ route('compatibility', ['brand' => $brand->url, 'brand_model' => $brandModel->url, 'brand_model_year' => $year->url]) }}" class="year {{ $year->year == $brandModelYear->year ? 'select' : '' }}">{{ $year->year }}</a>
                    @else
                        <a href="{{ route('compatibility', ['brand' => $brand->url, 'brand_model' => $brandModel->url, 'brand_model_year' => $year->url]) }}" class="year">{{ $year->year }}</a>
                    @endif
                @endforeach
            </div>
            <div class="clear"></div>
        </span>
    </section>

    <section class="page" itemscope="" itemtype="http://schema.org/ItemList">
        <meta itemprop="numberOfItems" content="21">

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
                        <a dir="0" class="types grile select">Решетка</a>
                        <a dir="1" class="types list">Списък</a>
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
            </div>
            @foreach($items as $item)
            <a href="{{ route('items.show', $item->url) }}" id="item{{ $item->id }}" class="item">
                <meta itemprop="position" content="1">
                <div class="promotion">-10<sub>%</sub></div>
                <div class="label">
                    <span class="promo">намален</span>
                </div>
                <img width="244px" height="244px" alt="Автоаксесоари и консумативи за Audi A4 - 1" title="Автоаксесоари и консумативи за Audi A4 - 1 - MaxAuto24.com" itemprop="image" class="lazy" src="https://maxauto24.com/Images/Items/Medium/34654.jpg" style="">
                <div class="info">
                    <div class="name" itemprop="name">{{ $item->name }}</div>
                    <p>Номер на артикул: <strong>{{ $item->code }}</strong></p>
                </div>
                <div class="price">
                    85.93<sub> лв.</sub>
                    <p>Вие спестявате <strong>9.55 лв.</strong></p>
                </div>
                <div class="status">
                    <em class="available"></em>в наличност
                </div>
                <div class="reating">
                    <em class="null"></em>
                    <em class="null"></em>
                    <em class="null"></em>
                    <em class="null"></em>
                    <em class="null"></em>
                </div>
                <div class="cleall"></div>
                <div class="buy" data-id="9615" data-name="{{ $item->name }}" data-price="85.93">Закупи</div>
            </a>
            @endforeach
            <div class="cleall"></div>
            <div class="pagination">
                <a href="https://maxauto24.com/savmestimost/audi/a4/" class="current">1</a>
                <a href="https://maxauto24.com/savmestimost/audi/a4/stranitsa/2/" class="page">2</a>
                <a href="https://maxauto24.com/savmestimost/audi/a4/stranitsa/2/" class="next">Следваща</a>
            </div>
        </span>
    </section>
</main>
@endsection
