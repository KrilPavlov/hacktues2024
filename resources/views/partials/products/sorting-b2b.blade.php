<div class="filters">
    <a id="scount" class="button d-block d-md-none">Подредба</a>
    <div id="content" class="content">
    <div>
    </div>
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
        <div class="type">
            <strong>Покажи: </strong>
            <a dir="0" class="types grile {{ is_null($listType) || $listType == 0 ? 'select' : '' }}">Решетка</a>
            <a dir="1" class="types list {{ $listType == 1 ? 'select' : '' }}">Списък</a>
        </div>
        <div class="btn-cont">
            <a class="primary-btn" href="javascript:;" onclick="event.preventDefault(); document.getElementById('favorites-to-cart-form').submit();">
                <svg id="cart" xmlns="http://www.w3.org/2000/svg" width="15.503" height="14.906" viewBox="0 0 15.503 14.906">
                    <g id="Group_80" data-name="Group 80" transform="translate(0 0)">
                        <g id="Group_79" data-name="Group 79" transform="translate(0 0)">
                        <path id="Path_34" data-name="Path 34" d="M15.4,11.8a.447.447,0,0,0-.349-.168H3.154l-.333-1.442a.447.447,0,0,0-.436-.347H.447a.447.447,0,0,0,0,.894H2.029l2.259,9.79a.447.447,0,0,0,.436.347h8.96a.447.447,0,1,0,0-.894H5.08l-.344-1.491h8.978a.447.447,0,0,0,.436-.349l1.342-5.963A.447.447,0,0,0,15.4,11.8ZM13.356,17.6H4.53L3.36,12.529H14.5Z" transform="translate(0 -9.846)" fill="#fff"/>
                        </g>
                    </g>
                    <g id="Group_82" data-name="Group 82" transform="translate(4.919 11.627)">
                        <g id="Group_81" data-name="Group 81">
                        <path id="Path_35" data-name="Path 35" d="M164.1,393.846a1.64,1.64,0,1,0,1.64,1.64A1.642,1.642,0,0,0,164.1,393.846Zm0,2.385a.745.745,0,1,1,.745-.745A.746.746,0,0,1,164.1,396.231Z" transform="translate(-162.461 -393.846)" fill="#fff"/>
                        </g>
                    </g>
                    <g id="Group_84" data-name="Group 84" transform="translate(10.285 11.627)">
                        <g id="Group_83" data-name="Group 83">
                        <path id="Path_36" data-name="Path 36" d="M341.332,393.846a1.64,1.64,0,1,0,1.64,1.64A1.642,1.642,0,0,0,341.332,393.846Zm0,2.385a.745.745,0,1,1,.745-.745A.746.746,0,0,1,341.332,396.231Z" transform="translate(-339.692 -393.846)" fill="#fff"/>
                        </g>
                    </g>
                </svg>
                Добавете всички продукти в количката
            </a>
            <form action="{{ route('cart.add-favorites') }}" method="POST" id="favorites-to-cart-form">
                @csrf
            </form>
        </div>

    </div>
    <div class="cleall"></div>
</div>
