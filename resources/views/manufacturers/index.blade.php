@extends('layouts.master')

@push('head_scripts')
    <script>fbq("track", "PageView");</script>
@endpush

@section('content')
<!-- Custom CSS  -->
<link rel="stylesheet" href="{{ asset('css/manufacturers.css') }}">
<link rel="stylesheet" href="{{ asset('css/headline.css') }}">
<main class="cookie">
    <section class="headline">
        <div class="breadcrumbs">
            <span class="count">
                <ul>
                    <li><a href="{{ route('home') }}">Начало</a>
                        <p></p>
                    </li>
                    <li>Производители</li>
                </ul>
            </span>
        </div>
        <span class="count">
            <h1><strong>Всички </strong>производители</h1>
        </span>
    </section>
    <section class="page">
        <span class="count">
            @foreach($brands as $brand)
            <a href="{{ route('manufacturers.show', $brand->url) }}" class="logo">
                <img width="170px" height="95px" alt="Всички производители - {{ $loop->iteration }}" title="Всички производители - {{ $loop->iteration }} - MaxAuto24.com" class="lazy" src="{{ asset('Images/Brands/'.$brand->image) }}" style="">
            </a>
            @endforeach
            <div class="cleall"></div>
            <div class="clear"></div>
        </span>
    </section>
</main>

@endsection
