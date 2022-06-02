@extends('layouts.master')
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
                    <li>Полезно</li>
                </ul>
            </span>
        </div>
        <span class="count">
            <h1><strong>Полезна </strong>информация</h1>
        </span>
    </section>
    <section class="page">
        <span class="count">
            <a href="https://maxauto24.com/polezno/plashtaniya/" class="box"><big class="icon1"></big>
                <div class="h4">Методи на плащане</div>
                <p>Предлагаме няколко варианта за плащане, за да се чувствате комфортно при пазаруване.</p><em>разгледай</em>
                <div class="clear"></div>
            </a>
            <a href="https://maxauto24.com/polezno/dostavki/" class="box"><big class="icon2"></big>
                <div class="h4">Доставки и срокове</div>
                <p>Нашите професионалисти ще се погрижат да изпратят поръчката Ви по най-добрия куриер.</p><em>разгледай</em>
                <div class="clear"></div>
            </a>
            <a href="https://maxauto24.com/polezno/garantsii/" class="box"><big class="icon3"></big>
                <div class="h4">Гаранции и качество</div>
                <p>Всички размери на продуктите в нашия сайт са в съответствие с общоприетите размери.</p><em>разгледай</em>
                <div class="clear"></div>
            </a>
            <a href="https://maxauto24.com/polezno/otkaz/" class="box"><big class="icon4"></big>
                <div class="h4">Замяна и връщане</div>
                <p>С използването на нашите Услуги приемате тези условия. Моля, прочетете ги внимателно.</p><em>разгледай</em>
                <div class="clear"></div>
            </a>
            <div class="clear"></div>
            <div class="h3"><strong>Често </strong>задавани въпроси</div>
            <div class="h6">Въпроси от нашите клиенти и техните отговори</div><br><a class="question"><span></span>КАК ДА ПЛАТЯ С ДЕБИТНА ИЛИ КРЕДИТНА КАРТА</a><span class="answer">При заплащане с карта:<br>
                След като сте избрали продуктът които искате да купите , натискате бутона&nbsp; <strong><img alt="" src="https://jeeps.maxauto24.com/Images/Uploads/zakupi.jpg" style="width: 150px; height: 38px;">&nbsp; </strong>, след което трябва да изберете начин на плащане <strong>(с кредитна или дебитна карта)&nbsp;</strong><br>
                <br>
                И след като попълните данните (адрес и имена за доставка) се отваря се платежна страница на обслужващата ни банка (ОББ), където въвеждате данните на вашата карта<br>
                <br>
                Ако сте регистрирани в схемите за автентикация Verified by&nbsp; <img alt="" src="https://jeeps.maxauto24.com/Images/Uploads/samo-visa.jpg" style="width: 62px; height: 40px;">&nbsp; или&nbsp; <img alt="" src="https://jeeps.maxauto24.com/Images/Uploads/samo-master.jpg" style="width: 62px; height: 40px;">&nbsp; SecureCode се отваря автентикационна страница на вашата банка издател, където въвеждате паролата си за автентикация<br>
                При успешна трансакция, на екран се визуализира трансакционна бележка, която разпечатвате или запазвате.<br>
                <br>
                <strong>Условия на плащане с карта за избраната стока</strong><br>
                <br>
                <br>
                1)&nbsp; &nbsp; &nbsp;Видовете приемани карти са:&nbsp; &nbsp;<br>
                <br>
                &nbsp; &nbsp; &nbsp;&nbsp;&nbsp;&nbsp;<img alt="" src="https://jeeps.maxauto24.com/Images/Uploads/23.jpg" style="width: 385px; height: 50px;"><br>
                <br>
                2)&nbsp; &nbsp; &nbsp;Рестрикции по видове приемани карти, минимални и максимални суми за поръчка и плащане.&nbsp;<br>
                <br>
                Моля, обърнете внимание, че вашата V PAY или MasterCard Electronic карта ще се приеме само, ако е регистрирана за участие в схемите за онлайн автентикация Verified by Visa или MasterCard SecureCode.&nbsp;<br>
                Моля проверете също така, дали вашата карта е отворена от вашият издател за трансакции в Интернет.&nbsp;<br>
                Максималната сума за трансакция е 10 000 лева.<br>
                &nbsp;3)&nbsp; &nbsp; Данните, които клиентът трябва да попълни за плащане с карта:<br>
                <br>
                Данни за картата (номер, дата на валидност, 3-цифрен код за сигурност, име на картодържателя)<br>
                Данни за автентикация: За идентифицирането ви като картодържател, платежният сървър за електронна търговия на обслужващата ни банка поддържа схемите за автентикация на международните картови организации - Verified by VISA и MasterCard SecureCode.&nbsp; В случай, че сте регистрирани от вашата банка Издател в тези схеми за сигурност, на екрана ви ще се появи страница където трябва да въведете вашата автентикационна парола.&nbsp;<br>
                4)&nbsp; &nbsp; &nbsp;Условията за успешна транзакция с карта:<br>
                <br>
                Успешна автентикация на клиента, ако картодържателя е регистриран в схемите за автентикация Verified by&nbsp; <img alt="" src="https://jeeps.maxauto24.com/Images/Uploads/samo-visa.jpg" style="width: 62px; height: 40px;">&nbsp; или&nbsp; <img alt="" src="https://jeeps.maxauto24.com/Images/Uploads/samo-master.jpg" style="width: 62px; height: 40px;">&nbsp; SecureCode<br>
                Успешна авторизация на трансакцията<br>
                6)&nbsp; &nbsp; &nbsp;Сумата от Вашата карта се удържа веднага след извършена успешна транзакция<br>
                <br>
                6)&nbsp; &nbsp; &nbsp;Транзакционната валута при плащане с карта е Български лев (ЛВ)&nbsp;&nbsp;<br>
                <br>
                Ако на сайта има и цени в други валути, освен Български лев, те са само за информативни цели и могат да не са съвсем еднакви с начислената по вашата карта сума в същата валута.&nbsp;<br>
                <br>
                <br>
                <strong>След получаване на плащането в нашата система, ние ще започнем обработката на вашата поръчка;<br>
                    Плащането с карта отнема до 3 работни дни за получаване на парите от наша страна, тоест докато не получим плащането, не можем да ви изпратим желания от Вас продукт.</strong></span><a class="question"><span></span>ВЪЗМОЖНО ЛИ Е ДА НАПРАВЯ ПРОМЕНИ ПО ПОРЪЧКАТА СИ ?</a><span class="answer">Промяна може да бъде осъществена преди финализиране на поръчката.<br>
                В случай , че сте завършили поръчката си, а е нужна промяна, може да се свържете с нас на телефон <a href="tel:0895536988">0895 536 988</a> или ни пишете в чат съпорта на сайта.</span><a class="question"><span></span>МОГА ЛИ ДА ПЛАТЯ ОНЛАЙН С КАРТА ?</a><span class="answer">ДА - работим&nbsp; с&nbsp; възможността за сигурно разплащане с карти през системата на <strong>ОББ БАНК</strong>.<br>
                Приемат се всички дебитни и кредитни карти на <em><strong>B</strong></em><strong>ORIKA, MAESTRO, MasterCard и VISA</strong>.</span><a class="question"><span></span>КАК МОГА ДА СЕ СВЪРЖА С ВАС АКО ИМАМ ВЪПРОСИ ?</a><span class="answer">Използвайте посочените телефони&nbsp; и e-mail в страницата за контакти за всякакви въпроси, препоръки, предложения и критики.</span><a class="question"><span></span>ТРЯБВА ЛИ ДА СЪМ РЕГИСТРИРАН В САЙТА ЗА ДА НАПРАВЯ ПОРЪЧКА ?</a><span class="answer">Регистрацията на сайта е безплатна и само по ваше желание.<br>
                Но ако искате да виждате подробна информация за вашите поръчки и да не попълвате всеки път информацията за доставка, ще ви бъде по-удобно да си направите регистрация.</span>
            <div class="cleall"></div>
        </span>
    </section>
</main>
@endsection
