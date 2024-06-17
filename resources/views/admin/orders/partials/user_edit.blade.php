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
        <div class="row">
            <button type="button" class="btn btn-primary btn-sm mb-5" @click="showUserModal">Редактирай потребител</button>
            @if(!$order->getInvData())
            <button type="button" class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#invoice_form">
                Добавяне на данни за фактура
            </button>
            @endif
        </div>
    </div>
</div>

@if($order->getInvData())
<div class="card card-flush py-4 flex-row-fluid">
    <!--begin::Card header-->
    <div class="card-header">
        <div class="card-title">
            <h2>Данни за фактура</h2>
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
                    <!--begin::Invoice-->
                    <tr>
                        <td class="text-muted">
                            <div class="d-flex align-items-center">
                                <!--begin::Svg Icon | path: icons/duotune/ecommerce/ecm008.svg-->
                                <span class="svg-icon svg-icon-2 me-2">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none">
                                        <path opacity="0.3" d="M18 21.6C16.3 21.6 15 20.3 15 18.6V2.50001C15 2.20001 14.6 1.99996 14.3 2.19996L13 3.59999L11.7 2.3C11.3 1.9 10.7 1.9 10.3 2.3L9 3.59999L7.70001 2.3C7.30001 1.9 6.69999 1.9 6.29999 2.3L5 3.59999L3.70001 2.3C3.50001 2.1 3 2.20001 3 3.50001V18.6C3 20.3 4.3 21.6 6 21.6H18Z" fill="black" />
                                        <path d="M12 12.6H11C10.4 12.6 10 12.2 10 11.6C10 11 10.4 10.6 11 10.6H12C12.6 10.6 13 11 13 11.6C13 12.2 12.6 12.6 12 12.6ZM9 11.6C9 11 8.6 10.6 8 10.6H6C5.4 10.6 5 11 5 11.6C5 12.2 5.4 12.6 6 12.6H8C8.6 12.6 9 12.2 9 11.6ZM9 7.59998C9 6.99998 8.6 6.59998 8 6.59998H6C5.4 6.59998 5 6.99998 5 7.59998C5 8.19998 5.4 8.59998 6 8.59998H8C8.6 8.59998 9 8.19998 9 7.59998ZM13 7.59998C13 6.99998 12.6 6.59998 12 6.59998H11C10.4 6.59998 10 6.99998 10 7.59998C10 8.19998 10.4 8.59998 11 8.59998H12C12.6 8.59998 13 8.19998 13 7.59998ZM13 15.6C13 15 12.6 14.6 12 14.6H10C9.4 14.6 9 15 9 15.6C9 16.2 9.4 16.6 10 16.6H12C12.6 16.6 13 16.2 13 15.6Z" fill="black" />
                                        <path d="M15 18.6C15 20.3 16.3 21.6 18 21.6C19.7 21.6 21 20.3 21 18.6V12.5C21 12.2 20.6 12 20.3 12.2L19 13.6L17.7 12.3C17.3 11.9 16.7 11.9 16.3 12.3L15 13.6V18.6Z" fill="black" />
                                    </svg>
                                </span>
                                <!--end::Svg Icon-->Фирма
                            </div>
                        </td>
                        <td class="fw-bolder text-end">
                            <p class="text-gray-600 text-hover-primary">{{$order->getInvData()->company}}</p>
                        </td>
                    </tr>
                    <!--end::Invoice-->
                    <!--begin::Shipping-->
                    <tr>
                        <td class="text-muted">
                            <div class="d-flex align-items-center">
                                <!--begin::Svg Icon | path: icons/duotune/ecommerce/ecm006.svg-->
                                <span class="svg-icon svg-icon-2 me-2">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none">
                                        <path opacity="0.3" d="M18 21.6C16.3 21.6 15 20.3 15 18.6V2.50001C15 2.20001 14.6 1.99996 14.3 2.19996L13 3.59999L11.7 2.3C11.3 1.9 10.7 1.9 10.3 2.3L9 3.59999L7.70001 2.3C7.30001 1.9 6.69999 1.9 6.29999 2.3L5 3.59999L3.70001 2.3C3.50001 2.1 3 2.20001 3 3.50001V18.6C3 20.3 4.3 21.6 6 21.6H18Z" fill="black" />
                                        <path d="M12 12.6H11C10.4 12.6 10 12.2 10 11.6C10 11 10.4 10.6 11 10.6H12C12.6 10.6 13 11 13 11.6C13 12.2 12.6 12.6 12 12.6ZM9 11.6C9 11 8.6 10.6 8 10.6H6C5.4 10.6 5 11 5 11.6C5 12.2 5.4 12.6 6 12.6H8C8.6 12.6 9 12.2 9 11.6ZM9 7.59998C9 6.99998 8.6 6.59998 8 6.59998H6C5.4 6.59998 5 6.99998 5 7.59998C5 8.19998 5.4 8.59998 6 8.59998H8C8.6 8.59998 9 8.19998 9 7.59998ZM13 7.59998C13 6.99998 12.6 6.59998 12 6.59998H11C10.4 6.59998 10 6.99998 10 7.59998C10 8.19998 10.4 8.59998 11 8.59998H12C12.6 8.59998 13 8.19998 13 7.59998ZM13 15.6C13 15 12.6 14.6 12 14.6H10C9.4 14.6 9 15 9 15.6C9 16.2 9.4 16.6 10 16.6H12C12.6 16.6 13 16.2 13 15.6Z" fill="black" />
                                        <path d="M15 18.6C15 20.3 16.3 21.6 18 21.6C19.7 21.6 21 20.3 21 18.6V12.5C21 12.2 20.6 12 20.3 12.2L19 13.6L17.7 12.3C17.3 11.9 16.7 11.9 16.3 12.3L15 13.6V18.6Z" fill="black" />
                                    </svg>
                                </span>
                                <!--end::Svg Icon-->Булстат
                            </div>
                        </td>
                        <td class="fw-bolder text-end">
                            <p class="text-gray-600 text-hover-primary">{{$order->getInvData()->vat}}</p>
                        </td>
                    </tr>
                    <!--end::Shipping-->
                    <!--begin::Rewards-->
                    <tr>
                        <td class="text-muted">
                            <div class="d-flex align-items-center">
                                <!--begin::Svg Icon | path: icons/duotune/ecommerce/ecm011.svg-->
                                <span class="svg-icon svg-icon-2 me-2">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none">
                                        <path d="M20 8H16C15.4 8 15 8.4 15 9V16H10V17C10 17.6 10.4 18 11 18H16C16 16.9 16.9 16 18 16C19.1 16 20 16.9 20 18H21C21.6 18 22 17.6 22 17V13L20 8Z" fill="black" />
                                        <path opacity="0.3" d="M20 18C20 19.1 19.1 20 18 20C16.9 20 16 19.1 16 18C16 16.9 16.9 16 18 16C19.1 16 20 16.9 20 18ZM15 4C15 3.4 14.6 3 14 3H3C2.4 3 2 3.4 2 4V13C2 13.6 2.4 14 3 14H15V4ZM6 16C4.9 16 4 16.9 4 18C4 19.1 4.9 20 6 20C7.1 20 8 19.1 8 18C8 16.9 7.1 16 6 16Z" fill="black" />
                                    </svg>
                                </span>
                                <!--end::Svg Icon-->Адрес:
                            </div>
                        </td>
                        <td class="fw-bolder text-end">{{$order->getInvData()->city}}, {{$order->getInvData()->zip}} , {{$order->getInvData()->address}}</td>
                    </tr>
                    <!--end::Rewards-->
                </tbody>
                <!--end::Table body-->
            </table>
            <!--end::Table-->
        </div>
    </div>
    <!--end::Card body-->
    <div class="card-footer">
        <div class="row">
            <button type="button" class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#invoice_form">
                Редактиране на фактура
            </button>
        </div>
    </div>
</div>
@endif

<div class="modal fade" id="user_modal" data-backdrop="static" tabindex="-1" role="dialog" aria-labelledby="staticBackdrop" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLabel">Редактиране на клиент</h5>
            </div>
            <div class="modal-body">
                <div class="form-group row">
                    <div class="col-lg-6">
                        <label class="col-form-label col-lg-10 col-sm-12">Име*:</label>
                        <input type="text" id="name" name="name" class="form-control" @if($order->orderUser) value="{{$order->orderUser->name}}" @endif placeholder="Пр. Доц. Иван или Иван" required>
                        <span class="form-text text-muted">Въведете първото име на клиента</span>
                    </div>
                    <div class="col-lg-6">
                        <label class="col-form-label col-lg-10 col-sm-12">Фамилия*:</label>
                        <input type="text" id="surname" name="surname" class="form-control" @if($order->orderUser) value="{{$order->orderUser->surname}}" @endif placeholder="Пр. Иванов" required>
                        <span class="form-text text-muted">Въведете фамилията на клиента</span>
                    </div>
                    <div class="col-lg-6">
                        <label class="col-form-label col-lg-10 col-sm-12">Имейл:</label>
                        <input type="email" id="email" name="email" class="form-control" @if($order->orderUser) value="{{$order->orderUser->email}}" @endif required>
                    </div>
                    <div class="col-lg-6">
                        <label class="col-form-label col-lg-10 col-sm-12">Тел. номер*:</label>
                        <input type="text" id="phone" name="phone" class="form-control" @if($order->orderUser) value="{{$order->orderUser->phone}}" @endif required>
                        <input type="hidden" id="user_submit_route" value="{{route('admin.orders.user_edit')}}">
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