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
                    <div class="form-wrapper">
                        <h3>Начин на доставката</h3>
                        <div class="delivery-meth-cont">
                            <input type="radio" name="delivery-address" id="speeady-address">
                            <label class="delivery-method" for="speeady-address">
                                <div>
                                    <h5>Speedy до адрес</h5>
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
                            <label class="delivery-method" for="speeady-office">
                                <div>
                                    <h5>Speedy до офис</h5>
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
                            <label class="delivery-method" for="ekont-address">
                                <div>
                                    <h5>EКОНТ до адресс</h5>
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
                            <label class="delivery-method" for="ekont-office">
                                <div>
                                    <h5>Speedy до адрес</h5>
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
                        <h3>Данни за контакта</h3>
                        <div class="form-con">
                            <div class="form-group">
                                <input type="text" id="fname" name="f_name" value="" required>
                                <label for="">Име *</label>
                            </div>
                            <div class="form-group">
                                <input type="text" id="lname" name="l_name" value="" required>
                                <label for="lname">Фамилия *</label>
                            </div>
                        </div>
                        <div class="form-con">
                            <div class="form-group">
                                <input type="text" id="fname" name="f_name" value="" required>
                                <label for="">Телефон *</label>
                            </div>
                            <div class="form-group">
                                <input type="text" id="lname" name="l_name" value="" required>
                                <label for="lname">E-mail *</label>
                            </div>
                        </div>
                        <h3>Данни за контакта</h3>
                        <div class="form-con">
                            <div class="select-container">
                                <select id="city" name="city">
                                    <option value="" selected disabled hidden></option>
                                    <option value="Sofia">София</option>
                                    <option valur="Plovdiv">Пловдив</option>
                                </select>
                                <label for="brand">Област *</label>
                            </div>
                            <div class="form-group">
                                <input type="text" id="city" name="city" value="" required>
                                <label for="city">Населено място *</label>
                            </div>
                        </div>
                        <div class="form-con">
                            <div class="form-group">
                                <input type="text" id="address" name="address" value="" required>
                                <label for="address">Адрес *</label>
                            </div>
                            <div class="form-group">
                                <input type="text" id="postcode" name="post_code" value="" required>
                                <label for="postcode">Пощенски коде *</label>
                            </div>
                        </div>
                        <h3>Данни за фактуриране<h3>
                        
                    </div>
                </div>
                <div class="col-lg-4"></div>
            </div>
        </div>
    </section>
</main>
@endsection