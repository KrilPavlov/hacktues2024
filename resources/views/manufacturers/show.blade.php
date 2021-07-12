@extends('layouts.master')
@section('content')
<!-- Custom CSS  -->
<link rel="stylesheet" href="{{ asset('css/manufacturers.css') }}">
<link rel="stylesheet" href="{{ asset('css/headline.css') }}">
<main>
<section class="headline">
			<div class="breadcrumbs">
				<span class="count">
					<ul>
						<li><a href="{{ route('home') }}">Начало</a><p></p></li>
						<li><a href="{{ route('manufacturers.index') }}">Производители</a><p></p></li>
						<li>{{ $brand->name }}</li>
					</ul>
				</span>
			</div>
			<span class="count"><h1><strong>Производител </strong>{{ $brand->name }}</h1></span>
		</section>
        <section class="page" itemscope="" itemtype="http://schema.org/ItemList">
			<meta itemprop="numberOfItems" content="6">

			<span class="count">
				<div class="info">
                    <img width="170px" height="95px" alt="Производител {{ $brand->name }} - {{ $altCount }}" title="Производител {{ $brand->name }} - {{ $altCount }} - MaxAuto24.com" class="lazy" src="{{ asset('Images/Brands/'.$brand->image) }}" style="">
                    <div class="name">{{ $brand->name }}</div>
                    <p>{{ $brand->text }}</p>
                    <div class="clear"></div>
				</div>
                @include('partials.products.sorting')
                @foreach($items as $item)
                    <a href="{{ route('items.show', $item->url) }}" id="item{{ $item->id }}" class="item {{ $listType == 1 ? 'list' : '' }}">
					<meta itemprop="position" content="1">
                    @if($listType == 1)
                            <div class="img">
                    @endif
                                @if($item->hasPromo())
                                    <div class="promotion">-{{ $item->getPromoPercent() }}<sub>%</sub></div>
                                    <div class="label"><span class="promo">намален</span></div>
                                @endif
					<img width="244px" height="244px" alt="Гумени стелки - 1" title="Гумени стелки - 1 - MaxAuto24.com" itemprop="image" class="lazy" src="https://maxauto24.com/Images/Items/Medium/35269.jpg" style="">
					@if($listType == 1)
                        </div>
                        @endif
                    <div class="info">
						<div class="name" itemprop="name">{!! $item->name !!}</div>
						<p>Номер на артикул: <strong>{{ $item->code }}</strong></p>
					</div>
                    @if($listType == 1)
                            <div class="descrition">{{ $item->getTextCutted() }}</div>
                        @endif
					<div class="price">
						{{ $item->getFinalPrice() }}<sub> лв.</sub>
						@if($item->hasPromo())
                            <p>Вие спестявате <strong>{{ $item->getPromoDifference() }} лв.</strong></p>
                        @endif
					</div>
                    {{-- TODO --}}
					<div class="status">
						<em class="available"></em>в наличност
					</div>
					{!! $item->getRatingHtml() !!}
					<div class="cleall"></div>
					<div class="buy" data-id="{{ $item->id }}" data-name="{{ $item->name }}" data-price="{{ $item->getFinalPrice() }}">Закупи</div>
				</a>
                @endforeach
                @endforeach
                <div class="cleall"></div>

                @if($allPages > 1)
                    <div class="pagination">
					@if($page > 1)
                            <a href="{{ route('manufacturers.show.page', ['brand' => $brand->url, 'page' => $page-1]) }}" class="prev">Предишна</a>
                        @endif
                        @for($i = $pages[0]; $i <= $pages[1]; $i++)
                            <a href="{{ route('manufacturers.show.page', ['brand' => $brand->url, 'page' => $i]) }}" class="{{ $i == $page ? 'current' : 'page' }}">{{ $i }}</a>
                        @endfor
                        @if($page < $allPages)
                            <a href="{{ route('manufacturers.show.page', ['brand' => $brand->url, 'page' => $page+1]) }}" class="next">Следваща</a>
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
