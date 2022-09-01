@extends('layouts.master')

@section('canonical')@endsection
@section('meta_robots')
    <meta name="robots" content="noindex, follow" />
@endsection

@section('content')

<!-- Custom CSS  -->
<link rel="stylesheet" href="{{ asset('css/profile.css') }}">
<link rel="stylesheet" href="{{ asset('css/headline.css') }}">
<link rel="stylesheet" href="{{ asset('css/category.css') }}">
<link rel="stylesheet" href="{{ asset('css/styleb2b.css') }}">

<main class="cookie" id="favourite-b2b">
    <section class="headline">
        <div class="breadcrumbs">
            <span class="count">
                <ul>
                    <li><a href="{{ route('home') }}">Начало</a>
                        <p></p>
                    </li>
                    @if(Auth::check() && Auth::user()->isB2b())
                    <li><a href="{{ route('b2b.profile') }}">Профил</a>
                    <p></p>
                    </li>
                    @else
                    <li><a href="{{ route('login') }}">Профил</a>
                    <p></p>
                    </li>
                    @endif
                    <li>Избрани продукти</li>
                </ul>
            </span>
        </div>
        <span class="count">
            <h1><strong>избрани </strong>продукти</h1>
        </span>
    </section>
    <section class="page">
    <span class="count">
        @include('partials.products.sorting-b2b')
        @foreach($items as $item)
            @php
                $alt = 'Любими продукти - ';

                if ($page > 1) {
                    $alt .= 'Страница '.$page.' - ';
                }

                $alt .= $altCount;
                $altCount++;
            @endphp
            @component('components.item', ['alt' => $alt, 'listType' => $listType, 'item' => $item])@endcomponent
        @endforeach
        @if($allPages > 1)
            <div class="pagination">
                @if($page > 1)
                    @if($page - 1 == 1)
                        <a href="{{ route('favorite') }}" class="prev">Предишна</a>
                    @else
                        <a href="{{ route('favorite.page', ['page' => $page-1]) }}" class="prev">Предишна</a>
                    @endif
                @endif
                @for($i = $pages[0]; $i <= $pages[1]; $i++)
                    @if($i == 1)
                        <a href="{{ route('favorite') }}" class="{{ $i == $page ? 'current' : 'page' }}">{{ $i }}</a>
                    @else
                        <a href="{{ route('favorite.page', ['page' => $i]) }}" class="{{ $i == $page ? 'current' : 'page' }}">{{ $i }}</a>
                    @endif
                @endfor
                @if($page < $allPages)
                    <a href="{{ route('favorite.page', ['page' => $page+1]) }}" class="next">Следваща</a>
                @endif
            </div>
        @endif
        <div class="cleall"></div>
    </span>
</section>
</main>
@endsection

@push('scripts')
    <script src="{{ asset('js/category.js') }}"></script>
@endpush
