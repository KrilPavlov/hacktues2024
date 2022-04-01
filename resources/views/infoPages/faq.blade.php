@extends('layouts.master')
@section('content')

<!-- Custom CSS  -->
<link rel="stylesheet" href="{{ asset('css/infoPages.css') }}">
<link rel="stylesheet" href="{{ asset('css/headline.css') }}">

<main class="cookie">
    <section class="headline">
        <div class="breadcrumbs">
            <span class="count">
                <ul>
                    <li><a href="{{ route('home') }}">Начало</a>
                        <p></p>
                    </li>
                    <li><a href="{{ route('info') }}">Полезно</a>
                        <p></p>
                    </li>
                    <li>Често задавани въпроси</li>
                </ul>
            </span>
        </div>
        <span class="count">
            <h1><strong>Често </strong>задавани въпроси</h1>
        </span>
    </section>
    <section class="page">
        <span class="count">
            @foreach($faqs as $faq)
                <a class="question">
                    <span></span>{{ $faq->name }}
                </a>
                <span class="answer">
                    {!! $faq->text !!}
                </span>
            @endforeach
            <div class="cleall"></div>
        </span>
    </section>
</main>
@endsection
