@foreach ($homeProductSliders as $homeProductSlider)
<section id="products-slider" style="margin-bottom: 20px;">
    <div class="container">
        <h2 style="background-color: #c50026; font-size: 3.5rem !important; color: #fff !important; padding: 1rem 2.5rem; text-transform: none;">
            {{ $homeProductSlider->title }}
        </h2>
        <div class="row row-col-padding mt-5">
            <div class="js-slider-products">
                @foreach ($homeProductSlider->getItems() as $item)
                    <div>
                        <div class="item {{$item->hasFreeDelivery() ? 'free-shipping' : ''}}">
                            <a href="{{ route('items.show', $item->url) }}" >
                            <img width="244px" height="244px" alt="{{ $item->name }}"
                                 title="{{ $item->name }} - MaxAuto24.com" itemprop="image"
                                 class="lazy" src="{{ $item->getImagePath() }}" style="">
                            </a>
                            <a href="{{ route('items.show', $item->url) }}" class="info">
                                <div class="name" itemprop="name">{!! $item->name !!}</div>
                                <p>Номер на артикул: <strong>{{ $item->code }}</strong></p>
                            </a>
                            @if($homeProductSlider->show_quantity)
                            <div class="status">
                                {!! $item->getStatusBadgeHtml() !!}
                            </div>
                            @endif
                            @if($homeProductSlider->show_price)
                                <div class="price">
                                    @if($item->hasPromo())
                                        <span class="old-price">{{ number_format($item->price, 2) }}лв. / {{convertInEur($item->price)}}</span>
                                        <span class="new-price">{{ number_format($item->getFinalPrice(), 2) }} лв. / {{convertInEur($item->getFinalPrice())}}</span>
                                        <p class="saving-m">Вие спестявате: <span>{{ $item->getPromoDifference() }} лв. / {{$item->getPromoDifference('EUR')}}</span> </p>
                                    @else
                                        <span class="price" style="font-size: 20px; font-weight: bold">{{ number_format($item->price, 2) }} лв. / {{convertInEur($item->price)}}</span>
                                    @endif
                                </div>
                            @endif
                            <div class="cleall"></div>
                            @if($homeProductSlider->show_view_btn)
                                <div class="btn-cont-item">
                                    <a class="primary-btn" href="{{ route('items.show', $item->url) }}">Разгледай</a>
                                </div>
                                <div class="cleall"></div>
                            @endif
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
</section>
 @endforeach
