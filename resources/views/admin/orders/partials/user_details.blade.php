<div class="card card-flush py-4">
    <!--begin::Card header-->
    <div class="card-header">
        <div class="card-title">
            <h2>Данни на клиента</h2>
        </div>
    </div>
    <!--end::Card header-->
    <!--begin::Card body-->
    <div class="card-body pt-0">
        <!--begin::Billing address-->
        <div class="d-flex flex-column gap-5 gap-md-7">

            <!--end::Title-->

            <!--begin::Input group-->
            <div id="user_details">
                <div class="d-flex flex-column flex-md-row gap-5 mb-5">
                    <div class="flex-row-fluid">
                        <label class="required form-label">Име</label>
                        <input class="form-control" name="name" @if(isset($order->orderUser)) value="{{$order->orderUser->name}}" @endif/>
                    </div>
                    <div class="flex-row-fluid">
                        <label class="required form-label">Фамилия</label>
                        <input class="form-control" name="surname" @if(isset($order->orderUser)) value="{{$order->orderUser->surname}}" @endif/>
                    </div>
                </div>
                <div class="d-flex flex-column flex-md-row gap-5">
                    <div class="flex-row-fluid">
                        <label class="required form-label">Тел. номер</label>
                        <input class="form-control" name="number" @if(isset($order->orderUser)) value="{{$order->orderUser->phone}}" @endif />
                    </div>
                    <div class="flex-row-fluid">
                        <label class="required form-label">Имейл</label>
                        <input class="form-control" name="email" @if(isset($order->orderUser)) value="{{$order->orderUser->email}}" @endif/>
                    </div>
                </div>
            </div>

            <div class="form-check form-check-custom form-check-solid mb-5">
                <input class="form-check-input" type="checkbox" value="invoice" id="invoice" />
                <label class="form-check-label" for="flexCheckDefault">
                    Издаване на фактура
                </label>
            </div>
            <div id="invoice_form" class="d-none">
                <div class="d-flex flex-column flex-md-row gap-5 mb-5">
                    <div class="flex-row-fluid">
                        <label class="required form-label">Наименование на фирма</label>
                        <input class="form-control" name="company" />
                    </div>
                    <div class="flex-row-fluid">
                        <label class="required form-label">ЕИК/ЗДДС</label>
                        <input class="form-control" name="vat" />
                    </div>
                    <div class="flex-row-fluid">
                        <label class="form-label">М.О.Л</label>
                        <input class="form-control" name="mol" />
                    </div>
                </div>
                <div class="d-flex flex-column flex-md-row gap-5 mb-5">
                    <div class="flex-row-fluid">
                        <label class="required form-label">Област</label>
                        <select class="form-select" data-control="select2" data-placeholder="Изберете област" name="company_state">
                            <option></option>
                            @foreach($states as $state)
                            <option value="{{$state->id}}">{{$state->name}}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="flex-row-fluid">
                        <label class="required form-label">Населено място</label>
                        <input class="form-control" name="company" />
                    </div>
                    <div class="flex-row-fluid">
                        <label class="required form-label">Пощенски код</label>
                        <input type='text' class="form-control" name="vat" />
                    </div>
                </div>
                <label class="required form-label">Адрес</label>
                <input type='text' class="form-control" name="company_address" />
            </div>
            <!--end::Input group-->
        </div>
        <!--end::Billing address-->
    </div>
    <!--end::Card body-->
</div>
<!--end::Order details-->