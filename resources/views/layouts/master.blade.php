<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" prefix="og: http://ogp.me/ns#">

<head>
    @php
        $title = config('app.name') . ' :: ' . config('website.slogan');
    @endphp
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, user-scalable=no, initial-scale=1.0, maximum-scale=1.0, minimum-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>{{ $title }}</title>
    <meta name="description" content="{{ config('website.description') }}">
    <meta name="keywords" content="{{ config('website.keywords') }}">
    <meta name="classification" content="{{ config('website.classification') }}">
    <meta name="allow-search" content="YES" />
    <meta name="page-type" Content="{{ config('website.type') }}" />
    <meta name="language" content="{{ str_replace('_', '-', app()->getLocale()) }}" />
    <meta name="author" content="{{ config('website.type') }}" />
    <meta name="reply-to" content="info@weband.bg" />
    <meta name="copyright" content="Copyright &copy; {{ date('Y')  }} {{ config('app.name') }}, All rights reserved." />
    <meta name="owner" content="{{ config('app.name') }}" />
    <meta name="rating" content="general" />
    <meta name="audience" Content="all" />
    <meta name="robots" content="{{ app()->environment() == 'prod' ? 'index' : 'noindex' }}, follow" />
    <meta name="revisit-after" content="7 days" />
    <meta name="twitter:card" content="summary_large_image" />
    <meta name="twitter:site" content="@MaxAuto24" />
    <meta name="twitter:creator" content="@MaxAuto24" />
    <meta name="twitter:title" content="{{ $title }}" />
    <meta name="twitter:image:alt" content="{{ $title }}" />
    <meta property="fb:app_id" content="570833946803966" />
    <meta property="og:locale" content="bg_BG" />
    <meta property="og:title" content="{{ $title }}" />
    <meta property="og:url" content="{{ url()->current() }}" />

    <meta name="msvalidate.01" content="B835F4CF3DC94C611B35ABB08F442039" />
    <meta name="yandex-verification" content="8e3cc3c71181bdfb" />
    <meta name="google-site-verification" content="mDCWCYkEY4Zw_sU0A4x4_zRH4gguEzkHiwSHn7tPjzM" />

    <!-- Bootstrap CSS -->
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.4.1/css/bootstrap.min.css" integrity="sha384-Vkoo8x4CGsO3+Hhxv8T/Q5PaXtkKtu6ug5TOeNV6gBiFeWPGFN9MuhOf23Q9Ifjh" crossorigin="anonymous">
    <!-- Slick -->
    <link rel="stylesheet" type="text/css" href="//cdn.jsdelivr.net/gh/kenwheeler/slick@1.8.1/slick/slick.css"/>
    <!-- Custom css  -->
    <link rel="stylesheet" href="{{ asset('css/maxauto.css') }}">

</head>

<body>

    @include('partials.header')

    @yield('content')

    @include('partials.footer')

    <!-- Main vue -->
    <script src="{{ asset('js/app.js') }}"></script>
    @stack('vue-scripts')

    <!-- jQuery and bootstrap -->
    <script src="https://code.jquery.com/jquery-1.12.4.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.14.7/umd/popper.min.js" integrity="sha384-UO2eT0CpHqdSJQ6hJty5KVphtPhzWj9WO1clHTMGa3JDZwrnQq4sF86dIHNDz0W1" crossorigin="anonymous"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/js/bootstrap.min.js" integrity="sha384-JjSmVgyd0p3pXB1rRibZUAYoIIy6OrQ6VrjIEaFf/nJGzIxFDsf4x0xIM+B07jRM" crossorigin="anonymous"></script>

    <!-- Slick slider -->
    <script type="text/javascript" src="//cdn.jsdelivr.net/gh/kenwheeler/slick@1.8.1/slick/slick.min.js"></script>

    <!-- Custom JS -->
    <script src="{{ asset('js/globals.js') }}"></script>
</body>

</html>
