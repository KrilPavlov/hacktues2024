@extends('layouts.admin')

@section('title', 'Редакция на поръчка')
@section('header_title', 'Редакция на поръчка')

@section('content')
<div class="content d-flex flex-column flex-column-fluid" id="kt_content">
    <!--begin::Post-->
    <div class="post d-flex flex-column-fluid" id="kt_post">
        <!--begin::Container-->
        <div id="kt_content_container" class="container-xxl">
            <!--begin::Form-->
            <form id="kt_ecommerce_edit_order_form" class="form d-flex flex-column flex-lg-row" data-kt-redirect="../../demo1/dist/apps/ecommerce/sales/listing.html">
                <!--begin::Aside column-->
                <div class="w-100 flex-lg-row-auto w-lg-300px mb-7 me-7 me-lg-10">
                    <!--begin::Order details-->
                    <div class="card card-flush py-4">
                        <!--begin::Card header-->
                        <div class="card-header">
                            <div class="card-title">
                                <h2>Детайли</h2>
                            </div>
                        </div>
                        <!--end::Card header-->
                        <!--begin::Card body-->
                        <div class="card-body pt-0">
                            <div class="d-flex flex-column gap-10">
                                <!--begin::Input group-->
                                <div class="fv-row">
                                    <!--begin::Label-->
                                    <label class="form-label">Поръчка номер:</label>
                                    <!--end::Label-->
                                    <!--begin::Auto-generated ID-->
                                    <div class="fw-bolder fs-3">{{$order->number}}</div>
                                    <!--end::Input-->
                                </div>
                                <!--end::Input group-->
                                <!--begin::Input group-->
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
                                <!--end::Input group-->
                                <!--begin::Input group-->
                                {{-- <div class="fv-row">
                                    <!--begin::Label-->
                                    <label class="required form-label">Shipping Method</label>
                                    <!--end::Label-->
                                    <!--begin::Select2-->
                                    <select class="form-select mb-2" data-control="select2" data-hide-search="true" data-placeholder="Select an option" name="shipping_method" id="kt_ecommerce_edit_order_shipping">
                                        <option></option>
                                        <option value="none">N/A - Virtual Product</option>
                                        <option value="standard" selected="selected">Standard Rate</option>
                                        <option value="express">Express Rate</option>
                                        <option value="speed">Speed Overnight Rate</option>
                                    </select>
                                    <!--end::Select2-->
                                    <!--begin::Description-->
                                    <div class="text-muted fs-7">Set the date of the order to process.</div>
                                    <!--end::Description-->
                                </div>
--}}
                            </div>
                        </div>
                        <!--end::Card header-->
                    </div>
                    <!--end::Order details-->
                </div>
                <!--end::Aside column-->
                <!--begin::Main column-->
                <div class="d-flex flex-column flex-lg-row-fluid gap-7 gap-lg-10">
                    <!--begin::Order details-->
                    <div class="card card-flush py-4">
                        <!--begin::Card header-->
                        <div class="card-header">
                            <div class="card-title">
                                <h2>Продукти в поръчката</h2>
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
                                    {{-- <div class="row row-cols-1 row-cols-xl-3 row-cols-md-2 border border-dashed rounded pt-3 pb-1 px-2 mb-5 mh-300px overflow-scroll" id="kt_ecommerce_edit_order_selected_products">
                                        <!--begin::Empty message-->
                                        <span class="w-100 text-muted d-none">Select one or more products from the list below by ticking the checkbox.</span>
                                        <!--end::Empty message-->
                                        <div class="col my-2" data-kt-ecommerce-edit-order-filter="product" data-kt-ecommerce-edit-order-id="product_25">
                                            <div class="d-flex align-items-center border border-dashed p-3 rounded bg-white">
                                                <!--begin::Thumbnail-->
                                                <a href="../../demo1/dist/apps/ecommerce/catalog/edit-product.html" class="symbol symbol-50px">
                                                    <span class="symbol-label" style="background-image:url(assets/media//stock/ecommerce/25.gif);"></span>
                                                </a>
                                                <!--end::Thumbnail-->
                                                <div class="ms-5">
                                                    <!--begin::Title-->
                                                    <a href="../../demo1/dist/apps/ecommerce/catalog/edit-product.html" class="text-gray-800 text-hover-primary fs-5 fw-bolder">Product 25</a>
                                                    <!--end::Title-->
                                                    <!--begin::Price-->
                                                    <div class="fw-bold fs-7">Price: $
                                                        <span data-kt-ecommerce-edit-order-filter="price">199.00</span>
                                                    </div>
                                                    <!--end::Price-->
                                                    <!--begin::SKU-->
                                                    <div class="text-muted fs-7">SKU: 03867007</div>
                                                    <!--end::SKU-->
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col my-2" data-kt-ecommerce-edit-order-filter="product" data-kt-ecommerce-edit-order-id="product_98">
                                            <div class="d-flex align-items-center border border-dashed rounded p-3 bg-white">
                                                <!--begin::Thumbnail-->
                                                <a href="../../demo1/dist/apps/ecommerce/catalog/edit-product.html" class="symbol symbol-50px">
                                                    <span class="symbol-label" style="background-image:url(assets/media//stock/ecommerce/98.gif);"></span>
                                                </a>
                                                <!--end::Thumbnail-->
                                                <div class="ms-5">
                                                    <!--begin::Title-->
                                                    <a href="../../demo1/dist/apps/ecommerce/catalog/edit-product.html" class="text-gray-800 text-hover-primary fs-5 fw-bolder">Product 98</a>
                                                    <!--end::Title-->
                                                    <!--begin::Price-->
                                                    <div class="fw-bold fs-7">Price: $
                                                        <span data-kt-ecommerce-edit-order-filter="price">49.00</span>
                                                    </div>
                                                    <!--end::Price-->
                                                    <!--begin::SKU-->
                                                    <div class="text-muted fs-7">SKU: 03942007</div>
                                                    <!--end::SKU-->
                                                </div>
                                            </div>
                                            
                                        </div>
                                    </div>
                                    --}}
                                    <div class="table-responsive">
                                        <table id="orders_table" class="table table-row-dashed table-row-gray-300 align-middle gs-0 gy-4" data-id="{{$order->id}}">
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
                                    <div class="fw-bolder fs-4">Крайна сума:
                                        <span id="kt_ecommerce_edit_order_total_price">{{number_format($order->amount, 2, '.', '')}} лв.</span>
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
                                <table id="new_items" class="table align-middle table-row-dashed fs-6 gy-5" id="kt_ecommerce_edit_order_product_table" data-id="{{$order->id}}">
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
                    <!--begin::Order details-->
                    <div class="card card-flush py-4">
                        <!--begin::Card header-->
                        <div class="card-header">
                            <div class="card-title">
                                <h2>Delivery Details</h2>
                            </div>
                        </div>
                        <!--end::Card header-->
                        <!--begin::Card body-->
                        <div class="card-body pt-0">
                            <!--begin::Billing address-->
                            <div class="d-flex flex-column gap-5 gap-md-7">
                                <!--begin::Title-->
                                <div class="fs-3 fw-bolder mb-n2">Billing Address</div>
                                <!--end::Title-->
                                <!--begin::Input group-->
                                <div class="d-flex flex-column flex-md-row gap-5">
                                    <div class="fv-row flex-row-fluid">
                                        <!--begin::Label-->
                                        <label class="required form-label">Address Line 1</label>
                                        <!--end::Label-->
                                        <!--begin::Input-->
                                        <input class="form-control" name="billing_order_address_1" placeholder="Address Line 1" value="1/23 Hastings Road" />
                                        <!--end::Input-->
                                    </div>
                                    <div class="flex-row-fluid">
                                        <!--begin::Label-->
                                        <label class="form-label">Address Line 2</label>
                                        <!--end::Label-->
                                        <!--begin::Input-->
                                        <input class="form-control" name="billing_order_address_2" placeholder="Address Line 2" />
                                        <!--end::Input-->
                                    </div>
                                </div>
                                <!--end::Input group-->
                                <!--begin::Input group-->
                                <div class="d-flex flex-column flex-md-row gap-5">
                                    <div class="flex-row-fluid">
                                        <!--begin::Label-->
                                        <label class="form-label">City</label>
                                        <!--end::Label-->
                                        <!--begin::Input-->
                                        <input class="form-control" name="billing_order_city" placeholder="" value="Melbourne" />
                                        <!--end::Input-->
                                    </div>
                                    <div class="fv-row flex-row-fluid">
                                        <!--begin::Label-->
                                        <label class="required form-label">Postcode</label>
                                        <!--end::Label-->
                                        <!--begin::Input-->
                                        <input class="form-control" name="billing_order_postcode" placeholder="" value="3000" />
                                        <!--end::Input-->
                                    </div>
                                    <div class="fv-row flex-row-fluid">
                                        <!--begin::Label-->
                                        <label class="required form-label">State</label>
                                        <!--end::Label-->
                                        <!--begin::Input-->
                                        <input class="form-control" name="billing_order_state" placeholder="" value="Victoria" />
                                        <!--end::Input-->
                                    </div>
                                </div>
                                <!--end::Input group-->
                                <!--begin::Input group-->
                                <div class="fv-row">
                                    <!--begin::Label-->
                                    <label class="required form-label">Country</label>
                                    <!--end::Label-->
                                    <!--begin::Select2-->
                                    <div class="form-floating border rounded">
                                        <select class="form-select" data-placeholder="Select an option" id="kt_ecommerce_edit_order_billing_country" name="billing_order_country">
                                            <option></option>
                                            <option value="AF" data-kt-select2-country="assets/media/flags/afghanistan.svg">Afghanistan</option>
                                        </select>
                                        <label for="kt_ecommerce_edit_order_billing_country">Select a country</label>
                                    </div>
                                    <!--end::Select2-->
                                </div>
                                <!--end::Input group-->
                                <!--begin::Checkbox-->
                                <div class="form-check form-check-custom form-check-solid">
                                    <input class="form-check-input" type="checkbox" value="" id="same_as_billing" />
                                    <label class="form-check-label" for="same_as_billing">Shipping address is the same as billing address</label>
                                </div>
                                <!--end::Checkbox-->
                                <!--begin::Shipping address-->
                                <div class="d-flex flex-column gap-5 gap-md-7" id="kt_ecommerce_edit_order_shipping_form">
                                    <!--begin::Title-->
                                    <div class="fs-3 fw-bolder mb-n2">Shipping Address</div>
                                    <!--end::Title-->
                                    <!--begin::Input group-->
                                    <div class="d-flex flex-column flex-md-row gap-5">
                                        <div class="fv-row flex-row-fluid">
                                            <!--begin::Label-->
                                            <label class="form-label">Address Line 1</label>
                                            <!--end::Label-->
                                            <!--begin::Input-->
                                            <input class="form-control" name="kt_ecommerce_edit_order_address_1" placeholder="Address Line 1" value="20 Randy Road" />
                                            <!--end::Input-->
                                        </div>
                                        <div class="flex-row-fluid">
                                            <!--begin::Label-->
                                            <label class="form-label">Address Line 2</label>
                                            <!--end::Label-->
                                            <!--begin::Input-->
                                            <input class="form-control" name="kt_ecommerce_edit_order_address_2" placeholder="Address Line 2" />
                                            <!--end::Input-->
                                        </div>
                                    </div>
                                    <!--end::Input group-->
                                    <!--begin::Input group-->
                                    <div class="d-flex flex-column flex-md-row gap-5">
                                        <div class="flex-row-fluid">
                                            <!--begin::Label-->
                                            <label class="form-label">City</label>
                                            <!--end::Label-->
                                            <!--begin::Input-->
                                            <input class="form-control" name="kt_ecommerce_edit_order_city" placeholder="" value="Melbourne" />
                                            <!--end::Input-->
                                        </div>
                                        <div class="fv-row flex-row-fluid">
                                            <!--begin::Label-->
                                            <label class="form-label">Postcode</label>
                                            <!--end::Label-->
                                            <!--begin::Input-->
                                            <input class="form-control" name="kt_ecommerce_edit_order_postcode" placeholder="" value="3000" />
                                            <!--end::Input-->
                                        </div>
                                        <div class="fv-row flex-row-fluid">
                                            <!--begin::Label-->
                                            <label class="form-label">State</label>
                                            <!--end::Label-->
                                            <!--begin::Input-->
                                            <input class="form-control" name="kt_ecommerce_edit_order_state" placeholder="" value="Victoria" />
                                            <!--end::Input-->
                                        </div>
                                    </div>
                                    <!--end::Input group-->
                                    <!--begin::Input group-->
                                    <div class="fv-row">
                                        <!--begin::Label-->
                                        <label class="form-label">Country</label>
                                        <!--end::Label-->
                                        <!--begin::Select2-->
                                        <div class="form-floating border rounded">
                                            <select class="form-select" data-placeholder="Select an option" id="kt_ecommerce_edit_order_shipping_country">
                                                <option></option>
                                                <option value="AF" data-kt-select2-country="assets/media/flags/afghanistan.svg">Afghanistan</option>

                                            </select>
                                            <label for="kt_ecommerce_edit_order_shipping_country">Select a country</label>
                                        </div>
                                        <!--end::Select2-->
                                    </div>
                                    <!--end::Input group-->
                                </div>
                                <!--end::Shipping address-->
                            </div>
                            <!--end::Billing address-->
                        </div>
                        <!--end::Card body-->
                    </div>
                    <!--end::Order details-->
                    <div class="d-flex justify-content-end">
                        <!--begin::Button-->
                        <a href="../../demo1/dist/apps/ecommerce/catalog/products.html" id="kt_ecommerce_edit_order_cancel" class="btn btn-light me-5">Cancel</a>
                        <!--end::Button-->
                        <!--begin::Button-->
                        <button type="submit" id="kt_ecommerce_edit_order_submit" class="btn btn-primary">
                            <span class="indicator-label">Save Changes</span>
                            <span class="indicator-progress">Please wait...
                                <span class="spinner-border spinner-border-sm align-middle ms-2"></span></span>
                        </button>
                        <!--end::Button-->
                    </div>
                </div>
                <!--end::Main column-->
            </form>
            <!--end::Form-->
        </div>
        <!--end::Container-->
    </div>
    <!--end::Post-->
</div>
<!--end::Content-->

@endsection

@push('scripts')
<script src="{{ asset('assets/plugins/custom/datatables/datatables.bundle.js') }}"></script>
<script>
    let datatable, datatable2;
    $(document).ready(function() {
        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });

        ///                 Items thats are already in the order        ///
        datatable = initDatatable();

        function initDatatable() {
            return $('#orders_table').DataTable({
                "processing": true,
                "serverSide": true,
                "pageLength": 25,
                "ajax": {
                    "url": "{{ route('data.orders.editDatatable') }}",
                    "type": "POST",
                    "data": function(d) {
                        d['id'] = $('#orders_table').data('id');
                    },
                },
                "columns": [{
                        "data": "image",
                    },
                    {
                        "data": "item",
                    },
                    {
                        "data": "code",
                    },
                    {
                        "data": "qty",
                    },
                    {
                        "data": "price",
                    },
                    {
                        "data": "final_price",
                    },
                    {
                        "data": "action",
                        "width": "6%"
                    }
                ],

            });
        }

        // datatable.on('click', '.delete-resource', function(event) {
        //     event.preventDefault();

        //     let delete_route = $(this).data('delete-route');

        //     Swal.fire({
        //         title: "Сигурен ли си ?",
        //         type: "warning",
        //         showCancelButton: true,
        //         confirmButtonText: 'Изтрий',
        //         cancelButtonText: 'Назад',
        //         customClass: {
        //             confirmButton: 'btn',
        //             cancelButton: 'btn btn-light'
        //         },
        //         confirmButtonColor: '#e3342f',
        //         reverseButtons: true
        //     }).then((result) => {
        //         if (result.value) {
        //             $.ajax({
        //                     url: delete_route,
        //                     type: 'DELETE',
        //                 })
        //                 .done(function(data) {
        //                     if (data.success) {
        //                         datatable.draw(false);
        //                         Swal.fire(data.msgTitle, data.message, "success");
        //                     } else {
        //                         Swal.fire("Опа", data.message, "error");
        //                     }
        //                 })
        //                 .fail(function(err) {
        //                     Swal.fire("Опа", "Възникна проблем", "error");
        //                 })
        //                 .always(function() {
        //                     // console.log("complete");
        //                 })
        //         }
        //     });
        // });

        ///                 Items thats are already in the order        ///
        datatable2 = initDatatable2();
        $('#search_input').on('change', function(e) {
            if ($("#search_input").val().length >= 3) {
                datatable2.draw();
            }
        });



        function initDatatable2() {
            return $('#new_items').DataTable({
                "processing": true,
                "serverSide": true,
                "pageLength": 25,
                "ajax": {
                    "url": "{{ route('data.orders.addDatatable') }}",
                    "type": "POST",
                    "data": function(d) {
                        d['name'] = $("#search_input").val();
                        d['id'] = $('#new_items').data('id');
                    },
                },
                "columns": [{
                        "data": "item",
                    },
                    {
                        "data": "availability",
                    },
                    {
                        "data": "action",
                    }

                ],

            });
        }
    });
    function addItem(event) {
        const route = event.currentTarget.getAttribute('data-delete-route');
        $.ajax({
                url: route,
                type: 'POST',
            })
            .done(function(data) {
                if (data.success) {
                    datatable2.draw()
                    datatable.draw()
                } else {
                    Swal.fire("Опа", data.message, "error");
                }
            })
            .fail(function(err) {
                Swal.fire("Опа", "Възникна проблем", "error");
            })
            .always(function() {
                // console.log("complete");
            })

    }
    function removeItem(event) {
        const route = event.currentTarget.getAttribute('data-delete-route');
        $.ajax({
                url: route,
                type: 'DELETE',
            })
            .done(function(data) {
                if (data.success) {
                    datatable2.draw()
                    datatable.draw()
                } else {
                    Swal.fire("Опа", data.message, "error");
                }
            })
            .fail(function(err) {
                Swal.fire("Опа", "Възникна проблем", "error");
            })
            .always(function() {
                // console.log("complete");
            })

    }
</script>
@endpush