@extends('layouts.admin')

@push('styles')
    <link href="{{ asset('assets/plugins/global/plugins.bundle.css') }}" rel="stylesheet" type="text/css" />
@endpush

@section('title', 'Производители')
@section('header_title', 'Производители')

@section('content')
    <form id="kt_ecommerce_add_category_form" action="{{ route('admin.manufacturers.update', $manufacturer) }}" method="POST"
        enctype="multipart/form-data">
        @csrf
        @method('PUT')
        <div class="form d-flex flex-column flex-lg-row mb-5">
            <div class="d-flex flex-column gap-7 gap-lg-10 w-100 w-lg-300px mb-7 me-lg-10">
                @include('admin.manufacturers.partials.images')
                

                <div class="card card-flush py-4">
                    <div class="card-header">
                        <div class="card-title">
                            <h2>Тип*</h2>
                        </div>
                    </div>
                    <div class="card-body pt-0">
                        <!--begin::Select2-->
                        <select class="form-select" data-control="select2" data-placeholder="Изберете тип категория"
                            name="type">
                            <option></option>
                            @foreach ($types as $type)
                                <option value="{{ $type->id }}"
                                    @if (old('type') == $type->id || (isset($manufacturer) && $manufacturer->type == $type->id)) selected="selected" @endif>{{ $type->name }}
                                </option>
                            @endforeach
                        </select>
                        <div class="text-muted fs-7">Изберете типа на производителя.</div>
                    </div>
                </div>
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
                            <label class="required form-label">Наименование</label>
                            <input type="text" id="name" name="name" class="form-control mb-2"
                                value="{{ old('name') ?? $manufacturer->name }}" />
                        </div>
                        <div class="mb-10 fv-row">
                            <label class="required form-label">URL на производителя</label>
                            <input type="text" id="url" name="url" class="form-control mb-2"
                                value="{{ old('url') ?? $manufacturer->url }}" />
                        </div>
                        <div>
                            <label class="form-label">Описание</label>
                            <textarea name="description" class="form-control wysiwyg">{{ old('description') ?? $manufacturer->text }} </textarea>
                            <div class="text-muted fs-7">Тук опишете производителя.</div>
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
                                value="{{ old('seo_title') ?? $seo->seot }}" />
                        </div>
                        <div class="mb-10">
                            <label class="form-label">SEO описание</label>
                            <textarea class="form-control" data-kt-autosize="true" name="seo_description">{{ old('seo_description') ?? $seo->seod }}</textarea>
                        </div>
                        <div>
                            <label class="form-label">SEO ключови думи</label>
                            <input type="text" id="tags-input" name="seo_keys" class="form-control mb-2"
                                value="{{ old('seo_keys') ?? $seo->seok }}" />
                        </div>
                        <!--end::Input group-->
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
                    'textcolor', 'code', 'image', 'lists', 'table'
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
