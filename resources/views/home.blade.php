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
        <h1 hidden >H1 title</h1>
        <div class="container-fluid">
            @if($banners->count())
                @foreach($banners as $banner)
                <div class="slider hero">
                    <div>
                        <div class="image-container">
                            <img src="{{ $banner->getImagePath() }}" alt="Banner - {{ $banner->id }}">
                        </div>
                        <div class="slogan-cont">
                            <div class="title-container">
                                <h2>{{ $banner->text }}</h2>
                            </div>
                            <a class="primary-btn white" target="{{ $banner->target }}" href="{{ $banner->link }}">Разгледай</a>
                        </div>
                    </div>
                </div>
                @endforeach
            @else
            <div class="slider hero">
                <div>
                    <div class="image-container">
                        <img src="{{ asset('images/slider/slider-image.jpg') }}" alt="Red car slider image">
                    </div>
                    <div class="slogan-cont">
                        <div class="title-container">
                            <h2>Аксесоари за коли, мотори, камиони и велосипеди</h2>
                        </div>
                        <a class="primary-btn white" href="{{ route('products') }}">Разгледай</a>
                    </div>
                </div>
                <div>
                    <div class="image-container">
                        <img src="{{ asset('images/slider/slider-frogum-stelki.jpg') }}" alt="Frogum slider image">
                    </div>
                    <div class="slogan-cont">
                        <div class="title-container">
                            <h2>Потърсете всички налични стелки за вашата кола</h2>
                        </div>
                        <a class="primary-btn white" href="https://maxauto24.com/stelki">Разгледай</a>
                    </div>
                </div>
                <div>
                    <div class="image-container">
                          <img src="{{ asset('images/slider/carbonax.jpg') }}" alt="Carbonax slider image">
                    </div>
                    <div class="slogan-cont">
                        <div class="title-container">
                            <h2>Погрижи се за твоят автомобил с  "Carbonax"</h2>
                        </div>
                        <a class="primary-btn white" href="https://maxauto24.com/avtokozmetika/stranitsa/2 ">Разгледай</a>
                    </div>
                </div>
            </div>
            @endif
        </div>
    </section>

    <section id="search-by-car">
        <search-by-car></search-by-car>
    </section>
    @include('partials.home.special-offers')
    @include('partials.home.new-offers')
    @include('partials.home.brands-slider')
</main>
@endsection
