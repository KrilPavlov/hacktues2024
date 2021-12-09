<a href="{{ route('items.show', $item->url) }}" id="item{{ $item->id }}" class="item {{ $listType == 1 ? 'list' : '' }}">
    @if(isset($count))
        <meta itemprop="position" content="{{ $count }}">
    @endif
    @if($listType == 1)
        <div class="img">
    @endif
        @if($item->hasPromo())
            <div class="promotion">-{{ $item->getPromoPercent() }}<sub>%</sub></div>
        @endif
        @if(!empty($item->getLabelsHtml()))
            <div class="label">
                {!! $item->getLabelsHtml() !!}
            </div>
        @endif
        <img width="244px" height="244px" alt="{{ $alt }}" title="{{ $alt }} - MaxAuto24.com" itemprop="image" class="lazy" src="{{ $item->getImagePath() }}" style="">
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
        {{ $item->getFinalPrice() }}<sub> лв.</sub>
        @if($item->hasPromo())
            <p>Вие спестявате <strong>{{ $item->getPromoDifference() }} лв.</strong></p>
        @endif
    </div>
    <div class="status">
        @if($item->status_delivery_on_request)
            <em class="available"></em>доставка по заявка
        @else
            {!! $item->getStatusBadgeHtml() !!}
        @endif
    </div>
    {!! $item->getRatingHtml() !!}
    <div class="cleall"></div>
    <div class="buy" data-id="{{ $item->id }}" data-name="{{ $item->name }}" data-price="{{ $item->getFinalPrice() }}">Закупи</div>
</a>
