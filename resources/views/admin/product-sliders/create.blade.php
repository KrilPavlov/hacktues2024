@extends('layouts.admin')

@section('title', 'Продуктов слайдър')
@section('header_title', 'Продуктов слайдър')

@section('content')
    <div class="card shadow-sm">
        <div class="card-header">
            <h3 class="card-title align-items-start flex-column">
                <span class="card-label fw-bolder fs-3 mb-1">Създай нова слайдър</span>
            </h3>
        </div>
        <form method="POST" action="{{ route('admin.product-sliders.store') }}" enctype="multipart/form-data">
            @csrf

            <div class="card-body">
                <div class="form-group mb-2">
                    <label for="title" class="form-label">Име</label>
                    <input type="text" id="title" class="form-control" name="title" value="{{ old('title') }}" />
                    @error('title') <span class="form-text text-danger">{{ $message }}</span> @enderror
                </div>
                <div class="form-group mb-2">
                    <label for="products-count" class="form-label">Брой продукти</label>
                    <input type="text" id="products-count" class="form-control" name="products_count" value="{{ old('products_count') }}" />
                    @error('products_count') <span class="form-text text-danger">{{ $message }}</span> @enderror
                </div>
                <div class="form-group mb-2">
                    <label for="order" class="form-label">Позиция</label>
                    <input type="number" id="order" class="form-control" name="order" value="{{ old('order') }}" />
                    @error('order') <span class="form-text text-danger">{{ $message }}</span> @enderror
                </div>
                <div class="form-group mb-4">
                    <label for="type" class="form-label">Тип</label>
                    <select name="type" id="type" class="form-control">
                        <option value="custom">Избрани продукти</option>
                        <option value="category">Категория</option>
                        <option value="brand">Бранд</option>
                        <option value="promo">Намалени продукти</option>
                    </select>
                    @error('type') <span class="form-text text-danger">{{ $message }}</span> @enderror
                </div>
                <div id="custom-wrapper" style="display: none;">
                    @component('components.admin.forms.multiple-select-ajax', ['label' => 'Продукти', 'id' => 'products', 'name' => 'products[]', 'placeholder' => 'Избери продукти...', 'selectedCollection' => [], 'url' => route('data.products.select-data'), 'optionLabel' => 'name'])
                    @endcomponent
                </div>
                <div id="category-wrapper" style="display: none;">
                    @component('components.admin.forms.category-select', ['label' => 'Категория', 'id' => 'category', 'name' => 'category', 'collection' => $categories, 'placeholder' => 'Избери категория...', 'selectedCollection' => []])
                    @endcomponent
                </div>
                <div id="brand-wrapper" style="display: none;">
                    @component('components.admin.forms.select', ['label' => 'Бранд', 'id' => 'brand', 'name' => 'brand', 'collection' => $brands, 'placeholder' => 'Избери бранд...', 'selectedCollection' => [], 'optionLabel' => 'name'])
                    @endcomponent
                </div>
                <div class="form-check form-switch form-check-custom form-check-solid mb-4">
                    <input class="form-check-input" name="show_price" type="checkbox" value="1" id="show-price" checked />
                    <label class="form-check-label" for="show-price">
                        Покажи цена
                    </label>
                </div>
                <div class="form-check form-switch form-check-custom form-check-solid mb-4">
                    <input class="form-check-input" name="show_view_btn" type="checkbox" value="1" id="show-view-btn" checked />
                    <label class="form-check-label" for="show-view-btn">
                        Покажи бутон за преглед
                    </label>
                </div>
                <div class="form-check form-switch form-check-custom form-check-solid mb-4">
                    <input class="form-check-input" name="show_quantity" type="checkbox" value="1" id="show-quantity" checked />
                    <label class="form-check-label" for="show-quantity">
                        Покажи количество
                    </label>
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

@push('scripts')
    <script src="{{ asset('assets/js/weband/product-select.js') }}"></script>
    <script src="{{ asset('assets/js/weband/product-slider.js') }}"></script>
@endpush
