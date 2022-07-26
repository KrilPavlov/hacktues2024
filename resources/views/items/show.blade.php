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
                    <li>
                        <a href="{{ route('products') }}">Продукти</a>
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
                                @foreach($item->media->sortBy('sort') as $image)
                                <li style="float: left; list-style: none; position: relative; width: 597px;" aria-hidden="false">
                                    <img width="700px" height="700px" alt="{{ $item->name }} - {{ $altCount }}" title="{{ $item->name }} - {{ $altCount }} - MaxAuto24.com" itemprop="image" class="lazy" src="{{ asset('Images/Items/Big/'.$image->image) }}" style="">
                                </li>
                                @php $altCount++ @endphp
                                @endforeach
                            </ul>
                        </div>
                        <div class="bx-controls"></div>
                    </div>
                </div>
                <div id="thumbs" class="thumbs">
                    <span id="theight">
                        @foreach($item->media->sortBy('sort') as $image)
                        <a data-slide-index="{{ $loop->index }}" href="" class="active">
                            <p></p>
                            <img width="120px" height="120px" alt="{{ $item->name }} - {{ $altCount }}" title="{{ $item->name }} - {{ $altCount }} - MaxAuto24.com" class="lazy" src="{{ asset('Images/Items/Small/'.$image->image) }}" style="">
                        </a>
                        @php $altCount++ @endphp
                        @endforeach
                    </span>
                    <a class="all" style="display: none;">
                        <p></p>
                    </a>
                </div>
                <div class="cleall"></div>
            </div>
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
                    <span id="p2" class="old">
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
<!--                        <meta itemprop="color" content="Сив"><a dir="768" rel="Сив" rev="0" style="background-color:#858285;"></a>
                        <meta itemprop="color" content="Син"><a dir="769" rel="Син" rev="0" style="background-color:#2f00ff;"></a>
                        <meta itemprop="color" content="Черен"><a dir="2131" rel="Черен" rev="0" style="background-color:#000000;"></a>
                        <meta itemprop="color" content="Червен"><a dir="2132" rel="Червен" rev="0" style="background-color:#ff0000;"></a>-->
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
                    <a id="buy" dir="{{ $item->id }}" data-name="{{ $item->name }}" class="button" @click="addToCart('{{ route('cart.add', $item->url) }}')">Закупи</a>
                    @else
                        <a dir="{{ $item->id }}" data-name="{{ $item->name }}" class="btn" disabled>Бърза поръчка</a>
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
                    {!! $item->description !!}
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
