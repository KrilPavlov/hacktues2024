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
<main>

    @if($category->children->count())
	<!-- main category header  -->
	<section class="headline main-category">
		<div class="breadcrumbs">
			<span class="count">
				<ul>
					<li>
                        <a href="{{ route('home') }}">Начало</a>
						<p></p>
					</li>
                    @foreach($category->getParents() as $parent)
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
            @foreach($category->children as $child)
            <a href="{{ route('categories.show', $child->url) }}" class="cat">
                <img width="225px" height="160px" alt="{{ $category->name }} - {{ $altCount }}" title="{{ $category->name }} - {{ $altCount }} - MaxAuto24.com" class="lazy" src="{{ $child->getImagePath() }}" style="">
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
                    @foreach($category->getParents() as $parent)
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

	<section class="page">
		<span class="count">
			<a class="filters">Филтри</a>
			<aside id="filters">

                @if($category->children->count())
				<!-- main category filter -->
				<div class="h3">Категория</div>
				<ul class="height cut category" data-button="morecategories">
                    @foreach($category->children as $child)
                        <li><a href="{{ route('categories.show', $child->url) }}">{{ $child->name }}</a></li>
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
                            @if(in_array($category->url, config('smart-filters.manufacturer')))
                                <input type="checkbox" class="smart-filter {{ in_array($manufacturer->id, $filterManufacturers) ? 'uncheck' : '' }}" {{ in_array($manufacturer->id, $filterManufacturers) ? 'checked' : '' }} data-root-url="{{ route('categories.show', [$category->url]) }}" data-brand="{{ route('categories.show.manufacturer-filter', ['category' => $category->url, 'manufacturer' => $manufacturer->url]) }}" id="m{{ $manufacturer->id }}" name="manufacturer" value="{{ $manufacturer->id }}">
                            @elseif(in_array($category->url, config('smart-filters.manufacturer-brand')))
                                @php
                                    $manufacturerParams = $routeParams;
                                    $manufacturerParams['manufacturer'] = $manufacturer->url;

                                    if (isset($brand) && $brand) {
                                        $manufacturerParams['brand'] = $brand->url;
                                        $rootUrl = route('categories.show.manufacturer-brand', ['category' => $category->url, 'manufacturer' => $brand->url]);
                                    } else {
                                        $rootUrl = route('categories.show', [$category->url]);
                                    }
                                @endphp
                                <input type="checkbox" class="smart-filter {{ in_array($manufacturer->id, $filterManufacturers) ? 'uncheck' : '' }}" {{ in_array($manufacturer->id, $filterManufacturers) ? 'checked' : '' }} data-root-url="{{ $rootUrl }}" data-brand="{{ route('categories.show.manufacturer-brand', $manufacturerParams) }}" id="m{{ $manufacturer->id }}" name="manufacturer" value="{{ $manufacturer->id }}">
                            @else
							    <input type="checkbox" {{ in_array($manufacturer->id, $filterManufacturers) ? 'checked' : '' }} id="m{{ $manufacturer->id }}" name="manufacturer" value="{{ $manufacturer->id }}">
							@endif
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
                            @if(in_array($category->url, config('smart-filters.brand')))
                                <input type="checkbox" class="smart-filter {{ in_array($brand->id, $filterBrands) ? 'uncheck' : '' }}" data-root-url="{{ route('categories.show', [$category->url]) }}" data-brand="{{ route('categories.show.brand-filter', ['category' => $category->url, 'brand' => $brand->url]) }}" {{ in_array($brand->id, $filterBrands) ? 'checked' : '' }} id="b{{ $brand->id }}" name="brand" value="{{ $brand->id }}">
                            @elseif(in_array($category->url, config('smart-filters.manufacturer-brand')))
                                @php
                                    $brandParams = $routeParams;

                                    if (isset($viewManufacturer) && $viewManufacturer) {
                                        $brandParams['brand'] = $brand->url;
                                        $brandParams['manufacturer'] = $viewManufacturer->url;
                                        $rootUrl = route('categories.show.manufacturer-brand', ['category' => $category->url, 'manufacturer' => $viewManufacturer->url]);
                                    } else {
                                        $rootUrl = route('categories.show', [$category->url]);
                                        $brandParams['manufacturer'] = $brand->url;
                                    }
                                @endphp
                                <input type="checkbox" class="smart-filter {{ in_array($brand->id, $filterBrands) ? 'uncheck' : '' }}" data-root-url="{{ $rootUrl }}" data-brand="{{ route('categories.show.manufacturer-brand', $brandParams) }}" {{ in_array($brand->id, $filterBrands) ? 'checked' : '' }} id="b{{ $brand->id }}" name="brand" value="{{ $brand->id }}">
                            @else
                                <input type="checkbox" {{ in_array($brand->id, $filterBrands) ? 'checked' : '' }} id="b{{ $brand->id }}" name="brand" value="{{ $brand->id }}">
                            @endif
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
                            @if(in_array($category->url, config('smart-filters.size')) && $filterName == 'Размер')
                                <input type="checkbox" class="smart-filter {{ in_array($additionalFilterValue->id, $filterAdditional) ? 'uncheck' : '' }}" data-root-url="{{ route('categories.show', [$category->url]) }}" data-brand="{{ route('categories.show.size-filter', ['category' => $category->url, 'size' => $additionalFilterValue->name]) }}" {{ in_array($additionalFilterValue->id, $filterAdditional) ? 'checked' : '' }} id="f{{ $additionalFilterValue->id }}" name="f{{ $additionalFilterValue->id }}" value="{{ $additionalFilterValue->name }}">
                            @else
                                <input type="checkbox" {{ in_array($additionalFilterValue->id, $filterAdditional) ? 'checked' : '' }} id="f{{ $additionalFilterValue->id }}" name="f{{ $additionalFilterValue->id }}" value="{{ $additionalFilterValue->name }}">
                            @endif
							<label id="checkbox" for="f{{ $additionalFilterValue->id }}"></label>
						</div>
						<label class="txt" for="f{{ $additionalFilterValue->id }}">{{ $additionalFilterValue->name }}</label>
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
				<input type="text" id="fprice" placeholder="Цена от" value="{{ Cookie::get('fprice') }}">
				<em>-</em>
				<input type="text" id="tprice" placeholder="Цена до" value="{{ Cookie::get('tprice') }}">
				<em> лв.</em>
				<div class="clear"></div>
				<a id="go" class="button">Филтрирай</a>
			</aside>
			<article>
				@include('partials.products.sorting')

				@foreach($items as $item)
                    @php
                        $alt = $category->name . ' - ';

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
                                <a href="{{ route($routeName, $routeParams) }}" class="prev">Предишна</a>
                            @else
                                @php
                                    $routeParams['page'] = $page-1;
                                @endphp
                                <a href="{{ route($pageRouteName.'.page', $routeParams) }}" class="prev">Предишна</a>
                            @endif
                        @endif
                        @for($i = $pages[0]; $i <= $pages[1]; $i++)
                            @if($i == 1)
                                @php
                                    unset($routeParams['page']);
                                @endphp
                                <a href="{{ route($routeName, $routeParams) }}" class="{{ $i == $page ? 'current' : 'page' }}">{{ $i }}</a>
                            @else
                                @php
                                    $routeParams['page'] = $i;
                                @endphp
                                <a href="{{ route($pageRouteName.'.page', $routeParams) }}" class="{{ $i == $page ? 'current' : 'page' }}">{{ $i }}</a>
                            @endif
                        @endfor
                        @if($page < $allPages)
                                @php
                                    $routeParams['page'] = $page+1;
                                @endphp
                            <a href="{{ route($pageRouteName.'.page', $routeParams) }}" class="next">Следваща</a>
                        @endif
                    </div>
                @endif

			</article>
			<div class="cleall"></div>

			<div class="categorydescription height cut" data-button="morecatdesc" data-height="450">{!! $category->text !!}</div>
			<a id="morecatdesc" class="button max" style="display: block;"><span class="show-mes show">Виж още</span><span class="hide-mes">Скрий</span></a>
		</span>
	</section>
</main>

@endsection

@push('scripts')
<script src="{{ asset('js/category.js') }}"></script>
@endpush
