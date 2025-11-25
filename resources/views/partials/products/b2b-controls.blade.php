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
        <input type="hidden" id="price" value="{{ $item->getFinalValue(false) }}">
        @if($item->getStatusClassName() == 'exhausted')
            Изчерпан
        @else
            @if(Auth::user()->percentage)
                <input type="hidden" id="promo" value="{{ $item->getFinalPriceB2b(false) }}">
                <meta itemprop="price" content="{{ $item->getFinalPriceB2b(false) }}">
                <div class="price-wrapper">
                    <span id="p2" class="old text--bold-lg">
                        <p class="line-t" style="background-image: unset;"></p>{{ $item->getFinalValue(false) }} лв. / {{convertInEur($item->getFinalValue(false))}}
                    </span>
                    <span id="p1" class="actual d-none">{{ $item->getFinalPriceB2b(false) }} лв. / {{convertInEur($item->getFinalPriceB2b(false))}}</span>
                </div>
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
                <span id="p3" class="discount d-none">Отстъпка: <strong>{{ Auth::user()->percentage }}%</strong><br>
                @if($item->getB2bAdditionalDiscount())Доп. отстъпка: <strong>{{ $item->getB2bAdditionalDiscount() }}% </strong><br> @endif
                Спестявате: <strong>{{ $item->getDifferenceB2b(false) }} лв. / {{convertInEur($item->getDifferenceB2b(false))}}</strong></span>
            @else
                <meta itemprop="price" content="{{ $item->getFinalValue(false) }}" />
                <span id="p1" class="actual">{{ $item->getFinalValue(false) }} лв. / {{convertInEur($item->getFinalValue(false))}}</span>
            @endif
        @endif
        <div class="clear"></div>
    </div>
    <div class="brand">
        @if($item->brand)
            <img width="170px" height="95px" alt="{{ $item->name }} - {{ $altCount }}" title="{{ $item->name }} - {{ $altCount }} - MaxAuto24.com" class="lazy" src="{{ asset('Images/Brands/'.$item->brand->image) }}" style="">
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
                            <option value="{{ $subType->id }}" rel="0">{{ $subType->name }}{!! $subType->price > 0 ? ' (+'.$subType->price.getCurrencySymbol().')' : '' !!}</option>
                        @endforeach
                    </select>
                    <span class="label">Моля посочете вариация!</span>
                </div>
            </div>
        @endforeach
    @endif
    <span id="result" :class="{error: errorTypes}">
        <template v-if="errorTypes">
            <img src="{{ asset('images/error.png') }}" width="18px" height="16px" alt="Грешка: ">
            Моля, отстранете възникналите грешки! Изберете разновидност.
        </template>
    </span>
    <div class="action {{isB2b() ? 'b2b' : ''}}">
        @if($item->canOrder())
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

    <div class="clear"></div>

    @php $av = $item->getWarehousesAvailability(); @endphp
    @if($av)
    <div class="mt-4">
        <p style="font-size: 14px;">Налично в: <strong style="font-family: 'OpenSansBold'">{{ implode(', ', $av) }}</strong></p>
    </div>
    @endif
</div>
