@extends('layouts.admin')

@section('title', 'Скрити страници')
@section('header_title', 'Скрити страници')

@section('content')

<form method="POST" action="{{ route('admin.hidden-pages.update', $hidden_page) }}" enctype="multipart/form-data">
    @csrf
    @method('PUT')
    <div class="form d-flex flex-column flex-lg-row mb-5">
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
                        <input type="text" name="title" value="{{ old('title') ?? $hidden_page->name }}" id="title" class="form-control count-symbols" maxlength="64">
                        @error('title') <span class="form-text text-danger">{{ $message }}</span> @enderror
                    </div>
                    <div class="form-group mb-2">
                        <label for="url" class="col-form-label">URL</label>
                        @component('components.admin.forms.info-tooltip')
                        Ако бъде оставено празно, се попълва автоматично, като използва полето 'Заглавие'. Трябва да бъде уникално.
                        @endcomponent
                        <input type="text" name="url" value="{{ old('url') ?? $hidden_page->url }}" id="url" class="form-control count-symbols" maxlength="64">
                        @error('url') <span class="form-text text-danger">{{ $message }}</span> @enderror
                    </div>
                    <div class="form-group mb-2">
                        <label for="text" class="col-form-label">Съдържание</label>
                        <textarea name="content" id="text" class="form-control wysiwyg count-symbols" maxlength="20000">{{ old('content') ?? $hidden_page->text }}</textarea>
                        @error('content') <span class="form-text text-danger">{{ $message }}</span> @enderror
                    </div>
                </div>
                <div class="card-footer">
                    <button type="submit" class="btn btn-primary">Запази</button>
                    <a href="{{ route('admin.hidden-pages.index') }}" class="btn btn-secondary">Отказ</a>
                </div>
            </div>
        </div>
    </div>
</form>
@endsection

@push('scripts')
<script>
    $(document).ready(function() {
        var csrfToken = $('meta[name="csrf-token"]').attr('content');

        $('#title').change(function(e) {
            let title = $('#title').val();
            $.ajax({
                url: "{{ route('admin.get_page_url') }}",
                method: "GET",
                data: {
                    title: title
                },
                success: function(data) {
                    $('#url').val(data.slug);
                }
            });
        });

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
