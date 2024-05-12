<!-- Normal customers -->
<div class="rside">
    <span class="sku" itemprop="sku">{{ $item->code }}</span>
    <div class="fb-like" data-href="{{ url()->current() }}" data-layout="button" data-action="like" data-size="small"
        data-show-faces="true"></div>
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
        @if ($item->quantity < 1)
            <span id="p1" class="actual">Изчерпан</span>
        @else
            @if ($item->hasPromo())
                @php $finalPrice = $item->getFinalPrice(); @endphp
                <input type="hidden" id="promo" value="{{ $finalPrice }}">
                <meta itemprop="price" content="{{ number_format($finalPrice, 2) }}">
                <span id="p1" class="actual">{{ number_format($finalPrice, 2) }} лв.</span>
                <span id="p2" class="old ml-5">
                    <p></p>{{ number_format($item->price, 2) }} лв.
                </span>
                <span id="p3" class="discount">Отстъпка:
                    <strong>{{ $item->getPromoPercent() }}%</strong><br>Спестявате:
                    <strong>{{ $item->getPromoDifference() }} лв.</strong></span>
            @else
                <meta itemprop="price" content="{{ number_format($item->price, 2) }}" />
                <span id="p1" class="actual">{{ number_format($item->price, 2) }} лв.</span>
            @endif
        @endif
        <div class="clear"></div>
    </div>
    @if ($item->brand)
        <div class="brand">
            <img width="170px" height="95px" alt="{{ $item->name }} - {{ $altCount }}"
                title="{{ $item->name }} - {{ $altCount }} - MaxAuto24.com" class="lazy"
                src="{{ asset('Images/Brands/' . $item->brand->image) }}" style="">
            @php $altCount++ @endphp
            <p><strong>{{ $item->brand->name }}</strong>{{ $item->brand->getTextCutted() }}<a
                    href="{{ route('manufacturers.show', $item->brand->url) }}">виж<em></em></a></p>
            <div class="clear"></div>
        </div>
    @endif
    @if ($item->text)
        <div class="description">{!! $item->text !!}</div>
    @endif
    @if ($itemColors->count())
        <div class="color">
            <input type="hidden" id="color" rel="0" v-model="color">
            <strong id="cresult">Цвят: </strong><span id="setcolor"></span><br>
            @foreach ($itemColors as $color)
                <meta itemprop="color" content="{{ $color->name }}">
                <a dir="{{ $color->id }}" @click="setColor({{ $color->id }})" rel="{{ $color->name }}"
                    rev="{{ $color->price }}" style="background-color:{{ $color->value }};"></a>
            @endforeach
            <div class="clear"></div>
        </div>
    @endif
    @if ($itemTypes->count())
        @foreach ($itemTypes as $itemType)
            @php
                $setid = substr(md5($itemType->value), 0, 5);
            @endphp
            <div class="type">
                <input type="hidden" data-id="#{{ $setid }}" data-name="{{ $itemType->value }}" class="types"
                    :value="types[{{ $loop->index }}]">
                <strong id="name{{ $setid }}">{{ $itemType->value }}:</strong>
                <div class="slct">
                    <select id="{{ $setid }}" v-model="types[{{ $loop->index }}]">
                        @foreach ($itemType->getSubTypes($item->id, false) as $subType)
                            <option value="{{ $subType->id }}" rel="0">
                                {{ $subType->name }}{{ $subType->price > 0 ? ' (+' . $subType->price . 'лв.)' : '' }}
                            </option>
                        @endforeach
                    </select>
                    <span class="label">Моля посочете вариация</span>
                </div>
            </div>
        @endforeach
    @endif
    <span id="result" :class="{ error: errorTypes }">
        <template v-if="errorTypes">
            <img src="{{ asset('images/error.png') }}" width="18px" height="16px" alt="Грешка: ">
            Моля, отстранете възникналите грешки!
        </template>
    </span>
    <div class="action">
        @if($item->quantity > 0)
            <a id="call" dir="{{ $item->id }}" data-route="{{route('orders.fast_success', $item->id)}}" data-name="{{ $item->name }}" class="btn">Бърза поръчка</a>
            <div class="input-cont">
                <a class="btn btn-minus" @click="quantity > 0 ? quantity-- : null">
                    <span>&#8722;</span>
                </a>
                <input class="form-control quantity" id="product-qty" min="0" v-model="quantity" name="quantity"
                    type="text">
                <a class="btn btn-plus" @click="quantity++">
                    <span>&#43;</span>
                </a>
            </div>
            <a id="buy" dir="{{ $item->id }}" data-name="{{ $item->name }}" class="button"
                @click="addToCart('{{ route('cart.add', $item->url) }}')">Добави в количката</a>
        @else
            <a dir="{{ $item->id }}" data-name="{{ $item->name }}" class="btn" disabled>Бърза поръчка</a>
            <div class="input-cont">
                <a class="btn btn-minus" @click="quantity > 0 ? quantity-- : null">
                    <span>&#8722;</span>
                </a>
                <input class="form-control quantity" id="product-qty" min="0" v-model="quantity"
                    name="quantity" type="text">
                <a class="btn btn-plus" @click="quantity++">
                    <span>&#43;</span>
                </a>
            </div>
            <a dir="{{ $item->id }}" data-name="{{ $item->name }}" class="button" disabled>Добави в
                количката</a>
        @endif
        <div class="like_and_share">
            @if (Auth::check())
                @if (Auth::user()->favoriteItems->contains($item))
                    <a rev="{{ $item->id }}" class="like yes"><em></em>Продуктът е харесан</a>
                @else
                    <a rev="{{ $item->id }}" class="like no"><em></em>Харесай продукта</a>
                @endif
            @else
                @if (session()->has('likes') && array_key_exists($item->id, session('likes')))
                    <a rev="{{ $item->id }}" class="like yes"><em></em>Продуктът е харесан</a>
                @else
                    <a rev="{{ $item->id }}" class="like no"><em></em>Харесай продукта</a>
                @endif
            @endif
            <a href="javascript:;" class="share" data-fancybox="share" data-src="#share">
                <em></em>Сподели продукта
            </a>
            <div id="share" class="shere">
                <span
                    data-link="https://www.facebook.com/sharer.php?u={{ rawurlencode(url()->current()) }}&t={{ rawurlencode($item->name) }}"
                    target="_blank" class="social-link facebook">
                    <p></p>Facebook
                </span>
                <span
                    data-link="https://twitter.com/share?url={{ rawurlencode(url()->current()) }}&via={{ rawurlencode($item->name) }}"
                    target="_blank" class="social-link twitter">
                    <p></p>Twitter
                </span>
                <span
                    data-link="https://pinterest.com/pin/create/button/?url={{ rawurlencode(url()->current()) }}&media={{ rawurlencode($item->getImagePath()) }}&description={{ rawurlencode($item->name) }}"
                    target="_blank" class="social-link pinterest">
                    <p></p>Pinterest
                </span>
                <span
                    data-link="https://www.linkedin.com/shareArticle?mini=true&url={{ rawurlencode(url()->current()) }}&title={{ rawurlencode($item->name) }}"
                    target="_blank" class="social-link linkedin">
                    <p></p>LinkedIn
                </span>
            </div>
        </div>
        {{-- <div class="clear"></div> --}}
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
            <label for="tellaccept" class="txt">Приемам общите условия и разрешавам обработката на личните ми
                данни, съдържащи се в тази форма само за вътрешно ползване.<br>Съгласявам се със законовите норми
                съгласно ЗЗП и GDPR.</label>
            <div class="clear"></div>
            <small id="tellresult"></small>
            <a id="tellsend" rel="{{ $item->id }}" class="btn">Изпрати</a>
        </div>
    </div>

    <div class="clear"></div>
    @if ($tbi)
        <br>

        @include('partials.tbi')
    @endif
    <div class="support">
        <img width="65px" height="65px" alt="{{ $item->name }} - {{ $altCount }}"
            title="{{ $item->name }} - {{ $altCount }} - MaxAuto24.com" class="lazy"
            src="{{ asset('Images/Support/' . mt_rand(1, 5) . '.jpg') }}" style="">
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
