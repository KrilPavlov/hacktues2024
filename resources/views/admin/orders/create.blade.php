@extends('layouts.admin')

@section('title','Създаване на поръчка')
@section('header_title', 'Създаване на поръчка')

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
            <form id="kt_ecommerce_edit_order_form" class="form d-flex flex-column flex-lg-row" action="{{route('admin.orders.store', $order)}}" method="POST">
                @method('POST')
                @csrf
                <!--begin::Main column-->
                <div class="d-flex flex-column flex-lg-row-fluid gap-7 gap-lg-10">
                    <!--begin::Order details-->
                    <div class="card card-flush py-4">
                        <!--begin::Card header-->
                        <div class="card-header">
                            <div class="card-title">
                                <h2>Продукти в поръчка {{$order->number}}</h2>
                                <input type="hidden" value="{{$order->number}}" id="order_number" data-getRoute="{{route('admin.orders.jsonItems', $order->number)}}">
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
                                    <div class="text-muted fs-7">Доставка:
                                        <span id="kt_ecommerce_edit_order_total_price">@if($order->free_delivery) Безплатна доставка @elseif($order->b2b_delivery_method) {{$order->getB2bDeliveryName}} @else @{{delivery_price}} лв. @endif</span>
                                    </div>
                                    <div class="text-muted fs-7"> Тегло:
                                        <span id="kt_ecommerce_edit_order_total_weight">@{{total_weight}} кг.</span>
                                    </div>
                                    <div class="fw-bolder fs-4">Крайна сума:
                                        <span id="kt_ecommerce_edit_order_total_price">@{{final_price}} лв.</span>
                                    </div>
                                    <button type="button" class="btn btn-primary btn-sm" data-bs-toggle="modal" v-if="admin_discount == 0" data-bs-target="#add_discount_form">Добави отстъпка</button>
                                    <button type="button" class="btn btn-danger btn-sm" @click="removeAdminDiscount" v-if="admin_discount != 0">Премахни отстъпка</button>
                                    <!--end::Total price-->
                                </div>
                                <button type="button" @click="showItems" class="btn btn-light-primary btn-sm">Зареди продукти</button>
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
                        <div class="card card-flush py-4 flex-row-fluid">
                            <!--begin::Card header-->
                            <div class="card-header">
                                <div class="card-title">
                                    <h2>Данни на клиента</h2>
                                </div>
                            </div>
                            <!--end::Card header-->
                            <!--begin::Card body-->
                            <div class="card-body pt-0">
                                <div class="table-responsive">
                                    <!--begin::Table-->
                                    <table class="table align-middle table-row-bordered mb-0 fs-6 gy-5 min-w-300px">
                                        <!--begin::Table body-->
                                        <tbody class="fw-bold text-gray-600">
                                            <!--begin::Customer name-->
                                            <tr>
                                                <td class="text-muted">
                                                    <div class="d-flex align-items-center">
                                                        <!--begin::Svg Icon | path: icons/duotune/communication/com006.svg-->
                                                        <span class="svg-icon svg-icon-2 me-2">
                                                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none">
                                                                <path opacity="0.3" d="M22 12C22 17.5 17.5 22 12 22C6.5 22 2 17.5 2 12C2 6.5 6.5 2 12 2C17.5 2 22 6.5 22 12ZM12 7C10.3 7 9 8.3 9 10C9 11.7 10.3 13 12 13C13.7 13 15 11.7 15 10C15 8.3 13.7 7 12 7Z" fill="black" />
                                                                <path d="M12 22C14.6 22 17 21 18.7 19.4C17.9 16.9 15.2 15 12 15C8.8 15 6.09999 16.9 5.29999 19.4C6.99999 21 9.4 22 12 22Z" fill="black" />
                                                            </svg>
                                                        </span>
                                                        <!--end::Svg Icon-->Клиент
                                                    </div>
                                                </td>
                                                <td class="fw-bolder text-end">
                                                    <div class="d-flex align-items-center justify-content-end">
                                                        <!--begin:: Avatar -->
                                                        <input type="text" id="names" name="names" class="form-control" @if(isset($names)) value="{{$names}}" @endif placeholder="Пр. Иван Иванов" required>
                                                        <!--end::Name-->
                                                    </div>
                                                </td>
                                            </tr>
                                            <!--end::Customer name-->
                                            <!--begin::Customer email-->
                                            <tr>
                                                <td class="text-muted">
                                                    <div class="d-flex align-items-center">
                                                        <!--begin::Svg Icon | path: icons/duotune/communication/com011.svg-->
                                                        <span class="svg-icon svg-icon-2 me-2">
                                                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none">
                                                                <path opacity="0.3" d="M21 19H3C2.4 19 2 18.6 2 18V6C2 5.4 2.4 5 3 5H21C21.6 5 22 5.4 22 6V18C22 18.6 21.6 19 21 19Z" fill="black" />
                                                                <path d="M21 5H2.99999C2.69999 5 2.49999 5.10005 2.29999 5.30005L11.2 13.3C11.7 13.7 12.4 13.7 12.8 13.3L21.7 5.30005C21.5 5.10005 21.3 5 21 5Z" fill="black" />
                                                            </svg>
                                                        </span>
                                                        <!--end::Svg Icon-->Email
                                                    </div>
                                                </td>
                                                <td class="fw-bolder text-end">
                                                    <input type="email" id="email" name="email" @if(isset($fast_order)) value="{{$fast_order->email}}" @endif class="form-control">
                                                </td>
                                            </tr>
                                            <!--end::Payment method-->
                                            <!--begin::Date-->
                                            <tr>
                                                <td class="text-muted">
                                                    <div class="d-flex align-items-center">
                                                        <!--begin::Svg Icon | path: icons/duotune/electronics/elc003.svg-->
                                                        <span class="svg-icon svg-icon-2 me-2">
                                                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none">
                                                                <path d="M5 20H19V21C19 21.6 18.6 22 18 22H6C5.4 22 5 21.6 5 21V20ZM19 3C19 2.4 18.6 2 18 2H6C5.4 2 5 2.4 5 3V4H19V3Z" fill="black" />
                                                                <path opacity="0.3" d="M19 4H5V20H19V4Z" fill="black" />
                                                            </svg>
                                                        </span>
                                                        <!--end::Svg Icon-->Тел. номер
                                                    </div>
                                                </td>
                                                <td class="fw-bolder text-end">
                                                    <input type="text" id="phone" name="phone" class="form-control" @if(isset($fast_order)) value="{{$fast_order->phone}}" @endif required>
                                                </td>
                                            </tr>
                                        </tbody>
                                        <!--end::Table body-->
                                    </table>
                                    <!--end::Table-->
                                </div>
                                <input type="hidden" name="fast_order" @if(isset($fast_order)) value="{{$fast_order->id}}" @endif>
                            </div>
                            <!--end::Card body-->

                        </div>
                    </div>

                    <div class="d-flex flex-column flex-xl-row gap-7 gap-lg-10">
                        <div class="card card-flush py-4 flex-row-fluid">
                            <!--begin::Card header-->
                            <div class="card-header">
                                <div class="card-title">
                                    <h2>Данни за фактура</h2>
                                </div>
                            </div>
                            <!--end::Card header-->
                            <!--begin::Card body-->
                            <div class="card-body pt-0">
                                <div class="row mb-5">
                                    <div class="col">
                                        <label class="form-label">Наименование на фирма</label>
                                        <input class="form-control" name="icompany" value="{{old('icompany')}}" />
                                    </div>
                                    <div class="col">
                                        <label class="form-label">ЕИК/ЗДДС</label>
                                        <input class="form-control" name="ivat" value="{{old('ivat')}}" />
                                    </div>
                                </div>
                                <div class="row mb-5">
                                    <div class="col">
                                        <label class="form-label">Населено място</label>
                                        <input class="form-control" name="icity" value="{{old('icity')}}" />
                                    </div>
                                    <div class="col">
                                        <label class="form-label">Пощенски код</label>
                                        <input type='text' class="form-control" name="ipost_code" value="{{old('ipost_code')}}" />
                                    </div>
                                </div>
                                <label class="form-label">Адрес</label>
                                <input type='text' class="form-control" name="iaddress" value="{{old('icompany_address')}}" />

                            </div>
                            <!--end::Card body-->
                        </div>
                    </div>

                    <div class="d-flex flex-column flex-xl-row gap-7 gap-lg-10">
                        @include('admin.orders.partials.delivery')
                    </div>

                    <div class="d-flex justify-content-end">
                        <!--begin::Button-->
                        <a href="../../demo1/dist/apps/ecommerce/catalog/products.html" id="kt_ecommerce_edit_order_cancel" class="btn btn-light me-5">Откажи</a>
                        <!--end::Button-->
                        <!--begin::Button-->
                        <div v-if="!free_delivery && delivery_price == 0" title="Доставката не е изчислена">
                            <button type="submit" id="kt_ecommerce_edit_order_submit" class="btn btn-primary" disabled>
                                <span class="indicator-label">Запази промените</span>
                                <span class="indicator-progress">Моля изчакайте...
                                    <span class="spinner-border spinner-border-sm align-middle ms-2"></span></span>
                            </button>
                        </div>
                        <div v-else>
                            <button type="submit" id="kt_ecommerce_edit_order_submit" class="btn btn-primary">
                                <span class="indicator-label">Запази промените</span>
                                <span class="indicator-progress">Моля изчакайте...
                                    <span class="spinner-border spinner-border-sm align-middle ms-2"></span></span>
                            </button>
                        </div>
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
</div>
<!--end::Content-->

@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
<script src="{{ asset('assets/plugins/custom/datatables/datatables.bundle.js') }}"></script>
<script src="https://cdn.jsdelivr.net/npm/vue@2/dist/vue.js"></script>
<script src="https://cdn.jsdelivr.net/npm/axios/dist/axios.min.js"></script>
<script src="{{ asset('assets/js/weband/delivery.js') }}"></script>

<script>
    $(document).ready(function() {
        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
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