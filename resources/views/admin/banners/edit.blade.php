@extends('layouts.admin')

@section('title', 'Банери')
@section('header_title', 'Банери')

@section('content')
<div class="card shadow-sm">
    <div class="card-header">
        <h3 class="card-title align-items-start flex-column">
            <span class="card-label fw-bolder fs-3 mb-1">Редактирай банер</span>
        </h3>
    </div>
    <form method="POST" action="{{ route('admin.banners.update', $banner->id) }}" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <div class="card-body">
            <div class="form-group mb-2">
                <label for="name" class="form-label">Име</label>
                <input type="text" id="name" class="form-control" name="name" value="{{ old('name') ?? $banner->name }}" />
                @error('name') <span class="form-text text-danger">{{ $message }}</span> @enderror
            </div>
            <div class="form-group mb-2">
                <label for="link" class="form-label">Линк</label>
                <input type="text" id="link" class="form-control" name="link" value="{{ old('link') ?? $banner->link }}" />
                @error('link') <span class="form-text text-danger">{{ $message }}</span> @enderror
            </div>
            <div class="form-group mb-2">
                <label for="target" class="form-label">Отваряне</label>
                <select name="target" id="target" class="form-control">
                    <option value="_self" {{ old('target') ?? $banner->target == '_self' ? 'selected' : '' }}>В същия прозорец</option>
                    <option value="_blank" {{ old('target') ?? $banner->target == '_blank' ? 'selected' : '' }}>В нов прозорец</option>
                </select>
                @error('target') <span class="form-text text-danger">{{ $message }}</span> @enderror
            </div>
            <div class="form-group mb-2">
                <label for="text" class="col-form-label">Текст</label>
                <textarea name="text" id="text" class="form-control">{{ old('text') ?? $banner->text }}</textarea>
                @error('text') <span class="form-text text-danger">{{ $message }}</span> @enderror
            </div>
            <div class="form-group mb-2">
                <label for="position" class="form-label">Позиция</label>
                <input type="number" id="position" class="form-control" name="position" value="{{ old('position') ?? $banner->position }}" />
                @error('position') <span class="form-text text-danger">{{ $message }}</span> @enderror
            </div>
            <div class="form-group mb-2">
                <label for="image" class="col-form-label">Снимка<br></label>
                <input type="file" name="image" id="image" class="form-control mb-2">
                @error('image') <span class="form-text text-danger">{{ $message }}</span> @enderror
                @if($banner->image)
                <div class="col-md-4">
                    <img src="{{ $banner->getImagePath() }}" alt="{{ $banner->title }}" class="img-fluid">
                </div>
                @endif
            </div>
            <div class="form-group mb-2">
                <label for="image_alt_text" class="col-form-label">Снимка - Alt текст</label>
                <input type="text" name="image_alt_text" id="image_alt_text" class="form-control" value="{{ old('image_alt_text') ?? $banner->image_alt_text }}">
                @error('image_alt_text') <span class="form-text text-danger">{{ $message }}</span> @enderror
            </div>
            <div class="form-group mb-2">
                <label for="image-mobile" class="col-form-label">Снимка (мобилна)<br></label>
                <input type="file" name="image_mobile" id="image-mobile" class="form-control mb-2">
                @error('image_mobile') <span class="form-text text-danger">{{ $message }}</span> @enderror
                @if($banner->image_mobile)
                <div class="col-md-4">
                    <img src="{{ $banner->getImageMobilePath() }}" alt="{{ $banner->title }}" class="img-fluid">
                </div>
                @endif
            </div>
            <div class="form-group mb-2">
                <label for="mobile_image_alt_text" class="col-form-label">Снимка (мобилна) - Alt текст</label>
                <input name="mobile_image_alt_text" id="mobile_image_alt_text" class="form-control" value="{{ old('mobile_image_alt_text') ?? $banner->mobile_image_alt_text }}">
                @error('mobile_image_alt_text') <span class="form-text text-danger">{{ $message }}</span> @enderror
            </div>
            <div class="form-check form-switch form-check-custom form-check-solid">
                <input class="form-check-input" name="active" type="checkbox" value="1" id="active" {{ $banner->active ? 'checked' : '' }} />
                <label class="form-check-label" for="active">
                    Активен
                </label>
            </div>
        </div>
        <div class="card-footer">
            <button type="submit" class="btn btn-primary">Запази</button>
        </div>
    </form>
</div>
@endsection

@push('scripts')
<script>
    $('document').ready(function() {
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