@extends('layouts.admin')

@section('title', 'Редакция на поръчка')
@section('header_title', 'Редакция на поръчка')

@section('content')
<div class="content d-flex flex-column flex-column-fluid" id="delivery_vue">
    <h1>@{{product}}</h1>
    <!--begin::Post-->
    <div class="post d-flex flex-column-fluid" id="kt_post">
        <!--begin::Container-->
        <div id="kt_content_container" class="container-xxl">
            <!--begin::Form-->
            <form id="kt_ecommerce_edit_order_form" class="form d-flex flex-column flex-lg-row" data-kt-redirect="../../demo1/dist/apps/ecommerce/sales/listing.html">
                <input type="hidden" id="old-input" value="{{ json_encode(session()->getOldInput(), JSON_UNESCAPED_UNICODE) }}">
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
                                    <div class="text-muted fs-7">Доставка:
                                        <span id="kt_ecommerce_edit_order_total_price">@if($order->free_delivery) Безплатна доставка @elseif($order->b2b_delivery_method) {{$order->getB2bDeliveryName}} @else {{$order->delivery_price}} лв. @endif</span>
                                    </div>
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
                    @include('admin.orders.partials.delivery')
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
{{-- <script src="https://cdn.jsdelivr.net/npm/vue@2/dist/vue.js"></script>
<script src="{{ asset('assets/js/weband/delivery.js') }}"></script>
--}}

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


<script>
    function deliverySelect(selectedValue) {
        document.getElementById('address').classList.add("d-none");
        document.getElementById('office').classList.add("d-none");
        document.getElementById('delivery').classList.add("d-none");

        if (selectedValue == 6 || selectedValue == 7) {
            document.getElementById('office').classList.remove("d-none");
        }
        if (selectedValue == 8 || selectedValue == 9) {
            document.getElementById('delivery').classList.remove("d-none");
            document.getElementById('address').classList.remove("d-none");

        }
    }
</script>
@endpush


<style>
    .hidden {
        display: none !important;
    }
</style>

</style>