@extends('layouts.master')

@section('canonical')@endsection
@section('meta_robots')
    <meta name="robots" content="noindex, follow" />
@endsection

@section('content')
    <!-- Header css -->
    <link rel="stylesheet" href="{{ asset('css/category.css') }}">
    <link rel="stylesheet" href="{{ asset('css/headline.css') }}">
    <link rel="stylesheet" href="{{ asset('css/styleb2b.css') }}">

    <main class="cookie">
        <section class="headline">
            <div class="breadcrumbs">
                <span class="count">
                    <ul>
                        <li>
                            <a href="{{ route('home') }}">Начало</a>
                            <p></p>
                        </li>
                        <li>Продукти</li>
                    </ul>
                </span>
            </div>
            <span class="count">
                <h1><strong>Продукти</strong></h1>
            </span>
        </section>

        <section class="page" id="product-listing">
		<span class="count">
			<a class="filters">Филтри</a>
			<aside id="filters">
                @if($categories->count())
                    <!-- main category filter -->
                        <div class="h3">Категория</div>
                        <ul class="height cut category" data-button="morecategories">
                        @foreach($categories as $category)
                                <li><a href="{{ route('categories.show', $category->url) }}">{{ $category->name }}</a></li>
                            @endforeach
				        </ul>
                        <a id="morecategories" class="more" style="display: block;">
					    <p>+</p><span class="show-m-c show">покажи всички</span><span class="hide-m-c">покажи по-малко</span>
				    </a>
                    @endif

				<div class="h3">производители</div>
				<ul class="height" data-button="moremanufacturer">
					@foreach($manufacturers as $manufacturer)
                        <li>
						<div class="checkbox">
							<input type="checkbox" id="m{{ $manufacturer->id }}" name="manufacturer" value="{{ $manufacturer->id }}">
							<label id="checkbox" for="m{{ $manufacturer->id }}"></label>
						</div>
						<label class="txt" for="m{{ $manufacturer->id }}">{{ $manufacturer->name }}</label>
					</li>
                    @endforeach
				</ul>
				<a id="moremanufacturer" class="more" style="display: none;">
					<p>+</p>покажи всички
				</a>
				@if($brands->count())
                        <div class="h3">Марка</div>
                        <ul class="height cut brands" data-button="morebrands">
                    @foreach($brands as $brand)
                                <li>
                            <div class="checkbox">
                                <input type="checkbox" {{ in_array($brand->id, $filterBrands) ? 'checked' : '' }} id="b{{ $brand->id }}" name="brand" value="{{ $brand->id }}">
                                <label id="checkbox" for="b{{ $brand->id }}"></label>
                            </div>
                            <label class="txt" for="b{{ $brand->id }}">{{ $brand->name }}</label>
                        </li>
                            @endforeach
                    </ul>
                        <a id="morebrands" class="more" style="display: block;">
                        <p>+</p><span class="show-m-b show">покажи всички</span><span class="hide-m-b">покажи по-малко</span>
                    </a>
                    @endif
                    @if($models->count())
                        <div class="h3">Модел</div>
                        <ul class="height cut models" data-button="moremodels">
					@foreach($models as $model)
                                <li>
                            <div class="checkbox">
                                <input type="checkbox" {{ in_array($model->id, $filterModels) ? 'checked' : '' }} id="m{{ $model->id }}" name="model" value="{{ $model->id }}">
                                <label id="checkbox" for="m{{ $model->id }}"></label>
                            </div>
                            <label class="txt" for="m{{ $model->id }}">{{ $model->name }}</label>
					    </li>
                            @endforeach
                    </ul>
                        <a id="moremodels" class="more" style="display: block;">
					    <p>+</p><span class="show-m-m show">покажи всички</span><span class="hide-m-m">покажи по-малко</span>
				    </a>
                    @endif
                    @foreach($additionalFilters as $filterName => $additionalFilterValues)
                        <div class="h3">{{ $filterName }}</div>
                        <ul class="height filter" data-button="morefilters">
					@foreach($additionalFilterValues as $additionalFilterValue)
                                <li>
                            <div class="checkbox">
                                <input type="checkbox" name="f{{ $additionalFilterValue->id }}" value="{{ $additionalFilterValue->name }}">
                                <label id="checkbox" for="f{{ $additionalFilterValue->id }}"></label>
                            </div>
                            <label class="txt" for="m{{ $additionalFilterValue->id }}">{{ $additionalFilterValue->name }}</label>
					    </li>
                            @endforeach
				    </ul>
                        <a id="showmore" class="more" style="display: block;">
					    <p>+</p><span class="show-m-f show">покажи всички</span><span class="hide-m-f">покажи по-малко</span>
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
				<input type="text" id="fprice" placeholder="Цена от" value="">
				<em>-</em>
				<input type="text" id="tprice" placeholder="Цена до" value="">
				<em> лв.</em>
				<div class="clear"></div>
				<a id="go" class="button">Филтрирай</a>
			</aside>
			<article>

                <!-- Normal customers -->
                <!-- @include('partials.products.sorting') -->

				<!-- B2B customers -->
				@include('partials.products.sorting-b2b-products')

                @foreach($items as $item)
                    @php
                        $alt = 'Всички продукти - ';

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
                            @if($page - 1 == 1)
                                <a href="{{ route('items.search', ['query' => $query]) }}" class="prev">Предишна</a>
                            @else
                                <a href="{{ route('items.search.page', ['query' => $query, 'page' => $page-1]) }}" class="prev">Предишна</a>
                            @endif
                        @endif
                        @for($i = $pages[0]; $i <= $pages[1]; $i++)
                            @if($i == 1)
                                <a href="{{ route('items.search', ['query' => $query]) }}" class="{{ $i == $page ? 'current' : 'page' }}">{{ $i }}</a>
                            @else
                                <a href="{{ route('items.search.page', ['query' => $query, 'page' => $i]) }}" class="{{ $i == $page ? 'current' : 'page' }}">{{ $i }}</a>
                            @endif
                        @endfor
                        @if($page < $allPages)
                            <a href="{{ route('items.search.page', ['query' => $query, 'page' => $page+1]) }}" class="next">Следваща</a>
                        @endif
                    </div>
                @endif
			</article>
			<div class="cleall"></div>
		</span>
        </section>
    </main>

@endsection

@push('scripts')
    <script src="{{ asset('js/category.js') }}"></script>
@endpush
