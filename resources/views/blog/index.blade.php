@extends('layouts.master')

@push('head_scripts')
    <script>fbq("track", "PageView");</script>
@endpush

@section('content')
<!-- Custom CSS  -->
<link rel="stylesheet" href="{{ asset('css/blog.css') }}">
<link rel="stylesheet" href="{{ asset('css/headline.css') }}">
<main class="cookie">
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
            <h1><strong>Актуални </strong>публикации {{ $page > 1 ? ' - Страница ' . $page : '' }}</h1>
        </span>
    </section>
    <section class="page">
        <span class="count">
            @foreach($posts as $post)
            <a href="{{ route('blog.show', $post->url) }}" class="post">
                <img width="100px" height="100px" alt="Актуални публикации - {{ $loop->iteration }}" title="Актуални публикации - {{ $loop->iteration }} - MaxAuto24.com" class="lazy" src="{{ asset('Images/Blog/Small/'.$post->getImage()) }}" style="">
                <div>{!! strftime("<strong>%d</strong>%m / %Y", $post->date) !!}</div>
                <span class="title">{{ $post->name }}</span>
                <p>{{ $post->getTextCutted() }}</p>
            </a>
            @endforeach
            <div class="cleall"></div>
                @if($allPages > 1)
                <div class="pagination">
                    @if($page > 1)
                        <a href="{{ route('blog.page', ['page' => $page-1]) }}" class="prev">Предишна</a>
                    @endif
                    @for($i = $pages[0]; $i <= $pages[1]; $i++)
                        <a href="{{ route('blog.page', ['page' => $i]) }}" class="{{ $i == $page ? 'current' : 'page' }}">{{ $i }}</a>
                    @endfor
                    @if($page < $allPages)
                        <a href="{{ route('blog.page', ['page' => $page+1]) }}" class="next">Следваща</a>
                    @endif
				</div>
                @endif
            <div class="clear"></div>
        </span>
    </section>
</main>

@endsection
