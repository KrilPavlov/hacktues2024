@extends('layouts.master')

@section('title', 'MaxAuto24 - Black Friday')
@section('meta_robots')
    <meta name="robots" content="noindex" />
@endsection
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
                                @foreach($blackFridayProducts as $item)
                                    @component('components.item', ['listType' => 1, 'item' => $item])@endcomponent
                                @endforeach
                            </div>

                        </div>
                    </div>
                    <div class="col-lg-4">
                        <a href="{{ route('categories.show', $blackFridayCategory->url) }}" class="primary-btn">Виж още продукти от тази категория</a>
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
                            @foreach($products as $item)
                                @component('components.item', ['listType' => 1, 'item' => $item])@endcomponent
                            @endforeach
                        </div>
                    </div>
                    <div class="col-lg-4">
                        <a href="{{ route('categories.show', $category->url) }}" class="primary-btn d-none d-md-block">Виж още продукти от тази категория</a>
                    </div>
                </div>
            </section>
        </div>

    </div>
@endsection
