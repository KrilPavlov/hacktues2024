@extends('layouts.admin')

@section('title', 'Редактирай администратор')
@section('header_title', 'Редактирай администратор')

@section('content')
<div class="card shadow-sm">
    <div class="card-header">
        <h3 class="card-title align-items-start flex-column">
            <span class="card-label fw-bolder fs-3 mb-1">Редактирай aдминистратор</span>
        </h3>
    </div>
    <form method="POST" action="{{ route('admin.admins.update', $user) }}">
        @csrf
        @method('PUT')
        <div class="card-body">
            <div class="row">
                <div class="col-md-6">
                    <div class="form-group mb-2">
                        <label for="name" class="col-form-label">Име &ast;</label>
                        <input type="text" name="name" value="{{ old('name') ?? $user->name }}" id="name" class="form-control" required>
                        @error('name') <span class="form-text text-danger">{{ $message }}</span> @enderror
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="form-group mb-2">
                        <label for="name" class="col-form-label">Фамилия &ast;</label>
                        <input type="text" name="surname" value="{{ old('surname') ?? $user->surname }}" id="surname" class="form-control" required>
                        @error('surname') <span class="form-text text-danger">{{ $message }}</span> @enderror
                    </div>

                </div>
            </div>
            <div class="row">
                <div class="col-md-6">
                    <div class="form-group mb-2">
                        <label for="email" class="col-form-label">Email &ast;</label>
                        <input type="email" name="email" value="{{ old('email') ?? $user->email }}" id="email" class="form-control" required>
                        @error('email') <span class="form-text text-danger">{{ $message }}</span> @enderror
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="form-group mb-2">
                        <label for="email" class="col-form-label">Тел. номер &ast;</label>
                        <input type="texts" name="phone" value="{{ old('phone') ?? $user->phone }}" id="phone" class="form-control" required>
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
            <div class="row mb-5">
                <div class="form-check form-check-custom form-check-solid mb-5 col">
                    <input class="form-check-input" type="checkbox" value="{{true}}" name="isAdmin" id="flexCheckDefault" @if($user->hasRole('admin') || $user->admin) checked="checked" @endif/>
                    <label class="form-check-label" for="flexCheckDefault">
                        Админ
                    </label>
                </div>
                <div class="form-check form-check-custom form-check-solid mb-5 col">
                    <input class="form-check-input" type="checkbox" value="shop" name="permissions[]" id="shop_permission" @if($user->hasPermission('shop')) checked="checked" @endif/>
                    <label class="form-check-label" for="shop_permission">
                        Магазин
                    </label>
                </div>
                <div class="form-check form-check-custom form-check-solid mb-5 col">
                    <input class="form-check-input" type="checkbox" value="marketing" name="permissions[]" id="marketing_permission" @if($user->hasPermission('marketing')) checked="checked" @endif/>
                    <label class="form-check-label" for="marketing_permission">
                        Маркетинг
                    </label>
                </div>
                <div class="form-check form-check-custom form-check-solid mb-5 col">
                    <input class="form-check-input" type="checkbox" value="content" name="permissions[]" id="content_permission" @if($user->hasPermission('content')) checked="checked" @endif/>
                    <label class="form-check-label" for="content_permission">
                        Съдържание
                    </label>
                </div>
                <div class="form-check form-check-custom form-check-solid mb-5 col">
                    <input class="form-check-input" type="checkbox" value="user" name="permissions[]" id="user_permission" @if($user->hasPermission('user')) checked="checked" @endif/>
                    <label class="form-check-label" for="user_permission">
                        Потребители
                    </label>
                </div>
            </div>
        </div>
        <div class="card-footer">
            <button type="submit" class="btn btn-primary">Запази</button>
        </div>
    </form>
</div>
@endsection