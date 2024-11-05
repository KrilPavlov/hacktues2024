@extends('layouts.admin')

@push('styles')
    <link href="{{ asset('assets/plugins/global/plugins.bundle.css') }}" rel="stylesheet" type="text/css" />
@endpush

@section('title', 'Категории')
@section('header_title', 'Категории')

@section('content')
    <form id="kt_ecommerce_add_category_form" action="{{ route('admin.categories.update', $curr_category) }}" method="POST"
        enctype="multipart/form-data">
        @csrf
        @method('PUT')
        <div class="form d-flex flex-column flex-lg-row mb-5">
            <div class="d-flex flex-column gap-7 gap-lg-10 w-100 w-lg-300px mb-7 me-lg-10">
                @include('admin.categories.partials.images')

                <div class="card card-flush py-4">
                    <div class="card-header">
                        <div class="card-title">
                            <h2>Категории*</h2>
                        </div>
                    </div>
                    <div class="card-body pt-0">
                        <!--begin::Select2-->
                        <select class="form-select" data-control="select2" data-placeholder="Изберете тип категория"
                            name="type">
                            <option></option>
                            @foreach ($types as $type)
                                <option value="{{ $type->id }}"
                                    @if (old('type') == $type->id || (isset($curr_category) && $curr_category->type == $type->id)) selected="selected" @endif>{{ $type->name }}
                                </option>
                            @endforeach
                        </select>
                        <div class="text-muted fs-7">Изберете основния тип категории.</div>
                    </div>

                    <div class="card-body pt-0">
                        <select class="form-select" data-control="select2" data-placeholder="Изберете категория"
                            name="category">
                            <option></option>
                            @foreach ($categories as $category)
                                <option value="{{ $category->id }}"
                                    @if (old('category') == $category->id || (isset($curr_category) && $curr_category->sub == $category->id)) selected="selected" @endif>
                                    {{ $category->getTypeName() }} > {{ $category->name }}</option>
                            @endforeach
                        </select>
                        <div class="text-muted fs-7">Ако новата категория е подкатегория, моля изберете основната категория
                            от тук.</div>
                        <!--end::Description-->
                    </div>
                </div>
                <div class="card card-flush py-4">
                    <div class="card-header">
                        <div class="card-title">
                            <h2>Видимост*</h2>
                        </div>
                    </div>
                    <div class="card-body pt-0">
                        <!--begin::Select2-->
                        <select class="form-select" data-placeholder="Изберете дали да се публикува" name="visibility">
                            <option value=1 @if ($curr_category->visibility == 1) selected @endif>MaxAuto24</option>
                            <option value=2 @if ($curr_category->visibility == 2) selected @endif>B2B</option>
                            <option value=0 @if ($curr_category->visibility == 0) selected @endif>Всички</option>
                        </select>
                    </div>

                    <div class="card-header">
                        <div class="card-title">
                            <h2>Активност*</h2>
                        </div>
                    </div>
                    <div class="card-body pt-0">
                        <!--begin::Select2-->
                        <select class="form-select" data-placeholder="Изберете дали да е активна категорията"
                            name="published">
                            <option value=1 @if ($curr_category->published == 1) selected @endif>Активно</option>
                            <option value=0 @if ($curr_category->published == 0) selected @endif>Спрян</option>
                        </select>
                    </div>
                </div>
                @if ($curr_category->url == 'novi-predlozheniya')
                    <div class="card card-flush py-4">
                        <div class="card-header">
                            <div class="card-title">
                                <h2>Нови продукти</h2>
                            </div>
                        </div>
                        <div class="card-body pt-0">
                            <!--begin::Select2-->
                            <a href="{{ route('admin.categories.sync-new-products', $curr_category) }}"  class="btn btn-primary btn-sm"> Синхронизирай
                                новите проукти</a>
                        </div>
                    </div>
                @endif
            </div>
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
                            <input type="text" id="name" name="name" class="form-control mb-2"
                                placeholder="Име на категорията" value="{{ old('name') ?? $curr_category->name }}" />
                        </div>
                        <div class="mb-10 fv-row">
                            <label class="required form-label">URL на категорията</label>
                            <input type="text" id="url" name="url" class="form-control mb-2"
                                placeholder="URL на продукта" value="{{ old('url') ?? $curr_category->url }}" @if($curr_category->url == 'novi-predlozheniya') readonly  @endif/>
                        </div>
                        <div>
                            <label class="form-label">Описание</label>
                            <textarea name="description" class="form-control wysiwyg">{{ old('description') ?? $curr_category->text }} </textarea>
                            <div class="text-muted fs-7">Тук опишете категорията.</div>
                        </div>
                        <!--end::Input group-->
                    </div>
                    <!--end::Card header-->
                </div>
                <!--end::General options-->
                <!--begin::Meta options-->
                <div class="card card-flush py-4">
                    <!--begin::Card header-->
                    <div class="card-header">
                        <div class="card-title">
                            <h2>SEO настройки</h2>
                        </div>
                    </div>
                    <div class="card-body pt-0">
                        <div class="mb-10">
                            <label class="form-label">SEO заглавие</label>
                            <input type="text" class="form-control mb-2" name="seo_title" id="seo_title"
                                value="{{ old('seo_title') ?? ($seo->seot ?? null) }}" />
                        </div>
                        <div class="mb-10">
                            <label class="form-label">SEO описание</label>
                            <textarea class="form-control" data-kt-autosize="true" name="seo_description">{{ old('seo_description') ?? ($seo->seod ?? null) }}</textarea>
                        </div>
                        <div>
                            <label class="form-label">SEO ключови думи</label>
                            <input type="text" id="tags-input" name="seo_keys" class="form-control mb-2"
                                value="{{ old('seo_keys') ?? ($seo->seok ?? null) }}" />
                        </div>
                        <!--end::Input group-->
                    </div>
                    <!--end::Card header-->
                </div>
                <div class="card card-flush py-4">
                    <!--begin::Card header-->
                    <div class="card-header">
                        <div class="card-title">
                            <h2>Marketplace</h2>
                        </div>
                    </div>

                    <div class="container">
                        <div class="row">
                            <!-- <div class="card-body pt-0"> -->
                            <div class="col">
                                <label class="form-label">eMAG ID</label>
                                <input type="text" class="form-control mb-2" name="emag_id"
                                    value="{{ old('emag_id') ?? ($emag['id'] ?? null) }}" />
                            </div>
                            <div class="col">
                                <label class="form-label">eMAG атрибут</label>
                                <input type="text" class="form-control mb-2" name="emag_attribute"
                                    value="{{ old('emag_attribute') ?? ($emag['value'] ?? null) }}" />
                            </div>
                            <!--end::Input group-->
                            <!-- </div> -->
                        </div>
                        <div class="row">
                            <!-- <div class="card-body pt-0"> -->
                            <div class="col">
                                <label class="form-label">OLX ID</label>
                                <input type="text" class="form-control mb-2" name="olx_id"
                                    value="{{ old('olx_id') ?? ($olx['id'] ?? null) }}" />
                            </div>
                            <div class="col">
                                <label class="form-label">OLX атрибут</label>
                                <input type="text" class="form-control mb-2" name="olx_attribute"
                                    value="{{ old('olx_attribute') ?? ($olx['name'] ?? null) }}" />
                            </div>
                            <div class="col">
                                <label class="form-label">OLX код</label>
                                <input type="text" class="form-control mb-2" name="olx_code"
                                    value="{{ old('olx_code') ?? ($olx['value'] ?? null) }}" />
                            </div>
                            <!--end::Input group-->
                            <!-- </div> -->
                        </div>
                        <div class="row">
                            <!-- <div class="card-body pt-0"> -->
                            <div class="col">
                                <label class="form-label">Google ID</label>
                                <input type="text" class="form-control mb-2" name="google_id"
                                    value="{{ old('google_id') ?? $curr_category->google }}" />
                            </div>
                            <!--end::Input group-->
                            <!-- </div> -->
                        </div>
                    </div>
                    <!--end::Card header-->
                </div>
            </div>
        </div>
        <!--end::Main column-->
        <div class="d-flex justify-content-end">
            <a href="javascript:history.back()" class="btn btn-light me-5">Откажи</a>
            <button type="submit" class="btn btn-primary">Редактирай</button>
        </div>
    </form>


@endsection

@push('scripts')
    <script>
        let input1 = document.querySelector("#tags-input");
        new Tagify(input1);

        $(document).ready(function() {

            tinymce.init({
                // Warning: the selector must match with the id attribute
                selector: 'textarea.wysiwyg',
                height: 300,
                plugins: [
                    'advlist autolink lists link charmap print preview anchor',
                    'searchreplace visualblocks code fullscreen',
                    'insertdatetime media table contextmenu paste code',
                    'textcolor', 'code', 'image', 'lists'
                ],
                toolbar: 'code | undo redo | insert | styleselect | bold italic | alignleft aligncenter alignright alignjustify | bullist numlist outdent indent | forecolor backcolor | fontsizeselect fontselect | image | numlist bullist',
                content_css: '//www.tinymce.com/css/codepen.min.css',
                images_upload_url: "{{ route('admin.wysiwyg-media.store') }}",
                images_upload_handler: function(blobInfo, success, failure) {
                    var xhr, formData;
                    xhr = new XMLHttpRequest();
                    xhr.withCredentials = false;
                    xhr.open('POST', "{{ route('admin.wysiwyg-media.store') }}");
                    xhr.setRequestHeader('X-CSRF-Token', csrfToken);
                    xhr.onload = function() {
                        var json;
                        if (xhr.status !== 200) {
                            failure('HTTP Error: ' + xhr.status);
                            return;
                        }
                        json = JSON.parse(xhr.responseText);
                        if (!json || typeof json.location !== 'string') {
                            failure('Invalid JSON: ' + xhr.responseText);
                            return;
                        }
                        success(json.location);
                    };
                    formData = new FormData();
                    formData.append('file', blobInfo.blob(), blobInfo.filename());
                    xhr.send(formData);
                },
                relative_urls: false,
                remove_script_host: false,
                convert_urls: true
            });
        });
    </script>
@endpush
