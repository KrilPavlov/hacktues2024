@extends('layouts.master')

@if($seo['title'])
    @section('title', $seo['title'])
@endif

@if($seo['description'])
    @section('description', $seo['description'])
@endif

@section('content')
    <!-- Header css -->
    <link rel="stylesheet" href="{{ asset('css/category.css') }}">
    <link rel="stylesheet" href="{{ asset('css/headline.css') }}">
    <link rel="stylesheet" href="{{ asset('css/styleb2b.css') }}">

    <main class="cookie">

        <!-- main category header -->
        <section class="headline main-category">
            <div class="breadcrumbs">
                <span class="count">
                    <ul>
                        <li>
                            <a href="{{ route('home') }}">Начало</a>
                            <p></p>
                        </li>
                        <li>{{ $type->name }}</li>
                    </ul>
                </span>
            </div>
            <span class="count">
                <h1><strong>{{ $h1 }}</strong></h1>
                @foreach ($categories->sortBy(function ($category) {
                                return mb_strtolower($category->name);}) as $category)
                    <a href="{{ route('categories.show', $category->url) }}" class="cat">
                        <img width="225px" height="160px"
                            @if ($category->image_alt) alt="{{ $category->image_alt }}" @else alt="{{ $type->name }} - {{ $altCount }}" @endif
                            @if ($category->image_title) title="{{ $category->image_title }}" @else title="{{ $type->name }} - {{ $altCount }} - MaxAuto24.com" @endif
                            class="lazy" src="{{ $category->getImagePath() }}" style="">
                        {{ $category->name }}
                        @php $altCount++ @endphp
                    </a>
                @endforeach
                <div class="clear"></div>
            </span>
        </section>

        <section class="page" id="product-listing">
            <span class="count">
                <a class="filters">Филтри</a>
                <aside id="filters">

                    @if($categories->count())
                        <!-- main category filter -->
                        <div class="h3">Категория</div>
                        <ul id="cat-h" class="height cut category" data-button="morecategories">
                            @foreach($categories->sortBy(function ($category) {
                                return mb_strtolower($category->name);}) as $category)
                                <li><a href="{{ route('categories.show', $category->url) }}">{{ $category->name }}</a></li>
                            @endforeach
                        </ul>
                        <a id="morecategories" class="more cat" style="display: block;">
                            <p>+</p><span class="show-m-c show">покажи всички</span><span class="hide-m-c">покажи по-малко</span>
                        </a>
                    @endif

                    <div class="h3">производители</div>
                    <ul id="manu-cat" class="height cut manu" data-button="moremanufacturer">
                        @foreach($manufacturers as $manufacturer)
                            <li>
                                @include('components.category.manufacturer-filter')
                            </li>
                        @endforeach
                    </ul>
                    <a id="moremanufacturer" class="more cat" style="display: block;">
                        <p>+</p><span class="show-ma-b show">покажи всички</span><span class="hide-ma-b">покажи по-малко</span>
                    </a>

                    @if ($brands->count())
                        <div class="h3">Марка</div>
                        <ul id="brand-cat" class="height cut brands" data-button="morebrands">
                            @foreach($brands as $brand)
                                <li>
                                    @include('components.category.brand-filter')
                                </li>
                            @endforeach
                        </ul>
                        <a id="morebrands" class="more cat" style="display: block;">
                            <p>+</p><span class="show-m-b show">покажи всички</span><span class="hide-m-b">покажи по-малко</span>
                        </a>
                    @endif

                    @if ($brands->count() && $models->count())
                        @include('partials.category.models-filters')
                    @endif

                    @if ($brands->count() && $models->count() && $years->count())
                        @include('partials.category.years-filters')
                    @endif

                    @foreach ($additionalFilters as $filterName => $additionalFilterValues)
                        <div class="h3">{{ $filterName }}</div>
                        <ul class="height filter" data-button="morefilters">
                            @foreach ($additionalFilterValues as $additionalFilterValue)
                                <li>
                                    @include('components.category.additional-filter')
                                </li>
                            @endforeach
                        </ul>
                        <a id="showmore" class="more showmore">
                            <p>+</p><span class="show-f-f show">покажи всички</span><span class="hide-f-f">покажи по-малко</span>
                        </a>
                    @endforeach

                    <div class="h3">Оценка</div>
                    <ul>
                        <li>
                            <div class="checkbox">
                                <input type="checkbox" {{ in_array(5, $filterRating) ? 'checked' : '' }} id="r5" name="reating" value="5">
                                <label id="checkbox" for="r5"></label>
                            </div>
                            <label class="txt" for="r5">
                                <em class="full"></em>
                                <em class="full"></em>
                                <em class="full"></em>
                                <em class="full"></em>
                                <em class="full"></em>
                                <p>5 / отлично /</p>
                            </label>
                        </li>
                        <li>
                            <div class="checkbox">
                                <input type="checkbox" {{ in_array(4, $filterRating) ? 'checked' : '' }} id="r4" name="reating" value="4">
                                <label id="checkbox" for="r4"></label>
                            </div>
                            <label class="txt" for="r4">
                                <em class="full"></em>
                                <em class="full"></em>
                                <em class="full"></em>
                                <em class="full"></em>
                                <em class="null"></em>
                                <p>4 / много добро /</p>
                            </label>
                        </li>
                        <li>
                            <div class="checkbox">
                                <input type="checkbox" {{ in_array(3, $filterRating) ? 'checked' : '' }} id="r3" name="reating" value="3">
                                <label id="checkbox" for="r3"></label>
                            </div>
                            <label class="txt" for="r3">
                                <em class="full"></em>
                                <em class="full"></em>
                                <em class="full"></em>
                                <em class="null"></em>
                                <em class="null"></em>
                                <p>3 / добро /</p>
                            </label>
                        </li>
                        <li>
                            <div class="checkbox">
                                <input type="checkbox" {{ in_array(2, $filterRating) ? 'checked' : '' }} id="r2" name="reating" value="2">
                                <label id="checkbox" for="r2"></label>
                            </div>
                            <label class="txt" for="r2">
                                <em class="full"></em>
                                <em class="full"></em>
                                <em class="null"></em>
                                <em class="null"></em>
                                <em class="null"></em>
                                <p>2 / приемливо /</p>
                            </label>
                        </li>
                        <li>
                            <div class="checkbox">
                                <input type="checkbox" {{ in_array(1, $filterRating) ? 'checked' : '' }} id="r1" name="reating" value="1">
                                <label id="checkbox" for="r1"></label>
                            </div>
                            <label class="txt" for="r1">
                                <em class="full"></em>
                                <em class="null"></em>
                                <em class="null"></em>
                                <em class="null"></em>
                                <em class="null"></em>
                                <p>1 / лошо /</p>
                            </label>
                        </li>
                        <li>
                            <div class="checkbox">
                                <input type="checkbox" {{ in_array(0, $filterRating) ? 'checked' : '' }} id="r0" name="reating" value="0">
                                <label id="checkbox" for="r0"></label>
                            </div>
                            <label class="txt" for="r0">
                                <em class="null"></em>
                                <em class="null"></em>
                                <em class="null"></em>
                                <em class="null"></em>
                                <em class="null"></em>
                                <p>0 / неоценени /</p>
                            </label>
                        </li>
                    </ul>
                    <div class="h3">Цена</div>
                    <input type="text" id="fprice" placeholder="Цена от" value="{{ Cookie::get('fprice') }}">
                    <em>-</em>
                    <input type="text" id="tprice" placeholder="Цена до" value="{{ Cookie::get('tprice') }}">
                    <em> €</em>
                    <div class="clear"></div>
                    <a id="go" class="button">Филтрирай</a>
                </aside>
                <article>
                    @include('partials.products.sorting-b2b-products')

                    @foreach($items as $item)
                        @php
                            $alt = $type->name . ' - ';

                            if ($page > 1) {
                                $alt .= 'Страница '.$page.' - ';
                            }

                            $alt .= $altCount;
                            $altCount++;
                        @endphp
                        @component('components.item', ['alt' => $alt, 'listType' => $listType, 'item' => $item])@endcomponent
                    @endforeach
                    <div class="cleall"></div>
                    @if ($allPages > 1)
                        @include('partials.pagination')
                    @endif
                </article>
                <div class="cleall"></div>
            </span>
        </section>
    </main>

@endsection

@push('scripts')
    <script src="{{ mix('js/category.js') }}"></script>
@endpush
