@extends('layouts.master')

@push('scripts')
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
@endpush

@section('content')
<link rel="stylesheet" href="{{ asset('css/headline.css') }}">
<main>
    <section class="headline">
        <div class="breadcrumbs">
            <span class="count">
                <ul>
                    <li><a href="{{ route('home') }}">Начало</a>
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
        <form action="" method="POST">
            @csrf
        <div class="container">
            <div class="row">
                <div class="col-lg-8">
                    <div class="form-wrapper">
                        <h3>Начин на доставката</h3>
                        <div class="delivery-meth-cont">
                            <template v-for="delivery_method in delivery_methods">
                                <input type="radio" name="shipping-method" v-model="selected_delivery_method" :value="delivery_method.id" :id="'shipping-method'+delivery_method.id">
                                <label class="delivery-method" :for="'shipping-method'+delivery_method.id">
                                    <div>
                                        <h5>@{{ delivery_method.name }}</h5>
                                    </div>
                                    <div>
                                        <p>Ще се достави в рамките на @{{ delivery_method.time }} работни дни</p>
                                    </div>
                                    <div>
                                        <p>Цена:</p>
                                        <span>@{{ delivery_method.price.toFixed(2) }} лв</span>
                                    </div>
                                </label>
                            </template>
                        </div>
                        <h3>Данни за контакт</h3>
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
                        <h3>Данни за доставка</h3>
                        <template v-if="selected_delivery_method_object">
                            <template v-if="selected_delivery_method_object.type == 0">
                                <div class="form-con">
                                    <div class="select-container">
                                        <select id="state" name="state">
                                            <option value="" selected disabled hidden></option>
                                            @foreach($states as $state)
                                                <option value="{{ $state->id }}">{{ $state->name }}</option>
                                            @endforeach
                                        </select>
                                        <label for="state">Област *</label>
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
                            </template>
                            <template v-else>
                                <div class="form-con">
                                    <div class="select-container">
                                        <select v-if="selected_delivery_method_object.courier == 2" id="office" class="select2" data-ajax-url="{{ route('deliveries.speedy-offices') }}" name="office">
                                            <option value="" selected disabled hidden></option>
                                        </select>
                                        <label for="office">Офис *</label>
                                    </div>
                                </div>
                            </template>
                        </template>

                        <h3>Данни за фактуриране</h3>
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
                            <h3>Начин на плащане</h3>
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
                            <h3>Коментар към поръчката</h3>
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
                        <checkout-cart></checkout-cart>
{{--                    @include('partials.checkout.slider_products')--}}
                    <div class="purchase-details d-none d-md-block">
                        <div class="sum">
                            <p>Обща сума:</p>
                            <span>@{{ total }} лв.</span>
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
                            <span>@{{ tax }} лв.</span>
                        </div>
                        <span class="border-line"></span>
                        <div class="total-price">
                            <p>Крайно салдо:</p>
                            <span>@{{ total }} лв.</span>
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
        </form>
    </section>
</main>
@endsection
