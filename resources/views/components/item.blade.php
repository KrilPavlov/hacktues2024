
<a href="{{ route('items.show', $item->url) }}" id="item{{ $item->id }}" class="item {{$item->hasFreeDelivery() ? 'free-shipping' : ''}} {{ $item->hasBlackFridayBadge() ? 'black-friday-offer' : '' }} {{ $listType == 1 ? 'list' : '' }} {{$item->getStatusClassName() ? ('item-status-' . $item->getStatusClassName()) : ''}}">
    @if(isset($count))
    <meta itemprop="position" content="{{ $count }}">
    @endif
    @if($listType == 1)
    <div class="img">
    @endif
        @if(!isB2b())
            @if($item->hasPromo())
            <div class="promotion">-{{ $item->getPromoPercent() }}<sub>%</sub></div>
            @endif
            @if(!empty($item->getLabelsHtml()))
            <div class="label">
                {!! $item->getLabelsHtml() !!}
            </div>
            @endif
        @endif
        <img width="244px" height="244px" alt="{{ $item->name }}" title="{{ $item->name }} - MaxAuto24.com" itemprop="image" class="lazy" src="{{ $item->getImagePath() }}" style="">
    @if($listType == 1)
    </div>
    @endif
    <div class="info">
        <div class="name" itemprop="name">{!! $item->name !!}</div>
        <p>Номер на артикул: <strong>{{ $item->code }}</strong></p>
    </div>
    {{-- @if($listType == 1)
    <div class="descrition">{!! $item->getTextCutted() !!}</div>
    @endif --}} 
    <div class="price">
        @if(isB2b())
        
            @if($item->getStatusClassName() == 'exhausted')
                Изчерпан
            @else
                @if(Cookie::get('show-discounts') && Auth::user()->percentage)
                    <span class="new-price">{{ $item->getFinalPriceB2b(false) }} лв. / {{convertInEur($item->getFinalPriceB2b(false))}}</span>
                    <span class="old-price">{{ $item->getFinalValue(false) }} лв. / {{convertInEur($item->getFinalValue(false))}}</span>
                    <p class="saving-m">Вие спестявате: <span>{{ $item->getDifferenceB2b(false) }} лв. / {{convertInEur($item->getDifferenceB2b(false))}}</span> </p>
                @else
                    <span class="price">{{ $item->getFinalValue(false) }} лв. / {{convertInEur($item->getFinalValue(false))}}</span>
                @endif
            @endif
        @else

            @if($item->quantity < 1)
                Изчерпан
            @else

            @if($item->hasPromo())
                <span class="old-price">{{ number_format($item->price, 2) }} лв. / {{convertInEur($item->price)}} </span>
                <span class="new-price">{{ number_format($item->getFinalPrice(), 2) }} лв. / {{convertInEur($item->getFinalPrice())}}</span>
                <p class="saving-m">Вие спестявате: <span>{{ $item->getPromoDifference() }} лв. / {{convertInEur($item->getPromoDifference())}}</span> </p>
            @else
                <span class="price">{{ number_format($item->price, 2) }} лв. / {{convertInEur($item->price)}}</span>
            @endif

                <!-- {{ $item->getFinalPrice() }}<sub> {!! getCurrencySymbol() !!}</sub>
                @if($item->hasPromo())
                    <p>Вие спестявате <strong style="color:#c30027">{{ $item->getPromoDifference() }} {!! getCurrencySymbol() !!}</strong></p>
                @endif -->

            @endif

        @endif
    </div>
    <div class="d-flex justify-content-between align-items-center">
        <div class="status">
            {!! $item->getStatusBadgeHtml() !!}
        </div>
        {!! $item->getRatingHtml() !!}
   </div>
    <div class="cleall"></div>
    <div class="btn-cont-item">
        <button class="primary-btn" href="{{ route('items.show', $item->url) }}">Разгледай</button>
        @if(!isB2b())
            @auth
                @if (Auth::user()->favoriteItems->contains($item))
                    <button type="button"  rev="{{ $item->id }}" class="like yes"><x-icons.heart-full /></button>
                @else
                    <button type="button"  rev="{{ $item->id }}" class="like no"><x-icons.heart /></button>
                @endif
            @endauth
        @endif
        @if(isB2b() && $item->canOrderSingle() && !$item->hasVariants())
        {{-- @if($item->getCartonQuantity())
        @dd($item->getCartonQuantity())
        @endif --}}
            <button class="b2b add-to-cart" title="Добави в количката" dir="{{ $item->id }}" data-name="{{ $item->name }}"  @click.prevent="fireModal('{{ route('cart.add', $item->url) }}',
                '{{ htmlspecialchars($item->name, ENT_QUOTES) }}', 
                '{{ route('api.get-qty', $item->url) }}', 
                '{{$item->getFinalPriceB2b(false)}}', 
                '{{$item->getDiscountPercentage()}}%', 
                '{{$item->hasCartonDiscount()}}', 
                '{{(int) $item->getCartonQuantity()}}', 
                '{{$item->getCartonDiscountValue()}}')">
                <svg id="cart" xmlns="http://www.w3.org/2000/svg" width="15.503" height="14.906" viewBox="0 0 15.503 14.906">
                    <g id="Group_80" data-name="Group 80" transform="translate(0 0)">
                        <g id="Group_79" data-name="Group 79" transform="translate(0 0)">
                        <path id="Path_34" data-name="Path 34" d="M15.4,11.8a.447.447,0,0,0-.349-.168H3.154l-.333-1.442a.447.447,0,0,0-.436-.347H.447a.447.447,0,0,0,0,.894H2.029l2.259,9.79a.447.447,0,0,0,.436.347h8.96a.447.447,0,1,0,0-.894H5.08l-.344-1.491h8.978a.447.447,0,0,0,.436-.349l1.342-5.963A.447.447,0,0,0,15.4,11.8ZM13.356,17.6H4.53L3.36,12.529H14.5Z" transform="translate(0 -9.846)" fill="#fff"/>
                        </g>
                    </g>
                    <g id="Group_82" data-name="Group 82" transform="translate(4.919 11.627)">
                        <g id="Group_81" data-name="Group 81">
                        <path id="Path_35" data-name="Path 35" d="M164.1,393.846a1.64,1.64,0,1,0,1.64,1.64A1.642,1.642,0,0,0,164.1,393.846Zm0,2.385a.745.745,0,1,1,.745-.745A.746.746,0,0,1,164.1,396.231Z" transform="translate(-162.461 -393.846)" fill="#fff"/>
                        </g>
                    </g>
                    <g id="Group_84" data-name="Group 84" transform="translate(10.285 11.627)">
                        <g id="Group_83" data-name="Group 83">
                        <path id="Path_36" data-name="Path 36" d="M341.332,393.846a1.64,1.64,0,1,0,1.64,1.64A1.642,1.642,0,0,0,341.332,393.846Zm0,2.385a.745.745,0,1,1,.745-.745A.746.746,0,0,1,341.332,396.231Z" transform="translate(-339.692 -393.846)" fill="#fff"/>
                        </g>
                    </g>
                </svg>
            </button>
        @endif
    </div>
    @if(isB2b())
        <div class="btn-cont-item btn-cont-item--like">
            @if (Auth::user()->favoriteItems->contains($item))
                <button type="button" rev="{{ $item->id }}" class="like yes like--b2b"><x-icons.heart-full /> <span> Продуктът е харесан</span></button>
            @else
                <button type="button" rev="{{ $item->id }}" class="like no like--b2b"><x-icons.heart /> <span>Харесай продукта</span></button>
            @endif
        </div>
    @endif
    <div class="cleall"></div>
</a>