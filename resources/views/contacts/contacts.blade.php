@extends('layouts.master')

@push('head_scripts')
    <script src="https://www.google.com/recaptcha/api.js"></script>
@endpush

@section('content')
    <!-- Custom CSS  -->
    <link rel="stylesheet" href="{{ asset('css/headline.css') }}">
    <link rel="stylesheet" href="{{ asset('css/contacts.css') }}">

    <script type="application/ld+json">
        {
            "@context": "http://schema.org",
            "@type": "Organization",
            "name":"{{ alt('MaxAuto24') }}",
        "url": "{{ route('home') }}",
        "address":
        {
            "@type": "PostalAddress",
            "postalCode": "6400",
            "addressCountry": "{{ alt('България') }}",
            "addressLocality": "{{ alt('Dimitrovgrad') }}",
            "streetAddress": "{{ alt('ул."Хасковско шосе" №9') }}"
        },
        "Telephone": "(+359) 895 536 988",
        "email": "{{ $email }}"
    }
    </script>
    @include('partials.microdata.auto-parts-store')

    <main class="cookie">
        <section class="headline contacts">
            <div class="breadcrumbs">
                <span class="count">
                    <ul>
                        <li><a href="{{ route('home') }}">Начало</a>
                            <p></p>
                        </li>
                        <li>Контакти</li>
                    </ul>
                </span>
            </div>
            <span class="count">
                <h1><strong>За връзка </strong>с MaxAuto24</h1>
            </span>
        </section>
        <section class="page">
            <span class="count">
                <div class="contacts">
                    <aside>
                        <div class="h3">Оnline чат<big class="icon1"></big></div>
                        @if (isOpen())
                            <p>В момента сме на линия и може да се свървите с нас за въпроси и помощ:</p>
                            <a href="javascript:FB.CustomerChat.showDialog();" class="button">Чат с оператор</a>
                        @else
                            <p>За съжаление не сме на линия.<br>Работното време на отдел поддръжка е всеки делничен ден от
                                08:30 ч. до 17:00 ч.</p>
                        @endif
                    </aside>
                    <aside>
                        <div class="h3">Телефони<big class="icon2"></big></div>
                        <p>
                            @if (!empty($phones['call']))
                                Продажби: <strong>{{ $phones['call'] }}</strong><br>
                            @endif
                            @if (!empty($phones['gsm']))
                                Поддръжка: <strong>{{ $phones['gsm'] }}</strong><br>
                            @endif
                            @if (!empty($phones['stationary']))
                                Стационарен: <strong>{{ $phones['stationary'] }}</strong><br>
                            @endif
                            @if (!empty($phones['fax']))
                                Факс: <strong>{{ $phones['fax'] }}</strong><br>
                            @endif
                        </p>
                    </aside>
                    <aside>
                        <div class="h3">Адрес<big class="icon3"></big></div>
                        <p><strong>MaxAuto24</strong><br>ул."Хасковско шосе" №9<br>6400 Димитровград<br>България</p>
                    </aside>
                    <aside>
                        <div class="h3">E-mail<big class="icon4"></big></div>
                        <p>
                            @if (!empty($emails['sales']['mail']))
                                Основен: <a
                                    href="mailto:{{ $emails['sales']['mail'] }}">{{ $emails['sales']['mail'] }}</a><br>
                            @endif
                            @if (!empty($emails['support']['mail']))
                                Поддръжка: <a
                                    href="mailto:{{ $emails['support']['mail'] }}">{{ $emails['support']['mail'] }}</a><br>
                            @endif
                            @if (!empty($emails['deliveries']['mail']))
                                Доставки: <a
                                    href="mailto:{{ $emails['deliveries']['mail'] }}">{{ $emails['deliveries']['mail'] }}</a><br>
                            @endif
                            @if (!empty($emails['send']['mail']))
                                Продажби: <a
                                    href="mailto:{{ $emails['send']['mail'] }}">{{ $emails['send']['mail'] }}</a><br>
                            @endif
                    </aside>
                    <div class="clear"></div>
                </div>
                <div class="social">
                    <div class="info">
                        <div class="title">Бъди част от нашата социална мрежа</div>
                        <p>чети, гледай, споделяй, харесвай, препоръчвай, последвай</p>
                    </div>
                    <div class="links">
                        @if (!empty($social['facebook']))
                            <a href="{{ $social['facebook'] }}" target="_blank" class="facebook">Facebook</a>
                        @endif
                        @if (!empty($social['linkedin']))
                            <a href="{{ $social['linkedin'] }}" target="_blank" class="linkedin">LinkedIn</a>
                        @endif
                        @if (!empty($social['pinterest']))
                            <a href="{{ $social['pinterest'] }}" target="_blank" class="pinterest">Pinterest</a>
                        @endif
                        @if (!empty($social['youtube']))
                            <a href="{{ $social['youtube'] }}" target="_blank" class="youtube">YouTube</a>
                        @endif
                        @if (!empty($social['twitter']))
                            <a href="{{ $social['twitter'] }}" target="_blank" class="twitter">Twitter</a>
                        @endif
                        @if (!empty($social['instagram']))
                            <a href="{{ $social['instagram'] }}" target="_blank" class="instagram">Instagram</a>
                        @endif
                        @if (!empty($social['vimeo']))
                            <a href="{{ $social['vimeo'] }}" target="_blank" class="vimeo">Vimeo</a>
                        @endif
                        @if (!empty($social['flicker']))
                            <a href="{{ $social['flicker'] }}" target="_blank" class="flicker">Flicker</a>
                        @endif
                        @if (!empty($social['vk']))
                            <a href="{{ $social['vk'] }}" target="_blank" class="vk">VK</a>
                        @endif
                    </div>
                    <div class="cleall"></div>
                </div>
                <div class="contacts">
                    <div class="h3">Форма за контакт<big class="icon5"></big></div>При въпроси във връзка с вашите
                    поръчки, информация относно продукти, плащанията или замяната и връщането на стока, моля, не се
                    колебайте да се свържете с нас:<br><br>
                    <form action="{{ route('contacts.store') }}" id="contactform" class="cform" method="POST"
                        enctype="application/x-www-form-urlencoded">
                        @csrf
                        <aside>
                            <strong>Тема на запитването: </strong>
                            <div class="slct">
                                <select id="theme" name="theme"
                                    onclick="this.parentElement.classList.remove('error')">
                                    <option value="">Относно тема</option>
                                    <option value="1">Продукти</option>
                                    <option value="2">Поръчки</option>
                                    <option value="3">Профил</option>
                                    <option value="4">Рекламации</option>
                                    <option value="5">Проблеми</option>
                                </select>
                            </div>
                            <div id="select-options" class="slct hide">
                                <select name="subject" data-trigger-1 class="hide">
                                    <option value="">Детайли относно темата</option>
                                    <option value="1">Запитване за продукт</option>
                                    <option value="2">Промоционални продукти</option>
                                    <option value="3">Нови продукт</option>
                                    <option value="4">Поръчване на продукт</option>
                                    <option value="5"
                                        onclick="other.classList.remove('hide'); other.setAttribute('required', '')">Друго
                                    </option>
                                </select>
                                <select name="subject" data-trigger-2 class="hide">
                                    <option value="">Детайли относно темата</option>
                                    <option value="1">Запитване за поръчка</option>
                                    <option value="2">Запитване за доставка</option>
                                    <option value="3">Проблем с поръчката</option>
                                    <option value="4">Проблем с доставката</option>
                                    <option value="5"
                                        onclick="other.classList.remove('hide'); other.setAttribute('required', '')">Друго
                                    </option>
                                </select>
                                <select name="subject" data-trigger-3 class="hide">
                                    <option value="">Детайли относно темата</option>
                                    <option value="1">Проблем с профила</option>
                                    <option value="2">Закриване на профила</option>
                                    <option value="3">Откраднат профил</option>
                                    <option value="4">Помощ с профила</option>
                                    <option value="5"
                                        onclick="other.classList.remove('hide'); other.setAttribute('required', '')">Друго
                                    </option>
                                </select>
                                <select name="subject" data-trigger-4 class="hide">
                                    <option value="">Детайли относно темата</option>
                                    <option value="1">Повреден продукт</option>
                                    <option value="2">Объркан продукт</option>
                                    <option value="3">Замяна на продукт</option>
                                    <option value="4">Връщане на продукт</option>
                                    <option value="5"
                                        onclick="other.classList.remove('hide'); other.setAttribute('required', '')">Друго
                                    </option>
                                </select>
                                <select name="subject" data-trigger-5 class="hide">
                                    <option value="">Детайли относно темата</option>
                                    <option value="1"> С продуктите</option>
                                    <option value="2">С поръчка</option>
                                    <option value="3">С профила</option>
                                    <option value="4">Със сайта</option>
                                    <option value="5"
                                        onclick="other.classList.remove('hide'); other.setAttribute('required', '')">Друго
                                    </option>
                                </select>

                            </div>
                            <input type="text" id="other" name="other"
                                placeholder="Посочете тема на запитването" class="hide">
                        </aside>
                        <aside>
                            <strong>Вашите данни: </strong>
                            <input type="text" id="name" name="name" placeholder="Име и Фамилия"
                                value="{{ old('name') }}" required>
                            <input type="text" id="company" name="company" placeholder="Наименование на фирмата"
                                value="{{ old('company') }}">
                            <input type="text" id="phone" name="phone" placeholder="Телефон за връзка"
                                value="{{ old('phone') }}" required>
                            <input type="text" id="email" name="email" placeholder="E-mail адрес"
                                value="{{ old('email') }}" pattern="[a-z0-9._%+-]+@[a-z0-9.-]+\.[a-z]{2,4}$" required>
                        </aside>
                        <aside>
                            <strong>Адрес: </strong>
                            <div class="slct">
                                <select id="state" name="state">
                                    <option value="">Област</option>
                                    @foreach ($states as $state)
                                        <option value="{{ $state->id }}">{{ $state->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <input type="text" id="city" name="city" placeholder="Населено място"
                                value="{{ old('city') }}">
                            <input type="text" id="zip" name="zip" placeholder="Пощенски код"
                                value="{{ old('zip') }}">
                            <input type="text" id="address" name="address" placeholder="Адрес"
                                value="{{ old('address') }}">
                        </aside>
                        <aside>
                            <strong>Запитване: </strong>
                            <textarea id="text" name="text" placeholder="Вашето съобщение">{{ old('text') }}</textarea>
                        </aside>
                        <div class="clear"></div>
                        <hr>
                        <strong>Общи условия: </strong><br>
                        <div class="checkbox">
                            <input type="checkbox" id="accept" name="check">
                            <label id="checkbox" for="accept"></label>
                        </div>
                        <label class="txt" for="accept">Приемам общите условия и разрешавам обработката на личните ми
                            данни, съдържащи се в тази форма само за вътрешно ползване.<br>Съгласявам се със законовите
                            норми съгласно ЗЗП и GDPR.</label>
                        <div class="clear"></div>
                        <hr>
                        <strong id="scode">Код за сигурност: </strong>
                        <div class="g-recaptcha" data-sitekey="{{ config('website.captcha_key') }}"></div>
                        <div class="cleall"></div><br>
                        <div class="btn-cont">
                            <a id="csend" class="button">Изпрати запитването</a><span id="result"></span>
                            <div class="clear"></div>
                        </div>
                        @if (Session::has('success'))
                            <span id="result" class="success"><img data-src="{{ asset('images/success.png') }}"
                                    width="18px" height="16px" alt="За връзка с MaxAuto24 - 1"
                                    title="За връзка с MaxAuto24 - 1 - MaxAuto24.com" class="lazy" />Запитването е
                                успешно изпратено!</span>
                        @endif
                    </form>
                </div>
            </span>
        </section>
    </main>
@endsection
@push('scripts')
    <script async defer>
        const theme = document.getElementById('theme');
        const selectOptionsContainer = document.getElementById('select-options');
        const other = document.getElementById('other');

        // LISTEN FOR SELECT DROPDOWN

        theme.addEventListener('change', () => {
            // REMOVE VALUES FROM 'Друго' input
            other.classList.add('hide');
            other.value = '';
            other.removeAttribute('required');
            // hide elements if theme value is none
            if (theme.value == '') {
                selectOptionsContainer.classList.add('hide');
                return
            }
            // Hide all select inputs and show only the selected one
            selectOptionsContainer.querySelectorAll('select').forEach(select => {
                select.value = '';
                if (!select.classList.contains('hide')) {
                    select.classList.add('hide')
                }
            })

            const value = +theme.value;
            const selected = selectOptionsContainer.querySelector(`[data-trigger-${value}]`);

            // CLEAR VALUES OF 'ДРУГО' if select value is changed
            selected.addEventListener('change', () => {
                other.classList.add('hide');
                other.value = '';
                other.removeAttribute('required');
            })
            selectOptionsContainer.classList.remove('hide')
            selected.classList.remove('hide');
        });




        // SEND BUTTON LOGIC
        document.getElementById('csend').addEventListener('click', () => {
            theme.value === '' ? theme.parentElement.classList.add('error') : theme.parentElement.classList.remove(
                'error');
            document.querySelectorAll('input:invalid').forEach(input => {
                input.classList.add('error');
            });

            if (theme.value !== '' && document.querySelectorAll('input:invalid').length === 0) {
                const form = document.getElementById('contactform');
                const formData = new FormData(form);

                // Check for empty values and delete DOM elements.
                for (const [key, value] of formData.entries()) {
                    if (!value.trim()) { // Check for empty or whitespace-only values
                        const element = form.querySelector(`[name="${key}"]`);
                        if (element) {
                            element.parentNode.removeChild(element); // Remove the element from the DOM
                        }
                    }
                }


                form.submit();

            }
        })
    </script>
@endpush
{{-- @push('pre_scripts')
    <script src="https://www.google.com/recaptcha/api.js?render={{ config('recaptcha.site_key') }}"></script>
@endpush --}}
