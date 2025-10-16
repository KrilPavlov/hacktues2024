@extends('layouts.master')
@section('content')
<script type="application/ld+json">
    {
        "@context": "https://schema.org/",
        "@type": "LocalBusiness",
        "name": "{{ config('app.name') }}",
        "image": [
            "{{ asset('Images/Others/shops.jpg') }}",
            "{{ asset('Images/Others/localbusiness.png') }}"
        ],
        "priceRange": "$$",
        "currenciesAccepted": "BGN",
        "url": "https://maxauto24.com/",
        "openingHours": "Mo-Fr 08:30-17:00",
        "paymentAccepted": "Cash, Credit Card, etc.",
        "logo": "{{ asset('Images/Buttons/logo.png') }}",
        "telephone": "+35939124222",
        "address": {
            "@type": "PostalAddress",
            "streetAddress": "ул. Хасковско шосе, №9",
            "addressLocality": "Димитровград",
            "postalCode": "6400"
        },
        "geo": {
            "@type": "GeoCoordinates",
            "latitude": 42.04099049457419,
            "longitude": 25.580726327167568
        }
    }
</script>

@include('partials.microdata.auto-parts-store')
<main id="products-app">
    <section id="hero">
        <h1 hidden>{{ $mainTitle }}</h1>
        <div class="container-fluid">
            @if($banners->count() && isB2b())
            <div class="slider hero">
                @foreach($banners as $banner)
                <div>
                    <div class="image-container">
                        <a href="{{ $banner->link }}" target="{{ $banner->target }}">
                            <img src="{{ $banner->getImagePath() }}" alt="Banner - {{ $banner->id }}">
                        </a>
                    </div>
                    <div class="slogan-cont">
                        <div class="title-container">
                            <h2>{{ $banner->text }}</h2>
                        </div>
                        <a class="primary-btn white" target="{{ $banner->target }}" href="{{ $banner->link }}">Разгледай</a>
                    </div>
                </div>
                @endforeach
            </div>
            @else
            <div class="slider hero" id="hero-slider" data-pagination="{{ $sliderSettings['show_pagination'] }}" data-arrows="{{ $sliderSettings['show_navigation'] }}" data-autoplay="{{ $sliderSettings['show_autoplay'] }}" data-pause-on-hover="{{ $sliderSettings['pause_on_hover'] }}" data-timeout="{{ $sliderSettings['autoplay_timeout'] }}" data-slide-speed="{{ $sliderSettings['slide_speed'] }}" @if(isset($sliderSettings['new_tab'])) data-new-tab="{{ $sliderSettings['new_tab'] }}" @endif>
                @foreach($sliders as $slider)
                <div>
                    <div class="image-container">
                        <a href="{{ $slider->url }}" target="{{ $slider->target }}">
                            <img class="d-none d-md-block" src="{{ $slider->getImagePath() }}" alt="{{ $slider->image_alt_text }}">
                            <img class="d-block d-md-none" src="{{ $slider->getImageMobilePath() }}" alt="{{ $slider->image_alt_text }}">
                        </a>
                    </div>
                    <div class="slogan-cont">
                        @if($slider->text)
                        <div class="title-container">
                            <h2>{{ $slider->text }}</h2>
                        </div>
                        @endif
                        <a class="primary-btn white" @if(isset($SliderSettings['new_tab']) && $SliderSettings['new_tab']==1) target="_blank" @endif href="{{ $slider->url }}">{{ $slider->button_text }}</a>
                    </div>
                </div>
                @endforeach
            </div>
            @endif
        </div>
    </section>

    <section id="search-by-car">
        <search-by-car></search-by-car>
    </section>
    @if (request()->ip() != '130.204.77.144')
        @include('partials.home.product-sliders')
    @endif
    <section id="banners">
        <div class="container">
            @if(isB2b())
                <div class="col-cont col-lg-12 info-banner">
                    <p class="info-banner__text">Рекламация и замяна на закупени стока от Paolo</p>
                    <div class="info-banner__links-wrapper">
                        <a class="info-banner__link" href="{{asset('pdf/А5 Рекламации - от клиенти - търговци - 23.09.2025-2.pdf')}}" target="_blank" rel="noopener noreferrer">Правила за рекламация</a>
                        <a class="info-banner__link info-banner__link--secondary" href="{{asset('pdf/ФОРМУЛЯР ЗА РЕКЛАМАЦИЯ - 23.09.2025-1.pdf')}}" target="_blank" rel="noopener noreferrer">Формуляр за рекламация</a>
                    </div>
                </div>
            @endif
            <div class="row">
                @foreach($homeBanners as $homeBanner)
                @if($loop->last && $loop->odd)
                <div class="col-cont col-12">
                    <a href="{{ $homeBanner->link }}" target="{{ $homeBanner->target }}">
                        <!-- Desktop -->
                        <img class="img-fluid d-none d-md-block" src="{{ $homeBanner->getImagePath() }}" alt="{{ $homeBanner->image_alt_text }}">
                        <!-- Mobile -->
                        <img class="img-fluid d-sm-block d-md-none" src="{{ $homeBanner->getImageMobilePath() }}" alt="{{ $homeBanner->mobile_image_alt_text }}">
                    </a>
                </div>
                @else
                <div class="col-cont col-lg-6">
                    <a href="{{ $homeBanner->link }}" target="{{ $homeBanner->target }}">
                        <img class="img-fluid" src="{{ $homeBanner->getImagePath() }}" alt="{{ $homeBanner->image_alt_text }}">
                    </a>
                </div>
                @endif
                @endforeach
            </div>
        </div>
    </section>
    @include('partials.home.brands-slider')
</main>
@endsection
