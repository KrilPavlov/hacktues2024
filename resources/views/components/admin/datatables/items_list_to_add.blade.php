@if(isset($addItem))
<div class="d-flex align-items-center" data-kt-ecommerce-edit-order-filter="product" data-kt-ecommerce-edit-order-id="product_1">
    <!--begin::Thumbnail-->
    <a href="{{route('admin.products.edit', $addItem)}}" class="symbol symbol-50px">
        <span class="symbol-label" style="background-image:url({{$addItem->getImagePath('Small')}});"></span>
    </a>
    <!--end::Thumbnail-->
    <div class="row d-flex">
        <a href="{{route('admin.products.edit', $addItem)}}" class="text-gray-800 text-hover-primary fs-5 fw-bolder">{{$addItem->name}}</a>
        <table class="table table-striped gy-7 gs-5 mt-0">
            <tbody>
                <tr>
                    <td>
                        <!--begin::Title-->
                        <div class="col">
                            <div class="fw-bold fs-7">Цена:
                                <span data-kt-ecommerce-edit-order-filter="price">{{$addItem->getFinalPrice()}} лв.</span>
                            </div>
                            <!--end::Price-->
                            <!--begin::SKU-->
                            <div class="text-danger fs-7">Артикул номер: {{$addItem->code}}</div>
                            @if(isset($visibility))
                            <div class="text-danger fs-7">Видимост: {{$visibility}}</div>
                            @endif
                            @if(isset($options_arr) && count($options_arr) > 0)
                            @foreach($options_arr as $option)
                            <div class="text-danger fs-7">{{(strstr($option->value, '#') ? "Цвят" : $option->value)}}: {{$option->name}}</div>
                            @endforeach
                            @endif
                            <a href="{{route('items.show', $addItem)}}" target="blank" class="text-danger fs-7">Виж продукта ТУК
                        </div>
                    </td>

                    <td>
                        <div class="col">
                            @if(isset($warehouse))

                            <div class="fw-bold fs-7">{{$warehouse[0]}}
                                <span data-kt-ecommerce-edit-order-filter="price"><b>{{$warehouse[1]}}</b></span>
                            </div>

                            <div class="fw-bold fs-7">{{$warehouse[2]}}
                                <span data-kt-ecommerce-edit-order-filter="price"><b>{{$warehouse[3]}}</b></span>
                            </div>

                            <div class="fw-bold fs-7">{{$warehouse[4]}}
                                <span data-kt-ecommerce-edit-order-filter="price"><b>{{$warehouse[5]}}</b></span>
                            </div>

                            <div class="fw-bold fs-7">{{$warehouse[6]}}
                                <span data-kt-ecommerce-edit-order-filter="price"><b>{{$warehouse[7]}}</b></span>
                            </div>
                            @endif
                            @php
                                $synced_at = $addItem->getSyncedAt();
                            @endphp
                            @if($synced_at)
                            <div class="fw-bold fs-7">Синхронизирано на:
                                <span data-kt-ecommerce-edit-order-filter="price"><b>{{$synced_at}}</b></span>
                            </div>
                            @endif
                        </div>
                    </td>
                </tr>
            </tbody>
        </table>
    </div>
</div>
@endif

@if(isset($customer))
<p class="text-gray-800 text-hover-primary fs-5 fw-bolder">{{$customer->name}}</p>
<div class="fw-bold fs-7">Email:
    <span data-kt-ecommerce-edit-order-filter="email">{{$customer->email}}</span>
</div>
<div class="fw-bold fs-7">Телефон:
    <span data-kt-ecommerce-edit-order-filter="email">{{$customer->phone}}</span>
</div>
<div class="text-danger fs-7">Адрес: {{$customer->address}}</div>
@endif

@if(isset($adminNote))
<textarea id="fast_order_admin_note" data-route="{{route('admin.fast_orders.admin_note', $adminNote)}}" class="form-control fast_order_admin_note" data-kt-autosize="true" oninput="addNote(this)">{{$adminNote->text}}</textarea>
@endif