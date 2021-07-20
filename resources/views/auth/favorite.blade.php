@extends('layouts.master')
@section('content')

<!-- Custom CSS  -->
<link rel="stylesheet" href="{{ asset('css/profile.css') }}">
<link rel="stylesheet" href="{{ asset('css/headline.css') }}">

<main>
    <section class="headline">
        <div class="breadcrumbs">
            <span class="count">
                <ul>
                    <li><a href="{{ route('home') }}">Начало</a>
                        <p></p>
                    </li>
                    <li>Любими</li>
                </ul>
            </span>
        </div>
        <span class="count">
            <h1><strong>Любими </strong>продукти</h1>
        </span>
    </section>
    <section class="page">
    <span class="count">
        @include('partials.products.sorting')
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

        <div class="cleall"></div>
    </span>
</section>
</main>
@endsection
