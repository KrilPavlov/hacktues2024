@extends('layouts.master')
@section('content')
<!-- Custom CSS  -->
<link rel="stylesheet" href="{{ asset('css/manufacturers.css') }}">
<link rel="stylesheet" href="{{ asset('css/headline.css') }}">
<main>
<section class="headline">
			<div class="breadcrumbs">
				<span class="count">
					<ul>
						<li><a href="{{ route('home') }}">Начало</a><p></p></li>
						<li><a href="{{ route('manufacturers.index') }}">Производители</a><p></p></li>
						<li>BioLine</li>
					</ul>
				</span>
			</div>
			<span class="count"><h1><strong>Производител </strong>BioLine</h1></span>
		</section>
        <section class="page" itemscope="" itemtype="http://schema.org/ItemList">
			<meta itemprop="numberOfItems" content="6">

			<span class="count">
				<div class="info">
                    <img width="170px" height="95px" alt="Производител {{ $brand->name }} - 1" title="Производител {{ $brand->name }} - 1 - MaxAuto24.com" class="lazy" src="https://maxauto24.com/Images/Brands/1.png" style="">
                    <div class="name">{{ $brand->name }}</div>
                    <p>{{ $brand->text }}</p>
                    <div class="clear"></div>
				</div>
                <div class="filters">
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
                            <a dir="0" class="types grile">Решетка</a>
                            <a dir="1" class="types list select">Списък</a>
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
                </div>
                <a href="https://maxauto24.com/pr-vaksa-za-bronya-bioline-100ml/" id="item5419" class="item list"><meta itemprop="position" content="1"><div class="img"><img width="244px" height="244px" alt="Производител BioLine - 2" title="Производител BioLine - 2 - MaxAuto24.com" itemprop="image" class="lazy" src="https://maxauto24.com/Images/Items/Medium/20160.jpg" style=""></div><div class="info"><div class="name" itemprop="name">Вакса за броня BioLine 100мл</div><p>Номер на артикул: <strong>5023</strong></p></div><div class="descrition"></div><div class="price">4.99<sub> лв.</sub></div><div class="status"><em class="available"></em>в наличност</div><div class="reating"><em class="null"></em><em class="null"></em><em class="null"></em><em class="null"></em><em class="null"></em></div>
       <div class="cleall"></div><div class="buy" data-id="5419" data-name="Вакса за броня BioLine 100мл" data-price="4.99">Закупи</div></a><a href="https://maxauto24.com/pr-pasta-abrazivna-bio-renovator/" id="item4967" class="item list"><meta itemprop="position" content="2"><div class="img"><img width="244px" height="244px" alt="Производител BioLine - 3" title="Производител BioLine - 3 - MaxAuto24.com" itemprop="image" class="lazy" src="https://maxauto24.com/Images/Items/Medium/19451.jpg" style=""></div><div class="info"><div class="name" itemprop="name">Паста абразивна био реноватор</div><p>Номер на артикул: <strong>3844</strong></p></div><div class="descrition"></div><div class="price">6.99<sub> лв.</sub></div><div class="status"><em class="available"></em>в наличност</div><div class="reating"><em class="null"></em><em class="null"></em><em class="null"></em><em class="null"></em><em class="null"></em></div>
       <div class="cleall"></div><div class="buy" data-id="4967" data-name="Паста абразивна био реноватор" data-price="6.99">Закупи</div></a><a href="https://maxauto24.com/pr-pasta-za-polirane-bio-line/" id="item4959" class="item list"><meta itemprop="position" content="3"><div class="img"><img width="244px" height="244px" alt="Производител BioLine - 4" title="Производител BioLine - 4 - MaxAuto24.com" itemprop="image" class="lazy" src="https://maxauto24.com/Images/Items/Medium/19437.jpg" style=""></div><div class="info"><div class="name" itemprop="name">Паста за полиране Bio line</div><p>Номер на артикул: <strong>38007</strong></p></div><div class="descrition"></div><div class="price">6.99<sub> лв.</sub></div><div class="status"><em class="available"></em>в наличност</div><div class="reating"><em class="null"></em><em class="null"></em><em class="null"></em><em class="null"></em><em class="null"></em></div>
       <div class="cleall"></div><div class="buy" data-id="4959" data-name="Паста за полиране Bio line" data-price="6.99">Закупи</div></a><a href="https://maxauto24.com/pr-sprey-za-gumi-bio-line/" id="item4926" class="item list"><meta itemprop="position" content="4"><div class="img"><img width="244px" height="244px" alt="Производител BioLine - 5" title="Производител BioLine - 5 - MaxAuto24.com" itemprop="image" class="lazy" src="https://maxauto24.com/Images/Items/Medium/19354.jpg" style=""></div><div class="info"><div class="name" itemprop="name">Спрей за гуми Bio line</div><p>Номер на артикул: <strong>5026</strong></p></div><div class="descrition"></div><div class="price">6.99<sub> лв.</sub></div><div class="status"><em class="available"></em>в наличност</div><div class="reating"><em class="null"></em><em class="null"></em><em class="null"></em><em class="null"></em><em class="null"></em></div>
       <div class="cleall"></div><div class="buy" data-id="4926" data-name="Спрей за гуми Bio line" data-price="6.99">Закупи</div></a><a href="https://maxauto24.com/pr-sprey-za-tablo-bioline-600ml/" id="item2078" class="item list"><meta itemprop="position" content="5"><div class="img"><img width="244px" height="244px" alt="Производител BioLine - 6" title="Производител BioLine - 6 - MaxAuto24.com" itemprop="image" class="lazy" src="https://maxauto24.com/Images/Items/Medium/7081.jpg" style=""></div><div class="info"><div class="name" itemprop="name">Спрей за табло - BioLine 600мл</div><p>Номер на артикул: <strong>5019</strong></p></div><div class="descrition"></div><div class="price">5.99<sub> лв.</sub></div><div class="status"><em class="available"></em>в наличност</div><div class="reating"><em class="null"></em><em class="null"></em><em class="null"></em><em class="null"></em><em class="null"></em></div>
       <div class="cleall"></div><div class="buy" data-id="2078" data-name="Спрей за табло - BioLine 600мл" data-price="5.99">Закупи</div></a><a href="https://maxauto24.com/pr-sprey-za-tablo-bioline-750ml/" id="item4914" class="item list"><meta itemprop="position" content="6"><div class="img"><img width="244px" height="244px" alt="Производител BioLine - 7" title="Производител BioLine - 7 - MaxAuto24.com" itemprop="image" class="lazy" src="https://maxauto24.com/Images/Items/Medium/19303.jpg" style=""></div><div class="info"><div class="name" itemprop="name">Спрей за табло - BioLine 750мл</div><p>Номер на артикул: <strong>5016</strong></p></div><div class="descrition"></div><div class="price">7.99<sub> лв.</sub></div><div class="status"><em class="available"></em>в наличност</div><div class="reating"><em class="null"></em><em class="null"></em><em class="null"></em><em class="null"></em><em class="null"></em></div>
       <div class="cleall"></div><div class="buy" data-id="4914" data-name="Спрей за табло - BioLine 750мл" data-price="7.99">Закупи</div></a><div class="cleall"></div></span>
		</section>
</main>

@endsection
