@extends('layouts.master')

@section('title', $item->name . ' • хит цена | '.config('app.name'))
@section('description', $item->name.' ☛ Купи онлайн от 【MaxAuto24】 или на ✆ 0700 50 006 ✈ Сигурна и бърза доставка до 48 часа.')

@section('content')

<!-- Custom css  -->
<link rel="stylesheet" href="{{ asset('css/headline.css') }}">
<link rel="stylesheet" href="{{ asset('css/product.css') }}">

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
            <div class="lside">
                <div class="box">
                    <div class="label">
                        <span class="promo">намален</span>
                        <span class="top" style="background-color:#FFFFFF;"></span></div>
                    <div class="bx-wrapper" style="max-width: 100%;">
                        <div class="bx-viewport" aria-live="polite" style="width: 100%; overflow: hidden; position: relative; height: 597px;">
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
                    <em class="available"></em>в наличност
                </span>
                <a class="reviews">
                    <em class="null"></em>
                    <em class="null"></em>
                    <em class="null"></em>
                    <em class="null"></em>
                    <em class="null"></em>
                    <br>
                    <p>Оценка 0 от 0 гласа.</p>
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
                        <input type="hidden" data-id="#{{ $setid }}" data-name="{{ $itemType->value }}" class="types">
                        <strong id="name{{ $setid }}">{{ $itemType->value }}:</strong>
                        <div class="slct">
                            <select id="{{ $setid }}" v-model="types[{{ $loop->index }}]">
                                <option value="">Моля посочете вариация</option>
                                @foreach($itemType->getSubTypes($item->id, false) as $subType)
                                <option value="{{ $subType->id }}" rel="0">{{ $subType->name }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    @endforeach
                @endif
                <small id="result" :class="{error: errorTypes}">
                    <template v-if="errorTypes">
                        <img src="{{ asset('Images/Icons/error.png') }}" width="18px" height="16px" alt="Грешка: ">
                        Моля, отстранете възникналите грешки!
                    </template>
                </small>
                <div class="action">
                    <a id="call" dir="{{ $item->id }}" data-name="{{ $item->name }}" class="btn">Бърза поръчка</a>
                    <a id="buy" dir="{{ $item->id }}" data-name="{{ $item->name }}" class="button" @click="addToCart('{{ route('cart.add', $item->url) }}')">Закупи</a>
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
                    <span data-link="https://www.facebook.com/sharer.php?u=https%3A%2F%2Fmaxauto24.com%2Fpr-gumeni-stelki-frogum-za-nissan-hb-200-2013%2F&amp;t=%D0%93%D1%83%D0%BC%D0%B5%D0%BD%D0%B8%20%D1%81%D1%82%D0%B5%D0%BB%D0%BA%D0%B8%20Frogum%20%D0%B7%D0%B0%20Nissan%20HB%20200%202013-" target="_blank" class="social-link facebook">
                        <p></p>Facebook
                    </span>
                    <span data-link="https://twitter.com/share?url=https%3A%2F%2Fmaxauto24.com%2Fpr-gumeni-stelki-frogum-za-nissan-hb-200-2013%2F&amp;via=%D0%93%D1%83%D0%BC%D0%B5%D0%BD%D0%B8%20%D1%81%D1%82%D0%B5%D0%BB%D0%BA%D0%B8%20Frogum%20%D0%B7%D0%B0%20Nissan%20HB%20200%202013-" target="_blank" class="social-link twitter">
                        <p></p>Twitter
                    </span>
                    <span data-link="https://pinterest.com/pin/create/button/?url=https%3A%2F%2Fmaxauto24.com%2Fpr-gumeni-stelki-frogum-za-nissan-hb-200-2013%2F&amp;media=https%3A%2F%2Fmaxauto24.com%2FImages%2FItems%2FBig%2F35269.jpg&amp;description=%D0%93%D1%83%D0%BC%D0%B5%D0%BD%D0%B8%20%D1%81%D1%82%D0%B5%D0%BB%D0%BA%D0%B8%20Frogum%20%D0%B7%D0%B0%20Nissan%20HB%20200%202013-" target="_blank" class="social-link pinterest">
                        <p></p>Pinterest
                    </span>
                    <span data-link="https://www.linkedin.com/shareArticle?mini=true&amp;url=https%3A%2F%2Fmaxauto24.com%2Fpr-gumeni-stelki-frogum-za-nissan-hb-200-2013%2F&amp;title=%D0%93%D1%83%D0%BC%D0%B5%D0%BD%D0%B8%20%D1%81%D1%82%D0%B5%D0%BB%D0%BA%D0%B8%20Frogum%20%D0%B7%D0%B0%20Nissan%20HB%20200%202013-" target="_blank" class="social-link linkedin">
                        <p></p>LinkedIn
                    </span>
                </div>
                <div class="clear"></div>
                <div class="support">
                    <img width="65px" height="65px" alt="{{ $item->name }} - 10" title="{{ $item->name }} - 10 - MaxAuto24.com" class="lazy" src="{{ asset('Images/Support/'.mt_rand(1, 5).'.jpg') }}" style="">
                    <strong>Имате въпроси?</strong>Попитайте специалистите ни:<br>
                    <a href="tel:070050006" class="telephone">070050006</a>
                    <p>или</p>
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
                    <a href="#tab5" id="tabtn5">Отзиви</a>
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
                    <input type="text" id="persone" placeholder="Вашето име">
                    <input type="text" id="mail" placeholder="Вашият e-mail адрес">
                    <input type="text" id="phone" placeholder="Телефон за връзка">
                    <textarea id="text" placeholder="Моля посочете вариация"></textarea>
                    <hr>
                    <strong>Общи условия: </strong><br>
                    <div class="checkbox"><input type="checkbox" id="accept" name="check"><label id="checkbox" for="accept"></label></div>
                    <label for="accept" class="txt">Приемам общите условия и разрешавам обработката на личните ми данни, съдържащи се в тази форма само за вътрешно ползване.<br>Съгласявам се със законовите норми съгласно ЗЗП и GDPR.</label>
                    <div class="clear"></div>
                    <hr>
                    <strong id="scode">Код за сигурност: </strong>
                    <div class="g-recaptcha" data-sitekey="6Lddt9AUAAAAAA0ZtXJEG2FxmFBa4Flqu9k8nHfV">
                        <div style="width: 304px; height: 78px;">
                            <div><iframe title="reCAPTCHA" src="https://www.google.com/recaptcha/api2/anchor?ar=1&amp;k=6Lddt9AUAAAAAA0ZtXJEG2FxmFBa4Flqu9k8nHfV&amp;co=aHR0cHM6Ly9tYXhhdXRvMjQuY29tOjQ0Mw..&amp;hl=en&amp;v=FDTCuNjXhn1sV0lk31aK53uB&amp;size=normal&amp;cb=lqc1dhwq3lp0" width="304" height="78" role="presentation" name="a-9bnnwecog2at" frameborder="0" scrolling="no" sandbox="allow-forms allow-popups allow-same-origin allow-scripts allow-top-navigation allow-modals allow-popups-to-escape-sandbox"></iframe></div><textarea id="g-recaptcha-response" name="g-recaptcha-response" class="g-recaptcha-response" style="width: 250px; height: 40px; border: 1px solid rgb(193, 193, 193); margin: 10px 25px; padding: 0px; resize: none; display: none;"></textarea>
                        </div><iframe style="display: none;"></iframe>
                    </div>
                    <div class="cleall"></div><br><br>
                    <small id="itemresult"></small>
                    <a id="itemsend" rel="{{ $item->id }}" class="button">Изпрати</a>
                </div>
                <div id="tab5" data-id="5" class="content"></div>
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
                    <div class="bx-viewport" aria-live="polite" style="width: 100%; overflow: hidden; position: relative; height: 466px;">
                        <ul class="new" style="width: 6215%; position: relative; transition-duration: 0s; transform: translate3d(-632px, 0px, 0px);">

                            <li style="float: left; list-style: none; position: relative; width: 300px;  max-width: 316px" aria-hidden="false"><a href="https://maxauto24.com/pr-magnitna-postavka-za-telefon-1604/" id="item2493" class="item"><img width="244px" height="244px" alt="Гумени стелки Frogum за Nissan HB 200 2013- - 11" title="Гумени стелки Frogum за Nissan HB 200 2013- - 11 - MaxAuto24.com" itemprop="image" class="lazy" src="https://maxauto24.com/Images/Items/Medium/8684.jpg" style="">
                                    <div class="info">
                                        <div class="name">Магнитна поставка за телефон - 1604</div>
                                        <p>Номер на артикул: <strong>44047</strong></p>
                                    </div>
                                    <div class="price">6.99<sub> лв.</sub></div>
                                    <div class="status"><em class="available"></em>в наличност</div>
                                    <div class="reating"><em class="null"></em><em class="null"></em><em class="null"></em><em class="null"></em><em class="null"></em></div>
                                    <div class="cleall"></div>
                                    <div class="buy" data-id="2493" data-name="Магнитна поставка за телефон - 1604" data-price="6.99">Закупи</div>
                                </a></li>
                            <li style="float: left; list-style: none; position: relative; width: 300px; max-width: 316px" aria-hidden="true"><a href="https://maxauto24.com/pr-otvertka-udarna-krastata-d0903/" id="item5107" class="item">
                                    <div class="promotion">-22<sub>%</sub></div>
                                    <div class="label"><span class="promo">намален</span></div><img width="244px" height="244px" alt="Гумени стелки Frogum за Nissan HB 200 2013- - 12" title="Гумени стелки Frogum за Nissan HB 200 2013- - 12 - MaxAuto24.com" itemprop="image" class="lazy" src="https://maxauto24.com/Images/Items/Medium/28480.jpg" style="">
                                    <div class="info">
                                        <div class="name">Отвертка ударна кръстата - D0903</div>
                                        <p>Номер на артикул: <strong>181450</strong></p>
                                    </div>
                                    <div class="price">7.99<sub> лв.</sub>
                                        <p>Вие спестявате <strong>2.20 лв.</strong></p>
                                    </div>
                                    <div class="status"><em class="available"></em>в наличност</div>
                                    <div class="reating"><em class="null"></em><em class="null"></em><em class="null"></em><em class="null"></em><em class="null"></em></div>
                                    <div class="cleall"></div>
                                    <div class="buy" data-id="5107" data-name="Отвертка ударна кръстата - D0903" data-price="7.99">Закупи</div>
                                </a></li>
                            <li style="float: left; list-style: none; position: relative; width: 300px; max-width: 316px" aria-hidden="true"><a href="https://maxauto24.com/pr-gumeni-stelki-frogum-proline-3d-audi-a5-ii-f5-coupe-2016-4-chasti/" id="item7960" class="item">
                                    <div class="promotion">-15<sub>%</sub></div>
                                    <div class="label"><span class="promo">намален</span></div><img width="244px" height="244px" alt="Гумени стелки Frogum за Nissan HB 200 2013- - 13" title="Гумени стелки Frogum за Nissan HB 200 2013- - 13 - MaxAuto24.com" itemprop="image" class="lazy" src="https://maxauto24.com/Images/Items/Medium/28785.jpg" style="">
                                    <div class="info">
                                        <div class="name">Гумени стелки Frogum Proline 3D AUDI A5 II F5 COUPE 2016- 4 ЧАСТИ</div>
                                        <p>Номер на артикул: <strong>408647</strong></p>
                                    </div>
                                    <div class="price">121.03<sub> лв.</sub>
                                        <p>Вие спестявате <strong>21.36 лв.</strong></p>
                                    </div>
                                    <div class="status"><em class="available"></em>в наличност</div>
                                    <div class="reating"><em class="null"></em><em class="null"></em><em class="null"></em><em class="null"></em><em class="null"></em></div>
                                    <div class="cleall"></div>
                                    <div class="buy" data-id="7960" data-name="Гумени стелки Frogum Proline 3D AUDI A5 II F5 COUPE 2016- 4 ЧАСТИ" data-price="121.032">Закупи</div>
                                </a></li>
                            <li style="float: left; list-style: none; position: relative; width: 300px;  max-width: 316px" aria-hidden="true"><a href="https://maxauto24.com/pr-tasove-za-dzhanti-15-versaco-smart-black/" id="item4798" class="item"><img width="244px" height="244px" alt="Гумени стелки Frogum за Nissan HB 200 2013- - 14" title="Гумени стелки Frogum за Nissan HB 200 2013- - 14 - MaxAuto24.com" itemprop="image" class="lazy" src="https://maxauto24.com/Images/Items/Medium/18701.jpg" style="">
                                    <div class="info">
                                        <div class="name">Тасове за джанти 15" Versaco Smart - Black</div>
                                        <p>Номер на артикул: <strong>56169</strong></p>
                                    </div>
                                    <div class="price">24.99<sub> лв.</sub></div>
                                    <div class="status"><em class="available"></em>в наличност</div>
                                    <div class="reating"><em class="null"></em><em class="null"></em><em class="null"></em><em class="null"></em><em class="null"></em></div>
                                    <div class="cleall"></div>
                                </a></li>
                            <li style="float: left; list-style: none; position: relative; width: 300px;  max-width: 316px" aria-hidden="true"><a href="https://maxauto24.com/pr-zadna-chistachka-s-ramo-pl23-11-za-volvo-xc70-2008/" id="item514" class="item"><img width="244px" height="244px" alt="Гумени стелки Frogum за Nissan HB 200 2013- - 15" title="Гумени стелки Frogum за Nissan HB 200 2013- - 15 - MaxAuto24.com" itemprop="image" class="lazy" src="https://maxauto24.com/Images/Items/Medium/2040.jpg" style="">
                                    <div class="info">
                                        <div class="name">Задна чистачка с рамо PL23-11 за Volvo XC70 2008-</div>
                                        <p>Номер на артикул: <strong>65130</strong></p>
                                    </div>
                                    <div class="price">21.99<sub> лв.</sub></div>
                                    <div class="status"><em class="available"></em>в наличност</div>
                                    <div class="reating"><em class="null"></em><em class="null"></em><em class="null"></em><em class="null"></em><em class="null"></em></div>
                                    <div class="cleall"></div>
                                    <div class="buy" data-id="514" data-name="Задна чистачка с рамо PL23-11 за Volvo XC70 2008-" data-price="21.99">Закупи</div>
                                </a></li>
                            <li style="float: left; list-style: none; position: relative; width: 300px;  max-width: 316px" aria-hidden="true"><a href="https://maxauto24.com/pr-stelka-polietilenova-za-bagazhnik-rezaw-plast-za-volvo-xc90-2002-2014/" id="item8562" class="item">
                                    <div class="promotion">-15<sub>%</sub></div>
                                    <div class="label"><span class="promo">намален</span></div><img width="244px" height="244px" alt="Гумени стелки Frogum за Nissan HB 200 2013- - 16" title="Гумени стелки Frogum за Nissan HB 200 2013- - 16 - MaxAuto24.com" itemprop="image" class="lazy" src="https://maxauto24.com/Images/Items/Medium/31128.jpg" style="">
                                    <div class="info">
                                        <div class="name">Стелка полиетиленова за багажник Rezaw-Plast за VOLVO XC90 2002-2014</div>
                                        <p>Номер на артикул: <strong>020507</strong></p>
                                    </div>
                                    <div class="price">41.05<sub> лв.</sub>
                                        <p>Вие спестявате <strong>7.24 лв.</strong></p>
                                    </div>
                                    <div class="status"><em class="available"></em>в наличност</div>
                                    <div class="reating"><em class="null"></em><em class="null"></em><em class="null"></em><em class="null"></em><em class="null"></em></div>
                                    <div class="cleall"></div>
                                    <div class="buy" data-id="8562" data-name="Стелка полиетиленова за багажник Rezaw-Plast за VOLVO XC90 2002-2014" data-price="41.05">Закупи</div>
                                </a></li>
                            <li style="float: left; list-style: none; position: relative; width: 300px;  max-width: 316px" class="bx-clone" aria-hidden="true"><a href="https://maxauto24.com/pr-magnitna-postavka-za-telefon-1604/" id="item2493" class="item"><img data-src="https://maxauto24.com/Images/Items/Medium/8684.jpg" width="244px" height="244px" alt="Гумени стелки Frogum за Nissan HB 200 2013- - 11" title="Гумени стелки Frogum за Nissan HB 200 2013- - 11 - MaxAuto24.com" itemprop="image" class="lazy" src="data:image/gif;base64,R0lGODlhAQABAIAAAP///wAAACH5BAEAAAAALAAAAAABAAEAAAICRAEAOw==">
                                    <div class="info">
                                        <div class="name">Магнитна поставка за телефон - 1604</div>
                                        <p>Номер на артикул: <strong>44047</strong></p>
                                    </div>
                                    <div class="price">6.99<sub> лв.</sub></div>
                                    <div class="status"><em class="available"></em>в наличност</div>
                                    <div class="reating"><em class="null"></em><em class="null"></em><em class="null"></em><em class="null"></em><em class="null"></em></div>
                                    <div class="cleall"></div>
                                    <div class="buy" data-id="2493" data-name="Магнитна поставка за телефон - 1604" data-price="6.99">Закупи</div>
                                </a></li>
                            <li style="float: left; list-style: none; position: relative; width: 300px; max-width: 316px" class="bx-clone" aria-hidden="true"><a href="https://maxauto24.com/pr-otvertka-udarna-krastata-d0903/" id="item5107" class="item">
                                    <div class="promotion">-22<sub>%</sub></div>
                                    <div class="label"><span class="promo">намален</span></div><img data-src="https://maxauto24.com/Images/Items/Medium/28480.jpg" width="244px" height="244px" alt="Гумени стелки Frogum за Nissan HB 200 2013- - 12" title="Гумени стелки Frogum за Nissan HB 200 2013- - 12 - MaxAuto24.com" itemprop="image" class="lazy" src="data:image/gif;base64,R0lGODlhAQABAIAAAP///wAAACH5BAEAAAAALAAAAAABAAEAAAICRAEAOw==">
                                    <div class="info">
                                        <div class="name">Отвертка ударна кръстата - D0903</div>
                                        <p>Номер на артикул: <strong>181450</strong></p>
                                    </div>
                                    <div class="price">7.99<sub> лв.</sub>
                                        <p>Вие спестявате <strong>2.20 лв.</strong></p>
                                    </div>
                                    <div class="status"><em class="available"></em>в наличност</div>
                                    <div class="reating"><em class="null"></em><em class="null"></em><em class="null"></em><em class="null"></em><em class="null"></em></div>
                                    <div class="cleall"></div>
                                    <div class="buy" data-id="5107" data-name="Отвертка ударна кръстата - D0903" data-price="7.99">Закупи</div>
                                </a></li>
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
    <script src="{{ asset('js/sliders.js') }}"></script>
@endpush
