@if(isset($createOrder))
<a href="{{ $createOrder }}" class="btn btn-icon btn-primary btn-sm" data-toggle="tooltip" title="Създай поръчка">
    <i class="fas fa-plus icon-sm"></i>
</a>
@endif
@if(isset($showRoute))
<a href="{{ $showRoute }}" class="btn btn-icon btn-warning btn-sm" data-toggle="tooltip" title="Покажи">
    <!--begin::Svg Icon | path: assets/media/icons/duotune/art/art005.svg-->
    <span class="svg-icon svg-icon-5">
        <i class="fas fa-eye"></i>
    </span>
    <!--end::Svg Icon-->
</a>
@endif
@if(isset($picShowRoute))
<a href="{{ $picShowRoute }}" class="btn btn-icon btn-warning btn-sm" target="_blank" data-toggle="tooltip" title="Покажи">
    <!--begin::Svg Icon | path: assets/media/icons/duotune/art/art005.svg-->
    <span class="svg-icon svg-icon-5">
        <i class="fas fa-eye"></i>
    </span>
    <!--end::Svg Icon-->
</a>
@endif
@if(isset($editRoute))
<a href="{{ $editRoute }}" class="btn btn-icon btn-primary btn-sm" data-toggle="tooltip" title="Редактирай">
    <!--begin::Svg Icon | path: assets/media/icons/duotune/art/art005.svg-->
    <span class="svg-icon svg-icon-5">
        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none">
            <path opacity="0.3" d="M21.4 8.35303L19.241 10.511L13.485 4.755L15.643 2.59595C16.0248 2.21423 16.5426 1.99988 17.0825 1.99988C17.6224 1.99988 18.1402 2.21423 18.522 2.59595L21.4 5.474C21.7817 5.85581 21.9962 6.37355 21.9962 6.91345C21.9962 7.45335 21.7817 7.97122 21.4 8.35303ZM3.68699 21.932L9.88699 19.865L4.13099 14.109L2.06399 20.309C1.98815 20.5354 1.97703 20.7787 2.03189 21.0111C2.08674 21.2436 2.2054 21.4561 2.37449 21.6248C2.54359 21.7934 2.75641 21.9115 2.989 21.9658C3.22158 22.0201 3.4647 22.0084 3.69099 21.932H3.68699Z" fill="black" />
            <path d="M5.574 21.3L3.692 21.928C3.46591 22.0032 3.22334 22.0141 2.99144 21.9594C2.75954 21.9046 2.54744 21.7864 2.3789 21.6179C2.21036 21.4495 2.09202 21.2375 2.03711 21.0056C1.9822 20.7737 1.99289 20.5312 2.06799 20.3051L2.696 18.422L5.574 21.3ZM4.13499 14.105L9.891 19.861L19.245 10.507L13.489 4.75098L4.13499 14.105Z" fill="black" />
        </svg>
    </span>
    <!--end::Svg Icon-->
</a>
@endif


@if(isset($editRouteModal))
<a href="javascript:;" class="btn btn-icon btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#editModal" data-toggle="tooltip" title="Редактирай" data-name="{{$editRouteModal}}">
    <!--begin::Svg Icon | path: assets/media/icons/duotune/art/art005.svg-->
    <span class="svg-icon svg-icon-5">
        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none">
            <path opacity="0.3" d="M21.4 8.35303L19.241 10.511L13.485 4.755L15.643 2.59595C16.0248 2.21423 16.5426 1.99988 17.0825 1.99988C17.6224 1.99988 18.1402 2.21423 18.522 2.59595L21.4 5.474C21.7817 5.85581 21.9962 6.37355 21.9962 6.91345C21.9962 7.45335 21.7817 7.97122 21.4 8.35303ZM3.68699 21.932L9.88699 19.865L4.13099 14.109L2.06399 20.309C1.98815 20.5354 1.97703 20.7787 2.03189 21.0111C2.08674 21.2436 2.2054 21.4561 2.37449 21.6248C2.54359 21.7934 2.75641 21.9115 2.989 21.9658C3.22158 22.0201 3.4647 22.0084 3.69099 21.932H3.68699Z" fill="black" />
            <path d="M5.574 21.3L3.692 21.928C3.46591 22.0032 3.22334 22.0141 2.99144 21.9594C2.75954 21.9046 2.54744 21.7864 2.3789 21.6179C2.21036 21.4495 2.09202 21.2375 2.03711 21.0056C1.9822 20.7737 1.99289 20.5312 2.06799 20.3051L2.696 18.422L5.574 21.3ZM4.13499 14.105L9.891 19.861L19.245 10.507L13.489 4.75098L4.13499 14.105Z" fill="black" />
        </svg>
    </span>
    <!--end::Svg Icon-->
</a>
@endif


@if(isset($editModal))
<a href="javascript:;" class="btn btn-icon btn-primary btn-sm edit-form-modal edit_modal_form_btn" data-route="{{$editModal}}" data-post="{{$editModalRoute}}" data-toggle="tooltip" title="Редактирай">
    <!--begin::Svg Icon | path: assets/media/icons/duotune/art/art005.svg-->
    <span class="svg-icon svg-icon-5">
        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none">
            <path opacity="0.3" d="M21.4 8.35303L19.241 10.511L13.485 4.755L15.643 2.59595C16.0248 2.21423 16.5426 1.99988 17.0825 1.99988C17.6224 1.99988 18.1402 2.21423 18.522 2.59595L21.4 5.474C21.7817 5.85581 21.9962 6.37355 21.9962 6.91345C21.9962 7.45335 21.7817 7.97122 21.4 8.35303ZM3.68699 21.932L9.88699 19.865L4.13099 14.109L2.06399 20.309C1.98815 20.5354 1.97703 20.7787 2.03189 21.0111C2.08674 21.2436 2.2054 21.4561 2.37449 21.6248C2.54359 21.7934 2.75641 21.9115 2.989 21.9658C3.22158 22.0201 3.4647 22.0084 3.69099 21.932H3.68699Z" fill="black" />
            <path d="M5.574 21.3L3.692 21.928C3.46591 22.0032 3.22334 22.0141 2.99144 21.9594C2.75954 21.9046 2.54744 21.7864 2.3789 21.6179C2.21036 21.4495 2.09202 21.2375 2.03711 21.0056C1.9822 20.7737 1.99289 20.5312 2.06799 20.3051L2.696 18.422L5.574 21.3ZM4.13499 14.105L9.891 19.861L19.245 10.507L13.489 4.75098L4.13499 14.105Z" fill="black" />
        </svg>
    </span>
    <!--end::Svg Icon-->
</a>
@endif

@if(isset($showModal))
<a href="javascript:;" class="btn btn-icon btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#{{ $showModal }}" data-toggle="tooltip" title="Покажи">
    <!--begin::Svg Icon | path: assets/media/icons/duotune/communication/com003.svg-->
    <span class="svg-icon svg-icon-5">
        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none">
            <path opacity="0.3" d="M2 4V16C2 16.6 2.4 17 3 17H13L16.6 20.6C17.1 21.1 18 20.8 18 20V17H21C21.6 17 22 16.6 22 16V4C22 3.4 21.6 3 21 3H3C2.4 3 2 3.4 2 4Z" fill="black" />
            <path d="M18 9H6C5.4 9 5 8.6 5 8C5 7.4 5.4 7 6 7H18C18.6 7 19 7.4 19 8C19 8.6 18.6 9 18 9ZM16 12C16 11.4 15.6 11 15 11H6C5.4 11 5 11.4 5 12C5 12.6 5.4 13 6 13H15C15.6 13 16 12.6 16 12Z" fill="black" />
        </svg>
    </span>
    <!--end::Svg Icon-->
</a>
@endif
@if(isset($deleteRoute))
<a href="javascript:;" class="btn btn-icon btn-sm btn-danger delete-resource" data-delete-route="{{ $deleteRoute }}" data-row-id="{{ $rowId }}" data-toggle="tooltip" title="Премахни">
    <!--begin::Svg Icon | path: assets/media/icons/duotune/general/gen027.svg-->
    <span class="svg-icon svg-icon-5">
        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none">
            <path d="M5 9C5 8.44772 5.44772 8 6 8H18C18.5523 8 19 8.44772 19 9V18C19 19.6569 17.6569 21 16 21H8C6.34315 21 5 19.6569 5 18V9Z" fill="black" />
            <path opacity="0.5" d="M5 5C5 4.44772 5.44772 4 6 4H18C18.5523 4 19 4.44772 19 5V5C19 5.55228 18.5523 6 18 6H6C5.44772 6 5 5.55228 5 5V5Z" fill="black" />
            <path opacity="0.5" d="M9 4C9 3.44772 9.44772 3 10 3H14C14.5523 3 15 3.44772 15 4V4H9V4Z" fill="black" />
        </svg>
    </span>
    <!--end::Svg Icon-->
</a>
@endif

@if(isset($showModal) && isset($modalBody))
<div class="modal fade" tabindex="-1" id="{{ $showModal }}">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Допълнителна информация</h5>

                <!--begin::Close-->
                <div class="btn btn-icon btn-sm btn-active-light-primary ms-2" data-bs-dismiss="modal" aria-label="Close">
                    <span class="svg-icon svg-icon-2x"></span>
                </div>
                <!--end::Close-->
            </div>

            <div class="modal-body">
                <p>{{ $modalBody }}</p>
            </div>

            <div class="modal-footer">
                <button type="button" class="btn btn-light" data-bs-dismiss="modal">Затвори</button>
            </div>
        </div>
    </div>
</div>
@endif 

@if(isset($addItem))
<a href="javascript:;" class="btn btn-success btn-sm add_item" data-add-route="{{route('admin.orders.add', [$order, $addItem])}}" data-row-id="{{ $rowId }}" @if($addItem->types->count() > 0) data-bs-toggle="" data-colors-route="{{route('admin.products.colors', $addItem)}}" data-sizes-route="{{route('admin.products.sizes', $addItem)}}" data-custom-route="{{route('admin.products.customs', $addItem)}}" @endif>
    <!--begin::Svg Icon | path: assets/media/icons/duotune/arrows/arr013.svg-->
    <span class="svg-icon svg-icon-muted svg-icon-2x"><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none">
            <path opacity="0.3" d="M11 13H7C6.4 13 6 12.6 6 12C6 11.4 6.4 11 7 11H11V13ZM17 11H13V13H17C17.6 13 18 12.6 18 12C18 11.4 17.6 11 17 11Z" fill="black" />
            <path d="M22 12C22 17.5 17.5 22 12 22C6.5 22 2 17.5 2 12C2 6.5 6.5 2 12 2C17.5 2 22 6.5 22 12ZM17 11H13V7C13 6.4 12.6 6 12 6C11.4 6 11 6.4 11 7V11H7C6.4 11 6 11.4 6 12C6 12.6 6.4 13 7 13H11V17C11 17.6 11.4 18 12 18C12.6 18 13 17.6 13 17V13H17C17.6 13 18 12.6 18 12C18 11.4 17.6 11 17 11Z" fill="black" />
        </svg></span>
    <!--end::Svg Icon-->
</a>
@endif
@if(isset($removeItem))
<a href="javascript:;" class="btn btn-danger btn-sm remove_item" data-delete-route="{{route('admin.orders.remove', $removeItem->id)}}" data-row-id="{{ $rowId }}" data-toggle="tooltip" title="Премахни" @if($removeItem->type) data-delete-type="{{ $removeItem->type }}" @endif>
    <!--begin::Svg Icon | path: assets/media/icons/duotune/arrows/arr014.svg-->
    <span class="svg-icon svg-icon-muted svg-icon-2x"><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none">
            <path d="M22 12C22 17.5 17.5 22 12 22C6.5 22 2 17.5 2 12C2 6.5 6.5 2 12 2C17.5 2 22 6.5 22 12ZM18 12C18 11.4 17.6 11 17 11H7C6.4 11 6 11.4 6 12C6 12.6 6.4 13 7 13H17C17.6 13 18 12.6 18 12Z" fill="black" />
        </svg></span>
    <!--end::Svg Icon-->
</a>
@endif