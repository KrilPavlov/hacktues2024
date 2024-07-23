@extends('layouts.admin')

@section('title', 'Сортиране на продукти')
@section('header_title', 'Сортиране на продукти')

@section('content')
<div id="products_sorting">
    <!--begin::Accordion-->
    <div class="accordion" id="kt_accordion_main">
        @foreach($categories as $category)
            <div class="accordion-item">
                <h2 class="accordion-header" id="kt_accordion_main_header_{{ $loop->index }}">
                    <button class="accordion-button fs-4 fw-bold {{ $loop->index > 0 ? 'collapsed' : '' }}" type="button" data-bs-toggle="collapse" data-bs-target="#kt_accordion_main_body_{{ $loop->index }}" aria-expanded="true" aria-controls="kt_accordion_main_body_{{ $loop->index }}">
                        {{ $category->name }}
                    </button>
                </h2>
                <div id="kt_accordion_main_body_{{ $loop->index }}" class="accordion-collapse collapse {{ $loop->index == 0 ? 'show' : '' }}" aria-labelledby="kt_accordion_main_header_{{ $loop->index }}" data-bs-parent="#kt_accordion_main">
                    <div class="accordion-body">
                        <product-category :type="{{ $category->id }}"></product-category>
                    </div>
                </div>
            </div>
        @endforeach
</div>
@endsection

@push('scripts')
<script src="{{ mix('js/app.js') }}"></script>
@endpush
