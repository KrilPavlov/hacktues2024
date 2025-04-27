@extends('layouts.paolo')
@section('content')
    <div class="sigin b2b">
        <section>
            <hgroup class="text-center">
                <h1>СЪЗДАЙ ПЕРСОНАЛЕН АКАУНТ</h1>
                <p class="text--info">
                    Въведените данни ще бъдат запазени във Вашия акаунт, за да улеснят
                    бъдещите Ви покупки в нашия сайт.
                </p>
            </hgroup>
            <form action="{{ route('b2b.register') }}" method="POST" class="form-floating">
                @csrf
                @include('partials.input', [
                    'name' => 'first_name',
                    'type' => 'text',
                    'placeholder' => 'Име',
                    'id' => 'first-name',
                    'required' => true,
                ])
                @include('partials.input', [
                    'name' => 'last_name',
                    'type' => 'text',
                    'placeholder' => 'Фамилия',
                    'id' => 'last-name',
                    'required' => true,
                ])
                @include('partials.input', [
                    'name' => 'mail',
                    'type' => 'email',
                    'placeholder' => 'E-mail',
                    'id' => 'mail',
                    'required' => true,
                ])
                @include('partials.input', [
                    'name' => 'phone',
                    'type' => 'tel',
                    'placeholder' => 'Телефон',
                    'id' => 'phone',
                    'required' => true,
                ])
                @include('partials.input', [
                    'name' => 'company',
                    'type' => 'text',
                    'placeholder' => 'Фирма',
                    'id' => 'company',
                    'required' => true,
                ])
                @include('partials.input', [
                    'name' => 'vat',
                    'type' => 'text',
                    'placeholder' => 'ЕИК',
                    'id' => 'vat',
                    'required' => true,
                ])
                <button type="submit" class="btn btn-primary w-100 text-center">Заяви</button>
            </form>
        </section>
    </div>
@endsection
