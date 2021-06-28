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
                                    <h5>Eконт до адрес</h5>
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
                                    <h5>Еконт до офис</h5>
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
                                <div>
                                    <div class='invoice-info'>
                                        <input type="radio" name="invoice" id="new-addr">
                                        <label for="new-addr">
                                            <div>
                                                <p>Добави нов адрес</p>
                                            </div>
                                        </label>
                                        <input type="radio" name="invoice" id="old-addr">
                                        <label for="old-addr">
                                            <div>
                                                <p>Използвай данните за доставка</p>
                                            </div>
                                        </label>
                                    </div>
                                    <h3>Начин на плащане<h3>
                                            <div class='payment-method'>
                                                <input type="radio" name="payment-method" id="in-cash">
                                                <label for="in-cash">
                                                    <div class="mb-2">
                                                        <h5>Плащане при доставка</h5>
                                                    </div>
                                                    <div>
                                                        <p>Наложен платеж с пощенски париченпревод</p>
                                                    </div>
                                                </label>
                                                <input type="radio" name="payment-method" id="debit-card">
                                                <label for="debit-card">
                                                    <div>
                                                        <h5 class="w-75">Кредитна или дебитна карта</h5>
                                                    </div>
                                                </label>
                                                <input type="radio" name="payment-method" id="bank-trans">
                                                <label for="bank-trans" class='center-radio'>
                                                    <div>
                                                        <h5>Банков превод</h5>
                                                    </div>
                                                </label>
                                            </div>
                                            <h3>Коментар към поръчката<h3>
                                                    <div class="form-group">
                                                        <textarea name="" id="comment"></textarea>
                                                        <label for="comment">Вашият Коментар</label>
                                                    </div>
                                </div>
                    </div>

                    <div class="purchase-details d-block d-md-none mt-5">
                        <div class="sum">
                            <p>Обща сума:</p>
                            <span>9.99 лв.</span>
                        </div>
                        <div class="delivery-price">
                            <div>
                                <p>Доставка:</p>
                                <span>6.50 лв.</span>
                            </div>
                            <p class="sm-text">Доставка до адрес от Speedy </p>
                        </div>
                        <div class="vat">
                            <p>ДДС 20% (включено):</p>
                            <span>4.50 лв.</span>
                        </div>
                        <span class="border-line"></span>
                        <div class="total-price">
                            <p>Крайно салдо:</p>
                            <span>32.50 лв.</span>
                        </div>
                        <div class="checkbox-cont">
                            <input type="checkbox" id="privacy-policy-m">
                            <label for="privacy-policy-m">Приемам общите условия и разрешавам обработката на личните ми данни, съдържащи се в тази форма само за Вътрешно ползване. Съгласявам се със законовите норми съгласни ЗЗП и GDPR</label>
                        </div>
                        <button class="primary-btn" type="submit">Финализирай поръчката</button>
                    </div>
                </div>
                <div class="col-lg-4">
                    <div class="basket">
                        <div class="header-basket">
                            <h4>Преглед на количката</h4>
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
                                            <a href=""><svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 20 20">
                                                    <g id="Group_252" data-name="Group 252" transform="translate(0 0.081)">
                                                        <g id="Group_251" data-name="Group 251">
                                                            <g id="Group_250" data-name="Group 250">
                                                                <g id="Ellipse_4" data-name="Ellipse 4" transform="translate(0 -0.081)" fill="none" stroke="#c30026" stroke-width="1">
                                                                    <circle cx="10" cy="10" r="10" stroke="none" />
                                                                    <circle cx="10" cy="10" r="9.5" fill="none" />
                                                                </g>
                                                                <rect id="Rectangle_11" data-name="Rectangle 11" width="1.306" height="8.708" transform="translate(5.646 10.653) rotate(-90)" fill="#c30026" />
                                                            </g>
                                                        </g>
                                                    </g>
                                                </svg></a> <span>2</span> <a href=""><svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 20 20">
                                                    <g id="Group_253" data-name="Group 253" transform="translate(-164 -77.919)">
                                                        <g id="Ellipse_5" data-name="Ellipse 5" transform="translate(164 77.919)" fill="#fff" stroke="#c30026" stroke-width="1">
                                                            <circle cx="10" cy="10" r="10" stroke="none" />
                                                            <circle cx="10" cy="10" r="9.5" fill="none" />
                                                        </g>
                                                        <g id="Union_4" data-name="Union 4" transform="translate(5746.646 920)" fill="#fff">
                                                            <path d="M -5568.79150390625 -831.9282836914062 L -5572.146484375 -831.9282836914062 L -5572.6455078125 -831.9282836914062 L -5573.1455078125 -831.9282836914062 L -5576.50048828125 -831.9282836914062 L -5576.50048828125 -832.234130859375 L -5573.1455078125 -832.234130859375 L -5572.646484375 -832.234130859375 L -5572.146484375 -832.234130859375 L -5568.79150390625 -832.234130859375 L -5568.79150390625 -831.9282836914062 Z" stroke="none" />
                                                            <path d="M -5572.146484375 -828.080322265625 L -5573.1455078125 -828.080322265625 L -5573.1455078125 -831.4282836914062 L -5577.00048828125 -831.4282836914062 L -5577.00048828125 -832.734130859375 L -5573.1455078125 -832.734130859375 L -5573.1455078125 -836.0806884765625 L -5572.146484375 -836.0806884765625 L -5572.146484375 -832.734130859375 L -5568.29150390625 -832.734130859375 L -5568.29150390625 -831.4282836914062 L -5572.146484375 -831.4282836914062 L -5572.146484375 -828.080322265625 Z" stroke="none" fill="#c30026" />
                                                        </g>
                                                    </g>
                                                </svg>

                                            </a>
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
                                            <a href=""><svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 20 20">
                                                    <g id="Group_252" data-name="Group 252" transform="translate(0 0.081)">
                                                        <g id="Group_251" data-name="Group 251">
                                                            <g id="Group_250" data-name="Group 250">
                                                                <g id="Ellipse_4" data-name="Ellipse 4" transform="translate(0 -0.081)" fill="none" stroke="#c30026" stroke-width="1">
                                                                    <circle cx="10" cy="10" r="10" stroke="none" />
                                                                    <circle cx="10" cy="10" r="9.5" fill="none" />
                                                                </g>
                                                                <rect id="Rectangle_11" data-name="Rectangle 11" width="1.306" height="8.708" transform="translate(5.646 10.653) rotate(-90)" fill="#c30026" />
                                                            </g>
                                                        </g>
                                                    </g>
                                                </svg></a> <span>3</span> <a href=""><svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 20 20">
                                                    <g id="Group_253" data-name="Group 253" transform="translate(-164 -77.919)">
                                                        <g id="Ellipse_5" data-name="Ellipse 5" transform="translate(164 77.919)" fill="#fff" stroke="#c30026" stroke-width="1">
                                                            <circle cx="10" cy="10" r="10" stroke="none" />
                                                            <circle cx="10" cy="10" r="9.5" fill="none" />
                                                        </g>
                                                        <g id="Union_4" data-name="Union 4" transform="translate(5746.646 920)" fill="#fff">
                                                            <path d="M -5568.79150390625 -831.9282836914062 L -5572.146484375 -831.9282836914062 L -5572.6455078125 -831.9282836914062 L -5573.1455078125 -831.9282836914062 L -5576.50048828125 -831.9282836914062 L -5576.50048828125 -832.234130859375 L -5573.1455078125 -832.234130859375 L -5572.646484375 -832.234130859375 L -5572.146484375 -832.234130859375 L -5568.79150390625 -832.234130859375 L -5568.79150390625 -831.9282836914062 Z" stroke="none" />
                                                            <path d="M -5572.146484375 -828.080322265625 L -5573.1455078125 -828.080322265625 L -5573.1455078125 -831.4282836914062 L -5577.00048828125 -831.4282836914062 L -5577.00048828125 -832.734130859375 L -5573.1455078125 -832.734130859375 L -5573.1455078125 -836.0806884765625 L -5572.146484375 -836.0806884765625 L -5572.146484375 -832.734130859375 L -5568.29150390625 -832.734130859375 L -5568.29150390625 -831.4282836914062 L -5572.146484375 -831.4282836914062 L -5572.146484375 -828.080322265625 Z" stroke="none" fill="#c30026" />
                                                        </g>
                                                    </g>
                                                </svg>
                                            </a>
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
                                            <a href=""><svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 20 20">
                                                    <g id="Group_252" data-name="Group 252" transform="translate(0 0.081)">
                                                        <g id="Group_251" data-name="Group 251">
                                                            <g id="Group_250" data-name="Group 250">
                                                                <g id="Ellipse_4" data-name="Ellipse 4" transform="translate(0 -0.081)" fill="none" stroke="#c30026" stroke-width="1">
                                                                    <circle cx="10" cy="10" r="10" stroke="none" />
                                                                    <circle cx="10" cy="10" r="9.5" fill="none" />
                                                                </g>
                                                                <rect id="Rectangle_11" data-name="Rectangle 11" width="1.306" height="8.708" transform="translate(5.646 10.653) rotate(-90)" fill="#c30026" />
                                                            </g>
                                                        </g>
                                                    </g>
                                                </svg></a> <span>1</span> <a href="">
                                                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 20 20">
                                                    <g id="Group_253" data-name="Group 253" transform="translate(-164 -77.919)">
                                                        <g id="Ellipse_5" data-name="Ellipse 5" transform="translate(164 77.919)" fill="#fff" stroke="#c30026" stroke-width="1">
                                                            <circle cx="10" cy="10" r="10" stroke="none" />
                                                            <circle cx="10" cy="10" r="9.5" fill="none" />
                                                        </g>
                                                        <g id="Union_4" data-name="Union 4" transform="translate(5746.646 920)" fill="#fff">
                                                            <path d="M -5568.79150390625 -831.9282836914062 L -5572.146484375 -831.9282836914062 L -5572.6455078125 -831.9282836914062 L -5573.1455078125 -831.9282836914062 L -5576.50048828125 -831.9282836914062 L -5576.50048828125 -832.234130859375 L -5573.1455078125 -832.234130859375 L -5572.646484375 -832.234130859375 L -5572.146484375 -832.234130859375 L -5568.79150390625 -832.234130859375 L -5568.79150390625 -831.9282836914062 Z" stroke="none" />
                                                            <path d="M -5572.146484375 -828.080322265625 L -5573.1455078125 -828.080322265625 L -5573.1455078125 -831.4282836914062 L -5577.00048828125 -831.4282836914062 L -5577.00048828125 -832.734130859375 L -5573.1455078125 -832.734130859375 L -5573.1455078125 -836.0806884765625 L -5572.146484375 -836.0806884765625 L -5572.146484375 -832.734130859375 L -5568.29150390625 -832.734130859375 L -5568.29150390625 -831.4282836914062 L -5572.146484375 -831.4282836914062 L -5572.146484375 -828.080322265625 Z" stroke="none" fill="#c30026" />
                                                        </g>
                                                    </g>
                                                </svg>
                                            </a>
                                        </div>
                                    </div>
                                    <div class="price">
                                        <p>Цена: </p><span> 9.99</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="slider-products">

                        <div class="single-item">
                            <div>
                                <div class="image-container">
                                    <img src="{{ asset('images/cart-image.png') }}" alt="">
                                </div>
                                <div class="details">
                                    <p>Комплект Ветробрани за BMW x3 e83 5 врати (2003-2010) - 4 броя в комплект</p>
                                    <div class="price">
                                        <p>Цена: </p><span> 9.99</span>
                                    </div>
                                </div>
                            </div>
                            <a class="primary-btn outline" href="javascript:;">Добави</a>
                        </div>
                        <div class="single-item">
                            <div>
                                <div class="image-container">
                                    <img src="{{ asset('images/cart-image.png') }}" alt="">
                                </div>
                                <div class="details">
                                    <p>Комплект Ветробрани за BMW x3 e83 5 врати (2003-2010) - 4 броя в комплект</p>
                                    <div class="price">
                                        <p>Цена: </p><span> 9.99</span>
                                    </div>
                                </div>
                            </div>
                            <a class="primary-btn outline" href="javascript:;">Добави</a>
                        </div>
                        <div class="single-item">
                            <div>
                                <div class="image-container">
                                    <img src="{{ asset('images/cart-image.png') }}" alt="">
                                </div>
                                <div class="details">
                                    <p>Комплект Ветробрани за BMW x3 e83 5 врати (2003-2010) - 4 броя в комплект</p>
                                    <div class="price">
                                        <p>Цена: </p><span> 9.99</span>
                                    </div>
                                </div>
                            </div>
                            <a class="primary-btn outline" href="javascript:;">Добави</a>
                        </div>
                    </div>
                    <div class="purchase-details d-none d-md-block">
                        <div class="sum">
                            <p>Обща сума:</p>
                            <span>9.99 лв.</span>
                        </div>
                        <div class="delivery-price">
                            <div>
                                <p>Доставка:</p>
                                <span>6.50 лв.</span>
                            </div>
                            <p class="sm-text">Доставка до адрес от Speedy </p>
                        </div>
                        <div class="vat">
                            <p>ДДС 20% (включено):</p>
                            <span>4.50 лв.</span>
                        </div>
                        <span class="border-line"></span>
                        <div class="total-price">
                            <p>Крайно салдо:</p>
                            <span>32.50 лв.</span>
                        </div>
                        <div class="checkbox-cont">
                            <input type="checkbox" id="privacy-policy"> 
                            <label for="privacy-policy">Приемам общите условия и разрешавам обработката на личните ми данни, съдържащи се в тази форма само за Вътрешно ползване. Съгласявам се със законовите норми съгласни ЗЗП и GDPR</label>
                        </div>
                        <button class="primary-btn" type="submit">Финализирай поръчката</button>
                    </div>
                </div>
            </div>
        </div>
    </section>
</main>
@endsection