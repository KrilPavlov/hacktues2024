@extends('layouts.master')

@if ($seo['title'])
    @section('title', $seo['title'])
@endif

@if ($seo['description'])
    @section('description', $seo['description'])
@endif

@if ($category->image)
    @section('og_image', $category->getImagePath())
@else
    @section('og_image', $category->getCategoryFirstProductImage())
@endif

@section('content')
    <!-- Header css -->
    <link rel="stylesheet" href="{{ asset('css/category.css') }}">
    <link rel="stylesheet" href="{{ asset('css/headline.css') }}">
    <link rel="stylesheet" href="{{ asset('css/styleb2b.css') }}">

    <main class="cookie">

        @if ($category->children->count())
            <!-- main category header  -->
            <section class="headline main-category">
                <div class="breadcrumbs">
                    <span class="count">
                        <ul>
                            <li>
                                <a href="{{ route('home') }}">Начало</a>
                                <p></p>
                            </li>
                            @if ($category->type != 1 && $category->typeRelation->url != 'kumping-i-gradina')
                                <li>
                                    <a
                                        href="{{ route('types.show', $category->typeRelation->url) }}">{{ $category->typeRelation->name }}</a>
                                    <p></p>
                                </li>
                            @endif
                            @foreach ($category->getParents()->sortBy(function ($category) {
                                    return mb_strtolower($category->name);}) as $parent)
                                <li>
                                    <a href="{{ route('categories.show', $parent->url) }}">{{ $parent->name }}</a>
                                    <p></p>
                                </li>
                            @endforeach
                            <li>{{ $category->name }}</li>
                        </ul>
                    </span>
                </div>
                <span class="count">
                    <h1><strong>{{ $h1 }}</strong></h1>
                    @foreach ($category->children->sortBy(function ($category) {
                                    return mb_strtolower($category->name);}) as $child)
                        <a href="{{ route('categories.show', $child->url) }}" class="cat">
                            <img width="225px" height="160px"
                                @if ($child->image_alt) alt="{{ $child->image_alt }}" @else alt="{{ $category->name }} - {{ $altCount }}" @endif
                                @if ($child->image_title) title="{{ $child->image_title }}" @else title="{{ $category->name }} - {{ $altCount }} - MaxAuto24.com" @endif
                                class="lazy" src="{{ $child->getImagePath() }}" style="">
                            {{ $child->name }}
                            @php $altCount++ @endphp
                        </a>
                    @endforeach
                    <div class="clear"></div>
                </span>
            </section>
        @else
            <section class="headline">
                <div class="breadcrumbs">
                    <span class="count">
                        <ul>
                            <li>
                                <a href="{{ route('home') }}">Начало</a>
                                <p></p>
                            </li>
                            @if ($category->type != 1 && $category->typeRelation->url != 'kumping-i-gradina')
                                <li>
                                    <a
                                        href="{{ route('types.show', $category->typeRelation->url) }}">{{ $category->typeRelation->name }}</a>
                                    <p></p>
                                </li>
                            @endif
                            @foreach ($category->getParents()->sortBy(function ($category) {
                                    return mb_strtolower($category->name);}) as $parent)
                                <li>
                                    <a href="{{ route('categories.show', $parent->url) }}">{{ $parent->name }}</a>
                                    <p></p>
                                </li>
                            @endforeach
                            <li>{{ $category->name }}</li>
                        </ul>
                    </span>
                </div>
                <span class="count">
                    <h1><strong>{{ $h1 }}</strong></h1>
                </span>
            </section>
        @endif

        <section class="page" id="product-listing">
            <span class="count">
                <a class="filters">Филтри</a>
                <aside id="filters">

                    @if ($category->children->count())
                        @include('partials.category.subcategories-filters')
                    @endif

                    @include('partials.category.manufacturer-filters')

                    @if ($brands->count())
                        @include('partials.category.brands-filters')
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
                                    @if (in_array($category->url, config('smart-filters.size')) && $filterName == 'Размер')
                                        @if (empty($filterAdditional))
                                            <a
                                                href="{{ route('categories.show.size-filter', ['category' => $category->url, 'size' => $additionalFilterValue->name]) }}">
                                        @endif
                                        @include('components.category.additional-filter-smart')
                                        @if (empty($filterAdditional))
                                            </a>
                                        @endif
                                    @elseif(in_array($category->url, config('smart-filters.type')) && $filterName == 'Тип')
                                        @if (empty($filterAdditional))
                                            <a
                                                href="{{ route('categories.show.type-filter', ['category' => $category->url, 'type' => $additionalFilterValue->name]) }}">
                                        @endif
                                        @include('components.category.additional-filter-smart')
                                        @if (empty($filterAdditional))
                                            </a>
                                        @endif
                                    @elseif(in_array($category->url, config('smart-filters.kind')) && $filterName == 'Вид')
                                        @if (empty($filterAdditional))
                                            <a
                                                href="{{ route('categories.show.kind-filter', ['category' => $category->url, 'kind' => $additionalFilterValue->name]) }}">
                                        @endif
                                        @include('components.category.additional-filter-smart')
                                        @if (empty($filterAdditional))
                                            </a>
                                        @endif
                                    @elseif(in_array($category->url, config('smart-filters.brand-visko')))
                                        @include('components.category.viskozitet-brand-smart-filter')
                                    @else
                                        @include('components.category.additional-filter')
                                    @endif
                                </li>
                            @endforeach
                        </ul>
                        <a id="showmore" class="more showmore">
                            <p>+</p><span class="show-f-f show">покажи всички</span><span class="hide-f-f">покажи
                                по-малко</span>
                        </a>
                    @endforeach
                    <div class="h3">Оценка</div>
                    <ul>
                        <li>
                            <div class="checkbox">
                                <input type="checkbox" {{ in_array(5, $filterRating) ? 'checked' : '' }} id="r5"
                                    name="reating" value="5">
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
                                <input type="checkbox" {{ in_array(4, $filterRating) ? 'checked' : '' }} id="r4"
                                    name="reating" value="4">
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
                                <input type="checkbox" {{ in_array(3, $filterRating) ? 'checked' : '' }} id="r3"
                                    name="reating" value="3">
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
                                <input type="checkbox" {{ in_array(2, $filterRating) ? 'checked' : '' }} id="r2"
                                    name="reating" value="2">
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
                                <input type="checkbox" {{ in_array(1, $filterRating) ? 'checked' : '' }} id="r1"
                                    name="reating" value="1">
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
                                <input type="checkbox" {{ in_array(0, $filterRating) ? 'checked' : '' }} id="r0"
                                    name="reating" value="0">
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
                    <em> лв.</em>
                    <div class="clear"></div>
                    <a id="go" class="button">Филтрирай</a>
                </aside>
                <article>

                    <!-- Normal customers -->
                    <!-- @include('partials.products.sorting') -->

                    <!-- B2B customers -->
                    @include('partials.products.sorting-b2b-products')

                    @foreach ($items as $item)
                        @php
                            $alt = $category->name . ' - ';

                            if ($page > 1) {
                                $alt .= 'Страница ' . $page . ' - ';
                            }

                            $alt .= $altCount;
                            $altCount++;
                        @endphp
                        @component('components.item', ['alt' => $alt, 'listType' => $listType, 'item' => $item])
                        @endcomponent
                    @endforeach
                    <div class="cleall"></div>
                    @if ($allPages > 1)
                        @php
                            $currUrl = url()->current();
                        @endphp
                        <div class="pagination">
                            @if ($page > 1)
                                @if ($page - 1 == 1)
                                    @php
                                        $newQuery = array_diff_key(request()->query(), ['page' => '']);
                                        $cleanUrl = url()->current() . '?' . http_build_query($newQuery);
                                    @endphp

                                    <a href="{{ $cleanUrl }}" class="prev">Предишна</a>
                                    @push('head_styles')
                                        <link rel="prev" href="{{ $cleanUrl }}" />
                                    @endpush
                                @else
                                    @php
                                        $routeParams['page'] = $page - 1;
                                    @endphp
                                    <a href="{{ request()->fullUrlWithQuery(['page' => $page - 1]) }}"
                                        class="prev">Предишна</a>
                                    @push('head_styles')
                                        <link rel="prev" href="{{ request()->fullUrlWithQuery(['page' => $page - 1]) }}" />
                                    @endpush
                                @endif
                            @endif
                            @for ($i = $pages[0]; $i <= $pages[1]; $i++)
                                @if ($i == 1)
                                    @php
                                        $newQuery = array_diff_key(request()->query(), ['page' => '']);
                                        $cleanUrl = url()->current() . '?' . http_build_query($newQuery);
                                    @endphp
                                    <a href="{{ $cleanUrl }}"
                                        class="{{ $i == $page ? 'current' : 'page' }}">{{ $i }}</a>
                                @else
                                    @php
                                        $routeParams['page'] = $i;
                                    @endphp
                                    <a href="{{ request()->fullUrlWithQuery(['page' => $i]) }}"
                                        class="{{ $i == $page ? 'current' : 'page' }}">{{ $i }}</a>
                                @endif
                            @endfor
                            @if ($page < $allPages)
                                @php
                                    $routeParams['page'] = $page + 1;
                                @endphp
                                <a href="{{ request()->fullUrlWithQuery(['page' => $page + 1]) }}"
                                    class="next">Следваща</a>
                                @push('head_styles')
                                    <link rel="next" href="{{ request()->fullUrlWithQuery(['page' => $page + 1]) }}" />
                                @endpush
                            @endif
                        </div>
                    @endif

                </article>
                <div class="cleall"></div>

                @if ($page == 1)
                    @if($page_description)
                    <div class="categorydescription height cut" data-button="morecatdesc" data-height="450">
                        {!! $page_description !!}</div>
                    @endif
                @endif
                @if($page_description)
                <a id="morecatdesc" class="button max" style="display: block;"><span class="show-mes show">Виж
                        още</span><span class="hide-mes">Скрий</span></a>
                @endif
            </span>
        </section>
    </main>

@endsection

@push('scripts')
    <script src="{{ mix('js/category.js') }}"></script>
@endpush
