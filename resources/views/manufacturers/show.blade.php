@extends('layouts.master')

@if($seo['title'])
    @section('title', $seo['title'])
@endif

@if($seo['description'])
    @section('description', $seo['description'])
@endif

@if($seo['keywords'])
    @section('keywords', $seo['keywords'])
@endif

@if(count($items) <= 10)
    @section('canonical')@endsection
    @section('meta_robots')
        <meta name="robots" content="noindex, follow" />
    @endsection
@endif

@section('content')
<!-- Custom CSS  -->
<link rel="stylesheet" href="{{ asset('css/manufacturers.css') }}">
<link rel="stylesheet" href="{{ asset('css/headline.css') }}">
<main class="cookie">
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
			<meta itemprop="numberOfItems" content="{{ $items->count() }}">

			<span class="count">
				<div class="info">
                    <img width="170px" height="95px" alt="Производител {{ $brand->name }} - {{ $altCount }}" title="Производител {{ $brand->name }} - {{ $altCount }} - MaxAuto24.com" class="lazy" src="{{ asset('Images/Brands/'.$brand->image) }}" style="">
                    <div class="name">{{ $brand->name }}</div>
                    <p>{!! $brand->text !!}</p>
                    <div class="clear"></div>
				</div>
                @include('partials.products.sorting')
                @foreach($items as $item)
                    @php
                        $alt = 'Производител '. $brand->name . ' - ';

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
                            @if($page == 2)
                                <a href="{{ route('manufacturers.show', $brand->url) }}" class="prev">Предишна</a>
                                @push('head_styles')
                                    <link rel="prev" href="{{ route('manufacturers.show', $brand->url) }}" />
                                @endpush
                            @else
                                <a href="{{ route('manufacturers.show.page', ['brand' => $brand->url, 'page' => $page-1]) }}" class="prev">Предишна</a>
                                @push('head_styles')
                                    <link rel="prev" href="{{ route('manufacturers.show.page', ['brand' => $brand->url, 'page' => $page-1]) }}" />
                                @endpush
                            @endif
                        @endif
                        @for($i = $pages[0]; $i <= $pages[1]; $i++)
                            <a @if($i == 1) href="{{ route('manufacturers.show', $brand->url) }}" @else href="{{ route('manufacturers.show.page', ['brand' => $brand->url, 'page' => $i]) }}" @endif class="{{ $i == $page ? 'current' : 'page' }}">{{ $i }}</a>
                        @endfor
                        @if($page < $allPages)
                            <a href="{{ route('manufacturers.show.page', ['brand' => $brand->url, 'page' => $page+1]) }}" class="next">Следваща</a>
                            @push('head_styles')
                                <link rel="next" href="{{ route('manufacturers.show.page', ['brand' => $brand->url, 'page' => $page+1]) }}" />
                            @endpush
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
