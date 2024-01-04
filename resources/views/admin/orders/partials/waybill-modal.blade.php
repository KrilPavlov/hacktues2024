<div class="modal fade" tabindex="-1" id="waybill_modal">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <input type="hidden" id="controller_payment_method" value="{{$order->payment}}">
            <input type="hidden" id="controller_delivery_method" value="{{$delivery_method}}">
            <input type="hidden" id="controller_courier" value="{{$order->getCourierName()}}">
            <input type="hidden" id="controller_city_id" value="{{$order->shipping->city_id}}">
            <input type="hidden" id="controller_city_name" value="{{$order->shipping->city}}">
            <input type="hidden" id="controller_post_code" value="{{$order->shipping->zip}}">
            <input type="hidden" id="controller_office_id" value="{{$order->getCourierOfficeId()}}">
            <form action="{{ route('admin.order-waybills.store', $order) }}" method="POST">
                @csrf
                <div class="modal-header">
                    <h5 class="modal-title">Издаване на товарителница</h5>

                    <!--begin::Close-->
                    <div class="btn btn-icon btn-sm btn-active-light-primary ms-2" data-bs-dismiss="modal" aria-label="Close">
                        <span class="svg-icon svg-icon-2x"></span>
                    </div>
                    <!--end::Close-->
                </div>

                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-10">
                                <label for="client-name" class="form-label">Име на клиента &ast;</label>
                                <input type="text" id="client-name" class="form-control form-control-solid" name="client_name" @if($order->orderUser) value="{{ $order->orderUser->getFullName() }}" @endif>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-10">
                                <label for="phone" class="form-label">Телефон на клиента &ast;</label>
                                <input type="tel" id="phone" class="form-control form-control-solid" name="phone" @if($order->orderUser) value="{{ $order->orderUser->phone }}" @endif>
                            </div>
                        </div>
                    </div>
                    <div class="mb-10">
                        <div class="form-check form-check-custom form-check-solid">
                            <input class="form-check-input" name="legal_person" type="checkbox" @if($order->getInvData()) checked @endif value="1" id="legal-person"/>
                            <label class="form-check-label" for="legal-person">
                                Юридическо лице
                            </label>
                        </div>
                    </div>
                    <div class="row" id="legal-person-info" style="display: none;">
                        <div class="mb-10">
                            <label for="contact-name" class="form-label">Лице за контакт &ast;</label>
                            <input type="text" id="contact-name" class="form-control form-control-solid" name="contact_name">
                        </div>
                    </div>
                    <hr>
                    <h4>Адрес за доставка</h4>

                    <div class="mb-10">
                        <!--begin::Radio group-->
                        <div class="btn-group w-100 w-lg-50 mb-5" data-kt-buttons="true" data-kt-buttons-target="[data-kt-button]">
                            <!--begin::Radio-->
                            <label class="btn btn-outline-secondary text-muted text-hover-white text-active-white btn-outline btn-active-primary @if($order->getDeliveryType() == 'office') active @endif" data-kt-button="true">
                                <!--begin::Input-->
                                <input class="btn-check" type="radio" name="delivery_method" @if($order->getDeliveryType() == 'office') checked="checked"
                                @endif value="office"/>
                                <!--end::Input-->
                                До офис
                            </label>
                            <!--end::Radio-->

                            <!--begin::Radio-->
                            <label class="btn btn-outline-secondary text-muted text-hover-white text-active-white btn-outline btn-active-primary @if($order->getDeliveryType() == 'address') active @endif" data-kt-button="true">
                                <!--begin::Input-->
                                <input class="btn-check" type="radio" name="delivery_method" @if($order->getDeliveryType() == 'address') checked="checked"
                                @endif value="address"/>
                                <!--end::Input-->
                                До адрес
                            </label>
                            <!--end::Radio-->
                        </div>
                        <!--end::Radio group-->
                        <div class="btn-group w-100 w-lg-50" data-kt-buttons="true" data-kt-buttons-target="[data-kt-button]">
                            <!--begin::Radio-->
                            <label class="btn btn-outline-secondary text-muted text-hover-white text-active-white btn-outline btn-active-primary @if($order->getCourierName() == 'speedy') active @endif" data-kt-button="true">
                                <!--begin::Input-->
                                <input class="btn-check" type="radio" name="courier" @if($order->getCourierName() == 'speedy') checked="checked"
                                @endif value="speedy"/>
                                <!--end::Input-->
                                Спиди
                            </label>
                            <!--end::Radio-->

                            <!--begin::Radio-->
                            <label class="btn btn-outline-secondary text-muted text-hover-white text-active-white btn-outline btn-active-primary @if($order->getCourierName() == 'econt') active @endif" data-kt-button="true">
                                <!--begin::Input-->
                                <input class="btn-check" type="radio" name="courier" @if($order->getCourierName() == 'econt') checked="checked"
                                @endif value="econt"/>
                                <!--end::Input-->
                                Еконт
                            </label>
                            <!--end::Radio-->
                        </div>

                    </div>
                    <div class="mb-10">
                        <select class="form-select form-select-solid search_city" id="waybill-city" name="city" data-placeholder="Избери град..." data-ajax-speedy="{{ route('speedy.cities') }}" data-ajax-econt="{{ route('econt.cities') }}">
                            <option value="{{$order->shipping->city_id}}" selected="selected">{{ $order->shipping->city}}</option>
                        </select>
                    </div>
                    <div id="waybill-office-wrapper" @if($order->getDeliveryType() != 'office') style="display: none;" @endif>

                        <div class="mb-10">
                            <select class="form-select form-select-solid" id="waybill-office" name="office" data-placeholder="Избери офис..." data-ajax-speedy="{{ route('speedy.offices') }}" data-ajax-econt="{{ route('econt.offices') }}">
                                @if($order->shipping && $order->shipping->office)
                                <option value="{{ $order->shipping->office }}" selected="selected">{{ $order->shipping->address }}</option>
                                @endif
                            </select>
                            <input type="hidden" name="office_code" id="office_code">
                        </div>
                    </div>
                    <div id="waybill-address" @if($order->getDeliveryType() != 'address') style="display: none;" @endif>
                        <div class="row">
                            <div class="col mb-5">
                                <label for="street" class="form-label">Улица &ast;</label>
                                <select class="form-select form-select-solid" id="waybill-street" name="street" data-placeholder="Избери улица..." data-ajax-speedy="{{ route('speedy.streets') }}" data-ajax-econt="{{ route('econt.streets') }}">
                                    @if($order->shipping && !$order->shipping->office)
                                    <option value="{{ $order->shipping->address }}" selected="selected">{{ $order->shipping->address }}</option>
                                    @endif
                                </select>
                            </div>

                            <div class="col">
                                <label for="street_number" class="form-label">Номер &ast;</label>
                                <input class="form-control" style="width: 30%;" type="number" name="street_number" value>
                            </div>
                        </div>

                        <div class="mb-5">
                            <label for="address-note" class="form-label">Коментар &ast;</label>
                            <textarea name="address_note" id="address_note" rows="4" class="form-control"></textarea>
                        </div>
                    </div>
                    <hr>
                    <div class="row mb-5">
                        <div class="form-group col">
                            <label for="courier-payer" class="form-label">Доставка &ast;</label>
                            <select class="form-select" id="courier-payer" name="courier_payer">
                                <option value="SENDER" @if($order->getMyCourierPayer() == 'SENDER') selected @endif>
                                    За
                                    сметка на изпращач
                                </option>
                                <option value="RECIPIENT" @if($order->getMyCourierPayer() == 'RECIPIENT') selected @endif>За сметка на
                                    клиента
                                </option>
                            </select>
                        </div>

                        <div class="form-group col">
                            <div class="mb-2">
                                <label for="amount" class="form-label">Наложен платеж &ast;</label>
                                <input type="number" step="0.01" id="amount" class="form-control" name="amount" @if($order->payment != 1) value="{{ $order->getProductsTotal() }}" @else value="0" @endif>
                            </div>
                        </div>
                        <div class="form-group col">
                            <div class="mb-2">
                                <label for="declared_value" class="form-label">Декларирана стойност &ast;</label>
                                <input type="number" step="0.01" id="declared_value" class="form-control" name="declared_value" value="{{ $order->getProductsTotal() }}">
                            </div>
                        </div>
                    </div>
                    <div class="row mb-10">
                        <div class="form-group col">
                            <label for="weight" class="form-label">Тегло &ast;</label>
                            <input type="number" step="0.01" class="form-control" name="weight" id="weight" value="{{ $weight }}">
                        </div>

                        {{-- <div class="form-group col">
                            <div class="mb-10">
                                <label for="packages" class="form-label">Пакет &ast;</label>
                                <input type="number" step="1" id="packages" class="form-control" name="packages" value="{{ $packages }}">
                    </div>
                </div> --}}
                <div class="form-group col">
                    <div class="mb-10">
                        <label for="content" class="form-label">Съдържание &ast;</label>
                        <input type="text" id="content" class="form-control" name="content" value="Автоаксесоари">
                    </div>
                </div>
        </div>
        {{-- <h3 id="delivery_price">Доставка: {{$order->delivery_price}} лв.</h3> --}}
    </div>

    <div class="modal-footer">
        <button type="button" class="btn btn-light" data-bs-dismiss="modal">Затвори</button>
        <button type="submit" class="btn btn-primary">Създай товарителница</button>
    </div>
    </form>
</div>
</div>
</div>

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
<script src="{{ asset('assets/js/weband/waybill.js') }}"></script>

<script>
    $('#legal-person').click(function() {
        if ($('#legal-person-info').css('display') === 'none') {
            $('#legal-person-info').show();
        } else {
            $('#legal-person-info').hide();
        }
    });
</script>
@endpush