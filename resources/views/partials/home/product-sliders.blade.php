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
                                @php
                                    $hasPromo = $item->hasPromo();
                                    $price = number_format($item->price, 2);
                                    $priceEur = convertInEur($item->price);

                                    $finalPrice = $hasPromo ? number_format($item->getFinalPrice(), 2) : null;
                                    $finalPriceEur = $hasPromo ? convertInEur($item->getFinalPrice()) : null;

                                    $savingBGN = $hasPromo ? $item->getPromoDifference() : null;
                                    $savingEUR = $hasPromo ? $item->getPromoDifference('EUR') : null;
                                @endphp
                                <div class="price">
                                    @if($hasPromo)
                                        <span class="old-price">{{ $price }} лв. / {{ $priceEur }}</span>
                                        <span class="new-price">{{ $finalPrice }} лв. / {{ $finalPriceEur }}</span>
                                        <p class="saving-m">Вие спестявате: <span>{{ $savingBGN }} лв. / {{$savingEUR}}</span> </p>
                                    @else
                                        <span class="price" style="font-size: 20px; font-weight: bold">{{ $price }} лв. / {{$priceEur}}</span>
                                    @endif
                                </div>
                            @endif
                            <div class="cleall"></div>
                            @if($homeProductSlider->show_view_btn)
                                <div class="btn-cont-item">
                                    <a class="primary-btn" href="{{ route('items.show', $item->url) }}">Разгледай</a>
                                    @if(!isB2b())
                                        @auth
                                            @if (Auth::user()->favoriteItems->contains($item))
                                                <button type="button" onclick="event.stopPropagation();" rev="{{ $item->id }}" class="like yes"><x-icons.heart-full /></button>
                                            @else
                                                <button type="button" onclick="event.stopPropagation();" rev="{{ $item->id }}" class="like no"><x-icons.heart /></button>
                                            @endif
                                        @endauth
                                    @endif
                                </div>
                                @if(isB2b())
                                    <div class="btn-cont-item btn-cont-item--like mt-3">
                                        @if (Auth::user()->favoriteItems->contains($item))
                                            <button type="button" onclick="event.stopPropagation();" rev="{{ $item->id }}" class="like yes like--b2b"><x-icons.heart-full /> <span> Продуктът е харесан</span></button>
                                        @else
                                            <button type="button" onclick="event.stopPropagation();" rev="{{ $item->id }}" class="like no like--b2b"><x-icons.heart /> <span>Харесай продукта</span></button>
                                        @endif
                                    </div>
                                @endif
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
