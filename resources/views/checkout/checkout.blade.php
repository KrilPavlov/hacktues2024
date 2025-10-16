@extends('layouts.master')

@push('head_styles')
    <style>
        .select2-container {
            width: 100% !important;
        }
    </style>
@endpush

@push('scripts')
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
    <script>
        $(document).ready(function() {
            $('#submit-form-btn').on('click', function(e) {
                e.preventDefault();
                if ($('#fname').val() !== '' && $('#lname').val() !== '' && $('#phone').val() !== '' && $(
                        '#email').val() !== '' && $('#delivery-price-input').val() != '') {
                    this.disabled = true;
                    this.form.submit();
                    $(this).addClass('disabled');
                    $('#loadingSpinner').removeClass('d-none');
                }
            });
            $('#submit-form-btn-mobile').on('click', function(e) {
                e.preventDefault();
                if ($('#fname').val() !== '' && $('#lname').val() !== '' && $('#phone').val() !== '' && $(
                        '#email').val() !== '' && $('#delivery-price-input').val() != '') {
                    this.disabled = true;
                    this.form.submit();
                    $(this).addClass('disabled');
                    $('#loadingSpinnerMobile').removeClass('d-none');
                }
            });
        });
    </script>
@endpush

@push('head_scripts')
    <script>
        fbq("track", "InitiateCheckout", {
            content_ids: [{{ $items->implode('id', ',') }}]
        })
    </script>
@endpush

@section('content')

    <link rel="stylesheet" href="{{ asset('css/headline.css') }}">
    <main class="cookie">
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
            <form action="{{ route('checkout.store') }}" method="POST" id="ch-form">
                @csrf
                <input type="hidden" name="delivery_price" id="delivery-price-input" v-model="delivery_price">
                <input type="hidden" name="has_free_delivery" value="{{ $has_free_delivery_product }}"
                    id="has_free_delivery" v-model="has_free_delivery">
                <div class="container">
                    <div class="row">
                        <div class="col-lg-7">
                            <div class="form-wrapper">
                                <h3>Начин на доставката</h3>
                                <input type="hidden" value="{{ $free }}" id="free_delivery">
                                <div class="delivery-meth-cont">
                                    <template v-for="delivery_method in delivery_methods">
                                        <input type="radio" name="shipping-method" v-model="selected_delivery_method"
                                            :value="delivery_method.id" :id="'shipping-method' + delivery_method.id">
                                        <label class="delivery-method" :for="'shipping-method' + delivery_method.id">
                                            <div>
                                                <h5>@{{ delivery_method.name }}</h5>
                                            </div>
                                            <div>
                                                <p>Ще се достави в рамките на @{{ delivery_method.time }} работни дни</p>
                                            </div>
                                            <div v-if="has_free_delivery">
                                                <template>
                                                    <span>Безплатна</span>
                                                </template>
                                            </div>
                                            <div v-else-if="selected_delivery_method == delivery_method.id">
                                                <p>Цена:</p>
                                                @if ($free > 0)
                                                    <template
                                                        v-if="total < {{ $free }} || delivery_method.type == 0">
                                                        <span v-if="delivery_price">@{{ parseFloat(delivery_price).toFixed(2) }} лв.</span>
                                                        <span v-else>Попълни адрес за доставка</span>
                                                    </template>
                                                    <template v-else>
                                                        <span>Безплатна</span>
                                                    </template>
                                                @else
                                                    <span v-if="delivery_price">@{{ parseFloat(delivery_price).toFixed(2) }} лв.</span>
                                                    <span v-else>Попълни адрес за доставка</span>
                                                @endif
                                            </div>
                                        </label>
                                    </template>
                                </div>
                                <h3>Данни за контакт</h3>
                                <div class="form-con">
                                    <div class="form-group">
                                        <input type="text" id="fname" name="first_name"
                                            value="{{ old('first_name') }}" required>
                                        <label for="fname">Име *</label>
                                        @error('first_name')
                                            <span class="text-danger">{{ $message }}</span>
                                        @enderror
                                    </div>
                                    <div class="form-group">
                                        <input type="text" id="lname" name="surname" value="{{ old('surname') }}"
                                            required>
                                        <label for="lname">Фамилия *</label>
                                        @error('surname')
                                            <span class="text-danger">{{ $message }}</span>
                                        @enderror
                                    </div>
                                </div>
                                <div class="form-con">
                                    <div class="form-group">
                                        <input type="text" id="phone" name="phone" value="{{ old('phone') }}"
                                            required>
                                        <label for="phone">Телефон *</label>
                                        @error('phone')
                                            <span class="text-danger">{{ $message }}</span>
                                        @enderror
                                    </div>
                                    <div class="form-group">
                                        <input type="email" id="email" name="mail" value="{{ old('mail') }}"
                                            required>
                                        <label for="email">E-mail *</label>
                                        @error('mail')
                                            <span class="text-danger">{{ $message }}</span>
                                        @enderror
                                    </div>
                                </div>
                                {{-- <div class="conformation">
                            <input type="checkbox" id="phone-conformation" value="1" name="phone_conformation">
                            <label for="phone-conformation">
                                <div>
                                    <p>Потвърждение по телефона</p>
                                </div>
                            </label>
                        </div> --}}
                                <template v-if="selected_delivery_method_object">
                                    <template v-if="is_delivery_to_address">
                                        <h3>Данни за доставка</h3>
                                        <div class="form-con">
                                            <div class="select-container">
                                                <select id="state" name="state">
                                                    <option value="" selected disabled hidden>Област *</option>
                                                    @foreach ($states as $state)
                                                        <option value="{{ $state->id }}">{{ $state->name }}</option>
                                                    @endforeach
                                                </select>
                                                <!-- <label for="state">Област *</label> -->
                                            </div>
                                            <div v-if="is_delivery_speedy_to_address" class="form-group">
                                                <input type="hidden" name="city" id="city-text" v-model="place">
                                                <input type="hidden" name="post_code" id="post-code" v-model="postCode">
                                                <input type="hidden" name="courier" value="speedy">
                                                <select id="speedy-city" name="city_id" class="select2" v-model="city">
                                                    <option value="" selected disabled hidden>Населено място *
                                                    </option>
                                                </select>
                                            </div>
                                            <div v-if="is_delivery_econt_to_address" class="form-group">
                                                <input type="hidden" name="city" id="city-text" v-model="place">
                                                <input type="hidden" name="post_code" id="post-code"
                                                    v-model="postCode">
                                                <input type="hidden" name="courier" value="econt">
                                                <select id="econt-city" name="city_id" class="select2" v-model="city">
                                                    <option value="" selected disabled hidden>Населено място *
                                                    </option>
                                                </select>
                                                <!--                                        <input :class="{ hasContent: place }" v-model="place" type="text" id="city" name="city" value="{{ old('city') }}" required>
                                            <label for="city">Населено място *</label>-->
                                            </div>
                                        </div>
                                        <div class="form-con">
                                            <div class="form-group w-100" :class="{ 'has-content': addr }">
                                                <input :class="{ 'has-content': addr }" v-model="addr" type="text"
                                                    id="address" name="address" value="{{ old('address') }}" required>
                                                <label for="address">Адрес *</label>
                                            </div>
                                        </div>
                                    </template>
                                    <template v-if="is_delivery_speedy_to_office">
                                        <h3>Данни за доставка</h3>
                                        <input type="hidden" name="address" id="office-text">
                                        <input type="hidden" name="courier" value="speedy">
                                        <div class="form-con mb-5">
                                            <div class="select-container n-aft">
                                                <select id="office" class="select2" v-model="office"
                                                    data-ajax-url="{{ route('speedy.offices') }}" name="office">
                                                    <option value="" selected disabled hidden></option>
                                                </select>
                                                <!-- <label for="office">Офис *</label> -->
                                            </div>
                                        </div>
                                    </template>
                                    <template v-if="is_delivery_econt_to_office">
                                        <h3>Данни за доставка</h3>
                                        <input type="hidden" name="address" id="office-text">
                                        <input type="hidden" name="office_code" id="office-code" :value="office_code">
                                        <input type="hidden" name="courier" value="econt">
                                        <div class="form-con mb-5">
                                            <div class="select-container n-aft">
                                                <select id="office" data-ajax-url="{{ route('econt.offices') }}"
                                                    name="office">
                                                    <option value="" selected disabled hidden>Избери офис</option>
                                                </select>
                                            </div>
                                        </div>
                                    </template>
                                </template>

                                <h3>Данни за фактуриране</h3>
                                <div>
                                    <div class='invoice-info'>
                                        <input v-model="invoice" type="checkbox" name="invoice" value="1"
                                            id="new-addr">
                                        <label for="new-addr">
                                            <div>
                                                <p>Добави нов адрес</p>
                                            </div>
                                        </label>
                                        <!--                                <input v-model="invoice" type="radio" name="invoice" value="2" id="old-addr">
                                    <label for="old-addr">
                                        <div>
                                            <p>Използвай данните за доставка</p>
                                        </div>
                                    </label>-->
                                    </div>
                                    <template v-if="invoice == 1">
                                        <div class="form-con">
                                            <div class="form-group">
                                                <input :class="{ 'has-content': comp }" v-model="comp" type="text"
                                                    id="invoice-company" name="invoice_company" value="" required>
                                                <label for="invoice-company">Фирма *</label>
                                            </div>
                                            <div class="form-group">
                                                <input :class="{ 'has-content': eik }" v-model="eik" type="text"
                                                    id="invoice-uic" name="invoice_uic" value="" required>
                                                <label for="invoice-uic">ЕИК *</label>
                                            </div>
                                        </div>
                                        <div class="form-con">
                                            <div class="select-container">
                                                <select id="invoice-state" name="invoice_state">
                                                    <option value="" selected disabled hidden>Област *</option>
                                                    @foreach ($states as $state)
                                                        <option value="{{ $state->id }}">{{ $state->name }}</option>
                                                    @endforeach
                                                </select>
                                                <!-- <label for="state">Област *</label> -->
                                            </div>

                                            <div class="form-group">
                                                <input :class="{ 'has-content': place2 }" v-model="place2" type="text"
                                                    id="invoice-city" name="invoice_city" value="" required>
                                                <label for="invoice-city">Населено място *</label>
                                            </div>
                                        </div>
                                        <div class="form-con">
                                            <div class="form-group w-100" :class="{ 'has-content': addr2 }">
                                                <input :class="{ 'has-content': addr2 }" v-model="addr2" type="text"
                                                    id="invoice-address" name="invoice_address" value="" required>
                                                <label for="invoice-address">Адрес *</label>
                                            </div>
                                            <div class="form-group" :class="{ 'has-content': postCode2 }">
                                                <input :class="{ 'has-content': postCode2 }" v-model="postCode2"
                                                    type="text" id="invoice-postcode" name="invoice_post_code"
                                                    value="" required>
                                                <label for="invoice-postcode">Пощенски код *</label>
                                            </div>
                                        </div>
                                    </template>
                                    <input type="hidden" id="payment-method"
                                        value="{{ isset($leasing_payment) && $leasing_payment ? $leasing_payment['payment'] : null }}">
                                    <input type="hidden" id="down-payment"
                                        value="{{ isset($leasing_payment) && $leasing_payment ? $leasing_payment['down_payment'] : 0 }}">
                                    <input type="hidden" id="leasing-scheme"
                                        value="{{ isset($leasing_payment) && $leasing_payment ? $leasing_payment['leasing_scheme'] : 0 }}">

                                    <h3>Начин на плащане</h3>
                                    <div class='payment-method mb-5'>
                                        <input type="radio" name="payment" value="1" id="in-cash"
                                            v-model="payment">
                                        <label for="in-cash">
                                            <div class="mb-2">
                                                <h5>Плащане при доставка</h5>
                                            </div>
                                            <div>
                                                <p>Наложен платеж с пощенски паричен превод</p>
                                            </div>
                                        </label>
                                        <input type="radio" name="payment" value="4" id="debit-card"
                                            v-model="payment">
                                        <label for="debit-card">
                                            <div>
                                                <h5 class="w-75">Кредитна или дебитна карта</h5>
                                            </div>
                                        </label>
                                        <input type="radio" name="payment" value="2" id="bank-trans"
                                            v-model="payment">
                                        <label for="bank-trans" class='center-radio'>
                                            <div>
                                                <h5>Банков превод</h5>
                                            </div>
                                        </label>
                                        <input type="radio" name="payment" value="5" id="tbi-leasing"
                                            v-model="payment" v-if="final_price > 100 && final_price < 30000">
                                        <label for="tbi-leasing" class='center-radio'
                                            v-if="final_price > 100 && final_price < 30000">
                                            <div>
                                                <h5>На изплащане с tbi bank</h5>
                                            </div>
                                        </label>
                                    </div>
                                    <tbi-calculator v-if="showTbiCalculator" :final-price="final_price.toFixed(2)"
                                        :selected-month="{{ $leasing_payment['leasing_scheme'] ?? 12 }}"
                                        :is-form="false" :tbi-class="''" />
                                    </div>
                                    <div class="form-group">
                                    <h3>Коментар към поръчката</h3>
                                    <textarea name="text" id="comment" autocomplete="off">{{ old('text') }}</textarea>
                                </div>
                            </div>

                        <div class="purchase-details d-block d-md-none mt-5">
                            <div class="sum">
                                <p>Обща сума:</p>
                                <div class="basket__price-wrapper">
                                    <span>@{{ total.toFixed(2) }} лв. /</span> 
                                    <span>@{{total_in_eur}}</span> 
                                </div>
                            </div>
                            <div class="sum" v-if="quantity_discount > 0">
                                <p>Количествена отстъпка:</p>
                                <div class="basket__price-wrapper">
                                    <span>@{{quantity_discount }} лв.</span>
                                    <span>@{{convertToEur(quantity_discount )}}</span> 
                                </div>
                            </div>

                            <div v-if="has_free_delivery" class="delivery-price">
                                <div>
                                    <p>Доставка:</p>   
                                    <template>
                                        <div class="basket__price-wrapper basket__address-wrapper">
                                            <span>Безплатна</span>
                                        </div>
                                    </template>
                                </div>
                                <p class="sm-text">@{{ selected_delivery_method_object.name }} </p>
                            </div>
                            <div v-else-if="selected_delivery_method_object.hasOwnProperty('price')" class="delivery-price">
                                <div>
                                    <p>Доставка:</p>
                                    @if($free > 0)
                                    <template v-if="total < {{ $free }} || (delivery_method_object.hasOwnProperty('type') && delivery_method_object.type == 0)">
                                            <div v-if="delivery_price" class="basket__price-wrapper basket__address-wrapper">
                                                <span>@{{ delivery_price.toFixed(2) }} лв. /</span>
                                                <span>@{{convertToEur(delivery_price)}}</span> 
                                            </div>
                                            <div v-else class="basket__price-wrapper basket__address-wrapper">
                                                <span class="fill-in-address">Попълни адрес за доставка</span>
                                            </div>
                                    </template>
                                    <template v-else>
                                        <div class="basket__price-wrapper basket__address-wrapper">
                                            <span>Безплатна</span>
                                        </div>
                                    </template>
                                    @else
                                        <div v-if="delivery_price" class="basket__price-wrapper basket__address-wrapper">
                                            <span>@{{ delivery_price.toFixed(2) }} лв. /</span>
                                            <span>@{{convertToEur(delivery_price)}}</span> 
                                        </div>
                                        <div v-else class="basket__price-wrapper basket__address-wrapper">
                                            <span class="fill-in-address">Попълни адрес за доставка</span>
                                        </div>
                                    @endif
                                </div>
                                <p class="sm-text">@{{ selected_delivery_method_object.name }} </p>
                            </div>
                            <div class="vat">
                                <p>ДДС 20% (включено):</p>
                                <div class="basket__price-wrapper">
                                        <span>@{{ tax }} лв. /</span>
                                        <span>@{{convertToEur(tax)}}</span>
                                </div>
                            </div>
                            @if($free > 0)
                            @if(Cart::total() < $free) <p class="sm-text red-color-text">(Остават {{ priceFormat($free - Cart::total()) }} лв. / {{convertInEur($free - Cart::total())}} до безплатна доставка)</p>
                                @endif
                                @endif
                                <div class="form-group">
                                    <input type="text" id="promocode" v-model="inputted_promo_code"
                                        placeholder="Въведете купон за отстъпка" name="promocode">
                                    <span class="text-danger" v-if="promo_code_message">@{{ promo_code_message }}</span>
                                </div>
                                <span v-if="promo_code_value_text">@{{ promo_code_value_text }}</span>

                                <span class="border-line"></span>
                                <div class="total-price">
                                    <p>Крайно салдо:</p>
                                    <div class="basket__price-wrapper">
                                    <span class="total-price">@{{ final_price.toFixed(2) }} лв. /</span>
                                    <span class="total-price">@{{convertToEur(final_price)}}</span>
                                    </div>
                                </div>
                                {{-- <div class="checkbox-cont radio-cont">
                            <input type="radio" value="1" name="phone_conformation" id="phone-confirm-yes-m">
                            <label class="phone-confirm-yes" for="phone-confirm-yes-m">Желая потвърждение по телефона</label>
                            <input type="radio" value="0" name="phone_conformation" id="phone-confirm-no-m">
                            <label class="phone-confirm-no" for="phone-confirm-no-m">Не желая потвърждение по телефона</label>
                        </div> --}}
                                <div class="checkbox-cont">
                                    <input type="checkbox" name="privacy_policy_accept" id="privacy-policy-m">
                                    <label for="privacy-policy-m">Приемам общите условия и разрешавам обработката на
                                        личните ми данни, съдържащи се в тази форма само за Вътрешно ползване. Съгласявам се
                                        със законовите норми съгласни ЗЗП и GDPR</label>
                                </div>
                                <button class="primary-btn" type="submit" id="submit-form-btn-mobile"
                                    @click.prevent="submitForm()">
                                    Поръчай
                                    <div id="loadingSpinnerMobile" class="d-none">
                                        &nbsp;
                                        <div class="spinner-border text-dark" role="status">
                                            <span class="sr-only">Loading...</span>
                                        </div>
                                    </div>
                                </button>
                        </div>
                    </div>
                    <div class="col-lg-5">
                        <checkout-cart currency="{{ getCurrency() }}" currency_symbol="{!! getCurrencySymbol() !!}" rate="{{ config('website.eur_bgn_rate') }}"></checkout-cart>
                        {{-- @include('partials.checkout.slider_products')--}}
                        <div class="purchase-details d-none d-md-block">
                            <div class="sum">
                                <p>Обща сума:</p>
                                <div class="basket__price-wrapper">
                                    <span>@{{ total.toFixed(2) }} лв. /</span> 
                                    <span>@{{total_in_eur}}</span> 
                                </div>
                            </div>
                            <div class="sum" v-if="quantity_discount > 0">
                                <p>Кол. отстъпка:</p>
                                <div class="basket__price-wrapper">
                                    <span>@{{quantity_discount }} лв.</span>
                                    <span>@{{convertToEur(quantity_discount )}}</span> 
                                </div>
                                
                            </div>
                            <div class="delivery-price">
                                <div>
                                    <p>Доставка:</p>
                                    @if($has_free_delivery_product)
                                    <template>
                                        <div class="basket__price-wrapper basket__address-wrapper">
                                            <span>Безплатна</span>
                                        </div>
                                    </template>
                                    @elseif($free > 0)
                                    <template v-if="has_free_delivery">
                                        <div class="basket__price-wrapper basket__address-wrapper">
                                            <span>Безплатна</span>
                                        </div>
                                    </template>
                                    <template v-else-if="total < {{ $free }} || (delivery_method_object && delivery_method_object.type == 0)">
                                            <div v-if="delivery_price" class="basket__price-wrapper">
                                                <span>@{{ delivery_price.toFixed(2) }} лв. /</span>
                                                <span>@{{convertToEur(delivery_price)}}</span> 
                                            </div>
                                            <div v-else class="basket__price-wrapper basket__address-wrapper">
                                                <span class="fill-in-address">Попълни адрес за доставка</span>
                                            </div>
                                    </template>
                                    @else
                                        <div v-if="delivery_price > 0" class="basket__price-wrapper basket__address-wrapper">
                                            <span>@{{ delivery_price.toFixed(2) }} лв. /</span>
                                            <span>@{{ convertToEur(delivery_price) }}</span> 
                                        </div>
                                        <div v-else-if="!has_free_delivery" class="basket__price-wrapper basket__address-wrapper">
                                            <span class="fill-in-address">Попълни адрес за доставка</span>
                                        </div>
                                        <div v-else class="basket__price-wrapper basket__address-wrapper">
                                            <span>Безплатна</span>
                                        </div>
                                    @endif
                                </div>
                                <p class="sm-text">@{{ selected_delivery_method_object.name }}</p>
                                @if($free > 0)
                                @if(Cart::total() < $free) <p class="sm-text red-color-text">(Остават {{ priceFormat($free - Cart::total()) }} лв./ {{convertInEur($free - Cart::total())}} до безплатна доставка)</p>
                                    @endif
                                    @endif
                                </div>
                                <div class="vat">
                                    <p>ДДС 20% (включено):</p>
                                    <div class="basket__price-wrapper">
                                        <span>@{{ tax }} лв. /</span>
                                        <span>@{{convertToEur(tax)}}</span>
                                    </div>
                                </div>
                                <div class="form-group">
                                    <input type="text" id="promocode" v-model="inputted_promo_code"
                                        placeholder="Въведете купон за отстъпка" name="promocode"
                                        value="{{ old('promocode') }}">
                                    <span class="text-danger" v-if="promo_code_message">@{{ promo_code_message }}</span>
                                </div>
                                <span v-if="promo_code_value_text">@{{ promo_code_value_text }}</span>
                                <span class="border-line"></span>
                                <div class="total-price">
                                    <p>Крайно салдо:</p>
                                    <div class="basket__price-wrapper">
                                    <span class="total-price">@{{ final_price.toFixed(2) }} лв. /</span>
                                    <span class="total-price">@{{convertToEur(final_price)}}</span>
                                    </div>
                                </div>
                                {{-- <div class="checkbox-cont radio-cont">
                            <input type="radio" value="1" name="phone_conformation" id="phone-confirm-yes">
                            <label class="phone-confirm-yes" for="phone-confirm-yes">Желая потвърждение по телефона</label>
                            <input type="radio" value="0" name="phone_conformation" id="phone-confirm-no">
                            <label class="phone-confirm-no" for="phone-confirm-no">Не желая потвърждение по телефона</label>
                        </div> --}}
                                <div class="checkbox-cont">
                                    <input type="checkbox" name="privacy_policy_accept" id="privacy-policy">
                                    <label for="privacy-policy">Приемам общите условия и разрешавам обработката на личните
                                        ми данни, съдържащи се в тази форма само за Вътрешно ползване. Съгласявам се със
                                        законовите норми съгласни ЗЗП и GDPR</label>
                                </div>
                                <button class="primary-btn" type="submit" id="submit-form-btn"
                                    @click.prevent="submitForm()">Поръчай
                                    <div id="loadingSpinner" class="d-none">
                                        &nbsp;
                                        <div class="spinner-border text-dark" role="status">
                                            <span class="sr-only">Loading...</span>
                                        </div>
                                    </div>
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </form>
        </section>
    </main>
@endsection


@push('head_styles')
    <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Roboto:400,100,300,500">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
    <link rel="stylesheet" href="https://tbibank.support/calculators/assets/css/style1.css">
@endPush
