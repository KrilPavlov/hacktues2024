@extends('layouts.admin')

@section('title', 'Създай клиент')
@section('header_title', 'Създай клиент')

@section('content')
<div class="card shadow-sm">
    <div class="card-header">
        <h3 class="card-title align-items-start flex-column">
            <span class="card-label fw-bolder fs-3 mb-1">Създай клиент</span>
        </h3>
    </div>
    <form method="POST" action="{{ route('admin.customers.store') }}">
        @csrf
        @method('POST')
        <div class="card-body">
            <div class="row">
                <div class="col-md-6">
                    <div class="form-group mb-2">
                        <label for="name" class="col-form-label">Име &ast;</label>
                        <input type="text" name="name" value="{{ old('name')}}" id="name" class="form-control">
                        @error('name') <span class="form-text text-danger">{{ $message }}</span> @enderror
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="form-group mb-2">
                        <label for="name" class="col-form-label">Фамилия &ast;</label>
                        <input type="text" name="surname" value="{{ old('surname')}}" id="surname" class="form-control">
                        @error('surname') <span class="form-text text-danger">{{ $message }}</span> @enderror
                    </div>

                </div>
            </div>
            <div class="row mb-5">
                <div class="col-md-6">
                    <div class="form-group mb-2">
                        <label for="email" class="col-form-label">Email &ast;</label>
                        <input type="email" name="email" value="{{ old('email')}}" id="email" class="form-control">
                        @error('email') <span class="form-text text-danger">{{ $message }}</span> @enderror
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="form-group mb-2">
                        <label for="email" class="col-form-label">Тел. номер &ast;</label>
                        <input type="texts" name="phone" value="{{ old('phone')}}" id="phone" class="form-control">
                        @error('phone') <span class="form-text text-danger">{{ $message }}</span> @enderror
                    </div>
                </div>


            </div>
            <div class="row mb-5">
                <div class="col-md-6">
                    <div class="form-group mb-2">
                        <label for="password" class="col-form-label">Парола</label>
                        <input type="password" name="password" id="password" class="form-control">
                        @error('password') <span class="form-text text-danger">{{ $message }}</span> @enderror
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="form-group mb-2">
                        <label for="password-confirmation" class="col-form-label">Повтори парола</label>
                        <input type="password" name="password_confirmation" id="password-confirmation" class="form-control">
                        @error('password_confirmation') <span class="form-text text-danger">{{ $message }}</span> @enderror
                    </div>
                </div>
            </div>

            <div class="input-group mb-5">
                <span class="input-group-text" id="basic-addon1">%</span>
                <input type="number" step="1" class="form-control" placeholder="Въведи отстъпка" aria-describedby="basic-addon1" name="percentage" />
            </div>
        </div>
        <div class="card-footer">
            <button type="submit" class="btn btn-primary">Запази</button>
        </div>
    </form>
</div>
@endsection