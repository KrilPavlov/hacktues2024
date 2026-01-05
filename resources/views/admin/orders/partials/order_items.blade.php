<!--begin::Order details-->
<div class="card card-flush py-4">
    <!--begin::Card header-->
    <div class="card-header">
        <div class="card-title">
            <h2>Продукти в поръчка {{$order->number}}</h2>
        </div>
    </div>
    <!--end::Card header-->
    <!--begin::Card body-->
    <div class="card-body pt-0">
        <div class="d-flex flex-column gap-10">
            <!--begin::Input group-->
            <div>
                <!--begin::Label-->
                <label class="form-label">Добави или премахни продукти</label>
                <!--end::Label-->
                <!--begin::Selected products-->
                <div class="table-responsive">
                    <table id="orders_table" class="table table-row-dashed table-row-gray-300 align-middle gs-0 gy-4" data-id="{{$order->id}}" data-route="{{route('data.orders.editDatatable')}}">
                        <thead>
                            <tr class="fw-bolder text-muted">
                                <th>#</th>
                                <th>Продукт</th>
                                <th>Артикул номер</th>
                                <th>Кол.</th>
                                <th>Ед. цена</th>
                                <th>Крайна сума</th>
                                <th>Действия</th>
                            </tr>
                        </thead>
                        <tbody></tbody>
                    </table>
                </div>
                <!--begin::Selected products-->
                <!--begin::Total price-->
                <div class="text-muted fs-7">Доставка:
                    <span id="kt_ecommerce_edit_order_total_price">@if($order->free_delivery) Безплатна доставка @elseif($order->b2b_delivery_method) {{$order->getB2bDeliveryName}} @else @{{delivery_price}} лв. @endif</span>
                </div>
                <div class="text-muted fs-7"> Тегло:
                    <span id="kt_ecommerce_edit_order_total_weight">@{{total_weight}} кг.</span>
                </div>
                <div class="fw-bolder fs-4">Крайна сума:
                    <span id="kt_ecommerce_edit_order_total_price">@{{final_price_dual}}</span>
                </div>
                <!--end::Total price-->
            </div>
            <!--end::Input group-->
            <!--begin::Separator-->
            <div class="separator"></div>
            <!--end::Separator-->
            <!--begin::Search products-->
            <div class="d-flex align-items-center position-relative mb-n7">
                <!--begin::Svg Icon | path: icons/duotune/general/gen021.svg-->
                <span class="svg-icon svg-icon-1 position-absolute ms-4">
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none">
                        <rect opacity="0.5" x="17.0365" y="15.1223" width="8.15546" height="2" rx="1" transform="rotate(45 17.0365 15.1223)" fill="black" />
                        <path d="M11 19C6.55556 19 3 15.4444 3 11C3 6.55556 6.55556 3 11 3C15.4444 3 19 6.55556 19 11C19 15.4444 15.4444 19 11 19ZM11 5C7.53333 5 5 7.53333 5 11C5 14.4667 7.53333 17 11 17C14.4667 17 17 14.4667 17 11C17 7.53333 14.4667 5 11 5Z" fill="black" />
                    </svg>
                </span>
                <!--end::Svg Icon-->
                <input type="text" data-kt-ecommerce-edit-order-filter="search" class="form-control form-control-solid w-100 w-lg-50 ps-14" placeholder="Въведете поне 3 символа" id="search_input" />
            </div>
            <!--end::Search products-->
            <!--begin::Table-->
            <table id="new_items" class="table align-middle table-row-dashed fs-6 gy-5" id="kt_ecommerce_edit_order_product_table" data-id="{{$order->id}}" data-route="{{ route('data.orders.addDatatable') }}">
                <!--begin::Table head-->
                <thead>
                    <tr class="text-start text-gray-400 fw-bolder fs-7 text-uppercase gs-0">
                        <th class="min-w-200px">Продукт</th>
                        <th class="min-w-100px pe-5">Налично кол.</th>
                        <th class="min-w-100px pe-5">Действия</th>
                    </tr>
                </thead>
            </table>
            <!--end::Table-->
        </div>
    </div>
    <!--end::Card header-->
</div>
<!--end::Order details-->