@extends('layouts.master')
@section('content')

    <!-- Custom CSS  -->
    <link rel="stylesheet" href="{{ asset('css/profile.css') }}">
    <link rel="stylesheet" href="{{ asset('css/headline.css') }}">

    <main class="cookie">
        <section class="headline">
            <div class="breadcrumbs">
            <span class="count">
                <ul>
                    <li><a href="{{ route('home') }}">Начало</a>
                        <p></p>
                    </li>
                    @if(Auth::check() && Auth::user()->isB2b())
                    <li><a href="{{ route('b2b.profile') }}">Профил</a>
                    <p></p>
                    </li>
                    @else
                    <li><a href="{{ route('login') }}">Профил</a>
                    <p></p>
                    </li>
                    @endif
                    <li>Адресен указател</li>
                </ul>
            </span>
            </div>
            <span class="count">
            <h1><strong>Адресен </strong>указател</h1>
        </span>
        </section>
        <section class="page">
        <span class="count">Използвайте адресния указател, за да съхраните толкова адреси, колкото пожелаете (на Вашия дом, офис, семейна вила и др.). Това означава, че няма да се налага да попълвате адреса за доставка или фактуриране всеки път, когато правите поръчка.<br><br><strong>Може да добавите нов адрес на доставка или фактуриране по всяко време:</strong><br><br>
            @if(isset($type) && isset($address))
                <div id="addresadd" class="form show">
                <form action="{{ route('profile.address.update', ['type' => $type, 'address' => $address]) }}" method="POST" id="add-address-form">
                    @csrf
                    @method('PUT')
                    <input type="hidden" id="operation" value="add">
                    <span id="type">Тип: </span><br>
                    <div class="radio"><input type="radio" id="type1" name="type" value="1" {{ $type == 1 || $type == null ? 'checked' : '' }}><label for="type1"></label></div><label for="type1" class="label">Адрес за фактуриране</label>
                    <div class="radio"><input type="radio" id="type2" name="type" value="2" {{ $type == 2 ? 'checked' : '' }}><label for="type2"></label></div><label for="type2" class="label">Адрес за доставка</label>
                    <div class="clear"></div><br>
                    <input type="text" id="company" name="company" placeholder="Фирма" value="{{ $type == 1 ? $address->company : old('company') }}" {{ $type == 2 ? 'style=display:none;' : '' }}>
                    <input type="text" id="vat" name="vat" placeholder="ЕИК" value="{{ $type == 1 ? $address->vat : old('vat') }}" {{ $type == 2 ? 'style=display:none;' : '' }}>
                    <div class="slct">
                        <select id="country" name="country">
                            <option value="">Област</option>
                            @foreach($countries as $country)
                                <option value="{{ $country->id }}" {{ $address->country == $country->id ? 'selected' : '' }}>{{ $country->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <input type="text" id="state" name="state" placeholder="Област" value="{{ $address->state }}">
                    <input type="text" id="city" name="city" placeholder="Населено място" value="{{ $address->city }}">
                    <input type="text" id="zip" name="zip" placeholder="Пощенски код" value="{{ $address->zip }}">
                    <textarea id="address" name="address" placeholder="Адрес">{{ $address->address }}</textarea>
                </form>
            </div>
            @else
                <div id="addresadd" class="form">
                <form action="{{ route('profile.address.store') }}" method="POST" id="add-address-form">
                    @csrf
                    <input type="hidden" id="operation" value="add">
                    <span id="type">Тип: </span><br>
                    <div class="radio"><input type="radio" id="type1" name="type" value="1" {{ old('type') == 1 || old('type') == null ? 'checked' : '' }}><label for="type1"></label></div><label for="type1" class="label">Адрес за фактуриране</label>
                    <div class="radio"><input type="radio" id="type2" name="type" value="2" {{ old('type') == 2 ? 'checked' : '' }}><label for="type2"></label></div><label for="type2" class="label">Адрес за доставка</label>
                    <div class="clear"></div><br>
                    <input type="text" id="company" name="company" placeholder="Фирма" value="{{ old('company') }}">
                    <input type="text" id="vat" name="vat" placeholder="ЕИК" value="{{ old('vat') }}">
                    <div class="slct">
                        <select id="country" name="country">
                            <option value="">Държава</option>
                            @foreach($countries as $country)
                                <option value="{{ $country->id }}" {{ old('country') == $country->id ? 'selected' : '' }}>{{ $country->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <input type="text" id="state" name="state" placeholder="Област" value="{{ old('state') }}">
                    <input type="text" id="city" name="city" placeholder="Населено място" value="{{ old('city') }}">
                    <input type="text" id="zip" name="zip" placeholder="Пощенски код" value="{{ old('zip') }}">
                    <textarea id="address" name="address" placeholder="Адрес">{{ old('address') }}</textarea>
                </form>
            </div>
            @endif
            <small id="addresresult"></small>
            @if(isset($type) && isset($address))
                <a id="addresend" class="button">Редактирай адреса</a>
            @else
                <a id="addresend" class="button">Добави адрес</a>
            @endif
            <br><br><br>
            <article>
                <div class="h3">Адреси за фактуриране</div>
                @foreach($billings as $billing)
                    <strong>Фирма: </strong>{{ $billing->company }}<br>
                    <strong>ЕИК: </strong>{{ $billing->vat }}<br><br>
                    @if($billing->countryRelation)
                        <strong>Държава: </strong>{{ $billing->countryRelation->name }}<br>
                    @endif
                    @if($billing->stateRelation)
                        <strong>Област: </strong>{{ $billing->stateRelation->name }}<br>
                    @endif
                    <strong>Населено място: </strong>{{ $billing->city }}<br>
                    <strong>Пощенски код: </strong>{{ $billing->zip }}<br>
                    <strong>Адрес: </strong>{{ $billing->address }}<br>
                    <a href="{{ route('profile.address.edit', ['type' => 1, 'address' => $billing->id]) }}" class="button small">редактирай</a>
                    <a rel="1" rev="{{ $billing->id }}" class="remove button small">изтрий</a>
                    <div class="cleall"></div>
                    <hr>
                @endforeach
            </article>
            <article>
                <div class="h3">Адреси за доставка</div>
                @foreach($shippings as $shipping)
                    @if($shipping->countryRelation)
                        <strong>Държава: </strong>{{ $shipping->countryRelation->name }}<br>
                    @endif
                    @if($shipping->stateRelation)
                        <strong>Област: </strong>{{ $shipping->stateRelation->name }}<br>
                    @endif
                    <strong>Населено място: </strong>{{ $shipping->city }}<br>
                    <strong>Пощенски код: </strong>{{ $shipping->zip }}<br>
                    <strong>Адрес: </strong>{{ $shipping->address }}<br>
                    <a href="{{ route('profile.address.edit', ['type' => 2, 'address' => $shipping->id]) }}" class="button small">редактирай</a>
                    <a rel="2" rev="{{ $shipping->id }}" class="remove button small">изтрий</a>
                    <div class="cleall"></div>
                    <hr>
                @endforeach
            </article>
            <div class="cleall"></div>
        </span>
        </section>
    </main>
@endsection
