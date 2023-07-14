@extends('layouts.admin')

@push('styles')
    <link href="{{ asset('assets/plugins/custom/datatables/datatables.bundle.css') }}" rel="stylesheet" type="text/css"/>
@endpush

@section('title', 'Слайдър продукти')
@section('header_title', 'Слайдър продукти')

@section('content')
    <div class="card card-flush">
        <div class="card-header mt-6">
            @include('partials.admin.datatables.search')
            @component('components.admin.create-button', ['route' => route('admin.product-sliders.create'), 'icon' => getSvgIcon('assets/media/icons/duotune/general/gen035.svg', 'svg-icon svg-icon-3')])
                Добави слайдър
            @endcomponent
        </div>
        <!--begin::Card body-->
        <div class="card-body pt-0">
            <!--begin::Table-->
            <table class="table align-middle table-row-dashed fs-6 gy-5 mb-0" id="product_sliders_datatable" data-load-route="{{ route('data.product-sliders.datatable') }}">
                <!--begin::Table head-->
                <thead>
                <!--begin::Table row-->
                <tr class="text-start text-gray-400 fw-bolder fs-7 text-uppercase gs-0">
                    <th>Име</th>
                    <th>Действия</th>
                </tr>
                <!--end::Table row-->
                </thead>
                <!--end::Table head-->
                <!--begin::Table body-->
                <tbody class="fw-bold text-gray-600">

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
    <script src="{{ asset('assets/js/weband/datatables/product-sliders-datatable.js') }}"></script>
@endpush
