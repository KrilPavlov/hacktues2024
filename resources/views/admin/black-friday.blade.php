@extends('layouts.admin')

@section('title', 'Черен петък')
@section('header_title', 'Черен петък')

@push('scripts')
    <link href="{{ asset('assets/plugins/global/plugins.bundle.css') }}" rel="stylesheet" type="text/css"/>
    <script src="{{ asset('assets/plugins/global/plugins.bundle.js') }}"></script>

    <script>
        $("#start-date").flatpickr();
        $("#end-date").flatpickr();
    </script>

    <link href="{{ asset('assets/plugins/global/plugins.bundle.css') }}" rel="stylesheet" type="text/css"/>
    <script src="{{ asset('assets/plugins/global/plugins.bundle.js') }}"></script>
@endpush

@section('content')
    <div class="card shadow-sm">
        <div class="card-header">
            <h3 class="card-title align-items-start flex-column">
                <span class="card-label fw-bolder fs-3 mb-1">Редактирай банер</span>
            </h3>
        </div>
        <form method="POST" action="{{ route('admin.black-friday.update', $blackFriday->id) }}" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <div class="card-body">
                <div class="row mb-4">
                    <div class="col-md-6">
                        <div class="mb-0">
                            <label for="start-date" class="form-label">Начална дата</label>
                            <input name="start_date" class="form-control form-control-solid" placeholder="Pick a date" id="start-date" value="{{ old('start_date') ?? $blackFriday->start_date->format('Y-m-d') }}"/>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="mb-0">
                            <label for="end-date" class="form-label">Крайна дата</label>
                            <input name="end_date" class="form-control form-control-solid" placeholder="Pick a date" id="end-date" value="{{ old('end_date') ?? $blackFriday->end_date->format('Y-m-d') }}"/>
                        </div>
                    </div>
                </div>
                <div class="form-group mb-2">
                    <label for="title" class="form-label">Заглавие</label>
                    <input type="text" id="title" class="form-control" name="title" value="{{ old('title') ?? $blackFriday->title }}" />
                    @error('title') <span class="form-text text-danger">{{ $message }}</span> @enderror
                </div>
                <div class="form-group mb-2">
                    <label for="limit" class="form-label">Брой продукти</label>
                    <input type="number" id="limit" class="form-control" name="limit" value="{{ old('limit') ?? $blackFriday->limit }}" />
                    @error('limit') <span class="form-text text-danger">{{ $message }}</span> @enderror
                </div>

                <div class="form-group mb-2">
                    <label for="categories" class="form-label">Категории</label>
                    <select id="categories" name="categories[]" data-placeholder="Изберете категории" multiple="multiple" required>
                        <option></option>
                        @foreach($categories as $category)
                            <option value="{{ $category->id }}" {{ in_array($category->id, $blackFridayCategories->pluck('category_id')->toArray()) ? 'selected' : '' }}>{{$category->typeRelation->name}} -> {{ $category->name }}</option>
                        @endforeach
                    </select>
                    @error('limit') <span class="form-text text-danger">{{ $message }}</span> @enderror
                </div>
            </div>
            <div class="card-footer">
                <button type="submit" class="btn btn-primary">Запази</button>
            </div>
        </form>
    </div>

@endsection

@push('scripts')
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jqueryui/1.13.2/jquery-ui.min.js"></script>
    <script
        src="https://cdnjs.cloudflare.com/ajax/libs/selectize.js/0.15.2/js/selectize.min.js"
        integrity="sha512-IOebNkvA/HZjMM7MxL0NYeLYEalloZ8ckak+NDtOViP7oiYzG5vn6WVXyrJDiJPhl4yRdmNAG49iuLmhkUdVsQ=="
        crossorigin="anonymous"
        referrerpolicy="no-referrer"
    ></script>
    <script src="{{ asset('assets/js/weband/black-friday-sort-categories.js') }}"></script>
@endpush
