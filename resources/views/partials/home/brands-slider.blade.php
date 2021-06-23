<section id="brands-sliders">
    <div class="container">
        <div class="header-section">
            <h2 class="h1">Потърси <span>по фирма или автомобил</span></h2>
        </div>
        <div class=brands>
            <div class="brands-carousel">
                @foreach($brands->chunk(4) as $brandRow)
                <div class="img-cont">
                    @foreach($brandRow as $brand)
                    <a href="#">
                        <img src="{{ asset('images/brands/'.$brand->image) }}" alt="{{ $brand->name }}">
                    </a>
                    @endforeach
                </div>
                @endforeach
            </div>
            <div class="cars-carousel">
                <div>
                    <div class="letter">
                        <p>A</p>
                    </div>
                    <div class="listing">
                        <a href="#">Audi</a>
                        <a href="#">Alfa Romeo</a>
                    </div>
                </div>
                <div>
                    <div class="letter">
                        <p>B</p>
                    </div>
                    <div class="listing">
                        <a href="#">BWN</a>
                        <a href="#">Bentley</a>
                    </div>
                </div>
                <div>
                    <div class="letter">
                        <p>C</p>
                    </div>
                    <div class="listing">
                        <a href="#">Cadilac</a>
                        <a href="#">Chevrolet</a>
                        <a href="#">Chrysler</a>
                        <a href="#">Citroen</a>
                    </div>
                </div>
                <div>
                    <div class="letter">
                        <p>D</p>
                    </div>
                    <div class="listing">
                        <a href="#">Dacia</a>
                        <a href="#">Daewoo</a>
                    </div>
                </div>
                <div>
                    <div class="letter">
                        <p>F</p>
                    </div>
                    <div class="listing">
                        <a href="#">Fiat</a>
                        <a href="#">Ford</a>
                    </div>
                </div>
                <div>
                    <div class="letter">
                        <p>H</p>
                    </div>
                    <div class="listing">
                        <a href="#">Honda</a>
                        <a href="#">Hyundai</a>
                    </div>
                </div>
                <div>
                    <div class="letter">
                        <p>I</p>
                    </div>
                    <div class="listing">
                        <a href="#">Infinity</a>
                        <a href="#">Infinity</a>
                    </div>
                </div>
                <div>
                    <div class="letter">
                        <p>J</p>
                    </div>
                    <div class="listing">
                        <a href="#">Jaguar</a>
                        <a href="#">Jeep</a>
                    </div>
                </div>
                <div>
                    <div class="letter">
                        <p>K</p>
                    </div>
                    <div class="listing">
                        <a href="#">Kia</a>
                    </div>
                </div>
                <div>
                    <div class="letter">
                        <p>L</p>
                    </div>
                    <div class="listing">
                        <a href="#">Land Rover</a>
                        <a href="#">Lexus</a>
                        <a href="#">Lincoln</a>
                        <a href="#">Lotos</a>
                    </div>
                </div>
                <div>
                    <div class="letter">
                        <p>M</p>
                    </div>
                    <div class="listing">
                        <a href="#">Mazda</a>
                        <a href="#">Mercedes</a>
                        <a href="#">Mini</a>
                    </div>
                </div>
                <div>
                    <div class="letter">
                        <p>N</p>
                    </div>
                    <div class="listing">
                        <a href="#">Nisan</a>
                    </div>
                </div>
                <div>
                    <div class="letter">
                        <p>O</p>
                    </div>
                    <div class="listing">
                        <a href="#">Opel</a>
                    </div>
                </div>
                <div>
                    <div class="letter">
                        <p>P</p>
                    </div>
                    <div class="listing">
                        <a href="#">Peugeot</a>
                        <a href="#">Porsche</a>
                    </div>
                </div>
                <div>
                    <div class="letter">
                        <p>R</p>
                    </div>
                    <div class="listing">
                        <a href="#">Renault</a>
                        <a href="#">Rover</a>
                    </div>
                </div>
                <div>
                    <div class="letter">
                        <p>S</p>
                    </div>
                    <div class="listing">
                        <a href="#">Seat</a>
                        <a href="#">Skoda</a>
                        <a href="#">Subaru</a>
                        <a href="#">Suzuki</a>
                    </div>
                </div>
                <div>
                    <div class="letter">
                        <p>T</p>
                    </div>
                    <div class="listing">
                        <a href="#">Tesla</a>
                        <a href="#">Toyota</a>
                    </div>
                </div>
                <div>
                    <div class="letter">
                        <p>V</p>
                    </div>
                    <div class="listing">
                        <a href="#">Volvo</a>
                        <a href="#">VW</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
