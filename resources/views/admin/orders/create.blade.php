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
                            </div>
                        </div>
                        <!--end::Card header-->
                    </div>
                    <!--end::Order details-->
                </div>
                <!--end::Aside column-->
                <!--begin::Main column-->
                <div class="d-flex flex-column flex-lg-row-fluid gap-7 gap-lg-10">
                    @include('admin.orders.partials.order_items')
                    <!--begin::Order details-->
                    @include('admin.orders.partials.user_details')
                    @include('admin.orders.partials.delivery')
                    <!--end::Order details-->
                    <div class="d-flex justify-content-end">
                        <!--begin::Button-->
                        <form method="POST" action="{{ route('admin.orders.cancell', $order) }}">
                            @csrf
                            @method('DELETE')

                            <button type="submit" class="btn btn-light me-5" onclick="return confirm('Сигурни ли сте, че искате да откажете поръчката?')">Откажи</button>
                        </form>
                        <!--end::Button-->
                        <!--begin::Button-->
                        <button type="submit" id="kt_ecommerce_edit_order_submit" class="btn btn-primary">
                            <span class="indicator-label">Създай поръчка</span>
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
        console.log($('#orders_table').data('id'));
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

        var checkbox = document.getElementById('invoice');

        $('#invoice').on('change', function() {
            document.getElementById('invoice_form').classList.add("d-none");
            if (checkbox.checked) {
                document.getElementById('invoice_form').classList.remove("d-none");
            }
        })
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