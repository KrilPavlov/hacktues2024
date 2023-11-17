<a href="{{ route('items.show', $item->url) }}" id="item{{ $item->id }}" class="item {{ $listType == 1 ? 'list' : '' }}">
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
            @if(Cookie::get('show-discounts') && Auth::user()->percentage)
                <span class="new-price">{{ $item->getFinalPriceB2b(true) }} {!! getCurrencySymbol(Cookie::get('currency')) !!}</span>
                <span class="old-price">{{ $item->getFinalValue(true) }} {!! getCurrencySymbol(Cookie::get('currency')) !!}</span>
                <p class="saving-m">Вие спестявате: <span>{{ $item->getDifferenceB2b(true) }} {!! getCurrencySymbol(Cookie::get('currency')) !!}</span> </p>
            @else
                <span class="price">{{ $item->getFinalValue(true) }} {!! getCurrencySymbol(Cookie::get('currency')) !!}</span>
            @endif
        @else

            @if($item->quantity < 1)
                Изчерпан
            @else

            @if($item->hasPromo())
                <span class="old-price">{{ number_format($item->price, 2) }}лв. </span>
                <span class="new-price">{{ number_format($item->promo, 2) }} лв.</span>
                <p class="saving-m">Вие спестявате: <span>{{ $item->getPromoDifference() }} лв.</span> </p>
            @else
                <span class="price">{{ number_format($item->price, 2) }} лв.</span>
            @endif

                <!-- {{ $item->getFinalPrice() }}<sub> {!! getCurrencySymbol(Cookie::get('currency')) !!}</sub>
                @if($item->hasPromo())
                    <p>Вие спестявате <strong style="color:#c30027">{{ $item->getPromoDifference() }} {!! getCurrencySymbol(Cookie::get('currency')) !!}</strong></p>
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
    </div>
    <div class="cleall"></div>
</a>
