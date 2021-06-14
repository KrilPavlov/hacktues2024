<header>
    <div class="top-line d-none d-md-flex">
        <div class="container">
            <div class="social-m">
                <a href="{{ $social['facebook'] }}" target="_blank"><i class="facebook"></i></a>
                <a href="{{ $social['facebook'] }}" target="_blank"><i class="instagram"></i></a>
                <a href="{{ $social['twitter'] }}" target="_blank"><i class="twitter"></i></a>
            </div>
            <div class="contacts">
                <p>Свържете се с нас:</p>
                <a class="mr" href="tel:{{ $phones['call'] }}"> <i class="phone"> </i> {{ $phones['call'] }}</a>
                <a href="tel:{{ $phones['gsm'] }}"> <i class="phone"></i> {{ $phones['gsm'] }} </a>
            </div>
        </div>
    </div>
    <div class="main-line">
        <div class="container-fluid wrapper">
            <div class="image-container">
                <a href="/">
                    <img class="d-none d-md-flex" src="{{ asset('images/maxauto.png') }}" alt="">
                    <img class="d-block d-md-none" src="{{ asset('images/logo-mobile.png') }}" alt="">
                </a>
            </div>
            <div class="search-input d-none d-md-block">
                <input type="text" name="" placeholder="Потърси (п.р Черни стелки)">
                <div class="autocomplete">
                    <div class="autocomplete-item">
                        <div class="image-container">
                            <img src="{{ asset('images/sm-img.jpg') }}" alt="">
                        </div>
                        <div class="details">
                            <a href="#">Гумена стелка за багажник Frogum - BMW e61 - (2004-2010)</a>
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
                            <a href="#"></a>
                        </div>
                    </div>
                    <div class="autocomplete-item">
                        <div class="image-container">
                            <img src="{{ asset('images/sm-img.jpg') }}" alt="">
                        </div>
                        <div class="details">
                            <a href="#">Гумена стелка за багажник Frogum - BMW e61 - (2004-2010)</a>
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
                            <a href="#"></a>
                        </div>
                    </div>
                    <div class="autocomplete-item">
                        <div class="image-container">
                            <img src="{{ asset('images/sm-img.jpg') }}" alt="">
                        </div>
                        <div class="details">
                            <a href="#">Гумена стелка за багажник Frogum - BMW e61 - (2004-2010)</a>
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
                            <a href="#"></a>
                        </div>
                    </div>
                    <div class="autocomplete-item">
                        <div class="image-container">
                            <img src="{{ asset('images/sm-img.jpg') }}" alt="">
                        </div>
                        <div class="details">
                            <a href="#">Гумена стелка за багажник Frogum - BMW e61 - (2004-2010)</a>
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
                            <a href="#"></a>
                        </div>
                    </div>
                    <div class="autocomplete-item">
                        <div class="image-container">
                            <img src="{{ asset('images/sm-img.jpg') }}" alt="">
                        </div>
                        <div class="details">
                            <a href="#">Гумена стелка за багажник Frogum - BMW e61 - (2004-2010)</a>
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
                            <a href="#"></a>
                        </div>
                    </div>

                </div>
            </div>
            <div class="basket-login">
                <div class="login-con d-none d-md-flex">

                    <!-- guest -->
                    <!-- <a href="#" class="login">
                        <i class="user"></i>
                        <p> Профил <br>
                            <span>
                                Вход или създай
                            </span>
                        </p>
                    </a> -->
                    
                    <!-- loggedin -->
                    <a href="#" class="loggedin">
                        <i class="user"></i>
                        <div class="name">
                            <p>Светлозар Манолов</p>
                            <i class="arrow down"></i>
                        </div>
                    </a>

                    <div class="account-dropdown">
                        <a href=""><i class="profile"></i>Профил</a>
                        <a href=""><i class="vehicles"></i>Превозни средства</a>
                        <a href=""><i class="fav"></i>Любими продукти</a>
                        <a href=""><i class="exit"></i>Изход</a>
                    </div>
                </div>
                <div class="basket-button-con">
                    <a href="#">
                        <i class="basket-btn d-none d-md-flex"></i>
                        <i class="basket-btn-m d-block d-md-none"></i>
                        </i></a>
                    <span class="label"></span>
                </div>
                <div class="basket">
                    <div class="header-basket">
                        <i class="basket-icon"></i>
                        <h3>Моята количка</h3>(<p><span>2 </span> Продукта)</p>
                        <i class="close d-block d-md-none"></i>
                    </div>
                    <div class="items-container">
                        <div class="single-item">
                            <div class="image-container">
                                <img src="{{ asset('images/cart-image.png') }}" alt="">
                            </div>
                            <div class="details">
                                <p>Комплект Ветробрани за BMW x3 e83 5 врати (2003-2010) - 4 броя в комплект</p>
                                <div class="buttons">
                                    <div class="quantity">
                                        <a href=""><i class="minus"></i></a> <span>2</span> <a href=""><i class="plus"></i></a>
                                    </div>
                                    <div class="delete-btn">
                                        <a href="#"><i class="delete-bnt"></i></a>
                                    </div>
                                </div>
                                <div class="price">
                                    <p>Цена: </p><span> 9.99</span>
                                </div>
                            </div>
                        </div>
                        <div class="single-item">
                            <div class="image-container">
                                <img src="{{ asset('images/cart-image.png') }}" alt="">
                            </div>
                            <div class="details">
                                <p>Комплект Ветробрани за BMW</p>
                                <div class="buttons">
                                    <div class="quantity">
                                        <a href=""><i class="minus"></i></a> <span>3</span> <a href=""><i class="plus"></i></a>
                                    </div>
                                    <div class="delete-btn">
                                        <a href="#"><i class="delete-bnt"></i></a>
                                    </div>
                                </div>
                                <div class="price">
                                    <p>Цена: </p><span> 9.99</span>
                                </div>
                            </div>
                        </div>
                        <div class="single-item">
                            <div class="image-container">
                                <img src="{{ asset('images/cart-image.png') }}" alt="">
                            </div>
                            <div class="details">
                                <p>4 броя в комплект</p>
                                <div class="buttons">
                                    <div class="quantity">
                                        <a href=""><i class="minus"></i></a> <span>1</span> <a href=""><i class="plus"></i></a>
                                    </div>
                                    <div class="delete-btn">
                                        <a href="#"><i class="delete-bnt"></i></a>
                                    </div>
                                </div>
                                <div class="price">
                                    <p>Цена: </p><span> 9.99</span>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="price-details">
                        <div class="sum">
                            <p>Обща сума:</p>
                            <span>9.99 лв.</span>
                        </div>
                        <div class="dds">
                            <p>Обща сума:</p>
                            <span>4.49 лв.</span>
                        </div>
                        <div class="total">
                            <p>Крайно салдо:</p>
                            <span class="total-sum">132.50 лв.</span>
                        </div>
                    </div>
                    <a class="primary-btn" href="#">Преглед на количката</a>
                </div>
                <div class="burgur-menu d-flex d-md-none">
                    <div class="menu-btn">
                        <div class="menu-btn__burger"></div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <nav>
        <div class="container">
            @foreach($types as $type)
            <div class="cat-cont">
                <i class="{{ $type->icon_class }}"></i>
                <a href="{{ $type->url }}">{{ $type->name }}</a>
                <i class="arrow down"></i>
            </div>
            <div class="hover-con-cat">
                <div class="close-category d-flex d-md-none">
                    <i class="arrow left"></i> <a href="javascript:;">{{ $type->name }}</a>
                </div>
                @foreach($type->parentCategories as $category)
                <div class="category">
                    <div>
                        <a>{{ $category->name }}</a>
                        <img src="{{ asset('images/insoles.svg') }}" alt="">
                        <i class="arrow right"></i>
                    </div>
                    <div class="category-listing">
                        <ul>
                            @foreach($category->children as $child)
                            <li><a href="{{ route('categories.show', $category->url) }}">{{ $child->name }}</a> </li>
                            @endforeach
                        </ul>
                    </div>
                </div>
                @endforeach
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
            <div class="discounts">
                <a class="primary-btn" href="#">Промоции <i class="arrow right d-block d-md-none"></i> </a>
            </div>
            <div class="contacts-mobile d-flex d-md-none">
                <div class="contacts">
                    <p>Свържете се с нас:</p>
                    <div>
                        <a class="mr" href="tel:{{ $phones['call'] }}"> <i class="phone"> </i> {{ $phones['call'] }}</a>
                        <a href="tel:{{ $phones['gsm'] }}"> <i class="phone"></i> {{ $phones['gsm'] }} </a>
                    </div>
                </div>
                <div class="social-m">
                    <a href="{{ $social['facebook'] }}" target="_blank"><i class="facebook"></i></a>
                    <a href="{{ $social['facebook'] }}" target="_blank"><i class="instagram"></i></a>
                    <a href="{{ $social['twitter'] }}" target="_blank"><i class="twitter"></i></a>
                </div>
                <div class="loggedin-con">

                    <!-- guest -->
                    <!-- <a href="#" class="login">
                    <i class="user"></i>
                    <p> Профил <br>
                        <span>
                            Вход или създай
                        </span>
                    </p>
                </a> -->

                    <!-- loggedin -->
                    <a href="#" class="loggedin">
                        <i class="user"></i>
                        <div class="name">
                            <p>Светлозар Манолов</p>
                            <i class="arrow down"></i>
                        </div>
                    </a>

                    <div class="account-dropdown">
                        <a href=""><i class="profile"></i>Профил</a>
                        <a href=""><i class="vehicles"></i>Превозни средства</a>
                        <a href=""><i class="fav"></i>Любими продукти</a>
                        <a href=""><i class="exit"></i>Изход</a>
                    </div>
                </div>
            </div>
        </div>
    </nav>
</header>