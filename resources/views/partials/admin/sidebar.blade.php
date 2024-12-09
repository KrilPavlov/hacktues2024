<!--begin::Aside-->
<div id="kt_aside" class="aside aside-dark aside-hoverable" data-kt-drawer="true" data-kt-drawer-name="aside" data-kt-drawer-activate="{default: true, lg: false}" data-kt-drawer-overlay="true" data-kt-drawer-width="{default:'200px', '300px': '250px'}" data-kt-drawer-direction="start" data-kt-drawer-toggle="#kt_aside_mobile_toggle">
    <!--begin::Brand-->
    <div class="aside-logo flex-column-auto" id="kt_aside_logo" style="background-color:white;">
        <!--begin::Logo-->
        <a href="{{ route('home') }}">
            <img alt="Logo" src="{{ asset('images/maxauto.png') }}" class="h-25px logo" />
        </a>
        <!--end::Logo-->
        <!--begin::Aside toggler-->
        <div id="kt_aside_toggle" class="btn btn-icon w-auto px-0 btn-active-color-primary aside-toggle" data-kt-toggle="true" data-kt-toggle-state="active" data-kt-toggle-target="body" data-kt-toggle-name="aside-minimize">
            <!--begin::Svg Icon | path: icons/duotune/arrows/arr079.svg-->
            <span class="svg-icon svg-icon-1 rotate-180">
                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none">
                    <path opacity="0.5" d="M14.2657 11.4343L18.45 7.25C18.8642 6.83579 18.8642 6.16421 18.45 5.75C18.0358 5.33579 17.3642 5.33579 16.95 5.75L11.4071 11.2929C11.0166 11.6834 11.0166 12.3166 11.4071 12.7071L16.95 18.25C17.3642 18.6642 18.0358 18.6642 18.45 18.25C18.8642 17.8358 18.8642 17.1642 18.45 16.75L14.2657 12.5657C13.9533 12.2533 13.9533 11.7467 14.2657 11.4343Z" fill="black" />
                    <path d="M8.2657 11.4343L12.45 7.25C12.8642 6.83579 12.8642 6.16421 12.45 5.75C12.0358 5.33579 11.3642 5.33579 10.95 5.75L5.40712 11.2929C5.01659 11.6834 5.01659 12.3166 5.40712 12.7071L10.95 18.25C11.3642 18.6642 12.0358 18.6642 12.45 18.25C12.8642 17.8358 12.8642 17.1642 12.45 16.75L8.2657 12.5657C7.95328 12.2533 7.95328 11.7467 8.2657 11.4343Z" fill="black" />
                </svg>
            </span>
            <!--end::Svg Icon-->
        </div>
        <!--end::Aside toggler-->
    </div>
    <!--end::Brand-->
    <!--begin::Aside menu-->
    <div class="aside-menu flex-column-fluid">
        <!--begin::Aside Menu-->
        <div class="hover-scroll-overlay-y my-5 my-lg-5" id="kt_aside_menu_wrapper" data-kt-scroll="true" data-kt-scroll-activate="{default: false, lg: true}" data-kt-scroll-height="auto" data-kt-scroll-dependencies="#kt_aside_logo, #kt_aside_footer" data-kt-scroll-wrappers="#kt_aside_menu" data-kt-scroll-offset="0">
            <!--begin::Menu-->
            @if(Auth::user()->hasPermission('shop'))
            <div class="menu menu-column menu-title-white-800 menu-state-title-primary menu-state-icon-primary menu-state-bullet-primary menu-arrow-gray-500" id="#kt_aside_menu" data-kt-menu="true" data-kt-menu-expand="false">
                <div class="menu-item">
                    <div class="menu-content pt-0 pb-2">
                        <span class="menu-section text-uppercase fs-30 ls-1 font-weight-bold" style="font-size: 16px;">Магазин</span>
                    </div>
                </div>

                @component('components.admin.sidebar.link', ['icon' => getSvgIcon('assets/media/icons/duotune/ecommerce/ecm002.svg', 'svg-icon svg-icon-2'), 'route' => route('admin.products.index'), 'active' => request()->is('admin/products*')])
                Продукти
                @endcomponent
                @component('components.admin.sidebar.link', ['icon' => getSvgIcon('assets/media/icons/duotune/layouts/lay008.svg', 'svg-icon svg-icon-2'), 'route' => route('admin.category_types.index'), 'active' => request()->is('admin/category_types*')])
                Тип категории
                @endcomponent
                @component('components.admin.sidebar.link', ['icon' => getSvgIcon('assets/media/icons/duotune/layouts/lay008.svg', 'svg-icon svg-icon-2'), 'route' => route('admin.categories.index'), 'active' => request()->is('admin/categories*')])
                Категории
                @endcomponent
                @component('components.admin.sidebar.link', ['icon' => getSvgIcon('assets/media/icons/duotune/layouts/lay008.svg', 'svg-icon svg-icon-2'), 'route' => route('admin.free-delivery.index'), 'active' => request()->is('admin/free-delivery*')])
                Безплатна доставка
                @endcomponent

                <div data-kt-menu-trigger="click" class="menu-item {{ (request()->is('admin/manufacturers*') || request()->is('admin/brand-model*') || request()->is('admin/model-year*') )? 'show' : '' }} menu-accordion">
                    <span class="menu-link {{ (request()->is('admin/manufacturers*') || request()->is('admin/brand-model*') || request()->is('admin/model-year*') )? 'active' : '' }}">
                        <span class="menu-icon">
                            <!--begin::Svg Icon | path: icons/duotune/general/gen025.svg-->
                            <span class="svg-icon svg-icon-muted svg-icon-2"><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none">
                                    <path d="M8 18L10 14L9.60001 13.2C9.30001 12.6 9.69999 12 10.4 12H13.7C14.3 12 14.7 12.7 14.5 13.2L14 14L16 18H8ZM6 6H4V8H6V6ZM7 11C7 11.6 7.4 12 8 12C8.6 12 9 11.6 9 11V10H7V11ZM10 6V8H20V6H10Z" fill="black" />
                                    <path opacity="0.3" d="M21 22H3C2.4 22 2 21.6 2 21V3C2 2.4 2.4 2 3 2H21C21.6 2 22 2.4 22 3V21C22 21.6 21.6 22 21 22ZM20 4H4V18H20V4ZM10 9V6H6V9C6 9.6 6.4 10 7 10H9C9.6 10 10 9.6 10 9Z" fill="black" />
                                </svg></span>
                            <!--end::Svg Icon-->
                        </span>
                        <span class="menu-title" style="font-size: 15px;">Производители</span>
                        <span class="menu-arrow"></span>
                    </span>
                    <div class="menu-sub menu-sub-accordion menu-active-bg">
                        <div class="menu-item">
                            <a class="menu-link {{request()->is('admin/manufacturers*') ? 'active' : ''}}" href="{{route('admin.manufacturers.index')}}">
                                <span class="menu-bullet">
                                    <span class="bullet bullet-dot"></span>
                                </span>
                                <span class="menu-title">Марки</span>
                            </a>
                        </div>
                        <div class="menu-item">
                            <a class="menu-link {{request()->is('admin/brand-model*') ? 'active' : ''}}" href="{{route('admin.brand-model.index')}}">
                                <span class="menu-bullet">
                                    <span class="bullet bullet-dot"></span>
                                </span>
                                <span class="menu-title">Модели</span>
                            </a>
                        </div>
                        <div class="menu-item">
                            <a class="menu-link {{request()->is('admin/model-year*') ? 'active' : ''}}" href="{{route('admin.model-year.index')}}">
                                <span class="menu-bullet">
                                    <span class="bullet bullet-dot"></span>
                                </span>
                                <span class="menu-title">Модели - години</span>
                            </a>
                        </div>

                    </div>
                </div>

                <div class="d-flex align-items-center position-relative">
                    @component('components.admin.sidebar.link', ['icon' => getSvgIcon('assets/media/icons/duotune/ecommerce/ecm001.svg', 'svg-icon svg-icon-2'), 'route' => route('admin.orders.index'), 'active' => request()->is('admin/orders*')])
                    Поръчки @if($new_orders_count)<span class="ms-2 badge badge-danger">{{$new_orders_count}}</span>@endif
                    @endcomponent
                </div>
                <div class="d-flex align-items-center position-relative">

                    @component('components.admin.sidebar.link', ['icon' => getSvgIcon('assets/media/icons/duotune/ecommerce/ecm001.svg', 'svg-icon svg-icon-2'), 'route' => route('admin.fast_orders.index'), 'active' => request()->is('admin/fast_orders*')])
                    Бързи поръчки @if($new_fast_orders_count)
                    <span class="ms-2 badge badge-danger">{{$new_fast_orders_count}}</span>
                    @endif
                    @endcomponent

                </div>
                <div class="d-flex align-items-center position-relative">
                    @component('components.admin.sidebar.link', ['icon' => getSvgIcon('assets/media/icons/duotune/communication/com010.svg', 'svg-icon svg-icon-2'), 'route' => route('admin.returns.index'), 'active' => request()->is('admin/returns*')])
                    Заявки за връщане
                    @endcomponent
                </div>

                <div class="menu-item">
                    <div class="menu-content">
                        <div class="separator mx-1 my-4"></div>
                    </div>
                </div>
                <!--                <div class="menu-item">
                    <a class="menu-link" href="javascrpit:;">
                        <span class="menu-icon">
                            &lt;!&ndash;begin::Svg Icon | path: icons/duotune/coding/cod003.svg&ndash;&gt;
                            <span class="svg-icon svg-icon-2">
                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none">
                                    <path d="M16.95 18.9688C16.75 18.9688 16.55 18.8688 16.35 18.7688C15.85 18.4688 15.75 17.8688 16.05 17.3688L19.65 11.9688L16.05 6.56876C15.75 6.06876 15.85 5.46873 16.35 5.16873C16.85 4.86873 17.45 4.96878 17.75 5.46878L21.75 11.4688C21.95 11.7688 21.95 12.2688 21.75 12.5688L17.75 18.5688C17.55 18.7688 17.25 18.9688 16.95 18.9688ZM7.55001 18.7688C8.05001 18.4688 8.15 17.8688 7.85 17.3688L4.25001 11.9688L7.85 6.56876C8.15 6.06876 8.05001 5.46873 7.55001 5.16873C7.05001 4.86873 6.45 4.96878 6.15 5.46878L2.15 11.4688C1.95 11.7688 1.95 12.2688 2.15 12.5688L6.15 18.5688C6.35 18.8688 6.65 18.9688 6.95 18.9688C7.15 18.9688 7.35001 18.8688 7.55001 18.7688Z" fill="black" />
                                    <path opacity="0.3" d="M10.45 18.9687C10.35 18.9687 10.25 18.9687 10.25 18.9687C9.75 18.8687 9.35 18.2688 9.55 17.7688L12.55 5.76878C12.65 5.26878 13.25 4.8687 13.75 5.0687C14.25 5.1687 14.65 5.76878 14.45 6.26878L11.45 18.2688C11.35 18.6688 10.85 18.9687 10.45 18.9687Z" fill="black" />
                                </svg>
                            </span>
                            &lt;!&ndash;end::Svg Icon&ndash;&gt;
                        </span>
                        <span class="menu-title">Версия {{ config('cms.version') }}</span>
                    </a>
                </div>-->
            </div>
            @endif

            @if(Auth::user()->hasPermission('marketing'))

            <div class="menu menu-column menu-title-gray-800 menu-state-title-primary menu-state-icon-primary menu-state-bullet-primary menu-arrow-gray-500" id="#kt_aside_menu" data-kt-menu="true" data-kt-menu-expand="false">
                <div class="menu-item">
                    <div class="menu-content pt-0 pb-2">
                        <span class="menu-section text-uppercase fs-30 ls-1 font-weight-bold" style="font-size: 16px;">Маркетинг</span>
                    </div>
                </div>
                @component('components.admin.sidebar.link', ['icon' => getSvgIcon('assets/media/icons/duotune/graphs/gra003.svg', 'svg-icon svg-icon-2'), 'route' => route('admin.statistics.index'), 'active' => request()->is('admin/statistics*')])
                Анализ
                @endcomponent
                @component('components.admin.sidebar.link', ['icon' => getSvgIcon('assets/media/icons/duotune/layouts/lay010.svg', 'svg-icon svg-icon-2 svg-icon-secondary'), 'route' => route('admin.banners.index'), 'active' => request()->is('admin/banners*')])
                Банери
                @endcomponent
                @component('components.admin.sidebar.link', ['icon' => getSvgIcon('assets/media/icons/duotune/layouts/slider.svg', 'svg-icon svg-icon-2 svg-icon-muted'), 'route' => route('admin.sliders.index'), 'active' => request()->is('admin/slider*')])
                Слайдър
                @endcomponent
                @component('components.admin.sidebar.link', ['icon' => getSvgIcon('assets/media/icons/duotune/layouts/product-slider.svg', 'svg-icon svg-icon-2 svg-icon-muted'), 'route' => route('admin.product-sliders.index'), 'active' => request()->is('admin/product-sliders*')])
                Продукти слайдър
                @endcomponent
                @component('components.admin.sidebar.link', ['icon' => getSvgIcon('assets/media/icons/duotune/ecommerce/ecm011.svg', 'svg-icon svg-icon-2'), 'route' => route('admin.discounts.index'), 'active' => request()->is('admin/discounts*')])
                Отстъпки
                @endcomponent
                @component('components.admin.sidebar.link', ['icon' => getSvgIcon('assets/media/icons/duotune/communication/com012.svg', 'svg-icon svg-icon-2'), 'route' => route('admin.messages.index'), 'active' => request()->is('admin/messages*')])
                Съобщения
                @endcomponent
                @component('components.admin.sidebar.link', ['icon' => getSvgIcon('assets/media/icons/duotune/ecommerce/ecm011.svg', 'svg-icon svg-icon-2'), 'route' => route('admin.black-friday.edit'), 'active' => request()->is('admin/black-friday*')])
                    Черен петък
                @endcomponent
                <div class="menu-item">
                    <div class="menu-content">
                        <div class="separator mx-1 my-4"></div>
                    </div>
                </div>
            </div>
            @endif

            @if(Auth::user()->hasPermission('content'))

            <div class="menu menu-column menu-title-gray-800 menu-state-title-primary menu-state-icon-primary menu-state-bullet-primary menu-arrow-gray-500" id="#kt_aside_menu" data-kt-menu="true" data-kt-menu-expand="false">
                <div class="menu-item">
                    <div class="menu-content pt-0 pb-2">
                        <span class="menu-section text-uppercase fs-30 ls-1 font-weight-bold" style="font-size: 16px;">Съдържание</span>
                    </div>
                </div>
                @component('components.admin.sidebar.link', ['icon' => getSvgIcon('assets/media/icons/duotune/files/fil001.svg', 'svg-icon svg-icon-2 svg-icon-secondary'), 'route' => route('admin.blog-posts.index'), 'active' => request()->is('admin/blog-post*')])
                Блог
                @endcomponent
                @component('components.admin.sidebar.link', ['icon' => getSvgIcon('assets/media/icons/duotune/files/fil003.svg', 'svg-icon svg-icon-2 svg-icon-muted'), 'route' => route('admin.pages.index'), 'active' => request()->is('admin/pages*')])
                Страници
                @endcomponent
                @component('components.admin.sidebar.link', ['icon' => getSvgIcon('assets/media/icons/duotune/files/fil003.svg', 'svg-icon svg-icon-2 svg-icon-muted'), 'route' => route('admin.hidden-pages.index'), 'active' => request()->is('admin/hidden-pages*')])
                Скрити страници
                @endcomponent
                @component('components.admin.sidebar.link', ['icon' => getSvgIcon('assets/media/icons/duotune/general/gen046.svg', 'svg-icon svg-icon-2 svg-icon-muted'), 'route' => route('admin.faqs.index'), 'active' => request()->is('admin/faqs*')])
                Полезна информация
                @endcomponent
                <div class="menu-item">
                    <div class="menu-content">
                        <div class="separator mx-1 my-4"></div>
                    </div>
                </div>
            </div>
            @endif

            @if(Auth::user()->hasPermission('user'))
            <div class="menu menu-column menu-title-gray-800 menu-state-title-primary menu-state-icon-primary menu-state-bullet-primary menu-arrow-gray-500" id="#kt_aside_menu" data-kt-menu="true" data-kt-menu-expand="false">
                <div class="menu-item">
                    <div class="menu-content pt-0 pb-2">
                        <span class="menu-section text-uppercase fs-30 ls-1 font-weight-bold" style="font-size: 16px;">Потребители</span>
                    </div>
                </div>

                @component('components.admin.sidebar.link', ['icon' => getSvgIcon('assets/media/icons/duotune/general/gen049.svg', 'svg-icon svg-icon-2x'), 'route' => route('admin.admins.index'), 'active' => request()->is('admin/admins*')])
                Админи и модератори
                @endcomponent
                @component('components.admin.sidebar.link', ['icon' => getSvgIcon('assets/media/icons/duotune/communication/com014.svg', 'svg-icon svg-icon-2x'), 'route' => route('admin.customers.index'), 'active' => request()->is('admin/customers*')])
                Клиенти
                @endcomponent

                <div class="menu-item">
                    <div class="menu-content">
                        <div class="separator mx-1 my-4"></div>
                    </div>
                </div>
            </div>
            @endif

        </div>
    </div>

</div>
<!--end::Aside-->
