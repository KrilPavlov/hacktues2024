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
        @if(Auth::check() && Auth::user()->isB2b() && Cookie::has('b2b-prices'))
            <div class="not-b2b"><strong>{{ $item->getFinalPrice() }}лв.</strong><span> Цена на дребно</span></div>
            {{ $item->getFinalPriceB2b() }}<sub> лв.</sub> 
        @else
            {{ $item->getFinalPrice() }}<sub> лв.</sub>
        @endif
        @if($item->hasPromo())
            <p>Вие спестявате <strong style="color:#c30027" >{{ $item->getPromoDifference() }} лв.</strong></p>
        @endif
    </div>
    <div class="status">
        {!! $item->getStatusBadgeHtml() !!}
    </div>
    {!! $item->getRatingHtml() !!}
    <div class="cleall"></div>
    <div class="btn-cont">
    </div>
    <div class="buy" data-id="{{ $item->id }}" data-name="{{ $item->name }}" data-price="{{ $item->getFinalPrice() }}">Разгледай</div>
</a>
