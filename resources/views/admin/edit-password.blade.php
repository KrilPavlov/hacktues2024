@extends('layouts.admin')

@section('title', 'Смяна на парола')
@section('header_title', 'Смяна на парола')

@section('content')
    <div class="row justify-content-center">
        <div class="col-md-4">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">Смяна на парола</h3>
                </div>
                <div class="card-body">
                @if ($errors->any())
                    <!--begin::Alert-->
                        <div class="alert alert-danger d-flex align-items-center p-5 mb-10">
                            <!--begin::Icon-->
                            <span class="svg-icon svg-icon-2hx svg-icon-danger me-3">
                            <!--begin::Svg Icon | path: assets/media/icons/duotune/abstract/abs012.svg-->
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none">
                                <path opacity="0.3" d="M6.7 19.4L5.3 18C4.9 17.6 4.9 17 5.3 16.6L16.6 5.3C17 4.9 17.6 4.9 18 5.3L19.4 6.7C19.8 7.1 19.8 7.7 19.4 8.1L8.1 19.4C7.8 19.8 7.1 19.8 6.7 19.4Z" fill="black"/>
                                <path d="M19.5 18L18.1 19.4C17.7 19.8 17.1 19.8 16.7 19.4L5.40001 8.1C5.00001 7.7 5.00001 7.1 5.40001 6.7L6.80001 5.3C7.20001 4.9 7.80001 4.9 8.20001 5.3L19.5 16.6C19.9 16.9 19.9 17.6 19.5 18Z" fill="black"/>
                            </svg>
                                <!--end::Svg Icon-->
                        </span>
                            <!--end::Icon-->

                            <!--begin::Wrapper-->
                            <div class="d-flex flex-column">
                                <!--begin::Title-->
                                <h4 class="mb-1 text-dark">Възникнаха грешки</h4>
                                <!--end::Title-->
                                <!--begin::Content-->
                                <ul>
                                    @foreach ($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                                <!--end::Content-->
                            </div>
                            <!--end::Wrapper-->
                        </div>
                        <!--end::Alert-->
                    @endif

                    <form action="{{ route('admin.change_password') }}" method="POST">
                        @csrf
                        @method('PUT')

                        <div class="form-group mb-5">
                            <label for="password" class="form-label">
                                Текуща парола &ast;
                            </label>
                            <input type="password" id="password" class="form-control" name="current_password" />
                        </div>
                        <div class="form-group mb-5">
                            <label for="new-password" class="form-label">
                                Нова парола &ast;
                            </label>
                            <input type="password" id="new-password" class="form-control" name="new_password" />
                        </div>
                        <div class="form-group mb-5">
                            <label for="new-password-c" class="form-label">
                                Потвърди нова парола &ast;
                            </label>
                            <input type="password" id="new-password-c" class="form-control" name="new_password_confirmation" />
                        </div>

                        <div class=" d-flex justify-content-end">
                            <button type="submit" class="btn btn-primary">Запази</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
