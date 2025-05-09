@extends('layouts.paolo')
@section('content')
    <section>
        <hgroup class="text-center">
            <h1>Вход за Търговци</h1>
            <p class="text--info w-75 mx-auto">Имате регистриран акаунт в нашия сайт, моля влезте в него.</p>
        </hgroup>
        <form action="{{ route('b2b.login') }}" method="POST" class="form needs-validation" novalidate>
            @csrf
            @include('partials.input', [
                'name' => 'email',
                'type' => 'email',
                'placeholder' => 'E-mail',
                'id' => 'email',
                'required' => true,
            ])
            @include('partials.input', [
                'name' => 'password',
                'type' => 'password',
                'placeholder' => 'Парола',
                'id' => 'password',
                'required' => true,
            ])

            <a href="{{route('password')}}" class="link forgotten-password-link">Забравена парола?</a>
            <button type="submit" class="btn btn-primary w-100 text-center">Вход</button>
        </form>
    </section>
    <hr>
    <section class="text-center">
        <h2>ЗАЯВКА ЗА РЕГИСТРАЦИЯ В B2B</h2>
        <p class="text--info">
            Създавайки акаунт в нашия сайт, Вие ще можете да поръчвате по-бързо запазвайки Вашите лични данни и данните Ви
            за доставка за поръчаните продукти, данни за фактуриране, харесани от Вас продукти, а същот така ще можете да
            проследявате поръчките си и тяхното състояние.
        </p>
        <a href="{{route('b2b.register')}}" class="btn btn-primary w-100 text-center">Заяви</a>
    </section>
@endsection
