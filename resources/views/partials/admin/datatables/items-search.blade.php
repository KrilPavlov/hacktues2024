<div class="card-title">
    <div class="flex-column">
        <div class="p-2">
            <input type="text" class="form-control form-control-solid w-250px" id="search" placeholder="Търси">
        </div>
        <div class="p-2">
            <select class="form-select form-select-solid w-250px" id="category" data-control="select2"
                data-placeholder="Категория...">
                <option value="all">Всички категории</option>
                @foreach ($categories as $category)
                    <option value="{{ $category->id }}">{{ $category->name }}</option>
                @endforeach
            </select>
        </div>

    </div>

    <div class="flex-column">
        <div class="p-2">
            <select class="form-select form-select-solid w-250px" id="manufacturer" data-control="select2"
                data-placeholder="Производител...">
                <option value="all">Всички производители</option>
                @foreach ($manufacturers as $manufacturer)
                    <option value="{{ $manufacturer->id }}">{{ $manufacturer->name }}</option>
                @endforeach
            </select>
        </div>

        <div class="p-2">
            <select class="form-select form-select-solid w-250px" id="published" data-control="select2"
                data-placeholder="Статус...">
                <option value="all">Всички статуси</option>
                <option value="0">Непубликуван</option>
                <option value="1">Публикуван</option>
            </select>
        </div>
    </div>

    <div class="flex-column">
        <div class="p-2">
            <select class="form-select form-select-solid w-250px" id="visibility" data-control="select2"
                data-placeholder="Видимост...">
                <option value="all">Без значение на видимост</option>
                <option value="0">Всички</option>
                <option value="1">MaxAuto24</option>
                <option value="2">B2b</option>
            </select>
        </div>
        <div class="p-2">
            <select class="form-select form-select-solid w-250px" id="weight" data-control="select2"
                data-placeholder="Тегло...">
                <option value="all">С/без тегло</option>
                <option value="0">Без тегло</option>
                <option value="1">С тегло</option>
            </select>
        </div>
    </div>

    <div class="d-flex mt-3">
        <div class="form-check me-5">
            <input class="form-check-input" type="checkbox" name="out_of_stock" value="true" id="out_of_stock" />
            <label class="form-check-label" for="out_of_stock">
                Изчерпана наличност
            </label>
        </div>
        <div class="form-check me-5">
            <input class="form-check-input" type="checkbox" name="blackFriday" value="true" id="blackFriday" />
            <label class="form-check-label" for="blackFriday">
                Продукти от BlackFriday
            </label>
        </div>
        <div class="me-5">
            <a href="#" class="btn btn-icon btn-primary me-5" id="search_button">
                <span class="svg-icon svg-icon-1">
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24"
                        fill="none">
                        <rect opacity="0.5" x="17.0365" y="15.1223" width="8.15546" height="2" rx="1"
                            transform="rotate(45 17.0365 15.1223)" fill="black"></rect>
                        <path
                            d="M11 19C6.55556 19 3 15.4444 3 11C3 6.55556 6.55556 3 11 3C15.4444 3 19 6.55556 19 11C19 15.4444 15.4444 19 11 19ZM11 5C7.53333 5 5 7.53333 5 11C5 14.4667 7.53333 17 11 17C14.4667 17 17 14.4667 17 11C17 7.53333 14.4667 5 11 5Z"
                            fill="black"></path>
                    </svg>
                </span>
            </a>
        </div>

    </div>
</div>
<div>
    <a href="#" class="btn btn-danger me-5" id="remove_filters">
        Изчисти филтрациите
    </a>
</div>
