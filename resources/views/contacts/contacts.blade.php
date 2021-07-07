@extends('layouts.master')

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
        "Telephone": "(+359) {{ str_replace(array('+359 ','0700','0895'), array('','700','895'), $phone) }}",
        "email": "{{ $email }}"
    }
</script>

<main>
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
                    @if(isOpen())
                        <p>В момента сме на линия и може да се свървите с нас за въпроси и помощ:</p>
                        <a href="javascript:FB.CustomerChat.showDialog();" class="button">Чат с оператор</a>
                    @else
                        <p>За съжаление не сме на линия.<br>Работното време на отдел поддръжка е всеки делничен ден от 08:30 ч. до 17:00 ч.</p>
                    @endif
                </aside>
				<aside>
					<div class="h3">Телефони<big class="icon2"></big></div>
					<p>
                        @if(!empty($phones['call']))
                            Продажби: <strong>{{ $phones['call'] }}</strong><br>
                        @endif
                        @if(!empty($phones['gsm']))
                            Поддръжка: <strong>{{ $phones['gsm'] }}</strong><br>
                        @endif
                        @if(!empty($phones['stationary']))
                            Стационарен: <strong>{{ $phones['stationary'] }}</strong><br>
                        @endif
                        @if(!empty($phones['fax']))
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
                        @if(!empty($emails['sales']['mail']))
                            Основен: <a href="mailto:{{ $emails['sales']['mail'] }}">{{ $emails['sales']['mail'] }}</a><br>
                        @endif
                        @if(!empty($emails['support']['mail']))
                            Поддръжка: <a href="mailto:{{ $emails['support']['mail'] }}">{{ $emails['support']['mail'] }}</a><br>
                        @endif
                        @if(!empty($emails['deliveries']['mail']))
                            Доставки: <a href="mailto:{{ $emails['deliveries']['mail'] }}">{{ $emails['deliveries']['mail'] }}</a><br>
                        @endif
                        @if(!empty($emails['send']['mail']))
                            Продажби: <a href="mailto:{{ $emails['send']['mail'] }}">{{ $emails['send']['mail'] }}</a><br>
                        @endif
				</aside>
				<div class="clear"></div>
			</div>
            <div class="social">
                <div class="info"><div class="title">Бъди част от нашата социална мрежа</div><p>чети, гледай, споделяй, харесвай, препоръчвай, последвай</p></div>
                <div class="links">
                    {{-- TODO replace with settings vars --}}
                    <a href="//www.facebook.com/MaxAuto24/" target="_blank" class="facebook">Facebook</a>
                    <a href="//twitter.com/MaxAuto24" target="_blank" class="twitter">Twitter</a>
                    <a href="//www.instagram.com/maxauto24com/" target="_blank" class="instagram">Instagram</a>
                </div>
                <div class="cleall"></div>
            </div>
			<div class="contacts">
				<div class="h3">Форма за контакт<big class="icon5"></big></div>При въпроси във връзка с вашите поръчки, информация относно продукти, плащанията или замяната и връщането на стока, моля, не се колебайте да се свържете с нас:<br><br>
				<form action="https://maxauto24.com/kontakti/" id="contactform" class="cform" method="POST" enctype="application/x-www-form-urlencoded">
					<aside>
						<strong>Тема на запитването: </strong>
						<div class="slct">
							<select id="theme" name="theme">
								<option value="">Относно тема</option>
								<option value="1">Продукти</option>
								<option value="2">Поръчки</option>
								<option value="3">Профил</option>
								<option value="4">Рекламации</option>
								<option value="5">Проблеми</option>
							</select>
						</div>
						<div class="slct hide">
                            <select id="subject" name="subject">
                                <option value="0">Детайли относно темата</option>
                                <option value="1">Запитване за продукт</option>
                                <option value="2">Промоционални продукти</option>
                                <option value="3">Нови продукти</option>
                                <option value="4">Поръчване на продукт</option>
                                <option value="other">Друго</option>
                                <option value="0">Детайли относно темата</option>
                                <option value="1">Запитване за поръчка</option>
                                <option value="2">Запитване за доставка</option>
                                <option value="3">Проблем с поръчка</option>
                                <option value="4">Проблем с доставка</option>
                                <option value="other">Друго</option>
                                <option value="0">Детайли относно темата</option>
                                <option value="1">С продуктите</option>
                                <option value="2">С поръчка</option>
                                <option value="3">С профила</option>
                                <option value="4">Със сайта</option>
                                <option value="other">Друго</option>
                                <option value="0">Детайли относно темата</option>
                                <option value="1">Проблеми с профила</option>
                                <option value="2">Закриване на профил</option>
                                <option value="3">Откраднат профил</option>
                                <option value="4">Помощ за профила</option>
                                <option value="other">Друго</option>
                                <option value="0">Детайли относно темата</option>
                                <option value="1">Запитване за поръчка</option>
                                <option value="2">Запитване за доставка</option>
                                <option value="3">Проблем с поръчка</option>
                                <option value="4">Проблем с доставка</option>
                                <option value="other">Друго</option>
                                <option value="0">Детайли относно темата</option>
                                <option value="1">Запитване за продукт</option>
                                <option value="2">Промоционални продукти</option>
                                <option value="3">Нови продукти</option>
                                <option value="4">Поръчване на продукт</option>
                                <option value="other">Друго</option>
                                <option value="0">Детайли относно темата</option>
                                <option value="1">Запитване за поръчка</option>
                                <option value="2">Запитване за доставка</option>
                                <option value="3">Проблем с поръчка</option>
                                <option value="4">Проблем с доставка</option>
                                <option value="other">Друго</option>
                                <option value="0">Детайли относно темата</option>
                                <option value="1">С продуктите</option>
                                <option value="2">С поръчка</option>
                                <option value="3">С профила</option>
                                <option value="4">Със сайта</option>
                                <option value="other">Друго</option>
                                <option value="0">Детайли относно темата</option>
                                <option value="1">Запитване за продукт</option>
                                <option value="2">Промоционални продукти</option>
                                <option value="3">Нови продукти</option>
                                <option value="4">Поръчване на продукт</option>
                                <option value="other">Друго</option>
                            </select>
                        </div>
						<input type="text" id="other" name="other" placeholder="Посочете тема на запитването" class="hide">
					</aside>
					<aside>
						<strong>Вашите данни: </strong>
						<input type="text" id="name" name="name" placeholder="Име и Фамилия">
						<input type="text" id="company" name="company" placeholder="Наименование на фирмата">
						<input type="text" id="phone" name="phone" placeholder="Телефон за връзка">
						<input type="text" id="email" name="email" placeholder="E-mail адрес">
					</aside>
					<aside>
						<strong>Адрес: </strong>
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
						<input type="text" id="city" name="city" placeholder="Населено място">
						<input type="text" id="zip" name="zip" placeholder="Пощенски код">
						<input type="text" id="address" name="address" placeholder="Адрес">
					</aside>
					<aside>
                        <strong>Запитване: </strong>
                        <textarea id="text" name="text" placeholder="Вашето съобщение"></textarea>
                    </aside>
					<div class="clear"></div><hr>
					<strong>Общи условия: </strong><br>
					<div class="checkbox">
                        <input type="checkbox" id="accept" name="check">
                        <label id="checkbox" for="accept"></label>
                    </div>
					<label class="txt" for="accept">Приемам общите условия и разрешавам обработката на личните ми данни, съдържащи се в тази форма само за вътрешно ползване.<br>Съгласявам се със законовите норми съгласно ЗЗП и GDPR.</label>
                    <div class="clear"></div>
                    <hr>
					<strong id="scode">Код за сигурност: </strong>
                    <div class="g-recaptcha" data-sitekey="6Lddt9AUAAAAAA0ZtXJEG2FxmFBa4Flqu9k8nHfV"><div style="width: 304px; height: 78px;"><div><iframe title="reCAPTCHA" src="https://www.google.com/recaptcha/api2/anchor?ar=1&amp;k=6Lddt9AUAAAAAA0ZtXJEG2FxmFBa4Flqu9k8nHfV&amp;co=aHR0cHM6Ly9tYXhhdXRvMjQuY29tOjQ0Mw..&amp;hl=en&amp;v=eKRIyK-9MtX6JxeZcNZIkfUq&amp;size=normal&amp;cb=xjvo9zuhw79f" width="304" height="78" role="presentation" name="a-o32i44ak1ju0" frameborder="0" scrolling="no" sandbox="allow-forms allow-popups allow-same-origin allow-scripts allow-top-navigation allow-modals allow-popups-to-escape-sandbox"></iframe></div><textarea id="g-recaptcha-response" name="g-recaptcha-response" class="g-recaptcha-response" style="width: 250px; height: 40px; border: 1px solid rgb(193, 193, 193); margin: 10px 25px; padding: 0px; resize: none; display: none;"></textarea></div><iframe style="display: none;"></iframe></div><div class="cleall"></div><br><br>
					<a id="csend" class="button">Изпрати запитването</a><small id="result"></small><div class="clear"></div>
				</form>
			</div>
		</span>
	</section>
</main>
@endsection
