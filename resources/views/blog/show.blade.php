@extends('layouts.master')

@if ($title)
    @section('title', $title)
@endif
@if ($description)
    @section('description', $description)
@endif

@section('og_image', asset('Images/Blog/Big/' . $blog->getImage()))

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
       "https://maxauto24.com/Images/Blog/Big/{{ $blog->getImage() }}"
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
        <section class=" blog-page">
            <div class="date">{!! strftime('<strong>%d</strong>%m / %Y', $blog->date) !!}</div>
            <div class="blog-content">
                <article>
                    {!! $blog->text !!}
                </article>
                <aside>
                    <h3 class="h3">Галерия</h3>
                    <a href="{{ asset('Images/Blog/Big/' . $blog->getImage()) }}" data-fancybox="gallery" class="popup">
                        <img width="100px" height="100px" alt="{{ $blog->name }} - 1" title="{{ $blog->name }} - 1 - MaxAuto24.com" class="lazy" src="{{ asset('Images/Blog/Small/' . $blog->getImage()) }}" style="">
                    </a>
                </aside>
            </div>
            <div class="social">
                <div class="h4">Сподели в</div>
                <a href="http://www.facebook.com/sharer.php?u={{ rawurlencode(url()->current()) }}&t={{ rawurlencode($blog->name) }}"
                    target="_blank" class="facebook"><big></big> Facebook</a>
                <a href="http://www.linkedin.com/shareArticle?mini=true&amp;url={{ rawurlencode(url()->current()) }}&title={{ rawurlencode($blog->name) }}"
                    target="_blank" class="linkedin"><big></big> LinkedIn</a>
                <a href="http://www.pinterest.com/pin/create/button/?url={{ rawurlencode(url()->current()) }}&media=https://maxauto24.com/Images/Blog/Big/42.jpg&description={{ rawurlencode($blog->name) }}"
                    target="_blank" class="pinterest"><big></big>Pinterest</a>
                <a href="http://twitter.com/share?url={{ rawurlencode(url()->current()) }}&via={{ rawurlencode($blog->name) }}"
                    target="_blank" class="twitter"><big></big>Twitter</a>
            </div>
            <div class="cleall"></div>
        </section>
    </main>

@endsection
