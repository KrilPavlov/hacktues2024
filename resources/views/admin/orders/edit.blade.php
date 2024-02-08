@extends('layouts.admin')

@section('title', 'Редакция на поръчка')
@section('header_title', 'Редакция на поръчка')

@push('styles')
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
@endpush

@section('content')
<div class="content d-flex flex-column flex-column-fluid" id="delivery_vue">
    <!--begin::Post-->
    <div class="post d-flex flex-column-fluid" id="kt_post">
        <!--begin::Container-->
        <div id="kt_content_container" class="container-xxl">
            <!--begin::Form-->
            <div class="form d-flex flex-column flex-lg-row">
                <!--begin::Main column-->
                <div class="d-flex flex-column flex-lg-row-fluid gap-7 gap-lg-10">
                    <!--begin::Order details-->
                    <div class="card card-flush py-4">
                        <!--begin::Card header-->
                        <div class="card-header">
                            <div class="card-title">
                                <h2>Продукти в поръчка {{$order->number}}</h2>
                                <input type="hidden" value="{{$order->number}}" id="order_number" data-getRoute="{{route('admin.orders.jsonItems', $order->number)}}">
                                <input type="hidden" value="{{route('admin.update-lock-time', $order)}}" id="lock_time_url">
                                <input type="hidden" id="items_quantity" v-model="items_quantity">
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
                                    <div class="text-muted fs-7"> Тегло:
                                        <span id="kt_ecommerce_edit_order_total_weight">@{{total_weight}} кг.</span>
                                    </div>
                                    <div class="text-muted fs-7">Доставка:
                                        <span id="kt_ecommerce_edit_order_total_price"> @{{delivery_price}} лв. </span>
                                    </div>

                                    <div class="text-muted fs-7" v-if="admin_discount != 0">Добавена отстъпка:
                                        <span id="kt_ecommerce_edit_order_total_price">@{{admin_discount}} лв.</span>
                                    </div>

                                    <div class="fw-bolder fs-4">Крайна сума:
                                        <span id="kt_ecommerce_edit_order_total_price">@{{final_price}} лв.</span>
                                    </div>
                                    <button type="button" class="btn btn-primary btn-sm" data-bs-toggle="modal" v-if="admin_discount == 0" data-bs-target="#add_discount_form">Добави отстъпка</button>
                                    <button type="button" class="btn btn-danger btn-sm" @click="removeAdminDiscount" v-if="admin_discount != 0">Премахни отстъпка</button>
                                    <!--end::Total price-->
                                </div>
                                <button type="button" @click="showItems" class="btn btn-light-primary btn-sm smaller-btn">Зареди продукти</button>
                                <!--end::Input group-->
                                <!--begin::Separator-->
                                <div class="separator"></div>
                                <!--end::Separator-->
                                <!--begin::Search products-->
                                <div>
                                    <div class="d-flex align-items-center position-relative mb-8">
                                        <!--begin::Svg Icon | path: icons/duotune/general/gen021.svg-->
                                        <span class="svg-icon svg-icon-1 position-absolute ms-4">
                                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none">
                                                <rect opacity="0.5" x="17.0365" y="15.1223" width="8.15546" height="2" rx="1" transform="rotate(45 17.0365 15.1223)" fill="black" />
                                                <path d="M11 19C6.55556 19 3 15.4444 3 11C3 6.55556 6.55556 3 11 3C15.4444 3 19 6.55556 19 11C19 15.4444 15.4444 19 11 19ZM11 5C7.53333 5 5 7.53333 5 11C5 14.4667 7.53333 17 11 17C14.4667 17 17 14.4667 17 11C17 7.53333 14.4667 5 11 5Z" fill="black" />
                                            </svg>
                                        </span>
                                        <!--end::Svg Icon-->
                                        <input type="text" data-kt-ecommerce-edit-order-filter="search" class="form-control form-control-solid w-100 w-lg-50 ps-14 search_input" placeholder="Въведете поне 3 символа" id="search_input" @change="searchInput" />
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
                                </div>

                                <!--end::Table-->
                            </div>
                        </div>
                        <!--end::Card header-->
                    </div>
                    <div class="d-flex flex-column flex-xl-row gap-7 gap-lg-10">
                        @include('admin.orders.partials.user_edit')
                    </div>
                    <form action="{{route('admin.orders.update', $order)}}" method="POST">
                        @method("PUT")
                        @csrf
                        @include('admin.orders.partials.delivery')
                        <div class="d-flex justify-content-end">
                            <!--begin::Button-->
                            <a href="#" id="kt_ecommerce_edit_order_cancel" class="btn btn-light me-5">Откажи</a>
                            <!--end::Button-->
                            <!--begin::Button-->
                            <button type="submit" class="btn btn-primary">Запази промените</button>
                            <!--end::Button-->
                        </div>
                    </form>
                </div>
                <!--end::Main column-->
                <!--end::Form-->
            </div>
            <!--end::Container-->
        </div>
        <!--end::Post-->
    </div>
    <!--end::Content-->



    <div class="modal fade" tabindex="-1" id="invoice_form">
        <div class="modal-dialog">
            <form action="{{route('admin.addInvoice', $order)}}" method="POST">
                @method('PUT')
                @csrf
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title">Създаване/Редактиране на фактура</h5>

                        <!--begin::Close-->
                        <div class="btn btn-icon btn-sm btn-active-light-primary ms-2" data-bs-dismiss="modal" aria-label="Close">
                            <span class="svg-icon svg-icon-2x"></span>
                        </div>
                        <!--end::Close-->
                    </div>

                    <div class="modal-body mb-5">
                        <div class="row mb-5">
                            <div class="col">
                                <label class="required form-label">Наименование на фирма</label>
                                <input class="form-control" name="icompany" value="{{old('icompany') ?? ($order->billing ? $order->billing->company : '')}}" />
                            </div>
                            <div class="col">
                                <label class="required form-label">ЕИК/ЗДДС</label>
                                <input class="form-control" name="ivat" value="{{old('ivat') ?? ($order->billing ? $order->billing->vat : '')}}" />
                            </div>
                        </div>
                        <div class="row mb-5">
                            <div class="col">
                                <label class="required form-label">Населено място</label>
                                <input class="form-control" name="icity" value="{{old('icity') ?? ($order->billing ? $order->billing->city : '')}}" />
                            </div>
                            <div class="col">
                                <label class="required form-label">Пощенски код</label>
                                <input type='text' class="form-control" name="ipost_code" value="{{old('ipost_code') ?? ($order->billing ? $order->billing->zip : '')}}" />
                            </div>
                        </div>
                        <label class="required form-label">Адрес</label>
                        <input type='text' class="form-control" name="iaddress" value="{{old('icompany_address') ?? ($order->billing ? $order->billing->address : '')}}" />
                    </div>

                    <div class="modal-footer">
                        <button type="button" class="btn btn-light" data-bs-dismiss="modal">Затвори</button>
                        <button type="submit" class="btn btn-primary">Запази</button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <div class="modal fade" tabindex="-1" id="add_item_modal">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Изберете разновидност</h5>

                    <!--begin::Close-->
                    <div class="btn btn-icon btn-sm btn-active-light-primary ms-2" data-bs-dismiss="modal" aria-label="Close">
                        <span class="svg-icon svg-icon-2x"></span>
                    </div>
                    <!--end::Close-->
                </div>

                <div class="modal-body">
                    <label class="form-label">Цвят</label>
                    <select class="form-select mb-2 js-data-variations-color-ajax" id="item_variations_color">
                    </select>
                </div>
                <div class="modal-body">
                    <label class="form-label">Размер</label>
                    <select class="form-select mb-2 js-data-variations-size-ajax" id="item_variations_size">
                    </select>
                </div>
                <div class="modal-body">
                    <label class="form-label">Друга разновидност</label>
                    <select class="form-select mb-2 js-data-variations-custom-ajax" id="item_variations_custom">
                    </select>
                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">Откажи</button>
                    <button type="button" class="btn btn-primary" id="submit_variation">Добави</button>
                </div>
            </div>
        </div>
    </div>

    <div class="modal fade" tabindex="-1" id="add_discount_form">
        <div class="modal-dialog">
            <!-- <form action="{{route('admin.orders.addDiscount', $order)}}" method="POST">
                @csrf
                @method('POST') -->
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Добави отстъпка</h5>
                    <!--begin::Close-->
                    <div class="btn btn-icon btn-sm btn-active-light-primary ms-2" data-bs-dismiss="modal" aria-label="Close">
                        <span class="svg-icon svg-icon-2x"></span>
                    </div>
                    <!--end::Close-->
                </div>
                <div class="modal-body">
                    <div class="row">
                        <div class="col">
                            <select class="form-select" aria-label="Тип отстъпка" name="discount_type" v-model="admin_discount_type">
                                <option value="1">%</option>
                                <option value="2">лв.</option>
                            </select>
                        </div>

                        <div class="col">
                            <input type="number" class="form-control" step="0.01" name="discount_value" placeholder="Въведете стойност" v-model="admin_discount_value">
                        </div>
                    </div>
                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">Откажи</button>
                    <button type="button" class="btn btn-primary" @click="storeDiscount" data-bs-dismiss="modal">Добави</button>
                </div>
            </div>
            <!-- </form> -->
        </div>
    </div>

    @endsection

    @push('scripts')
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
    <script src="{{ asset('assets/plugins/custom/datatables/datatables.bundle.js') }}"></script>
    <script src="https://cdn.jsdelivr.net/npm/vue@2/dist/vue.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/axios/dist/axios.min.js"></script>
    <script src="{{ asset('assets/js/weband/delivery.js') }}"></script>

    <script>
        function updateLockTime() {
            $.ajax({
                url: $('#lock_time_url').val(),
                type: 'POST',
                dataType: 'json',
                success: function(response) {
                    console.log('The editing was locked for 5 more sec.')
                },
                error: function(error) {
                    
                }
            });
        }
        var intervalId = setInterval(updateLockTime, 5000);

        $(document).ready(function() {
            $.ajaxSetup({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                }
            });

            $('#kt_ecommerce_edit_order_cancel').on('click', function(e) {
                e.preventDefault();
                window.history.back();
            });
        });
    </script>

    @endpush


    <style>
        .hidden {
            display: none !important;
        }
    </style>

    </style>