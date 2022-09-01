<div class="filters b2b">
    <a id="scount" class="button d-block d-md-none">Подредба</a>
    <div id="content" class="content">
        <div class="show">
            <strong>Продукта: </strong>
            @foreach($showOptions ?? '' as $showOption)
            <a dir="{{ $showOption }}" class="shows {{ $showOption == $show ? 'select' : '' }}">{{ $showOption }}</a>
            @endforeach
        </div>
        <div class="order">
            <strong>Подреди по: </strong>
            <span class="slct">
                <select id="order">
                    <option value="0" {{ $sort == 0 ? 'selected' : '' }}>Подразбиране</option>
                    @foreach($sortOptions as $value => $sortOption)
                    <option value="{{ $value }}" {{ $value == $sort ? 'selected' : '' }}>{{ $sortOption }}</option>
                    @endforeach
                </select>
            </span>
        </div>
        {{--@if(Auth::check() && Auth::user()->isB2b())
        <div class="switch">
            <label class="price @if(!Cookie::has('b2b-prices')) active @endif" for="b2b-price">Цени на дребно</label>
            <input type="checkbox" @if(Cookie::has('b2b-prices')) checked @endif id="b2b-price" />
            <label class="toggle" for="b2b-price"></label>
            <label class="b2b-price @if(Cookie::has('b2b-prices')) active @endif" for="b2b-price">Цени на едро</label>
        </div>
        @endif--}}
        <div class="type">
            <strong>Покажи: </strong>
            <a dir="0" class="types grile {{ is_null($listType) || $listType == 0 ? 'select' : '' }}">Решетка</a>
            <a dir="1" class="types list {{ $listType == 1 ? 'select' : '' }}">Списък</a>
        </div>
    </div>
    <div class="cleall"></div>
</div>
