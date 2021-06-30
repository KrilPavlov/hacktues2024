@extends('layouts.master')
@section('content')

<!-- Custom CSS  -->
<link rel="stylesheet" href="{{ asset('css/infoPages.css') }}">
<link rel="stylesheet" href="{{ asset('css/headline.css') }}">

<main>
<section class="headline">
        <div class="breadcrumbs">
            <span class="count">
                <ul>
                    <li><a href="https://maxauto24.com/">Начало</a>
                        <p></p>
                    </li>
                    <li>Карта на сайта</li>
                </ul>
            </span>
        </div>
        <span class="count">
            <h1><strong>Карта на сайта </strong></h1>
        </span>
    </section>
    <section class="page sitemap">
        <span class="count">
            <div class="links">
                <article>
                    <h4>Меню</h4>
                    <ul class="tree">
                        <li><a href="https://maxauto24.com/" itemprop="url"><span itemprop="name">Начало</span></a></li>
                        <li><a href="https://maxauto24.com/za-nas/" itemprop="url"><span itemprop="name">За нас</span></a></li>
                        <li><a href="https://maxauto24.com/partnyorstvo/" itemprop="url"><span itemprop="name">Партньорство</span></a></li>
                        <li><a href="https://maxauto24.com/blog/" itemprop="url"><span itemprop="name">Блог</span></a></li>
                        <li><a href="https://maxauto24.com/kontakti/" itemprop="url"><span itemprop="name">Контакти</span></a></li>
                        <li><a href="https://maxauto24.com/profil/" itemprop="url"><span itemprop="name">Профил</span></a></li>
                        <li><a href="https://maxauto24.com/garazh/" itemprop="url"><span itemprop="name">Гараж</span></a></li>
                        <li><a href="https://maxauto24.com/lyubimi/" itemprop="url"><span itemprop="name">Любими</span></a></li>
                    </ul>
                </article>
                <article>
                    <h4>Пазаруване</h4>
                    <ul class="tree">
                        <li><a href="https://maxauto24.com/produkti/novi-predlozheniya/" itemprop="url"><span itemprop="name">Нови предложения</span></a></li>
                        <li><a href="https://maxauto24.com/produkti/promotsii/" itemprop="url"><span itemprop="name">Намалени продукти</span></a></li>
                        <li><a href="https://maxauto24.com/produkti/" itemprop="url"><span itemprop="name">Всички категории и продукти</span></a></li>
                        <li><a href="https://maxauto24.com/porachvane/" itemprop="url"><span itemprop="name">Поръчване</span></a></li>
                        <li><a href="https://maxauto24.com/arhivirani-produkti/" itemprop="url"><span itemprop="name">Архивирани продукти</span></a></li>
                    </ul>
                </article>
                <article>
                    <a href="https://maxauto24.com/polezno/" itemprop="url">
                        <h4 itemprop="name">Полезно</h4>
                    </a>
                    <ul class="tree">
                        <li><a href="https://maxauto24.com/polezno/plashtaniya/" itemprop="url"><span itemprop="name">Методи на плащане</span></a></li>
                        <li><a href="https://maxauto24.com/polezno/dostavki/" itemprop="url"><span itemprop="name">Доставки и срокове</span></a></li>
                        <li><a href="https://maxauto24.com/polezno/garantsii/" itemprop="url"><span itemprop="name">Гаранции и качество</span></a></li>
                        <li><a href="https://maxauto24.com/polezno/otkaz/" itemprop="url"><span itemprop="name">Право на отказ</span></a></li>
                        <li><a href="https://maxauto24.com/polezno/zamyana/" itemprop="url"><span itemprop="name">Замяна и връщане</span></a></li>
                        <li><a href="https://maxauto24.com/polezno/vaprosi/" itemprop="url"><span itemprop="name">Често задавани въпроси</span></a></li>
                    </ul>
                </article>
                <article>
                    <h4>Информация</h4>
                    <ul class="tree">
                        <li><a href="https://maxauto24.com/obshti-usloviya/" itemprop="url"><span itemprop="name">Общи условия</span></a></li>
                        <li><a href="https://maxauto24.com/biskvitki/" itemprop="url"><span itemprop="name">Бисквитки</span></a></li>
                        <li><a href="https://maxauto24.com/poveritelnost/" itemprop="url"><span itemprop="name">Политика на поверителност</span></a></li>
                    </ul>
                </article>
                <div class="clear"></div>
            </div>
            <br><a href="https://maxauto24.com/proizvoditeli/" itemprop="url">
                <h3 align="center">Производители</h3>
            </a>
            <hr>
            <div> 
                <article>
                    <ul>
                        <li><a href="https://maxauto24.com/proizvoditeli/bmw-173/" itemprop="url"><span itemprop="name">BMW</span></a></li>
                        <li><a href="https://maxauto24.com/proizvoditeli/bardahl/" itemprop="url"><span itemprop="name">Bardahl</span></a></li>
                        <li><a href="https://maxauto24.com/proizvoditeli/bioline/" itemprop="url"><span itemprop="name">BioLine</span></a></li>
                        <li><a href="https://maxauto24.com/proizvoditeli/carbonax/" itemprop="url"><span itemprop="name">Carbonax</span></a></li>
                        <li><a href="https://maxauto24.com/proizvoditeli/castrol/" itemprop="url"><span itemprop="name">Castrol</span></a></li>
                        <li><a href="https://maxauto24.com/proizvoditeli/elf/" itemprop="url"><span itemprop="name">Elf</span></a></li>
                        <li><a href="https://maxauto24.com/proizvoditeli/farad/" itemprop="url"><span itemprop="name">Farad</span></a></li>
                        <li><a href="https://maxauto24.com/proizvoditeli/fixman/" itemprop="url"><span itemprop="name">Fixman</span></a></li>
                        <li><a href="https://maxauto24.com/proizvoditeli/frogum-2/" itemprop="url"><span itemprop="name">Frogum</span></a></li>
                        <li><a href="https://maxauto24.com/proizvoditeli/getsun/" itemprop="url"><span itemprop="name">Getsun</span></a></li>
                    </ul>
                </article>
                <article>
                    <ul>
                        <li><a href="https://maxauto24.com/proizvoditeli/geyer-hosaja/" itemprop="url"><span itemprop="name">Geyer &amp; Hosaja</span></a></li>
                        <li><a href="https://maxauto24.com/proizvoditeli/gumarny-zubri/" itemprop="url"><span itemprop="name">Gumarny Zubri</span></a></li>
                        <li><a href="https://maxauto24.com/proizvoditeli/mannol/" itemprop="url"><span itemprop="name">Mannol</span></a></li>
                        <li><a href="https://maxauto24.com/proizvoditeli/menabo/" itemprop="url"><span itemprop="name">Menabo</span></a></li>
                        <li><a href="https://maxauto24.com/proizvoditeli/mercedes-benz/" itemprop="url"><span itemprop="name">Mercedes-Benz</span></a></li>
                        <li><a href="https://maxauto24.com/proizvoditeli/mobil/" itemprop="url"><span itemprop="name">Mobil</span></a></li>
                        <li><a href="https://maxauto24.com/proizvoditeli/moje-auto/" itemprop="url"><span itemprop="name">Moje Auto</span></a></li>
                        <li><a href="https://maxauto24.com/proizvoditeli/mutlu/" itemprop="url"><span itemprop="name">Mutlu</span></a></li>
                        <li><a href="https://maxauto24.com/proizvoditeli/niken/" itemprop="url"><span itemprop="name">Niken</span></a></li>
                        <li><a href="https://maxauto24.com/proizvoditeli/osram/" itemprop="url"><span itemprop="name">Osram</span></a></li>
                    </ul>
                </article>
                <article>
                    <ul>
                        <li><a href="https://maxauto24.com/proizvoditeli/paolo-ltd-100/" itemprop="url"><span itemprop="name">Paolo Ltd.</span></a></li>
                        <li><a href="https://maxauto24.com/proizvoditeli/petex/" itemprop="url"><span itemprop="name">Petex</span></a></li>
                        <li><a href="https://maxauto24.com/proizvoditeli/philips/" itemprop="url"><span itemprop="name">Philips</span></a></li>
                        <li><a href="https://maxauto24.com/proizvoditeli/rezaw-plast/" itemprop="url"><span itemprop="name">Rezaw-plast</span></a></li>
                        <li><a href="https://maxauto24.com/proizvoditeli/ring/" itemprop="url"><span itemprop="name">Ring</span></a></li>
                        <li><a href="https://maxauto24.com/proizvoditeli/rizline/" itemprop="url"><span itemprop="name">Rizline</span></a></li>
                        <li><a href="https://maxauto24.com/proizvoditeli/sparco-7/" itemprop="url"><span itemprop="name">Sparco</span></a></li>
                        <li><a href="https://maxauto24.com/proizvoditeli/s-lb-s/" itemprop="url"><span itemprop="name">Sülbüs</span></a></li>
                        <li><a href="https://maxauto24.com/proizvoditeli/team-heko-145/" itemprop="url"><span itemprop="name">Team Heko</span></a></li>
                        <li><a href="https://maxauto24.com/proizvoditeli/total/" itemprop="url"><span itemprop="name">Total</span></a></li>
                    </ul>
                </article>
                <article>
                    <ul>
                        <li><a href="https://maxauto24.com/proizvoditeli/turpa/" itemprop="url"><span itemprop="name">Turpa</span></a></li>
                        <li><a href="https://maxauto24.com/proizvoditeli/turtle-wax/" itemprop="url"><span itemprop="name">Turtle Wax</span></a></li>
                        <li><a href="https://maxauto24.com/proizvoditeli/versaco/" itemprop="url"><span itemprop="name">Versaco</span></a></li>
                        <li><a href="https://maxauto24.com/proizvoditeli/vinove/" itemprop="url"><span itemprop="name">Vinove</span></a></li>
                        <li><a href="https://maxauto24.com/proizvoditeli/visbella/" itemprop="url"><span itemprop="name">Visbella</span></a></li>
                        <li><a href="https://maxauto24.com/proizvoditeli/wd-40/" itemprop="url"><span itemprop="name">WD-40</span></a></li>
                        <li><a href="https://maxauto24.com/proizvoditeli/w-rth/" itemprop="url"><span itemprop="name">Würth</span></a></li>
                        <li><a href="https://maxauto24.com/proizvoditeli/momo/" itemprop="url"><span itemprop="name">momo</span></a></li>
                        <li><a href="https://maxauto24.com/proizvoditeli/originalni/" itemprop="url"><span itemprop="name">Оригинални</span></a></li>
                    </ul>
                </article>
                <div class="clear"></div>
            </div>
            <div class="pagination"><a href="https://maxauto24.com/kartanasaita/" class="current">1</a><a href="https://maxauto24.com/kartanasaita/stranitsa/2/" class="page">2</a><a href="https://maxauto24.com/kartanasaita/stranitsa/3/" class="page">3</a><a href="https://maxauto24.com/kartanasaita/stranitsa/2/" class="next">Следваща</a></div>
        </span>
    </section>
</main>
@endsection
