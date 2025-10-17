@extends('layouts.master')

@section('title', $seo['title'])
@section('description', $seo['description'])

@if ($seo['keywords'])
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
    <link rel="stylesheet" href="{{ asset('css/product.css?v=3.5.3') }}">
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
            <div class="breadcrumbs">
                <span class="count">
                    <ul>
                        <li> 
                            <a href="{{ route('home') }}">Начало</a>
                            <p></p>
                        </li>
                        @if($item->categories)
                            @php
                                $breadcrumb_category = $item->categories()->first();
                            @endphp
                            @if($breadcrumb_category)
                            <li>
                                <a href="{{ route('categories.show', $breadcrumb_category->url) }}">{{$breadcrumb_category->name}}</a>
                                <p></p>
                            </li>
                            @else
                                <li>
                                    <a href="{{ route('items.index') }}">Продукти</a>
                                <p></p>
                            </li>
                            @endif
                        @else
                            <li>
                                <a href="{{ route('items.index') }}">Продукти</a>
                                <p></p>
                            </li>
                        @endif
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
                @if (session('success'))
                    <div class="alert alert-success" role="alert">
                        {{ session('success') }}
                    </div>
                @endif
                <div class="lside {{ $item->is_in_black_friday ? 'black-friday-offer' : '' }}">
                    <div class="box {{$item->hasFreeDelivery() ? 'free-shipping' : ''}}">
                        <div class="label">
                            {!! $item->getLabelsHtml() !!}
                        </div>
                        <div class="bx-wrapper" style="max-width: 100%;">
                            <div class="bx-viewport" aria-live="polite"
                                style="width: 100%; overflow: hidden; position: relative; height: auto;">
                                <ul id="images"
                                    style="width: 4215%; position: relative; transition-duration: 0s; transform: translate3d(0px, 0px, 0px);">
                                    {{-- @if (isB2b() && $item->mediaB2b->count() > 0)
                                        @foreach ($item->mediaB2b->sortBy('sort') as $image)
                                            <li style="float: left; list-style: none; position: relative; width: 597px;"
                                                aria-hidden="false">
                                                <img width="700px" height="700px"
                                                    alt="{{ $item->name }} - {{ $altCount }}"
                                                    title="{{ $item->name }} - {{ $altCount }} - MaxAuto24.com"
                                                    itemprop="image" class="lazy"
                                                    src="{{ $image->getImagePath('Big')}}" style="">
                                            </li>
                                            @php $altCount++ @endphp
                                        @endforeach
                                    @else --}}
                                        @foreach ($item->media->sortBy('sort') as $image)
                                            <li style="float: left; list-style: none; position: relative; width: 597px;"
                                                aria-hidden="false">
                                                <img width="700px" height="700px" alt="{{ $image->alt }}"
                                                    title="{{ $image->alt }} - MaxAuto24.com" itemprop="image"
                                                    class="lazy" src="{{ $image->getImagePath('Big') }}"
                                                    style="">
                                            </li>
                                            @php $altCount++ @endphp
                                        @endforeach
                                    {{-- @endif --}}
                                </ul>
                            </div>
                            <div class="bx-controls"></div>
                        </div>
                    </div>
                    <div id="thumbs" class="thumbs">
                        <span id="theight">
                            {{-- @if (isB2b() && $item->mediaB2b->count() > 0)
                                @foreach ($item->mediaB2b->sortBy('sort') as $image)
                                    <a data-slide-index="{{ $loop->index }}" href="" class="active">
                                        <p></p>
                                        <img width="120px" height="120px" alt="{{ $image->alt }}"
                                            title="{{ $image->alt }} - MaxAuto24.com" class="lazy"
                                            src="{{ $image->getImagePath('Small') }}" style="">
                                    </a>
                                    @php $altCount++ @endphp
                                @endforeach
                            @else --}}
                                @foreach ($item->media->sortBy('sort') as $image)
                                    <a data-slide-index="{{ $loop->index }}" href="" class="active">
                                        <p></p>
                                        <img width="120px" height="120px" alt="{{ $image->alt }}"
                                            title="{{ $image->alt }} - MaxAuto24.com" class="lazy"
                                            src="{{ $image->getImagePath('Small') }}" style="">
                                    </a>
                                    @php $altCount++ @endphp
                                @endforeach
                            {{-- @endif --}}
                        </span>
                        <a class="all" style="display: none;">
                            <p></p>
                        </a>
                    </div>
                    <div class="cleall"></div>
                </div>

                @if (isB2b())
                    @include('partials.products.b2b-controls')
                @else
                    @include('partials.products.controls')
                @endif

                <div class="cleall"></div>
                <div id="details" class="lside full">
                    <div class="tabs" data-option="disable-autoactive">
                        <a href="#tab1" id="tabtn1" @if(! old('send-question')) class="select" @endif>Описание</a>
                        @if ($item->compatibles->count())
                            <a href="#tab2" id="tabtn2">Съвместимост</a>
                        @endif
                        <a href="#tab4" id="tabtn4" @if(old('send-question')) class="select" @endif>Въпроси за продукта</a>
                        <a href="#tab5" id="tabtn5">Отзиви
                            {{ $item->reviews->count() ? '(' . $item->reviews->count() . ')' : '' }}</a>
                        <div class="clear"></div>
                    </div>
                    <div id="tab1" data-id="1" class="content witout" data-option="disable-autoactive" @if(! old('send-question')) style="display: block;" @endif>
                        @if (isB2b() && $item->description_b2b)
                            {!! $item->description_b2b !!}
                        @else
                            {!! $item->description !!}
                        @endif
                    </div>
                    <div id="tab2" data-id="2" class="content" data-option="disable-autoactive">
                        @if ($compatibles->count())
                            <table width="100%" border="0px" cellpadding="0px" cellspacing="0px">
                                @foreach ($compatibles as $brandName => $compatible)
                                    <tr>
                                        <th colspan="2">{{ $brandName }}</th>
                                    </tr>
                                    @foreach ($compatible as $model => $comp)
                                        <tr>
                                            <td>
                                                <a href="{{ $comp['link'] }}">{{ $model }}</a>
                                            </td>
                                            <td>{{ $comp['years'] }}</td </tr>
                                    @endforeach
                                @endforeach
                            </table>
                        @endif
                    </div>
                    <div id="tab4" data-id="4" class="content" data-option="disable-autoactive" @if(old('send-question')) style="display: block;" @endif>
                        <form action="{{ route('items.send-question', $item->id) }}" id="itemsend-form" method="POST">
                            @csrf
                            <input type="hidden" name="send-question" value="1">

                            @if($errors->any())
                                <div class="alert alert-danger">
                                    <ul>
                                        @foreach ($errors->all() as $error)
                                            <li>{{ $error }}</li>
                                        @endforeach
                                    </ul>
                                </div>
                            @endif

                            <input type="text" name="name" value="{{ old('name') }}" id="name" placeholder="Вашето име" required>
                            <input type="email" name="emailFrom" value="{{ old('emailFrom') }}" id="emailFrom" placeholder="Вашият e-mail адрес" required>
                            <input type="tel" name="phone" value="{{ old('phone') }}" id="phone" placeholder="Телефон за връзка" required>
                            <textarea id="text" name="text" placeholder="Моля посочете вариация">{{ old('text') }}</textarea>
                            <hr>
                            <strong>Общи условия: </strong><br>
                            <div class="checkbox">
                                <input type="checkbox" id="accept" name="check">
                                <label id="checkbox" for="accept"></label>
                            </div>
                            <label for="accept" class="txt">Приемам общите условия и разрешавам обработката на
                                личните ми данни, съдържащи се в тази форма само за вътрешно ползване.<br>Съгласявам се със
                                законовите норми съгласно ЗЗП и GDPR.</label>
                            <div class="clear"></div>
                            <hr>
                            <a id="itemsend" rel="{{ $item->id }}" class="button">Изпрати</a>

                            @if (Session::has('success'))
                                <span id="result" class="success">
                                    <img data-src="{{ asset('images/success.png') }}"
                                         width="18px"
                                         height="16px"
                                         alt="За връзка с MaxAuto24 - 1"
                                         title="За връзка с MaxAuto24 - 1 - MaxAuto24.com" class="lazy" />
                                    Запитването е успешно изпратено!
                                </span>
                            @endif
                        </form>
                    </div>
                    <div id="tab5" data-id="5" data-option="disable-autoactive" class="content">
                        @auth
                            <div class="add">
                                <form action="{{ route('reviews.store', $item->url) }}" method="POST" id="review-form">
                                    @csrf
                                    <input type="hidden" name="vote" id="reating" value="0">
                                    <strong>Имаш продукта или си го използвал?</strong><br /> Избери звезда за да оцениш
                                    продукта: &nbsp;
                                    <em id="s1" dir="1" title="лошо" style="transform: scale(1.5);"
                                        class="{{ $userReview && $userReview->vote >= 1 ? 'full' : 'null' }}"></em>&nbsp;
                                    <em id="s2" dir="2" title="приемливо" style="transform: scale(1.5);"
                                        class="{{ $userReview && $userReview->vote >= 2 ? 'full' : 'null' }}"></em>&nbsp;
                                    <em id="s3" dir="3" title="добро" style="transform: scale(1.5);"
                                        class="{{ $userReview && $userReview->vote >= 3 ? 'full' : 'null' }}"></em>&nbsp;
                                    <em id="s4" dir="4" title="много добро" style="transform: scale(1.5);"
                                        class="{{ $userReview && $userReview->vote >= 4 ? 'full' : 'null' }}"></em>&nbsp;
                                    <em id="s5" dir="5" title="отлично" style="transform: scale(1.5);"
                                        class="{{ $userReview && $userReview->vote >= 5 ? 'full' : 'null' }}"></em>&nbsp;
                                    <p id="startxt">Оцени продукта</p>
                                    <div class="clear"></div><br />
                                    @guest
                                        <input type="text" placeholder="Име" name="username">
                                    @endguest
                                    <textarea name="text" placeholder="Вашето мнение" id="review">{{ $userReview ? $userReview->text : '' }}</textarea>
                                    <small id="reviewresult"></small>
                                    <a id="reviewsend" rel="{{ $item->id }}"
                                        onclick="event.preventDefault(); document.getElementById('review-form').submit();"
                                        class="button">Изпрати</a>
                                </form>
                            </div>
                        @endauth
                        @foreach ($item->reviews as $review)
                            <div class="review">
                                @if ($review->userRelation)
                                    <div class="h6">{{ $review->userRelation->getFullName() }}</div> добавено на:
                                    <strong>{{ convert(strftime('%d %B %Y г. в %H:%M ч.', $review->date)) }}</strong>
                                @elseif($review->username)
                                    <div class="h6">{{ $review->username }}</div> добавено на:
                                    <strong>{{ convert(strftime('%d %B %Y г. в %H:%M ч.', $review->date)) }}</strong>
                                @else
                                    <div class="h6">(Изтрит потребител)</div> добавено на:
                                    <strong>{{ convert(strftime('%d %B %Y г. в %H:%M ч.', $review->date)) }}</strong>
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
                    <div class="col-md-2">
                        <p></p>
                        </div>
                        <div class="col-md-10">
                            <span><strong>Сигурна и бърза доставка</strong>От 24 до 48 часа с куриерска фирма
                            Еконт и Спиди</span>
                        </div>
                    </article>
                    <article class="two">
                        <div class="row">
                            <div class="col-md-1">
                            <p></p>
                            </div>
                            <div class="col-md-10">
                                <span><strong>Индивидуална консултация</strong>обади ни се за допълнителна информация</span>
                            </div>
                        </div>
                    </article>
                    <article class="three">
                    <div class="col-md-1">
                        <p></p>
                        </div>
                        <div class="col-md-10">
                            <span><strong>Качествени продукти</strong>Гарантирано качество и изпълнение</span>
                        </div>
                    </article>
                    <div class="cleall"></div>
                </div>
                <article style="width: 100%;">
                    <div class="h3">
                        <p></p>Най-продавани продукти<span>
                            <div id="nprev" class="prevs"><a class="bx-prev" href="javascript:;"></a></div> / <div
                                id="nnext" class="nexts"><a class="bx-next" href="javascript:;"></a></div>
                        </span>
                    </div>
                    <div class="bx-wrapper">
                        <div class="bx-viewport" aria-live="polite"
                            style="width: 100%; overflow: hidden; position: relative; height: auto;">
                            <ul class="new"
                                style="width: 6215%; position: relative; transition-duration: 0s; transform: translate3d(-632px, 0px, 0px); display: flex; gap: 20px">
                                @foreach ($bestSellers as $bestSeller)
                                    <li style="width: 300px; max-width: 316px" aria-hidden="true">
                                        @component('components.item', ['alt' => $item->name . ' - ' . $altCount, 'listType' => 1, 'item' => $bestSeller])
                                        @endcomponent
                                    </li>
                                    @php $altCount++ @endphp
                                @endforeach
                            </ul>
                        </div>

                        <div class="bx-controls"></div>
                    </div>
                </article>
                @if (isB2b() && $item->getSimilarProducts()->count())
                <article style="width: 100%;">
                    <div class="h3">
                        <p></p>Подобни продукти<span>
                            <div id="sprev" class="prevs"><a class="bx-prev" href="javascript:;"></a></div> / <div
                                id="snext" class="nexts"><a class="bx-next" href="javascript:;"></a></div>
                        </span>
                    </div>
                    <div class="bx-wrapper">
                        <div class="bx-viewport" aria-live="polite"
                            style="width: 100%; overflow: hidden; position: relative; height: auto;">
                            <ul class="similar-products"
                                style="width: 6215%; position: relative; transition-duration: 0s; transform: translate3d(-632px, 0px, 0px); display: flex; gap: 20px">
                                @foreach ($item->getSimilarProducts() as $bestSeller)
                                    <li style="width: 300px; max-width: 316px" aria-hidden="true">
                                        @component('components.item', ['alt' => $item->name . ' - ' . $altCount, 'listType' => 1, 'item' => $bestSeller])
                                        @endcomponent
                                    </li>
                                    @php $altCount++ @endphp
                                @endforeach
                            </ul>
                        </div>

                        <div class="bx-controls"></div>
                    </div>
                </article>
                @endif
                @if ($relatedItems->count() > 0)
                    <article style="width: 100%;">
                        <div class="h3">
                            <p></p>Свързани продукти<span>
                                <div id="nprev" class="prevs"><a class="bx-prev" href="javascript:;"></a></div> /
                                <div id="nnext" class="nexts"><a class="bx-next" href="javascript:;"></a></div>
                            </span>
                        </div>
                        <div class="bx-wrapper">
                            <div class="bx-viewport" aria-live="polite"
                                style="width: 100%; overflow: hidden; position: relative; height: auto;">
                                <ul class="new"
                                    style="width: 6215%; position: relative; transition-duration: 0s; transform: translate3d(-632px, 0px, 0px); display: flex; gap: 20px">
                                    @foreach ($relatedItems as $relatedItem)
                                        <li style="width: 300px; max-width: 316px" aria-hidden="true">
                                            @component('components.item', ['alt' => $item->name . ' - ' . $altCount, 'listType' => 1, 'item' => $relatedItem])
                                            @endcomponent
                                        </li>
                                        @php $altCount++ @endphp
                                    @endforeach
                                </ul>
                            </div>

                            <div class="bx-controls"></div>
                        </div>
                    </article>
                @endif
                <div class="cleall"></div>
            </span>
        </section>
    </main>

@endsection

@push('scripts')
    <script src="https://www.google.com/recaptcha/api.js?render={{ config('recaptcha.site_key') }}"></script>
    <script src="{{ asset('js/sliders.js') }}"></script>
    {{-- <script src="{{ asset('js/tbi-calculator.js') }}"></script> --}}

    <script>
        $(document).ready(function() {
            document.getElementById('itemsend').addEventListener('click', (e) => {
                e.preventDefault(); // This should prevent submit

                // Adds the captcha response to the form
                if (typeof grecaptcha !== 'undefined' && grecaptcha) {
                    grecaptcha.ready(function() {
                        grecaptcha.execute('{{ config('recaptcha.site_key') }}', {action: 'submit'}).then(function(token) {
                            document.getElementById('itemsend-form').insertAdjacentHTML('beforeend', '<input type="hidden" name="recaptcha" value="' + token + '">');
                            document.getElementById('itemsend-form').submit()
                        });
                    });
                } else {
                    document.getElementById('itemsend-form').submit()
                }
            })
        })

        $(document).ready(function() {
            // search for heights list item element
            let heightArray = [];
            // Loop trough each
            $('section.page article ul.new li a.item').each(function() {
                // place item height in an array
                heightArray.push($(this).height());
            });
            // Return the heighst value
            const maxHeight = heightArray.sort((a, b) => a - b)[heightArray.length - 1];
            $('section.page article ul.new li a.item').css('height', maxHeight);
            $('.toggle-btn').on('click', function() {
                $('#p1').toggleClass('d-none')
                $('#p2').toggleClass('text--bold-lg').toggleClass('text--line')
                $('#p3').toggleClass('d-none')
            })
        });
    </script>
    <script type="text/javascript">
        $(document).ready(function() {
            $("#fast_order_form").submit(function(eventObj) {
                let options = []

                if ($("#color").length > 0) {
                    options.push($("#color").val())
                }

                $('input.types').each(function() {
                    options.push($(this).val())
                })

                $('#fast_order_form input[name=options]').val(JSON.stringify(options))

                $('#fast_order_form input[type=submit]').prop('disabled', true)

                // return true;
            });
        })
    </script>
    <script type="text/javascript">
        // SIMILAR PRODUCTS SLIDER LOGIC
        $(document).ready(function() {
            if ($("ul.similar-products").length > 0) {
                var c = $("ul.similar-products").parent().width() / 4;
                $("ul.similar-products").bxSlider({
                    pager: !1,
                    controls: !0,
                    minSlides: 1,
                    maxSlides: 4,
                    moveSlides: 1,
                    touchEnabled: !0,
                    moveSlides: c < 250 ? 1 : 2,
                    slideWidth: c,
                    prevSelector: "#sprev",
                    nextSelector: "#snext",
                    prevText: "\u2039",
                    nextText: "\u203a",
                    onSlideBefore: function(a) {
                        var d = a.find(".lazy");
                        d.attr("src", d.attr("data-src"))
                    }
                })
            }
        })
    </script>
    @if(session('fast_order'))
    {{--  Datalayer --}}
    <script>
        window.dataLayer = window.dataLayer || [];
            window.dataLayer.push({
                'event': 'formSubmission',
                'formType': 'fastOrder',
                'productUrl': "{{ route('items.show', session('fast_order')->itemRelation) }}",
                'productName': "{{ session('fast_order')->itemRelation->name }}",
                'productPrice': "{{ number_format(session('fast_order')->getPrice(), 2) }}",
                'finalPrice': "{{session('fast_order')->getFinalPrice()}}",
                'quantity': "{{session('fast_order')->quantity}}"
            })
    </script>
@endif
@endpush
