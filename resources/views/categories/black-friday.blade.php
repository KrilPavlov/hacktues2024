@extends('layouts.master')

@section('title', $blackFriday->title)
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
                    <picture>
                        <source
                            media="(max-width: 768px)"
                            srcset="{{ asset('/assets/media/black-friday/black-friday-maxauto-mobile.webp') }}"
                        >
                        <img
                            class="black-friday--hero__img"
                            fetchpriority="high"
                            src="{{ asset('/assets/media/black-friday/black-friday-maxauto-desktop.webp') }}"
                            alt="Black Friday Hero Image"
                        >
                    </picture>
                    <h1>Black Friday</h1>
                    <p>Разгледайте нашите актуални предложения в седмичната ни кампанията “Black Friday”. Възползвайте се от възможността да вземете желаните продукти за освежаване на вашият автомобил на по-ниска цена и с доказано качество от нас.
                        Промоционалната кампания ще се проведе в периода {{ $blackFriday->getFormattedDateRange() }}</p>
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
                            @foreach($blackFridayProducts as $item)
                                @component('components.item', ['listType' => 1, 'item' => $item])@endcomponent
                            @endforeach
                        </div>
                    </div>
                    <div class="col-lg-4 d-md-block d-flex  justify-content-center">
                        <a href="{{ route('categories.show', $blackFridayCategory->url) }}" class="primary-btn">Виж още продукти от тази категория</a>
                    </div>
                </div>
            </section>
        </div>
        <div class="container">
            @foreach($categories as $category)
                <section class="black-friday--section">
                    <div class="row title">
                        <div class="col-12">
                            <h2>{!! $category->gatNameSpanned() !!}</h2>
                        </div>
                    </div>
                    <p class="row">РАЗГЛЕДАЙТЕ НАШИТЕ СПЕЦИАЛНИ ПРЕДЛОЖЕНИЯ НА ПРИЯТЕЛСКИ ЦЕНИ</p>
                    <div class="row">
                        <div class="col-12">
                            <div class="products-container">
                                @foreach($category->getBlackFridayProducts($blackFriday->limit) as $item)
                                    @component('components.item', ['listType' => 1, 'item' => $item])@endcomponent
                                @endforeach
                            </div>
                        </div>
                        <div class="col-lg-4 d-md-block d-flex  justify-content-center">
                            <a href="{{ route('categories.show', $category->url) }}" class="primary-btn">Виж още продукти от тази категория</a>
                        </div>
                    </div>
                </section>
            @endforeach

        </div>

    </div>
@endsection
