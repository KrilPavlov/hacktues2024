@extends('layouts.admin')

@push('styles')
<link href="{{ asset('assets/plugins/custom/datatables/datatables.bundle.css') }}" rel="stylesheet" type="text/css" />
@endpush

@section('title', 'Продукти')
@section('header_title', 'Продукти')

@section('content')
<div class="card card-flush">
    <div class="card-header mt-6">
        @include('partials.admin.datatables.items-search')
        {{--@component('components.admin.create-button', ['route' => route('admin.blog-posts.create'), 'icon' => getSvgIcon('assets/media/icons/duotune/general/gen035.svg', 'svg-icon svg-icon-3')])
                Добави блог пост
            @endcomponent--}}
        <div class="card-toolbar">
            <a href="{{ route('admin.products.create') }}" class="btn btn-sm btn-light btn-active-primary me-2">
                <span class="svg-icon svg-icon-3">
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none">
                        <rect opacity="0.5" x="11.364" y="20.364" width="16" height="2" rx="1" transform="rotate(-90 11.364 20.364)" fill="black"></rect>
                        <rect x="4.36396" y="11.364" width="16" height="2" rx="1" fill="black"></rect>
                    </svg>
                </span>
                Създай продукт
            </a>
            <a href="{{ route('admin.products.sorting') }}" class="btn btn-sm btn-primary btn-active-info me-2">
                <!--begin::Svg Icon | path: assets/media/icons/duotune/arrows/arr032.svg-->
                <span class="svg-icon svg-icon-muted svg-icon-3"><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none">
                        <path d="M7 6.59998V20C7 20.6 7.4 21 8 21C8.6 21 9 20.6 9 20V6.59998H7ZM15 17.4V4C15 3.4 15.4 3 16 3C16.6 3 17 3.4 17 4V17.4H15Z" fill="black" />
                        <path opacity="0.3" d="M3 6.59999H13L8.7 2.3C8.3 1.9 7.7 1.9 7.3 2.3L3 6.59999ZM11 17.4H21L16.7 21.7C16.3 22.1 15.7 22.1 15.3 21.7L11 17.4Z" fill="black" />
                    </svg></span>
                <!--end::Svg Icon-->
                Подредба
            </a>
            @if($wrongUrl > 0)
            <a href="javascript:void(0);" id="wrong-url-btn" class="btn btn-sm btn-danger btn-active-light">
                <span class="svg-icon svg-icon-3">
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none">
                        <rect opacity="0.5" x="11.364" y="20.364" width="16" height="2" rx="1" transform="rotate(-90 11.364 20.364)" fill="black"></rect>
                        <rect x="4.36396" y="11.364" width="16" height="2" rx="1" fill="black"></rect>
                    </svg>
                </span>
                {{$wrongUrl}} продукта са с грешен URL
            </a>
            @endif
        </div>
    </div>
    <!--begin::Card body-->
    <div class="card-body pt-0">
        <div class="collapse" id="mass-action-wrapper">
            <span class="mt-2 fw-bold fs-6">Избрани <span id="products-selected-count">0</span> продукта</span>

            <div class="row">
                <div class="col-md-10">
                    <form action="{{ route('admin.products-mass.update') }}" method="POST" id="product-form">
                        @csrf
                        @method('PUT')

                        <div class="row mb-4 mt-5">
                            <div class="col-md-2">
                                <div class="form-group">
                                    <input class="form-control" id="price" type="number" step="0.01" name="price" placeholder="Фиксирана цена">
                                </div>
                            </div>
                            <div class="col-md-2">
                                <div class="form-group">
                                    <input class="form-control" id="quantity" type="number" name="quantity" placeholder="Наличност">
                                </div>
                            </div>
                            <div class="col-md-2">
                                <div class="form-group">
                                    <input class="form-control" id="promo" type="number" name="promo_percent" placeholder="Отстъпка %">
                                </div>
                            </div>
                            <div class="col-md-2">
                                <select class="form-select" aria-label="Select example" name="visibility">
                                    <option value="" selected>Видимост</option>
                                    <option value="0">Всички</option>
                                    <option value="1">MaxAuto24</option>
                                    <option value="2">B2B</option>
                                </select>
                            </div>


                            <div class="col-md-2">
                                <button class="btn btn-danger" type="button" id="remove-promo-btn">Премахни промоция</button>
                            </div>
                            <div class="col-md-2">
                                <button class="btn btn-danger" type="button" id="remove-mass-btn">Изтрий продукти</button>
                            </div>
                        </div>
                        <div class="row mb-4">
                            <span class="mt-2 fw-bold fs-6">Корекция на основната цена на продукта/и</span>
                            <div class="col-md-1">
                                <div class="form-group">
                                    <select name="price_change_mode" id="price-change-mode" class="form-control">
                                        <option value="+">+</option>
                                        <option value="-">-</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-2">
                                <div class="form-group">
                                    <select name="price_change_method" id="price-change-method" class="form-control" aria-placeholder="Метод">
                                        <option value="percent">Процент</option>
                                        <option value="amount">Цена</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-2">
                                <div class="form-group">
                                    <input class="form-control" id="price-change-amount" type="number" step="0.01" name="price_change_amount" placeholder="Число">
                                </div>
                            </div>
                            <div class="col-md-2">
                                <button class="btn btn-primary" type="button" id="update-products-btn">Запази</button>
                            </div>
                            <div class="col-md-2">
                                <button class="btn btn-primary" type="button" id="clone-mass-btn">Клонирай</button>
                            </div>
                        </div>
                        <div class="row">
                            <!--                                <div class="col-md-2">
                                    <div class="form-group">
                                        <label for="promo">Промоция</label>
                                        <input class="form-control" id="promo" type="number" step="0.01" name="promo">
                                    </div>
                                </div>-->
                            <div class="col-md-2">
                                <div class="form-group">
                                    <label for="fdate">От</label>
                                    <input class="form-control" id="fdate" type="date" name="fdate">
                                </div>
                            </div>
                            <div class="col-md-2">
                                <div class="form-group">
                                    <label for="tdate">До</label>
                                    <input class="form-control" id="tdate" type="date" name="tdate">
                                </div>
                            </div>
                        </div>
                        <input type="hidden" id="wrongUrl" value="{{false}}">
                        <div class="product-list">

                        </div>
                    </form>
                </div>
            </div>
        </div>
        <form action="{{ route('admin.products-mass.remove-promo') }}" method="POST" id="product-promo-form">
            @csrf
            @method('PUT')

            <div class="product-list">

            </div>
        </form>
        <form action="{{ route('admin.products-mass.remove') }}" method="POST" id="product-remove-form">
            @csrf
            @method('PUT')

            <div class="product-list">

            </div>
        </form>
        <form action="{{ route('admin.products-mass.clone') }}" method="POST" id="product-clone-form">
            @csrf
            @method('POST')

            <div class="product-list">

            </div>
        </form>
        <!--begin::Table-->
        <div id="loading_spinner" style="display: none;">Зареждане...</div>

        <table class="table align-middle table-row-dashed fs-6 gy-5 mb-0" id="products_datatable" data-load-route="{{ route('data.products.datatable') }}">
            <!--begin::Table head-->
            <thead>
                <!--begin::Table row-->
                <tr class="text-start fw-bolder fs-7 text-uppercase gs-0">
                    <th>ID</th>
                    <th>Продукт</th>
                    <th>Отстъпка</th>
                    <th>Цена</th>
                    <th>Промо цена</th>
                    <th>Количество</th>
                    <th>Производител</th>
                    <th>Действия</th>
                </tr>
                <!--end::Table row-->
            </thead>
            <!--end::Table head-->
            <!--begin::Table body-->
            <tbody class="fw-bold">

            </tbody>
            <!--end::Table body-->
        </table>
        <!--end::Table-->
    </div>
    <!--end::Card body-->
</div>
@endsection

@push('scripts')
<script src="{{ asset('assets/plugins/custom/datatables/datatables.bundle.js') }}"></script>
<script src="{{ asset('assets/js/weband/datatables/products-datatable.js') }}"></script>
@endpush