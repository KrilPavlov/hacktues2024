<section id="brands-sliders">
    <div class="container">
        <div class="header-section">
            <h2 class="h1">Потърси <span>по фирма или автомобил</span></h2>
        </div>
        @if(false)
        <div class=brands>
            <div class="brands-carousel">

                @foreach($brands->chunk(4) as $brandRow)
                <div class="img-cont">
                    @foreach($brandRow as $brand)
                        @if($brand->image)
                            <a href="{{ route('manufacturers.show', $brand->url) }}">
                                <img src="{{ asset('Images/Brands/'.$brand->image) }}" alt="{{ $brand->image_alt }}">
                            </a>
                        @endif
                    @endforeach
                </div>
                @endforeach
            </div>

            @if(!isB2b())
                <div class="cars-carousel">
                @foreach($brandsGrouped as $letter => $brandsGroup)
                    <div>
                        <div class="letter">
                            <p>{{ $letter }}</p>
                        </div>
                        <div class="listing">
                            @foreach($brandsGroup as $brand)
                                <a href="{{ route('compatibility.brand', ['brand' => $brand->url]) }}">{{ $brand->name }}</a>
                            @endforeach
                        </div>
                    </div>
                @endforeach
                </div>
            @endif
        </div>
        @endif
    </div>
</section>
