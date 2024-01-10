@extends('layouts.admin')

@push('styles')
    <link href="{{ asset('assets/plugins/custom/datatables/datatables.bundle.css') }}" rel="stylesheet" type="text/css"/>
@endpush

@section('title', 'Слайдъри')
@section('header_title', 'Слайдъри')

@section('content')
    <div class="card card-flush mb-10">
        <div class="card-header">
            <h3 class="card-title">Настройки за слайдър</h3>
        </div>
        <form action="{{ route('admin.slider-settings.update') }}" method="POST">
            @csrf

            <div class="card-body">
                <div class="row mb-4">
                    <div class="col-md-2">
                        <input type="hidden" name="show_pagination" value="0">
                        <div class="form-check form-switch form-check-custom form-check-solid">
                            <input class="form-check-input" name="show_pagination" type="checkbox" value="1" id="show-pagination" {{ $sliderSettings['show_pagination'] ? 'checked' : '' }} />
                            <label class="form-check-label" for="show-pagination">
                                Pagination
                            </label>
                        </div>
                    </div>
                    <div class="col-md-2">
                        <input type="hidden" name="show_navigation" value="0">
                        <div class="form-check form-switch form-check-custom form-check-solid">
                            <input class="form-check-input" name="show_navigation" type="checkbox" value="1" id="show-navigation" {{ $sliderSettings['show_navigation'] ? 'checked' : '' }} />
                            <label class="form-check-label" for="show-navigation">
                                Navigation
                            </label>
                        </div>
                    </div>
                    <div class="col-md-2">
                        <input type="hidden" name="show_autoplay" value="0">
                        <div class="form-check form-switch form-check-custom form-check-solid">
                            <input class="form-check-input" name="show_autoplay" type="checkbox" value="1" id="show-auto-play" {{ $sliderSettings['show_autoplay'] ? 'checked' : '' }} />
                            <label class="form-check-label" for="show-auto-play">
                                Auto play
                            </label>
                        </div>
                    </div>
                    <div class="col-md-2">
                        <input type="hidden" name="pause_on_hover" value="0">
                        <div class="form-check form-switch form-check-custom form-check-solid">
                            <input class="form-check-input" name="pause_on_hover" type="checkbox" value="1" id="pause-on-hover" {{ $sliderSettings['pause_on_hover'] ? 'checked' : '' }}  />
                            <label class="form-check-label" for="pause-on-hover">
                                Pause on Hover
                            </label>
                        </div>
                    </div>
                    <div class="col-md-2">
                        <input type="hidden" name="new_tab" value="0">
                        <div class="form-check form-switch form-check-custom form-check-solid">
                            <input class="form-check-input" name="new_tab" type="checkbox" value="1" id="new-tab" @if(isset($sliderSettings['new_tab'])) {{ $sliderSettings['new_tab'] ? 'checked' : '' }} @endif />
                            <label class="form-check-label" for="pause-on-hover">
                                New tab
                            </label>
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group mb-2">
                            <label for="autoplay-timeout" class="form-label">Autoplay timeout</label>
                            <input type="number" id="autoplay-timeout" class="form-control" name="autoplay_timeout" value="{{ old('autoplay_timeout') ?? $sliderSettings['autoplay_timeout'] }}" />
                            @error('autoplay_timeout') <span class="form-text text-danger">{{ $message }}</span> @enderror
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group mb-2">
                            <label for="slide-speed" class="form-label">Slide speed</label>
                            <input type="number" id="slide-speed" class="form-control" name="slide_speed" value="{{ old('slide_speed') ?? $sliderSettings['slide_speed'] }}" />
                            @error('slide_speed') <span class="form-text text-danger">{{ $message }}</span> @enderror
                        </div>
                    </div>
                </div>
            </div>
            <div class="card-footer">
                <button type="submit" class="btn btn-primary">Запази</button>
            </div>
        </form>
    </div>

    <div class="card card-flush">
        <div class="card-header mt-6">
            @include('partials.admin.datatables.search')
            @component('components.admin.create-button', ['route' => route('admin.sliders.create'), 'icon' => getSvgIcon('assets/media/icons/duotune/general/gen035.svg', 'svg-icon svg-icon-3')])
                Добави слайдър
            @endcomponent
        </div>
        <!--begin::Card body-->
        <div class="card-body pt-0">
            <!--begin::Table-->
            <table class="table align-middle table-row-dashed fs-6 gy-5 mb-0" id="sliders_datatable" data-load-route="{{ route('data.sliders.datatable') }}">
                <!--begin::Table head-->
                <thead>
                <!--begin::Table row-->
                <tr class="text-start text-gray-400 fw-bolder fs-7 text-uppercase gs-0">
                    <th>Име</th>
                    <th>Позиция</th>
                    <th>Действия</th>
                </tr>
                <!--end::Table row-->
                </thead>
                <!--end::Table head-->
                <!--begin::Table body-->
                <tbody class="fw-bold text-gray-600">

                </tbody>
                <!--end::Table body-->
            </table>
            <!--end::Table-->
        </div>
        <!--end::Card body-->
    </div>
@endsection

@push('scripts')
    <script src="{{ asset('assets/plugins/custom/datatables/datatables.bundle.js') }}"></script>
    <script src="{{ asset('assets/js/weband/datatables/sliders-datatable.js') }}"></script>
@endpush
