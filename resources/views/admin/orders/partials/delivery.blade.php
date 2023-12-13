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
            <select class="form-select" name="delivery" v-model="delivery_method">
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
            <div v-if="delivery_method =='office'" class="d-flex flex-column flex-md-row gap-5">
                <div class="fv-row flex-row-fluid">
                    <!--begin::Label-->
                    <label class="required form-label">Град</label>
                    <select class="form-select select2" name="city" id="city" data-ajax-url="{{ route('speedy.cities') }}">>
                        <option></option>
                        <option value="{{$states->first()->id}}">{{$states->first()->name}}</option>
                    </select>
                </div>
            </div>
            <div v-if="delivery_method =='address'" class="d-flex flex-column flex-md-row gap-5">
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
        </div>
        <!--end::Card body-->
    </div>
    <!--end::Order details-->

    @push('scripts')

    <script>
        $(document).ready(function() {
            var speedy_city_url = "{{ route('speedy.cities') }}";
            console.log($('select#city')); // Проверка за наличие на елемента

            $('#city').select2({
                placeholder: "Изберете град",
                ajax: {
                    url: speedy_city_url,
                    type: "POST",
                    delay: 250,
                    processResults: function(response) {
                        return {
                            results: response.data
                        };
                    }
                }
            });

            $('select#city').on('select2:select', function(e) {

                console.log('OK');
                selected_city = e.params.data.id
            });

            $.ajaxSetup({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                }
            });
        })
    </script>
    @endpush