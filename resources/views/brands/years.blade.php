@extends('layouts.master')

@if($brandModelYear)
    @section('title', $brand->name.' '.$brandModel->name.' • '.$brandModelYear->year.' ≫ Аксесоари | MaxAuto24')
    @section('description', $brand->name.' '.$brandModel->name.', '.$brandModelYear->year.' - аксесоари и консумативи от 【MaxAuto24】 Вземете на ✆ 0895 536 988 с ✈ доставка до 48 часа.')

    @section('canonical')@endsection
    @section('meta_robots')
        <meta name="robots" content="noindex, follow" />
    @endsection
@else
    @section('title', $brand->name.' '.$brandModel->name.' ≫ Автоаксесоари | '.config('app.name'))
    @section('description', 'Аксесоари и консумативи за '.$brand->name.' '.$brandModel->name.' в 【MaxAuto24】 Купете на цени, започващи от [най-ниска цена на страницата] лв. ✆ 0895 536 988 с ✈ доставка до 48 часа.')
@endif

@section('content')
<!-- Custom css  -->
<link rel="stylesheet" href="{{ asset('css/headline.css') }}">
<link rel="stylesheet" href="{{ asset('css/brands.css') }}">
<link rel="stylesheet" href="{{ asset('css/category.css') }}">
<link rel="stylesheet" href="{{ asset('css/styleb2b.css') }}">

<main class="cookie">
    <section class="headline brands">
        <div class="breadcrumbs">
            <span class="count">
                <ul>
                    <li>
                        <a href="{{ route('home') }}">Начало</a>
                        <p></p>
                    </li>
                    <li>
                        <a href="{{ route('compatibility') }}">Съвместимост</a>
                        <p></p>
                    </li>
                    <li>
                        <a href="{{ route('compatibility.brand', ['brand' => $brand->url]) }}">{{ $brand->name }}</a>
                        <p></p>
                    </li>
                    @if($brandModelYear)
                        <li>
                            <a href="{{ route('compatibility.model', ['brand' => $brand->url, 'brand_model' => $brandModel->url]) }}">{{ $brandModel->name }}</a>
                            <p></p>
                        </li>
                        <li>{{ $brandModelYear->year }}</li>
                    @else
                        <li>{{ $brandModel->name }}</li>
                    @endif
                </ul>
            </span>
        </div>
        <span class="count">
            @if($brandModelYear && $brandModelYear->year)
                <h1>Автоаксесоари и консумативи за {{ $brand->name }} {{ $brandModel->name }} {{ $brandModelYear->year }}</h1>
            @else
                <h1>Автоаксесоари и консумативи за {{ $brand->name }} {{ $brandModel->name }}</h1>
            @endif
        </span>
    </section>

    <section class="warning">
        <span class="count">
            <div class="title"><strong>Година </strong>на модела<a id="more" class="button">виж</a></div>
            <div id="all" class="content">
                @foreach($brandModel->years as $year)
                    @if($brandModelYear && $brandModelYear->year)
                        <a href="{{ route('compatibility.year', ['brand' => $brand->url, 'brand_model' => $brandModel->url, 'brand_model_year' => $year->url]) }}" class="year {{ $year->year == $brandModelYear->year ? 'select' : '' }}">{{ $year->year }}</a>
                    @else
                        <a href="{{ route('compatibility.year', ['brand' => $brand->url, 'brand_model' => $brandModel->url, 'brand_model_year' => $year->url]) }}" class="year">{{ $year->year }}</a>
                    @endif
                @endforeach
            </div>
            <div class="clear"></div>
        </span>
    </section>

    <section class="page" itemscope="" itemtype="http://schema.org/ItemList">
        <meta itemprop="numberOfItems" content="21">

        <span class="count">

            <!-- Normal customers -->
            <!-- @include('partials.products.sorting') -->
            
            <!-- B2B customers -->
            @include('partials.products.sorting-b2b-products')



            @foreach($items as $item)
                @php
                    $alt = 'Автоаксесоари и консумативи за '. $brand->name . ' ' . $brandModel->name . ' - ';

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
                            <a href="{{ route('compatibility.year', ['brand' => $brand->url, 'brand_model' => $brandModel->url, 'brand_model_year' => $year->url]) }}" class="prev">Предишна</a>
                        @else
                            <a href="{{ route('compatibility.year.page', ['brand' => $brand->url, 'brand_model' => $brandModel->url, 'brand_model_year' => $year->url, 'page' => $page-1]) }}" class="prev">Предишна</a>
                        @endif
                    @endif
                    @for($i = $pages[0]; $i <= $pages[1]; $i++)
                        @if($i == 1)
                            <a href="{{ route('compatibility.year', ['brand' => $brand->url, 'brand_model' => $brandModel->url, 'brand_model_year' => $year->url]) }}" class="{{ $i == $page ? 'current' : 'page' }}">{{ $i }}</a>
                        @else
                            <a href="{{ route('compatibility.year.page', ['brand' => $brand->url, 'brand_model' => $brandModel->url, 'brand_model_year' => $year->url, 'page' => $i]) }}" class="{{ $i == $page ? 'current' : 'page' }}">{{ $i }}</a>
                        @endif
                    @endfor
                    @if($page < $allPages)
                        <a href="{{ route('compatibility.year.page', ['brand' => $brand->url, 'brand_model' => $brandModel->url, 'brand_model_year' => $year->url, 'page' => $page+1]) }}" class="next">Следваща</a>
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
