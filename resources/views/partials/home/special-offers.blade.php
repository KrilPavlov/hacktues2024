<section id="special-offer">
    <div class="container">
        <div class="header-section">
            <h2 class="h1">Актуални <span>предложения</span></h2>
            <p>РАЗГЛЕДАЙТЕ НАШИТЕ СПЕЦИАЛНИ ПРЕДЛОЖЕНИЯ НА ПРИЯТЕЛСКИ ЦЕНИ</p>
        </div>
        <div class="row row-col-padding">
            @foreach($items as $item)
                <div class="col-lg-3 col-md-6 col-sm-6">
                    <div class="item-container">
                        <div class="img-cont">
                            <img src="{{ asset('images/stelki.png') }}" alt="">
                            <span class="label">-15%</span>
                        </div>
                        <a class="title" href="{{ route('items.show', $item->url) }}">{{ $item->name }}</a>
                        <div class="price-cont">
                            <span class="old-price">100.00лв. </span>
                            <span class="new-price">{{ $item->price }} лв.</span>
                            <p class="saving-m">Вие спестявате: <span>23.40 лв.</span> </p>
                            <p class="in-stock">Налично</p>
                        </div>
                        <div class="btn-cont">
                            <a class="primary-btn" href="{{ route('items.show', $item->url) }}">Разгледай</a>
                            <a class="primary-btn outline" href="javascript:;"><i class="cart"></i></a>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
    </div>
</section>
