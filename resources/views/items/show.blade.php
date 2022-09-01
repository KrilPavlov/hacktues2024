@extends('layouts.master')

@section('title', $seo['title'])
@section('description', $seo['description'])

@if($seo['keywords'])
    @section('keywords', $seo['keywords'])
@endif

@section('og_image', $item->getImagePath('Big'))

@push('head_scripts')
    <!-- Facebook Pixel Code -->
    <script>
        fbq('track', 'ViewContent', {
            content_name: '{{ $item->name }}',
            content_category: '{{ $item->getCategoryNames() }}',
            content_ids: ['{{ $item->id }}'],
            content_type: 'product',
            value: {{ $item->getSeoPrice() }},
            currency: 'BGN'
        });
    </script>
    <!-- End Facebook Pixel Code -->
@endpush

@section('content')

<!-- Custom css  -->
<link rel="stylesheet" href="{{ asset('css/headline.css') }}">
<link rel="stylesheet" href="{{ asset('css/product.css?v=1.5') }}">
<link rel="stylesheet" href="{{ asset('css/styleb2b.css') }}">


<script type="application/ld+json">
    {
      "@context": "https://schema.org/",
      "@type": "Product",
      "name": "{{ $item->name }}",
      "image": [
        {!! $item->getImagesSeo() !!}
       ],
      "description": "{{ $item->getShortDescriptionSeo() }}",
      "sku": "{{ $item->code }}",
      "brand": {
        "@type": "Brand",
        @if($item->brand)
            "name": "{{ $item->brand->name }}"
        @else
            "name": ""
        @endif
      },
      "review": {
        "@type": "Review",
        "reviewRating": {
          "@type": "Rating",
          "ratingValue": "{{ $item->reating }}",
          "bestRating": "5",
          "worstRating": "0"
        },
        "author": {
          "@type": "Person",
          "name": "MaxAuto24"
        }
      },
      "aggregateRating": {
        "@type": "AggregateRating",
        "bestRating": "5",
        "worstRating": "0",
        "ratingValue": "{{ $item->getAverageRating() }}",
        "reviewCount": "{{ $item->reviews->count() }}"
      },
      "offers": {
        "@type": "Offer",
        "url": "{{ route('items.show', $item->url) }}",
        "priceCurrency": "BGN",
        "price": "{{ $item->getSeoPrice() }}",
        "priceValidUntil": "{{ $item->getPriceValidUntil() }}",
        "itemCondition": "https://schema.org/NewCondition",
        "availability": "https://schema.org/{{ $item->getSeoStatus() }}"
      }
    }
</script>

<main class="cookie">
    <section class="headline">
   {{-- <div class="breadcrumbs">
        <span class="count">
                <ul>
                    <li>
                        <a href="{{ route('home') }}">Начало</a>
                        <p></p>
                    </li>
                    @if($category->type != 1)
                        <li>
                            <a href="{{ route('types.show', $category->typeRelation->url) }}">{{ $category->typeRelation->name }}</a>
                            <p></p>
                        </li>
                    @endif
                    @foreach($category->getParents() as $parent)
                        <li>
                            <a href="{{ route('categories.show', $parent->url) }}">{{ $parent->name }}</a>
                            <p></p>
                        </li>
                    @endforeach
                    <li>{{ $category->name }}  <p></p></li>
                    <li>{{ $item->name }}</li>
                </ul>
            </span>
        </div>  --}}

        <div class="breadcrumbs">
            <span class="count">
                <ul>
                    <li>
                        <a href="{{ route('home') }}">Начало</a>
                        <p></p>
                    </li>
                    <li>
                        <a href="{{ url()->previous() }}">Продукти</a>
                        <p></p>
                    </li>
                    <li>{{ $item->name }}</li>
                </ul>
            </span>
        </div>

        <span class="count">
            <h1><strong>{{ $item->name }}</strong></h1>
        </span>
    </section>
    <section id="products-app" class="page" itemscope="">
        <meta content="{{ url()->current() }}" itemprop="url">
        <span class="count">
            @if(session('success'))
                <div class="alert alert-success" role="alert">
                    {{ session('success') }}
                </div>
            @endif
            <div class="lside">
                <div class="box">
                    <div class="label">
                        {!! $item->getLabelsHtml() !!}
                    </div>
                    <div class="bx-wrapper" style="max-width: 100%;">
                        <div class="bx-viewport" aria-live="polite" style="width: 100%; overflow: hidden; position: relative; height: auto;">
                            <ul id="images" style="width: 4215%; position: relative; transition-duration: 0s; transform: translate3d(0px, 0px, 0px);">
                                @if(Auth::check() && Auth::user()->isB2b() && $item->mediaB2b->count() > 0)
                                    @foreach($item->mediaB2b->sortBy('sort') as $image)
                                        <li style="float: left; list-style: none; position: relative; width: 597px;" aria-hidden="false">
                                        <img width="700px" height="700px" alt="{{ $item->name }} - {{ $altCount }}" title="{{ $item->name }} - {{ $altCount }} - MaxAuto24.com" itemprop="image" class="lazy" src="{{ asset('Images/Items/Big/'.$image->image) }}" style="">
                                    </li>
                                        @php $altCount++ @endphp
                                    @endforeach
                                @else
                                    @foreach($item->media->sortBy('sort') as $image)
                                    <li style="float: left; list-style: none; position: relative; width: 597px;" aria-hidden="false">
                                        <img width="700px" height="700px" alt="{{ $item->name }} - {{ $altCount }}" title="{{ $item->name }} - {{ $altCount }} - MaxAuto24.com" itemprop="image" class="lazy" src="{{ asset('Images/Items/Big/'.$image->image) }}" style="">
                                    </li>
                                    @php $altCount++ @endphp
                                    @endforeach
                                @endif
                            </ul>
                        </div>
                        <div class="bx-controls"></div>
                    </div>
                </div>
                <div id="thumbs" class="thumbs">
                    <span id="theight">
                        @if(Auth::check() && Auth::user()->isB2b() && $item->mediaB2b->count() > 0)
                            @foreach($item->mediaB2b->sortBy('sort') as $image)
                                <a data-slide-index="{{ $loop->index }}" href="" class="active">
                                <p></p>
                                <img width="120px" height="120px" alt="{{ $item->name }} - {{ $altCount }}" title="{{ $item->name }} - {{ $altCount }} - MaxAuto24.com" class="lazy" src="{{ asset('Images/Items/Small/'.$image->image) }}" style="">
                            </a>
                                @php $altCount++ @endphp
                            @endforeach
                        @else
                            @foreach($item->media->sortBy('sort') as $image)
                            <a data-slide-index="{{ $loop->index }}" href="" class="active">
                                <p></p>
                                <img width="120px" height="120px" alt="{{ $item->name }} - {{ $altCount }}" title="{{ $item->name }} - {{ $altCount }} - MaxAuto24.com" class="lazy" src="{{ asset('Images/Items/Small/'.$image->image) }}" style="">
                            </a>
                            @php $altCount++ @endphp
                            @endforeach
                        @endif
                    </span>
                    <a class="all" style="display: none;">
                        <p></p>
                    </a>
                </div>
                <div class="cleall"></div>
            </div>

            @if(Auth::check() && Auth::user()->isB2b())
                <!-- B2B -->

                <div class="rside">
                <span class="sku" itemprop="sku">{{ $item->code }}</span>
                <span class="status">
                    {!! $item->getStatusBadgeHtml() !!}
                </span>
                <a class="reviews">
                    {!! $item->getRatingHtml(false) !!}
                    <br>
                    <p>Оценка {{ $item->getAverageRating() }} от {{ $item->reviews()->count() }} гласа.</p>
                </a>
                <div class="cleall"></div>
                <div class="price">
                    <input type="hidden" id="price" value="{{ $item->value }}">
                    @if(Auth::user()->percentage)
                        <input type="hidden" id="promo" value="{{ $item->getFinalPriceB2b() }}">
                        <meta itemprop="price" content="{{ $item->getFinalPriceB2b() }}">
                        <span id="p2" class="old">
                        <p class="line-t d-none"></p>{{ number_format($item->value, 2) }} лв.
                        </span>
                        <a class="toggle-btn" href="javascript:;">
                        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 20 20">
                    <g id="Group_359" data-name="Group 359" transform="translate(-899 -341)">
                        <circle id="Ellipse_15" data-name="Ellipse 15" cx="10" cy="10" r="10" transform="translate(899 341)" fill="#209124"/>
                        <g id="percentage" transform="translate(904.467 346.466)">
                        <path id="Path_179" data-name="Path 179" d="M5.191,4.832,8.873,1.151A.664.664,0,1,0,7.934.211L.195,7.951a.664.664,0,0,0,.939.939L4.816,5.208" transform="translate(0 -0.016)" fill="#fff"/>
                        <path id="Subtraction_1" data-name="Subtraction 1" d="M2.5,5A2.5,2.5,0,1,1,5,2.5,2.5,2.5,0,0,1,2.5,5Zm0-3.828A1.328,1.328,0,1,0,3.828,2.5,1.33,1.33,0,0,0,2.5,1.172Z" transform="translate(-0.467 -0.466)" fill="#fff"/>
                        <path id="Subtraction_2" data-name="Subtraction 2" d="M2.5,5A2.5,2.5,0,1,1,5,2.5,2.5,2.5,0,0,1,2.5,5Zm0-3.535A1.035,1.035,0,1,0,3.535,2.5,1.036,1.036,0,0,0,2.5,1.465Z" transform="translate(4.533 4.535)" fill="#fff"/>
                        </g>
                    </g>
                    </svg>
                    </a>
                        <span id="p1" class="actual d-none">{{ $item->getFinalPriceB2b() }} лв.</span>
                        <span id="p3" class="discount d-none">Отстъпка: <strong>{{ Auth::user()->percentage }}%</strong><br>Спестявате: <strong>{{ $item->getDifferenceB2b() }} лв.</strong></span>
                    @else
                        <meta itemprop="price" content="{{ number_format($item->value, 2) }}" />
                        <span id="p1" class="actual">{{ number_format($item->value, 2) }} лв.</span>
                    @endif
                    <div class="clear"></div>
                </div>
                @if($item->brand)
                            <div class="brand">
                    <img width="170px" height="95px" alt="{{ $item->name }} - {{ $altCount }}" title="{{ $item->name }} - {{ $altCount }} - MaxAuto24.com" class="lazy" src="{{ asset('Images/Brands/'.$item->brand->image) }}" style="">
                    @php $altCount++ @endphp
                    <p><strong>{{ $item->brand->name }}</strong>{{ $item->brand->getTextCutted() }}<a href="{{ route('manufacturers.show', $item->brand->url) }}">виж<em></em></a></p>
                    <div class="clear"></div>
                </div>
                        @endif
                        @if($itemColors->count())
                            <div class="color">
                        <input type="hidden" id="color" rel="0" v-model="color">
                        <strong id="cresult">Цвят: </strong><span id="setcolor"></span><br>
                        @foreach($itemColors as $color)
                                    <meta itemprop="color" content="{{ $color->name }}">
                                    <a dir="{{ $color->id }}" @click="setColor({{ $color->id }})" rel="{{ $color->name }}" rev="{{ $color->price }}" style="background-color:{{ $color->value }};"></a>
                                @endforeach
                        <div class="clear"></div>
                    </div>
                        @endif
                        @if($itemTypes->count())
                            @foreach($itemTypes as $itemType)
                                @php
                                    $setid = substr(md5($itemType->value), 0, 5);
                                @endphp
                                <div class="type">
                        <input type="hidden" data-id="#{{ $setid }}" data-name="{{ $itemType->value }}" class="types" :value="types[{{ $loop->index }}]">
                        <strong id="name{{ $setid }}">{{ $itemType->value }}:</strong>
                        <div class="slct">
                            <select id="{{ $setid }}" v-model="types[{{ $loop->index }}]">
                                @foreach($itemType->getSubTypes($item->id, false) as $subType)
                                    <option value="{{ $subType->id }}" rel="0">{{ $subType->name }}{{ $subType->price > 0 ? ' (+'.$subType->price.'лв.)' : '' }}</option>
                                @endforeach
                            </select>
                            <span class="label">Моля посочете вариация</span>
                        </div>
                    </div>
                            @endforeach
                        @endif
                <span id="result" :class="{error: errorTypes}">
                    <template v-if="errorTypes">
                        <img src="{{ asset('images/error.png') }}" width="18px" height="16px" alt="Грешка: ">
                        Моля, отстранете възникналите грешки!
                    </template>
                </span>
                <div class="action">
                    @if($item->qty > 0)
                        <p>К-во</p>
                        <div class="input-cont">
                        <a class="btn btn-minus" @click="quantity--">
                        <span>&#8722;</span>
                        </a>
                        <input class="form-control quantity" id="product-qty" min="0" v-model="quantity" name="quantity" type="number">
                        <a class="btn btn-plus" @click="quantity++">
                       <span>&#43;</span>
                        </a>
                    </div>
                        @if($item->minimum_quantity)
                            <a v-if="quantity < {{ $item->minimum_quantity }}" id="buy" dir="{{ $item->id }}" data-name="{{ $item->name }}" disabled class="button">Закупи</a>
                            <a v-else id="buy" dir="{{ $item->id }}" data-name="{{ $item->name }}" :disabled="quantity < {{ $item->minimum_quantity }}" class="button" @click="addToCart('{{ route('cart.add', $item->url) }}')">Закупи</a>
                        @else
                            <a id="buy" dir="{{ $item->id }}" data-name="{{ $item->name }}" class="button" @click="addToCart('{{ route('cart.add', $item->url) }}')">Закупи</a>
                        @endif
                    @else
                        <p>К-во</p>
                        <div class="input-cont">
                        <a class="btn btn-minus" @click="quantity--">
                        <span>&#8722;</span>
                        </a>
                        <input class="form-control quantity" id="product-qty" min="0" v-model="quantity" name="quantity" type="text">
                        <a class="btn btn-plus" @click="quantity++">
                        <span>&#43;</span>
                        </a>
                    </div>
                        <a id="buy" dir="{{ $item->id }}" data-name="{{ $item->name }}" class="button" disabled>Закупи</a>
                    @endif
                    <div class="clear"></div>
                </div>
                @if($item->minimum_quantity)
                    <p>Минимално количество за поръчка - {{ $item->minimum_quantity }}</p>
                @endif
                <div id="tellform" class="tellpopup">
                    <div>
                        <div class="title">Осведоми ме</div>
                        <input type="text" id="tellname" placeholder="Вашето име">
                        <input type="text" id="tellmail" placeholder="E-mail">
                        <hr>
                        <strong>Общи условия: </strong><br>
                        <div class="checkbox">
                            <input type="checkbox" id="tellaccept" name="check">
                            <label id="checkbox" for="tellaccept"></label>
                        </div>
                        <label for="tellaccept" class="txt">Приемам общите условия и разрешавам обработката на личните ми данни, съдържащи се в тази форма само за вътрешно ползване.<br>Съгласявам се със законовите норми съгласно ЗЗП и GDPR.</label>
                        <div class="clear"></div>
                        <small id="tellresult"></small>
                        <a id="tellsend" rel="{{ $item->id }}" class="btn">Изпрати</a>
                    </div>
                </div>

                    @if(Auth::check())
                        @if(Auth::user()->favoriteItems->contains($item))
                            <a rev="{{ $item->id }}" class="like-b2b yes">
                                <svg id="Group_353" data-name="Group 353" xmlns="http://www.w3.org/2000/svg" width="13.542" height="13.518" viewBox="0 0 13.542 13.518">
                                    <path id="Path_176" data-name="Path 176" d="M38.92-35.389a10.112,10.112,0,0,1,.962-1.119,3.354,3.354,0,0,1,4.944.6,3.361,3.361,0,0,1-1.019,4.856.507.507,0,0,0-.291.515c.014,1.228,0,2.457.012,3.685a.645.645,0,0,1-.434.673Q40.575-25.057,38.07-23.9a.752.752,0,0,1-.687,0q-2.52-1.16-5.051-2.3a.627.627,0,0,1-.414-.654q.013-2.99,0-5.98a.628.628,0,0,1,.414-.654q2.532-1.135,5.051-2.3a.723.723,0,0,1,.687,0C38.355-35.629,38.654-35.509,38.92-35.389Zm-1.706,10.33a.769.769,0,0,0,.021-.113c0-1.631,0-3.262.007-4.893,0-.19-.107-.234-.236-.293L33.162-32.1c-.079-.036-.161-.063-.273-.107v.3c0,1.54.005,3.081-.006,4.621a.371.371,0,0,0,.263.4c1.266.565,2.528,1.142,3.791,1.715C37.025-25.134,37.116-25.1,37.214-25.059Zm.991.015c.152-.064.253-.1.352-.149q1.536-.7,3.072-1.4c.3-.137.718-.208.866-.444s.057-.659.058-1c0-.843,0-1.685,0-2.508a7.633,7.633,0,0,1-1.187-.107,10.481,10.481,0,0,1-1.113-.44.42.42,0,0,0-.279.038c-.524.23-1.04.478-1.567.7A.3.3,0,0,0,38.2-30c.009.553,0,1.106,0,1.66Zm3.874-6.487a2.426,2.426,0,0,0,2.408-2.431,2.425,2.425,0,0,0-2.409-2.4,2.424,2.424,0,0,0-2.423,2.416A2.425,2.425,0,0,0,42.08-31.532ZM39.4-31.861a2.839,2.839,0,0,1-.685-1.827.876.876,0,0,0-.768-1.067.762.762,0,0,0-.442,0c-1.2.532-2.4,1.081-3.6,1.626-.086.039-.168.088-.255.134.027.038.035.06.05.067q1.947.888,3.9,1.769a.344.344,0,0,0,.25,0C38.356-31.382,38.857-31.614,39.4-31.861Z" transform="translate(-31.917 37.335)" fill="#717171"/>
                                    <path id="Path_177" data-name="Path 177" d="M170.435-10.794c0,.293,0,.583,0,.873a.485.485,0,0,1-.484.536.486.486,0,0,1-.481-.539c-.005-.29,0-.58,0-.91-.307,0-.595,0-.883,0-.353,0-.567-.189-.566-.485s.211-.478.568-.482c.28,0,.56,0,.88,0,0-.307,0-.594,0-.882,0-.356.187-.566.484-.566s.479.213.483.568c0,.28,0,.56,0,.88.306,0,.594,0,.882,0,.354,0,.567.188.566.484s-.213.477-.568.483c-.271,0-.543.005-.814.008A.347.347,0,0,0,170.435-10.794Z" transform="translate(-159.796 14.704)" fill="#717171"/>
                                </svg>
                                Продуктът е добавен в избрани
                            </a>
                        @else
                            <a rev="{{ $item->id }}" class="like-b2b no">
                                <svg id="Group_353" data-name="Group 353" xmlns="http://www.w3.org/2000/svg" width="13.542" height="13.518" viewBox="0 0 13.542 13.518">
                                    <path id="Path_176" data-name="Path 176" d="M38.92-35.389a10.112,10.112,0,0,1,.962-1.119,3.354,3.354,0,0,1,4.944.6,3.361,3.361,0,0,1-1.019,4.856.507.507,0,0,0-.291.515c.014,1.228,0,2.457.012,3.685a.645.645,0,0,1-.434.673Q40.575-25.057,38.07-23.9a.752.752,0,0,1-.687,0q-2.52-1.16-5.051-2.3a.627.627,0,0,1-.414-.654q.013-2.99,0-5.98a.628.628,0,0,1,.414-.654q2.532-1.135,5.051-2.3a.723.723,0,0,1,.687,0C38.355-35.629,38.654-35.509,38.92-35.389Zm-1.706,10.33a.769.769,0,0,0,.021-.113c0-1.631,0-3.262.007-4.893,0-.19-.107-.234-.236-.293L33.162-32.1c-.079-.036-.161-.063-.273-.107v.3c0,1.54.005,3.081-.006,4.621a.371.371,0,0,0,.263.4c1.266.565,2.528,1.142,3.791,1.715C37.025-25.134,37.116-25.1,37.214-25.059Zm.991.015c.152-.064.253-.1.352-.149q1.536-.7,3.072-1.4c.3-.137.718-.208.866-.444s.057-.659.058-1c0-.843,0-1.685,0-2.508a7.633,7.633,0,0,1-1.187-.107,10.481,10.481,0,0,1-1.113-.44.42.42,0,0,0-.279.038c-.524.23-1.04.478-1.567.7A.3.3,0,0,0,38.2-30c.009.553,0,1.106,0,1.66Zm3.874-6.487a2.426,2.426,0,0,0,2.408-2.431,2.425,2.425,0,0,0-2.409-2.4,2.424,2.424,0,0,0-2.423,2.416A2.425,2.425,0,0,0,42.08-31.532ZM39.4-31.861a2.839,2.839,0,0,1-.685-1.827.876.876,0,0,0-.768-1.067.762.762,0,0,0-.442,0c-1.2.532-2.4,1.081-3.6,1.626-.086.039-.168.088-.255.134.027.038.035.06.05.067q1.947.888,3.9,1.769a.344.344,0,0,0,.25,0C38.356-31.382,38.857-31.614,39.4-31.861Z" transform="translate(-31.917 37.335)" fill="#717171"/>
                                    <path id="Path_177" data-name="Path 177" d="M170.435-10.794c0,.293,0,.583,0,.873a.485.485,0,0,1-.484.536.486.486,0,0,1-.481-.539c-.005-.29,0-.58,0-.91-.307,0-.595,0-.883,0-.353,0-.567-.189-.566-.485s.211-.478.568-.482c.28,0,.56,0,.88,0,0-.307,0-.594,0-.882,0-.356.187-.566.484-.566s.479.213.483.568c0,.28,0,.56,0,.88.306,0,.594,0,.882,0,.354,0,.567.188.566.484s-.213.477-.568.483c-.271,0-.543.005-.814.008A.347.347,0,0,0,170.435-10.794Z" transform="translate(-159.796 14.704)" fill="#717171"/>
                                </svg>
                                Добави в избрани
                            </a>
                        @endif
                    @else
                        @if(session()->has('likes') && array_key_exists($item->id, session('likes')))
                            <a rev="{{ $item->id }}" class="like yes">
                            <svg id="Group_353" data-name="Group 353" xmlns="http://www.w3.org/2000/svg" width="13.542" height="13.518" viewBox="0 0 13.542 13.518">
                                <path id="Path_176" data-name="Path 176" d="M38.92-35.389a10.112,10.112,0,0,1,.962-1.119,3.354,3.354,0,0,1,4.944.6,3.361,3.361,0,0,1-1.019,4.856.507.507,0,0,0-.291.515c.014,1.228,0,2.457.012,3.685a.645.645,0,0,1-.434.673Q40.575-25.057,38.07-23.9a.752.752,0,0,1-.687,0q-2.52-1.16-5.051-2.3a.627.627,0,0,1-.414-.654q.013-2.99,0-5.98a.628.628,0,0,1,.414-.654q2.532-1.135,5.051-2.3a.723.723,0,0,1,.687,0C38.355-35.629,38.654-35.509,38.92-35.389Zm-1.706,10.33a.769.769,0,0,0,.021-.113c0-1.631,0-3.262.007-4.893,0-.19-.107-.234-.236-.293L33.162-32.1c-.079-.036-.161-.063-.273-.107v.3c0,1.54.005,3.081-.006,4.621a.371.371,0,0,0,.263.4c1.266.565,2.528,1.142,3.791,1.715C37.025-25.134,37.116-25.1,37.214-25.059Zm.991.015c.152-.064.253-.1.352-.149q1.536-.7,3.072-1.4c.3-.137.718-.208.866-.444s.057-.659.058-1c0-.843,0-1.685,0-2.508a7.633,7.633,0,0,1-1.187-.107,10.481,10.481,0,0,1-1.113-.44.42.42,0,0,0-.279.038c-.524.23-1.04.478-1.567.7A.3.3,0,0,0,38.2-30c.009.553,0,1.106,0,1.66Zm3.874-6.487a2.426,2.426,0,0,0,2.408-2.431,2.425,2.425,0,0,0-2.409-2.4,2.424,2.424,0,0,0-2.423,2.416A2.425,2.425,0,0,0,42.08-31.532ZM39.4-31.861a2.839,2.839,0,0,1-.685-1.827.876.876,0,0,0-.768-1.067.762.762,0,0,0-.442,0c-1.2.532-2.4,1.081-3.6,1.626-.086.039-.168.088-.255.134.027.038.035.06.05.067q1.947.888,3.9,1.769a.344.344,0,0,0,.25,0C38.356-31.382,38.857-31.614,39.4-31.861Z" transform="translate(-31.917 37.335)" fill="#717171"/>
                                <path id="Path_177" data-name="Path 177" d="M170.435-10.794c0,.293,0,.583,0,.873a.485.485,0,0,1-.484.536.486.486,0,0,1-.481-.539c-.005-.29,0-.58,0-.91-.307,0-.595,0-.883,0-.353,0-.567-.189-.566-.485s.211-.478.568-.482c.28,0,.56,0,.88,0,0-.307,0-.594,0-.882,0-.356.187-.566.484-.566s.479.213.483.568c0,.28,0,.56,0,.88.306,0,.594,0,.882,0,.354,0,.567.188.566.484s-.213.477-.568.483c-.271,0-.543.005-.814.008A.347.347,0,0,0,170.435-10.794Z" transform="translate(-159.796 14.704)" fill="#717171"/>
                            </svg>
                            Продуктът е добавен</a>
                        @else
                            <a rev="{{ $item->id }}" class="like no"><svg id="Group_353" data-name="Group 353" xmlns="http://www.w3.org/2000/svg" width="13.542" height="13.518" viewBox="0 0 13.542 13.518">
                            <path id="Path_176" data-name="Path 176" d="M38.92-35.389a10.112,10.112,0,0,1,.962-1.119,3.354,3.354,0,0,1,4.944.6,3.361,3.361,0,0,1-1.019,4.856.507.507,0,0,0-.291.515c.014,1.228,0,2.457.012,3.685a.645.645,0,0,1-.434.673Q40.575-25.057,38.07-23.9a.752.752,0,0,1-.687,0q-2.52-1.16-5.051-2.3a.627.627,0,0,1-.414-.654q.013-2.99,0-5.98a.628.628,0,0,1,.414-.654q2.532-1.135,5.051-2.3a.723.723,0,0,1,.687,0C38.355-35.629,38.654-35.509,38.92-35.389Zm-1.706,10.33a.769.769,0,0,0,.021-.113c0-1.631,0-3.262.007-4.893,0-.19-.107-.234-.236-.293L33.162-32.1c-.079-.036-.161-.063-.273-.107v.3c0,1.54.005,3.081-.006,4.621a.371.371,0,0,0,.263.4c1.266.565,2.528,1.142,3.791,1.715C37.025-25.134,37.116-25.1,37.214-25.059Zm.991.015c.152-.064.253-.1.352-.149q1.536-.7,3.072-1.4c.3-.137.718-.208.866-.444s.057-.659.058-1c0-.843,0-1.685,0-2.508a7.633,7.633,0,0,1-1.187-.107,10.481,10.481,0,0,1-1.113-.44.42.42,0,0,0-.279.038c-.524.23-1.04.478-1.567.7A.3.3,0,0,0,38.2-30c.009.553,0,1.106,0,1.66Zm3.874-6.487a2.426,2.426,0,0,0,2.408-2.431,2.425,2.425,0,0,0-2.409-2.4,2.424,2.424,0,0,0-2.423,2.416A2.425,2.425,0,0,0,42.08-31.532ZM39.4-31.861a2.839,2.839,0,0,1-.685-1.827.876.876,0,0,0-.768-1.067.762.762,0,0,0-.442,0c-1.2.532-2.4,1.081-3.6,1.626-.086.039-.168.088-.255.134.027.038.035.06.05.067q1.947.888,3.9,1.769a.344.344,0,0,0,.25,0C38.356-31.382,38.857-31.614,39.4-31.861Z" transform="translate(-31.917 37.335)" fill="#717171"/>
                            <path id="Path_177" data-name="Path 177" d="M170.435-10.794c0,.293,0,.583,0,.873a.485.485,0,0,1-.484.536.486.486,0,0,1-.481-.539c-.005-.29,0-.58,0-.91-.307,0-.595,0-.883,0-.353,0-.567-.189-.566-.485s.211-.478.568-.482c.28,0,.56,0,.88,0,0-.307,0-.594,0-.882,0-.356.187-.566.484-.566s.479.213.483.568c0,.28,0,.56,0,.88.306,0,.594,0,.882,0,.354,0,.567.188.566.484s-.213.477-.568.483c-.271,0-.543.005-.814.008A.347.347,0,0,0,170.435-10.794Z" transform="translate(-159.796 14.704)" fill="#717171"/>
                            </svg>
                            Добави в избрани</a>
                        @endif

                    @endif

                <a href="javascript:;" class="share" data-fancybox="share" data-src="#share">
                    <em></em>Сподели продукта
                </a>

                <div id="share" class="shere">
                    <span data-link="https://www.facebook.com/sharer.php?u={{ rawurlencode(url()->current()) }}&t={{ rawurlencode($item->name) }}" target="_blank" class="social-link facebook">
                        <p></p>Facebook
                    </span>
                    <span data-link="https://twitter.com/share?url={{ rawurlencode(url()->current()) }}&via={{ rawurlencode($item->name) }}" target="_blank" class="social-link twitter">
                        <p></p>Twitter
                    </span>
                    <span data-link="https://pinterest.com/pin/create/button/?url={{ rawurlencode(url()->current()) }}&media={{ rawurlencode($item->getImagePath()) }}&description={{ rawurlencode($item->name) }}" target="_blank" class="social-link pinterest">
                        <p></p>Pinterest
                    </span>
                    <span data-link="https://www.linkedin.com/shareArticle?mini=true&url={{ rawurlencode(url()->current()) }}&title={{ rawurlencode($item->name) }}" target="_blank" class="social-link linkedin">
                        <p></p>LinkedIn
                    </span>
                </div>
                <div class="clear"></div>
                @if($tbi)
                    <br>

                    @include('partials.tbi')
                @endif
                @if(!isB2b())
                <div class="support">
                    <img width="65px" height="65px" alt="{{ $item->name }} - {{ $altCount }}" title="{{ $item->name }} - {{ $altCount }} - MaxAuto24.com" class="lazy" src="{{ asset('Images/Support/'.mt_rand(1, 5).'.jpg') }}" style="">
                    @php $altCount++ @endphp
                    <strong>Имате въпроси?</strong>Попитайте специалистите ни:<br>
                    <a href="tel:070050006" class="telephone">070050006</a>
                    <p>или</p>
                    <a href="//www.facebook.com/MaxAuto24/" target="_blank" class="facebook">Facebook</a>
                    <a href="javascript:FB.CustomerChat.showDialog();" target="_blank" class="massenger">Massenger</a>
                </div>
                @endif
            </div>
            @else
            <!-- Normal customers -->
            <div class="rside">
                <span class="sku" itemprop="sku">{{ $item->code }}</span>
                <div class="fb-like" data-href="{{ url()->current() }}" data-layout="button" data-action="like" data-size="small" data-show-faces="true"></div>
                <span class="status">
                    {!! $item->getStatusBadgeHtml() !!}
                </span>
                <a class="reviews">
                    {!! $item->getRatingHtml(false) !!}
                    <br>
                    <p>Оценка {{ $item->getAverageRating() }} от {{ $item->reviews()->count() }} гласа.</p>
                </a>
                <div class="cleall"></div>
                <div class="price">
                    <input type="hidden" id="price" value="{{ $item->price }}">
                    @if($item->hasPromo())
                    <input type="hidden" id="promo" value="{{ $item->promo }}">
                    <meta itemprop="price" content="{{ number_format($item->promo, 2) }}">
                    <span id="p1" class="actual">{{ number_format($item->promo, 2) }} лв.</span>
                    <span id="p2" class="old ml-5">
                        <p></p>{{ number_format($item->price, 2) }} лв.
                    </span>
                    <span id="p3" class="discount">Отстъпка: <strong>{{ $item->getPromoPercent() }}%</strong><br>Спестявате: <strong>{{ $item->getPromoDifference() }} лв.</strong></span>
                    @else
                        <meta itemprop="price" content="{{ number_format($item->price, 2) }}" />
                        <span id="p1" class="actual">{{ number_format($item->price, 2) }} лв.</span>
                    @endif
                    <div class="clear"></div>
                </div>
                @if($item->brand)
                <div class="brand">
                    <img width="170px" height="95px" alt="{{ $item->name }} - {{ $altCount }}" title="{{ $item->name }} - {{ $altCount }} - MaxAuto24.com" class="lazy" src="{{ asset('Images/Brands/'.$item->brand->image) }}" style="">
                    @php $altCount++ @endphp
                    <p><strong>{{ $item->brand->name }}</strong>{{ $item->brand->getTextCutted() }}<a href="{{ route('manufacturers.show', $item->brand->url) }}">виж<em></em></a></p>
                    <div class="clear"></div>
                </div>
                @endif
                @if($item->text)
                <div class="description">{!! $item->text !!}</div>
                @endif
                @if($itemColors->count())
                    <div class="color">
                        <input type="hidden" id="color" rel="0" v-model="color">
                        <strong id="cresult">Цвят: </strong><span id="setcolor"></span><br>
                        @foreach($itemColors as $color)
                            <meta itemprop="color" content="{{ $color->name }}">
                            <a dir="{{ $color->id }}" @click="setColor({{ $color->id }})" rel="{{ $color->name }}" rev="{{ $color->price }}" style="background-color:{{ $color->value }};"></a>
                        @endforeach
                        <div class="clear"></div>
                    </div>
                @endif
                @if($itemTypes->count())
                    @foreach($itemTypes as $itemType)
                        @php
                            $setid = substr(md5($itemType->value), 0, 5);
                        @endphp
                    <div class="type">
                        <input type="hidden" data-id="#{{ $setid }}" data-name="{{ $itemType->value }}" class="types" :value="types[{{ $loop->index }}]">
                        <strong id="name{{ $setid }}">{{ $itemType->value }}:</strong>
                        <div class="slct">
                            <select id="{{ $setid }}" v-model="types[{{ $loop->index }}]">
                                @foreach($itemType->getSubTypes($item->id, false) as $subType)
                                <option value="{{ $subType->id }}" rel="0">{{ $subType->name }}{{ $subType->price > 0 ? ' (+'.$subType->price.'лв.)' : '' }}</option>
                                @endforeach
                            </select>
                            <span class="label">Моля посочете вариация</span>
                        </div>
                    </div>
                    @endforeach
                @endif
                <span id="result" :class="{error: errorTypes}">
                    <template v-if="errorTypes">
                        <img src="{{ asset('images/error.png') }}" width="18px" height="16px" alt="Грешка: ">
                        Моля, отстранете възникналите грешки!
                    </template>
                </span>
                <div class="action">
                    @if($item->quantity > 0)
                    <a id="call" dir="{{ $item->id }}" data-name="{{ $item->name }}" class="btn">Бърза поръчка</a>
                    <div class="input-cont">
                        <a class="btn btn-minus" @click="quantity--">
                        <span>&#8722;</span>
                        </a>
                        <input class="form-control quantity" id="product-qty" min="0" v-model="quantity" name="quantity" type="text">
                        <a class="btn btn-plus" @click="quantity++">
                        <span>&#43;</span>
                    </a>
                    </div>
                    <a id="buy" dir="{{ $item->id }}" data-name="{{ $item->name }}" class="button" @click="addToCart('{{ route('cart.add', $item->url) }}')">Закупи</a>
                    @else
                        <a dir="{{ $item->id }}" data-name="{{ $item->name }}" class="btn" disabled>Бърза поръчка</a>
                        <div class="input-cont">
                            <a class="btn btn-minus" @click="quantity--">
                            <span>&#8722;</span>
                            </a>
                            <input class="form-control quantity" id="product-qty" min="0" v-model="quantity" name="quantity" type="text">
                            <a class="btn btn-plus" @click="quantity++">
                            <span>&#43;</span>
                            </a>
                        </div>
                        <a dir="{{ $item->id }}" data-name="{{ $item->name }}" class="button" disabled>Закупи</a>
                    @endif
                    <div class="clear"></div>
                </div>
                <div id="tellform" class="tellpopup">
                    <div>
                        <div class="title">Осведоми ме</div>
                        <input type="text" id="tellname" placeholder="Вашето име">
                        <input type="text" id="tellmail" placeholder="E-mail">
                        <hr>
                        <strong>Общи условия: </strong><br>
                        <div class="checkbox">
                            <input type="checkbox" id="tellaccept" name="check">
                            <label id="checkbox" for="tellaccept"></label>
                        </div>
                        <label for="tellaccept" class="txt">Приемам общите условия и разрешавам обработката на личните ми данни, съдържащи се в тази форма само за вътрешно ползване.<br>Съгласявам се със законовите норми съгласно ЗЗП и GDPR.</label>
                        <div class="clear"></div>
                        <small id="tellresult"></small>
                        <a id="tellsend" rel="{{ $item->id }}" class="btn">Изпрати</a>
                    </div>
                </div>
                @if(Auth::check())
                    @if(Auth::user()->favoriteItems->contains($item))
                        <a rev="{{ $item->id }}" class="like yes"><em></em>Продуктът е харесан</a>
                    @else
                        <a rev="{{ $item->id }}" class="like no"><em></em>Харесай продукта</a>
                    @endif
                @else
                    @if(session()->has('likes') && array_key_exists($item->id, session('likes')))
                        <a rev="{{ $item->id }}" class="like yes"><em></em>Продуктът е харесан</a>
                    @else
                        <a rev="{{ $item->id }}" class="like no"><em></em>Харесай продукта</a>
                    @endif
                @endif
                <a href="javascript:;" class="share" data-fancybox="share" data-src="#share">
                    <em></em>Сподели продукта
                </a>
                <div id="share" class="shere">
                    <span data-link="https://www.facebook.com/sharer.php?u={{ rawurlencode(url()->current()) }}&t={{ rawurlencode($item->name) }}" target="_blank" class="social-link facebook">
                        <p></p>Facebook
                    </span>
                    <span data-link="https://twitter.com/share?url={{ rawurlencode(url()->current()) }}&via={{ rawurlencode($item->name) }}" target="_blank" class="social-link twitter">
                        <p></p>Twitter
                    </span>
                    <span data-link="https://pinterest.com/pin/create/button/?url={{ rawurlencode(url()->current()) }}&media={{ rawurlencode($item->getImagePath()) }}&description={{ rawurlencode($item->name) }}" target="_blank" class="social-link pinterest">
                        <p></p>Pinterest
                    </span>
                    <span data-link="https://www.linkedin.com/shareArticle?mini=true&url={{ rawurlencode(url()->current()) }}&title={{ rawurlencode($item->name) }}" target="_blank" class="social-link linkedin">
                        <p></p>LinkedIn
                    </span>
                </div>
                <div class="clear"></div>
                @if($tbi)
                    <br>

                    @include('partials.tbi')
                @endif
                <div class="support">
                    <img width="65px" height="65px" alt="{{ $item->name }} - {{ $altCount }}" title="{{ $item->name }} - {{ $altCount }} - MaxAuto24.com" class="lazy" src="{{ asset('Images/Support/'.mt_rand(1, 5).'.jpg') }}" style="">
                    @php $altCount++ @endphp
                    <strong>Имате въпроси?</strong>Попитайте специалистите ни:<br>
					<br><br><br>
                    <a href="tel:0895536988" class="telephone">0895 536 988</a>
					<br>
					<a href="tel:0887092850" class="telephone">0887 092 850</a>
                    <p></p>или<p></p>
                    <a href="//www.facebook.com/MaxAuto24/" target="_blank" class="facebook">Facebook</a>
                    <a href="javascript:FB.CustomerChat.showDialog();" target="_blank" class="massenger">Massenger</a>
                </div>
            </div>
            @endif

            <div class="cleall"></div>
            <div id="details" class="lside full">
                <div class="tabs">
                    <a href="#tab1" id="tabtn1" class="select">Описание</a>
                    @if($item->compatibles->count())
                    <a href="#tab2" id="tabtn2">Съвместимост</a>
                    @endif
                    <a href="#tab4" id="tabtn4">Въпроси за продукта</a>
                    <a href="#tab5" id="tabtn5">Отзиви {{ $item->reviews->count() ? '('.$item->reviews->count().')' : '' }}</a>
                    <div class="clear"></div>
                </div>
                <div id="tab1" data-id="1" class="content witout" style="display: block;">
                    @if(Auth::check() && Auth::user()->isB2b() && $item->description_b2b)
                        {!! $item->description_b2b !!}
                    @else
                        {!! $item->description !!}
                    @endif
                </div>
               <div id="tab2" data-id="2" class="content">
                    @if($compatibles->count())
                       <table width="100%" border="0px" cellpadding="0px" cellspacing="0px">
                        @foreach($compatibles as $brandName => $compatible)
                           <tr>
                               <th colspan="2">{{ $brandName }}</th>
                           </tr>
                               @foreach($compatible as $model => $comp)
                               <tr>
                                    <td>
                                        <a href="{{ $comp['link'] }}">{{ $model }}</a>
                                    </td>
                                    <td>{{ $comp['years'] }}</td
                               </tr>
                               @endforeach
                           @endforeach
                    </table>
                   @endif
               </div>
                <div id="tab4" data-id="4" class="content">
                    <form action="{{ route('items.send-question', $item->id) }}" id="itemsend-form" method="POST">
                        @csrf
                        <input type="text" name="name" value="{{ old('name') }}" id="name" placeholder="Вашето име" required>
                        <input type="email" name="emailFrom" value="{{ old('emailFrom') }}" id="emailFrom" placeholder="Вашият e-mail адрес" required>
                        <input type="tel" name="phone" value="{{ old('phone') }}" id="phone" placeholder="Телефон за връзка" required>
                        <textarea id="text" name="text" placeholder="Моля посочете вариация">{{ old('text') }}</textarea>
                        <hr>
                        <strong>Общи условия: </strong><br>
                        <div class="checkbox"><input type="checkbox" id="accept" name="check"><label id="checkbox" for="accept"></label></div>
                        <label for="accept" class="txt">Приемам общите условия и разрешавам обработката на личните ми данни, съдържащи се в тази форма само за вътрешно ползване.<br>Съгласявам се със законовите норми съгласно ЗЗП и GDPR.</label>
                        <div class="clear"></div>
                        <hr>
                        <strong id="scode">Код за сигурност: </strong>
                        <div class="g-recaptcha" data-sitekey="{{ config('website.captcha_key') }}"></div>
{{--                        <div class="g-recaptcha" data-sitekey="6LcLVgQcAAAAAN6U05tD_0ILSpD0ivjfrcTRNQYL"></div>--}}
                        <div class="cleall"></div><br><br>
                        <small id="itemresult"></small>
                        <a id="itemsend" rel="{{ $item->id }}" class="button">Изпрати</a>
                    </form>
                </div>
                <div id="tab5" data-id="5" class="content">
{{--                    @auth--}}
                        <div class="add">
                            <form action="{{ route('reviews.store', $item->url) }}" method="POST" id="review-form">
                                @csrf
                                <input type="hidden" name="vote" id="reating" value="0">
                                <strong>Имаш продукта или си го използвал?</strong><br /> Избери звезда за да оцениш продукта: &nbsp;
                                 <em id="s1" dir="1" title="лошо" style="transform: scale(1.5);" class="{{ $userReview && $userReview->vote >= 1 ? 'full' : 'null' }}"></em>&nbsp;
                                 <em id="s2" dir="2" title="приемливо" style="transform: scale(1.5);" class="{{ $userReview && $userReview->vote >= 2 ? 'full' : 'null' }}"></em>&nbsp;
                                 <em id="s3" dir="3" title="добро" style="transform: scale(1.5);" class="{{ $userReview && $userReview->vote >= 3 ? 'full' : 'null' }}"></em>&nbsp;
                                 <em id="s4" dir="4" title="много добро" style="transform: scale(1.5);" class="{{ $userReview && $userReview->vote >= 4 ? 'full' : 'null' }}"></em>&nbsp;
                                 <em id="s5" dir="5" title="отлично" style="transform: scale(1.5);" class="{{ $userReview && $userReview->vote >= 5 ? 'full' : 'null' }}"></em>&nbsp;
                                <p id="startxt">Оцени продукта</p>
                                <div class="clear"></div><br />
                                @guest
                                    <input type="text" placeholder="Име" name="username">
                                @endguest
                                <textarea name="text" placeholder="Вашето мнение" id="review">{{ $userReview ? $userReview->text : '' }}</textarea>
                                <small id="reviewresult"></small>
                                <a id="reviewsend" rel="{{ $item->id }}" onclick="event.preventDefault(); document.getElementById('review-form').submit();" class="button">Изпрати</a>
                            </form>
                        </div>
{{--                    @endauth--}}
                    @foreach($item->reviews as $review)
                        <div class="review">
                            @if($review->userRelation)
                            <div class="h6">{{ $review->userRelation->getFullName() }}</div> добавено на: <strong>{{ convert(strftime("%d %B %Y г. в %H:%M ч.", $review->date)) }}</strong>
                            @elseif($review->username)
                                <div class="h6">{{ $review->username }}</div> добавено на: <strong>{{ convert(strftime("%d %B %Y г. в %H:%M ч.", $review->date)) }}</strong>
                            @else
                                <div class="h6">(Изтрит потребител)</div> добавено на: <strong>{{ convert(strftime("%d %B %Y г. в %H:%M ч.", $review->date)) }}</strong>
                            @endif
                            <span>
                                {!! $review->getRatingHtml() !!}
                            </span>
                            <div class="cleall"></div>
                            {{ $review->text }}
                        </div>
                    @endforeach
                </div>
            </div>
            <div class="cleall"></div>
            <div class="help">
                <article class="one">
                    <p></p><span><strong>Сигурна и бърза доставка</strong>От 24 до 48 часа с куриерска фирма Еконт</span>
                </article>
                <article class="two">
                    <p></p><span><strong>Индивидуална консултация</strong>обадинисе за допълнителна информация</span>
                </article>
                <article class="three">
                    <p></p><span><strong>Качествени продукти</strong>Гарантирано качество и изпълнение</span>
                </article>
                <div class="cleall"></div>
            </div>
            <article>
                <div class="h3">
                    <p></p>Най-продавани продукти<span>
                        <div id="nprev" class="prevs"><a class="bx-prev" href="javascript:;"></a></div> / <div id="nnext" class="nexts"><a class="bx-next" href="javascript:;"></a></div>
                    </span>
                </div>
                <div class="bx-wrapper" style="max-width: 632px;">
                    <div class="bx-viewport" aria-live="polite" style="width: 100%; overflow: hidden; position: relative; height: auto;">
                        <ul class="new" style="width: 6215%; position: relative; transition-duration: 0s; transform: translate3d(-632px, 0px, 0px);">
                            @foreach($bestSellers as $bestSeller)
                            <li style="float: left; list-style: none; position: relative; width: 300px; max-width: 316px" aria-hidden="true">
                                @component('components.item', ['alt' => $item->name . ' - ' . $altCount, 'listType' => 1, 'item' => $bestSeller])@endcomponent
                            </li>
                            @php $altCount++ @endphp
                            @endforeach
                        </ul>
                    </div>
                    <div class="bx-controls"></div>
                </div>
            </article>
            <div class="cleall"></div>
        </span>
    </section>
</main>

@endsection

@push('scripts')
    <script src="https://www.google.com/recaptcha/api.js"></script>
    <script src="{{ asset('js/sliders.js') }}"></script>
    <script>
        $(document).ready(function () {

        /*$(".btn-minus").click(function(){
                var currentVal = $("#product-qty").val()
                if(currentVal > 0) {
                    $("#product-qty").val(parseFloat(currentVal) - 1);
                }
            });

            $(".btn-plus").click(function(){
                var currentVal =  $("#product-qty").val()
                    $("#product-qty").val( parseFloat(currentVal) + 1);
            });*/

            $('.toggle-btn').on('click', function () {
                $('#p1').toggleClass('d-none')
                $('#p3').toggleClass('d-none')
                $('.line-t').toggleClass('d-none')
            })

            $.ajaxSetup({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                }
            });

            $('#itemsend').on('click', function (e) {
                e.preventDefault();

                let url = $('#itemsend-form').attr('action');
                let valid = validateProductQuestionForm();

                if(valid) {
                    $.ajax({
                        url: `${url}`,
                        type: 'POST',
                        data: $('#itemsend-form').serialize(),
                        success: function (data) {
                            addSuccessMessage();
                            $("#itemsend-form").trigger('reset');
                        },
                        error: function (error) {
                            addErrorMessage();
                        }
                    });
                } else {
                    addErrorMessage();
                }
            });


            function addSuccessMessage() {
                let icon = $('<img width="18px" height="16px" alt="Успех: ">');
                let src = "{{asset('images/icons/success.png')}}";
                icon.attr('src', src);

                $('#itemresult').removeClass('error').addClass('success').text(' Запитването е успешно изпратено!').prepend(icon);
            }

            function addErrorMessage() {
                let icon = $('<img width="18px" height="16px" alt="Грешка: ">');
                let src = "{{asset('images/icons/error.png')}}";
                icon.attr('src', src);

                $('#itemresult').removeClass('success').addClass('error').text(' Моля коригирайте възникналите грешки!').prepend(icon);
            }

            function validateProductQuestionForm() {
                let errors = 0;
                let emailRegex = /\S+@\S+\.\S+/;

                let fields = {
                    itemId: $("#itemsend").attr("rel"),
                    nameElement: $("#name"),
                    mailFromElement: $("#emailFrom"),

                    phoneElement: $("#phone"),
                    textElement: $("#text"),
                    acceptElement: $("#accept"),
                };


                if(grecaptcha.getResponse() == '') {
                    $('#scode').addClass('error');
                    errors++;
                }else {
                    $('#scode').removeClass('error');
                }

                for(let key in fields) {
                    if(key !== 'itemId' && key !== 'acceptElement' && fields[key].val() !== undefined && fields[key].val() !== '') {
                        fields[key].removeClass("error");
                        if(key === 'mailFromElement' && !emailRegex.test(fields[key].val())) {
                            fields[key].addClass("error");
                        }
                    } else if (key !== 'itemId' && key !== 'acceptElement') {
                        fields[key].addClass("error");
                        errors++;
                    }
                }

                if($("#accept").is(":checked")) {
                    fields['acceptElement'].parent(".checkbox").removeClass("error");
                }else {
                    fields['acceptElement'].parent(".checkbox").addClass("error");
                    errors++;
                }

                return errors <= 0;
            }
        });
    </script>
@endpush
