@extends('layouts.master')
@section('content')
<main>
    <section id="hero">
        <div class="container-fluid">
            <div class="slider hero">
                <div>
                    <div class="image-container">
                        <img src="{{ asset('images/slider-image.jpg') }}" alt="Hero image">
                    </div>
                    <div class="slogan-cont">
                        <div class="title-container">
                            <h1 class="h2">Потърсете всички налични <br> Части за вашата кола</h1>
                        </div>
                        <a class="primary-btn white" href="">Разгледай</a>
                    </div>
                </div>
                <div>
                    <div class="image-container">
                        <img src="{{ asset('images/slider-image.jpg') }}" alt="Hero image">
                    </div>
                    <div class="slogan-cont">
                        <div class="title-container">
                            <h1 class="h2">Потърсете всички налични <br> Части за вашата кола</h1>
                        </div>
                        <a class="primary-btn white" href="">Разгледай</a>
                    </div>
                </div>
                <div>
                    <div class="image-container">
                        <img src="{{ asset('images/slider-image.jpg') }}" alt="Hero image">
                    </div>
                    <div class="slogan-cont">
                        <div class="title-container">
                            <h1 class="h2">Потърсете всички налични <br> Части за вашата кола</h1>
                        </div>
                        <a class="primary-btn white" href="">Разгледай</a>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <section id="search-by-car">
        <search-by-car></search-by-car>
{{--        <div class="container">
            <h2>Потърсете всички налични <br> Части за вашата кола</h2>
            <div class="form-container">
                <form action="" method="GET">
                    <div class="row row-col-padding">
                        <div class="col-lg-3 col-md-3 col-sm-12">
                            <div class="select-container">
                                <select id="brand" name="brand">
                                    <option value="" selected disabled hidden></option>
                                    <option value="Audi">Audi</option>
                                    <option value="BMW">BMW</option>
                                </select>
                                <label for="brand">Марка</label>
                            </div>
                        </div>
                        <div class="col-lg-3 col-md-3 col-sm-12">
                            <div class="select-container">
                                <select id="model" name="model">
                                    <option value="" selected disabled hidden></option>
                                    <option value="1">А6</option>
                                    <option value="1">А4</option>
                                </select>
                                <label for="model">Модел</label>
                            </div>
                        </div>
                        <div class="col-lg-3 col-md-3 col-sm-12">
                            <div class="select-container">
                                <select id="year" name="year">
                                    <option value="" selected disabled hidden></option>
                                    <option value="1">2010</option>
                                    <option value="2">2020</option>
                                    <option value=3>2000</option>
                                </select>
                                <label for="year">Година</label>
                            </div>
                        </div>
                        <div class="col-lg-3 col-md-3 col-sm-12">
                            <button type="submit" class="primary-btn">Търси</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>--}}
    </section>
    {{--<section id="special-offer">
        <div class="container">
            <div class="header-section">
                <h2 class="h1">Актуални <span>предложения</span></h2>
                <p>РАЗГЛЕДАЙТЕ НАШИТЕ СПЕЦИАЛНИ ПРЕДЛОЖЕНИЯ НА ПРИЯТЕЛСКИ ЦЕНИ</p>
            </div>
            <div class="row row-col-padding">
                <div class="col-lg-3 col-md-6 col-sm-6">
                    <div class="item-container">
                        <div class="img-cont">
                            <img src="{{ asset('images/stelki.png') }}" alt="">
                            <span class="label">-15%</span>
                            <a class="title" href="">Гумена стелка за багажник Frogum - BMW e61 - (2004-2010)</a>
                        </div>
                        <div class="price-cont">
                            <span class="old-price">100.00лв. </span>
                            <span class="new-price">74.32 лв.</span>
                            <p class="saving-m">Вие спестявате: <span>23.40 лв.</span> </p>
                            <p class="in-stock">Налично</p>
                        </div>
                        <div class="btn-cont">
                            <a class="primary-btn" href="#">Разгледай</a>
                            <a class="primary-btn outline" href="">
                                <svg xmlns="http://www.w3.org/2000/svg" width="20.985" height="20.985" viewBox="0 0 20.985 20.985">
                                    <path id="Path_38" data-name="Path 38" d="M6.3,16.788a2.1,2.1,0,1,0,2.1,2.1A2.1,2.1,0,0,0,6.3,16.788ZM0,0V2.1H2.1l3.777,7.974L4.407,12.591A3.728,3.728,0,0,0,4.2,13.64a2.1,2.1,0,0,0,2.1,2.1H18.886v-2.1H6.715a.226.226,0,0,1-.21-.21v-.1l.944-1.784h7.764A1.914,1.914,0,0,0,17,10.492l3.777-6.82a.578.578,0,0,0,.21-.525A.991.991,0,0,0,19.935,2.1H4.407L3.462,0ZM16.788,16.788a2.1,2.1,0,1,0,2.1,2.1A2.1,2.1,0,0,0,16.788,16.788Z" fill="#c50026" />
                                </svg>
                            </a>
                        </div>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6 col-sm-6">
                    <div class="item-container">
                        <div class="img-cont">
                            <img src="{{ asset('images/lepilo.png') }}" alt="">
                            <!-- <span class="label">-15%</span> -->
                            <a class="title" href="">Лепило за реотани Visbella</a>
                        </div>
                        <div class="price-cont">

                            <!-- <span class="old-price">100.00лв. </span>
                            <span class="new-price">74.32 лв.</span>
                            <p class="saving-m">Вие спестявате: <span>23.40 лв.</span> </p> -->

                            <span class="price">11.99 лв.</span>

                            <p class="in-stock">Налично</p>
                        </div>
                        <div class="btn-cont">
                            <a class="primary-btn" href="#">Разгледай</a>
                            <a class="primary-btn outline" href="">
                                <svg xmlns="http://www.w3.org/2000/svg" width="20.985" height="20.985" viewBox="0 0 20.985 20.985">
                                    <path id="Path_38" data-name="Path 38" d="M6.3,16.788a2.1,2.1,0,1,0,2.1,2.1A2.1,2.1,0,0,0,6.3,16.788ZM0,0V2.1H2.1l3.777,7.974L4.407,12.591A3.728,3.728,0,0,0,4.2,13.64a2.1,2.1,0,0,0,2.1,2.1H18.886v-2.1H6.715a.226.226,0,0,1-.21-.21v-.1l.944-1.784h7.764A1.914,1.914,0,0,0,17,10.492l3.777-6.82a.578.578,0,0,0,.21-.525A.991.991,0,0,0,19.935,2.1H4.407L3.462,0ZM16.788,16.788a2.1,2.1,0,1,0,2.1,2.1A2.1,2.1,0,0,0,16.788,16.788Z" fill="#c50026" />
                                </svg>
                            </a>
                        </div>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6 col-sm-6">
                    <div class="item-container">
                        <div class="img-cont">
                            <img src="{{ asset('images/stelki.png') }}" alt="">
                            <span class="label">-15%</span>
                            <a class="title" href="">Гумена стелка за багажник Frogum - BMW e61 - (2004-2010)</a>
                        </div>
                        <div class="price-cont">
                            <span class="old-price">100.00лв. </span>
                            <span class="new-price">74.32 лв.</span>
                            <p class="saving-m">Вие спестявате: <span>23.40 лв.</span> </p>
                            <p class="in-stock">Налично</p>
                        </div>
                        <div class="btn-cont">
                            <a class="primary-btn" href="#">Разгледай</a>
                            <a class="primary-btn outline" href="">
                                <svg xmlns="http://www.w3.org/2000/svg" width="20.985" height="20.985" viewBox="0 0 20.985 20.985">
                                    <path id="Path_38" data-name="Path 38" d="M6.3,16.788a2.1,2.1,0,1,0,2.1,2.1A2.1,2.1,0,0,0,6.3,16.788ZM0,0V2.1H2.1l3.777,7.974L4.407,12.591A3.728,3.728,0,0,0,4.2,13.64a2.1,2.1,0,0,0,2.1,2.1H18.886v-2.1H6.715a.226.226,0,0,1-.21-.21v-.1l.944-1.784h7.764A1.914,1.914,0,0,0,17,10.492l3.777-6.82a.578.578,0,0,0,.21-.525A.991.991,0,0,0,19.935,2.1H4.407L3.462,0ZM16.788,16.788a2.1,2.1,0,1,0,2.1,2.1A2.1,2.1,0,0,0,16.788,16.788Z" fill="#c50026" />
                                </svg>
                            </a>
                        </div>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6 col-sm-6">
                    <div class="item-container">
                        <div class="img-cont">
                            <img src="{{ asset('images/lepilo.png') }}" alt="">
                            <!-- <span class="label">-15%</span> -->
                            <a class="title" href="">Лепило за реотани Visbella</a>
                        </div>
                        <div class="price-cont">

                            <!-- <span class="old-price">100.00лв. </span>
                            <span class="new-price">74.32 лв.</span>
                            <p class="saving-m">Вие спестявате: <span>23.40 лв.</span> </p> -->

                            <span class="price">11.99 лв.</span>

                            <p class="in-stock">Налично</p>
                        </div>
                        <div class="btn-cont">
                            <a class="primary-btn" href="#">Разгледай</a>
                            <a class="primary-btn outline" href="">
                                <svg xmlns="http://www.w3.org/2000/svg" width="20.985" height="20.985" viewBox="0 0 20.985 20.985">
                                    <path id="Path_38" data-name="Path 38" d="M6.3,16.788a2.1,2.1,0,1,0,2.1,2.1A2.1,2.1,0,0,0,6.3,16.788ZM0,0V2.1H2.1l3.777,7.974L4.407,12.591A3.728,3.728,0,0,0,4.2,13.64a2.1,2.1,0,0,0,2.1,2.1H18.886v-2.1H6.715a.226.226,0,0,1-.21-.21v-.1l.944-1.784h7.764A1.914,1.914,0,0,0,17,10.492l3.777-6.82a.578.578,0,0,0,.21-.525A.991.991,0,0,0,19.935,2.1H4.407L3.462,0ZM16.788,16.788a2.1,2.1,0,1,0,2.1,2.1A2.1,2.1,0,0,0,16.788,16.788Z" fill="#c50026" />
                                </svg>
                            </a>
                        </div>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6 col-sm-6">
                    <div class="item-container">
                        <div class="img-cont">
                            <img src="{{ asset('images/stelki.png') }}" alt="">
                            <span class="label">-15%</span>
                            <a class="title" href="">Гумена стелка за багажник Frogum - BMW e61 - (2004-2010)</a>
                        </div>
                        <div class="price-cont">
                            <span class="old-price">100.00лв. </span>
                            <span class="new-price">74.32 лв.</span>
                            <p class="saving-m">Вие спестявате: <span>23.40 лв.</span> </p>
                            <p class="in-stock">Налично</p>
                        </div>
                        <div class="btn-cont">
                            <a class="primary-btn" href="#">Разгледай</a>
                            <a class="primary-btn outline" href="">
                                <svg xmlns="http://www.w3.org/2000/svg" width="20.985" height="20.985" viewBox="0 0 20.985 20.985">
                                    <path id="Path_38" data-name="Path 38" d="M6.3,16.788a2.1,2.1,0,1,0,2.1,2.1A2.1,2.1,0,0,0,6.3,16.788ZM0,0V2.1H2.1l3.777,7.974L4.407,12.591A3.728,3.728,0,0,0,4.2,13.64a2.1,2.1,0,0,0,2.1,2.1H18.886v-2.1H6.715a.226.226,0,0,1-.21-.21v-.1l.944-1.784h7.764A1.914,1.914,0,0,0,17,10.492l3.777-6.82a.578.578,0,0,0,.21-.525A.991.991,0,0,0,19.935,2.1H4.407L3.462,0ZM16.788,16.788a2.1,2.1,0,1,0,2.1,2.1A2.1,2.1,0,0,0,16.788,16.788Z" fill="#c50026" />
                                </svg>
                            </a>
                        </div>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6 col-sm-6">
                    <div class="item-container">
                        <div class="img-cont">
                            <img src="{{ asset('images/lepilo.png') }}" alt="">
                            <!-- <span class="label">-15%</span> -->
                            <a class="title" href="">Лепило за реотани Visbella</a>
                        </div>
                        <div class="price-cont">

                            <!-- <span class="old-price">100.00лв. </span>
                            <span class="new-price">74.32 лв.</span>
                            <p class="saving-m">Вие спестявате: <span>23.40 лв.</span> </p> -->

                            <span class="price">11.99 лв.</span>

                            <p class="in-stock">Налично</p>
                        </div>
                        <div class="btn-cont">
                            <a class="primary-btn" href="#">Разгледай</a>
                            <a class="primary-btn outline" href="">
                                <svg xmlns="http://www.w3.org/2000/svg" width="20.985" height="20.985" viewBox="0 0 20.985 20.985">
                                    <path id="Path_38" data-name="Path 38" d="M6.3,16.788a2.1,2.1,0,1,0,2.1,2.1A2.1,2.1,0,0,0,6.3,16.788ZM0,0V2.1H2.1l3.777,7.974L4.407,12.591A3.728,3.728,0,0,0,4.2,13.64a2.1,2.1,0,0,0,2.1,2.1H18.886v-2.1H6.715a.226.226,0,0,1-.21-.21v-.1l.944-1.784h7.764A1.914,1.914,0,0,0,17,10.492l3.777-6.82a.578.578,0,0,0,.21-.525A.991.991,0,0,0,19.935,2.1H4.407L3.462,0ZM16.788,16.788a2.1,2.1,0,1,0,2.1,2.1A2.1,2.1,0,0,0,16.788,16.788Z" fill="#c50026" />
                                </svg>
                            </a>
                        </div>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6 col-sm-6">
                    <div class="item-container">
                        <div class="img-cont">
                            <img src="{{ asset('images/stelki.png') }}" alt="">
                            <span class="label">-15%</span>
                            <a class="title" href="">Гумена стелка за багажник Frogum - BMW e61 - (2004-2010)</a>
                        </div>
                        <div class="price-cont">
                            <span class="old-price">100.00лв. </span>
                            <span class="new-price">74.32 лв.</span>
                            <p class="saving-m">Вие спестявате: <span>23.40 лв.</span> </p>
                            <p class="in-stock">Налично</p>
                        </div>
                        <div class="btn-cont">
                            <a class="primary-btn" href="#">Разгледай</a>
                            <a class="primary-btn outline" href="">
                                <svg xmlns="http://www.w3.org/2000/svg" width="20.985" height="20.985" viewBox="0 0 20.985 20.985">
                                    <path id="Path_38" data-name="Path 38" d="M6.3,16.788a2.1,2.1,0,1,0,2.1,2.1A2.1,2.1,0,0,0,6.3,16.788ZM0,0V2.1H2.1l3.777,7.974L4.407,12.591A3.728,3.728,0,0,0,4.2,13.64a2.1,2.1,0,0,0,2.1,2.1H18.886v-2.1H6.715a.226.226,0,0,1-.21-.21v-.1l.944-1.784h7.764A1.914,1.914,0,0,0,17,10.492l3.777-6.82a.578.578,0,0,0,.21-.525A.991.991,0,0,0,19.935,2.1H4.407L3.462,0ZM16.788,16.788a2.1,2.1,0,1,0,2.1,2.1A2.1,2.1,0,0,0,16.788,16.788Z" fill="#c50026" />
                                </svg>
                            </a>
                        </div>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6 col-sm-6">
                    <div class="item-container">
                        <div class="img-cont">
                            <img src="{{ asset('images/lepilo.png') }}" alt="">

                            <!-- <span class="label">-15%</span> -->

                            <a class="title" href="">Лепило за реотани Visbella</a>
                        </div>
                        <div class="price-cont">

                            <!-- <span class="old-price">100.00лв. </span>
                            <span class="new-price">74.32 лв.</span>
                            <p class="saving-m">Вие спестявате: <span>23.40 лв.</span> </p> -->

                            <span class="price">11.99 лв.</span>

                            <p class="in-stock">Налично</p>
                        </div>
                        <div class="btn-cont">
                            <a class="primary-btn" href="#">Разгледай</a>
                            <a class="primary-btn outline" href="">
                                <svg xmlns="http://www.w3.org/2000/svg" width="20.985" height="20.985" viewBox="0 0 20.985 20.985">
                                    <path id="Path_38" data-name="Path 38" d="M6.3,16.788a2.1,2.1,0,1,0,2.1,2.1A2.1,2.1,0,0,0,6.3,16.788ZM0,0V2.1H2.1l3.777,7.974L4.407,12.591A3.728,3.728,0,0,0,4.2,13.64a2.1,2.1,0,0,0,2.1,2.1H18.886v-2.1H6.715a.226.226,0,0,1-.21-.21v-.1l.944-1.784h7.764A1.914,1.914,0,0,0,17,10.492l3.777-6.82a.578.578,0,0,0,.21-.525A.991.991,0,0,0,19.935,2.1H4.407L3.462,0ZM16.788,16.788a2.1,2.1,0,1,0,2.1,2.1A2.1,2.1,0,0,0,16.788,16.788Z" fill="#c50026" />
                                </svg>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>--}}
    @include('partials.home.special-offers')
    <section id="new-offer">
        <div class="container">
            <div class="header-section">
                <h2 class="h1">НОВИ <span>ПРОДУКТИ</span></h2>
                <p>РАЗГЛЕДАЙТЕ НАШИТЕ СПЕЦИАЛНИ ПРЕДЛОЖЕНИЯ НА ПРИЯТЕЛСКИ ЦЕНИ</p>
            </div>
            <div class="row row-col-padding">
                <div class="col-lg-3 col-md-6 col-sm-6">
                    <div class="item-container">
                        <div class="img-cont">
                            <img src="{{ asset('images/stelki.png') }}" alt="">
                            <span class="label">-15%</span>
                            <a class="title" href="">Гумена стелка за багажник Frogum - BMW e61 - (2004-2010)</a>
                        </div>
                        <div class="price-cont">
                            <span class="old-price">100.00лв. </span>
                            <span class="new-price">74.32 лв.</span>
                            <p class="saving-m">Вие спестявате: <span>23.40 лв.</span> </p>
                            <p class="in-stock">Налично</p>
                        </div>
                        <div class="btn-cont">
                            <a class="primary-btn" href="#">Разгледай</a>
                            <a class="primary-btn outline" href="">
                                <svg xmlns="http://www.w3.org/2000/svg" width="20.985" height="20.985" viewBox="0 0 20.985 20.985">
                                    <path id="Path_38" data-name="Path 38" d="M6.3,16.788a2.1,2.1,0,1,0,2.1,2.1A2.1,2.1,0,0,0,6.3,16.788ZM0,0V2.1H2.1l3.777,7.974L4.407,12.591A3.728,3.728,0,0,0,4.2,13.64a2.1,2.1,0,0,0,2.1,2.1H18.886v-2.1H6.715a.226.226,0,0,1-.21-.21v-.1l.944-1.784h7.764A1.914,1.914,0,0,0,17,10.492l3.777-6.82a.578.578,0,0,0,.21-.525A.991.991,0,0,0,19.935,2.1H4.407L3.462,0ZM16.788,16.788a2.1,2.1,0,1,0,2.1,2.1A2.1,2.1,0,0,0,16.788,16.788Z" fill="#c50026" />
                                </svg>
                            </a>
                        </div>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6 col-sm-6">
                    <div class="item-container">
                        <div class="img-cont">
                            <img src="{{ asset('images/lepilo.png') }}" alt="">
                            <!-- <span class="label">-15%</span> -->
                            <a class="title" href="">Лепило за реотани Visbella</a>
                        </div>
                        <div class="price-cont">

                            <!-- <span class="old-price">100.00лв. </span>
                            <span class="new-price">74.32 лв.</span>
                            <p class="saving-m">Вие спестявате: <span>23.40 лв.</span> </p> -->

                            <span class="price">11.99 лв.</span>

                            <p class="in-stock">Налично</p>
                        </div>
                        <div class="btn-cont">
                            <a class="primary-btn" href="#">Разгледай</a>
                            <a class="primary-btn outline" href="">
                                <svg xmlns="http://www.w3.org/2000/svg" width="20.985" height="20.985" viewBox="0 0 20.985 20.985">
                                    <path id="Path_38" data-name="Path 38" d="M6.3,16.788a2.1,2.1,0,1,0,2.1,2.1A2.1,2.1,0,0,0,6.3,16.788ZM0,0V2.1H2.1l3.777,7.974L4.407,12.591A3.728,3.728,0,0,0,4.2,13.64a2.1,2.1,0,0,0,2.1,2.1H18.886v-2.1H6.715a.226.226,0,0,1-.21-.21v-.1l.944-1.784h7.764A1.914,1.914,0,0,0,17,10.492l3.777-6.82a.578.578,0,0,0,.21-.525A.991.991,0,0,0,19.935,2.1H4.407L3.462,0ZM16.788,16.788a2.1,2.1,0,1,0,2.1,2.1A2.1,2.1,0,0,0,16.788,16.788Z" fill="#c50026" />
                                </svg>
                            </a>
                        </div>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6 col-sm-6">
                    <div class="item-container">
                        <div class="img-cont">
                            <img src="{{ asset('images/stelki.png') }}" alt="">
                            <span class="label">-15%</span>
                            <a class="title" href="">Гумена стелка за багажник Frogum - BMW e61 - (2004-2010)</a>
                        </div>
                        <div class="price-cont">
                            <span class="old-price">100.00лв. </span>
                            <span class="new-price">74.32 лв.</span>
                            <p class="saving-m">Вие спестявате: <span>23.40 лв.</span> </p>
                            <p class="in-stock">Налично</p>
                        </div>
                        <div class="btn-cont">
                            <a class="primary-btn" href="#">Разгледай</a>
                            <a class="primary-btn outline" href="">
                                <svg xmlns="http://www.w3.org/2000/svg" width="20.985" height="20.985" viewBox="0 0 20.985 20.985">
                                    <path id="Path_38" data-name="Path 38" d="M6.3,16.788a2.1,2.1,0,1,0,2.1,2.1A2.1,2.1,0,0,0,6.3,16.788ZM0,0V2.1H2.1l3.777,7.974L4.407,12.591A3.728,3.728,0,0,0,4.2,13.64a2.1,2.1,0,0,0,2.1,2.1H18.886v-2.1H6.715a.226.226,0,0,1-.21-.21v-.1l.944-1.784h7.764A1.914,1.914,0,0,0,17,10.492l3.777-6.82a.578.578,0,0,0,.21-.525A.991.991,0,0,0,19.935,2.1H4.407L3.462,0ZM16.788,16.788a2.1,2.1,0,1,0,2.1,2.1A2.1,2.1,0,0,0,16.788,16.788Z" fill="#c50026" />
                                </svg>
                            </a>
                        </div>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6 col-sm-6">
                    <div class="item-container">
                        <div class="img-cont">
                            <img src="{{ asset('images/lepilo.png') }}" alt="">
                            <!-- <span class="label">-15%</span> -->
                            <a class="title" href="">Лепило за реотани Visbella</a>
                        </div>
                        <div class="price-cont">

                            <!-- <span class="old-price">100.00лв. </span>
                            <span class="new-price">74.32 лв.</span>
                            <p class="saving-m">Вие спестявате: <span>23.40 лв.</span> </p> -->

                            <span class="price">11.99 лв.</span>

                            <p class="in-stock">Налично</p>
                        </div>
                        <div class="btn-cont">
                            <a class="primary-btn" href="#">Разгледай</a>
                            <a class="primary-btn outline" href="">
                                <svg xmlns="http://www.w3.org/2000/svg" width="20.985" height="20.985" viewBox="0 0 20.985 20.985">
                                    <path id="Path_38" data-name="Path 38" d="M6.3,16.788a2.1,2.1,0,1,0,2.1,2.1A2.1,2.1,0,0,0,6.3,16.788ZM0,0V2.1H2.1l3.777,7.974L4.407,12.591A3.728,3.728,0,0,0,4.2,13.64a2.1,2.1,0,0,0,2.1,2.1H18.886v-2.1H6.715a.226.226,0,0,1-.21-.21v-.1l.944-1.784h7.764A1.914,1.914,0,0,0,17,10.492l3.777-6.82a.578.578,0,0,0,.21-.525A.991.991,0,0,0,19.935,2.1H4.407L3.462,0ZM16.788,16.788a2.1,2.1,0,1,0,2.1,2.1A2.1,2.1,0,0,0,16.788,16.788Z" fill="#c50026" />
                                </svg>
                            </a>
                        </div>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6 col-sm-6">
                    <div class="item-container">
                        <div class="img-cont">
                            <img src="{{ asset('images/stelki.png') }}" alt="">
                            <span class="label">-15%</span>
                            <a class="title" href="">Гумена стелка за багажник Frogum - BMW e61 - (2004-2010)</a>
                        </div>
                        <div class="price-cont">
                            <span class="old-price">100.00лв. </span>
                            <span class="new-price">74.32 лв.</span>
                            <p class="saving-m">Вие спестявате: <span>23.40 лв.</span> </p>
                            <p class="in-stock">Налично</p>
                        </div>
                        <div class="btn-cont">
                            <a class="primary-btn" href="#">Разгледай</a>
                            <a class="primary-btn outline" href="">
                                <svg xmlns="http://www.w3.org/2000/svg" width="20.985" height="20.985" viewBox="0 0 20.985 20.985">
                                    <path id="Path_38" data-name="Path 38" d="M6.3,16.788a2.1,2.1,0,1,0,2.1,2.1A2.1,2.1,0,0,0,6.3,16.788ZM0,0V2.1H2.1l3.777,7.974L4.407,12.591A3.728,3.728,0,0,0,4.2,13.64a2.1,2.1,0,0,0,2.1,2.1H18.886v-2.1H6.715a.226.226,0,0,1-.21-.21v-.1l.944-1.784h7.764A1.914,1.914,0,0,0,17,10.492l3.777-6.82a.578.578,0,0,0,.21-.525A.991.991,0,0,0,19.935,2.1H4.407L3.462,0ZM16.788,16.788a2.1,2.1,0,1,0,2.1,2.1A2.1,2.1,0,0,0,16.788,16.788Z" fill="#c50026" />
                                </svg>
                            </a>
                        </div>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6 col-sm-6">
                    <div class="item-container">
                        <div class="img-cont">
                            <img src="{{ asset('images/lepilo.png') }}" alt="">
                            <!-- <span class="label">-15%</span> -->
                            <a class="title" href="">Лепило за реотани Visbella</a>
                        </div>
                        <div class="price-cont">

                            <!-- <span class="old-price">100.00лв. </span>
                            <span class="new-price">74.32 лв.</span>
                            <p class="saving-m">Вие спестявате: <span>23.40 лв.</span> </p> -->

                            <span class="price">11.99 лв.</span>

                            <p class="in-stock">Налично</p>
                        </div>
                        <div class="btn-cont">
                            <a class="primary-btn" href="#">Разгледай</a>
                            <a class="primary-btn outline" href="">
                                <svg xmlns="http://www.w3.org/2000/svg" width="20.985" height="20.985" viewBox="0 0 20.985 20.985">
                                    <path id="Path_38" data-name="Path 38" d="M6.3,16.788a2.1,2.1,0,1,0,2.1,2.1A2.1,2.1,0,0,0,6.3,16.788ZM0,0V2.1H2.1l3.777,7.974L4.407,12.591A3.728,3.728,0,0,0,4.2,13.64a2.1,2.1,0,0,0,2.1,2.1H18.886v-2.1H6.715a.226.226,0,0,1-.21-.21v-.1l.944-1.784h7.764A1.914,1.914,0,0,0,17,10.492l3.777-6.82a.578.578,0,0,0,.21-.525A.991.991,0,0,0,19.935,2.1H4.407L3.462,0ZM16.788,16.788a2.1,2.1,0,1,0,2.1,2.1A2.1,2.1,0,0,0,16.788,16.788Z" fill="#c50026" />
                                </svg>
                            </a>
                        </div>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6 col-sm-6">
                    <div class="item-container">
                        <div class="img-cont">
                            <img src="{{ asset('images/stelki.png') }}" alt="">
                            <span class="label">-15%</span>
                            <a class="title" href="">Гумена стелка за багажник Frogum - BMW e61 - (2004-2010)</a>
                        </div>
                        <div class="price-cont">
                            <span class="old-price">100.00лв. </span>
                            <span class="new-price">74.32 лв.</span>
                            <p class="saving-m">Вие спестявате: <span>23.40 лв.</span> </p>
                            <p class="in-stock">Налично</p>
                        </div>
                        <div class="btn-cont">
                            <a class="primary-btn" href="#">Разгледай</a>
                            <a class="primary-btn outline" href="">
                                <svg xmlns="http://www.w3.org/2000/svg" width="20.985" height="20.985" viewBox="0 0 20.985 20.985">
                                    <path id="Path_38" data-name="Path 38" d="M6.3,16.788a2.1,2.1,0,1,0,2.1,2.1A2.1,2.1,0,0,0,6.3,16.788ZM0,0V2.1H2.1l3.777,7.974L4.407,12.591A3.728,3.728,0,0,0,4.2,13.64a2.1,2.1,0,0,0,2.1,2.1H18.886v-2.1H6.715a.226.226,0,0,1-.21-.21v-.1l.944-1.784h7.764A1.914,1.914,0,0,0,17,10.492l3.777-6.82a.578.578,0,0,0,.21-.525A.991.991,0,0,0,19.935,2.1H4.407L3.462,0ZM16.788,16.788a2.1,2.1,0,1,0,2.1,2.1A2.1,2.1,0,0,0,16.788,16.788Z" fill="#c50026" />
                                </svg>
                            </a>
                        </div>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6 col-sm-6">
                    <div class="item-container">
                        <div class="img-cont">
                            <img src="{{ asset('images/lepilo.png') }}" alt="">
                            <!-- <span class="label">-15%</span> -->
                            <a class="title" href="">Лепило за реотани Visbella</a>
                        </div>
                        <div class="price-cont">

                            <!-- <span class="old-price">100.00лв. </span>
                            <span class="new-price">74.32 лв.</span>
                            <p class="saving-m">Вие спестявате: <span>23.40 лв.</span> </p> -->

                            <span class="price">11.99 лв.</span>

                            <p class="in-stock">Налично</p>
                        </div>
                        <div class="btn-cont">
                            <a class="primary-btn" href="#">Разгледай</a>
                            <a class="primary-btn outline" href="">
                                <svg xmlns="http://www.w3.org/2000/svg" width="20.985" height="20.985" viewBox="0 0 20.985 20.985">
                                    <path id="Path_38" data-name="Path 38" d="M6.3,16.788a2.1,2.1,0,1,0,2.1,2.1A2.1,2.1,0,0,0,6.3,16.788ZM0,0V2.1H2.1l3.777,7.974L4.407,12.591A3.728,3.728,0,0,0,4.2,13.64a2.1,2.1,0,0,0,2.1,2.1H18.886v-2.1H6.715a.226.226,0,0,1-.21-.21v-.1l.944-1.784h7.764A1.914,1.914,0,0,0,17,10.492l3.777-6.82a.578.578,0,0,0,.21-.525A.991.991,0,0,0,19.935,2.1H4.407L3.462,0ZM16.788,16.788a2.1,2.1,0,1,0,2.1,2.1A2.1,2.1,0,0,0,16.788,16.788Z" fill="#c50026" />
                                </svg>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        </div>
    </section>
    <section id="brands-sliders">
        <div class="container">
            <div class="header-section">
                <h2 class="h1">Потърси <span>по фирма или автомобил</span></h2>
            </div>
            <div class=brands>
                <div class="brands-carousel">
                    <div class="img-cont">
                        <a href="#">
                            <img src="{{ asset('images/brands/br1.png') }}" alt="">
                        </a>
                        <a href="#">
                            <img src="{{ asset('images/brands/br2.png') }}" alt="">
                        </a>
                        <a href="#">
                            <img src="{{ asset('images/brands/br3.png') }}" alt="">
                        </a>
                        <a href="#">
                            <img src="{{ asset('images/brands/br4.png') }}" alt="">
                        </a>
                    </div>
                    <div class="img-cont">
                        <a href="#">
                            <img src="{{ asset('images/brands/br5.png') }}" alt="">
                        </a>
                        <a href="#">
                            <img src="{{ asset('images/brands/br6.png') }}" alt="">
                        </a>
                        <a href="#">
                            <img src="{{ asset('images/brands/br1.png') }}" alt="">
                        </a>
                        <a href="#">
                            <img src="{{ asset('images/brands/br2.png') }}" alt="">
                        </a>
                    </div>
                    <div class="img-cont">
                        <a href="#">
                            <img src="{{ asset('images/brands/br3.png') }}" alt="">
                        </a>
                        <a href="#">
                            <img src="{{ asset('images/brands/br4.png') }}" alt="">
                        </a>
                        <a href="#">
                            <img src="{{ asset('images/brands/br5.png') }}" alt="">
                        </a>
                        <a href="#">
                            <img src="{{ asset('images/brands/br6.png') }}" alt="">
                        </a>
                    </div>
                    <div class="img-cont">
                        <a href="#">
                            <img src="{{ asset('images/brands/br1.png') }}" alt="">
                        </a>
                        <a href="#">
                            <img src="{{ asset('images/brands/br2.png') }}" alt="">
                        </a>
                        <a href="#">
                            <img src="{{ asset('images/brands/br3.png') }}" alt="">
                        </a>
                        <a href="#">
                            <img src="{{ asset('images/brands/br4.png') }}" alt="">
                        </a>
                    </div>
                    <div class="img-cont">
                        <a href="#">
                            <img src="{{ asset('images/brands/br5.png') }}" alt="">
                        </a>
                        <a href="#">
                            <img src="{{ asset('images/brands/br6.png') }}" alt="">
                        </a>
                        <a href="#">
                            <img src="{{ asset('images/brands/br1.png') }}" alt="">
                        </a>
                        <a href="#">
                            <img src="{{ asset('images/brands/br2.png') }}" alt="">
                        </a>
                    </div>
                    <div class="img-cont">
                        <a href="#">
                            <img src="{{ asset('images/brands/br3.png') }}" alt="">
                        </a>
                        <a href="#">
                            <img src="{{ asset('images/brands/br4.png') }}" alt="">
                        </a>
                        <a href="#">
                            <img src="{{ asset('images/brands/br5.png') }}" alt="">
                        </a>
                        <a href="#">
                            <img src="{{ asset('images/brands/br6.png') }}" alt="">
                        </a>
                    </div>
                    <div class="img-cont">
                        <a href="#">
                            <img src="{{ asset('images/brands/br1.png') }}" alt="">
                        </a>
                        <a href="#">
                            <img src="{{ asset('images/brands/br2.png') }}" alt="">
                        </a>
                        <a href="#">
                            <img src="{{ asset('images/brands/br3.png') }}" alt="">
                        </a>
                        <a href="#">
                            <img src="{{ asset('images/brands/br4.png') }}" alt="">
                        </a>
                    </div>
                    <div class="img-cont">
                        <a href="#">
                            <img src="{{ asset('images/brands/br5.png') }}" alt="">
                        </a>
                        <a href="#">
                            <img src="{{ asset('images/brands/br6.png') }}" alt="">
                        </a>
                        <a href="#">
                            <img src="{{ asset('images/brands/br1.png') }}" alt="">
                        </a>
                        <a href="#">
                            <img src="{{ asset('images/brands/br2.png') }}" alt="">
                        </a>
                    </div>
                    <div class="img-cont">
                        <a href="#">
                            <img src="{{ asset('images/brands/br3.png') }}" alt="">
                        </a>
                        <a href="#">
                            <img src="{{ asset('images/brands/br4.png') }}" alt="">
                        </a>
                        <a href="#">
                            <img src="{{ asset('images/brands/br5.png') }}" alt="">
                        </a>
                        <a href="#">
                            <img src="{{ asset('images/brands/br6.png') }}" alt="">
                        </a>
                    </div>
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
</main>
@endsection
