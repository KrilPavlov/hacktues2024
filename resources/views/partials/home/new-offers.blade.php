<section id="new-offers">
    <div class="container">
        <div class="header-section">
            <h2 class="h1">НОВИ <span>ПРОДУКТИ</span></h2>
            <p>РАЗГЛЕДАЙТЕ НАШИТЕ СПЕЦИАЛНИ ПРЕДЛОЖЕНИЯ НА ПРИЯТЕЛСКИ ЦЕНИ</p>
        </div>
        <div class="row row-col-padding">
            @foreach($items as $item)
                <div class="col-lg-3 col-md-6 col-sm-6">
                    <div class="item-container ">
                        <div class="img-cont">
                            <a href="{{ route('items.show', ['item' => $item->url]) }}">
                            <img src="{{ $item->getImagePath() }}" alt="{!! $item->name !!}">
                            </a>
                            @if(!isB2b())
                                @if($item->hasPromo())
                                <span class="label">-{{ $item->getPromoPercent() }}%</span>
                                @endif
                            @endif
                            <a class="title" href="{{ route('items.show', ['item' => $item->url]) }}">{!! $item->name !!}</a>
                        </div>
                        <div class="price-cont">
                            @if(isB2b())
                                <span class="new-price">{{ $item->getFinalValue(true) }} {!! getCurrencySymbol() !!}</span>
                            @else
                                @if($item->hasPromo())
                                    <span class="old-price">{{ number_format($item->price, 2) }}лв. / {{convertInEur($item->price)}}</span>
                                    <span class="new-price">{{ number_format($item->getFinalPrice(), 2) }} лв. / {{convertInEur($item->getFinalPrice())}}</span>
                                    <p class="saving-m">Вие спестявате: <span>{{ $item->getPromoDifference() }} лв. / {{getPromoDifference('EUR')}} </span> </p>
                                @else
                                    <span class="price">{{ number_format($item->price, 2) }} лв. / {{convertInEur($item->price)}}</span>
                                @endif
                            @endif
                                {!! $item->getStatusHtml() !!}
                        </div>
                        <div class="btn-cont">
                            <a class="primary-btn" href="{{ route('items.show', ['item' => $item->url]) }}">Разгледай</a>
                            @if(isB2b())
                                @if(!$item->hasColors() && !$item->hasTypes() && $item->canOrderSingle())
                                    <a class="primary-btn outline" href="javascript:;" @click="addToCart('{{ route('cart.add', $item->url) }}')">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="20.985" height="20.985" viewBox="0 0 20.985 20.985">
                                            <path id="Path_38" data-name="Path 38" d="M6.3,16.788a2.1,2.1,0,1,0,2.1,2.1A2.1,2.1,0,0,0,6.3,16.788ZM0,0V2.1H2.1l3.777,7.974L4.407,12.591A3.728,3.728,0,0,0,4.2,13.64a2.1,2.1,0,0,0,2.1,2.1H18.886v-2.1H6.715a.226.226,0,0,1-.21-.21v-.1l.944-1.784h7.764A1.914,1.914,0,0,0,17,10.492l3.777-6.82a.578.578,0,0,0,.21-.525A.991.991,0,0,0,19.935,2.1H4.407L3.462,0ZM16.788,16.788a2.1,2.1,0,1,0,2.1,2.1A2.1,2.1,0,0,0,16.788,16.788Z" fill="var(--primary)" />
                                        </svg>
                                    </a>
                                @endif
                            @else
                                @if($item->quantity > 0)
                                    @if(!$item->hasColors() && !$item->hasTypes())
                                    <a class="primary-btn outline" href="javascript:;" @click="addToCart('{{ route('cart.add', $item->url) }}')">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="20.985" height="20.985" viewBox="0 0 20.985 20.985">
                                            <path id="Path_38" data-name="Path 38" d="M6.3,16.788a2.1,2.1,0,1,0,2.1,2.1A2.1,2.1,0,0,0,6.3,16.788ZM0,0V2.1H2.1l3.777,7.974L4.407,12.591A3.728,3.728,0,0,0,4.2,13.64a2.1,2.1,0,0,0,2.1,2.1H18.886v-2.1H6.715a.226.226,0,0,1-.21-.21v-.1l.944-1.784h7.764A1.914,1.914,0,0,0,17,10.492l3.777-6.82a.578.578,0,0,0,.21-.525A.991.991,0,0,0,19.935,2.1H4.407L3.462,0ZM16.788,16.788a2.1,2.1,0,1,0,2.1,2.1A2.1,2.1,0,0,0,16.788,16.788Z" fill="var(--primary)" />
                                        </svg>
                                    </a>
                                    @endif
                                @endif
                            @endif
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
    </div>
</section>
