@extends('layouts.master')
@section('content')
<!-- Custom CSS  -->
<link rel="stylesheet" href="{{ asset('css/blog.css') }}">
<link rel="stylesheet" href="{{ asset('css/headline.css') }}">
<main>
    <section class="headline">
        <div class="breadcrumbs">
            <span class="count">
                <ul>
                    <li><a href="{{ route('home') }}">Начало</a>
                        <p></p>
                    </li>
                    <li>Блог</li>
                </ul>
            </span>
        </div>
        <span class="count">
            <h1><strong>Актуални </strong>публикации</h1>
        </span>
    </section>
    <section class="page">
        <span class="count">
            @foreach($posts as $post)
            <a href="{{ route('blog.show', $post->url) }}" class="post">
                <img width="100px" height="100px" alt="Актуални публикации - {{ $loop->iteration }}" title="Актуални публикации - {{ $loop->iteration }} - MaxAuto24.com" class="lazy" src="https://maxauto24.com/Images/Blog/Small/42.jpg" style="">
                <div>{!! strftime("<strong>%d</strong>%m / %Y", $post->date) !!}</div>
                <span class="title">{{ $post->name }}</span>
                Изборът на фарове за автомобила има както естетическо значение, така и е основна предпоставка за безопасността ни по време на шофиране. ...
            </a>
            @endforeach
            <div class="cleall"></div>
            <div class="pagination">
                <a href="https://maxauto24.com/blog/stranitsa/1/" class="current">1</a>
                <a href="https://maxauto24.com/blog/stranitsa/2/" class="page">2</a>
                <a href="https://maxauto24.com/blog/stranitsa/2/" class="next">Следваща</a></div>
            <div class="clear"></div>
        </span>
    </section>
</main>

@endsection
