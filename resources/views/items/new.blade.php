@extends('layouts.master')

@section('content')
    <!-- Header css -->
    <link rel="stylesheet" href="{{ asset('css/category.css') }}">
    <link rel="stylesheet" href="{{ asset('css/headline.css') }}">
    <main class="cookie">
        <section class="headline">
            <div class="breadcrumbs">
                <span class="count">
                    <ul>
                        <li>
                            <a href="{{ route('home') }}">Начало</a>
                            <p></p>
                        </li>
                        <li>
                            <a href="{{ route('products') }}">Продукти</a>
                            <p></p>
                        </li>
                        <li>Нови предложения</li>
                    </ul>
                </span>
            </div>
            <span class="count">
                <h1><strong>Нови предложения</strong></h1>
            </span>
        </section>

        <section class="page" id="product-listing">
		<span class="count">
			<a class="filters">Филтри</a>
			<aside id="filters">
                @include('partials.category.manufacturer-filters')
                @if($brands->count())
                    @include('partials.category.brands-filters')
                @endif

				<div class="h3">Цена</div>
				<input type="text" id="fprice" placeholder="Цена от" value="">
				<em>-</em>
				<input type="text" id="tprice" placeholder="Цена до" value="">
				<em> лв.</em>
				<div class="clear"></div>
				<a id="go" class="button">Филтрирай</a>
			</aside>
			<article>
				@include('partials.products.sorting')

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
                                <a href="{{ route('products.new') }}" class="prev">Предишна</a>
                            @else
                                <a href="{{ route('products.new.page', ['page' => $page-1]) }}" class="prev">Предишна</a>
                            @endif
                        @endif
                        @for($i = $pages[0]; $i <= $pages[1]; $i++)
                            @if($i == 1)
                                <a href="{{ route('products.new') }}" class="{{ $i == $page ? 'current' : 'page' }}">{{ $i }}</a>
                            @else
                                <a href="{{ route('products.new.page', ['page' => $i]) }}" class="{{ $i == $page ? 'current' : 'page' }}">{{ $i }}</a>
                            @endif
                        @endfor
                        @if($page < $allPages)
                            <a href="{{ route('products.new.page', ['page' => $page+1]) }}" class="next">Следваща</a>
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
