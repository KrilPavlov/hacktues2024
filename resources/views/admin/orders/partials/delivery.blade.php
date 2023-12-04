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
        <div class="d-flex flex-column gap-5 gap-md-7">
            <select class="form-select" data-control="select2" data-placeholder="Изберете начин на доставка" name="delivery" onchange="deliverySelect(this.value)">
                <optgroup label="С куриер">
                    <option value="6">Доставка до офис на Спиди</option>
                    <option value="7">Доставка до офис на Еконт</option>
                    <option value="8">Доставка до адрес със Спиди</option>
                    <option value="9">Доставка до адрес с Еконт</option>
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
            <div id="delivery" class="d-flex d-none flex-column flex-md-row gap-5">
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
            <div id="office" class="d-none flex-column flex-md-row gap-5">
                <div class="fv-row flex-row-fluid">
                    <!--begin::Label-->
                    <label class="required form-label">Изберете офис на куриер</label>
                    <select class="form-select" data-control="select2" data-placeholder="Изберете офис на куриер" name="courier_ofice">
                    </select>
                </div>
            </div>


            <!--end::Input group-->
        </div>
        <!--end::Billing address-->
    </div>
    <!--end::Card body-->
</div>
<!--end::Order details-->