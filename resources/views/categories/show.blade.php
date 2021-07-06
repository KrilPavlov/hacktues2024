@extends('layouts.master')
@section('content')
<!-- Header css -->
<link rel="stylesheet" href="{{ asset('css/category.css') }}">
<link rel="stylesheet" href="{{ asset('css/headline.css') }}">

<!--
<link rel="stylesheet" href="https://cdn.jsdelivr.net/bxslider/4.2.12/jquery.bxslider.css">
<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.1.1/jquery.min.js"></script>
<script src="https://cdn.jsdelivr.net/bxslider/4.2.12/jquery.bxslider.min.js"></script> -->


<!-- jQuery and bootstrap -->
<script src="https://code.jquery.com/jquery-1.12.4.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.14.7/umd/popper.min.js" integrity="sha384-UO2eT0CpHqdSJQ6hJty5KVphtPhzWj9WO1clHTMGa3JDZwrnQq4sF86dIHNDz0W1" crossorigin="anonymous"></script>
<script src="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/js/bootstrap.min.js" integrity="sha384-JjSmVgyd0p3pXB1rRibZUAYoIIy6OrQ6VrjIEaFf/nJGzIxFDsf4x0xIM+B07jRM" crossorigin="anonymous"></script>

<script src="https://cdn.jsdelivr.net/npm/lazyload@2.0.0-rc.2/lazyload.js"></script>

<!-- <script src="{{ asset('js/oldscripts.js') }}"></script> -->
<script src="{{ asset('js/category.js') }}"></script>

<main>

	<!-- main category header  -->

	<section class="headline main-category">
		<div class="breadcrumbs">
			<span class="count">
				<ul>
					<li><a href="{{ route('home') }}">Начало</a>
						<p></p>
					</li>
					<li>{{ $category->name }}</li>
				</ul>
			</span>
		</div>
		<span class="count">
            <h1><strong>{{ $category->name }}</strong></h1>
            <a href="https://maxauto24.com/gumeni-stelki/" class="cat">
                <img width="225px" height="160px" alt="Стелки - 1" title="Стелки - 1 - MaxAuto24.com" class="lazy" src="https://maxauto24.com/Images/Categories/Images/17.jpg" style="">
                Гумени стелки
            </a>
            <a href="https://maxauto24.com/moketni-stelki/" class="cat"><img width="225px" height="160px" alt="Стелки - 2" title="Стелки - 2 - MaxAuto24.com" class="lazy" src="https://maxauto24.com/Images/Categories/Images/206.jpg" style="">
                Мокетни стелки
            </a>
            <a href="https://maxauto24.com/universalni-stelki/" class="cat"><img width="225px" height="160px" alt="Стелки - 3" title="Стелки - 3 - MaxAuto24.com" class="lazy" src="https://maxauto24.com/Images/Categories/Images/207.jpg" style="">
                Универсални стелки
            </a>
            <a href="https://maxauto24.com/luksozni-stelki/" class="cat"><img width="225px" height="160px" alt="Стелки - 4" title="Стелки - 4 - MaxAuto24.com" class="lazy" src="https://maxauto24.com/Images/Categories/Images/18.jpg" style="">
                Луксозни стелки
            </a>
            <a href="https://maxauto24.com/stelki-za-bagazhnik/" class="cat">
                <img width="225px" height="160px" alt="Стелки - 5" title="Стелки - 5 - MaxAuto24.com" class="lazy" src="https://maxauto24.com/Images/Categories/Images/20.jpg" style="">
                Стелки за багажник
            </a>
			<div class="clear"></div>
		</span>
	</section>

	<!-- ||||||||||||||||||||||||||||||||||||||||||||| -->


	<!-- <section class="headline">
		<div class="breadcrumbs">
			<span class="count">
				<ul>
					<li>
					    <a href="{{ route('home') }}">Начало</a>
						<p></p>
					</li>
					@if($category->parent)
					<li>
					    <a href="{{ route('categories.show', $category->parent->url) }}">{{ $category->parent->name }}</a>
						<p></p>
					</li>
					@endif
					<li>{{ $category->name }}</li>
				</ul>
			</span>
		</div>
		<span class="count">
			<h1><strong>{{ $category->name }}</strong></h1>
		</span>
	</section> -->

	<section class="page">
		<span class="count">
			<a class="filters">Филтри</a>
			<aside id="filters">

				<!-- main category filter -->
				<div class="h3">Категория</div>
				<ul class="height cut category" data-button="morecategories">
					<li><a href="https://maxauto24.com/avtoalarmi/">Автоаларми</a></li>
					<li><a href="https://maxauto24.com/moduli-za-tsentralno/">Модули за централно</a></li>
					<li><a href="https://maxauto24.com/topki-za-skorosten-lost/">Топки за скоростен лост</a></li>
					<li><a href="https://maxauto24.com/topki-i-bastuni-za-volan/">Топки и бастуни за волан</a></li>
					<li><a href="https://maxauto24.com/podlakatnitsi/">Подлакътници</a></li>
					<li><a href="https://maxauto24.com/sportni-volani/">Спортни волани</a></li>
					<li><a href="https://maxauto24.com/protektori-za-kolan/">Протектори за колан</a></li>
					<li><a href="https://maxauto24.com/kalafi-za-volani/">Калъфи за волани</a></li>
					<li><a href="https://maxauto24.com/shieshti-kalafi-za-volan/">Шиещи калъфи за волан</a></li>
					<li><a href="https://maxauto24.com/kapatsi-za-air-bag/">Капаци за air bag</a></li>
					<li><a href="https://maxauto24.com/sennitsi-za-kola/">Сенници</a></li>
					<li><a href="https://maxauto24.com/shtori-za-kola/">Щори</a></li>
					<li><a href="https://maxauto24.com/podlozhki-za-sedalki/">Подложки за седалки</a></li>
					<li><a href="https://maxauto24.com/kalafi-za-sedalki/">Калъфи за седалки</a></li>
					<li><a href="https://maxauto24.com/tapitserii-za-kola/">Тапицерии за кола</a></li>
					<li><a href="https://maxauto24.com/sportni-sedalki/">Спортни седалки</a></li>
					<li><a href="https://maxauto24.com/organayzeri/">Органайзери</a></li>
					<li><a href="https://maxauto24.com/zakopchalki-za-kolani/">Закопчалки за колани</a></li>
					<li><a href="https://maxauto24.com/gumichki-za-pedali/">Гумички за педали</a></li>
				</ul>
				<a id="morecategories" class="more" style="display: block;">
					<p>+</p><span class="show-m-c show">покажи всички</span><span class="hide-m-c">покажи по-малко</span>
				</a>

				<!-- ||||||||||||||||||||||||||||||||||||||||||||| -->


				<div class="h3">производители</div>
				<ul class="height" data-button="moremanufacturer">
					@foreach($manufacturers as $manufacturer)
					<li>
						<div class="checkbox">
							<input type="checkbox" id="m{{ $manufacturer->id }}" name="manufacturer" value="{{ $manufacturer->id }}">
							<label id="checkbox" for="m{{ $manufacturer->id }}"></label>
						</div>
						<label class="txt" for="m{{ $manufacturer->id }}">{{ $manufacturer->name }}</label>
					</li>
					@endforeach
				</ul>
				<a id="moremanufacturer" class="more" style="display: none;">
					<p>+</p>покажи всички
				</a>
				@if($brands->count())
				<div class="h3">Марка</div>
				<ul class="height cut brands" data-button="morebrands">
					@foreach($brands as $brand)
					<li>
						<div class="checkbox">
							<input type="checkbox" {{ in_array($brand->id, $filterBrands) ? 'checked' : '' }} id="b{{ $brand->id }}" name="brand" value="{{ $brand->id }}">
							<label id="checkbox" for="b{{ $brand->id }}"></label>
						</div>
						<label class="txt" for="b{{ $brand->id }}">{{ $brand->name }}</label>
					</li>
					@endforeach
				</ul>
				<a id="morebrands" class="more" style="display: block;">
					<p>+</p><span class="show-m-b show">покажи всички</span><span class="hide-m-b">покажи по-малко</span>
				</a>
				@endif
				@if($models->count())
				<div class="h3">Модел</div>
				<ul class="height cut models" data-button="moremodels">
					@foreach($models as $model)
					<li>
						<div class="checkbox">
							<input type="checkbox" {{ in_array($model->id, $filterModels) ? 'checked' : '' }} id="m{{ $model->id }}" name="model" value="{{ $model->id }}">
							<label id="checkbox" for="m{{ $model->id }}"></label>
						</div>
						<label class="txt" for="m{{ $model->id }}">{{ $model->name }}</label>
					</li>
					@endforeach
				</ul>
				<a id="moremodels" class="more" style="display: block;">
					<p>+</p><span class="show-m-m show">покажи всички</span><span class="hide-m-m">покажи по-малко</span>
				</a>
				@endif
				@foreach($additionalFilters as $filterName => $additionalFilterValues)
				<div class="h3">{{ $filterName }}</div>
				<ul class="height filter" data-button="morefilters">
					@foreach($additionalFilterValues as $additionalFilterValue)
					<li>
						<div class="checkbox">
							<input type="checkbox" name="f{{ $additionalFilterValue->id }}" value="{{ $additionalFilterValue->name }}">
							<label id="checkbox" for="f{{ $additionalFilterValue->id }}"></label>
						</div>
						<label class="txt" for="m{{ $additionalFilterValue->id }}">{{ $additionalFilterValue->name }}</label>
					</li>
					@endforeach
				</ul>
				<a id="showmore" class="more" style="display: block;">
					<p>+</p><span class="show-m-f show">покажи всички</span><span class="hide-m-f">покажи по-малко</span>
				</a>
				@endforeach
				<div class="h3">Оценка</div>
				<!-- {{--<aside id="filters"><div class="h3">производители</div>
                    <ul class="height" data-button="moremanufacturer"><li><div class="checkbox"><input type="checkbox" id="m2" name="manufacturer" value="2"><label id="checkbox" for="m2"></label></div><label class="txt" for="m2">Frogum</label></li><li><div class="checkbox"><input type="checkbox" id="m153" name="manufacturer" value="153"><label id="checkbox" for="m153"></label></div><label class="txt" for="m153">Geyer &amp; Hosaja</label></li><li><div class="checkbox"><input type="checkbox" id="m143" name="manufacturer" value="143"><label id="checkbox" for="m143"></label></div><label class="txt" for="m143">Rezaw-plast</label></li><li><div class="checkbox"><input type="checkbox" id="m151" name="manufacturer" value="151"><label id="checkbox" for="m151"></label></div><label class="txt" for="m151">Rizline</label></li></ul>
                    <a id="moremanufacturer" class="more" style="display: none;"><p>+</p>покажи всички</a><div class="h3">Марка</div>
                    <ul class="height cut" data-button="morebrands"><li><div class="checkbox"><input type="checkbox" id="b9" name="brand" value="9"><label id="checkbox" for="b9"></label></div><label class="txt" for="b9">Alfa Romeo</label></li><li><div class="checkbox"><input type="checkbox" id="b12" name="brand" value="12"><label id="checkbox" for="b12"></label></div><label class="txt" for="b12">Audi</label></li><li><div class="checkbox"><input type="checkbox" id="b17" name="brand" value="17"><label id="checkbox" for="b17"></label></div><label class="txt" for="b17">BMW</label></li><li><div class="checkbox"><input type="checkbox" id="b105" name="brand" value="105"><label id="checkbox" for="b105"></label></div><label class="txt" for="b105">Chevrolet</label></li><li><div class="checkbox"><input type="checkbox" id="b23" name="brand" value="23"><label id="checkbox" for="b23"></label></div><label class="txt" for="b23">Chrysler</label></li><li><div class="checkbox"><input type="checkbox" id="b24" name="brand" value="24"><label id="checkbox" for="b24"></label></div><label class="txt" for="b24">Citroen</label></li><li><div class="checkbox"><input type="checkbox" id="b102" name="brand" value="102"><label id="checkbox" for="b102"></label></div><label class="txt" for="b102">Dacia</label></li><li><div class="checkbox"><input type="checkbox" id="b33" name="brand" value="33"><label id="checkbox" for="b33"></label></div><label class="txt" for="b33">Fiat</label></li><li><div class="checkbox"><input type="checkbox" id="b101" name="brand" value="101"><label id="checkbox" for="b101"></label></div><label class="txt" for="b101">Ford</label></li><li><div class="checkbox"><input type="checkbox" id="b39" name="brand" value="39"><label id="checkbox" for="b39"></label></div><label class="txt" for="b39">Honda</label></li><li><div class="checkbox"><input type="checkbox" id="b42" name="brand" value="42"><label id="checkbox" for="b42"></label></div><label class="txt" for="b42">Hyundai</label></li><li><div class="checkbox"><input type="checkbox" id="b43" name="brand" value="43"><label id="checkbox" for="b43"></label></div><label class="txt" for="b43">Infiniti</label></li><li><div class="checkbox"><input type="checkbox" id="b45" name="brand" value="45"><label id="checkbox" for="b45"></label></div><label class="txt" for="b45">Isuzu</label></li><li><div class="checkbox"><input type="checkbox" id="b103" name="brand" value="103"><label id="checkbox" for="b103"></label></div><label class="txt" for="b103">Iveco</label></li><li><div class="checkbox"><input type="checkbox" id="b47" name="brand" value="47"><label id="checkbox" for="b47"></label></div><label class="txt" for="b47">Jeep</label></li><li><div class="checkbox"><input type="checkbox" id="b50" name="brand" value="50"><label id="checkbox" for="b50"></label></div><label class="txt" for="b50">Kia</label></li><li><div class="checkbox"><input type="checkbox" id="b130" name="brand" value="130"><label id="checkbox" for="b130"></label></div><label class="txt" for="b130">Lancia</label></li><li><div class="checkbox"><input type="checkbox" id="b53" name="brand" value="53"><label id="checkbox" for="b53"></label></div><label class="txt" for="b53">Land Rover</label></li><li><div class="checkbox"><input type="checkbox" id="b54" name="brand" value="54"><label id="checkbox" for="b54"></label></div><label class="txt" for="b54">Lexus</label></li><li><div class="checkbox"><input type="checkbox" id="b59" name="brand" value="59"><label id="checkbox" for="b59"></label></div><label class="txt" for="b59">Mazda</label></li><li><div class="checkbox"><input type="checkbox" id="b61" name="brand" value="61"><label id="checkbox" for="b61"></label></div><label class="txt" for="b61">Mercedes</label></li><li><div class="checkbox"><input type="checkbox" id="b64" name="brand" value="64"><label id="checkbox" for="b64"></label></div><label class="txt" for="b64">Mini</label></li><li><div class="checkbox"><input type="checkbox" id="b65" name="brand" value="65"><label id="checkbox" for="b65"></label></div><label class="txt" for="b65">Mitsubishi</label></li><li><div class="checkbox"><input type="checkbox" id="b67" name="brand" value="67"><label id="checkbox" for="b67"></label></div><label class="txt" for="b67">Nissan</label></li><li><div class="checkbox"><input type="checkbox" id="b69" name="brand" value="69"><label id="checkbox" for="b69"></label></div><label class="txt" for="b69">Opel</label></li><li><div class="checkbox"><input type="checkbox" id="b70" name="brand" value="70"><label id="checkbox" for="b70"></label></div><label class="txt" for="b70">Peugeot</label></li><li><div class="checkbox"><input type="checkbox" id="b74" name="brand" value="74"><label id="checkbox" for="b74"></label></div><label class="txt" for="b74">Porsche</label></li><li><div class="checkbox"><input type="checkbox" id="b76" name="brand" value="76"><label id="checkbox" for="b76"></label></div><label class="txt" for="b76">Renault</label></li><li><div class="checkbox"><input type="checkbox" id="b137" name="brand" value="137"><label id="checkbox" for="b137"></label></div><label class="txt" for="b137">SSangYong</label></li><li><div class="checkbox"><input type="checkbox" id="b133" name="brand" value="133"><label id="checkbox" for="b133"></label></div><label class="txt" for="b133">Saab</label></li><li><div class="checkbox"><input type="checkbox" id="b81" name="brand" value="81"><label id="checkbox" for="b81"></label></div><label class="txt" for="b81">Seat</label></li><li><div class="checkbox"><input type="checkbox" id="b82" name="brand" value="82"><label id="checkbox" for="b82"></label></div><label class="txt" for="b82">Skoda</label></li><li><div class="checkbox"><input type="checkbox" id="b106" name="brand" value="106"><label id="checkbox" for="b106"></label></div><label class="txt" for="b106">Smart</label></li><li><div class="checkbox"><input type="checkbox" id="b86" name="brand" value="86"><label id="checkbox" for="b86"></label></div><label class="txt" for="b86">Subaru</label></li><li><div class="checkbox"><input type="checkbox" id="b87" name="brand" value="87"><label id="checkbox" for="b87"></label></div><label class="txt" for="b87">Suzuki</label></li><li><div class="checkbox"><input type="checkbox" id="b144" name="brand" value="144"><label id="checkbox" for="b144"></label></div><label class="txt" for="b144">Tesla</label></li><li><div class="checkbox"><input type="checkbox" id="b129" name="brand" value="129"><label id="checkbox" for="b129"></label></div><label class="txt" for="b129">Toyota</label></li><li><div class="checkbox"><input type="checkbox" id="b92" name="brand" value="92"><label id="checkbox" for="b92"></label></div><label class="txt" for="b92">Volkswagen</label></li><li><div class="checkbox"><input type="checkbox" id="b93" name="brand" value="93"><label id="checkbox" for="b93"></label></div><label class="txt" for="b93">Volvo</label></li></ul>
                    <a id="morebrands" class="more" style="display: block;"><p>+</p><span class="show-m show">Покажи всички</span><span class="hide-m">скрий</span></a><div class="h3">Оценка</div>--}} -->
				<ul>
					<li>
						<div class="checkbox">
							<input type="checkbox" {{ in_array(5, $filterRating) ? 'checked' : '' }} id="r5" name="reating" value="5">
							<label id="checkbox" for="r5"></label>
						</div>
						<label class="txt" for="r5">
							<em class="full"></em>
							<em class="full"></em>
							<em class="full"></em>
							<em class="full"></em>
							<em class="full"></em>
							<p>5 / отлично /</p>
						</label>
					</li>
					<li>
						<div class="checkbox">
							<input type="checkbox" {{ in_array(4, $filterRating) ? 'checked' : '' }} id="r4" name="reating" value="4">
							<label id="checkbox" for="r4"></label>
						</div>
						<label class="txt" for="r4">
							<em class="full"></em>
							<em class="full"></em>
							<em class="full"></em>
							<em class="full"></em>
							<em class="null"></em>
							<p>4 / много добро /</p>
						</label>
					</li>
					<li>
						<div class="checkbox">
							<input type="checkbox" {{ in_array(3, $filterRating) ? 'checked' : '' }} id="r3" name="reating" value="3">
							<label id="checkbox" for="r3"></label>
						</div>
						<label class="txt" for="r3">
							<em class="full"></em>
							<em class="full"></em>
							<em class="full"></em>
							<em class="null"></em>
							<em class="null"></em>
							<p>3 / добро /</p>
						</label>
					</li>
					<li>
						<div class="checkbox">
							<input type="checkbox" {{ in_array(2, $filterRating) ? 'checked' : '' }} id="r2" name="reating" value="2">
							<label id="checkbox" for="r2"></label>
						</div>
						<label class="txt" for="r2">
							<em class="full"></em>
							<em class="full"></em>
							<em class="null"></em>
							<em class="null"></em>
							<em class="null"></em>
							<p>2 / приемливо /</p>
						</label>
					</li>
					<li>
						<div class="checkbox">
							<input type="checkbox" {{ in_array(1, $filterRating) ? 'checked' : '' }} id="r1" name="reating" value="1">
							<label id="checkbox" for="r1"></label>
						</div>
						<label class="txt" for="r1">
							<em class="full"></em>
							<em class="null"></em>
							<em class="null"></em>
							<em class="null"></em>
							<em class="null"></em>
							<p>1 / лошо /</p>
						</label>
					</li>
					<li>
						<div class="checkbox">
							<input type="checkbox" {{ in_array(0, $filterRating) ? 'checked' : '' }} id="r0" name="reating" value="0">
							<label id="checkbox" for="r0"></label>
						</div>
						<label class="txt" for="r0">
							<em class="null"></em>
							<em class="null"></em>
							<em class="null"></em>
							<em class="null"></em>
							<em class="null"></em>
							<p>0 / неоценени /</p>
						</label>
					</li>
				</ul>
				<div class="h3">Цена</div>
				<input type="text" id="fprice" placeholder="Цена от" value="">
				<em>-</em>
				<input type="text" id="tprice" placeholder="Цена до" value="">
				<em> лв.</em>
				<div class="clear"></div>
				<a id="go" class="button">Филтрирай</a>
			</aside>
			<article>
				<div class="filters">
					<a id="scount" class="button">Подредба</a>
					<div id="content" class="content">
						<div class="show">
							<strong>Продукта: </strong>
							@foreach($showOptions as $showOption)
							<a dir="{{ $showOption }}" class="shows {{ $showOption == $show ? 'select' : '' }}">{{ $showOption }}</a>
							@endforeach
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
				</div>
				@foreach($items as $item)
				<a href="{{ route('items.show', $item->url) }}" id="item{{ $item->id }}" class="item">
					<meta itemprop="position" content="1">
					@if($item->hasPromo())
					<div class="promotion">-{{ $item->getPromoPercent() }}<sub>%</sub></div>
					<div class="label"><span class="promo">намален</span></div>
					@endif
					<img width="244px" height="244px" alt="Гумени стелки - 1" title="Гумени стелки - 1 - MaxAuto24.com" itemprop="image" class="lazy" src="https://maxauto24.com/Images/Items/Medium/35269.jpg" style="">
					<div class="info">
						<div class="name" itemprop="name">{!! $item->name !!}</div>
						<p>Номер на артикул: <strong>{{ $item->code }}</strong></p>
					</div>
					<div class="price">
						{{ $item->getFinalPrice() }}<sub> лв.</sub>
						@if($item->hasPromo())
						<p>Вие спестявате <strong>{{ $item->getPromoDifference() }} лв.</strong></p>
						@endif
					</div>
					<div class="status">
						<em class="available"></em>в наличност
					</div>
					<div class="reating">
						@for($i = 5; $i > 0; $i--)
                            @if($i > $item->reating)
                            <em class="null"></em>
                            @else
                            <em class="full"></em>
                            @endif
						@endfor
					</div>
					<div class="cleall"></div>
					<div class="buy" data-id="{{ $item->id }}" data-name="{{ $item->name }}" data-price="{{ $item->getFinalPrice() }}">Закупи</div>
				</a>
				@endforeach
				<div class="cleall"></div>
				@if($allPages > 1)
				<div class="pagination">
					@if($page > 1)
					    <a href="{{ route('categories.show.page', ['category' => $category->url, 'page' => $page-1]) }}" class="prev">Предишна</a>
					@endif
					@for($i = $pages[0]; $i <= $pages[1]; $i++)
                            <a href="{{ route('categories.show.page', ['category' => $category->url, 'page' => $i]) }}" class="{{ $i == $page ? 'current' : 'page' }}">{{ $i }}</a>
                    @endfor
                    @if($page < $allPages)
                        <a href="{{ route('categories.show.page', ['category' => $category->url, 'page' => $page+1]) }}" class="next">Следваща</a>
                    @endif
				</div>
				@endif


					<!-- Row listing -->

					<a href="https://maxauto24.com/pr-tekstilen-organayzer-za-sedalka-2204-siv/" id="item10344" class="item list">
						<meta itemprop="position" content="1">
						<div class="img">
							<div class="label"><span class="new">ново</span></div><img width="244px" height="244px" alt="Интериор - 20" title="Интериор - 20 - MaxAuto24.com" itemprop="image" class="lazy" src="https://maxauto24.com/Images/Items/Medium/36975.jpg" style="">
						</div>
						<div class="info">
							<div class="name" itemprop="name">Текстилен органайзер за седалка - 2204 - сив</div>
							<p>Номер на артикул: <strong>185136</strong></p>
						</div>
						<div class="descrition"></div>
						<div class="price">11.99<sub> лв.</sub></div>
						<div class="status"><em class="available"></em>в наличност</div>
						<div class="reating"><em class="null"></em><em class="null"></em><em class="null"></em><em class="null"></em><em class="null"></em></div>
						<div class="cleall"></div>
						<div class="buy" data-id="10344" data-name="Текстилен органайзер за седалка - 2204 - сив" data-price="11.99">Закупи</div>
					</a><a href="https://maxauto24.com/pr-komplekt-universalni-kalafi-za-sedalki-na-mps-2br-k-t-cherno-s-cherveno/" id="item9626" class="item list">
						<meta itemprop="position" content="2">
						<div class="img">
							<div class="promotion">-13<sub>%</sub></div>
							<div class="label"><span class="promo">намален</span></div><img width="244px" height="244px" alt="Интериор - 21" title="Интериор - 21 - MaxAuto24.com" itemprop="image" class="lazy" src="https://maxauto24.com/Images/Items/Medium/35225.jpg" style="">
						</div>
						<div class="info">
							<div class="name" itemprop="name">Комплект универсални калъфи за седалки на МПС - 2бр/к-т - черно с червено</div>
							<p>Номер на артикул: <strong>31035</strong></p>
						</div>
						<div class="descrition"></div>
						<div class="price">39.99<sub> лв.</sub>
							<p>Вие спестявате <strong>6.00 лв.</strong></p>
						</div>
						<div class="status"><em class="available"></em>в наличност</div>
						<div class="reating"><em class="null"></em><em class="null"></em><em class="null"></em><em class="null"></em><em class="null"></em></div>
						<div class="cleall"></div>
						<div class="buy" data-id="9626" data-name="Комплект универсални калъфи за седалки на МПС - 2бр/к-т - черно с червено" data-price="39.99">Закупи</div>
					</a><a href="https://maxauto24.com/pr-vazglavnitsa-za-vrat-momo-nsccbr/" id="item9910" class="item list">
						<meta itemprop="position" content="3">
						<div class="img"><img width="244px" height="244px" alt="Интериор - 22" title="Интериор - 22 - MaxAuto24.com" itemprop="image" class="lazy" src="https://maxauto24.com/Images/Items/Medium/35780.jpg" style=""></div>
						<div class="info">
							<div class="name" itemprop="name">Възглавница за врат МОМО NSCCBR</div>
							<p>Номер на артикул: <strong>185086</strong></p>
						</div>
						<div class="descrition"></div>
						<div class="price">44.99<sub> лв.</sub></div>
						<div class="status"><em class="available"></em>в наличност</div>
						<div class="reating"><em class="null"></em><em class="null"></em><em class="null"></em><em class="null"></em><em class="null"></em></div>
						<div class="cleall"></div>
						<div class="buy" data-id="9910" data-name="Възглавница за врат МОМО NSCCBR" data-price="44.99">Закупи</div>
					</a><a href="https://maxauto24.com/pr-modul-za-tsentralno-2185-9372/" id="item9372" class="item list">
						<meta itemprop="position" content="4">
						<div class="img"><img width="244px" height="244px" alt="Интериор - 23" title="Интериор - 23 - MaxAuto24.com" itemprop="image" class="lazy" src="https://maxauto24.com/Images/Items/Medium/33873.jpg" style=""></div>
						<div class="info">
							<div class="name" itemprop="name">Модул за централно - 2185</div>
							<p>Номер на артикул: <strong>64015</strong></p>
						</div>
						<div class="descrition">Модул централно заключване/отключване. Универсален модел съвместим с всички фабрични и нефабрични централни системи.</div>
						<div class="price">29.99<sub> лв.</sub></div>
						<div class="status"><em class="available"></em>в наличност</div>
						<div class="reating"><em class="null"></em><em class="null"></em><em class="null"></em><em class="null"></em><em class="null"></em></div>
						<div class="cleall"></div>
						<div class="buy" data-id="9372" data-name="Модул за централно - 2185" data-price="29.99">Закупи</div>
					</a>

				<!-- ||||||||||||||||||||||||||||||||||||||||||||| -->


			</article>
			<div class="cleall"></div>

			<div class="categorydescription height cut" data-button="morecatdesc" data-height="450">{!! $category->text !!}</div>
			<a id="morecatdesc" class="button max" style="display: block;"><span class="show-mes show">Виж още</span><span class="hide-mes">Скрий</span></a>
		</span>
	</section>
</main>

@endsection

@push('scripts')
<script src="{{ asset('js/category.js') }}"></script>
@endpush
