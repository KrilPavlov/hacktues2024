@extends('layouts.admin')

@section('title', 'Блог')
@section('header_title', 'Блог')

@section('content')

<form method="POST" action="{{ route('admin.blog-posts.update', $blog_post) }}" enctype="multipart/form-data" method='POST'>
    @csrf
    @method('PUT')
    <div class="form d-flex flex-column flex-lg-row mb-5">
        <div class="d-flex flex-column gap-7 gap-lg-10 w-100 w-lg-300px mb-7 me-lg-10">
            @include('admin.blog-posts.partials.side_menu')
            <div class="d-flex flex-column flex-row-fluid gap-7 gap-lg-10">
                <div class="card card-flush py-4">
                    <div class="card-header">
                        <div class="card-title">
                            <h2>Основни</h2>
                        </div>
                    </div>
                    <div class="card-body pt-0">
                        <div class="form-group mb-2">
                            <label for="title" class="col-form-label">Заглавие</label>
                            <input type="text" name="title" value="{{ old('title') ?? $blog_post->name }}" id="title" class="form-control count-symbols" maxlength="100">
                            @error('title') <span class="form-text text-danger">{{ $message }}</span> @enderror
                        </div>
                        <div class="form-group mb-2">
                            <label for="title" class="col-form-label">URL</label>
                            @component('components.admin.forms.info-tooltip')
                            Ако бъде оставено празно, се попълва автоматично, като използва полето 'Заглавие'. Трябва да бъде уникално.
                            @endcomponent
                            <input type="text" name="url" value="{{ old('url') ?? $blog_post->url }}" id="url" class="form-control count-symbols" maxlength="120">
                            @error('url') <span class="form-text text-danger">{{ $message }}</span> @enderror
                        </div>
                        <div class="form-group mb-2">
                            <label for="text" class="col-form-label">Съдържание</label>
                            <textarea name="content" id="text" class="form-control wysiwyg count-symbols" maxlength="20000">{{ old('content') ?? $blog_post->text}}</textarea>
                            @error('content') <span class="form-text text-danger">{{ $message }}</span> @enderror
                        </div>


                    </div>
                </div>

                <div class="card card-flush py-4">
                    <!--begin::Card header-->
                    <div class="card-header">
                        <div class="card-title">
                            <h2>SEO настройки</h2>
                        </div>
                    </div>

                    <div class="card-body pt-0">
                        <div class="form-group mb-2">
                            <label for="title" class="col-form-label">SEO заглавие</label>
                            <input type="text" name="meta_title" value="{{ old('meta_title') ?? $seo->seot}}" id="meta_title" class="form-control count-symbols" maxlength="50">
                            @error('meta_title') <span class=" form-text text-danger">{{ $message }}</span> @enderror
                        </div>
                        <div class="form-group mb-2">
                            <label for="meta-description" class="col-form-label">SEO описание</label>
                            @component('components.admin.forms.info-tooltip')
                            Кратко описание на основната страница на сайта. Използва се от търсачките и има за цел даде на потребителя представа за съдържанието на страницата. Препоръчителна дължина: между 50 и 160 символа
                            @endcomponent
                            <textarea class="form-control count-symbols" maxlength="160" name="meta_description" id="meta-description" rows="4">{{ old('meta_description') ?? $seo->seod }}</textarea>
                            @error('meta_description') <span class="form-text text-danger">{{ $message }}</span> @enderror
                        </div>
                        <div>
                            <label class="form-label">SEO ключови думи</label>
                            <input type="text" id="tags-input" name="seo_keys" class="form-control mb-2" value="{{ old('seo_keys') ?? $seo->seok}}" />
                        </div>
                        <!--end::Input group-->
                        <div class="separator my-10 mt-5 mb-0"></div>
                    </div>
                    <!--end::Card header-->

                    <div class="card-footer">
                        <button type="submit" class="btn btn-primary">Запази</button>
                    </div>
                </div>

            </div>
        </div>

    </div>

</form>
@endsection

@push('scripts')
<script>
    $(document).ready(function() {
        $("#kt_daterangepicker_1").daterangepicker({
            singleDatePicker: true,
            autoUpdateInput: false,
            locale: {
                format: 'DD.MM.YYYY'
            }
        });
        $("#kt_daterangepicker_1").on('apply.daterangepicker', function(ev, picker) {
            $(this).val(picker.startDate.format('DD.MM.YYYY'));
        });
        $("#kt_daterangepicker_1").on('cancel.daterangepicker', function(ev, picker) {
            $(this).val('');
        });



        var csrfToken = $('meta[name="csrf-token"]').attr('content');

        let input1 = document.querySelector("#tags-input");
        new Tagify(input1);


        tinymce.init({
            // Warning: the selector must match with the id attribute
            selector: 'textarea.wysiwyg',
            height: 300,
            plugins: [
                'advlist autolink lists link charmap print preview anchor',
                'searchreplace visualblocks code fullscreen',
                'insertdatetime media table contextmenu paste code',
                'textcolor', 'code', 'image', 'lists',  'table'
            ],
            toolbar: 'code | undo redo | insert | styleselect | bold italic | alignleft aligncenter alignright alignjustify | bullist numlist outdent indent | forecolor backcolor | fontsizeselect fontselect | image | numlist bullist',
            content_css: '//www.tinymce.com/css/codepen.min.css',
            images_upload_url: "{{ route('admin.wysiwyg-media.store') }}",
            images_upload_handler: function(blobInfo, success, failure) {
                console.log('Uploading image...');
                var xhr, formData;

                xhr = new XMLHttpRequest();
                xhr.withCredentials = false;
                xhr.open('POST', "{{ route('admin.wysiwyg-media.store') }}");

                xhr.setRequestHeader('X-CSRF-Token', csrfToken); // Sending CSRF token in the request header

                xhr.onload = function() {
                    console.log('Upload completed with status:', xhr.status);
                    var json;
                    try {
                        json = JSON.parse(xhr.responseText);
                    } catch (e) {
                        failure('Invalid JSON response: ' + xhr.responseText);
                        return;
                    }

                    if (xhr.status !== 200) {
                        failure('HTTP Error: ' + xhr.status);
                        return;
                    }

                    console.log('Response JSON:', json);
                    if (!json || typeof json.location !== 'string') {
                        failure('Invalid JSON: ' + xhr.responseText);
                        return;
                    }
                    success(json.location);
                };

                xhr.onerror = function() {
                    failure('Network error.');
                };

                formData = new FormData();
                formData.append('file', blobInfo.blob(), blobInfo.filename());
                xhr.send(formData);
            }
        });
    });
</script>
@endpush
@push('scripts')
<script>
    $('.count-symbols').maxlength({
        warningClass: "badge badge-warning",
        limitReachedClass: "badge badge-success"
    });
</script>
@endpush