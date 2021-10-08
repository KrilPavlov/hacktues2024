{{--<a href="{{ route('items.show', $item->url) }}" id="item{{ $item->id }}" class="item {{ $listType == 1 ? 'list' : '' }}">--}}
<a href="javascript:;" id="item{{ $item->id }}" class="item {{ $listType == 1 ? 'list' : '' }}">
    @if(isset($count))
        <meta itemprop="position" content="{{ $count }}">
    @endif
    @if($listType == 1)
        <div class="img">
    @endif
        @if($item->hasPromo())
            <div class="promotion">-{{ $item->getPromoPercent() }}<sub>%</sub></div>
            <div class="label"><span class="promo">намален</span></div>
        @endif
        <img width="244px" height="244px" alt="{{ $alt }}" title="{{ $alt }} - MaxAuto24.com" itemprop="image" class="lazy" src="{{ $item->getImagePath() }}" style="">
    @if($listType == 1)
        </div>
    @endif
    <div class="info">
        <div class="name" itemprop="name">{!! $item->name !!}</div>
        <p>Номер на артикул: <strong>{{ $item->code }}</strong></p>
        <p>ID: <strong>{{ $item->id }}</strong></p>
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
        {!! $item->getStatusBadgeHtml() !!}
    </div>
    {!! $item->getRatingHtml() !!}
    <div class="cleall"></div>
    <div class="buy" data-id="{{ $item->id }}" data-name="{{ $item->name }}" data-price="{{ $item->getFinalPrice() }}">Закупи</div>
</a>
