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
                    <li>Карта на сайта</li>
                </ul>
            </span>
        </div>
        <span class="count">
            <h1><strong>Карта на сайта </strong></h1>
        </span>
    </section>
    <section class="page sitemap">
        <span class="count">
            @if($page == 1)
            <div class="links">
                <article>
                    <h4>Меню</h4>
                    <ul class="tree">
                        <li><a href="{{ route('home') }}" itemprop="url"><span itemprop="name">Начало</span></a></li>
                        <li><a href="{{ route('about_us') }}" itemprop="url"><span itemprop="name">За нас</span></a></li>
                        <li><a href="{{ route('partners') }}" itemprop="url"><span itemprop="name">Партньорство</span></a></li>
                        <li><a href="{{ route('blog') }}" itemprop="url"><span itemprop="name">Блог</span></a></li>
                        <li><a href="{{ route('contacts') }}" itemprop="url"><span itemprop="name">Контакти</span></a></li>
                        <li><a href="{{ route('login') }}" itemprop="url"><span itemprop="name">Профил</span></a></li>
{{--                        <li><a href="https://maxauto24.com/garazh/" itemprop="url"><span itemprop="name">Гараж</span></a></li>--}}
                        <li><a href="{{ route('favorite') }}" itemprop="url"><span itemprop="name">Любими</span></a></li>
                    </ul>
                </article>
                <article>
                    <h4>Пазаруване</h4>
                    <ul class="tree">
                        <li><a href="{{ route('products.new') }}" itemprop="url"><span itemprop="name">Нови предложения</span></a></li>
                        <li><a href="{{ route('categories.show', 'promotsii') }}" itemprop="url"><span itemprop="name">Намалени продукти</span></a></li>
                        <li><a href="{{ route('products') }}" itemprop="url"><span itemprop="name">Всички категории и продукти</span></a></li>
                        <li><a href="{{ route('checkout') }}" itemprop="url"><span itemprop="name">Поръчване</span></a></li>
                        <li><a href="https://maxauto24.com/arhivirani-produkti/" itemprop="url"><span itemprop="name">Архивирани продукти</span></a></li>
                    </ul>
                </article>
                <article>
                    <a href="{{ route('info') }}" itemprop="url">
                        <h4 itemprop="name">Полезно</h4>
                    </a>
                    <ul class="tree">
                        <li><a href="{{ route('payments') }}" itemprop="url"><span itemprop="name">Методи на плащане</span></a></li>
                        {{-- <li><a href="{{ route('delivery') }}" itemprop="url"><span itemprop="name">Доставки и срокове</span></a></li> --}}
                        <li><a href="{{ route('guarantee') }}" itemprop="url"><span itemprop="name">Гаранции и качество</span></a></li>
                        <li><a href="{{ route('return') }}" itemprop="url"><span itemprop="name">Право на отказ</span></a></li>
                        <li><a href="{{ route('replacement') }}" itemprop="url"><span itemprop="name">Замяна и връщане</span></a></li>
                        <li><a href="{{ route('faq') }}" itemprop="url"><span itemprop="name">Често задавани въпроси</span></a></li>
                    </ul>
                </article>
                <article>
                    <h4>Информация</h4>
                    <ul class="tree">
                        <li><a href="{{ route('terms') }}" itemprop="url"><span itemprop="name">Общи условия</span></a></li>
                        <li><a href="{{ route('cookies') }}" itemprop="url"><span itemprop="name">Бисквитки</span></a></li>
                        <li><a href="{{ route('privacy_policy') }}" itemprop="url"><span itemprop="name">Политика на поверителност</span></a></li>
                    </ul>
                </article>
                <div class="clear"></div>
            </div>
            <br>
            <a href="{{ route('manufacturers.index') }}" itemprop="url">
                <h3 align="center">Производители</h3>
            </a>
            <hr>
            <div>
                @foreach($brands->chunk(ceil($brands->count()/4)) as $brandRow)
                <article class="manufac">
                    <ul>
                        @foreach($brandRow as $brand)
                        <li><a href="{{ route('manufacturers.show', $brand->url) }}" itemprop="url"><span itemprop="name">{{ $brand->name }}</span></a></li>
                        @endforeach
                    </ul>
                </article>
                @endforeach

                <div class="clear"></div>
            </div>
            @endif
            @if($page == 2)
            <section class="page sitemap">
                <h3 align="center">Всички категории</h3>
                <hr>
                @foreach($categories as $category)
                <article>
                    <a href="{{ route('categories.show', $category->url) }}" itemprop="url">
                        <h4 itemprop="name">{{ $category->name }}</h4>
                    </a>
                    @if($category->children->count())
                        <ul class="tree">
                        @foreach($category->children as $child)
                            <li>
                                <a href="{{ route('categories.show', $child->url) }}" itemprop="url"><span itemprop="name">{{ $child->name }}</span></a>
                                @if($child->children->count())
                                    <ul>
                                        @foreach($child->children as $last)
                                            <li><a href="{{ route('categories.show', $last->url) }}" itemprop="url"><em itemprop="name">{{ $last->name }}</em></a></li>
                                        @endforeach
                                    </ul>
                                @endif
                            </li>
                        @endforeach
                        </ul>
                    @endif
                </article>
                @endforeach
                <div class="clear"></div>
            </section>
            @endif

            @if($page == 3)
            <section class="page sitemap">
                    <a href="{{ route('compatibility') }}" itemprop="url">
                        <h3 align="center" itemprop="name">Съвместимост</h3>
                    </a>
                    <hr>
                    <div>
                        @foreach($cBrands as $cBrand)
                        <article>
                            <h4 itemprop="name">{{ $cBrand->name }}</h4>
                            <ul class="tree">
                                @foreach($cBrand->models as $model)
                                    <li><a href="{{ route('compatibility.model', ['brand' => $cBrand->url, 'brand_model' => $model->url]) }}" itemprop="url"><span itemprop="name">{{ $model->name }}</span></a></li>
                                @endforeach
                            </ul>
                        </article>
                        @endforeach
                        <div class="clear"></div>
                    </div>
            </section>
            @endif

            <div class="pagination">
                @if($page > 1)
                @if($page == 2)
                <a href="{{ route('sitemap') }}" class="prev">Предишна</a>
                @else
                <a href="{{ route('sitemap.page', $page-1) }}" class="prev">Предишна</a>
                @endif
                @endif
                @for($i = 1; $i <= $pages; $i++) @if($i==1) <a href="{{ route('sitemap') }}" class="{{ $i == $page ? 'current' : 'page' }}">{{ $i }}</a>
                    @else
                    <a href="{{ route('sitemap.page', $i) }}" class="{{ $i == $page ? 'current' : 'page' }}">{{ $i }}</a>
                    @endif
                    @endfor

                    @if($page < $pages) <a href="{{ route('sitemap.page', $page+1) }}" class="next">Следваща</a>
                        @endif
            </div>
        </span>
    </section>
</main>
@endsection
