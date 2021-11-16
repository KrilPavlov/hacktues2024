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
        <div class="container-fluid">
            <div class="slider hero">
                <div>
                    <div class="image-container">
                        <img src="{{ asset('images/slider/banner.jpg') }}" alt="Red car slider image">
                    </div>
                    <div class="slogan-cont">
                        <div class="title-container">
{{--                            <h1 class="h2">Потърсете всички налични <br> Части за вашата кола</h1>--}}
                            <h1 class="h2">Аксесоари за коли, мотори, камиони и велосипеди</h1>
                        </div>
                        <a class="primary-btn white" href="{{ route('products') }}">Разгледай</a>
                    </div>
                </div>
{{--                <div>
                    <div class="image-container">
                        <img src="{{ asset('images/slider-image.jpg') }}" alt="Hero image">
                    </div>
                    <div class="slogan-cont">
                        <div class="title-container">
                            <h1 class="h2">Потърсете всички налични <br> Части за вашата кола</h1>
                        </div>
                        <a class="primary-btn white" href="{{ route('products') }}">Разгледай</a>
                    </div>
                </div>
                <div>
                    <div class="image-container">
                        <img src="{{ asset('images/slider-image.jpg') }}" alt="Hero image">
                    </div>
                    <div class="slogan-cont">
                        <div class="title-container">
                            <h1 class="h2">Потърсете всички налични <br> Части за вашата кола</h1>
                        </div>
                        <a class="primary-btn white" href="{{ route('products') }}">Разгледай</a>
                    </div>
                </div>--}}
            </div>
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
