@extends('layouts.master')

@if($title)
    @section('title', $title)
@endif
@if($description)
    @section('description', $description)
@endif

@section('content')
<!-- Custom CSS  -->
<link rel="stylesheet" href="{{ asset('css/blog.css') }}">
<link rel="stylesheet" href="{{ asset('css/headline.css') }}">

<script type="application/ld+json">
    {
     "@context": "http://schema.org",
     "@type": "BlogPosting",
      "mainEntityOfPage": {
             "@type": "WebPage",
             "@id": "{{ url()->current() }}"
          },
     "headline": "{{ $blog->name }}",
     "image": [
        {{-- TODO --}}
       "https://maxauto24.com/Images/Blog/Big/"
      ],
     "datePublished": "{{ date('Y-m-d', $blog->date) }}",
     "dateModified":"{{ date('Y-m-d', $blog->date) }}",
     "author": {
       "@type": "Person",
       "name": "Maxauto24"
     },
      "publisher": {
       "@type": "Organization",
       "name": "MaxAuto24",
       "logo": {
         "@type": "ImageObject",
         "url": "https://maxauto24.com/Images/Buttons/logo.png"
       }
     },
     "description": "{{ $blog->name }} и още много полезна информация в блога на 【MaxAuto24】 Всичко, което трябва да знаете за автомобилите."
    }
</script>

<main>
    <section class="headline">
        <div class="breadcrumbs">
            <span class="count">
                <ul>
                    <li>
                        <a href="{{ route('home') }}">Начало</a>
                        <p></p>
                    </li>
                    <li>
                        <a href="{{ route('blog') }}">Блог</a>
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
                <a href="http://www.facebook.com/sharer.php?u={{ rawurlencode(url()->current()) }}&t={{ rawurlencode($blog->name) }}" target="_blank" class="facebook"><big></big> Facebook</a>
                <a href="http://www.linkedin.com/shareArticle?mini=true&amp;url={{ rawurlencode(url()->current()) }}&title={{ rawurlencode($blog->name) }}" target="_blank" class="linkedin"><big></big> LinkedIn</a>
                <a href="http://www.pinterest.com/pin/create/button/?url={{ rawurlencode(url()->current()) }}&media=https://maxauto24.com/Images/Blog/Big/42.jpg&description={{ rawurlencode($blog->name) }}" target="_blank" class="pinterest"><big></big>Pinterest</a>
                <a href="http://twitter.com/share?url={{ rawurlencode(url()->current()) }}&via={{ rawurlencode($blog->name) }}" target="_blank" class="twitter"><big></big>Twitter</a>
            </div>
            <div class="cleall"></div>
        </span>
    </section>
</main>

@endsection
