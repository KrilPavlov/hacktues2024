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

            <div class="fv-row" v-if="delivery_by_courier">
                <!--begin::Label-->
                <label class="required form-label">Куриер</label>
                <!--end::Label-->
                <!--begin::Select2-->
                <select class="form-select mb-2" data-placeholder="Изберете куриер" name="courier" v-model="courier" id="courier">
                    <option value="speedy">Спиди</option>
                    <option value="econt">Еконт</option>
                </select>
            </div>

            <!--begin::Input group-->
            <div class="d-flex flex-column flex-md-row gap-5" v-if="courier">
                <div class="fv-row flex-row-fluid">
                    <!--begin::Label-->
                    <label class="required form-label">Населено място</label>
                    <select class="form-select" v-model="selected_city"name="city" id="city" data-placeholder="Изберете населено място">
                        <option></option>
                    </select>
                </div>
            </div>

            <div class="fv-row" v-if="selected_city && delivery_method == 'office'">
                <!--begin::Label-->
                <label class="required form-label">Офис</label>
                <!--end::Label-->
                <!--begin::Select2-->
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
        </div>
        <!--end::Card body-->
    </div>
    <!--end::Order details-->