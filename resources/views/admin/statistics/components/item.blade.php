<div class="d-flex align-items-center" data-kt-ecommerce-edit-order-filter="product" data-kt-ecommerce-edit-order-id="product_1">
    <!--begin::Thumbnail-->
    <a href="{{route('admin.products.edit', $addItem)}}" class="symbol symbol-50px">
        <span class="symbol-label" style="background-image:url({{$addItem->getImagePath('Small')}});"></span>
    </a>
    <!--end::Thumbnail-->
    <div class="ms-5">
        <!--begin::Title-->
        <a href="{{route('admin.products.edit', $addItem)}}" class="text-gray-800 text-hover-primary fs-5 fw-bolder">{{$addItem->name}}</a>
        <!--end::Title-->
        <div class="text-muted fs-7">Артикул номер: {{$addItem->code}}</div>
        <a href="{{route('items.show', $addItem)}}" target="blank" class="text-muted fs-7">Виж продукта ТУК
    </div>
    <!--end::SKU-->
</div>
</div>