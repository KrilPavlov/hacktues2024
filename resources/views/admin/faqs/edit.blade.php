@extends('layouts.admin')

@section('title', 'FAQ')
@section('header_title', 'FAQ')

@section('content')

<form method="POST" action="{{ route('admin.faqs.update', $faq) }}" enctype="multipart/form-data">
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
                        <div class="row">
                            <div class="col">
                                <label for="name" class="col-form-label">Тема</label>
                                <input type="text" name="name" value="{{ old('name') ?? $faq->name }}" id="name" class="form-control count-symbols" maxlength="100">
                                @error('name') <span class="form-text text-danger">{{ $message }}</span> @enderror
                            </div>
                            <div class="col pt-15">
                                <div class="form-check form-switch form-check-custom form-check-solid">
                                    <input class="form-check-input" name="published" type="checkbox" @if((old('published') ?? $faq->published) == 1) checked="checked" @endif id="flexSwitchChecked" />
                                    <label class="form-check-label" for="flexSwitchChecked">
                                        Публикувано
                                    </label>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="form-group mb-2">
                        <label for="text" class="col-form-label">Текст</label>
                        <textarea name="content" id="text" class="form-control wysiwyg count-symbols" maxlength="20000">{{ old('content') ?? $faq->text }}</textarea>
                        @error('content') <span class="form-text text-danger">{{ $message }}</span> @enderror
                    </div>
                </div>
                <div class="card-footer">
                    <button type="submit" class="btn btn-primary">Запази</button>
                    <a href="{{ route('admin.faqs.index') }}" class="btn btn-secondary">Отказ</a>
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
