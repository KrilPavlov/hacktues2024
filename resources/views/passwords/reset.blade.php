@extends('layouts.master')

@push('head_scripts')
    <script src="https://www.google.com/recaptcha/api.js"></script>
@endpush

@section('content')

    <!-- Custom css  -->
    <link rel="stylesheet" href="{{ asset('css/headline.css') }}">
    <link rel="stylesheet" href="{{ asset('css/login.css') }}">
    <link rel="stylesheet" href="{{ asset('css/styleb2b.css') }}">

    <main class="cookie">
        <section class="headline">
            <div class="breadcrumbs">
            <span class="count">
                <ul>
                    <li><a href="{{ route('home') }}">Начало</a>
                        <p></p>
                    </li>
                    <li>Смяна на парола</li>
                </ul>
            </span>
            </div>
            <span class="count">
            <h1><strong>Смяна на </strong>парола</h1>
        </span>
        </section>
        <section class="page">
			<span class="count">
				<div class="login">
					<div class="h3">Регистрирани клиенти</div>Имате регистриран акаунт в нашия сайт, моля влезте в него.<br><br>
                    <form action="{{ route('password.reset') }}" method="POST">
                        @csrf
                        <input type="hidden" name="password_reset_token" value="{{ $token }}">
                        <input type="hidden" name="email" value="{{ $email }}">
                        <input type="hidden" name="user_id" value="{{ $user }}">
                        <input type="password" placeholder="Нова парола">
                        <input type="password" placeholder="Потвърдете новата парола">
                        <span id="lresult"></span>
                        <a id="lsend" class="button">Сменете паролата</a>
                    </form>
				</div>
				<div class="clear"></div>
			</span>
        </section>
    </main>
@endsection
