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
            <form action="{{ route('b2b.register') }}" method="POST" class="form-floating" id="b2bRegisterForm">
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
                @include('partials.input', [
                    'name' => 'city',
                    'type' => 'text',
                    'placeholder' => 'Населено място',
                    'id' => 'city',
                    'required' => true,
                ])
                <button type="button" id="submitBtn" class="btn btn-primary w-100 text-center">Заяви</button>
            </form>
        </section>
    </div>
@endsection

@push('scripts')
    <script src="https://www.google.com/recaptcha/api.js?render={{ config('recaptcha.site_key') }}"></script>
    <script>
        document.getElementById('submitBtn').addEventListener('click', function(e) {
            e.preventDefault();

            // Check if all required fields are filled
            const form = document.getElementById('b2bRegisterForm');
            const requiredInputs = form.querySelectorAll('[required]');
            let isValid = true;

            requiredInputs.forEach(input => {
                if (!input.value) {
                    isValid = false;
                    input.classList.add('error');
                } else {
                    input.classList.remove('error');
                }
            });

            if (isValid) {
                if (typeof grecaptcha !== 'undefined' && grecaptcha) {
                    grecaptcha.ready(function() {
                        grecaptcha.execute('{{ config('recaptcha.site_key') }}', {action: 'submit'}).then(function(token) {
                            const input = document.createElement('input');
                            input.type = 'hidden';
                            input.name = 'recaptcha';
                            input.value = token;
                            form.appendChild(input);
                            form.submit();
                        });
                    });
                } else {
                    form.submit();
                }
            }
        });
    </script>
@endpush
