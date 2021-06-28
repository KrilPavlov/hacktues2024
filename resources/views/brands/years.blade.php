@extends('layouts.master')
@section('content')

<!-- Custom css  -->
<link rel="stylesheet" href="{{ asset('css/headline.css') }}">
<link rel="stylesheet" href="{{ asset('css/brands.css') }}">
<main>

    <section class="headline brands">
        <div class="breadcrumbs">
            <span class="count">
                <ul>
                    <li><a href="{{ route('home') }}">Начало</a>
                        <p></p>
                    </li>
                    <li><a href="{{ route('compatibility') }}">Съвместимост</a>
                        <p></p>
                    </li>
                    <li><a href="{{ route('compatibility', ['brand' => $brand->url]) }}">Audi</a>
                        <p></p>
                    </li>
                    <li>{{ $brandModel->name }}</li>
                </ul>
            </span>
        </div>
        <span class="count">
            <h1>Автоаксесоари и консумативи за {{ $brand->name }} {{ $brandModel->name }}</h1>
        </span>
    </section>

    <section class="warning">
        <span class="count">
            <div class="title"><strong>Година </strong>на модела<a id="more" class="button">виж</a></div>
            <div id="all" class="content">
                @foreach($brandModel->years as $year)
                <a href="{{ route('compatibility', ['brand' => $brand->url, 'brand_model' => $brandModel->url, 'brand_model_year' => $year->url]) }}" class="year {{ $year->year == $brandModelYear->year ? 'select' : '' }}">{{ $year->year }}</a>
                @endforeach
            </div>
            <div class="clear"></div>
        </span>
    </section>

    <section class="page" itemscope="" itemtype="http://schema.org/ItemList">
			<meta itemprop="numberOfItems" content="21">

			<span class="count"><div class="filters">
						<a id="scount" class="button">Подредба</a>
						<div id="content" class="content">
							<div class="show">
								<strong>Продукта: </strong>
								<a dir="20" class="shows select">20</a>
								<a dir="40" class="shows">40</a>
								<a dir="60" class="shows">60</a>
							</div>
							<div class="type">
								<strong>Покажи: </strong>
								<a dir="0" class="types grile select">Решетка</a>
								<a dir="1" class="types list">Списък</a>
							</div>
							<div class="order">
								<strong>Подреди по: </strong>
								<span class="slct">
									<select id="order">
										<option value="0" selected="">Подразбиране</option>
										<option value="1">А-Я възходящо</option>
										<option value="2">Я-А низходящо</option>
										<option value="3">Цена възходящо</option>
										<option value="4">Цена низходящо</option>
										<option value="5">Нови продукти</option>
										<option value="6">Намелени продукти</option>
									</select>
								</span>
							</div>
						</div>
						<div class="cleall"></div>
					</div><a href="https://maxauto24.com/pr-komplekt-vetrobrani-za-audi-a4-combi-b6-b7-4-5-vrati-2000-2009-4-broya-v-komplekt/" id="item9615" class="item"><meta itemprop="position" content="1"><div class="promotion">-10<sub>%</sub></div><div class="label"><span class="promo">намален</span></div><img width="244px" height="244px" alt="Автоаксесоари и консумативи за Audi A4 - 1" title="Автоаксесоари и консумативи за Audi A4 - 1 - MaxAuto24.com" itemprop="image" class="lazy" src="https://maxauto24.com/Images/Items/Medium/34654.jpg" style=""><div class="info"><div class="name" itemprop="name">Комплект ветробрани за AUDI A4 combi (B6/B7) - 4 / 5 ВРАТИ (2000-2009) - 4 броя в комплект</div><p>Номер на артикул: <strong>09107</strong></p></div><div class="price">85.93<sub> лв.</sub><p>Вие спестявате <strong>9.55 лв.</strong></p></div><div class="status"><em class="available"></em>в наличност</div><div class="reating"><em class="null"></em><em class="null"></em><em class="null"></em><em class="null"></em><em class="null"></em></div>
       <div class="cleall"></div><div class="buy" data-id="9615" data-name="Комплект ветробрани за AUDI A4 combi (B6/B7) - 4 / 5 ВРАТИ (2000-2009) - 4 броя в комплект" data-price="85.93">Закупи</div></a><a href="https://maxauto24.com/pr-gumichki-za-pedali-na-mps-8724-2br-k-t/" id="item4813" class="item"><meta itemprop="position" content="2"><img width="244px" height="244px" alt="Автоаксесоари и консумативи за Audi A4 - 2" title="Автоаксесоари и консумативи за Audi A4 - 2 - MaxAuto24.com" itemprop="image" class="lazy" src="https://maxauto24.com/Images/Items/Medium/18736.jpg" style=""><div class="info"><div class="name" itemprop="name">Гумички за педали на МПС 8724 2бр/к-т</div><p>Номер на артикул: <strong>183089</strong></p></div><div class="price">9.99<sub> лв.</sub></div><div class="status"><em class="available"></em>в наличност</div><div class="reating"><em class="null"></em><em class="null"></em><em class="null"></em><em class="null"></em><em class="null"></em></div>
       <div class="cleall"></div><div class="buy" data-id="4813" data-name="Гумички за педали на МПС 8724 2бр/к-т" data-price="9.99">Закупи</div></a><a href="https://maxauto24.com/pr-predni-chistachki-za-audi-a4-a6-mercedes-benz-c-class-w203-peugeot-308-2br-k-t/" id="item107" class="item"><meta itemprop="position" content="3"><img width="244px" height="244px" alt="Автоаксесоари и консумативи за Audi A4 - 3" title="Автоаксесоари и консумативи за Audi A4 - 3 - MaxAuto24.com" itemprop="image" class="lazy" src="https://maxauto24.com/Images/Items/Medium/35910.jpg" style=""><div class="info"><div class="name" itemprop="name">Предни чистачки за Audi A4/A6 | Mercedes-Benz C-Class (W203) | Peugeot 308 2бр/к-т</div><p>Номер на артикул: <strong>65193</strong></p></div><div class="price">27.99<sub> лв.</sub></div><div class="status"><em class="available"></em>в наличност</div><div class="reating"><em class="null"></em><em class="null"></em><em class="null"></em><em class="null"></em><em class="null"></em></div>
       <div class="cleall"></div><div class="buy" data-id="107" data-name="Предни чистачки за Audi A4/A6 | Mercedes-Benz C-Class (W203) | Peugeot 308 2бр/к-т" data-price="27.99">Закупи</div></a><a href="https://maxauto24.com/pr-gumeni-stelki-frogum-proline-3d-audi-a4-b6-2000-2004-4-chasti/" id="item7958" class="item"><meta itemprop="position" content="4"><div class="promotion">-15<sub>%</sub></div><div class="label"><span class="promo">намален</span></div><img width="244px" height="244px" alt="Автоаксесоари и консумативи за Audi A4 - 4" title="Автоаксесоари и консумативи за Audi A4 - 4 - MaxAuto24.com" itemprop="image" class="lazy" src="https://maxauto24.com/Images/Items/Medium/28771.jpg" style=""><div class="info"><div class="name" itemprop="name">Гумени стелки Frogum Proline 3D AUDI A4 B6 2000-2004 4 ЧАСТИ</div><p>Номер на артикул: <strong>408654</strong></p></div><div class="price">121.03<sub> лв.</sub><p>Вие спестявате <strong>21.36 лв.</strong></p></div><div class="status"><em class="available"></em>в наличност</div><div class="reating"><em class="null"></em><em class="null"></em><em class="null"></em><em class="null"></em><em class="null"></em></div>
       <div class="cleall"></div><div class="buy" data-id="7958" data-name="Гумени стелки Frogum Proline 3D AUDI A4 B6 2000-2004 4 ЧАСТИ" data-price="121.032">Закупи</div></a><a href="https://maxauto24.com/pr-moketeni-stelki-petex-za-audi-a4-06-1999-10-2000-a4-avant-06-1999-08-2001-4-chasti-4269/" id="item4269" class="item"><meta itemprop="position" content="5"><div class="promotion">-15<sub>%</sub></div><div class="label"><span class="promo">намален</span></div><img width="244px" height="244px" alt="Автоаксесоари и консумативи за Audi A4 - 5" title="Автоаксесоари и консумативи за Audi A4 - 5 - MaxAuto24.com" itemprop="image" class="lazy" src="https://maxauto24.com/Images/Items/Medium/16778.jpg" style=""><div class="info"><div class="name" itemprop="name">Мокетени стелки Petex за Audi A4 06/1999-10/2000/A4 Avant 06/1999-08/2001 4 части</div><p>Номер на артикул: <strong>0053</strong></p></div><div class="price">42.73<sub> лв.</sub><p>Вие спестявате <strong>7.54 лв.</strong></p></div><div class="status"><em class="available"></em>в наличност</div><div class="reating"><em class="null"></em><em class="null"></em><em class="null"></em><em class="null"></em><em class="null"></em></div>
       <div class="cleall"></div><div class="buy" data-id="4269" data-name="Мокетени стелки Petex за Audi A4 06/1999-10/2000/A4 Avant 06/1999-08/2001 4 части" data-price="42.73">Закупи</div></a><a href="https://maxauto24.com/pr-moketeni-stelki-petex-za-audi-a4-06-1999-10-2000-a4-avant-06-1999-08-2001-4-chasti/" id="item3958" class="item"><meta itemprop="position" content="6"><div class="promotion">-15<sub>%</sub></div><div class="label"><span class="promo">намален</span></div><img width="244px" height="244px" alt="Автоаксесоари и консумативи за Audi A4 - 6" title="Автоаксесоари и консумативи за Audi A4 - 6 - MaxAuto24.com" itemprop="image" class="lazy" src="https://maxauto24.com/Images/Items/Medium/15873.jpg" style=""><div class="info"><div class="name" itemprop="name">Мокетени стелки Petex за Audi A4 06/1999-10/2000/A4 Avant 06/1999-08/2001 4 части</div><p>Номер на артикул: <strong>0002</strong></p></div><div class="price">42.73<sub> лв.</sub><p>Вие спестявате <strong>7.54 лв.</strong></p></div><div class="status"><em class="available"></em>в наличност</div><div class="reating"><em class="null"></em><em class="null"></em><em class="null"></em><em class="null"></em><em class="null"></em></div>
       <div class="cleall"></div><div class="buy" data-id="3958" data-name="Мокетени стелки Petex за Audi A4 06/1999-10/2000/A4 Avant 06/1999-08/2001 4 части" data-price="42.73">Закупи</div></a><a href="https://maxauto24.com/pr-stelka-polietilenova-za-bagazhnik-rezaw-plast-za-audi-a4-kombi-09-2001-04-2008-seat-exceo-2009/" id="item8150" class="item"><meta itemprop="position" content="7"><div class="promotion">-15<sub>%</sub></div><div class="label"><span class="promo">намален</span></div><img width="244px" height="244px" alt="Автоаксесоари и консумативи за Audi A4 - 7" title="Автоаксесоари и консумативи за Audi A4 - 7 - MaxAuto24.com" itemprop="image" class="lazy" src="https://maxauto24.com/Images/Items/Medium/29773.jpg" style=""><div class="info"><div class="name" itemprop="name">Стелка полиетиленова за багажник Rezaw-Plast за AUDI A4 комби 09.2001-04.2008 / SEAT EXCEO 2009-</div><p>Номер на артикул: <strong>020213</strong></p></div><div class="price">44.43<sub> лв.</sub><p>Вие спестявате <strong>7.84 лв.</strong></p></div><div class="status"><em class="available"></em>в наличност</div><div class="reating"><em class="null"></em><em class="null"></em><em class="null"></em><em class="null"></em><em class="null"></em></div>
       <div class="cleall"></div><div class="buy" data-id="8150" data-name="Стелка полиетиленова за багажник Rezaw-Plast за AUDI A4 комби 09.2001-04.2008 / SEAT EXCEO 2009-" data-price="44.43">Закупи</div></a><a href="https://maxauto24.com/pr-gumeni-stelki-rezaw-plast-za-audi-a4-2007-2015-audi-a4-avant-2008-2015-audi-a4-allroad-2009-audi-a5-sportback-2009/" id="item6017" class="item"><meta itemprop="position" content="8"><div class="promotion">-15<sub>%</sub></div><div class="label"><span class="promo">намален</span></div><img width="244px" height="244px" alt="Автоаксесоари и консумативи за Audi A4 - 8" title="Автоаксесоари и консумативи за Audi A4 - 8 - MaxAuto24.com" itemprop="image" class="lazy" src="https://maxauto24.com/Images/Items/Medium/21264.jpg" style=""><div class="info"><div class="name" itemprop="name">Гумени стелки Rezaw-Plast за Audi A4 2007-2015 / Audi A4 Avant 2008-2015 / Audi A4 Allroad 2009- / Audi A5 Sportback 2009-</div><p>Номер на артикул: <strong>10007-S</strong></p></div><div class="price">89.04<sub> лв.</sub><p>Вие спестявате <strong>15.71 лв.</strong></p></div><div class="status"><em class="available"></em>в наличност</div><div class="reating"><em class="null"></em><em class="null"></em><em class="null"></em><em class="null"></em><em class="null"></em></div>
       <div class="cleall"></div><div class="buy" data-id="6017" data-name="Гумени стелки Rezaw-Plast за Audi A4 2007-2015 / Audi A4 Avant 2008-2015 / Audi A4 Allroad 2009- / Audi A5 Sportback 2009-" data-price="89.04">Закупи</div></a><a href="https://maxauto24.com/pr-gumeni-stelki-rezaw-plast-za-audi-a4-2007-2015-audi-a4-avant-2008-2015-audi-a4-allroad-2009-audi-a5-sportback-2009-6012/" id="item6012" class="item"><meta itemprop="position" content="9"><div class="promotion">-15<sub>%</sub></div><div class="label"><span class="promo">намален</span></div><img width="244px" height="244px" alt="Автоаксесоари и консумативи за Audi A4 - 9" title="Автоаксесоари и консумативи за Audi A4 - 9 - MaxAuto24.com" itemprop="image" class="lazy" src="https://maxauto24.com/Images/Items/Medium/21227.jpg" style=""><div class="info"><div class="name" itemprop="name">Гумени стелки Rezaw-Plast за Audi A4 2007-2015 / Audi A4 Avant 2008-2015 / Audi A4 Allroad 2009- / Audi A5 Sportback 2009-</div><p>Номер на артикул: <strong>511470</strong></p></div><div class="price">66.41<sub> лв.</sub><p>Вие спестявате <strong>11.72 лв.</strong></p></div><div class="status"><em class="available"></em>в наличност</div><div class="reating"><em class="null"></em><em class="null"></em><em class="null"></em><em class="null"></em><em class="null"></em></div>
       <div class="cleall"></div><div class="buy" data-id="6012" data-name="Гумени стелки Rezaw-Plast за Audi A4 2007-2015 / Audi A4 Avant 2008-2015 / Audi A4 Allroad 2009- / Audi A5 Sportback 2009-" data-price="66.41">Закупи</div></a><a href="https://maxauto24.com/pr-gumeni-stelki-rezaw-plast-za-audi-a4-2000-2007/" id="item6007" class="item"><meta itemprop="position" content="10"><div class="promotion">-15<sub>%</sub></div><div class="label"><span class="promo">намален</span></div><img width="244px" height="244px" alt="Автоаксесоари и консумативи за Audi A4 - 10" title="Автоаксесоари и консумативи за Audi A4 - 10 - MaxAuto24.com" itemprop="image" class="lazy" src="https://maxauto24.com/Images/Items/Medium/21218.jpg" style=""><div class="info"><div class="name" itemprop="name">Гумени стелки Rezaw-Plast за Audi A4 2000-2007</div><p>Номер на артикул: <strong>10005-S</strong></p></div><div class="price">87.74<sub> лв.</sub><p>Вие спестявате <strong>15.48 лв.</strong></p></div><div class="status"><em class="available"></em>в наличност</div><div class="reating"><em class="null"></em><em class="null"></em><em class="null"></em><em class="null"></em><em class="null"></em></div>
       <div class="cleall"></div><div class="buy" data-id="4124" data-name="Предни чистачки за Audi A4/A6 (03-08/01-05) 2бр/к-т" data-price="14.99">Закупи</div></a><div class="cleall"></div><div class="pagination"><a href="https://maxauto24.com/savmestimost/audi/a4/" class="current">1</a><a href="https://maxauto24.com/savmestimost/audi/a4/stranitsa/2/" class="page">2</a><a href="https://maxauto24.com/savmestimost/audi/a4/stranitsa/2/" class="next">Следваща</a></div></span>
		</section>

</main>
@endsection
