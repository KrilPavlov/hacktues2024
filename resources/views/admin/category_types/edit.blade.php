@extends('layouts.admin')

@push('styles')
    <link href="{{ asset('assets/plugins/global/plugins.bundle.css') }}" rel="stylesheet" type="text/css" />
@endpush

@section('title', 'Категории')
@section('header_title', 'Категории')

@section('content')
    <form id="kt_ecommerce_add_category_form" action="{{ route('admin.category_types.update', $category_type) }}" method="POST"
        enctype="multipart/form-data">
        @csrf
        @method('PUT')
        <div class="form d-flex flex-column flex-lg-row mb-5">
            <div class="d-flex flex-column gap-7 gap-lg-10 w-100 w-lg-300px mb-7 me-lg-10">
                <div class="card card-flush py-4">
                    <div class="card-header">
                        <div class="card-title">
                            <h2>Видимост*</h2>
                        </div>
                    </div>
                    <div class="card-body pt-0">
                        <!--begin::Select2-->
                        <select class="form-select" data-placeholder="Изберете дали да е активна категорията"
                            name="published">
                            <option value=1 @if (old('published') == 1 || $category_type->published) selected @endif>Активен</option>
                            <option value=0 @if (old('published') == 0 || !$category_type->published) selected @endif>Спрян</option>
                        </select>
                    </div>
                </div>
            </div>

            <!--end::Aside column-->
            <!--begin::Main column-->
            <div class="d-flex flex-column flex-row-fluid gap-7 gap-lg-10">
                <!--begin::General options-->
                <div class="card card-flush py-4">
                    <!--begin::Card header-->
                    <div class="card-header">
                        <div class="card-title">
                            <h2>Основни</h2>
                        </div>
                    </div>
                    <!--end::Card header-->
                    <!--begin::Card body-->
                    <div class="card-body pt-0">
                        <!--begin::Input group-->
                        <div class="mb-10 fv-row">
                            <label class="required form-label">Име на категорията</label>
                            <input type="text" id="category_name" name="name" class="form-control mb-2"
                                value="{{ $category_type->name }}" />
                        </div>
                        <div class="mb-10 fv-row">
                            <label class="required form-label">URL на категорията</label>
                            <input type="text" id="url" name="url" class="form-control mb-2"
                                value="{{ $category_type->url }}" disabled/>
                        </div>
                        <!--end::Input group-->
                    </div>
                    <!--end::Card header-->
                </div>
                <!--end::General options-->
                <!--begin::Meta options-->
            </div>
        </div>
        <!--end::Main column-->
        <div class="d-flex justify-content-end">
            <a href="javascript:history.back()" class="btn btn-light me-5">Откажи</a>
            <button type="submit" class="btn btn-primary">Запази</button>
        </div>
    </form>


@endsection

@push('scripts')
    <script>
        $(document).ready(function() {
        });
    </script>
@endpush
