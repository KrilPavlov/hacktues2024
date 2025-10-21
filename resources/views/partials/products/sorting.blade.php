<div class="filters {{isB2b() ? 'b2b' : ''}}">
    <a id="scount" class="button d-block d-md-none">Подредба</a>
    <div id="content" class="content">
        <div class="show">
            <strong>Продукта: </strong>
            @foreach($showOptions ?? '' as $showOption)
                <a dir="{{ $showOption }}" class="shows {{ $showOption == $show ? 'select' : '' }}">{{ $showOption }}</a>
            @endforeach
        </div>
        <div class="type">
            <strong>Покажи: </strong>
            <a dir="0" class="types grile {{isB2b() ? 'b2b' : ''}} {{ is_null($listType) || $listType == 0 ? 'select' : '' }}">Решетка</a>
            <a dir="1" class="types list {{isB2b() ? 'b2b' : ''}} {{ $listType == 1 ? 'select' : '' }}">Списък</a>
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
    </div>
    <div class="cleall"></div>
</div>
