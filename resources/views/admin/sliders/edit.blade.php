@extends('layouts.admin')

@section('title', 'Слайдъри')
@section('header_title', 'Слайдъри')

@section('content')
    <div class="card shadow-sm">
        <div class="card-header">
            <h3 class="card-title align-items-start flex-column">
                <span class="card-label fw-bolder fs-3 mb-1">Редактирай слайдър</span>
            </h3>
        </div>
        <form method="POST" action="{{ route('admin.sliders.update', $slider->id) }}" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <div class="card-body">
                <div class="form-group mb-2">
                    <label for="name" class="form-label">Име</label>
                    <input type="text" id="name" class="form-control" name="name" value="{{ old('name') ?? $slider->name }}" />
                    @error('name') <span class="form-text text-danger">{{ $message }}</span> @enderror
                </div>
                <div class="form-group mb-2">
                    <label for="url" class="form-label">Линк</label>
                    <input type="text" id="url" class="form-control" name="url" value="{{ old('url') ?? $slider->url }}" />
                    @error('url') <span class="form-text text-danger">{{ $message }}</span> @enderror
                </div>
                <div class="form-group mb-2">
                    <label for="text" class="form-label">Текст</label>
                    <input type="text" id="text" class="form-control" name="text" value="{{ old('text') ?? $slider->text }}" />
                    @error('text') <span class="form-text text-danger">{{ $message }}</span> @enderror
                </div>
                <div class="form-group mb-2">
                    <label for="button-text" class="form-label">Текст за бутона</label>
                    <input type="text" id="button-text" class="form-control" name="button_text" value="{{ old('button_text') ?? $slider->button_text }}" />
                    @error('button_text') <span class="form-text text-danger">{{ $message }}</span> @enderror
                </div>
                <div class="form-group mb-2">
                    <label for="position" class="form-label">Позиция</label>
                    <input type="number" id="position" class="form-control" name="position" value="{{ old('position') ?? $slider->position }}" />
                    @error('position') <span class="form-text text-danger">{{ $message }}</span> @enderror
                </div>
                <div class="form-group mb-2">
                    <label for="image" class="col-form-label">Снимка<br></label>
                    <input type="file" name="image" id="image" class="form-control">
                    @error('image') <span class="form-text text-danger">{{ $message }}</span> @enderror
                    @if($slider->image)
                        <div class="col-md-4">
                            <img src="{{ $slider->getImagePath() }}" alt="{{ $slider->image_alt_text }}" class="img-fluid">
                        </div>
                    @endif
                </div>
                <div class="form-group mb-2">
                    <label for="image-mobile" class="col-form-label">Снимка (мобилна)<br></label>
                    <input type="file" name="image_mobile" id="image-mobile" class="form-control">
                    @error('image_mobile') <span class="form-text text-danger">{{ $message }}</span> @enderror
                    @if($slider->image_mobile)
                        <div class="col-md-4">
                            <img src="{{ $slider->getImageMobilePath() }}" alt="{{ $slider->image_alt_text }}" class="img-fluid">
                        </div>
                    @endif
                </div>
                <div class="form-group mb-2">
                    <label for="image-alt-text" class="col-form-label">Alt текст на снимката</label>
                    <textarea name="image_alt_text" id="image-alt-text" class="form-control">{{ old('image_alt_text') ?? $slider->image_alt_text }}</textarea>
                    @error('image_alt_text') <span class="form-text text-danger">{{ $message }}</span> @enderror
                </div>
                <div class="form-check form-switch form-check-custom form-check-solid">
                    <input class="form-check-input" name="published" type="checkbox" value="1" id="published" {{ $slider->published ? 'checked' : '' }} />
                    <label class="form-check-label" for="published">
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
