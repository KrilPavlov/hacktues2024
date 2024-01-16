@extends('layouts.master')

@if($page > 1)
    @section('title', 'Автоаксесоари за '.$brand->name.'  ≫ Страница '. $page .' | '.config('app.name'))
    $title .= ' ≫ Страница ' . $page;
@else
    @section('title', 'Автоаксесоари за '.$brand->name.' | '.config('app.name'))
@endif
@section('description', 'Открийте търсените автомобилни аксесоари за '.$brand->name.' в 【MaxAuto24】 Поръчайте на ✆ 0895 536 988 с ✈ доставка до 48 часа.')

@section('meta_robots')
    <meta name="robots" content="index, follow" />
@endsection

@section('content')
<!-- Custom css  -->
<link rel="stylesheet" href="{{ asset('css/headline.css') }}">
<link rel="stylesheet" href="{{ asset('css/brands.css') }}">

<main class="cookie">
    <section class="headline brands">
        <div class="breadcrumbs">
            <span class="count">
                <ul>
                    <li><a href="{{ route('home') }}">Начало</a>
                        <p></p>
                    </li>
                    <li><a href="{{ route('compatibility') }}">Съвместимост</a>
                        <p></p>
                    </li>
                    <li>{{ $brand->name }}</li>
                </ul>
            </span>
        </div>
        <span class="count">
            <h1><strong>Производител </strong>{{ $brand->name }}</h1>
        </span>
    </section>
    <section class="warning">
        <span class="count">
            <div class="title">
                <strong>Налични </strong>модели
                <a id="more" class="button">
                    <span class="show">виж</span>
                    <span class="hide">скрий</span>
                </a>
            </div>
            <div id="all" class="content">
                @foreach($brand->models->sortBy('name') as $model)
                    <a href="{{ route('compatibility.model', ['brand' => $brand->url, 'brand_model' => $model->url]) }}" class="model">{{ $model->name }}</a>
                @endforeach
            </div>
            <div class="clear"></div>
        </span>
    </section>
    <section class="page" itemscope="" itemtype="http://schema.org/ItemList">
        <meta itemprop="numberOfItems" content="{{ $itemsOnPages }}">

        <span class="count">
            @include('partials.products.sorting')
            @foreach($items as $item)
                @php
                    $alt = 'Производител '. $brand->name .' - ';

                    if ($page > 1) {
                        $alt .= 'Страница '.$page.' - ';
                    }

                    $alt .= $altCount;
                    $altCount++;
                @endphp
                @component('components.item', ['alt' => $alt, 'listType' => $listType, 'item' => $item])@endcomponent
            @endforeach
            <div class="cleall"></div>
            @if($allPages > 1)
                <div class="pagination">
                    @if($page > 1)
                        @if($page-1 == 1)
                            <a href="{{ route('compatibility.brand', ['brand' => $brand->url]) }}" class="prev">Предишна</a>
                        @else
                            <a href="{{ route('compatibility.brand.page', ['brand' => $brand->url, 'page' => $page-1]) }}" class="prev">Предишна</a>
                        @endif
                    @endif
                    @for($i = $pages[0]; $i <= $pages[1]; $i++)
                        @if($i == 1)
                            <a href="{{ route('compatibility.brand', ['brand' => $brand->url]) }}" class="{{ $i == $page ? 'current' : 'page' }}">{{ $i }}</a>
                        @else
                            <a href="{{ route('compatibility.brand.page', ['brand' => $brand->url, 'page' => $i]) }}" class="{{ $i == $page ? 'current' : 'page' }}">{{ $i }}</a>
                        @endif
                    @endfor
                    @if($page < $allPages)
                        <a href="{{ route('compatibility.brand.page', ['brand' => $brand->url, 'page' => $page+1]) }}" class="next">Следваща</a>
                    @endif
                </div>
            @endif
        </span>
    </section>
</main>

@endsection

@push('scripts')
    <script src="{{ asset('js/category.js') }}"></script>
@endpush
