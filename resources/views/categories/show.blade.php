@extends('layouts.master')
@section('content')
<!-- Header css -->
<script src="{{ asset('js/category.js') }}"></script>
<link rel="stylesheet" href="{{ asset('css/category.css') }}">
 <main>
    <section class="headline">
        <div class="breadcrumbs">
            <span class="count">
                <ul>
                    <li><a href="{{ route('home') }}">Начало</a><p></p></li>
                    @if($category->parent)
                    <li><a href="{{ route('categories.show', $category->parent->url) }}">{{ $category->parent->name }}</a><p></p></li>
                    @endif
                    <li>{{ $category->name }}</li>
                </ul>
            </span>
        </div>
        <span class="count">
            <h1><strong>{{ $category->name }}</strong></h1>
        </span>
    </section>
    <section class="page">
        <span class="count">
            <a class="filters">Филтри</a>
            <aside id="filters">
                <div class="h3">производители</div>
                <ul class="height" data-button="moremanufacturer">
                    @foreach($manufacturers as $manufacturer)
                    <li>
                        <div class="checkbox">
                            <input type="checkbox" id="m{{ $manufacturer->id }}" name="manufacturer" value="{{ $manufacturer->id }}">
                            <label id="checkbox" for="m{{ $manufacturer->id }}"></label>
                        </div>
                        <label class="txt" for="m{{ $manufacturer->id }}">{{ $manufacturer->name }}</label>
                    </li>
                    @endforeach
                </ul>
                <a id="moremanufacturer" class="more" style="display: none;"><p>+</p>покажи всички</a>
                <div class="h3">Марка</div>
                <ul class="height cut" data-button="morebrands">
                    @foreach($brands as $brand)
                    <li>
                        <div class="checkbox">
                            <input type="checkbox" id="b{{ $brand->id }}" name="brand" value="{{ $brand->id }}">
                            <label id="checkbox" for="b{{ $brand->id }}"></label>
                        </div>
                        <label class="txt" for="b{{ $brand->id }}">{{ $brand->name }}</label>
                    </li>
                    @endforeach
                </ul>
                <a id="morebrands" class="more" style="display: block;"><p>+</p>покажи всички</a>
                <div class="h3">Оценка</div>
                <ul>
                    <li>
                        <div class="checkbox"><input type="checkbox" id="r5" name="reating" value="5"><label id="checkbox" for="r5"></label></div>
                        <label class="txt" for="r5"><em class="full"></em><em class="full"></em><em class="full"></em><em class="full"></em><em class="full"></em><p>5 / отлично /</p></label>
                    </li>
                    <li>
                        <div class="checkbox"><input type="checkbox" id="r4" name="reating" value="4"><label id="checkbox" for="r4"></label></div>
                        <label class="txt" for="r4"><em class="full"></em><em class="full"></em><em class="full"></em><em class="full"></em><em class="null"></em><p>4 / много добро /</p></label>
                    </li>
                    <li>
                        <div class="checkbox"><input type="checkbox" id="r3" name="reating" value="3"><label id="checkbox" for="r3"></label></div>
                        <label class="txt" for="r3"><em class="full"></em><em class="full"></em><em class="full"></em><em class="null"></em><em class="null"></em><p>3 / добро /</p></label>
                    </li>
                    <li>
                        <div class="checkbox"><input type="checkbox" id="r2" name="reating" value="2"><label id="checkbox" for="r2"></label></div>
                        <label class="txt" for="r2"><em class="full"></em><em class="full"></em><em class="null"></em><em class="null"></em><em class="null"></em><p>2 / приемливо /</p></label>
                    </li>
                    <li>
                        <div class="checkbox"><input type="checkbox" id="r1" name="reating" value="1"><label id="checkbox" for="r1"></label></div>
                        <label class="txt" for="r1"><em class="full"></em><em class="null"></em><em class="null"></em><em class="null"></em><em class="null"></em><p>1 / лошо /</p></label>
                    </li>
                    <li>
                        <div class="checkbox"><input type="checkbox" id="r0" name="reating" value="0"><label id="checkbox" for="r0"></label></div>
                        <label class="txt" for="r0"><em class="null"></em><em class="null"></em><em class="null"></em><em class="null"></em><em class="null"></em><p>0 / неоценени /</p></label>
                    </li>
                </ul>
                <div class="h3">Цена</div>
                <input type="text" id="fprice" placeholder="Цена от" value="">
                <em>-</em>
                <input type="text" id="tprice" placeholder="Цена до" value="">
                <em> лв.</em>
                <div class="clear"></div>
                <a id="go" class="button">Филтрирай</a></aside>
            <article>
                <div class="filters">
                    <a id="scount" class="button">Подредба</a>
                    <div id="content" class="content">
                        <div class="show">
                            <strong>Продукта: </strong>
                            <a dir="20" class="shows">20</a>
                            <a dir="40" class="shows">40</a>
                            <a dir="60" class="shows select">60</a>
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
                    @if($item->hasPromo())
                        <div class="promotion">-{{ $item->getPromoPercent() }}<sub>%</sub></div>
                        <div class="label"><span class="promo">намален</span></div>
                    @endif
                    <img width="244px" height="244px" alt="Гумени стелки - 1" title="Гумени стелки - 1 - MaxAuto24.com" itemprop="image" class="lazy" src="https://maxauto24.com/Images/Items/Medium/35269.jpg" style="">
                    <div class="info">
                        <div class="name" itemprop="name">{{ $item->name }}</div>
                        <p>Номер на артикул: <strong>515275</strong></p>
                    </div>
                    <div class="price">
                        {{ $item->price }}<sub> лв.</sub>
                        @if($item->hasPromo())
                            <p>Вие спестявате <strong>{{ $item->getPromoDifference() }} лв.</strong></p>
                        @endif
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
                    <div class="buy" data-id="9737" data-name="Гумени стелки Frogum за Nissan HB 200 2013-" data-price="35.7">Закупи</div>
                </a>
                @endforeach
                <div class="cleall"></div>
                <div class="pagination">
                    <a href="https://maxauto24.com/gumeni-stelki/" class="current">1</a>
                    <a href="https://maxauto24.com/gumeni-stelki/stranitsa/2/" class="page">2</a>
                    <a href="https://maxauto24.com/gumeni-stelki/stranitsa/3/" class="page">3</a>
                    <a href="https://maxauto24.com/gumeni-stelki/stranitsa/4/" class="page">4</a>
                    <a href="https://maxauto24.com/gumeni-stelki/stranitsa/5/" class="page">5</a>
                    <a href="https://maxauto24.com/gumeni-stelki/stranitsa/2/" class="next">Следваща</a>
                </div>
            </article>
            <div class="cleall"></div>
            <div class="categorydescription height cut" data-button="morecatdesc" data-height="450">{!! $category->text !!}</div>
            <a id="morecatdesc" class="button max" style="display: block;">Виж още</a></span>
    </section>
 </main>

@endsection
