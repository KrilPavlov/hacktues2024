@extends('layouts.admin')

@push('styles')
    <link href="{{ asset('assets/plugins/custom/datatables/datatables.bundle.css') }}" rel="stylesheet" type="text/css"/>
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

                            <div class="row mb-4">
                                <div class="col-md-3">
                                    <div class="form-group">
                                        <label for="price">Фиксирана цена</label>
                                        <input class="form-control" id="price" type="number" step="0.01" name="price">
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="form-group">
                                        <label for="quantity">Наличност</label>
                                        <input class="form-control" id="quantity" type="number" name="quantity">
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="form-group">
                                        <label for="promo">Отстъпка %</label>
                                        <input class="form-control" id="promo" type="number" name="promo_percent">
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <label>Промоции</label>
                                    <button class="btn btn-danger" type="button" id="remove-promo-btn">Премахни промоция</button>
                                </div>
                            </div>
                            <div class="row mb-4">
                                <span class="mt-2 fw-bold fs-6">Корекция на основната цена на продукта/и</span>
                                <div class="col-md-1">
                                    <div class="form-group">
                                        <label for="price-change-mode"></label>
                                        <select name="price_change_mode" id="price-change-mode" class="form-control">
                                            <option value="+">+</option>
                                            <option value="-">-</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-md-2">
                                    <div class="form-group">
                                        <label for="price-change-method">Метод</label>
                                        <select name="price_change_method" id="price-change-method" class="form-control">
                                            <option value="percent">Процент</option>
                                            <option value="amount">Цена</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-md-2">
                                    <div class="form-group">
                                        <label for="price-change-amount">Число</label>
                                        <input class="form-control" id="price-change-amount" type="number" step="0.01" name="price_change_amount">
                                    </div>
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

                            <div class="product-list">

                            </div>
                        </form>
                    </div>
                    <div class="col-md-2">
                        <button class="btn btn-primary" type="button" id="update-products-btn">Запази</button>
                    </div>
                </div>
            </div>
            <form action="{{ route('admin.products-mass.remove-promo') }}" method="POST" id="product-promo-form">
                @csrf
                @method('PUT')

                <div class="product-list">

                </div>
            </form>
            <!--begin::Table-->
            <table class="table align-middle table-row-dashed fs-6 gy-5 mb-0" id="products_datatable" data-load-route="{{ route('data.products.datatable') }}">
                <!--begin::Table head-->
                <thead>
                <!--begin::Table row-->
                <tr class="text-start fw-bolder fs-7 text-uppercase gs-0">
                    <th>ID</th>
                    <th>Име</th>
                    <th>Код</th>
                    <th>Отстъпка</th>
                    <th>Цена</th>
                    <th>Промо цена</th>
                    <th>Количество</th>
                    <th>Производител</th>
{{--                    <th>Действия</th>--}}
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
