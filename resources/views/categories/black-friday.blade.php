@extends('layouts.master')
{{-- 
@if ($seo['title'])
    @section('title', $seo['title'])
@endif

@if ($seo['description'])
    @section('description', $seo['description'])
@endif --}}

@section('content')
    <div class="black-friday--page">
        <section>
            <div class="row">
                <div class="col-12 black-friday--hero">
                    <img class="black-friday--hero__img" src="{{ asset('/assets/media/black-friday/black-friday-hero.png') }}"
                        alt="Black Friday Hero Image">
                    <div class="black-friday--hero__tape d-md-block d-none"></div>
                    <div class="black-friday--hero__tape d-md-block d-none"></div>
                    <h1>Black Friday</h1>
                    <p>Разгледайте нашите актуални
                        предложения за кампанията ни “Black Friday”. Използвай възможността да вземеш желаните продукти за
                        освежаване на своят автомобил на по-ниска цена и с доказано качество от нас.</p>
                </div>
            </div>
        </section>
        <div class="container">
            <section class="black-friday--section">
                <div class="row title">
                    <div class="col-12">
                        <h2>BLACK FRIDAY<span>НАМАЛЕНИЯ</span></h2>
                    </div>
                </div>
                <p class="row">РАЗГЛЕДАЙТЕ НАШИТЕ СПЕЦИАЛНИ ПРЕДЛОЖЕНИЯ НА ПРИЯТЕЛСКИ ЦЕНИ</p>
                <div class="row">
                    <div class="col-12">
                        <div class="products-container">
                            {{-- Place actual product card wrapped in a div --}}
                            <div>
                                <a href="https://maxauto24.com/pr-gumeni-stelki-frogum-za-citroen-c4-aircross-2012-2017"
                                    class="item " tabindex="0">
                                    <img width="244px" height="244px"
                                        alt="Гумени стелки Frogum за Citroen C4 Aircross (2012-2017)"
                                        title="Гумени стелки Frogum за Citroen C4 Aircross (2012-2017) - MaxAuto24.com"
                                        itemprop="image" src="https://maxauto24.com/Images/Items/Medium/39996.jpg"
                                        class="lazy">
                                    <div class="info">
                                        <div itemprop="name" class="name">Гумени стелки Frogum за Citroen C4 Aircross
                                            (2012-2017)</div>
                                        <p>Номер на артикул: <strong>515578</strong></p>
                                    </div>
                                    <div class="price"><span class="old-price">83.00лв. </span> <span class="new-price">59.68
                                            лв.</span>
                                        <p class="saving-m">Вие спестявате: <span>23.32 лв.</span></p>
                                    </div>
                                    <div class="status"><em class="available"></em>в наличност
                                    </div>
                                    <div class="cleall"></div>
                                </a>
                                <div class="btn-cont-item"><a
                                        href="https://maxauto24.com/pr-gumeni-stelki-frogum-za-citroen-c4-aircross-2012-2017"
                                        class="item " tabindex="0"></a><a
                                        href="https://maxauto24.com/pr-gumeni-stelki-frogum-za-citroen-c4-aircross-2012-2017"
                                        class="primary-btn" tabindex="0">Разгледай</a></div>
                            </div>

                        </div>
                    </div>
                    <div class="col-lg-4">
                        <a href="" class="primary-btn">Виж още продукти от тази категория</a>
                    </div>
                </div>
            </section>
        </div>
        <div class="container">
            <section class="black-friday--section">
                <div class="row title">
                    <div class="col-12">
                        <h2>ПОКРИВАЛА<span>ЗА АВТОМОБИЛИ</span></h2>
                    </div>
                </div>
                <p class="row">РАЗГЛЕДАЙТЕ НАШИТЕ СПЕЦИАЛНИ ПРЕДЛОЖЕНИЯ НА ПРИЯТЕЛСКИ ЦЕНИ</p>
                <div class="row">
                    <div class="col-12">
                        <div class="products-container">
                            {{-- Place actual product cards wrapped in a div --}}
                        </div>
                    </div>
                    <div class="col-lg-4">
                        <a href="" class="primary-btn">Виж още продукти от тази категория</a>
                    </div>
                </div>
            </section>
        </div>

    </div>
@endsection
