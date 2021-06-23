@extends('layouts.master')
@section('content')
<link rel="stylesheet" href="{{ asset('css/headline.css') }}">
<main>
    <section class="headline">
        <div class="breadcrumbs">
            <span class="count">
                <ul>
                    <li><a href="https://maxauto24.com/">Начало</a>
                        <p></p>
                    </li>
                    <li>Поръчване</li>
                </ul>
            </span>
        </div>
        <span class="count">
            <h1><strong>Финализирай </strong>поръчката</h1>
        </span>
    </section>
    <section id="checkout-form">
        <div class="container">
            <div class="row">
                <div class="col-lg-8">
                    <div>
                        <input type="radio" name="delivery-address" id="speeady-address">
                        <label class="delivery-method" for="speeady-address">
                            <div>
                                <h3>Speedy до адрес</h3>
                            </div>
                            <div>
                                <p>Ще се достави в рамките на 1-2 работни дни</p>
                            </div>
                            <div>
                                <p>Цена:</p>
                                <span>6.50 лв</span>
                            </div>
                        </label>
                        <input type="radio" name="delivery-address" id="speeady-office">
                        <label class="delivery-method" for="speeady-address">
                            <div>
                                <h3>Speedy до офис</h3>
                            </div>
                            <div>
                                <p>Ще се достави в рамките на 1-2 работни дни</p>
                            </div>
                            <div>
                                <p>Цена:</p>
                                <span>4.50 лв</span>
                            </div>
                        </label>
                        <input type="radio" name="delivery-address" id="ekont-address">
                        <label class="delivery-method" for="speeady-address">
                            <div>
                                <h3>EКОНТ до адресс</h3>
                            </div>
                            <div>
                                <p>Ще се достави в рамките на 1-2 работни дни</p>
                            </div>
                            <div>
                                <p>Цена:</p>
                                <span>6.50 лв</span>
                            </div>
                        </label>
                        <input type="radio" name="delivery-address" id="ekont-office">
                        <label class="delivery-method" for="speeady-address">
                            <div>
                                <h3>Speedy до адрес</h3>
                            </div>
                            <div>
                                <p>Ще се достави в рамките на 1-2 работни дни</p>
                            </div>
                            <div>
                                <p>Цена:</p>
                                <span>4.50 лв</span>
                            </div>
                        </label>
                    </div>
                </div>
                <div class="col-lg-4"></div>
            </div>
        </div>
    </section>
</main>
@endsection