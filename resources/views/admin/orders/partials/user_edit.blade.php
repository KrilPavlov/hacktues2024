<div class="card card-flush py-4 flex-row-fluid">
    <!--begin::Card header-->
    <div class="card-header">
        <div class="card-title">
            <h2>Данни на клиента</h2>
        </div>
    </div>
    <!--end::Card header-->
    <!--begin::Card body-->
    <div class="card-body pt-0">
        <div class="table-responsive">
            <!--begin::Table-->
            <table class="table align-middle table-row-bordered mb-0 fs-6 gy-5 min-w-300px">
                <!--begin::Table body-->
                <tbody class="fw-bold text-gray-600">
                    <!--begin::Customer name-->
                    <tr>
                        <td class="text-muted">
                            <div class="d-flex align-items-center">
                                <!--begin::Svg Icon | path: icons/duotune/communication/com006.svg-->
                                <span class="svg-icon svg-icon-2 me-2">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none">
                                        <path opacity="0.3" d="M22 12C22 17.5 17.5 22 12 22C6.5 22 2 17.5 2 12C2 6.5 6.5 2 12 2C17.5 2 22 6.5 22 12ZM12 7C10.3 7 9 8.3 9 10C9 11.7 10.3 13 12 13C13.7 13 15 11.7 15 10C15 8.3 13.7 7 12 7Z" fill="black" />
                                        <path d="M12 22C14.6 22 17 21 18.7 19.4C17.9 16.9 15.2 15 12 15C8.8 15 6.09999 16.9 5.29999 19.4C6.99999 21 9.4 22 12 22Z" fill="black" />
                                    </svg>
                                </span>
                                <!--end::Svg Icon-->Клиент
                            </div>
                        </td>
                        <td class="fw-bolder text-end">
                            <div class="d-flex align-items-center justify-content-end">
                                <!--begin:: Avatar -->
                                <p class="text-gray-600 text-hover-primary">@if($order->orderUser) {{$order->orderUser->getFullName()}} @endif</p>
                                <!--end::Name-->
                            </div>
                        </td>
                    </tr>
                    <!--end::Customer name-->
                    <!--begin::Customer email-->
                    <tr>
                        <td class="text-muted">
                            <div class="d-flex align-items-center">
                                <!--begin::Svg Icon | path: icons/duotune/communication/com011.svg-->
                                <span class="svg-icon svg-icon-2 me-2">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none">
                                        <path opacity="0.3" d="M21 19H3C2.4 19 2 18.6 2 18V6C2 5.4 2.4 5 3 5H21C21.6 5 22 5.4 22 6V18C22 18.6 21.6 19 21 19Z" fill="black" />
                                        <path d="M21 5H2.99999C2.69999 5 2.49999 5.10005 2.29999 5.30005L11.2 13.3C11.7 13.7 12.4 13.7 12.8 13.3L21.7 5.30005C21.5 5.10005 21.3 5 21 5Z" fill="black" />
                                    </svg>
                                </span>
                                <!--end::Svg Icon-->Email
                            </div>
                        </td>
                        <td class="fw-bolder text-end">
                            <a href="../../demo1/dist/apps/user-management/users/view.html" class="text-gray-600 text-hover-primary">@if($order->orderUser){{$order->orderUser->email}} @endif</a>
                        </td>
                    </tr>
                    <!--end::Payment method-->
                    <!--begin::Date-->
                    <tr>
                        <td class="text-muted">
                            <div class="d-flex align-items-center">
                                <!--begin::Svg Icon | path: icons/duotune/electronics/elc003.svg-->
                                <span class="svg-icon svg-icon-2 me-2">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none">
                                        <path d="M5 20H19V21C19 21.6 18.6 22 18 22H6C5.4 22 5 21.6 5 21V20ZM19 3C19 2.4 18.6 2 18 2H6C5.4 2 5 2.4 5 3V4H19V3Z" fill="black" />
                                        <path opacity="0.3" d="M19 4H5V20H19V4Z" fill="black" />
                                    </svg>
                                </span>
                                <!--end::Svg Icon-->Тел. номер
                            </div>
                        </td>
                        <td class="fw-bolder text-end">@if($order->orderUser) {{$order->orderUser->phone}} @endif</td>
                    </tr>
                    <tr>
                        <td class="text-muted">
                            <div class="d-flex align-items-center">
                                <!--begin::Svg Icon | path: icons/duotune/electronics/elc003.svg-->
                                <span class="svg-icon svg-icon-2 me-2">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none">
                                        <path d="M5 20H19V21C19 21.6 18.6 22 18 22H6C5.4 22 5 21.6 5 21V20ZM19 3C19 2.4 18.6 2 18 2H6C5.4 2 5 2.4 5 3V4H19V3Z" fill="black" />
                                        <path opacity="0.3" d="M19 4H5V20H19V4Z" fill="black" />
                                    </svg>
                                </span>
                                <!--end::Svg Icon-->Всички поръчки
                            </div>
                        </td>
                        <td class="fw-bolder text-end">@if($order->orderUser) {{$order->orderUser->getAllOrdersCount()}} @endif</td>
                    </tr>
                    <!--end::Date-->
                </tbody>
                <!--end::Table body-->
            </table>
            <!--end::Table-->
        </div>
    </div>
    <!--end::Card body-->
    <div class="card-footer">
        <button type="button" class="btn btn-light-primary btn-sm" @click="showUserModal">Редактирай поръчката</button>
    </div>
</div>

<div class="modal fade" id="user_modal" data-backdrop="static" tabindex="-1" role="dialog" aria-labelledby="staticBackdrop" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLabel">Редактиране на клиент</h5>
            </div>
            <div class="modal-body">
                <div class="form-group row">
                    <div class="col-lg-6">
                        <label class="col-form-label col-lg-10 col-sm-12">Име и фамилия*:</label>
                        <input type="text" id="names" name="names" class="form-control" value="{{$order->orderUser->getFullName()}}" placeholder="Пр. Иван Иванов" required>
                        <span class="form-text text-muted">Въведете име и фамилия</span>
                    </div>
                    <div class="col-lg-6">
                        <label class="col-form-label col-lg-10 col-sm-12">Имейл:</label>
                        <input type="email" id="email" name="email" class="form-control" value="{{$order->orderUser->email}}" required>
                    </div>
                </div>
                <div class="form-group row">
                    <div class="col-lg-6">
                        <label class="col-form-label col-lg-10 col-sm-12">Тел. номер*:</label>
                        <input type="text" id="phone" name="phone" class="form-control" value="{{$order->orderUser->phone}}" required>
                        <input type="hidden" id="user_edit_route" value="{{route('admin.orders.user_edit')}}">
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" id="user_modal_close" class="btn btn-light-primary font-weight-bold" @click="closeUserModal">Затвори</button>
                <button type="button" id="user_modal_store" class="btn btn-primary font-weight-bold" @click="submitUserModal">Запази</button>
            </div>
        </div>
    </div>
</div>