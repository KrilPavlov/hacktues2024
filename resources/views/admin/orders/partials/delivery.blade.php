<div class="card card-flush py-4 flex-row-fluid">
    <div class="card-header">
        <h5 class="modal-title" id="exampleModalLabel">Данни за доставка</h5>
    </div>

    @if(isset($delivery_method))
    <input type="hidden" id="controller_payment_method" value="{{$order->payment}}">
    <input type="hidden" id="controller_delivery_method" value="{{$delivery_method}}">
    <input type="hidden" id="controller_delivery_price" value="{{$order->delivery_price ?? 0}}">
    <input type="hidden" id="controller_courier" value="{{$order->getCourierName()}}">
    <input type="hidden" id="controller_city_id" value="{{isset($order->shipping) ? $order->shipping->city_id : null}}">
    <input type="hidden" id="controller_city_name" value="{{isset($order->shipping) ? $order->shipping->city : null}}">
    <input type="hidden" id="controller_post_code" value="{{isset($order->shipping) ? $order->shipping->zip : null}}">
    <input type="hidden" id="controller_address" value="{{isset($order->shipping) ? $order->shipping->address : null}}">
    <input type="hidden" id="controller_office_id" value="{{$order->getCourierOfficeId() ?? null}}">
    <input type="hidden" id="controller_free_delivery" value="{{$order->free_delivery}}">
    <input type="hidden" id="controller_admin_discount" value="{{$order->getAdminDiscount()}}">
    <!-- <input type="hidden" id="econt_delivery_route" value="{{route('admin.getEcontDeliveryPrice', $order)}}">
    <input type="hidden" id="speedy_delivery_route" value="{{route('admin.getSpeedyDeliveryPrice', $order)}}"> -->
    @else
    <input type="hidden" id="controller_delivery_price" value="0">

    <!-- <input type="hidden" id="econt_delivery_route" value="{{route('admin.getEcontDeliveryPrice')}}">
    <input type="hidden" id="speedy_delivery_route" value="{{route('admin.getSpeedyDeliveryPrice')}}"> -->
    @endif

    <div class="card-body pt-0">
        <div class="row">
            <div class="col">
                <label class="required form-label">Начин на плащане</label>
                <select class="form-select mb-2" name="payment_method" v-model="payment">
                    @foreach($order->getPaymentMethodList() as $key=>$method)
                    @if($key != 3 && $key != 5)
                    <option value="{{$key}}">{{$method}}</option>
                    @endif
                    @endforeach
                </select>
            </div>
            <input type="hidden" id="order_items_route" value="{{route('admin.orders.jsonItems', $order)}}">

            <div class="col">
                <label class="required form-label">Начин на доставка</label>
                <select class="form-select" name="delivery" v-model="delivery_method" id="delivery_method" data-placeholder="Начин на доставка">
                    <optgroup label="Еконт / Спиди">
                        <option value="office">Доставка до офис на куриер</option>
                        <option value="address">Доставка до адрес с куриер</option>
                    </optgroup>
                    <!-- <optgroup label="B2B"> -->
                    <!-- <option value="1">С транспорт на фирма ПАОЛО</option> -->
                    <!-- <option value="2">До склад Димитровград</option> -->
                    <!-- <option value="3">До склад София</option> -->
                    <!-- <option value="5">До склад Пловдив</option> -->
                    <!-- </optgroup> -->
                </select>
            </div>
        </div>
        <div class="row">
            <div class="col" v-if="delivery_method == 'office' || delivery_method == 'address'">
                <label class="required form-label">Куриер</label>
                <select class="form-select mb-2" data-placeholder="Изберете куриер" name="courier" v-model="courier" id="courier">
                    <option value="speedy">Спиди</option>
                    <option value="econt">Еконт</option>
                </select>
            </div>

            <div class="col" v-if="courier && delivery_method == 'address'">
                <label class="required form-label">Населено място</label>
                <select class="form-select" v-model="selected_city" name="city" id="city" data-placeholder="Изберете населено място">
                    @if($order->shipping)<option value="{{ $order->shipping->city_id }}" selected="selected">{{ $order->shipping->city }}</option> @endif
                </select>
                <input type="hidden" name="city_name" v-model="city_name">
                <input type="hidden" name="post_code" v-model="post_code">
            </div>
        </div>

        <div class="col" v-if="delivery_method == 'office'">
            <label class="required form-label">Офис</label>
            <select class="form-select mb-2" data-placeholder="Изберете офис на куриер" name="courier_office" v-model="office" id="office">
                @if($order->shipping) <option value="{{ $order->getCourierOfficeId() }}" selected="selected">{{ $order->shipping->address }}</option> @endif
            </select>
            <input type="hidden" id="office_name" name="office_name" v-model="selected_office">
        </div>


        <div v-if="delivery_method =='address'" class="row gap-5 mb-10">
            <div class="col mb-5">
                <label for="street" class="form-label">Улица &ast;</label>
                <input class="form-control" type="text" name="address" v-model="street">
            </div>

        </div>
        <div class="fv-row flex-row-fluid ">
            <div class="form-check form-check-custom form-check-solid">
                <input id="free_delivery_checkbox" class="form-check-input" type="checkbox" name="free_delivery" v-model="free_delivery" />
                <label for="free_delivery_checkbox" class="form-check-label" for="flexCheckDefault">
                    Безплатна доставка
                </label>
            </div>
        </div>
        <!--end::Card body-->

    </div>
    <!--end::Order details-->
    <div class="card-footer row">
        <div class="col">
            <div class="text-muted fs-7">Доставка:
                <span id="kt_ecommerce_edit_order_total_price" v-if="calculateErrorMessage"> @{{calculateErrorMessage}}</span>
                <span id="kt_ecommerce_edit_order_total_price" v-else> @{{delivery_price}} лв.</span>
                <div id="loadingIndicator" style="display: none;">Изчисляване...</div>

                <input type="hidden" name="delivery_price" v-model="delivery_price">
                <input type="hidden" name="admin_discount" v-model="admin_discount">

            </div>
            <div class="text-muted fs-7"> Тегло:
                <span id="kt_ecommerce_edit_order_total_weight">@{{total_weight}} кг.</span>
            </div>
            <div class="fw-bolder fs-4">Крайна сума:
                <span id="kt_ecommerce_edit_order_final_price">@{{final_price_dual}}</span>
            </div>
        </div>
        @if(isset($fast_order))
        <div class="card shadow-sm col">
            <div class="card-header">
                <h3 class="card-title">Адрес посочен в бързата поръчка:</h3>
            </div>
            <div class="card-body">
                {{$fast_order->address}}
            </div>
        </div>
        @endif
    </div>
</div>