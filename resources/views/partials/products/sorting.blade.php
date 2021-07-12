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
            <a dir="0" class="types grile {{ is_null($listType) || $listType == 0 ? 'select' : '' }}">Решетка</a>
            <a dir="1" class="types list {{ $listType == 1 ? 'select' : '' }}">Списък</a>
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
