<div class="card-title">
    <div class="d-flex align-items-center position-relative my-1 me-5">
        <div class="me-5">
            <input type="text" class="form-control form-control-solid w-250px" id="search_input" placeholder="Име/телефон/поръчка">
        </div>
        <div class="me-5">
            <input type="text" class="form-control form-control-solid w-250px" id="search_product" placeholder="Име/код на продукт">
        </div>
        <div class="me-5">
            <select class="form-select form-select-solid w-250px" id="status" data-control="select2" data-placeholder="Изберете статус" name="status">
                <option value="all">Всички статуси</option>
                @foreach($statuses as $status)
                    <option value="{{ $status->id }}">{{ $status->name }}</option>
                @endforeach
            </select>
        </div>
        <div>
        <input class="form-control form-control-solid" placeholder="Изберете интервал от време" id="kt_daterangepicker_4"/>
        </div>
    </div>
    <a href="#" class="btn btn-icon btn-primary me-5" id="search_button">
       <span class="svg-icon svg-icon-1">
           <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none">
               <rect opacity="0.5" x="17.0365" y="15.1223" width="8.15546" height="2" rx="1" transform="rotate(45 17.0365 15.1223)" fill="black"></rect>
               <path d="M11 19C6.55556 19 3 15.4444 3 11C3 6.55556 6.55556 3 11 3C15.4444 3 19 6.55556 19 11C19 15.4444 15.4444 19 11 19ZM11 5C7.53333 5 5 7.53333 5 11C5 14.4667 7.53333 17 11 17C14.4667 17 17 14.4667 17 11C17 7.53333 14.4667 5 11 5Z" fill="black"></path>
           </svg>
       </span>
    </a>
    <a href="#" class="btn btn-danger me-5" id="remove_filters">
    Изчисти филтрациите
        </a>
</div>
