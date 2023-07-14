@extends('layouts.admin')

@section('title', 'Продуктов слайдър')
@section('header_title', 'Продуктов слайдър')

@section('content')
    <div class="card shadow-sm">
        <div class="card-header">
            <h3 class="card-title align-items-start flex-column">
                <span class="card-label fw-bolder fs-3 mb-1">Създай нова страница</span>
            </h3>
        </div>
        <form method="POST" action="{{ route('admin.product-sliders.store') }}" enctype="multipart/form-data">
            @csrf

            <div class="card-body">
                <div class="form-group mb-2">
                    <label for="name" class="form-label">Име</label>
                    <input type="text" id="name" class="form-control" name="name" value="{{ old('name') }}" />
                    @error('name') <span class="form-text text-danger">{{ $message }}</span> @enderror
                </div>
                <div class="form-group mb-2">
                    <label for="link" class="form-label">Линк</label>
                    <input type="text" id="link" class="form-control" name="link" value="{{ old('link') }}" />
                    @error('link') <span class="form-text text-danger">{{ $message }}</span> @enderror
                </div>
                <div class="form-group mb-2">
                    <label for="target" class="form-label">Отваряне</label>
                    <select name="target" id="target" class="form-control">
                        <option value="_self" {{ old('target') == '_self' ? 'selected' : '' }}>В същия прозорец</option>
                        <option value="_blank" {{ old('target') == '_blank' ? 'selected' : '' }}>В нов прозорец</option>
                    </select>
                    @error('target') <span class="form-text text-danger">{{ $message }}</span> @enderror
                </div>
                <div class="form-group mb-2">
                    <label for="text" class="col-form-label">Текст</label>
                    <textarea name="text" id="text" class="form-control">{{ old('text') }}</textarea>
                    @error('text') <span class="form-text text-danger">{{ $message }}</span> @enderror
                </div>
                <div class="form-group mb-2">
                    <label for="position" class="form-label">Позиция</label>
                    <input type="number" id="position" class="form-control" name="position" value="{{ old('position') }}" />
                    @error('position') <span class="form-text text-danger">{{ $message }}</span> @enderror
                </div>
                <div class="form-group mb-2">
                    <label for="image" class="col-form-label">Снимка<br></label>
                    <input type="file" name="image" id="image" class="form-control">
                    @error('image') <span class="form-text text-danger">{{ $message }}</span> @enderror
                </div>
                <div class="form-group mb-2">
                    <label for="image_alt_text" class="col-form-label">Снимка - Alt текст</label>
                    <textarea name="image_alt_text" id="image_alt_text" class="form-control">{{ old('image_alt_text') }}</textarea>
                    @error('image_alt_text') <span class="form-text text-danger">{{ $message }}</span> @enderror
                </div>
                <div class="form-group mb-2">
                    <label for="image-mobile" class="col-form-label">Снимка (мобилна)<br></label>
                    <input type="file" name="image_mobile" id="image-mobile" class="form-control">
                    @error('image_mobile') <span class="form-text text-danger">{{ $message }}</span> @enderror
                </div>
                <div class="form-group mb-2">
                    <label for="mobile_image_alt_text" class="col-form-label">Снимка (мобилна) - Alt текст</label>
                    <textarea name="mobile_image_alt_text" id="mobile_image_alt_text" class="form-control">{{ old('mobile_image_alt_text') }}</textarea>
                    @error('mobile_image_alt_text') <span class="form-text text-danger">{{ $message }}</span> @enderror
                </div>
                <div class="form-check form-switch form-check-custom form-check-solid">
                    <input class="form-check-input" name="active" type="checkbox" value="1" id="active" checked />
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
