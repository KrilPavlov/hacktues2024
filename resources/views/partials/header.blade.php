<header>
    <div class="top-line">
        <div class="container">
            <div class="social-m">
                <a href="{{ $social['facebook'] }}" target="_blank"><i class="fab fa-facebook-f"></i></a>
                <a href="{{ $social['instagram'] }}" target="_blank"><i class="fab fa-instagram"></i></a>
                <a href="{{ $social['twitter'] }}" target="_blank"><i class="fab fa-twitter"></i></a>
            </div>
            <div class="contacts">
                <p>Свържете се с нас:</p>
                <a class="mr" href="tel:{{ $phones['call'] }}"> <i class="fas fa-phone"> </i> {{ $phones['call'] }}</a>
                <a href="tel:{{ $phones['gsm'] }}"> <i class="fas fa-phone"></i> {{ $phones['gsm'] }}</a>
            </div>
        </div>
    </div>
    <div class="main-line">
        <div class="container">
            <div class="image-container">
                <img src="{{ asset('images/maxauto.png') }}" alt="">
            </div>
            <div class="search-input">
                <input type="text" name="" placeholder="Потърси (п.р Черни стелки)">
                <div class="autocomplete">
                    <div class="autocomplete-item">
                        <div class="image-container">
                            <img src="{{ asset('images/sm-img.jpg') }}" alt="">
                        </div>
                        <div class="details">
                            <a href="">Гумена стелка за багажник Frogum - BMW e61 - (2004-2010)</a>
                            <div>
                                <div>
                                    <p>Категория:</p>
                                    <span>Стелки</span>
                                </div>
                                <div>
                                    <p>Продуктов №:</p>
                                    <span>75006</span>
                                </div>
                            </div>
                        </div>
                        <div class="price-container">
                            <span>29.99 лв.</span>
                            <a href=""></a>
                        </div>
                    </div>
                    <div class="autocomplete-item">
                        <div class="image-container">
                            <img src="{{ asset('images/sm-img.jpg') }}" alt="">
                        </div>
                        <div class="details">
                            <a href="">Гумена стелка за багажник Frogum - BMW e61 - (2004-2010)</a>
                            <div>
                                <div>
                                    <p>Категория:</p>
                                    <span>Стелки</span>
                                </div>
                                <div>
                                    <p>Продуктов №:</p>
                                    <span>75006</span>
                                </div>
                            </div>
                        </div>
                        <div class="price-container">
                            <span>29.99 лв.</span>
                            <a href=""></a>
                        </div>
                    </div>
                    <div class="autocomplete-item">
                        <div class="image-container">
                            <img src="{{ asset('images/sm-img.jpg') }}" alt="">
                        </div>
                        <div class="details">
                            <a href="">Гумена стелка за багажник Frogum - BMW e61 - (2004-2010)</a>
                            <div>
                                <div>
                                    <p>Категория:</p>
                                    <span>Стелки</span>
                                </div>
                                <div>
                                    <p>Продуктов №:</p>
                                    <span>75006</span>
                                </div>
                            </div>
                        </div>
                        <div class="price-container">
                            <span>29.99 лв.</span>
                            <a href=""></a>
                        </div>
                    </div>
                    <div class="autocomplete-item">
                        <div class="image-container">
                            <img src="{{ asset('images/sm-img.jpg') }}" alt="">
                        </div>
                        <div class="details">
                            <a href="">Гумена стелка за багажник Frogum - BMW e61 - (2004-2010)</a>
                            <div>
                                <div>
                                    <p>Категория:</p>
                                    <span>Стелки</span>
                                </div>
                                <div>
                                    <p>Продуктов №:</p>
                                    <span>75006</span>
                                </div>
                            </div>
                        </div>
                        <div class="price-container">
                            <span>29.99 лв.</span>
                            <a href=""></a>
                        </div>
                    </div>
                    <div class="autocomplete-item">
                        <div class="image-container">
                            <img src="{{ asset('images/sm-img.jpg') }}" alt="">
                        </div>
                        <div class="details">
                            <a href="">Гумена стелка за багажник Frogum - BMW e61 - (2004-2010)</a>
                            <div>
                                <div>
                                    <p>Категория:</p>
                                    <span>Стелки</span>
                                </div>
                                <div>
                                    <p>Продуктов №:</p>
                                    <span>75006</span>
                                </div>
                            </div>
                        </div>
                        <div class="price-container">
                            <span>29.99 лв.</span>
                            <a href=""></a>
                        </div>
                    </div>

                </div>
            </div>
            <div class="basket-login">
                <div>
                    <i class="far fa-user"></i>
                </div>
                <div>
                    <a href=""></a>
                    <span class="label"></span>
                </div>
            </div>
        </div>
    </div>

    <nav>
        <div class="container">
            @foreach($types as $type)
                <div class="car-con">
                    <i class="{{ $type->icon_class }}"></i>
                    <a href="{{ $type->url }}">{{ $type->name }}</a>
                    <i class="arrow"></i>
                </div>
                <div class="hover-con-car">
                    @foreach($type->parentCategories as $category)
                        <div class="insoles">
                            <h3>{{ $category->name }}</h3>
                            <img src="{{ asset('images/insoles.svg') }}" alt="">
                            <i class="fas fa-angle-right"></i>
                            <div class="insoles-hover hov">
                                <ul>
                                    @foreach($category->children as $child)
                                        <li><a href="{{ route('categories.show', $category->url) }}">{{ $child->name }}</a> </li>
                                    @endforeach
                                </ul>
                            </div>
                        </div>
                    @endforeach


                   {{-- <div class="interior">
                        <h3>Интериор</h3>
                        <img src="{{ asset('images/insoles.svg') }}" alt="">
                        <i class="fas fa-angle-right"></i>
                        <div class="interior-hover hov">
                            <ul>
                                <li><a href="">Модули за централно</a> </li>
                                <li><a href="">Модули за централно</a> </li>
                                <li><a href="">Модули за централно</a> </li>
                                <li><a href="">Модули за централно</a> </li>
                                <li><a href="">Модули за централно</a> </li>
                                <li><a href="">Модули за централно</a> </li>
                                <li><a href="">Модули за централно</a> </li>
                                <li><a href="">Модули за централно</a> </li>
                                <li><a href="">Модули за централно</a> </li>
                            </ul>
                        </div>
                    </div>

                    <div class="exterior">
                        <h3>Екстериор</h3>
                        <img src="{{ asset('images/insoles.svg') }}" alt="">
                        <i class="fas fa-angle-right"></i>
                        <div class="exterior-hover hov">
                            <ul>
                                <li><a href="">Щори</a> </li>
                                <li><a href="">Щори</a> </li>
                                <li><a href="">Щори</a> </li>
                                <li><a href="">Щори</a> </li>
                                <li><a href="">Щори</a> </li>
                                <li><a href="">Щори</a> </li>
                                <li><a href="">Щори</a> </li>
                                <li><a href="">Щори</a> </li>
                                <li><a href="">Щори</a> </li>
                                <li><a href="">Щори</a> </li>
                                <li><a href="">Щори</a> </li>
                                <li><a href="">Щори</a> </li>
                                <li><a href="">Щори</a> </li>
                                <li><a href="">Щори</a> </li>
                            </ul>
                        </div>
                    </div>

                    <div class="consumables">
                        <h3>Консумативи</h3>
                        <img src="{{ asset('images/insoles.svg') }}" alt="">
                        <i class="fas fa-angle-right"></i>
                        <div class="consumables-hover hov">
                            <ul>
                                <li><a href="">Шиещи калъфи за волан</a> </li>
                                <li><a href="">Шиещи калъфи за волан</a> </li>
                                <li><a href="">Шиещи калъфи за волан</a> </li>
                                <li><a href="">Шиещи калъфи за волан</a> </li>
                                <li><a href="">Шиещи калъфи за волан</a> </li>
                                <li><a href="">Шиещи калъфи за волан</a> </li>
                                <li><a href="">Шиещи калъфи за волан</a> </li>
                                <li><a href="">Шиещи калъфи за волан</a> </li>
                                <li><a href="">Шиещи калъфи за волан</a> </li>
                                <li><a href="">Шиещи калъфи за волан</a> </li>
                                <li><a href="">Шиещи калъфи за волан</a> </li>
                                <li><a href="">Шиещи калъфи за волан</a> </li>
                                <li><a href="">Шиещи калъфи за волан</a> </li>
                                <li><a href="">Шиещи калъфи за волан</a> </li>
                            </ul>
                        </div>
                    </div>

                    <div class="accessories">
                        <h3>Аксесоари</h3>
                        <img src="{{ asset('images/insoles.svg') }}" alt="">
                        <i class="fas fa-angle-right"></i>
                        <div class="accessories-hover hov">
                            <ul>
                                <li><a href="">Органайзер</a> </li>
                                <li><a href="">Органайзер</a> </li>
                                <li><a href="">Органайзер</a> </li>
                                <li><a href="">Органайзер</a> </li>
                                <li><a href="">Органайзер</a> </li>
                                <li><a href="">Органайзер</a> </li>
                                <li><a href="">Органайзер</a> </li>
                                <li><a href="">Органайзер</a> </li>
                                <li><a href="">Органайзер</a> </li>
                                <li><a href="">Органайзер</a> </li>
                                <li><a href="">Органайзер</a> </li>
                                <li><a href="">Органайзер</a> </li>
                                <li><a href="">Органайзер</a> </li>
                                <li><a href="">Органайзер</a> </li>
                                <li><a href="">Органайзер</a> </li>
                                <li><a href="">Органайзер</a> </li>
                                <li><a href="">Органайзер</a> </li>
                                <li><a href="">Органайзер</a> </li>
                                <li><a href="">Органайзер</a> </li>
                                <li><a href="">Органайзер</a> </li>
                                <li><a href="">Органайзер</a> </li>
                                <li><a href="">Органайзер</a> </li>
                                <li><a href="">Органайзер</a> </li>
                                <li><a href="">Органайзер</a> </li>
                            </ul>
                        </div>
                    </div>

                    <div class="lighting">
                        <h3>Осветление</h3>
                        <img src="{{ asset('images/insoles.svg') }}" alt="">
                        <i class="fas fa-angle-right"></i>
                        <div class="lighting-hover hov">
                            <ul>
                                <li><a href="">Сенници</a> </li>
                                <li><a href="">Сенници</a> </li>
                                <li><a href="">Сенници</a> </li>
                                <li><a href="">Сенници</a> </li>
                                <li><a href="">Сенници</a> </li>
                                <li><a href="">Сенници</a> </li>
                                <li><a href="">Сенници</a> </li>
                                <li><a href="">Сенници</a> </li>
                                <li><a href="">Сенници</a> </li>
                                <li><a href="">Сенници</a> </li>
                                <li><a href="">Сенници</a> </li>
                                <li><a href="">Сенници</a> </li>
                                <li><a href="">Сенници</a> </li>
                                <li><a href="">Сенници</a> </li>
                                <li><a href="">Сенници</a> </li>
                                <li><a href="">Сенници</a> </li>
                                <li><a href="">Сенници</a> </li>
                                <li><a href="">Сенници</a> </li>
                                <li><a href="">Сенници</a> </li>
                                <li><a href="">Сенници</a> </li>
                                <li><a href="">Сенници</a> </li>
                                <li><a href="">Сенници</a> </li>
                                <li><a href="">Сенници</a> </li>
                                <li><a href="">Сенници</a> </li>
                                <li><a href="">Сенници</a> </li>
                            </ul>
                        </div>
                    </div>

                    <div class="electronics">
                        <h3>Електроника</h3>
                        <img src="{{ asset('images/insoles.svg') }}" alt="">
                        <i class="fas fa-angle-right"></i>
                        <div class="electronics-hover hov">
                            <ul>
                                <li><a href="">Модули за централно</a> </li>
                                <li><a href="">Модули за централно</a> </li>
                                <li><a href="">Модули за централно</a> </li>
                                <li><a href="">Модули за централно</a> </li>
                                <li><a href="">Модули за централно</a> </li>
                                <li><a href="">Модули за централно</a> </li>
                                <li><a href="">Модули за централно</a> </li>
                                <li><a href="">Модули за централно</a> </li>
                                <li><a href="">Модули за централно</a> </li>
                                <li><a href="">Модули за централно</a> </li>
                                <li><a href="">Модули за централно</a> </li>
                                <li><a href="">Модули за централно</a> </li>
                                <li><a href="">Модули за централно</a> </li>
                                <li><a href="">Модули за централно</a> </li>
                            </ul>
                        </div>
                    </div>--}}
                    <div class="images">
                        <div class="image-container">
                            <img src="{{ asset('images/add.jpg') }}" alt="">
                        </div>
                        <div class="image-container">
                            <img src="{{ asset('images/add2.jpg') }}" alt="">
                        </div>
                    </div>
                </div>
            @endforeach

            {{--<div class="mot-con">
                <i class="motorcycle"></i>
                <a href="">Мотори</a>
                <i class="arrow"></i>
            </div>
            <div class="hover-con-mot"></div>

            <div class="bike-con">
                <i class="bike"></i>
                <a href="">Велосипеди</a>
                <i class="arrow"></i>
            </div>
            <div class="hover-con-bike"></div>

            <div class="truck-con">
                <i class="truck"></i>
                <a href="">Камиони</a>
                <i class="arrow"></i>
            </div>
            <div class="hover-con-truck"></div>--}}

            <div class="discounts">
                <a class="primary-btn" href="">Промоции</a>
            </div>

        </div>
    </nav>
</header>
