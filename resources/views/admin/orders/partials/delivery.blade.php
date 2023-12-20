<div class="card card-flush py-4 flex-row-fluid" style="width: 600px;">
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
        <div class="row">
            <!--begin::Label-->
            <div class="col">
                <label class="required form-label">Начин на плащане</label>
                <select class="form-select mb-2" data-hide-search="true" data-placeholder="Изберете метод за плащане" name="payment_method" id="kt_ecommerce_edit_order_payment" v-model="payment">
                    @foreach($order->getPaymentMethodList() as $key=>$method)
                    <option value="{{$key}}" @if( old('payment_method')==$key || $order->payment == $key) selected @endif>{{$method}}</option>
                    @endforeach
                </select>
            </div>

            <div class="col">
                <label class="required form-label">Начин на доставка</label>
                <select class="form-select" name="delivery" v-model="delivery_method" data-placeholder="Начин на доставка">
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
            </div>
        </div>
        <div class="row">
            <div class="col" v-if="delivery_method == 'office' || delivery_method == 'address'">
                <label class="required form-label">Куриер</label>
                <select class="form-select mb-2" data-placeholder="Изберете куриер" name="courier" v-model="courier" id="courier">
                    <option value="speedy">Спиди</option>
                    <option value="econt">Еконт</option>
                </select>
            </div>

            <div class="col" v-if="courier">
                <label class="required form-label">Населено място</label>
                <select class="form-select" v-model="selected_city" name="city" id="city" data-placeholder="Изберете населено място">
                    <option></option>
                </select>
            </div>
        </div>

        <div class="col" v-if="selected_city && delivery_method == 'office'">
            <label class="required form-label">Офис</label>
            <select class="form-select mb-2" data-placeholder="Изберете офис на куриер" name="courier_office" v-model="office" id="office">
            </select>
        </div>


        <div v-if="courier && delivery_method =='address'" class="d-flex flex-column flex-md-row gap-5">
            <div class="fv-row flex-row-fluid">
                <!--begin::Label-->
                <label class="required form-label">Адрес</label>
                <!--end::Label-->
                <!--begin::Input-->
                <input type="text" class="form-control" placeholder="Въведете ул. и номер" name="street">
                <!--end::Input-->
            </div>
        </div>
        <!--end::Card body-->

    </div>
    <!--end::Order details-->
    <div class="card-footer">
        <div class="text-muted fs-7">Доставка:
            <span id="kt_ecommerce_edit_order_total_price">@if($order->free_delivery) Безплатна доставка @elseif($order->b2b_delivery_method) {{$order->getB2bDeliveryName}} @else @{{delivery_price}} лв. @endif</span>
        </div>
        <div class="text-muted fs-7"> Тегло:
            <span id="kt_ecommerce_edit_order_total_weight">@{{total_weight}} кг.</span>
        </div>
        <div class="fw-bolder fs-4">Крайна сума:
            <span id="kt_ecommerce_edit_order_final_price">@{{final_price}} лв.</span>
        </div>
    </div>
</div>