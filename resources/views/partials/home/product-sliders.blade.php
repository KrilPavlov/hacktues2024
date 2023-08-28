 @foreach ($homeProductSliders as $homeProductSlider)
<section id="products-slider" style="display: none;">
    <div class="container">
        <h2 style="background-color: #c50026; font-size: 3.5rem !important; color: #fff !important; padding: 1rem 2.5rem; text-transform: none;">
            {{ $homeProductSlider->title }}
        </h2>
        <div class="row row-col-padding mt-5">
            <div class="js-slider-products">
                @foreach ($homeProductSlider->getItems() as $item)
                    <div>
                        <a href="{{ route('items.show', $item->url) }}" class="item ">
                            <img width="244px" height="244px" alt="{{ $item->name }}"
                                 title="{{ $item->name }} - MaxAuto24.com" itemprop="image"
                                 class="lazy" src="{{ $item->getImagePath() }}" style="">
                            <div class="info">
                                <div class="name" itemprop="name">{!! $item->name !!}</div>
                                <p>Номер на артикул: <strong>{{ $item->code }}</strong></p>
                            </div>
                            <div class="price">
                                @if($homeProductSlider->show_price)
                                    <span class="price" style="font-size: 20px font-weight: bold">{{ $item->getFinalValue(true) }} {!! getCurrencySymbol(Cookie::get('currency')) !!}</span>
                                @endif
                            </div>
                            @if($homeProductSlider->show_quantity)
                                <div class="status">
                                    {!! $item->getStatusBadgeHtml() !!}
                                </div>
                            @endif
                            {!! $item->getRatingHtml() !!}
                            <div class="cleall"></div>
                            <div class="btn-cont-item">
                                @if($homeProductSlider->show_view_btn)
                                    <a class="primary-btn" href="{{ route('items.show', $item->url) }}">Разгледай</a>
                                @endif
                            </div>
                            <div class="cleall"></div>
                        </a>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
</section>
 @endforeach

