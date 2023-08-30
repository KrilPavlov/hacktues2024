<section class="other" itemscope="" itemtype="http://schema.org/ItemList">
    <span class="count">
            <div class="title">
                <strong>Актуални</strong> предложения
            </div><br>
            <br>
            @foreach($items as $item)
            <a href="{{ route('items.show', $item->url) }}" id="item{{ $item->id }}" class="item list">
                <meta itemprop="position" content="{{ $loop->iteration }}">
                <div class="img">
                    @if($item->hasPromo())
                        <div class="promotion">-{{ $item->getPromoPercent() }}<sub>%</sub></div>
                    @endif
                    @if(!empty($item->getLabelsHtml()))
                        <div class="label">
                            {!! $item->getLabelsHtml() !!}
                        </div>
                    @endif
                    <img width="244px" height="244px" alt="{{ $item->name }}" title="{{ $item->name }} - MaxAuto24.com" itemprop="image" class="lazy" src="{{ $item->getImagePath() }}">
                </div>
                <div class="info">
                    <div class="name" itemprop="name">{!! $item->name !!}</div>
                    <p>Номер на артикул: <strong>{{ $item->code }}</strong></p>
                </div>
                <div class="descrition">{!! $item->getTextCutted() !!}</div>
                <div class="price">
                    {{ $item->getFinalPrice() }}<sub> лв.</sub>
                    @if($item->hasPromo())
                        <p>Вие спестявате <strong style="color:#c30027">{{ $item->getPromoDifference() }} лв.</strong></p>
                    @endif
                </div>
                <div class="status">
                    {!! $item->getStatusBadgeHtml() !!}
                </div>
                {!! $item->getRatingHtml() !!}
                <div class="cleall"></div>
                <div class="buy" data-id="{{ $item->id }}" data-name="{{ $item->name }}" data-price="{{ $item->getFinalPrice() }}">Разгледай</div>
            </a>
            @endforeach
        </span>
</section>
