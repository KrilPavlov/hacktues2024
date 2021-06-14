@extends('layouts.master')
@section('content')
<main>
    <section id="hero">
        <div class="container-fluid">
            <div class="slider">
                <div>
                    <div class="image-container">
                        <img src="{{ asset('images/slider-image.jpg') }}" alt="Hero image">
                    </div>
                    <div class="slogan-cont">
                        <div class="title-container">
                            <h1>Потърсете всички налични <br> Части за вашата кола</h1>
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
                            <h1>Потърсете всички налични <br> Части за вашата кола</h1>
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
                            <h1>Потърсете всички налични <br> Части за вашата кола</h1>
                        </div>
                        <a class="primary-btn white" href="">Разгледай</a>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <section id="search-by-car">
        <div class="container">
            <h2>Потърсете всички налични <br> Части за вашата кола</h2>
            <div class="form-container">
                <form action="" method="GET">
                    <div class="row row-col-padding">
                        <div class="col-lg-3">
                        <div class="select-container">
                        <select id="brand" name="brand" v-model="selectedBrand">
                            <option value="" disabled hidden>Марка</option>
                            <option value="Audi">Audi</option>
                            <option value="BMW">BMW</option>
                        </select>
                    </div>
                        </div>
                        <div class="col-lg-3">
                        <div class="select-container"> 
                        <select id="model" name="model">
                            <option value="" selected disabled hidden>Модел</option>
                            <option value="1">А6</option>
                            <option value="1">А4</option>
                        </select>
                    </div>
                        </div>
                        <div class="col-lg-3">
                        <div class="select-container">
                        <select id="cylinders" name="cylinders">
                            <option value="" selected disabled hidden>Година</option>
                            <option value="1">2010</option>
                            <option value="2">2020</option>
                            <option value=3>2000</option>
                        </select>
                    </div>
                        </div>
                        <div class="col-lg-3">
                             <button type="submit" class="primary-btn">Покажи</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </section>
</main>
@endsection