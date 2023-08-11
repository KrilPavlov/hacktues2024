{{-- @foreach ($homeProductSliders as $homeProductSlider) --}}
<section id="products-slider">
    <div class="container">
        {{-- <div class="header-section">
                <h2
                    style="background-color: #c50026; font-size: 3.5rem !important; color: #fff !important; padding: 1rem 2.5rem; text-transform: none;">
                    {{ $homeProductSlider->title }}</h2>
            </div> --}}
        <h2
            style="background-color: #c50026; font-size: 3.5rem !important; color: #fff !important; padding: 1rem 2.5rem; text-transform: none;">
            Гумени стелки</h2>
        <div class="row row-col-padding mt-5">
            {{-- @foreach ($homeProductSlider->getItems() as $item)
                    <div class="col-lg-3 col-md-6 col-sm-6">
                        <div class="item-container">
                            <div class="img-cont">
                                <a href="{{ route('items.show', ['item' => $item->url]) }}">
                                    <img src="{{ $item->getImagePath() }}" alt="{!! $item->name !!}">
                                    @if ($item->hasPromo())
                                        <span class="label">-{{ $item->getPromoPercent() }}%</span>
                                    @endif
                                </a>
                            </div>
                            <a class="title" href="{{ route('items.show', ['item' => $item->url]) }}">{!! $item->name !!}</a>
                            <div class="price-cont">
                            @if ($homeProductSlider->show_price)
                                @if ($item->hasPromo())
                                    <span class="old-price">{{ number_format($item->price, 2) }}лв. </span>
                                    <span class="new-price">{{ number_format($item->promo, 2) }} лв.</span>
                                    <p class="saving-m">Вие спестявате: <span>{{ $item->getPromoDifference() }} лв.</span> </p>
                                @else
                                    <span class="price">{{ number_format($item->price, 2) }} лв.</span>
                                @endif
                            @endif
                            @if ($homeProductSlider->show_quantity)
                                {!! $item->getStatusHtml() !!}
                            @endif
                            </div>
                            <div class="btn-cont">
                                @if ($homeProductSlider->show_view_btn)
                                    <a class="primary-btn" href="{{ route('items.show', ['item' => $item->url]) }}">Разгледай</a>
                                @endif
                                @if ($item->quantity > 0)
                                    @if (!$item->hasColors() && !$item->hasTypes())
                                        <a class="primary-btn outline" href="javascript:;" @click="addToCart('{{ route('cart.add', $item->url) }}')">
                                            <svg xmlns="http://www.w3.org/2000/svg" width="20.985" height="20.985" viewBox="0 0 20.985 20.985">
                                                <path id="Path_38" data-name="Path 38" d="M6.3,16.788a2.1,2.1,0,1,0,2.1,2.1A2.1,2.1,0,0,0,6.3,16.788ZM0,0V2.1H2.1l3.777,7.974L4.407,12.591A3.728,3.728,0,0,0,4.2,13.64a2.1,2.1,0,0,0,2.1,2.1H18.886v-2.1H6.715a.226.226,0,0,1-.21-.21v-.1l.944-1.784h7.764A1.914,1.914,0,0,0,17,10.492l3.777-6.82a.578.578,0,0,0,.21-.525A.991.991,0,0,0,19.935,2.1H4.407L3.462,0ZM16.788,16.788a2.1,2.1,0,1,0,2.1,2.1A2.1,2.1,0,0,0,16.788,16.788Z" fill="var(--primary)" />
                                            </svg>
                                        </a>
                                    @endif
                                @endif
                            </div>
                        </div>
                    </div>
                @endforeach --}}


            
            
            <div class="js-slider-products">
                {{-- <a href="" class="item ">
                        <img width="244px" height="244px" alt="Гумени стелки RizLine за Hyundai Sonata 2014-2019"
                            title="Гумени стелки RizLine за Hyundai Sonata 2014-2019 - MaxAuto24.com" itemprop="image"
                            class="lazy" src="https://maxauto24.com/Images/Items/Medium/45038.jpg" style="">
                        <div class="info">
                            <div class="name" itemprop="name">Гумени стелки RizLine за Hyundai Sonata 2014-2019</div>
                            <p>Номер на артикул: <strong>5151271</strong></p>
                        </div>
                        <div class="price">
                            <span class="price" style="font-size: 20px font-weight: bold">64.99 лв.</span>
                        </div>
                        <div class="status">
                            <em class="available"></em>в наличност
                        </div>
                        <div class="reating"><em class="null"></em><em class="null"></em><em class="null"></em><em
                                class="null"></em><em class="null"></em></div>
                        <div class="cleall"></div>
                        <div class="btn-cont-item">
                            <button class="primary-btn"
                                href="https://maxauto24.com/pr-gumeni-stelki-rizline-za-hyundai-sonata-2014-2019">Разгледай</button>
                        </div>
                        <div class="cleall"></div>
                    </a> --}}
                <div>
                    <a href="" class="item ">
                        <img width="244px" height="244px" alt="Гумени стелки RizLine за Hyundai Sonata 2014-2019"
                            title="Гумени стелки RizLine за Hyundai Sonata 2014-2019 - MaxAuto24.com" itemprop="image"
                            class="lazy" src="https://maxauto24.com/Images/Items/Medium/45038.jpg" style="">
                        <div class="info">
                            <div class="name" itemprop="name">Гумени стелки RizLine за Hyundai Sonata 2014-2019</div>
                            <p>Номер на артикул: <strong>5151271</strong></p>
                        </div>
                        <div class="price">
                            <span class="price" style="font-size: 20px font-weight: bold">64.99 лв.</span>
                        </div>
                        <div class="status">
                            <em class="available"></em>в наличност
                        </div>
                        <div class="reating"><em class="null"></em><em class="null"></em><em class="null"></em><em
                                class="null"></em><em class="null"></em></div>
                        <div class="cleall"></div>
                        <div class="btn-cont-item">
                            <button class="primary-btn"
                                href="https://maxauto24.com/pr-gumeni-stelki-rizline-za-hyundai-sonata-2014-2019">Разгледай</button>
                        </div>
                        <div class="cleall"></div>
                    </a>
                </div>
                <div>
                    <a href="" class="item ">
                        <img width="244px" height="244px" alt="Гумени стелки RizLine за Hyundai Sonata 2014-2019"
                            title="Гумени стелки RizLine за Hyundai Sonata 2014-2019 - MaxAuto24.com" itemprop="image"
                            class="lazy" src="https://maxauto24.com/Images/Items/Medium/45038.jpg" style="">
                        <div class="info">
                            <div class="name" itemprop="name">Гумени стелки RizLine за Hyundai Sonata 2014-2019</div>
                            <p>Номер на артикул: <strong>5151271</strong></p>
                        </div>
                        <div class="price">
                            <span class="price" style="font-size: 20px font-weight: bold">64.99 лв.</span>
                        </div>
                        <div class="status">
                            <em class="available"></em>в наличност
                        </div>
                        <div class="reating"><em class="null"></em><em class="null"></em><em class="null"></em><em
                                class="null"></em><em class="null"></em></div>
                        <div class="cleall"></div>
                        <div class="btn-cont-item">
                            <button class="primary-btn"
                                href="https://maxauto24.com/pr-gumeni-stelki-rizline-za-hyundai-sonata-2014-2019">Разгледай</button>
                        </div>
                        <div class="cleall"></div>
                    </a>
                </div>
                <div>
                    <a href="" class="item ">
                        <img width="244px" height="244px" alt="Гумени стелки RizLine за Hyundai Sonata 2014-2019"
                            title="Гумени стелки RizLine за Hyundai Sonata 2014-2019 - MaxAuto24.com" itemprop="image"
                            class="lazy" src="https://maxauto24.com/Images/Items/Medium/45038.jpg" style="">
                        <div class="info">
                            <div class="name" itemprop="name">Гумени стелки RizLine за Hyundai Sonata 2014-2019</div>
                            <p>Номер на артикул: <strong>5151271</strong></p>
                        </div>
                        <div class="price">
                            <span class="price" style="font-size: 20px font-weight: bold">64.99 лв.</span>
                        </div>
                        <div class="status">
                            <em class="available"></em>в наличност
                        </div>
                        <div class="reating"><em class="null"></em><em class="null"></em><em class="null"></em><em
                                class="null"></em><em class="null"></em></div>
                        <div class="cleall"></div>
                        <div class="btn-cont-item">
                            <button class="primary-btn"
                                href="https://maxauto24.com/pr-gumeni-stelki-rizline-za-hyundai-sonata-2014-2019">Разгледай</button>
                        </div>
                        <div class="cleall"></div>
                    </a>
                </div>
                <div>
                    <a href="" class="item ">
                        <img width="244px" height="244px" alt="Гумени стелки RizLine за Hyundai Sonata 2014-2019"
                            title="Гумени стелки RizLine за Hyundai Sonata 2014-2019 - MaxAuto24.com" itemprop="image"
                            class="lazy" src="https://maxauto24.com/Images/Items/Medium/45038.jpg" style="">
                        <div class="info">
                            <div class="name" itemprop="name">Гумени стелки RizLine за Hyundai Sonata 2014-2019</div>
                            <p>Номер на артикул: <strong>5151271</strong></p>
                        </div>
                        <div class="price">
                            <span class="price" style="font-size: 20px font-weight: bold">64.99 лв.</span>
                        </div>
                        <div class="status">
                            <em class="available"></em>в наличност
                        </div>
                        <div class="reating"><em class="null"></em><em class="null"></em><em class="null"></em><em
                                class="null"></em><em class="null"></em></div>
                        <div class="cleall"></div>
                        <div class="btn-cont-item">
                            <button class="primary-btn"
                                href="https://maxauto24.com/pr-gumeni-stelki-rizline-za-hyundai-sonata-2014-2019">Разгледай</button>
                        </div>
                        <div class="cleall"></div>
                    </a>
                </div>
                <div>
                    <a href="" class="item ">
                        <img width="244px" height="244px" alt="Гумени стелки RizLine за Hyundai Sonata 2014-2019"
                            title="Гумени стелки RizLine за Hyundai Sonata 2014-2019 - MaxAuto24.com" itemprop="image"
                            class="lazy" src="https://maxauto24.com/Images/Items/Medium/45038.jpg" style="">
                        <div class="info">
                            <div class="name" itemprop="name">Гумени стелки RizLine за Hyundai Sonata 2014-2019</div>
                            <p>Номер на артикул: <strong>5151271</strong></p>
                        </div>
                        <div class="price">
                            <span class="price" style="font-size: 20px font-weight: bold">64.99 лв.</span>
                        </div>
                        <div class="status">
                            <em class="available"></em>в наличност
                        </div>
                        <div class="reating"><em class="null"></em><em class="null"></em><em class="null"></em><em
                                class="null"></em><em class="null"></em></div>
                        <div class="cleall"></div>
                        <div class="btn-cont-item">
                            <button class="primary-btn"
                                href="https://maxauto24.com/pr-gumeni-stelki-rizline-za-hyundai-sonata-2014-2019">Разгледай</button>
                        </div>
                        <div class="cleall"></div>
                    </a>
                </div>
                <div>
                    <a href="" class="item ">
                        <img width="244px" height="244px" alt="Гумени стелки RizLine за Hyundai Sonata 2014-2019"
                            title="Гумени стелки RizLine за Hyundai Sonata 2014-2019 - MaxAuto24.com" itemprop="image"
                            class="lazy" src="https://maxauto24.com/Images/Items/Medium/45038.jpg" style="">
                        <div class="info">
                            <div class="name" itemprop="name">Гумени стелки RizLine за Hyundai Sonata 2014-2019</div>
                            <p>Номер на артикул: <strong>5151271</strong></p>
                        </div>
                        <div class="price">
                            <span class="price" style="font-size: 20px font-weight: bold">64.99 лв.</span>
                        </div>
                        <div class="status">
                            <em class="available"></em>в наличност
                        </div>
                        <div class="reating"><em class="null"></em><em class="null"></em><em class="null"></em><em
                                class="null"></em><em class="null"></em></div>
                        <div class="cleall"></div>
                        <div class="btn-cont-item">
                            <button class="primary-btn"
                                href="https://maxauto24.com/pr-gumeni-stelki-rizline-za-hyundai-sonata-2014-2019">Разгледай</button>
                        </div>
                        <div class="cleall"></div>
                    </a>
                </div>
                <div>
                    <a href="" class="item ">
                        <img width="244px" height="244px" alt="Гумени стелки RizLine за Hyundai Sonata 2014-2019"
                            title="Гумени стелки RizLine за Hyundai Sonata 2014-2019 - MaxAuto24.com" itemprop="image"
                            class="lazy" src="https://maxauto24.com/Images/Items/Medium/45038.jpg" style="">
                        <div class="info">
                            <div class="name" itemprop="name">Гумени стелки RizLine за Hyundai Sonata 2014-2019</div>
                            <p>Номер на артикул: <strong>5151271</strong></p>
                        </div>
                        <div class="price">
                            <span class="price" style="font-size: 20px font-weight: bold">64.99 лв.</span>
                        </div>
                        <div class="status">
                            <em class="available"></em>в наличност
                        </div>
                        <div class="reating"><em class="null"></em><em class="null"></em><em class="null"></em><em
                                class="null"></em><em class="null"></em></div>
                        <div class="cleall"></div>
                        <div class="btn-cont-item">
                            <button class="primary-btn"
                                href="https://maxauto24.com/pr-gumeni-stelki-rizline-za-hyundai-sonata-2014-2019">Разгледай</button>
                        </div>
                        <div class="cleall"></div>
                    </a>
                </div><div>
                    <a href="" class="item ">
                        <img width="244px" height="244px" alt="Гумени стелки RizLine за Hyundai Sonata 2014-2019"
                            title="Гумени стелки RizLine за Hyundai Sonata 2014-2019 - MaxAuto24.com" itemprop="image"
                            class="lazy" src="https://maxauto24.com/Images/Items/Medium/45038.jpg" style="">
                        <div class="info">
                            <div class="name" itemprop="name">Гумени стелки RizLine за Hyundai Sonata 2014-2019</div>
                            <p>Номер на артикул: <strong>5151271</strong></p>
                        </div>
                        <div class="price">
                            <span class="price" style="font-size: 20px font-weight: bold">64.99 лв.</span>
                        </div>
                        <div class="status">
                            <em class="available"></em>в наличност
                        </div>
                        <div class="reating"><em class="null"></em><em class="null"></em><em class="null"></em><em
                                class="null"></em><em class="null"></em></div>
                        <div class="cleall"></div>
                        <div class="btn-cont-item">
                            <button class="primary-btn"
                                href="https://maxauto24.com/pr-gumeni-stelki-rizline-za-hyundai-sonata-2014-2019">Разгледай</button>
                        </div>
                        <div class="cleall"></div>
                    </a>
                </div><div>
                    <a href="" class="item ">
                        <img width="244px" height="244px" alt="Гумени стелки RizLine за Hyundai Sonata 2014-2019"
                            title="Гумени стелки RizLine за Hyundai Sonata 2014-2019 - MaxAuto24.com" itemprop="image"
                            class="lazy" src="https://maxauto24.com/Images/Items/Medium/45038.jpg" style="">
                        <div class="info">
                            <div class="name" itemprop="name">Гумени стелки RizLine за Hyundai Sonata 2014-2019</div>
                            <p>Номер на артикул: <strong>5151271</strong></p>
                        </div>
                        <div class="price">
                            <span class="price" style="font-size: 20px font-weight: bold">64.99 лв.</span>
                        </div>
                        <div class="status">
                            <em class="available"></em>в наличност
                        </div>
                        <div class="reating"><em class="null"></em><em class="null"></em><em class="null"></em><em
                                class="null"></em><em class="null"></em></div>
                        <div class="cleall"></div>
                        <div class="btn-cont-item">
                            <button class="primary-btn"
                                href="https://maxauto24.com/pr-gumeni-stelki-rizline-za-hyundai-sonata-2014-2019">Разгледай</button>
                        </div>
                        <div class="cleall"></div>
                    </a>
                </div><div>
                    <a href="" class="item ">
                        <img width="244px" height="244px" alt="Гумени стелки RizLine за Hyundai Sonata 2014-2019"
                            title="Гумени стелки RizLine за Hyundai Sonata 2014-2019 - MaxAuto24.com" itemprop="image"
                            class="lazy" src="https://maxauto24.com/Images/Items/Medium/45038.jpg" style="">
                        <div class="info">
                            <div class="name" itemprop="name">Гумени стелки RizLine за Hyundai Sonata 2014-2019</div>
                            <p>Номер на артикул: <strong>5151271</strong></p>
                        </div>
                        <div class="price">
                            <span class="price" style="font-size: 20px font-weight: bold">64.99 лв.</span>
                        </div>
                        <div class="status">
                            <em class="available"></em>в наличност
                        </div>
                        <div class="reating"><em class="null"></em><em class="null"></em><em class="null"></em><em
                                class="null"></em><em class="null"></em></div>
                        <div class="cleall"></div>
                        <div class="btn-cont-item">
                            <button class="primary-btn"
                                href="https://maxauto24.com/pr-gumeni-stelki-rizline-za-hyundai-sonata-2014-2019">Разгледай</button>
                        </div>
                        <div class="cleall"></div>
                    </a>
                </div><div>
                    <a href="" class="item ">
                        <img width="244px" height="244px" alt="Гумени стелки RizLine за Hyundai Sonata 2014-2019"
                            title="Гумени стелки RizLine за Hyundai Sonata 2014-2019 - MaxAuto24.com" itemprop="image"
                            class="lazy" src="https://maxauto24.com/Images/Items/Medium/45038.jpg" style="">
                        <div class="info">
                            <div class="name" itemprop="name">Гумени стелки RizLine за Hyundai Sonata 2014-2019</div>
                            <p>Номер на артикул: <strong>5151271</strong></p>
                        </div>
                        <div class="price">
                            <span class="price" style="font-size: 20px font-weight: bold">64.99 лв.</span>
                        </div>
                        <div class="status">
                            <em class="available"></em>в наличност
                        </div>
                        <div class="reating"><em class="null"></em><em class="null"></em><em class="null"></em><em
                                class="null"></em><em class="null"></em></div>
                        <div class="cleall"></div>
                        <div class="btn-cont-item">
                            <button class="primary-btn"
                                href="https://maxauto24.com/pr-gumeni-stelki-rizline-za-hyundai-sonata-2014-2019">Разгледай</button>
                        </div>
                        <div class="cleall"></div>
                    </a>
                </div><div>
                    <a href="" class="item ">
                        <img width="244px" height="244px" alt="Гумени стелки RizLine за Hyundai Sonata 2014-2019"
                            title="Гумени стелки RizLine за Hyundai Sonata 2014-2019 - MaxAuto24.com" itemprop="image"
                            class="lazy" src="https://maxauto24.com/Images/Items/Medium/45038.jpg" style="">
                        <div class="info">
                            <div class="name" itemprop="name">Гумени стелки RizLine за Hyundai Sonata 2014-2019</div>
                            <p>Номер на артикул: <strong>5151271</strong></p>
                        </div>
                        <div class="price">
                            <span class="price" style="font-size: 20px font-weight: bold">64.99 лв.</span>
                        </div>
                        <div class="status">
                            <em class="available"></em>в наличност
                        </div>
                        <div class="reating"><em class="null"></em><em class="null"></em><em class="null"></em><em
                                class="null"></em><em class="null"></em></div>
                        <div class="cleall"></div>
                        <div class="btn-cont-item">
                            <button class="primary-btn"
                                href="https://maxauto24.com/pr-gumeni-stelki-rizline-za-hyundai-sonata-2014-2019">Разгледай</button>
                        </div>
                        <div class="cleall"></div>
                    </a>
                </div><div>
                    <a href="" class="item ">
                        <img width="244px" height="244px" alt="Гумени стелки RizLine за Hyundai Sonata 2014-2019"
                            title="Гумени стелки RizLine за Hyundai Sonata 2014-2019 - MaxAuto24.com" itemprop="image"
                            class="lazy" src="https://maxauto24.com/Images/Items/Medium/45038.jpg" style="">
                        <div class="info">
                            <div class="name" itemprop="name">Гумени стелки RizLine за Hyundai Sonata 2014-2019</div>
                            <p>Номер на артикул: <strong>5151271</strong></p>
                        </div>
                        <div class="price">
                            <span class="price" style="font-size: 20px font-weight: bold">64.99 лв.</span>
                        </div>
                        <div class="status">
                            <em class="available"></em>в наличност
                        </div>
                        <div class="reating"><em class="null"></em><em class="null"></em><em class="null"></em><em
                                class="null"></em><em class="null"></em></div>
                        <div class="cleall"></div>
                        <div class="btn-cont-item">
                            <button class="primary-btn"
                                href="https://maxauto24.com/pr-gumeni-stelki-rizline-za-hyundai-sonata-2014-2019">Разгледай</button>
                        </div>
                        <div class="cleall"></div>
                    </a>
                </div><div>
                    <a href="" class="item ">
                        <img width="244px" height="244px" alt="Гумени стелки RizLine за Hyundai Sonata 2014-2019"
                            title="Гумени стелки RizLine за Hyundai Sonata 2014-2019 - MaxAuto24.com" itemprop="image"
                            class="lazy" src="https://maxauto24.com/Images/Items/Medium/45038.jpg" style="">
                        <div class="info">
                            <div class="name" itemprop="name">Гумени стелки RizLine за Hyundai Sonata 2014-2019</div>
                            <p>Номер на артикул: <strong>5151271</strong></p>
                        </div>
                        <div class="price">
                            <span class="price" style="font-size: 20px font-weight: bold">64.99 лв.</span>
                        </div>
                        <div class="status">
                            <em class="available"></em>в наличност
                        </div>
                        <div class="reating"><em class="null"></em><em class="null"></em><em class="null"></em><em
                                class="null"></em><em class="null"></em></div>
                        <div class="cleall"></div>
                        <div class="btn-cont-item">
                            <button class="primary-btn"
                                href="https://maxauto24.com/pr-gumeni-stelki-rizline-za-hyundai-sonata-2014-2019">Разгледай</button>
                        </div>
                        <div class="cleall"></div>
                    </a>
                </div><div>
                    <a href="" class="item ">
                        <img width="244px" height="244px" alt="Гумени стелки RizLine за Hyundai Sonata 2014-2019"
                            title="Гумени стелки RizLine за Hyundai Sonata 2014-2019 - MaxAuto24.com" itemprop="image"
                            class="lazy" src="https://maxauto24.com/Images/Items/Medium/45038.jpg" style="">
                        <div class="info">
                            <div class="name" itemprop="name">Гумени стелки RizLine за Hyundai Sonata 2014-2019</div>
                            <p>Номер на артикул: <strong>5151271</strong></p>
                        </div>
                        <div class="price">
                            <span class="price" style="font-size: 20px font-weight: bold">64.99 лв.</span>
                        </div>
                        <div class="status">
                            <em class="available"></em>в наличност
                        </div>
                        <div class="reating"><em class="null"></em><em class="null"></em><em class="null"></em><em
                                class="null"></em><em class="null"></em></div>
                        <div class="cleall"></div>
                        <div class="btn-cont-item">
                            <button class="primary-btn"
                                href="https://maxauto24.com/pr-gumeni-stelki-rizline-za-hyundai-sonata-2014-2019">Разгледай</button>
                        </div>
                        <div class="cleall"></div>
                    </a>
                </div><div>
                    <a href="" class="item ">
                        <img width="244px" height="244px" alt="Гумени стелки RizLine за Hyundai Sonata 2014-2019"
                            title="Гумени стелки RizLine за Hyundai Sonata 2014-2019 - MaxAuto24.com" itemprop="image"
                            class="lazy" src="https://maxauto24.com/Images/Items/Medium/45038.jpg" style="">
                        <div class="info">
                            <div class="name" itemprop="name">Гумени стелки RizLine за Hyundai Sonata 2014-2019</div>
                            <p>Номер на артикул: <strong>5151271</strong></p>
                        </div>
                        <div class="price">
                            <span class="price" style="font-size: 20px font-weight: bold">64.99 лв.</span>
                        </div>
                        <div class="status">
                            <em class="available"></em>в наличност
                        </div>
                        <div class="reating"><em class="null"></em><em class="null"></em><em class="null"></em><em
                                class="null"></em><em class="null"></em></div>
                        <div class="cleall"></div>
                        <div class="btn-cont-item">
                            <button class="primary-btn"
                                href="https://maxauto24.com/pr-gumeni-stelki-rizline-za-hyundai-sonata-2014-2019">Разгледай</button>
                        </div>
                        <div class="cleall"></div>
                    </a>
                </div><div>
                    <a href="" class="item ">
                        <img width="244px" height="244px" alt="Гумени стелки RizLine за Hyundai Sonata 2014-2019"
                            title="Гумени стелки RizLine за Hyundai Sonata 2014-2019 - MaxAuto24.com" itemprop="image"
                            class="lazy" src="https://maxauto24.com/Images/Items/Medium/45038.jpg" style="">
                        <div class="info">
                            <div class="name" itemprop="name">Гумени стелки RizLine за Hyundai Sonata 2014-2019</div>
                            <p>Номер на артикул: <strong>5151271</strong></p>
                        </div>
                        <div class="price">
                            <span class="price" style="font-size: 20px font-weight: bold">64.99 лв.</span>
                        </div>
                        <div class="status">
                            <em class="available"></em>в наличност
                        </div>
                        <div class="reating"><em class="null"></em><em class="null"></em><em class="null"></em><em
                                class="null"></em><em class="null"></em></div>
                        <div class="cleall"></div>
                        <div class="btn-cont-item">
                            <button class="primary-btn"
                                href="https://maxauto24.com/pr-gumeni-stelki-rizline-za-hyundai-sonata-2014-2019">Разгледай</button>
                        </div>
                        <div class="cleall"></div>
                    </a>
                </div><div>
                    <a href="" class="item ">
                        <img width="244px" height="244px" alt="Гумени стелки RizLine за Hyundai Sonata 2014-2019"
                            title="Гумени стелки RizLine за Hyundai Sonata 2014-2019 - MaxAuto24.com" itemprop="image"
                            class="lazy" src="https://maxauto24.com/Images/Items/Medium/45038.jpg" style="">
                        <div class="info">
                            <div class="name" itemprop="name">Гумени стелки RizLine за Hyundai Sonata 2014-2019</div>
                            <p>Номер на артикул: <strong>5151271</strong></p>
                        </div>
                        <div class="price">
                            <span class="price" style="font-size: 20px font-weight: bold">64.99 лв.</span>
                        </div>
                        <div class="status">
                            <em class="available"></em>в наличност
                        </div>
                        <div class="reating"><em class="null"></em><em class="null"></em><em class="null"></em><em
                                class="null"></em><em class="null"></em></div>
                        <div class="cleall"></div>
                        <div class="btn-cont-item">
                            <button class="primary-btn"
                                href="https://maxauto24.com/pr-gumeni-stelki-rizline-za-hyundai-sonata-2014-2019">Разгледай</button>
                        </div>
                        <div class="cleall"></div>
                    </a>
                </div><div>
                    <a href="" class="item ">
                        <img width="244px" height="244px" alt="Гумени стелки RizLine за Hyundai Sonata 2014-2019"
                            title="Гумени стелки RizLine за Hyundai Sonata 2014-2019 - MaxAuto24.com" itemprop="image"
                            class="lazy" src="https://maxauto24.com/Images/Items/Medium/45038.jpg" style="">
                        <div class="info">
                            <div class="name" itemprop="name">Гумени стелки RizLine за Hyundai Sonata 2014-2019</div>
                            <p>Номер на артикул: <strong>5151271</strong></p>
                        </div>
                        <div class="price">
                            <span class="price" style="font-size: 20px font-weight: bold">64.99 лв.</span>
                        </div>
                        <div class="status">
                            <em class="available"></em>в наличност
                        </div>
                        <div class="reating"><em class="null"></em><em class="null"></em><em class="null"></em><em
                                class="null"></em><em class="null"></em></div>
                        <div class="cleall"></div>
                        <div class="btn-cont-item">
                            <button class="primary-btn"
                                href="https://maxauto24.com/pr-gumeni-stelki-rizline-za-hyundai-sonata-2014-2019">Разгледай</button>
                        </div>
                        <div class="cleall"></div>
                    </a>
                </div><div>
                    <a href="" class="item ">
                        <img width="244px" height="244px" alt="Гумени стелки RizLine за Hyundai Sonata 2014-2019"
                            title="Гумени стелки RizLine за Hyundai Sonata 2014-2019 - MaxAuto24.com" itemprop="image"
                            class="lazy" src="https://maxauto24.com/Images/Items/Medium/45038.jpg" style="">
                        <div class="info">
                            <div class="name" itemprop="name">Гумени стелки RizLine за Hyundai Sonata 2014-2019</div>
                            <p>Номер на артикул: <strong>5151271</strong></p>
                        </div>
                        <div class="price">
                            <span class="price" style="font-size: 20px font-weight: bold">64.99 лв.</span>
                        </div>
                        <div class="status">
                            <em class="available"></em>в наличност
                        </div>
                        <div class="reating"><em class="null"></em><em class="null"></em><em class="null"></em><em
                                class="null"></em><em class="null"></em></div>
                        <div class="cleall"></div>
                        <div class="btn-cont-item">
                            <button class="primary-btn"
                                href="https://maxauto24.com/pr-gumeni-stelki-rizline-za-hyundai-sonata-2014-2019">Разгледай</button>
                        </div>
                        <div class="cleall"></div>
                    </a>
                </div><div>
                    <a href="" class="item ">
                        <img width="244px" height="244px" alt="Гумени стелки RizLine за Hyundai Sonata 2014-2019"
                            title="Гумени стелки RizLine за Hyundai Sonata 2014-2019 - MaxAuto24.com" itemprop="image"
                            class="lazy" src="https://maxauto24.com/Images/Items/Medium/45038.jpg" style="">
                        <div class="info">
                            <div class="name" itemprop="name">Гумени стелки RizLine за Hyundai Sonata 2014-2019</div>
                            <p>Номер на артикул: <strong>5151271</strong></p>
                        </div>
                        <div class="price">
                            <span class="price" style="font-size: 20px font-weight: bold">64.99 лв.</span>
                        </div>
                        <div class="status">
                            <em class="available"></em>в наличност
                        </div>
                        <div class="reating"><em class="null"></em><em class="null"></em><em class="null"></em><em
                                class="null"></em><em class="null"></em></div>
                        <div class="cleall"></div>
                        <div class="btn-cont-item">
                            <button class="primary-btn"
                                href="https://maxauto24.com/pr-gumeni-stelki-rizline-za-hyundai-sonata-2014-2019">Разгледай</button>
                        </div>
                        <div class="cleall"></div>
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>
{{-- @endforeach --}}
