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
        function validateB2bCheckout() {
            var errors = [];

            if (!$('#fname').val().trim()) errors.push('Името е задължително');
            if (!$('#lname').val().trim()) errors.push('Фамилията е задължителна');
            if (!$('#phone').val().trim()) errors.push('Телефонът е задължителен');
            if (!$('#email').val().trim()) errors.push('Email адресът е задължителен');
            if ($('#email').val() && !$('#email').val().match(/^[^\s@]+@[^\s@]+\.[^\s@]+$/)) errors.push('Невалиден email адрес');

            var shippingMethod = $('input[name="shipping_method"]:checked').val();
            if (!shippingMethod) errors.push('Моля изберете начин на доставка');

            var payment = $('input[name="payment"]:checked').val();
            if (!payment) errors.push('Моля изберете начин на плащане');

            if (!$('#privacy-policy').is(':checked') && !$('#privacy-policy-m').is(':checked')) {
                errors.push('Моля приемете общите условия');
            }

            if (shippingMethod == '4' || shippingMethod == '1') {
                var shippingDetails = $('input[name="shipping_details"]:checked').val();
                if (!shippingDetails) {
                    if (!$('#shipping-country').val()) errors.push('Моля изберете държава за доставка');
                    if (!$('#shipping-state').val().trim()) errors.push('Моля попълнете област за доставка');
                    if (!$('#shipping-city').val().trim()) errors.push('Моля попълнете населено място за доставка');
                    if (!$('#shipping-address').val().trim()) errors.push('Моля попълнете адрес за доставка');
                    if (!$('#shipping-postcode').val().trim()) errors.push('Моля попълнете пощенски код за доставка');
                }
            }

            if ($('input[name="invoice"]:checked').val() == '1') {
                var invoiceDetails = $('input[name="invoice_details"]:checked').val();
                if (!invoiceDetails) {
                    if (!$('#invoice-company').val().trim()) errors.push('Моля попълнете фирма за фактура');
                    if (!$('#invoice-uic').val().trim()) errors.push('Моля попълнете ЕИК за фактура');
                    if (!$('#invoice-country').val()) errors.push('Моля изберете държава за фактура');
                    if (!$('#invoice-state').val().trim()) errors.push('Моля попълнете област за фактура');
                    if (!$('#invoice-city').val().trim()) errors.push('Моля попълнете населено място за фактура');
                    if (!$('#invoice-address').val().trim()) errors.push('Моля попълнете адрес за фактура');
                    if (!$('#invoice-postcode').val().trim()) errors.push('Моля попълнете пощенски код за фактура');
                }
            }

            return errors;
        }

        function showErrors(errors) {
            var items = errors.map(function(e) { return '<li><p>' + e + '</p></li>'; }).join('');
            var html = '<div id="checkout-js-validation-errors" class="error-messages"><ul>' + items + '</ul></div>';
            $('#checkout-js-validation-errors').remove();
            $('#checkout-form-b2b .form-wrapper').prepend(html);
            $('html, body').animate({ scrollTop: $('#checkout-form-b2b').offset().top - 100 }, 500);
        }

        $('#submit-form-btn, #submit-form-btn-mobile').on('click', function(e) {
            e.preventDefault();

            var errors = validateB2bCheckout();
            if (errors.length > 0) {
                showErrors(errors);
                return false;
            }

            var $btn = $(this);
            var $form = $btn.closest('form');
            var spinnerId = $btn.attr('id') === 'submit-form-btn' ? 'loadingSpinner' : 'loadingSpinnerMobile';

            $btn.prop('disabled', true);
            $btn.addClass('disabled');
            $('#' + spinnerId).removeClass('d-none');
            $('#checkout-js-validation-errors').remove();

            $form[0].submit();
        });
    });
</script>
@endpush

@section('content')
<!--<script>
    fbq("track", "InitiateCheckout");
</script>-->

<link rel="stylesheet" href="{{ asset('css/headline.css') }}">
<link rel="stylesheet" href="{{ asset('css/styleb2b.css') }}">
<main class="cookie">
    <section class="headline p-0">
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
    <section id="checkout-form-b2b" class="b2b">
        <form action="{{ route('b2b.checkout.store') }}" method="POST">
            @csrf
            <div class="container">
                <div class="row">
                    <div class="col-lg-7">
                        @if($errors->any())
                        <div class="error-messages">
                            <ul>
                                @foreach($errors->all() as $error)
                                    <li>
                                        <p>{{ $error }}</p>
                                    </li>
                                @endforeach
                            </ul>
                        </div>
                        @endif

                        <div class="form-wrapper">
                            <h3>Начин на доставката</h3>
                            <div class="delivery-meth-cont">
                                <div class="info-msg-cont">
                                    <p class="info-msg">Минималната цена за доставка с Еконт / Спиди е {{ dualPriceFormat(80 / 1.95583) }}.</p>
                                    <p class="info-msg">Минималната цена за доставка с транспорт на фирма ПАОЛО е {{ dualPriceFormat(200 / 1.95583) }}.</p>
                                </div>
                                <template v-for="delivery_method in delivery_methods" v-if="total >= delivery_method.min_price">
                                    <input type="radio" name="shipping_method" v-model="selected_delivery_method" :value="delivery_method.id" :id="'shipping-method'+delivery_method.id">
                                    <label class="delivery-method" :for="'shipping-method'+delivery_method.id">
                                        <div>
                                            <h5>@{{ delivery_method.name }}</h5>
                                        </div>
                                    </label>
                                </template>
                            </div>

                            <h3>Данни за контакт</h3>
                            <div class="form-con">
                                <div class="form-group">
                                    <input type="text" id="fname" name="first_name" value="{{ old('first_name') ?? Auth::user()->name }}" required>
                                    <label for="fname">Име *</label>
                                </div>
                                <div class="form-group">
                                    <input type="text" id="lname" name="surname" value="{{ old('surname') ?? Auth::user()->surname }}" required>
                                    <label for="lname">Фамилия *</label>
                                </div>
                            </div>
                            <div class="form-con">
                                <div class="form-group">
                                    <input type="text" id="phone" name="phone" value="{{ old('phone') ?? Auth::user()->phone }}" required>
                                    <label for="phone">Телефон *</label>
                                </div>
                                <div class="form-group">
                                    <input type="email" id="email" name="email" value="{{ old('email') ?? Auth::user()->email }}" required>
                                    <label for="email">Email *</label>
                                </div>
                            </div>

                            <template v-if="selected_delivery_method && selected_delivery_method_object.requires_address">
                                <h3>Данни за доставка</h3>
                                <div class="delivery-b2b">
                                    <div class="labels">
                                        @foreach($shippings as $shipping)
                                            <input type="radio" name="shipping_details" v-model="shipping_details" value="{{ $shipping->id }}" id="shipping-details-{{ $shipping->id }}">
                                            <label class="label" for="shipping-details-{{ $shipping->id }}">
                                                <div class="invoice-label">
                                                    @if($shipping->countryRelation)
                                                        <p>Държава:<span>{{ $shipping->countryRelation->name }}</span></p>
                                                    @endif
                                                    @if($shipping->state)
                                                        <p>Област:<span>{{ $shipping->state }}</span></p>
                                                    @endif
                                                    <p>Населено място:<span>{{ $shipping->city }}</span></p>
                                                    <p>Адрес:<span>{{ $shipping->address }}</span></p>
                                                    <p>Пощенски код:<span>{{ $shipping->zip }}</span></p>
                                                </div>
                                            </label>
                                        @endforeach
                                    </div>

                                    <div class="form-con">
                                        <div class="select-container">
                                            <select id="shipping-country" name="shipping_country" class="b2b">
                                                <option value="" selected disabled hidden>
                                                    Държава
                                                    <template v-if="shipping_details == null">&ast;</template>
                                                </option>
                                                @foreach($countries as $country)
                                                    <option value="{{ $country->id }}">{{ $country->name }}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                    </div>
                                    <div class="form-con">
                                        <div class="form-group">
                                            <input :class="{ hasContent: shipping_state }" v-model="shipping_state" type="text" id="shipping-state" name="shipping_state" :required="shipping_details == null">
                                            <label for="shipping-city">
                                                Област
                                                <template v-if="shipping_details == null">&ast;</template>
                                            </label>
                                        </div>

                                        <div class="form-group">
                                            <input :class="{ hasContent: shipping_city }" v-model="shipping_city" type="text" id="shipping-city" name="shipping_city" :required="shipping_details == null">
                                            <label for="shipping-city">
                                                Населено място
                                                <template v-if="shipping_details == null">&ast;</template>
                                            </label>
                                        </div>
                                    </div>
                                    <div class="form-con">
                                        <div class="form-group">
                                            <input :class="{ hasContent: shipping_address }" v-model="shipping_address" type="text" id="shipping-address" name="shipping_address" :required="shipping_details == null">
                                            <label for="shipping-address">
                                                Адрес
                                                <template v-if="shipping_details == null">&ast;</template>
                                            </label>
                                        </div>
                                        <div class="form-group">
                                            <input :class="{ hasContent: shipping_post_code }" v-model="shipping_post_code" type="text" id="shipping-postcode" name="shipping_post_code" :required="shipping_details == null">
                                            <label for="shipping-postcode">
                                                Пощенски код
                                                <template v-if="shipping_details == null">&ast;</template>
                                            </label>
                                        </div>
                                    </div>
                                </div>
                            </template>

                            <template>
                                <h3>Данни за фактуриране</h3>
                                <div class="d-flex align-items-center mb-4">
                                    <input type="hidden" name="invoice" value="0">
                                    <input type="checkbox" name="invoice" v-model="want_invoice" value="1" id="want-invoice">
                                    <label class="ml-3 mb-0" for="want-invoice">Желая фактура</label>
                                </div>
                                <div class="invoice-b2b" v-if="want_invoice">
                                    <!-- Ако има адрес за фактура  -->
                                    <div class="labels">
                                        @foreach($billings as $billing)
                                        <input type="radio" name="invoice_details" v-model="invoice_details" value="{{ $billing->id }}" id="invoice-details-{{ $billing->id }}">
                                        <label class="label" for="invoice-details-{{ $billing->id }}">
                                            <div class="invoice-label">
                                                <h5 class="w-75">{{ $billing->company }}</h5>
                                                <p>Фирма:<span>{{ $billing->company }}</span></p>
                                                <p>ЕИК:<span>{{ $billing->vat }}</span></p>
                                                @if($billing->state)
                                                    <p>Област:<span>{{ $billing->state }}</span></p>
                                                @endif
                                                <p>Населено място:<span>{{ $billing->city }}</span></p>
                                                <p>Адрес:<span>{{ $billing->address }}</span></p>
                                                <p>Пощенски код:<span>{{ $billing->zip }}</span></p>
                                            </div>
                                        </label>
                                        @endforeach
                                    </div>

                                    <!-- Ако няма адрес за фактура  -->
                                    <div class="form-con">
                                        <div class="form-group">
                                            <input :class="{ hasContent: company }" v-model="company" type="text" id="invoice-company" name="invoice_company">
                                            <label for="invoice-company">
                                                Фирма
                                                <template v-if="invoice_details == null">&ast;</template>
                                            </label>
                                        </div>
                                        <div class="form-group">
                                            <input :class="{ hasContent: eik }" v-model="eik" type="text" id="invoice-uic" name="invoice_uic">
                                            <label for="invoice-uic">
                                                ЕИК
                                                <template v-if="invoice_details == null">&ast;</template>
                                            </label>
                                        </div>
                                    </div>
                                    <div class="form-con">
                                            <div class="select-container mr-0">
                                                <select id="invoice-country" class="b2b" name="invoice_country">
                                                    <option value="" selected disabled hidden>
                                                        Държава
                                                        <template v-if="invoice_details == null">&ast;</template>
                                                    </option>
                                                    @foreach($countries as $country)
                                                        <option value="{{ $country->id }}">{{ $country->name }}</option>
                                                    @endforeach
                                                </select>
                                            </div>
                                    </div>
                                    <div class="form-con">
                                        <div class="form-group">
                                            <input :class="{ hasContent: billing_state }" v-model="billing_state" type="text" id="invoice-state" name="invoice_state" required>
                                            <label for="invoice-state">
                                                Област
                                                <template v-if="invoice_details == null">&ast;</template>
                                            </label>
                                        </div>

                                        <div class="form-group">
                                            <input :class="{ hasContent: billing_city }" v-model="billing_city" type="text" id="invoice-city" name="invoice_city" required>
                                            <label for="invoice-city">
                                                Населено място
                                                <template v-if="invoice_details == null">&ast;</template>
                                            </label>
                                        </div>
                                    </div>
                                    <div class="form-con">
                                        <div class="form-group">
                                            <input :class="{ hasContent: billing_address }" v-model="billing_address" type="text" id="invoice-address" name="invoice_address" required>
                                            <label for="invoice-address">
                                                Адрес
                                                <template v-if="invoice_details == null">&ast;</template>
                                            </label>
                                        </div>
                                        <div class="form-group">
                                            <input :class="{ hasContent: billing_post_code }" v-model="billing_post_code" type="text" id="invoice-postcode" name="invoice_post_code" required>
                                            <label for="invoice-postcode">
                                                Пощенски код
                                                <template v-if="invoice_details == null">&ast;</template>
                                            </label>
                                        </div>
                                    </div>
                                </div>

                            </template>

                            <h3>Начин на плащане</h3>
                            <div class='payment-method'>
                                <input type="radio" name="payment" value="1" id="in-cash">
                                <label for="in-cash">
                                    <div class="mb-2">
                                        <h5>В брой</h5>
                                    </div>
                                </label>
                            </div>
                            <h3>Коментар към поръчката</h3>
                            <div class="form-group">
                                <textarea name="text" id="comment" autocomplete="off">{{ old('text') }}</textarea>
                                <label for="comment">Вашият Коментар</label>
                            </div>
                        </div>

                        <div class="purchase-details d-block d-md-none mt-5">
                            <div class="sum">
                                <p>Обща сума:</p>
                                <div class="basket__price-wrapper">
                                    <span>@{{convertToEur(original_total)}}</span>
                                </div>
                            </div>
                            @if(Auth::user()->see_vat)
                            <div class="vat">
                                <p>ДДС 20% (включено):</p>
                                 <div class="basket__price-wrapper">
                                        <span>@{{convertToEur(tax)}}</span>
                                </div>
                            </div>
                            @endif
                            <div class="disc" v-if="save_total">
                                Отстъпка:</p>
                               <div class="basket__price-wrapper">
                                        <span>@{{convertToEur(save_total)}}</span>
                                </div>
                            </div>
                            <span class="border-line"></span>
                            <div class="total-price">
                                <p>Крайно салдо:</p>
                                <div class="basket__price-wrapper">
                                        <span class="total-price">@{{convertToEur(final_price)}}</span>
                                </div>
                            </div>
                            <div class="checkbox-cont">
                                <input type="checkbox" name="privacy_policy_accept" id="privacy-policy-m">
                                <label for="privacy-policy-m">Приемам общите условия и разрешавам обработката на личните ми данни, съдържащи се в тази форма само за Вътрешно ползване. Съгласявам се със законовите норми съгласни ЗЗП и GDPR</label>
                            </div>
                            <button class="primary-btn" type="submit" id="submit-form-btn-mobile" :disabled="total < 40.90">
                                Финализирай поръчката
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
                        <checkout-cart currency="{{ getCurrency()}}" currency_symbol="{!! getCurrencySymbol() !!}" rate="{{ config('website.eur_bgn_rate') }}"></checkout-cart>
                        <div class="purchase-details d-none d-md-block">
                            <div class="sum">
                                <p>Обща сума:</p>
                                {{-- @if(getCurrency() == 'EUR')
                                    <span>@{{ original_total_eur }} &euro;</span>
                                @else --}}
                                <div class="basket__price-wrapper">
                                    <span>@{{convertToEur(original_total)}}</span>
                                </div>
                                {{-- @endif --}}
                            </div>
                            <div class="delivery-price">
                                @if(Auth::user()->see_vat)
                                <div class="vat">
                                    <p>ДДС 20% (включено):</p>
                                    {{-- @if(getCurrency() == 'EUR')
                                        <span>@{{ tax_eur }} &euro;</span>
                                    @else --}}
                                    <div class="basket__price-wrapper">
                                        <span>@{{convertToEur(tax)}}</span>
                                    </div>
                                    {{-- @endif --}}

                                </div>
                                @endif
                                <div class="disc" v-if="save_total">
                                    <p>Отстъпка:</p>
                                    {{-- @if(getCurrency() == 'EUR')
                                        <span>@{{ save_total_eur }} &euro;</span>
                                    @else --}}
                                    <div class="basket__price-wrapper">
                                        <span>@{{convertToEur(save_total)}}</span>
                                    </div>
                                    {{-- @endif --}}
                                </div>
                                <span class="border-line"></span>
                                <div class="total-price">
                                    <p>Крайно салдо:</p>
                                    {{-- @if(getCurrency() == 'EUR')
                                        <span>@{{ final_price_eur }} &euro;</span>
                                    @else --}}
                                    <div class="basket__price-wrapper">
                                        <span class="total-price">@{{convertToEur(final_price)}}</span>
                                    </div>
                                    {{-- @endif --}}
                                </div>
                                <div class="checkbox-cont">
                                    <input type="checkbox" name="privacy_policy_accept" id="privacy-policy">
                                    <label for="privacy-policy">Приемам общите условия и разрешавам обработката на личните ми данни, съдържащи се в тази форма само за Вътрешно ползване. Съгласявам се със законовите норми съгласни ЗЗП и GDPR</label>
                                </div>
                                <button class="primary-btn" type="submit" id="submit-form-btn" :disabled="total < 40.90">Финализирай поръчката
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
            </div>
        </form>
    </section>
</main>
@endsection
