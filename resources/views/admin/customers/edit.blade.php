@extends('layouts.admin')

@section('title', 'Редактирай клиент')
@section('header_title', 'Редактирай клиент')

@section('content')
<div class="card shadow-sm">
    <div class="card-header">
        <h3 class="card-title align-items-start flex-column">
            <span class="card-label fw-bolder fs-3 mb-1">Редактирай клиент</span>
        </h3>
    </div>
    <form method="POST" action="{{ route('admin.customers.update', $customer) }}">
        @csrf
        @method('PUT')
        <div class="card-body">
            <div class="row">
                <div class="col-md-6">
                    <div class="form-group mb-2">
                        <label for="name" class="col-form-label">Име &ast;</label>
                        <input type="text" name="name" value="{{ old('name') ?? $customer->name }}" id="name" class="form-control" disabled>
                        @error('name') <span class="form-text text-danger">{{ $message }}</span> @enderror
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="form-group mb-2">
                        <label for="name" class="col-form-label">Фамилия &ast;</label>
                        <input type="text" name="surname" value="{{ old('surname') ?? $customer->surname }}" id="surname" class="form-control" disabled>
                        @error('surname') <span class="form-text text-danger">{{ $message }}</span> @enderror
                    </div>

                </div>
            </div>
            <div class="row mb-5">
                <div class="col-md-6">
                    <div class="form-group mb-2">
                        <label for="email" class="col-form-label">Email &ast;</label>
                        <input type="email" name="email" value="{{ old('email') ?? $customer->email }}" id="email" class="form-control" disabled>
                        @error('email') <span class="form-text text-danger">{{ $message }}</span> @enderror
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="form-group mb-2">
                        <label for="email" class="col-form-label">Тел. номер &ast;</label>
                        <input type="texts" name="phone" value="{{ old('phone') ?? $customer->phone }}" id="phone" class="form-control" disabled>
                        @error('phone') <span class="form-text text-danger">{{ $message }}</span> @enderror
                    </div>
                </div>


            </div>
            {{-- <div class="row mb-5">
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
--}}
<div class="input-group mb-5">
    <span class="input-group-text" id="basic-addon1">%</span>
    <input type="number" step="1" class="form-control" placeholder="Въведи отстъпка" aria-describedby="basic-addon1" name="percentage" value="{{$customer->percentage}}"/>
</div>
</div>
<div class="card-footer">
    <button type="submit" class="btn btn-primary">Запази</button>
</div>
</form>
</div>
@endsection