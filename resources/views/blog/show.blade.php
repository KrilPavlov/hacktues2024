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
                    <li><a href="{{ route('blog') }}">Блог</a>
                        <p></p>
                    </li>
                    <li>{{ $blog->name }}</li>
                </ul>
            </span>
        </div>
        <span class="count">
            <h1><strong>{{ $blog->name }}</strong></h1>
        </span>
    </section>
    <section class="page">
        <span class="count">
            <div class="date">{!! strftime("<strong>%d</strong>%m / %Y", $blog->date) !!}</div>
            <aside>
               {!! $blog->text !!}
            </aside>
            <div class="h3">Галерия</div>
            <a href="https://maxauto24.com/Images/Blog/Big/42.jpg" data-fancybox="gallery" class="popup"><img width="100px" height="100px" alt="LED или xenon светлини - плюсове и минуси - 1" title="LED или xenon светлини - плюсове и минуси - 1 - MaxAuto24.com" class="lazy" src="https://maxauto24.com/Images/Blog/Small/42.jpg" style=""></a>
            <div class="social">
                <div class="h4">Сподели в</div>
                <a href="http://www.facebook.com/sharer.php?u=https%3A%2F%2Fmaxauto24.com%2Fblog%2Fled-ili-xenon-svetlini-plyusove-i-minusi%2F&amp;t=" target="_blank" class="facebook"><big></big> Facebook</a>
                <a href="http://www.linkedin.com/shareArticle?mini=true&amp;url=https%3A%2F%2Fmaxauto24.com%2Fblog%2Fled-ili-xenon-svetlini-plyusove-i-minusi%2F&amp;title=" target="_blank" class="linkedin"><big></big> LinkedIn</a>
                <a href="http://www.pinterest.com/pin/create/button/?url=https%3A%2F%2Fmaxauto24.com%2Fblog%2Fled-ili-xenon-svetlini-plyusove-i-minusi%2F&amp;media=https://maxauto24.com/Images/Blog/Big/42.jpg&amp;description=" target="_blank" class="pinterest"><big></big>Pinterest</a>
                <a href="http://twitter.com/share?url=https%3A%2F%2Fmaxauto24.com%2Fblog%2Fled-ili-xenon-svetlini-plyusove-i-minusi%2F&amp;via=" target="_blank" class="twitter"><big></big>Twitter</a>
            </div>
            <div class="cleall"></div>
        </span>
    </section>
</main>

@endsection
