@extends('layouts.master')
@section('content')

<!-- Custom CSS  -->
<link rel="stylesheet" href="{{ asset('css/profile.css') }}">
<link rel="stylesheet" href="{{ asset('css/headline.css') }}">

<main>
    <section class="headline">
        <div class="breadcrumbs">
            <span class="count">
                <ul>
                    <li><a href="https://maxauto24.com/">Начало</a>
                        <p></p>
                    </li>
                    <li><a href="https://maxauto24.com/profil/">Профил</a>
                        <p></p>
                    </li>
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
            <div id="addresadd" class="form">
                <input type="hidden" id="operation" value="add">
                <span id="type">Тип: </span><br>
                <div class="radio"><input type="radio" id="type1" name="type" value="1" checked=""><label for="type1"></label></div><label for="type1" class="label">Адрес за фактуриране</label>
                <div class="radio"><input type="radio" id="type2" name="type" value="2"><label for="type2"></label></div><label for="type2" class="label">Адрес за доставка</label>
                <div class="clear"></div><br>
                <input type="text" id="company" placeholder="Фирма" value="">
                <input type="text" id="vat" placeholder="ЕИК" value="">
                <div class="slct">
                    <select id="state" name="state">
                        <option value="">Област</option>
                        <option value="1">Благоевград</option>
                        <option value="2">Бургас</option>
                        <option value="3">Варна</option>
                        <option value="4">Велико Търново</option>
                        <option value="5">Видин</option>
                        <option value="6">Враца</option>
                        <option value="7">Габрово</option>
                        <option value="8">Добрич</option>
                        <option value="9">Кърджали</option>
                        <option value="10">Кюстендил</option>
                        <option value="11">Ловеч</option>
                        <option value="12">Монтана</option>
                        <option value="13">Пазарджик</option>
                        <option value="14">Перник</option>
                        <option value="15">Плевен</option>
                        <option value="16">Пловдив</option>
                        <option value="17">Разград</option>
                        <option value="18">Русе</option>
                        <option value="19">Силистра</option>
                        <option value="20">Сливен</option>
                        <option value="21">Смолян</option>
                        <option value="22">Софийска област</option>
                        <option value="23">София</option>
                        <option value="24">Стара Загора</option>
                        <option value="25">Търговище</option>
                        <option value="26">Хасково</option>
                        <option value="27">Шумен</option>
                        <option value="28">Ямбол</option>
                    </select>
                </div>
                <input type="text" id="city" placeholder="Населено място" value="">
                <input type="text" id="zip" placeholder="Пощенски код" value="">
                <textarea id="address" placeholder="Адрес"></textarea>
            </div>
            <small id="addresresult"></small>
            <a id="addresend" class="button">Добави адрес</a><br><br><br>
            <article>
                <div class="h3">Адреси за фактуриране</div><strong>Фирма: </strong>weband<br>
                <strong>ЕИК: </strong>1111111111<br><br><strong>Област: </strong>София<br><strong>Населено място: </strong>София<br>
                <strong>Пощенски код: </strong>1784<br>
                <strong>Адрес: </strong>Йерусалим
                51<br>
                <a href="https://maxauto24.com/profil/adresi/redaktiray/1/683/" class="button small">редактирай</a>
                <a rel="1" rev="683" class="remove button small">изтрий</a>
                <div class="cleall"></div>
                <hr>
            </article>
            <article>
                <div class="h3">Адреси за доставка</div><strong>Област: </strong>София<br><strong>Населено място: </strong>София<br>
                <strong>Пощенски код: </strong>1784<br><br>
                <strong>Адрес: </strong><br>Йерусалим
                51<br><br>
                <a href="https://maxauto24.com/profil/adresi/redaktiray/2/3574/" class="button small">редактирай</a>
                <a rel="2" rev="3574" class="remove button small">изтрий</a>
                <div class="cleall"></div>
                <hr>
            </article>
            <div class="cleall"></div>
        </span>
    </section>
</main>
@endsection