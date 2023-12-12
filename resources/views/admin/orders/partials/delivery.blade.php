<div class="card card-flush py-4">
    <!--begin::Card header-->
    <div class="card-header">
        <div class="card-title">
            <h2>Информация за доставка</h2>
        </div>
    </div>
    <!--end::Card header-->
    <!--begin::Card body-->
    <div class="card-body pt-0">
        <!--begin::Billing address-->
        <div class="fv-row">
            <!--begin::Label-->
            <label class="required form-label">Методи за плащане</label>
            <!--end::Label-->
            <!--begin::Select2-->
            <select class="form-select mb-2" data-control="select2" data-hide-search="true" data-placeholder="Изберете метод за плащане" name="payment_method" id="kt_ecommerce_edit_order_payment">
                <option></option>
                @foreach($order->getPaymentMethodList() as $key=>$method)
                <option value="{{$key}}" @if( old('payment_method')==$key || $order->payment == $key) selected @endif>{{$method}}</option>
                @endforeach
            </select>
        </div>
        <div class="d-flex flex-column gap-5 gap-md-7">
            <select class="form-select" data-control="select2" data-placeholder="Изберете начин на доставка" name="delivery" v-model="delivery_method">
                <optgroup label="С куриер">
                    <option value="office">Доставка до офис на куриер</option>
                    <option value="address">Доставка до адрес с куриер</option>
                </optgroup>
                <optgroup label="B2B">
                    <option value="1">С транспорт на фирма ПАОЛО</option>
                    <option value="2">До склад Димитровград</option>
                    <option value="3">До склад София</option>
                    <option value="5">До склад Пловдив</option>
                </optgroup>
            </select>
            <!--begin::Title-->

            <!--end::Title-->

            <!--begin::Input group-->
            <div id="delivery_office" v-if="delivery_method=='office'" class="d-flex d-none flex-column flex-md-row gap-5">
                <div class="fv-row flex-row-fluid">
                    <!--begin::Label-->
                    <label class="required form-label">Офис</label>
                    <select class="form-select" data-control="select2" data-placeholder="Изберете област" name="delivery">
                        <option></option>
                        @foreach($states as $state)
                        <option value="{{$state->id}}">{{$state->name}}</option>
                        @endforeach
                    </select>
                </div>
            </div>
            <div id="delivery_address" class="d-flex d-none flex-column flex-md-row gap-5">
                <div class="fv-row flex-row-fluid">
                    <!--begin::Label-->
                    <label class="required form-label">Област</label>
                    <select class="form-select" data-control="select2" data-placeholder="Изберете област" name="delivery">
                        <option></option>
                        @foreach($states as $state)
                        <option value="{{$state->id}}">{{$state->name}}</option>
                        @endforeach
                    </select>
                </div>
                <div class="flex-row-fluid">
                    <!--begin::Label-->
                    <label class="required form-label">Населено място</label>
                    <!--end::Label-->
                    <!--begin::Input-->
                    <input class="form-control" name="city" placeholder="" value="" />
                    <!--end::Input-->
                </div>
                <div class="fv-row flex-row-fluid">
                    <!--begin::Label-->
                    <label class="required form-label">Пощенски код</label>
                    <!--end::Label-->
                    <!--begin::Input-->
                    <input class="form-control" name="postcode" placeholder="" value="" />
                    <!--end::Input-->
                </div>
            </div>
            <!--end::Input group-->
            <!--begin::Input group-->
            <div id="address" class="d-none flex-column flex-md-row gap-5">
                <div class="fv-row flex-row-fluid">
                    <!--begin::Label-->
                    <label class="required form-label">Адрес</label>
                    <!--end::Label-->
                    <!--begin::Input-->
                    <input class="form-control" name="address" placeholder="Въведете адрес на доставката" value="" />
                    <!--end::Input-->
                </div>
            </div>


            <!-- Choose delivery type -->
            <div id="office" class="d-none flex-column flex-md-row gap-5">
                <div class="fv-row flex-row-fluid">
                    <!--begin::Label-->
                    <label class="required form-label">Изберете куриер</label>
                    <select :class="{selected : courier}" name="courier" id="courier" v-model="courier" data-control="select2">
                        <option :value="null" hidden>Изберете куриер</option>
                        <option value="econt">Еконт</option>
                        <option value="speedy">Speedy</option>
                    </select>
                    @error('courier') <span class="form-text text-danger">{{ $message }}</span> @enderror

                </div>
            </div>

            <!-- Choose delivery city -->
            <div class="select-container city">
                <label for="city">Град &ast;</label>
                <input type="hidden" name="city_text" id="city-hidden-text" :value="city">
                <div class="inputs-container">
                    <div v-if="courier" class="select-style">
                        <div v-if="courier == 'econt'">
                            <select name="city" id="city" data-url="{{ route('data.econt.cities') }}">
                                <option v-if="city_id" :value="city_id" selected="selected">@{{ city }}</option>
                            </select>
                        </div>
                        <div v-else>
                            <select name="city" id="city" data-url="{{ route('data.speedy.cities') }}">
                                <option v-if="city_id" :value="city_id" selected="selected">@{{ city }}</option>
                            </select>
                        </div>
                    </div>
                    <div v-else class="select-style">
                        <div class="select-style">
                            <select disabled>
                                <option value="">Не е избран куриер</option>
                            </select>
                        </div>
                    </div>
                    @error('city') <span class="form-text text-danger">{{ $message }}</span> @enderror
                </div>
            </div>

            <!-- Choose delivery method -->
            <div class="select-container">
                <label for="delivery-method">Тип доставка &ast;</label>
                <div v-if="courier" class="select-style">
                    <select :class="{selected : delivery_method} " name="delivery_method" id="delivery-method" v-model="delivery_method">
                        <option :value="null" hidden>Изберете начин</option>
                        <option value="office">До офис</option>
                        <option value="address">До врата</option>
                    </select>
                </div>
                <div v-else class="select-style">
                    <div class="select-style">
                        <select disabled>
                            <option value="">Не е избран куриер</option>
                        </select>
                    </div>
                </div>
                @error('delivery_method') <span class="form-text text-danger">{{ $message }}</span> @enderror
            </div>
        </div>

        <div class="hidden-content">
            <div v-if="courier && delivery_method && city_id">
                <div v-if="delivery_method == 'address'" class="delivery-address-container">
                    <h3 class="h4">Адрес за доставка</h3>
                    <div class="form-group">
                        <div class="inputs-container">
                            <label for="first-name">Име &ast;</label>
                            <input type="text" id="first_name" name="first_name" placeholder="Вашето име" v-model="first_name" value="{{ old('first_name') }}">
                            @error('first_name') <span class="form-text text-danger">{{ $message }}</span> @enderror
                        </div>
                        <div class="inputs-container">
                            <label for="last-name">Фамилия &ast;</label>
                            <input type="text" id="last_name" name="last_name" placeholder="Вашата фамилия" v-model="last_name" value="{{ old('last_name') }}">
                            @error('last_name') <span class="form-text text-danger">{{ $message }}</span> @enderror
                        </div>
                        <div class="inputs-container">
                            <label for="phone">Телефон &ast;</label>
                            <input type="tel" id="phone" name="phone" placeholder="п.р 083 822 11 03" v-model="phone" value="{{ old('phone') }}">
                            @error('phone') <span class="form-text text-danger">{{ $message }}</span> @enderror
                        </div>
                        <div class="inputs-container">
                            <label for="email">Имейл &ast;</label>
                            <input type="email" id="email" name="email" placeholder="п.р teodorov@abv.bg" v-model="email" value="{{ old('email') }}">
                            @error('email') <span class="form-text text-danger">{{ $message }}</span> @enderror
                        </div>
                        <div class="inputs-container">
                            <label for="post-code">Пощенски код &ast;</label>
                            <input type="text" id="post-code" name="post_code" v-model="post_code" placeholder="п.р 1000" value="{{ old('post_code') }}">
                            @error('post_code') <span class="form-text text-danger">{{ $message }}</span> @enderror
                        </div>
                        <div class="inputs-container">
                            <label for="street">Улица &ast;</label>
                            <input type="hidden" name="street_text" id="street-hidden-text" :value="street">
                            <select v-if="courier == 'econt'" name="street" id="street" data-url="{{ route('data.econt.streets') }}">
                                <option v-if="street_id" :value="street_id" selected="selected">@{{ street }}</option>
                            </select>
                            <select v-else name="street" id="street" data-url="{{ route('data.speedy.streets') }}">
                                <option v-if="street_id" :value="street_id" selected="selected">@{{ street }}</option>
                            </select>
                        </div>
                        <div class="inputs-container">
                            <label for="address">Блок &ast;</label>
                            <input type="text" id="address" name="address" v-model="address" placeholder="п.р 51" value="{{ old('address') }}">
                        </div>
                    </div>
                </div>
                <div v-if="delivery_method == 'office' && city_id" class="delivary-office-container">
                    <h3 class="h4">Данни за доставка &ast;</h3>
                    <div class="form-group">
                        <div class="inputs-container map">
                            <label>Офис на куриер &ast;</label>
                            <input type="hidden" name="office_address" id="office-hidden-text" :value="office">
                            <select v-if="courier == 'econt' && delivery_method == 'office'" name="office" id="office" data-url="{{ route('data.econt.offices') }}">
                                <option v-if="office_id" :value="office_id" selected="selected">@{{ office }}</option>
                            </select>
                            <select v-if="courier == 'speedy' && delivery_method == 'office'" name="office" id="office" data-url="{{ route('data.speedy.offices') }}">
                                <option v-if="office_id" :value="office_id" selected="selected">@{{ office }}</option>
                            </select>
                            @error('office') <span class="form-text text-danger">{{ $message }}</span> @enderror
                        </div>
                        <div class="inputs-container">
                            <label for="first-name">Име &ast;</label>
                            <input type="text" id="first-name" name="first_name" placeholder="Вашето име" v-model="first_name" value="{{ old('first_name') }}">
                            @error('first_name') <span class="form-text text-danger">{{ $message }}</span> @enderror
                        </div>
                        <div class="inputs-container">
                            <label for="last-name">Фамилия &ast;</label>
                            <input type="text" id="last-name" name="last_name" placeholder="Вашата фамилия" v-model="last_name" value="{{ old('last_name') }}">
                            @error('last_name') <span class="form-text text-danger">{{ $message }}</span> @enderror
                        </div>
                        <div class="inputs-container">
                            <label for="phone">Телефон &ast;</label>
                            <input type="tel" id="phone" name="phone" placeholder="п.р 083 822 11 03" v-model="phone" value="{{ old('phone') }}">
                            @error('phone') <span class="form-text text-danger">{{ $message }}</span> @enderror
                        </div>
                        <div class="inputs-container">
                            <label for="email">Имeйл &ast;</label>
                            <input type="email" id="email" name="email" placeholder="п.р teodorov@abv.bg" v-model="email" value="{{ old('email') }}">
                            @error('email') <span class="form-text text-danger">{{ $message }}</span> @enderror
                        </div>
                    </div>
                </div>
            </div>

            <!--end::Input group-->
        </div>
        <!--end::Billing address-->
    </div>
    <!--end::Card body-->
</div>
<!--end::Order details-->