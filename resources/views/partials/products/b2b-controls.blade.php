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
    @if ($item->brand)
        <div class="brand">
            <img width="170px" height="95px" alt="{{ $item->name }} - {{ $altCount }}"
                title="{{ $item->name }} - {{ $altCount }} - MaxAuto24.com" class="lazy"
                src="{{ asset('Images/Brands/' . $item->brand->image) }}" style="">
            @php $altCount++ @endphp
            <p><strong>{{ $item->brand->name }}</strong>{{ $item->brand->getTextCutted() }}<a href="{{ route('manufacturers.show', $item->brand->url) }}">виж<em></em></a></p>
        @endif
        <div class="clear"></div>
        @include('partials.products.like-share')
        <div class="clear"></div>
    </div>
    @if($item->b2b_text)
        <div class="description">{!! $item->b2b_text !!}</div>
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
                                {{ $subType->name }}{!! $subType->price > 0 ? ' (+' . $subType->price . getCurrencySymbol() . ')' : '' !!}</option>
                        @endforeach
                    </select>
                    <span class="label">Моля посочете вариация!</span>
                </div>
            </div>
        @endforeach
    @endif
    <span id="result" :class="{ error: errorTypes }">
        <template v-if="errorTypes">
            <img src="{{ asset('images/error.png') }}" width="18px" height="16px" alt="Грешка: ">
            Моля, отстранете възникналите грешки! Изберете разновидност.
        </template>
    </span>
    <div class="action">
        @if ($item->canOrder())
            <p>К-во <span class="txt-gray">(Единична бройка)</span></p>
            <div class="input-cont">
                <a class="btn btn-minus" @click="quantity--">
                    <span>&#8722;</span>
                </a>
                <input class="form-control quantity" id="product-qty" min="0" v-model="quantity" name="quantity"
                    type="text">
                <a class="btn btn-plus" @click="quantity++">
                    <span>&#43;</span>
                </a>
            </div>
        @else
            <p>К-во <span class="txt-gray">(Единична бройка)</span></p>
            <div class="input-cont">
                <a class="btn btn-minus" @click="quantity--">
                    <span>&#8722;</span>
                </a>
                <input class="form-control quantity" id="product-qty" min="0" v-model="quantity" name="quantity"
                    type="text">
                <a class="btn btn-plus" @click="quantity++">
                    <span>&#43;</span>
                </a>
            </div>
        @endif
    </div>
    @if ($item->hasCartonDiscount())
        <div class="action">
            @if ($item->canOrder())
                <div class="action-title-wrapper">
                    <p>К-во <span class="txt-gray">(Кашон)</span></p>
                    <p class="action-single-price">1 кашон включва {{ $item->getCartonQuantity() }} продукта </p>
                    <p class="action-single-price">Цена 1 бройка - {{ priceFormat($item->getCartonDiscountValue()) }}
                        лв. / {{ convertInEur($item->getCartonDiscountValue()) }} <span
                            class="percent-red">(-{{ $item->getDiscountPercentage() }}%)</span></p>
                </div>
                <div class="input-cont">
                    <a class="btn btn-minus" @click="cartonQuantity--">
                        <span>&#8722;</span>
                    </a>
                    <input class="form-control quantity" id="carton-qty" min="0" v-model="cartonQuantity"
                        name="cartonQuantity" type="text">
                    <a class="btn btn-plus" @click="cartonQuantity++">
                        <span>&#43;</span>
                    </a>
                </div>
            @else
                <div class="action-title-wrapper">
                    <p>К-во <span class="txt-gray">(Кашон)</span></p>
                    <p class="action-single-price">Цена 1 бройка - {{ priceFormat($item->getCartonDiscountValue()) }}
                        лв. / {{ convertInEur($item->getCartonDiscountValue()) }} <span
                            class="percent-red">({{ $item->getDiscountPercentage() }}%)</span></p>
                </div>
                <div class="input-cont">
                    <a class="btn btn-minus" @click="quantity--">
                        <span>&#8722;</span>
                    </a>
                    <input class="form-control quantity" id="product-qty" min="0" v-model="quantity"
                        name="quantity" type="text">
                    <a class="btn btn-plus" @click="quantity++">
                        <span>&#43;</span>
                    </a>
                </div>
            @endif
        </div>
    @endif
    <div class="price">
        <input type="hidden" id="price" value="{{ $item->getFinalValue(false) }}">
        @if ($item->getStatusClassName() == 'exhausted')
            Изчерпан
        @else
            @if (Auth::user()->percentage)
                <input type="hidden" id="promo" value="{{ $item->getFinalPriceB2b(false) }}">
                <meta itemprop="price" content="{{ $item->getFinalPriceB2b(false) }}">
                <div class="price-wrapper">
                    <span id="p2" class="old text--bold-lg">
                        <p class="line-t" style="background-image: unset;"></p>{{ $item->getFinalValue(false) }} лв.
                        /
                        {{ convertInEur($item->getFinalValue(false)) }}
                    </span>
                    <span id="p1" class="actual d-none">{{ $item->getFinalPriceB2b(false) }} лв. /
                        {{ convertInEur($item->getFinalPriceB2b(false)) }}</span>
                </div>
                <a class="toggle-btn" href="javascript:;">
                    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 20 20">
                        <g id="Group_359" data-name="Group 359" transform="translate(-899 -341)">
                            <circle id="Ellipse_15" data-name="Ellipse 15" cx="10" cy="10" r="10"
                                transform="translate(899 341)" fill="#209124" />
                            <g id="percentage" transform="translate(904.467 346.466)">
                                <path id="Path_179" data-name="Path 179"
                                    d="M5.191,4.832,8.873,1.151A.664.664,0,1,0,7.934.211L.195,7.951a.664.664,0,0,0,.939.939L4.816,5.208"
                                    transform="translate(0 -0.016)" fill="#fff" />
                                <path id="Subtraction_1" data-name="Subtraction 1"
                                    d="M2.5,5A2.5,2.5,0,1,1,5,2.5,2.5,2.5,0,0,1,2.5,5Zm0-3.828A1.328,1.328,0,1,0,3.828,2.5,1.33,1.33,0,0,0,2.5,1.172Z"
                                    transform="translate(-0.467 -0.466)" fill="#fff" />
                                <path id="Subtraction_2" data-name="Subtraction 2"
                                    d="M2.5,5A2.5,2.5,0,1,1,5,2.5,2.5,2.5,0,0,1,2.5,5Zm0-3.535A1.035,1.035,0,1,0,3.535,2.5,1.036,1.036,0,0,0,2.5,1.465Z"
                                    transform="translate(4.533 4.535)" fill="#fff" />
                            </g>
                        </g>
                    </svg>
                </a>
                <span id="p3" class="discount d-none">Отстъпка:
                    <strong>{{ Auth::user()->percentage }}%</strong><br>
                    @if ($item->getB2bAdditionalDiscount())
                        Доп. отстъпка: <strong>{{ $item->getB2bAdditionalDiscount() }}% </strong><br>
                    @endif
                    Спестявате: <strong>{{ $item->getDifferenceB2b(false) }} лв. /
                        {{ convertInEur($item->getDifferenceB2b(false)) }}</strong>
                </span>
            @else
                <meta itemprop="price" content="{{ $item->getFinalValue(false) }}" />
                <span id="p1" class="actual">{{ $item->getFinalValue(false) }} лв. /
                    {{ convertInEur($item->getFinalValue(false)) }}</span>
            @endif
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
            <label for="tellaccept" class="txt">Приемам общите условия и разрешавам обработката на личните ми
                данни, съдържащи се в тази форма само за вътрешно ползване.<br>Съгласявам се със законовите норми
                съгласно ЗЗП и GDPR.</label>
            <div class="clear"></div>
            <small id="tellresult"></small>
            <a id="tellsend" rel="{{ $item->id }}" class="btn">Изпрати</a>
        </div>
    </div>
    @if ($item->canOrder())
        @if ($item->minimum_quantity)
            <a v-if="quantity < {{ $item->minimum_quantity }}" id="buy" dir="{{ $item->id }}"
                data-name="{{ $item->name }}" disabled class="button">Закупи</a>
            <a v-else id="buy" dir="{{ $item->id }}" data-name="{{ $item->name }}"
                :disabled="quantity < {{ $item->minimum_quantity }}" class="button"
                @click="addToCart('{{ route('cart.add', $item->url) }}')">Закупи</a>
        @else
            <a id="buy" dir="{{ $item->id }}" data-name="{{ $item->name }}" class="button"
                @click="addToCart('{{ route('cart.add', $item->url) }}')">Закупи</a>
        @endif
    @else
        <a id="buy" dir="{{ $item->id }}" data-name="{{ $item->name }}" class="button"
            disabled>Закупи</a>
    @endif
    @if (Auth::check())
        @if (Auth::user()->favoriteItems->contains($item))
            <a rev="{{ $item->id }}" class="like-b2b yes">
                <svg id="Group_353" data-name="Group 353" xmlns="http://www.w3.org/2000/svg" width="13.542"
                    height="13.518" viewBox="0 0 13.542 13.518">
                    <path id="Path_176" data-name="Path 176"
                        d="M38.92-35.389a10.112,10.112,0,0,1,.962-1.119,3.354,3.354,0,0,1,4.944.6,3.361,3.361,0,0,1-1.019,4.856.507.507,0,0,0-.291.515c.014,1.228,0,2.457.012,3.685a.645.645,0,0,1-.434.673Q40.575-25.057,38.07-23.9a.752.752,0,0,1-.687,0q-2.52-1.16-5.051-2.3a.627.627,0,0,1-.414-.654q.013-2.99,0-5.98a.628.628,0,0,1,.414-.654q2.532-1.135,5.051-2.3a.723.723,0,0,1,.687,0C38.355-35.629,38.654-35.509,38.92-35.389Zm-1.706,10.33a.769.769,0,0,0,.021-.113c0-1.631,0-3.262.007-4.893,0-.19-.107-.234-.236-.293L33.162-32.1c-.079-.036-.161-.063-.273-.107v.3c0,1.54.005,3.081-.006,4.621a.371.371,0,0,0,.263.4c1.266.565,2.528,1.142,3.791,1.715C37.025-25.134,37.116-25.1,37.214-25.059Zm.991.015c.152-.064.253-.1.352-.149q1.536-.7,3.072-1.4c.3-.137.718-.208.866-.444s.057-.659.058-1c0-.843,0-1.685,0-2.508a7.633,7.633,0,0,1-1.187-.107,10.481,10.481,0,0,1-1.113-.44.42.42,0,0,0-.279.038c-.524.23-1.04.478-1.567.7A.3.3,0,0,0,38.2-30c.009.553,0,1.106,0,1.66Zm3.874-6.487a2.426,2.426,0,0,0,2.408-2.431,2.425,2.425,0,0,0-2.409-2.4,2.424,2.424,0,0,0-2.423,2.416A2.425,2.425,0,0,0,42.08-31.532ZM39.4-31.861a2.839,2.839,0,0,1-.685-1.827.876.876,0,0,0-.768-1.067.762.762,0,0,0-.442,0c-1.2.532-2.4,1.081-3.6,1.626-.086.039-.168.088-.255.134.027.038.035.06.05.067q1.947.888,3.9,1.769a.344.344,0,0,0,.25,0C38.356-31.382,38.857-31.614,39.4-31.861Z"
                        transform="translate(-31.917 37.335)" fill="#717171" />
                    <path id="Path_177" data-name="Path 177"
                        d="M170.435-10.794c0,.293,0,.583,0,.873a.485.485,0,0,1-.484.536.486.486,0,0,1-.481-.539c-.005-.29,0-.58,0-.91-.307,0-.595,0-.883,0-.353,0-.567-.189-.566-.485s.211-.478.568-.482c.28,0,.56,0,.88,0,0-.307,0-.594,0-.882,0-.356.187-.566.484-.566s.479.213.483.568c0,.28,0,.56,0,.88.306,0,.594,0,.882,0,.354,0,.567.188.566.484s-.213.477-.568.483c-.271,0-.543.005-.814.008A.347.347,0,0,0,170.435-10.794Z"
                        transform="translate(-159.796 14.704)" fill="#717171" />
                </svg>
                Продуктът е добавен в избрани
            </a>
        @else
            <a rev="{{ $item->id }}" class="like-b2b no">
                <svg id="Group_353" data-name="Group 353" xmlns="http://www.w3.org/2000/svg" width="13.542"
                    height="13.518" viewBox="0 0 13.542 13.518">
                    <path id="Path_176" data-name="Path 176"
                        d="M38.92-35.389a10.112,10.112,0,0,1,.962-1.119,3.354,3.354,0,0,1,4.944.6,3.361,3.361,0,0,1-1.019,4.856.507.507,0,0,0-.291.515c.014,1.228,0,2.457.012,3.685a.645.645,0,0,1-.434.673Q40.575-25.057,38.07-23.9a.752.752,0,0,1-.687,0q-2.52-1.16-5.051-2.3a.627.627,0,0,1-.414-.654q.013-2.99,0-5.98a.628.628,0,0,1,.414-.654q2.532-1.135,5.051-2.3a.723.723,0,0,1,.687,0C38.355-35.629,38.654-35.509,38.92-35.389Zm-1.706,10.33a.769.769,0,0,0,.021-.113c0-1.631,0-3.262.007-4.893,0-.19-.107-.234-.236-.293L33.162-32.1c-.079-.036-.161-.063-.273-.107v.3c0,1.54.005,3.081-.006,4.621a.371.371,0,0,0,.263.4c1.266.565,2.528,1.142,3.791,1.715C37.025-25.134,37.116-25.1,37.214-25.059Zm.991.015c.152-.064.253-.1.352-.149q1.536-.7,3.072-1.4c.3-.137.718-.208.866-.444s.057-.659.058-1c0-.843,0-1.685,0-2.508a7.633,7.633,0,0,1-1.187-.107,10.481,10.481,0,0,1-1.113-.44.42.42,0,0,0-.279.038c-.524.23-1.04.478-1.567.7A.3.3,0,0,0,38.2-30c.009.553,0,1.106,0,1.66Zm3.874-6.487a2.426,2.426,0,0,0,2.408-2.431,2.425,2.425,0,0,0-2.409-2.4,2.424,2.424,0,0,0-2.423,2.416A2.425,2.425,0,0,0,42.08-31.532ZM39.4-31.861a2.839,2.839,0,0,1-.685-1.827.876.876,0,0,0-.768-1.067.762.762,0,0,0-.442,0c-1.2.532-2.4,1.081-3.6,1.626-.086.039-.168.088-.255.134.027.038.035.06.05.067q1.947.888,3.9,1.769a.344.344,0,0,0,.25,0C38.356-31.382,38.857-31.614,39.4-31.861Z"
                        transform="translate(-31.917 37.335)" fill="#717171" />
                    <path id="Path_177" data-name="Path 177"
                        d="M170.435-10.794c0,.293,0,.583,0,.873a.485.485,0,0,1-.484.536.486.486,0,0,1-.481-.539c-.005-.29,0-.58,0-.91-.307,0-.595,0-.883,0-.353,0-.567-.189-.566-.485s.211-.478.568-.482c.28,0,.56,0,.88,0,0-.307,0-.594,0-.882,0-.356.187-.566.484-.566s.479.213.483.568c0,.28,0,.56,0,.88.306,0,.594,0,.882,0,.354,0,.567.188.566.484s-.213.477-.568.483c-.271,0-.543.005-.814.008A.347.347,0,0,0,170.435-10.794Z"
                        transform="translate(-159.796 14.704)" fill="#717171" />
                </svg>
                Добави в избрани
            </a>
        @endif
    @else
        @if (session()->has('likes') && array_key_exists($item->id, session('likes')))
            <a rev="{{ $item->id }}" class="like yes">
                <svg id="Group_353" data-name="Group 353" xmlns="http://www.w3.org/2000/svg" width="13.542"
                    height="13.518" viewBox="0 0 13.542 13.518">
                    <path id="Path_176" data-name="Path 176"
                        d="M38.92-35.389a10.112,10.112,0,0,1,.962-1.119,3.354,3.354,0,0,1,4.944.6,3.361,3.361,0,0,1-1.019,4.856.507.507,0,0,0-.291.515c.014,1.228,0,2.457.012,3.685a.645.645,0,0,1-.434.673Q40.575-25.057,38.07-23.9a.752.752,0,0,1-.687,0q-2.52-1.16-5.051-2.3a.627.627,0,0,1-.414-.654q.013-2.99,0-5.98a.628.628,0,0,1,.414-.654q2.532-1.135,5.051-2.3a.723.723,0,0,1,.687,0C38.355-35.629,38.654-35.509,38.92-35.389Zm-1.706,10.33a.769.769,0,0,0,.021-.113c0-1.631,0-3.262.007-4.893,0-.19-.107-.234-.236-.293L33.162-32.1c-.079-.036-.161-.063-.273-.107v.3c0,1.54.005,3.081-.006,4.621a.371.371,0,0,0,.263.4c1.266.565,2.528,1.142,3.791,1.715C37.025-25.134,37.116-25.1,37.214-25.059Zm.991.015c.152-.064.253-.1.352-.149q1.536-.7,3.072-1.4c.3-.137.718-.208.866-.444s.057-.659.058-1c0-.843,0-1.685,0-2.508a7.633,7.633,0,0,1-1.187-.107,10.481,10.481,0,0,1-1.113-.44.42.42,0,0,0-.279.038c-.524.23-1.04.478-1.567.7A.3.3,0,0,0,38.2-30c.009.553,0,1.106,0,1.66Zm3.874-6.487a2.426,2.426,0,0,0,2.408-2.431,2.425,2.425,0,0,0-2.409-2.4,2.424,2.424,0,0,0-2.423,2.416A2.425,2.425,0,0,0,42.08-31.532ZM39.4-31.861a2.839,2.839,0,0,1-.685-1.827.876.876,0,0,0-.768-1.067.762.762,0,0,0-.442,0c-1.2.532-2.4,1.081-3.6,1.626-.086.039-.168.088-.255.134.027.038.035.06.05.067q1.947.888,3.9,1.769a.344.344,0,0,0,.25,0C38.356-31.382,38.857-31.614,39.4-31.861Z"
                        transform="translate(-31.917 37.335)" fill="#717171" />
                    <path id="Path_177" data-name="Path 177"
                        d="M170.435-10.794c0,.293,0,.583,0,.873a.485.485,0,0,1-.484.536.486.486,0,0,1-.481-.539c-.005-.29,0-.58,0-.91-.307,0-.595,0-.883,0-.353,0-.567-.189-.566-.485s.211-.478.568-.482c.28,0,.56,0,.88,0,0-.307,0-.594,0-.882,0-.356.187-.566.484-.566s.479.213.483.568c0,.28,0,.56,0,.88.306,0,.594,0,.882,0,.354,0,.567.188.566.484s-.213.477-.568.483c-.271,0-.543.005-.814.008A.347.347,0,0,0,170.435-10.794Z"
                        transform="translate(-159.796 14.704)" fill="#717171" />
                </svg>
                Продуктът е добавен</a>
        @else
            <a rev="{{ $item->id }}" class="like no"><svg id="Group_353" data-name="Group 353"
                    xmlns="http://www.w3.org/2000/svg" width="13.542" height="13.518" viewBox="0 0 13.542 13.518">
                    <path id="Path_176" data-name="Path 176"
                        d="M38.92-35.389a10.112,10.112,0,0,1,.962-1.119,3.354,3.354,0,0,1,4.944.6,3.361,3.361,0,0,1-1.019,4.856.507.507,0,0,0-.291.515c.014,1.228,0,2.457.012,3.685a.645.645,0,0,1-.434.673Q40.575-25.057,38.07-23.9a.752.752,0,0,1-.687,0q-2.52-1.16-5.051-2.3a.627.627,0,0,1-.414-.654q.013-2.99,0-5.98a.628.628,0,0,1,.414-.654q2.532-1.135,5.051-2.3a.723.723,0,0,1,.687,0C38.355-35.629,38.654-35.509,38.92-35.389Zm-1.706,10.33a.769.769,0,0,0,.021-.113c0-1.631,0-3.262.007-4.893,0-.19-.107-.234-.236-.293L33.162-32.1c-.079-.036-.161-.063-.273-.107v.3c0,1.54.005,3.081-.006,4.621a.371.371,0,0,0,.263.4c1.266.565,2.528,1.142,3.791,1.715C37.025-25.134,37.116-25.1,37.214-25.059Zm.991.015c.152-.064.253-.1.352-.149q1.536-.7,3.072-1.4c.3-.137.718-.208.866-.444s.057-.659.058-1c0-.843,0-1.685,0-2.508a7.633,7.633,0,0,1-1.187-.107,10.481,10.481,0,0,1-1.113-.44.42.42,0,0,0-.279.038c-.524.23-1.04.478-1.567.7A.3.3,0,0,0,38.2-30c.009.553,0,1.106,0,1.66Zm3.874-6.487a2.426,2.426,0,0,0,2.408-2.431,2.425,2.425,0,0,0-2.409-2.4,2.424,2.424,0,0,0-2.423,2.416A2.425,2.425,0,0,0,42.08-31.532ZM39.4-31.861a2.839,2.839,0,0,1-.685-1.827.876.876,0,0,0-.768-1.067.762.762,0,0,0-.442,0c-1.2.532-2.4,1.081-3.6,1.626-.086.039-.168.088-.255.134.027.038.035.06.05.067q1.947.888,3.9,1.769a.344.344,0,0,0,.25,0C38.356-31.382,38.857-31.614,39.4-31.861Z"
                        transform="translate(-31.917 37.335)" fill="#717171" />
                    <path id="Path_177" data-name="Path 177"
                        d="M170.435-10.794c0,.293,0,.583,0,.873a.485.485,0,0,1-.484.536.486.486,0,0,1-.481-.539c-.005-.29,0-.58,0-.91-.307,0-.595,0-.883,0-.353,0-.567-.189-.566-.485s.211-.478.568-.482c.28,0,.56,0,.88,0,0-.307,0-.594,0-.882,0-.356.187-.566.484-.566s.479.213.483.568c0,.28,0,.56,0,.88.306,0,.594,0,.882,0,.354,0,.567.188.566.484s-.213.477-.568.483c-.271,0-.543.005-.814.008A.347.347,0,0,0,170.435-10.794Z"
                        transform="translate(-159.796 14.704)" fill="#717171" />
                </svg>
                Добави в избрани</a>
        @endif

    @endif
    @if ($item->minimum_quantity)
        <p>Минимално количество за поръчка - {{ $item->minimum_quantity }}</p>
    @endif
    <div class="clear"></div>

    @php $av = $item->getWarehousesAvailability(); @endphp
    @if ($av)
        <div class="mt-4">
            <p style="font-size: 14px;">Налично в: <strong
                    style="font-family: 'OpenSansBold'">{{ implode(', ', $av) }}</strong></p>
        </div>
    @endif
</div>
