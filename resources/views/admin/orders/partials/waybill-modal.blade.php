<div class="modal fade" tabindex="-1" id="waybill_modal">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <form action="{{ route('admin.orders.waybill-store', $order->id) }}" method="POST">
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
                                <input type="text" id="client-name" class="form-control form-control-solid" name="client_name" value="{{ $order->orderUser->getFullName() }}">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-10">
                                <label for="phone" class="form-label">Телефон на клиента &ast;</label>
                                <input type="tel" id="phone" class="form-control form-control-solid" name="phone" value="{{ $order->orderUser->phone }}">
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
                        <div class="btn-group w-100 w-lg-50" data-kt-buttons="true" data-kt-buttons-target="[data-kt-button]">
                            <!--begin::Radio-->
                            <label class="btn btn-outline-secondary text-muted text-hover-white text-active-white btn-outline btn-active-primary @if($order->delivery_method == 'office') active @endif" data-kt-button="true">
                                <!--begin::Input-->
                                <input class="btn-check" type="radio" name="delivery_method" @if($order->delivery_method == 'office') checked="checked"
                                @endif value="office"/>
                                <!--end::Input-->
                                До офис
                            </label>
                            <!--end::Radio-->

                            <!--begin::Radio-->
                            <label class="btn btn-outline-secondary text-muted text-hover-white text-active-white btn-outline btn-active-primary @if($order->delivery_method == 'address') active @endif" data-kt-button="true">
                                <!--begin::Input-->
                                <input class="btn-check" type="radio" name="delivery_method" @if($order->delivery_method == 'address') checked="checked"
                                @endif value="address"/>
                                <!--end::Input-->
                                До адрес
                            </label>
                            <!--end::Radio-->
                        </div>
                        <!--end::Radio group-->
                    </div>
                    <div class="mb-10">
                        <select class="form-select form-select-solid" id="waybill-city" name="city" data-placeholder="Избери град..." data-ajax--url="{{ route('speedy.cities') }}">
                            <option value="curr" selected="selected">{{ $city_name}}</option>
                        </select>
                    </div>
                    <div id="waybill-office-wrapper" @if($order->delivery_method != 'office') style="display: none;" @endif>

                        <div class="mb-10">
                            <select class="form-select form-select-solid" id="waybill-office" name="office" data-placeholder="Избери офис..." data-ajax--url="{{ route('speedy.offices') }}">
                                @if($order->shipping->office)
                                <option value="{{ $order->shipping->office }}" selected="selected">{{ $order->shipping->address }}</option>
                                @endif
                            </select>
                        </div>
                    </div>
                    <div id="waybill-address" @if($order->delivery_method != 'address') style="display: none;" @endif>
                        <div class="mb-10">
                            <select class="form-select form-select-solid" id="waybill-street" name="street" data-placeholder="Избери улица..." data-ajax--url="{{ route('speedy.streets') }}">
                                @if(!$order->shipping->office)
                                <option value="{{ $order->shipping->address }}" selected="selected">{{ $order->shipping->address }}</option>
                                @endif
                            </select>
                        </div>

                        <div class="mb-10">
                            <label for="address-note" class="form-label">Коментар &ast;</label>
                            <textarea name="address_note" id="address_note" rows="4" class="form-control"></textarea>
                        </div>
                    </div>
                    <hr>
                    <div class="mb-10">
                        <label for="courier-payer" class="form-label">Доставка &ast;</label>
                        <select class="form-select form-select-solid" id="courier-payer" name="courier_payer">
                            <option value="SENDER" @if($order->getCourierPayer() == 'SENDER') selected @endif>
                                За
                                сметка на изпращач
                            </option>
                            <option value="RECIPIENT" @if($order->getCourierPayer() == 'RECIPIENT') selected @endif>За сметка на
                                клиента
                            </option>
                        </select>
                    </div>
                    <div class="form-group">
                        <div class="mb-10">
                            <label for="amount" class="form-label">Наложен платеж &ast;</label>
                            <input type="number" step="0.01" id="amount" class="form-control form-control-solid" name="amount" value="{{ $order->getSubtotal() }}">
                        </div>
                    </div>
                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">Затвори</button>
                    <button type="submit" class="btn btn-primary">Създай товарителница</button>
                </div>
            </form>
        </div>
    </div>
</div>
{{--</div>--}}

@push('scripts')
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