@extends('layouts.master')

@push('head_scripts')
<script src="https://www.google.com/recaptcha/api.js"></script>
@endpush

@section('content')

<!-- Custom CSS  -->
<link rel="stylesheet" href="{{ asset('css/infoPages.css') }}">
<link rel="stylesheet" href="{{ asset('css/headline.css') }}">

<main class="cookie">
    <section class="headline">
        <div class="breadcrumbs">
            <span class="count">
                <ul>
                    <li><a href="https://maxauto24.com/">Начало</a>
                        <p></p>
                    </li>
                    <li><a href="https://maxauto24.com/polezno/">Полезно</a>
                        <p></p>
                    </li>
                    <li>Право на отказ</li>
                </ul>
            </span>
        </div>
        <span class="count">
            <h1><strong>Замяна </strong>и връщане</h1>
        </span>
    </section>
    <section class="page"><span class="count">
            <p class="MsoNormal"><span lang="EN-US" style="mso-ansi-language:EN-US">Замяната на стоката означава, че Потребителят не се отказва от сключения договор за онлайн продажба, а желае да върне на <strong>www.maxauto24.com</strong> вече доставена му стока поради констатиран от Потребителя недостатък и да получи идентична на върната стока. </span></p>

            <p class="MsoNormal"><span lang="EN-US" style="mso-ansi-language:EN-US">Потребителят е длъжен да посочи причините за исканата замяна.</span><br>
                &nbsp;</p>

            <p class="MsoNormal"><span lang="EN-US" style="mso-ansi-language:EN-US">Условия за упражняване на правото на искане извършването на замяна на закупена от онлайн магазина стока:</span></p>

            <ul>
                <li class="MsoNormal"><span lang="EN-US" style="mso-ansi-language:EN-US">Искането за замяна следва да бъде направено в срок от 14 (четиринадесет) дни, считано от деня на доставката на стоката;</span></li>
                <li class="MsoNormal"><span lang="EN-US" style="mso-ansi-language:EN-US">Потребителят е длъжен да информира </span><strong>www.maxauto24.com</strong><span lang="EN-US" style="mso-ansi-language:EN-US"> за своето намерение да замени получената стока, като заяви своето решение в писмен вид;</span></li>
                <li class="MsoNormal"><span lang="EN-US" style="mso-ansi-language:EN-US">Разноските по връщането на стоката до </span><strong>www.maxauto24.com </strong><span lang="EN-US" style="mso-ansi-language:EN-US">с цел заменянето й с друга идентична стока,&nbsp; <span lang="EN-US" style="mso-ansi-language:EN-US">както и разноските по обратната (повторна) доставка на стоката до посочен от Потребителя в поръчката адрес, са за сметка на Потребителя. </span></span>
                    <ul>
                        <li class="MsoNormal"><span lang="EN-US" style="mso-ansi-language:EN-US"><span lang="EN-US" style="mso-ansi-language:EN-US"><span lang="EN-US" style="mso-ansi-language:EN-US">Потребителят не дължи заплащане на разноските по връщането на стоката до Дружеството с цел заменянето й с друга идентична стока в случаите на констатирани и потвърдени от </span></span></span><strong>www.maxauto24.com</strong><span lang="EN-US" style="mso-ansi-language:EN-US"><span lang="EN-US" style="mso-ansi-language:EN-US"><span lang="EN-US" style="mso-ansi-language:EN-US"> явни недостатъци на стоката.</span></span></span></li>
                    </ul>
                </li>
                <li class="MsoNormal"><span lang="EN-US" style="mso-ansi-language:EN-US">При замяна на стока се прилагат съответно правилата за връщане на стока, описани в общите условия.</span></li>
                <li class="MsoNormal"><span lang="EN-US" style="mso-ansi-language:EN-US">Замяната на стока с идентичен продукт се извършва съгласно условията на обикновена (първоначална) поръчка.</span></li>
            </ul>

            <p class="MsoNormal"><span lang="EN-US" style="mso-ansi-language:EN-US">&nbsp;</span></p>

            <p class="MsoNormal"><span lang="EN-US" style="mso-ansi-language:EN-US">В случай, че: </span></p>

            <p class="MsoNormal"><strong>www.maxauto24.com </strong><span lang="EN-US" style="mso-ansi-language:EN-US">няма в наличност идентичен продукт, с който да бъде заменена върнатата стока, и Потребителят не желае да замени върнатата стока с друга стока,</span></p>

            <p class="MsoNormal"><strong>www.maxauto24.com</strong><span lang="EN-US" style="mso-ansi-language:EN-US"> се задължава да възстанови на Потребителя платената от него стойност на стоката в съответствие с общи условия и се освобождава от всякаква друга отговорност.</span></p>

            <p class="MsoNormal"><br>
                <span lang="EN-US" style="mso-ansi-language:EN-US">Правила, приложими и при връщането, и при замяната на стоки:</span>
            </p>

            <ul>
                <li class="MsoNormal" style="border: medium none; padding: 0cm;"><span lang="EN-US" style="mso-ansi-language:EN-US">Възстановяването на суми, при наличие на основание за такова, се извършва по банков път и по методът наложен платеж, и се извършва в съответствие с разпоредбите, съдържащи се в настоящите Общи условия.</span></li>
                <li class="MsoNormal" style="border: medium none; padding: 0cm;"><span lang="EN-US" style="mso-ansi-language:EN-US">До момента на предаване на връщаната/заменяната стока на </span><strong>www.maxauto24.com </strong><span lang="EN-US" style="mso-ansi-language:EN-US">рискът от погиването или повреждането й се носи от Потребителя.</span></li>
                <li class="MsoNormal" style="border: medium none; padding: 0cm;"><span lang="EN-US" style="mso-ansi-language:EN-US">Върнатата (при упражнено правно на отказ и при искане за замяна) стока се преглежда, чрез отваряне на получената от Потребителя пратка в присъствието на комисия в състав от трима души. </span></li>
                <li class="MsoNormal" style="border: medium none; padding: 0cm;"><span lang="EN-US" style="mso-ansi-language:EN-US">Констатациите на комисията относно състоянието на върната стока са обвързващи за страните.</span></li>
            </ul>

            <div class="MsoNormal" style="border: medium none; padding: 0cm;"><br>
                &nbsp;</div>

            <h2>Връщане</h2>
            <br>
            Връщането на стоката означава, че Потребителят упражнява правото си на отказ от сключения договор за онлайн продажба.<br>
            <br>
            Условия за упражняване на правото на отказ на Потребителя от сключения договор за онлайн продажба:<br>
            <br>
            Отказът следва да бъде направен в срок от 14 (четиринадесет) дни, считано от деня на доставката на стоката.
            <ul>
                <li>Потребителят е длъжен да информира<strong> www.maxauto24.com</strong> за своето намерение да се откаже от договора като върне закупената стока или да я замени;</li>
                <li>Kато заяви своето решение в писмен вид чрез посочения от MaxAuto24.Com електронен адрес за кореспонденция: <a href="mailto:contact@maxauto24.com">contact@maxauto24.com;</a></li>
                <li>В имейла се посочва банковата сметка и титуляра, по която <strong>www.maxauto24.com</strong> следва да възстанови платената сума , ако клиента е заплатил по банка.</li>
            </ul>

            <div style="margin-left: 40px;">Ако клиента е платил по методът НАЛОЖЕН ПЛАТЕЖ, той трябва да върне поръчката обратно към нас на посоченият адрес с НАЛОЖЕН ПЛАТЕЖ.</div>
            <br>
            Стоката следва да се върне на <strong>www.maxauto24.com</strong> в състоянието, в което е била доставена;<br>
            Потребителят отговаря за връщането на стоката в посоченото състояние.<br>
            <br>
            <strong>Адрес за връщане на стоката: </strong>ПАОЛО ЕООД, гр. Димитровград, ул."Хасковско шосе" №9<br>
            <br>
            Върната в горепосочения срок стока се приема, само ако са изпълнени едновременно следните условия:
            <ol>
                <li>Стоката е в оригиналната си опаковка;</li>
                <li>Стоката не е употребявана, зацапана или с нарушен вид;</li>
                <li>Не е с нарушена цялост на опаковката /оригинална опаковка, кутия, кашон, етикет и т.н/;</li>
                <li>Имате основателна причина за това;</li>
                <li>Грешен продукт;</li>
                <li>Връщане или замяна на продукт се заплащат транспортните разходи от клиент;</li>
                <li>Приложена е стоковата разписка, с която стоката е получена.</li>
            </ol>
            <br>
            Разноските по връщането на стоката са за сметка на Потребителя - съгласно чл. 47, ал. 1, т. 9 от Закона за защита на потребителите; изключение:
            <ul>
                <li>&nbsp;Потребителят не заплаща разноските по връщането в случаите на констатирани и потвърдени от <strong>www.maxauto24.com</strong> явни недостатъци на стоката.</li>
            </ul>
            Възстановяване на сумата се извършва в четиринадесет дневен срок от приемане на Стоката на посочения за връщане адрес, по банковата сметка, посочена от Потребителя.<br>
            <br>
            <u><strong>ВНИМАНИЕ: В случей ,че сте заплатили по БАНКОВ ПЪТ или с КРЕДИТНА / ДЕБИТНА КАРТА , въстановяването на сумата става отново по същият начин (получавате сумата обратно по банка или във вашата карта) !</strong></u>
            <div class="cleall"></div>
        </span>
    </section>
    <section class="deliveries">
        <form action="{{route('guaranty.store')}}" method="POST">
            @csrf
            <span class="count">
                @if(Session::has('error'))
                <div class="alert alert-danger">
                    <div class="d-flex flex-column">
                        <h4 class="mb-1 text-dark">{{ Session::get('error') }}</h4>
                    </div>
                </div>
                @elseif(Session::has('success'))
                <div class="alert alert-success">
                    <div class="d-flex flex-column">
                        <h4 class="mb-1 text-dark">{{ Session::get('success') }}</h4>
                    </div>
                </div>
                @endif
                <div class="title"><strong>Online </strong>заявка</div>
                <div class="subtitle">За връщане на закупен продукт</div>
                <article>
                    <strong id="reason">Причина за връщането на продукта:</strong><br>
                    @error('reason') <span class="form-text text-danger">{{ $message }}</span> @enderror
                    <div class="radio"><input type="radio" id="reason1" name="reason" value="1"><label for="reason1"></label></div><label for="reason1" class="txt">Грешен продукт</label><br>
                    <div class="radio"><input type="radio" id="reason2" name="reason" value="2"><label for="reason2"></label></div><label for="reason2" class="txt">Грешка в поръчката</label><br>
                    <div class="radio"><input type="radio" id="reason3" name="reason" value="3"><label for="reason3"></label></div><label for="reason3" class="txt">Друга (моля, дайте детайли)</label><br>
                    <div class="radio"><input type="radio" id="reason4" name="reason" value="4"><label for="reason4"></label></div><label for="reason4" class="txt">Не работи</label><br>
                    <div class="radio"><input type="radio" id="reason5" name="reason" value="5"><label for="reason5"></label></div><label for="reason5" class="txt">С дефект (моля, дайте детайли)</label><br>
                </article>
                <article>
                    <strong>Данни на клиента извършил поръчката: </strong>
                    @error('name') <span class="form-text text-danger">{{ $message }}</span> @enderror
                    <input type="text" id="name" name="name"  value="{{old('name')}}" placeholder="Име и Фамилия">
                    <input type="text" id="company" name="company" value="{{old('company')}}" placeholder="Наименование на фирмата">
                    @error('phone') <span class="form-text text-danger">{{ $message }}</span> @enderror
                    <input type="text" id="phone" name="phone" value="{{old('phone')}}" placeholder="Телефон за връзка">
                    @error('mail') <span class="form-text text-danger">{{ $message }}</span> @enderror
                    <input type="text" id="mail" type="email" name="mail" value="{{old('mail')}}" placeholder="E-mail адрес">
                </article>
                <article>
                    <strong>Информация за поръчката и продукта: </strong>
                    @error('date') <span class="form-text text-danger">{{ $message }}</span> @enderror
                    <input type="text" id="date" name="date" value="{{old('date')}}" placeholder="Дата на поръчката">
                    @error('number') <span class="form-text text-danger">{{ $message }}</span> @enderror
                    <input type="text" id="number" name="number" value="{{old('number')}}" placeholder="Поръчка номер">
                    @error('item') <span class="form-text text-danger">{{ $message }}</span> @enderror
                    <input type="text" id="item" name="item" value="{{old('item')}}" placeholder="Име на продукта">
                    @error('codenumber') <span class="form-text text-danger">{{ $message }}</span> @enderror
                    <input type="text" id="codenumber" name="codenumber" value="{{old('codenumber')}}" placeholder="Код на продукта">
                </article>
                @error('reason_text') <span class="form-text text-danger">{{ $message }}</span> @enderror
                <article><strong>Опишете причината за връщането: </strong><textarea id="text" placeholder="Описание на проблема" name="reason_text">{{old('reason_text')}}</textarea></article>
                <div class="clear"></div>
                <hr>
                <strong>Общи условия: </strong>
                <div class="checkbox"><input type="checkbox" id="accept" name="check"><label id="checkbox" for="accept"></label></div>
                <p>Приемам общите условия и разрешавам обработката на личните ми данни, съдържащи се в тази форма само за вътрешно ползване.<br>Съгласявам се със законовите норми съгласно ЗЗП и GDPR.</p>
                <div class="clear"></div>
                <hr>
                <strong id="captcha">Код за сигурност: </strong>
                <div class="g-recaptcha mt-3" data-sitekey="{{ config('website.captcha_key') }}"></div><br><br><br><br>
                <button type="submit" class="button">Изпрати</button>
            </span>
        </form>
    </section>
</main>
@endsection