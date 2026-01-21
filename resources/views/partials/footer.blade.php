@if(!isB2b())
<section class="newsletter">
    <span class="count">
        <div class="title">Е-бюлетин</div>
        <p>Запиши своя e-mail адрес за да получаваш известия за нови продукти,<br>горещи оферти и ще получиш отстъпка за бъдещи покупки</p>
        <div class="bnt-cont">
            <input type="text" id="newsletter" placeholder="Вашият e-mail адрес">
            <a id="nsend" class="button">
                <p></p>Изпрати
            </a>
        </div>
        <div class="clear"></div>
        <span id="nresults"></span>
    </span>
</section>
<section class="bottom">
    <span class="count">
        <div class="box">
            <p class="icon1"></p><strong>Бърза доставка</strong>за всички извършени поръчки
        </div>
        <div class="box">
            <p class="icon2"></p><strong>Възможност за връщане</strong>в срок от 14 дни съгласно ЗЗП
        </div>
        <div class="box">
            <p class="icon3"></p><strong>Гарантирано качество</strong>в зависимост от ценовия клас
        </div>
        <div class="box">
            <p class="icon4"></p><strong>Помощен център</strong>отговор на всеки Ваш въпрос
        </div>
        <div class="clear"></div>
    </span>
</section>
<footer itemscope="" itemtype="http://schema.org/WPFooter">
    <span class="count">
        <div id="why" class="small">
            <div class="title">Защо MaxAuto24?</div>Предлагаме широка гама от качествени авточасти и автоаксесоари от световни производители.<br>
            &nbsp;
        </div>
        <div class="menu" itemscope="" itemtype="http://schema.org/SiteNavigationElement">
            <div class="title">Меню</div>
            <a href="{{ route('home') }}" class="{{Route::is('home') ? 'active' : ''}}" itemprop="url"><span itemprop="name">Начало</span></a>
            <a href="{{ route('about_us') }}" class="{{Route::is('about_us') ? 'active' : ''}}" itemprop="url"><span itemprop="name">За нас</span></a>
            <a href="{{ route('partners') }}" class="{{Route::is('partners') ? 'active' : ''}}" itemprop="url"><span itemprop="name">Партньорство</span></a>
            <a href="{{ route('blog') }}" class="{{Route::is('blog') ? 'active' : ''}}" itemprop="url"><span itemprop="name">Блог</span></a>
            <a href="{{ route('contacts') }}" class="{{Route::is('contacts') ? 'active' : ''}}" itemprop="url"><span itemprop="name">Контакти</span></a>
        </div>
        <div class="menu" itemscope="" itemtype="http://schema.org/SiteNavigationElement">
            <div class="title">Пазаруване</div>
            @if(isB2b())
                <a href="{{ route('categories.show', 'promotsii') }}" class="{{Route::is('categories.show', 'promotsii') ? 'active' : ''}}" itemprop="url"><span itemprop="name">Намалени продукти</span></a>
            @endif
            <!-- @if($blackFridayBtn)
                <a href="{{ route('products.new') }}" itemprop="url"><span itemprop="name">Нови предложения</span></a>
            @endif -->
            @if($christmas)
                <a href="{{ route('categories.show', 'koledno-namalenie') }}" class="{{Route::is('categories.show', 'koledno-namalenie') ? 'active' : ''}}" itemprop="url"><span itemprop="name">Коледно намаление</span></a>
            @endif
            <a href="{{ route('categories.show', 'sezonni-predlojeniq') }}" class="{{Route::is('categories.show', 'sezonni-predlojeniq') ? 'active' : ''}}" itemprop="url"><span itemprop="name">Сезонни предложения</span></a>
            <a href="{{ route('manufacturers.index') }}" class="{{Route::is('manufacturers.index') ? 'active' : ''}}" itemprop="url"><span itemprop="name">Производители</span></a>
            <a href="{{ route('compatibility') }}" class="{{Route::is('compatibility') ? 'active' : ''}}" itemprop="url"><span itemprop="name">Съвместимост</span></a>
            <a href="{{ route('products') }}" class="{{Route::is('products') ? 'active' : ''}}" itemprop="url"><span itemprop="name">Всички категории и продукти</span></a>
        </div>
        <div class="menu" itemscope="" itemtype="http://schema.org/SiteNavigationElement">
            <div class="title">Полезно</div>
            <a href="{{ route('payments') }}" class="{{Route::is('payments') ? 'active' : ''}}" itemprop="url"><span itemprop="name">Методи на плащане</span></a>
            {{-- <a href="{{ route('delivery') }}" class="{{Route::is('delivery') ? 'active' : ''}}" itemprop="url"><span itemprop="name">Доставки и срокове</span></a> --}}
            <a href="{{ route('guarantee') }}" class="{{Route::is('guarantee') ? 'active' : ''}}" itemprop="url"><span itemprop="name">Гаранции и качество</span></a>
            <a href="{{ route('return') }}" class="{{Route::is('return') ? 'active' : ''}}" itemprop="url"><span itemprop="name">Право на отказ</span></a>
            <a href="{{ route('replacement') }}" class="{{Route::is('replacement') ? 'active' : ''}}" itemprop="url"><span itemprop="name">Замяна и връщане</span></a>
            <a href="{{ route('faq') }}" class="{{Route::is('faq') ? 'active' : ''}}" itemprop="url"><span itemprop="name">Често задавани въпроси</span></a>
        </div>
        <div class="menu" itemscope="" itemtype="http://schema.org/SiteNavigationElement">
            <div class="title">Информация</div>
            <a href="{{ route('sitemap') }}" class="{{Route::is('sitemap') ? 'active' : ''}}" itemprop="url"><span itemprop="name">Карта на сайта</span></a>
            <a href="{{ route('terms') }}" class="{{Route::is('terms') ? 'active' : ''}}" itemprop="url"><span itemprop="name">Общи условия</span></a>
            <a href="{{ route('cookies') }}" class="{{Route::is('cookies') ? 'active' : ''}}" itemprop="url"><span itemprop="name">Бисквитки</span></a>
            <a href="{{ route('privacy_policy') }}" class="{{Route::is('privacy_policy') ? 'active' : ''}}" itemprop="url"><span itemprop="name">Политика на поверителност</span></a>
            <a href="https://ec.europa.eu/consumers/odr/main/index.cfm?event=main.home2.show&amp;lng=BG" rel="noreferrer" target="_blank" itemprop="url"><span itemprop="name">Online решаване на спорове</span></a>
        </div>
        <div class="clear"></div>
        <div class="small">
            <div class="title">Последвайте ни в</div>
            <a href="//www.facebook.com/MaxAuto24/" rel="nofollow noreferrer noopener" target="_blank" class="facebook">Facebook</a>
            <a href="//twitter.com/MaxAuto24" rel="nofollow noreferrer noopener"  target="_blank" class="twitter">Twitter</a>
            <a href="//www.instagram.com/maxauto24com/" rel="nofollow noreferrer noopener" target="_blank" class="instagram">Instagram</a>
        </div>
        <div class="long">
            <div class="title">Може да платите с</div>
            <em class="visa"></em>
            <em class="mastercard"></em>
            {{-- <em class="easypay"></em> --}}
            <em class="bank"></em>
            <em class="cache"></em>
            {{-- <em class="paypal"></em> --}}
{{--            <em class="americanexpress"></em>--}}
        </div>
        <div class="long">
            <div class="title">Продуктите ни се предлагат и в</div><span class="emag clever-link" data-link="//www.emag.bg/dbu/55890/v">eMag</span><span class="olx clever-link" data-link="//maxauto24.olx.bg">OLX</span>
        </div>
        <div class="clear"></div>
    </span>
        @if(isB2b())
         <a class="footer__viber-btn footer__viber-btn-mobile" href="https://invite.viber.com/?  g2=AQAlqUtoae%2B8LlBnAxyJisOUPd%2B3C1KEpdVNmI8D7je%2Fg8VlbRqER7qNwtLMo%2BTD" target="_blank"><span><x-icons.viber /></span><span>Paolo във Viber</span></a>
        @endif
    <div class="socket">
        @if(isB2b())
            <a class="footer__viber-btn footer__viber-btn-desktop" href="https://invite.viber.com/?g2=AQAlqUtoae%2B8LlBnAxyJisOUPd%2B3C1KEpdVNmI8D7je%2Fg8VlbRqER7qNwtLMo%2BTD" target="_blank"><span><x-icons.viber /></span><span>Paolo във Viber</span></a>
        @endif
        <span class="count">
            <div class="apps">
                <p>Доставяме с:</p><span class="googleplay clever-link" data-link="//www.speedy.bg">Speedy</span><span class="appstore clever-link" data-link="//www.econt.com">EKONT</span>
            </div>
            <div class="copyright">
                <strong><span itemprop="copyrightYear">{{ \Carbon\Carbon::now()->year }}
                </span> © <span itemprop="copyrightHolder" itemscope="" itemtype="http://schema.org/Organization"><span itemprop="name">MaxAuto24</span></span></strong>Всички права запазени. <em>BG126622996</em>
                <br><span class="website-by">Онлайн магазин от <a href="https://weband.bg" target="_blank">Weband</a> &reg;</span>
            </div>
            <a href="#" rel="noreferrer" target="_blank" class="ssl">Comodo SSL защита на сайта</a>
            <div class="cleall"></div>
        </span>
    </div>
</footer>
@endif
