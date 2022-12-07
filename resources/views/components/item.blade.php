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
    @if($listType == 1)
    <div class="descrition">{!! $item->getTextCutted() !!}</div>
    @endif
    <div class="price">
        @if(isB2b())
            {{ $item->getFinalValue(true) }}<sub> {!! getCurrencySymbol(Cookie::get('currency')) !!}</sub>
        @else
            @if($item->quantity < 1 && $item->hide_price_when_out_of_stock)
                Изчерпан
            @else
                {{ $item->getFinalPrice() }}<sub> {!! getCurrencySymbol(Cookie::get('currency')) !!}</sub>
                @if($item->hasPromo())
                    <p>Вие спестявате <strong style="color:#c30027">{{ $item->getPromoDifference() }} {!! getCurrencySymbol(Cookie::get('currency')) !!}</strong></p>
                @endif
            @endif

        @endif
    </div>
    <div class="status">
        {!! $item->getStatusBadgeHtml() !!}
    </div>
    {!! $item->getRatingHtml() !!}
    <div class="cleall"></div>
    <div class="btn-cont-item">
        <button class="primary-btn" href="{{ route('items.show', $item->url) }}">Разгледай</button>
    </div>
    <div class="cleall"></div>
</a>

