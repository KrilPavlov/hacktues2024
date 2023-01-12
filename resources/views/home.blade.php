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
            <div class="slider hero">
            @if($banners->count() && isB2b())
                @foreach($banners as $banner)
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
                @endforeach
            @else
                @foreach($sliders as $slider)
                    <div>
                        <div class="image-container">
                            <img class="d-none d-md-block" src="{{ $slider->getImagePath() }}">
                            <img class="d-block d-md-none" src="{{ $slider->getImageMobilePath() }}">
                        </div>
                        <div class="slogan-cont">
                            @if($slider->text)
                                <div class="title-container">
                                    <h2>{{ $slider->text }}</h2>
                                </div>
                            @endif
                            <a class="primary-btn white" href="{{ $slider->link }}" {{ $slider->target == 'blank' ? 'target="_blank"' : '' }}>Разгледай</a>
                        </div>
                    </div>
                @endforeach
            @endif
        </div>
    </section>

    <section id="search-by-car">
        <search-by-car></search-by-car>
    </section>

    <section id="banners">
        <div class="container">
            <div class="row">
                @foreach($homeBanners as $homeBanner)
                    @if($loop->last && $loop->odd)
                        <div class="col-cont col-12">
                            <a href="{{ $homeBanner->url }}" target="{{ $homeBanner->target }}">
                                <!-- Desktop -->
                                <img class="img-fluid d-none d-md-block" src="{{ $homeBanner->getImagePath() }}" alt="Banner image">
                                <!-- Mobile -->
                                <img class="img-fluid d-sm-block d-md-none" src="{{ $homeBanner->getImageMobilePath() }}" alt="Banner image">
                            </a>
                        </div>
                    @else
                        <div class="col-cont col-lg-6">
                            <a href="{{ $homeBanner->url }}" target="{{ $homeBanner->target }}">
                                <img class="img-fluid" src="{{ $homeBanner->getImagePath() }}" alt="Banner image">
                            </a>
                        </div>
                    @endif
                @endforeach
<!--                <div class="col-cont col-lg-6">
                    <a href="https://maxauto24.com/topki-za-skorosten-lost">
                        <img class="img-fluid" src="{{ asset('Images/Banners/1-2.webp') }}" alt="Banner image">
                    </a>
                </div>
                <div class="col-cont col-lg-6">
                    <a href="https://maxauto24.com/osvetlenie">
                        <img class="img-fluid" src="{{ asset('Images/Banners/1-3.webp') }}" alt="Banner image">
                    </a>
                </div>
                <div class="col-cont col-lg-6">
                    <a href="https://maxauto24.com/konsumativi">
                        <img class="img-fluid" src="{{ asset('Images/Banners/1-4.webp') }}" alt="Banner image">
                    </a>
                </div>-->
            </div>
        </div>
    </section>

    @include('partials.home.brands-slider')
</main>
@endsection
