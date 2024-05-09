@extends('layouts.admin')

@push('styles')
    <link href="{{ asset('assets/plugins/global/plugins.bundle.css') }}" rel="stylesheet" type="text/css" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.13/css/select2.min.css" />

@endpush

@section('title', 'Продукти')
@section('header_title', 'Продукти')

@section('content')
    <!--begin::Form-->
    <form method="POST" action="{{ route('admin.products.update', $item) }}" id="kt_ecommerce_add_product_form">
        @csrf
        @method('PUT')
        <!--begin::Aside column-->
        <div class="d-flex justify-content-end col">
            <a href="{{ url()->previous() }}" id="kt_ecommerce_add_product_cancel" class="btn btn-light me-5">Назад</a>
            <a href="{{route('admin.item_clone', $item)}}" id="clone" class="btn btn-primary me-5">
                <span class="indicator-label">Клонирай</span>
            </a>
            <button type="submit" id="kt_ecommerce_add_product_submit" class="btn btn-primary me-5">
                <span class="indicator-label">Запази</span>
                <span class="indicator-progress">Моля изчакайте...<span class="spinner-border spinner-border-sm align-middle ms-2"></span></span>
            </button>
            <button type="button" class="btn btn-primary submit_close">
                <span class="indicator-label">Запази и затвори</span>
                <span class="indicator-progress">Моля изчакайте...<span class="spinner-border spinner-border-sm align-middle ms-2"></span></span>
            </button>
        </div>
        <div class="form d-flex flex-column flex-lg-row">
            <div class="d-flex flex-column gap-7 gap-lg-10 w-100 w-lg-300px mb-7 me-lg-10">

                <!--begin::Status-->
                <div class="card card-flush py-4">
                    <!--begin::Card header-->
                    <div class="card-header">
                        <!--begin::Card title-->
                        <div class="card-title">
                            <h2>Статус</h2>
                        </div>
                    </div>
                    <!--end::Card header-->
                    <!--begin::Card body-->
                    <div class="card-body pt-0">
                        <select class="form-select mb-2" name="status">
                            @foreach($statuses as $key => $value)
                                <option value="{{ $key }}" {{ $item->status == $key ? 'selected' : '' }}>{{ $value }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="card-header">
                        <div class="card-title">
                            <h2>Видимост</h2>
                        </div>
                    </div>
                    <div class="card-body pt-0">
                        <select class="form-select mb-2" name="visibility">
                            <option value="0" {{$item->visibility == 0 ? 'selected' : ''}}>Всички</option>
                            <option value="1" {{$item->visibility == 1 ? 'selected' : ''}}>MaxAuto24</option>
                            <option value="2" {{$item->visibility == 2 ? 'selected' : ''}}>B2B</option>
                        </select>
                    </div>
                    <!--end::Card body-->
                </div>
                <div class="card card-flush py-4">
                    <!--begin::Card header-->
                    <div class="card-header">
                        <div class="card-title">
                            <h2>Бележки</h2>
                        </div>

                    </div>
                    <div class="card-body pt-0">
                        <textarea name="admin_note" id="admin_note" class="form-control" data-kt-autosize="true">{{$item->admin_note}}</textarea>
                        <div class="text-muted fs-7">Въведи бележка и запази.</div>
                    </div>
                    <a href="javascript:;" class="btn btn-active-light-primary btn-sm" onclick="addNote()" id="admin_note_btn">Запази</a>

                    <!--end::Card body-->
                </div>
                <!--end::Status-->
                <!--begin::Category & tags-->
                <div class="card card-flush py-4">
                    <!--begin::Card header-->
                    <div class="card-header">
                        <!--begin::Card title-->
                        <div class="card-title">
                            <h2>Детайли за продукта</h2>
                        </div>
                        <!--end::Card title-->
                    </div>
                    <!--end::Card header-->
                    <!--begin::Card body-->
                    <div class="card-body pt-0">
                        <label class="required form-label">Категории</label>
                        <select class="form-select mb-2" name="category[]" data-control="select2" data-placeholder="Изберете категории" multiple="multiple" required>
                            <option></option>
                            @foreach($categories as $category)
                                <option value="{{ $category->id }}" {{ in_array($category->id, $item_categories_id) ? 'selected' : '' }}>{{$category->typeRelation->name}} -> {{ $category->name }}</option>
                            @endforeach
                        </select>
                        <label class="form-label">Производител</label>
                        <select class="form-select mb-2" name="manufacturer" data-control="select2" data-placeholder="Изберете производител">
                            <option></option>
                            @foreach($brands as $brand)
                                <option value="{{ $brand->id }}" {{$brand->id == $item->manufacturer ? 'selected' : ''}}>{{ $brand->name }}</option>
                            @endforeach
                        </select>

                    </div>
                    <!--end::Card body-->
                </div>
                <!--end::Category & tags-->

                <div class="card card-flush py-4">
                    <div class="card-body pt-2">
                        <div class="card-title mb-5">
                            <h2>Свързани продукти</h2>
                        </div>
                        <label class="form-label">Продукти</label>
                        <select class="form-select mb-2 js-data-example-ajax" multiple="multiple" name="connected_items[]">
                            @foreach($item_related as $related)
                                <option value="{{$related->id}}" selected>{{$related->name}}</option>
                            @endforeach
                        </select>
                    </div>
                </div>

                @include('admin.items.partials.compatibility')

                <div class="card card-flush py-4">
                    <div class="card-body pt-2">
                        <div class="card-title mb-5">
                            <h2>Други</h2>
                        </div>
                        <div class="form-check form-check-custom form-check-solid mb-2">
                            <input id="published" name="published" class="form-check-input" type="checkbox" @if($item->published) checked @endif value="{{$item->published}}" />
                            <label for="published" class="form-check-label">Публикуване на продукта</label>
                        </div>
                        <div class="form-check form-check-custom form-check-solid mb-2">
                            <input id="stock_hide" name="stock_hide" class="form-check-input" type="checkbox" @if($item->hide_price_when_out_of_stock) checked @endif value="{{$item->hide_price_when_out_of_stock}}" />
                            <label for="stock_hide" class="form-check-label">Скрий цената при изчерпана наличност</label>
                        </div>
                        <div class="form-check form-check-custom form-check-solid mb-2">
                            <input id="delivery_on_request" name="delivery_on_request" class="form-check-input" type="checkbox" @if($item->status_delivery_on_request) checked @endif value="{{$item->status_delivery_on_request}}" />
                            <label for="delivery_on_request" class="form-check-label">Доставка по заявка</label>
                        </div>

                        <div class="form-check form-check-custom form-check-solid mb-2">
                            <button class="btn btn-warning" id="new-mark-button" @if($item->isNew()) style="display: none;" @endif data-route="{{route('admin.mark_as_new', $item)}}" data-is-b2b="">Маркирай като нов продукт </button>
                            <button class="btn btn-secondary" id="new-unmark-button" @if(!$item->isNew()) style="display: none;" @endif data-route="{{route('admin.unmark_as_new', $item)}}" data-is-b2b="">Отмаркирай като нов продукт</button>
                        </div>
                    </div>
                </div>
            </div>
            <!--end::Aside column-->
            <!--begin::Main column-->
            <div class="d-flex flex-column flex-row-fluid gap-7 gap-lg-10">

                <!--begin:::Tabs-->
                <ul class="nav nav-custom nav-tabs nav-line-tabs nav-line-tabs-2x border-0 fs-4 fw-bold mb-n2">
                    <li class="nav-item">
                        <a class="nav-link text-active-primary pb-4 active" data-bs-toggle="tab" href="#kt_ecommerce_add_product_general">Основни</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link text-active-primary pb-4" data-bs-toggle="tab" href="#kt_ecommerce_media">Снимки</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link text-active-primary pb-4" data-bs-toggle="tab" href="#kt_ecommerce_seo">SEO</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link text-active-primary pb-4" data-bs-toggle="tab" href="#kt_ecommerce_add_product_advanced">B2B</a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link text-active-primary pb-4" data-bs-toggle="tab" href="#kt_ecommerce_add_product_variations">Разновидности</a>
                    </li>

                </ul>
                <!--end:::Tabs-->

                <!--begin::Tab content-->
                <div class="tab-content">
                    <!--begin::Tab pane-->
                    <div class="tab-pane fade show active" id="kt_ecommerce_add_product_general" role="tab-panel">
                        <div class="d-flex flex-column gap-7 gap-lg-10">
                            <!--begin::General options-->
                            <div class="card card-flush py-4">
                                <!--begin::Card header-->
                                <div class="card-header">
                                    <div class="card-title">
                                        <h2>Основни</h2>
                                    </div>
                                </div>
                                <!--end::Card header-->
                                <!--begin::Card body-->
                                <div class="card-body pt-0">
                                    <!--begin::Input group-->
                                    <div class="mb-10 fv-row">
                                        <!--begin::Label-->
                                        <label class="required form-label">Наименование на продукта</label>
                                        <!--end::Label-->
                                        <!--begin::Input-->
                                        <input type="text" id="product_name" name="product_name" class="form-control mb-2" placeholder="Въведете наименованието на продукта." value="{{ $item->name }}" required />
                                        <label class="required form-label">URL</label>
                                        <!--end::Label-->
                                        <!--begin::Input-->
                                        <input type="text" name="url" id="url" class="form-control mb-4" placeholder="Въведете уникален URL на продукта." value="{{ $item->url }}" required />
                                        <!--end::Input-->
                                        <div class="d-flex flex-wrap gap-5">
                                            <!--begin::Input group-->
                                            <div class="fv-row flex-md-root">
                                                <!--begin::Label-->
                                                <label class="required form-label">Цена</label>
                                                <!--end::Label-->
                                                <!--begin::Input-->
                                                <input type="text" name="price" class="form-control mb-2" placeholder="Цена на продукта" value="{{ $item->price }}" />
                                                <!--end::Input-->
                                                <div class="text-muted fs-7 mb-10">Въведете цена в (лв.)</div>
                                            </div>

                                            <!--end::Input group-->
                                            <!--begin::Input group-->
                                            <div class="fv-row flex-md-root">
                                                <!--begin::Label-->
                                                <label class="form-label">Промоция</label>
                                                <!--end::Label-->
                                                <!--begin::Input-->
                                                <input type="text" name="promo" class="form-control mb-2" value="{{ $item->promo }}" />
                                                <!--end::Input-->
                                                <div class="text-muted fs-7 mb-10">Въведете промо цена в (лв.)</div>
                                            </div>
                                            <!--end::Input group-->
                                            <!--begin::Input group-->
                                            <div class="fv-row flex-md-root">
                                                <!--begin::Label-->
                                                <label class="form-label">От</label>
                                                <!--end::Label-->
                                                <!--begin::Input-->
                                                <input type="text" name="fdate" class="form-control mb-2 datepicker" @if($item->fdate) value="{{ $item->getPromodates($item->fdate)}}" @endif id="kt_daterangepicker_1"/>
                                                <div class="text-muted fs-7 mb-10">Начало на промоцията.</div>

                                                <!--end::Input-->
                                            </div>
                                            <!--end::Input group-->
                                            <!--begin::Input group-->
                                            <div class="fv-row flex-md-root">
                                                <!--begin::Label-->
                                                <label class="form-label">До</label>
                                                <!--end::Label-->
                                                <!--begin::Input-->
                                                <input type="text" name="tdate" class="form-control mb-2 datepicker" @if($item->tdate) value="{{ $item->getPromodates($item->tdate)}}" @endif id="kt_daterangepicker_2"/>
                                                <div class="text-muted fs-7 mb-10">Край на промоцията.</div>

                                                <!--end::Input-->
                                            </div>
                                            <!--end::Input group-->
                                        </div>

                                        <div class="d-flex flex-wrap gap-5 mb-5">
                                            <div class="fv-row w-100 flex-md-root">
                                                <div class="required form-label">
                                                    Код на продукта
                                                </div>
                                                <input type="text" name="code" class="form-control" value="{{ $item->code }}" />
                                            </div>
                                            <div class="fv-row w-100 flex-md-root">
                                                <div class="form-label">
                                                    EAN
                                                </div>
                                                <input type="text" name="ean" class="form-control" value="{{ $item->ean }}" />
                                            </div>
                                            <div class="fv-row w-100 flex-md-root">
                                                <div class="form-label">
                                                    Допълнителен код
                                                </div>
                                                <input type="text" name="s_code" class="form-control" value="{{ $item->s_code }}" />
                                            </div>
                                            <div class="fv-row w-100 flex-md-root">
                                                <div class="required form-label">
                                                    Количество
                                                </div>
                                                <input type="number" name="quantity" class="form-control" value="{{ $item->quantity }}" />
                                            </div>
                                        </div>
                                        <div class="d-flex flex-wrap gap-5 ">
                                            <div class=" fv-row me-5">
                                                <!--begin::Label-->
                                                <label class="required form-label">Тегло</label>
                                                <!--end::Label-->
                                                <!--begin::Editor-->
                                                <input type="text" name="weight" class="form-control mb-2" placeholder="Тегло на продукта в кг." value="{{$item->delivery}}" required />
                                                <div class="text-muted fs-7 mb-10">Въведете теглото на продукта в кг.</div>
                                            </div>
                                            <div class="fv-row w-100 flex-md-root">
                                                <div class="form-label">
                                                    Цвят на фона
                                                </div>
                                                <input type="color" id="head" name="background" value="{{old('background') ?? $label['background']}}" />
                                            </div>
                                            <div class="fv-row w-100 flex-md-root">
                                                <div class="form-label">
                                                    Цвят на текста
                                                </div>
                                                <input type="color" id="head" name="color" value="{{old('color') ?? $label['color']}}" />
                                            </div>
                                            <div class="fv-row w-100 flex-md-root">
                                                <div class="form-label">
                                                    Етикет
                                                </div>
                                                <input type="text" name="label" class="form-control" value="{{ old('label') ?? $label['text'] }}" />
                                            </div>

                                        </div>
                                    </div>


                                    <!--end::Input group-->
                                    <!--begin::Input group-->
                                    <div>
                                        <!--begin::Label-->
                                        <label class="form-label">Описание на продукта</label>
                                        <!--end::Label-->
                                        <!--begin::Editor-->
                                        <textarea name="description" class="form-control wysiwyg">{{ $item->description }}</textarea>
                                        <!--end::Editor-->
                                        <!--begin::Description-->
                                        <div class="text-muted fs-7">Тук опишете продукта.</div>
                                        <!--end::Description-->
                                    </div>

                                    <div>
                                        <!--begin::Label-->
                                        <label class="form-label pt-5">Кратък текст (до 150 символа)</label>
                                        <!--end::Label-->
                                        <!--begin::Editor-->
                                        <textarea name="short_text" class="form-control wysiwyg">{{ $item->text }}</textarea>
                                        <!--end::Editor-->
                                        <!--begin::Description-->
                                        <div class="text-muted fs-7">Тук можете да оставите кратък текст.</div>
                                        <!--end::Description-->
                                    </div>

                                    <div>
                                        <!--begin::Label-->
                                        <label class="form-label pt-5">Гаранция</label>
                                        <!--end::Label-->
                                        <!--begin::Editor-->
                                        <textarea name="guaranty" class="form-control wysiwyg">{{ $item->guaranty }}</textarea>
                                        <!--end::Editor-->
                                        <!--begin::Description-->
                                        <div class="text-muted fs-7">Тук можете да посочите условията за гаранция.</div>
                                        <!--end::Description-->
                                    </div>
                                    <!--end::Input group-->
                                </div>
                                <!--end::Card header-->
                            </div>

                        </div>
                    </div>
                    <!--end::Tab pane-->
                    <div class="tab-pane fade" id="kt_ecommerce_media" role="tab-panel">
                        @include('admin.items.partials.media')
                    </div>
                    <div class="tab-pane fade" id="kt_ecommerce_seo" role="tab-panel">
                        <div class="card card-flush py-4">
                            <!--begin::Card header-->
                            <div class="card-header">
                                <div class="card-title">
                                    <h2>SEO</h2>
                                </div>
                            </div>
                            <!--end::Card header-->
                            <!--begin::Card body-->
                            <div class="card-body pt-0">
                                <!--begin::Input group-->
                                <div class="mb-10 fv-row">
                                    <label class="form-label">SEO заглавие (от 10 до 70 символа)</label>
                                    <input type="text" name="seo_title" class="form-control mb-2" value="{{ old('seo_title') ?? $seo->seot }}" />

                                    <label class="form-label">SEO описание (между 70 и 160 символа)</label>
                                    <textarea name="seo_description" class="form-control mb-2">{{ old('seo_description') ?? $seo->seod }}</textarea>

                                    <label class="form-label">SEO ключови думи (между 100 и 200 символа)</label>
                                    <input type="text" id="tags-input" name="seo_keys" class="form-control mb-2" value="{{ old('seo_keys') ?? $seo->seok }}" />
                                    <!--end::Input-->
                                </div>
                                <!--end::Input group-->
                            </div>
                            <!--end::Card header-->
                        </div>
                    </div>
                    <!--begin::Tab pane-->
                    <div class="tab-pane fade" id="kt_ecommerce_add_product_advanced" role="tab-panel">
                        <div class="d-flex flex-column gap-7 gap-lg-10">
                            <!--begin::Inventory-->
                            <div class="card card-flush py-4">
                                <!--begin::Card header-->
                                <div class="card-header">
                                    <div class="card-title">
                                        <h2>B2b описание</h2>
                                    </div>
                                </div>
                                <div class="card-body pt-0">
                                    <!--begin::Label-->
                                    <label class="form-label">B2b описание на продукта</label>
                                    <!--end::Label-->
                                    <!--begin::Editor-->
                                    <textarea name="description_b2b" class="form-control wysiwyg">{{ $item->description_b2b }}</textarea>
                                    <!--end::Editor-->
                                    <!--begin::Description-->
                                    <div class="text-muted fs-7">Тук опишете продукта.</div>
                                    <!--end::Description-->
                                </div>

                                <!--begin::Card body-->
                            </div>
                            <div class="card card-flush py-4">
                                <!--begin::Card header-->
                                <div class="card-header">
                                    <div class="card-title">
                                        <h2>Складова наличност</h2>
                                    </div>
                                </div>
                                <!--end::Card header-->
                                <!--begin::Card body-->
                                <div class="card-body pt-0">
                                    <!--begin::Input group-->
                                    <!-- <div class="mb-10 fv-row">
                                        <label class="required form-label">SKU</label>
                                        <input type="text" name="sku" class="form-control mb-2" placeholder="SKU Number" value="011985001" />
                                        <div class="text-muted fs-7">Enter the product SKU.</div>
                                    </div> -->
                                    <!--end::Input group-->
                                    <!--begin::Input group-->
                                    <!-- <div class="mb-10 fv-row">
                                        <label class="required form-label">Barcode</label>
                                        <input type="text" name="sku" class="form-control mb-2" placeholder="Barcode Number" value="45874521458" />
                                        <div class="text-muted fs-7">Enter the product barcode number.</div>
                                    </div> -->
                                    <!--end::Input group-->
                                    <!--begin::Input group-->
                                    <div class="mb-5 fv-row">
                                        <!--begin::Label-->
                                        <label class=" form-label mb-5">Складoве</label>
                                        <!--end::Label-->
                                        <!--begin::Input-->
                                        <div class="d-flex gap-10">
                                            <input type="text" class="form-control mb-2" disabled value="СКЛАД 1">
                                            <div class="form-check form-switch form-check-custom form-check-solid">
                                                <input class="form-check-input" name="warehouse-1" type="checkbox" {{($item->warehouse_1_status == 1)  ? 'checked' : ''}} id="flexSwitchDefault" />
                                                <label class="form-check-label" for="warehouse-1">
                                                    Статус
                                                </label>
                                            </div>
                                        </div>
                                        <div class="d-flex gap-10">
                                            <input type="text" class="form-control mb-2" disabled value="СКЛАД 9  СОФИЯ">
                                            <div class="form-check form-switch form-check-custom form-check-solid">
                                                <input class="form-check-input" name="warehouse-2" type="checkbox" {{($item->warehouse_9_status == 1)  ? 'checked' : ''}} id="flexSwitchDefault" />
                                                <label class="form-check-label" for="warehouse-2">
                                                    Статус
                                                </label>
                                            </div>
                                        </div>
                                        <div class="d-flex gap-10">
                                            <input type="text" class="form-control mb-2" disabled value="СКЛАД ПЛОВДИВ">
                                            <div class="form-check form-switch form-check-custom form-check-solid">
                                                <input class="form-check-input" name="warehouse-3" type="checkbox" {{($item->warehouse_plovdiv_status == 1)  ? 'checked' : ''}} id="flexSwitchDefault" />
                                                <label class="form-check-label" for="warehouse-3">
                                                    Статус
                                                </label>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <!--begin::Card body-->
                                <div class="card-body pt-0">
                                    <!--begin::Tax-->
                                    <div class="d-flex flex-wrap gap-5">
                                        <!--begin::Input group-->
                                        <div class="fv-row flex-md-root">
                                            <!--begin::Label-->
                                            <label class="required form-label">Цена</label>
                                            <!--end::Label-->
                                            <!--begin::Input-->
                                            <input type="text" name="b2b_price" class="form-control mb-2" placeholder="Цена на продукта" value="{{ $item->value }}" />
                                            <div class="text-muted fs-7 mb-10">Въведете цена в (лв.)</div>

                                            <!--end::Input-->
                                        </div>
                                        <!--end::Input group-->
                                        <!--begin::Input group-->
                                        <div class="fv-row flex-md-root">
                                            <!--begin::Label-->
                                            <label class="form-label">Промоция</label>
                                            <!--end::Label-->
                                            <!--begin::Input-->
                                            <input type="text" name="b2b_promo" class="form-control mb-2" value="{{ $item->promo }}" />
                                            <div class="text-muted fs-7 mb-10">Въведете промо цена в (лв.)</div>

                                            <!--end::Input-->
                                        </div>
                                        <!--end::Input group-->
                                        <!--begin::Input group-->
                                        <div class="fv-row flex-md-root">
                                            <!--begin::Label-->
                                            <label class="form-label">От</label>
                                            <!--end::Label-->
                                            <!--begin::Input-->
                                            <input type="text" name="sdate" class="form-control mb-2 datepicker" @if($item->sdate) value="{{ $item->getPromodates($item->sdate)}}" @endif id="kt_daterangepicker_3"/>
                                            <div class="text-muted fs-7 mb-10">Начало на промоцията.</div>

                                            <!--end::Input-->
                                        </div>
                                        <!--end::Input group-->
                                        <!--begin::Input group-->
                                        <div class="fv-row flex-md-root">
                                            <!--begin::Label-->
                                            <label class="form-label">До</label>
                                            <!--end::Label-->
                                            <!--begin::Input-->
                                            <input type="text" name="edate" class="form-control mb-2 datepicker" @if($item->edate) value="{{ $item->getPromodates($item->edate)}}" @endif id="kt_daterangepicker_4"/>
                                            <div class="text-muted fs-7 mb-10">Край на промоцията.</div>

                                            <!--end::Input-->
                                        </div>
                                        <!--end::Input group-->
                                    </div>
                                    <div class="form-check form-check-custom form-check-solid mb-2">
                                        <button class="btn btn-warning" id="b2b-new-mark-button" @if($item->isUp()) style="display: none;" @endif data-route="{{route('admin.mark_as_new', $item)}}" data-is-b2b="1">Маркирай като нов продукт </button>
                                        <button class="btn btn-secondary" id="b2b-new-unmark-button" @if(!$item->isUp()) style="display: none;" @endif data-route="{{route('admin.unmark_as_new', $item)}}" data-is-b2b="1">Отмаркирай като нов продукт</button>
                                    </div>
                                    <!--end:Tax-->
                                </div>
                                <!--end::Card header-->
                            </div>
                            @include('admin.items.partials.media-b2b')
                            <!--end::Media-->

                            <div class="card card-flush py-4">
                                <div class="card-header">
                                    <div class="card-title">
                                        <h2>Marketplace мрежа</h2>
                                    </div>
                                </div>

                                <div class="card-body pt-0">
                                    <!--begin::Tax-->
                                    <div class="d-flex flex-wrap gap-5">
                                        <!--begin::Input group-->

                                        <div class="fv-row flex-md-root form-check form-check-custom form-check-solid mb-2">
                                            <input id="olx" name="olx" class="form-check-input" type="checkbox" @if($item->olx) checked @endif value="{{$item->olx}}" />
                                            <label for="olx" class="form-check-label">Публикувай в OLX</label>
                                        </div>
                                        <!--end::Input group-->
                                        <!--begin::Input group-->
                                        <div class="fv-row flex-md-root form-check form-check-custom form-check-solid mb-2">
                                            <input id="emag" name="emag" class="form-check-input" type="checkbox" @if($item->emag) checked @endif value="{{$item->emag}}" />
                                            <label for="emag" class="form-check-label">Публикувай в eMag</label>
                                        </div>
                                        <!--end::Input group-->
                                        <!--begin::Input group-->
                                        <div class="fv-row flex-md-root form-check form-check-custom form-check-solid mb-2">
                                            <input id="bazar" name="bazar" class="form-check-input" type="checkbox" @if($item->bazar) checked @endif value="{{$item->bazar}}" />
                                            <label for="bazar" class="form-check-label">Публикувай в Pazaruvaj.com</label>
                                        </div>
                                        <!--end::Input group-->
                                    </div>
                                    <!--end:Tax-->
                                </div>
                            </div>

                        </div>
                    </div>

                    <div class="tab-pane fade" id="kt_ecommerce_add_product_variations" role="tab-panel">
                        <div class="d-flex flex-column gap-7 gap-lg-10">
                            <div class="card card-flush py-4 mb-5">
                                <!--begin::Card header-->
                                <div class="card-header">
                                    <div class="card-title">
                                        <h2>Цвят</h2>
                                    </div>
                                </div>

                                <div class="card-body pt-0">
                                    <div class="" data-kt-ecommerce-catalog-add-product="auto-options">
                                        <div id="kt_ecommerce_add_product_color">
                                            <div class="form-group">
                                                @foreach($item_colors as $color)
                                                    <div class="form-group d-flex flex-wrap gap-5 mb-5" data-size="">
                                                        <input type="text" class="form-control mw-100 w-150px" name="color_id[]" value="{{$color->name}}" />
                                                        <input type="number" step='1' class="form-control mw-100 w-150px" name="color_quantity[]" placeholder="Количество" value="{{$color->quantity}}" />
                                                        <input type="number" step='0.01' class="form-control mw-100 w-150px" name="color_price[]" placeholder="Оскъпяване (лв.)" value="{{$color->price}}" />
                                                        <input type="number" step='1' class="form-control mw-100 w-100px" name="color_sort[]" value="{{$color->sort}}"><br><br>
                                                        <input type="color" id="favcolor" name="color_code[]" value="{{$color->value}}"><br><br>
                                                        <button type="button" data-delete="{{route('admin.products.variations_delete', $color)}}" class="btn btn-sm btn-icon btn-light-danger"><!--begin::Svg Icon | path: icons/duotune/arrows/arr088.svg--><span class="svg-icon svg-icon-2"><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none">
                                                            <rect opacity="0.5" x="7.05025" y="15.5356" width="12" height="2" rx="1" transform="rotate(-45 7.05025 15.5356)" fill="black" />
                                                            <rect x="8.46447" y="7.05029" width="12" height="2" rx="1" transform="rotate(45 8.46447 7.05029)" fill="black" />
                                                        </svg> </span> <!--end::Svg Icon--></button>
                                                    </div>
                                                @endforeach

                                                <div data-repeater-list="kt_ecommerce_add_product_color" class="d-flex flex-column gap-3">
                                                    <div data-repeater-item="color" class="form-group d-flex flex-wrap gap-5">
                                                        <!--begin::Select2-->
                                                        {{-- <div class="w-80 w-md-120px" style="width: 200px;">
                                                <select class="form-select" name="color_id[]" data-control="select2" data-placeholder="Изберете цвят" data-kt-ecommerce-catalog-add-product="product_option">
                                                    <option></option>
                                                    @foreach(App\Models\ItemVariationType::where('type', 'color')->get() as $color)
                                                    <option value="{{$color->id}}">{{$color->name}}</option>
                                                        @endforeach
                                                        </select>
                                                    </div>
                                                    <input type="number" step='1' class="form-control mw-100 w-150px" name="color_quantity[]" placeholder="Количество" />
                                                    <input type="number" step='0.01' class="form-control mw-100 w-150px" name="color_price[]" placeholder="Оскъпяване (лв.)" />
                                                    <input type="color" id="favcolor" name="color_code[]"><br><br>
                                                    --}}
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="form-group mt-5">
                                                <button type="button" class="btn btn-primary" id="dynamic-add-color" data-repeater-create="" class="btn btn-sm btn-light-primary">
                                            <span class="svg-icon svg-icon-2">
                                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none">
                                                    <rect opacity="0.5" x="11" y="18" width="12" height="2" rx="1" transform="rotate(-90 11 18)" fill="black" />
                                                    <rect x="6" y="11" width="12" height="2" rx="1" fill="black" />
                                                </svg>
                                            </span>
                                                    Добави цвят
                                                </button>
                                                <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#kt_modal_1"> <!--begin::Svg Icon | path: icons/duotune/arrows/arr087.svg-->
                                                    <span class="svg-icon svg-icon-2">
                                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none">
                                                    <rect opacity="0.5" x="11" y="18" width="12" height="2" rx="1" transform="rotate(-90 11 18)" fill="black" />
                                                    <rect x="6" y="11" width="12" height="2" rx="1" fill="black" />
                                                </svg>
                                            </span>
                                                    Създай нов цвят
                                                </button>

                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>


                        <div class="card card-flush py-4 mb-5">
                            <div class="card-header">
                                <div class="card-title">
                                    <h2>Размери</h2>
                                </div>
                            </div>
                            <div class="card-body pt-0 mb-5">
                                <div class="" data-kt-ecommerce-catalog-add-product="auto-options">
                                    <div id="kt_ecommerce_add_product_size">
                                        <div class="form-group">
                                            @foreach($item_sizes as $size)
                                                <div class="form-group d-flex flex-wrap gap-5 mb-5" data-size="">
                                                    <input type="text" class="form-control mw-100 w-150px" name="new_size_name[]" placeholder="Нов размер" value="{{$size->name}}" />
                                                    <input type="number" step='1' class="form-control mw-100 w-150px" name="size_quantity[]" placeholder="Количество" value="{{$size->quantity}}" />
                                                    <input type="number" step='0.01' class="form-control mw-100 w-150px" name="size_price[]" placeholder="Оскъпяване (лв.)" value="{{$size->price}}" />
                                                    <input type="number" step='1' class="form-control mw-50 w-100px" name="size_sort[]" placeholder="Сортиране" value="{{$size->sort}}" />

                                                    <div class="col">
                                                        <label for="size_filter[]" class="form-label">Само филтър</label>
                                                        <select class="form-select-sm" aria-label="Select example" name="size_filter[]">
                                                            <option value="">НЕ</option>
                                                            <option value="1" @if($size->is_filter_only) selected @endif>ДА</option>
                                                        </select>
                                                    </div>
                                                    <button type="button" data-delete="{{route('admin.products.variations_delete', $size)}}" class="btn btn-sm btn-icon btn-light-danger"><!--begin::Svg Icon | path: icons/duotune/arrows/arr088.svg--><span class="svg-icon svg-icon-2"><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none">
                                                    <rect opacity="0.5" x="7.05025" y="15.5356" width="12" height="2" rx="1" transform="rotate(-45 7.05025 15.5356)" fill="black" />
                                                    <rect x="8.46447" y="7.05029" width="12" height="2" rx="1" transform="rotate(45 8.46447 7.05029)" fill="black" />
                                                </svg> </span> <!--end::Svg Icon--></button>

                                                </div>
                                            @endforeach
                                            <div data-repeater-list="kt_ecommerce_add_product_size" class="d-flex flex-column gap-3">
                                                <div data-repeater-item="size" class="form-group d-flex flex-wrap gap-5">
                                                    <input type="text" class="form-control mw-100 w-150px" name="new_size_name[]" placeholder="Нов размер" />
                                                    <input type="number" step='1' class="form-control mw-100 w-150px" name="size_quantity[]" placeholder="Количество" />
                                                    <input type="number" step='0.01' class="form-control mw-100 w-150px" name="size_price[]" placeholder="Оскъпяване (лв.)" />
                                                    <input type="number" step='1' class="form-control mw-50 w-100px" name="size_sort[]" placeholder="Сортиране" />
                                                    <div class="col">
                                                        <label for="size_filter[]" class="form-label">Само филтър</label>
                                                        <select class="form-select-sm" aria-label="Select example" name="size_filter[]">
                                                            <option value="">НЕ</option>
                                                            <option value="1">ДА</option>
                                                        </select>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="form-group mt-5">
                                            <button type="button" class="btn btn-primary" id="dynamic-add-size" data-repeater-create="size" class="btn btn-sm btn-light-primary">
                                        <span class="svg-icon svg-icon-2">
                                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none">
                                                <rect opacity="0.5" x="11" y="18" width="12" height="2" rx="1" transform="rotate(-90 11 18)" fill="black" />
                                                <rect x="6" y="11" width="12" height="2" rx="1" fill="black" />
                                            </svg>
                                        </span>
                                                Добави размер
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="card card-flush py-4">
                            <div class="card-header">
                                <div class="card-title">
                                    <h2>Разновидности</h2>
                                </div>
                            </div>
                            <div class="card-body pt-0">
                                <div class="" data-kt-ecommerce-catalog-add-product="auto-options">
                                    <div id="kt_ecommerce_add_product_custom">
                                        <div class="form-group">
                                            @foreach($item_variations as $variation)
                                                <div class="form-group d-flex flex-wrap gap-5 mb-5" data-size="">
                                                    <input type="text" class="form-control mw-100 w-150px" name="custom_name[]" placeholder="Наименование" value="{{$variation->name}}" />
                                                    <input type="number" step='1' class="form-control mw-100 w-150px" name="custom_quantity[]" placeholder="Количество" value="{{$variation->quantity}}" />
                                                    <input type="number" step='0.01' class="form-control mw-100 w-150px" name="custom_price[]" placeholder="Оскъпяване (лв.)  " value="{{$variation->price}}" />
                                                    <input type="text" class="form-control mw-100 w-150px" name="custom_value[]" placeholder="Разновидност" value="{{$variation->value}}" />
                                                    <input type="number" step="1" class="form-control mw-100 w-100px" name="custom_sort[]" value="{{$variation->sort}}" placeholder="Сортиране" />

                                                    <label for="custom_filter[]" class="form-label">Само филтър</label>

                                                    <div class="col">
                                                        <select class="form-select-sm" aria-label="Select example" name="custom_filter[]">
                                                            <option value="">НЕ</option>
                                                            <option value="1" @if($variation->is_filter_only) selected @endif>ДА</option>
                                                        </select>
                                                    </div>
                                                    <button type="button" data-delete="{{route('admin.products.variations_delete', $variation)}}" class="btn btn-sm btn-icon btn-light-danger"><!--begin::Svg Icon | path: icons/duotune/arrows/arr088.svg--><span class="svg-icon svg-icon-2"><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none">
                                                    <rect opacity="0.5" x="7.05025" y="15.5356" width="12" height="2" rx="1" transform="rotate(-45 7.05025 15.5356)" fill="black" />
                                                    <rect x="8.46447" y="7.05029" width="12" height="2" rx="1" transform="rotate(45 8.46447 7.05029)" fill="black" />
                                                </svg> </span> <!--end::Svg Icon--></button>
                                                </div>
                                            @endforeach

                                            <div data-repeater-list="kt_ecommerce_add_product_custom" class="d-flex flex-column gap-3">
                                                <div data-repeater-item="custom" class="form-group d-flex flex-wrap gap-5">
                                                    <input type="text" class="form-control mw-100 w-150px" name="custom_name[]" placeholder="Наименование" />
                                                    <input type="number" step='1' class="form-control mw-100 w-150px" name="custom_quantity[]" placeholder="Количество" />
                                                    <input type="number" step='0.01' class="form-control mw-100 w-150px" name="custom_price[]" placeholder="Оскъпяване (лв.)  " />
                                                    <input type="text" class="form-control mw-100 w-150px" name="custom_value[]" placeholder="Тип разновидност" />
                                                    <input type="number" step="1" class="form-control mw-100 w-100px" name="custom_sort[]" placeholder="Сортиране" />
                                                    <div class="col">
                                                        <label for="custom_filter[]" class="form-label">Само филтър</label>
                                                        <select class="form-select-sm" aria-label="Select example" name="custom_filter[]">
                                                            <option value="">НЕ</option>
                                                            <option value="1">ДА</option>
                                                        </select>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="form-group mt-5">
                                            <button type="button" class="btn btn-primary" id="dynamic-add-custom" data-repeater-create="custom" class="btn btn-sm btn-light-primary">
                                        <span class="svg-icon svg-icon-2">
                                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none">
                                                <rect opacity="0.5" x="11" y="18" width="12" height="2" rx="1" transform="rotate(-90 11 18)" fill="black" />
                                                <rect x="6" y="11" width="12" height="2" rx="1" fill="black" />
                                            </svg>
                                        </span>
                                                Добави разновидност
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!--end::Tab pane-->
                </div>

                <!--end::Tab content-->
                <div class="d-flex justify-content-end">
                    <!--begin::Button-->
                    <a href="{{ url()->previous() }}" id="kt_ecommerce_add_product_cancel" class="btn btn-light me-5">Назад</a>
                    <!--end::Button-->
                    <!--begin::Button-->
                    <button type="submit" id="kt_ecommerce_add_product_submit" class="btn btn-primary me-5">
                        <span class="indicator-label">Запази</span>
                        <span class="indicator-progress">Моля изчакайте...<span class="spinner-border spinner-border-sm align-middle ms-2"></span></span>
                    </button>
                    <button type="button" class="btn btn-primary submit_close">
                        <span class="indicator-label">Запази и затвори</span>
                        <span class="indicator-progress">Моля изчакайте...<span class="spinner-border spinner-border-sm align-middle ms-2"></span></span>
                    </button>
                    <!--end::Button-->
                </div>
            </div>
            <!--end::Main column-->
        </div>
    </form>
    <!--end::Form-->

    <div class="modal fade" tabindex="-1" id="kt_modal_1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Създай нов цвят
                        <!--begin::Close-->
                        <div class="btn btn-icon btn-sm btn-active-light-primary ms-2" data-bs-dismiss="modal" aria-label="Close">
                            <span class="svg-icon svg-icon-2x"></span>
                        </div>
                        <!--end::Close-->
                </div>
                <form name="color_form" id="color_form" method="POST" action="{{route('admin.store.color')}}">
                    @csrf
                    <div class="modal-body">
                        <div class="form-group mb-5">
                            <label for="exampleInputEmail1">Наименование на цвета</label>
                            <input type="text" id="color_name" name="color_name" class="form-control" required="">
                        </div>
                        <div class="form-group">
                            <label for="exampleInputEmail1">Цвят</label>
                            <input type="text" id="color_color" name="color_color" class="form-control" required="">
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-light" data-bs-dismiss="modal">Откажи</button>
                        <button type="button" id="color_form_submit" onclick="colorFormSubmit()" class="btn btn-primary">Запази</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script src="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.13/js/select2.min.js"></script>

    <script src="{{ asset('assets/js/weband/compatability.js') }}"></script>

    <script>
        function colorFormSubmit() {
            const form = document.getElementById('color_form');
            var formData = new FormData(form);
            $.ajax({
                url: form.getAttribute('action'),
                method: 'POST',
                data: formData,
                processData: false,
                contentType: false,
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                },
                success: function(data) {
                    document.querySelector('[data-bs-dismiss="modal"]').click();
                    Swal.fire("Успешно създадена.");
                },
                error: function(xhr) {
                    if (xhr.status === 422) {
                        Swal.fire({
                            icon: 'error',
                            title: 'Грешка!',
                            text: xhr.responseJSON.error
                        });
                    } else {
                        console.error(xhr);
                    }
                }
            });
        }

        function addNote() {
            var note = $('#admin_note').val();
            $.ajax({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                },
                url: "{{route('admin.product_note', $item->id)}}",
                method: 'POST',
                data: {
                    admin_note: note,
                },
                success: function(response) {
                    if (response.success) {
                        toastr.success(response.message, {
                            positionClass: "toastr-top-center"
                        });
                    } else {
                        toastr.еrror(response.message, {
                            positionClass: "toastr-top-center"
                        });
                    }
                },
                error: function(error) {
                    console.log(error);
                }
            });
        }

        $(document).ready(function() {

            function markAsNew(button) {
                var route = $(button).data('route');
                var isB2b = $(button).data('is-b2b');

                $.ajax({
                    url: route,
                    method: 'POST',
                    data: {
                        _token: '{{ csrf_token() }}',
                        is_b2b: isB2b
                    },
                    success: function(response) {
                        console.log('Операцията е успешна:', response);
                        // Обновление на UI в зависимост от това кой бутон е натиснат
                        if (button.id === 'b2b-new-mark-button') {
                            $('#b2b-new-mark-button').hide();
                            $('#b2b-new-unmark-button').show();
                        } else if (button.id === 'b2b-new-unmark-button') {
                            $('#b2b-new-unmark-button').hide();
                            $('#b2b-new-mark-button').show();
                        } else if (button.id === 'new-unmark-button') {
                            $('#new-unmark-button').hide();
                            $('#new-mark-button').show();
                        } else if (button.id === 'new-mark-button') {
                            $('#new-mark-button').hide();
                            $('#new-unmark-button').show();
                        }
                    },
                    error: function(xhr, status, error) {
                        console.error('Грешка при операцията:', error);
                    }
                });
            }

            $('#b2b-new-mark-button').click(function(event) {
                event.preventDefault();
                markAsNew(this);
            });

            $('#b2b-new-unmark-button').click(function(event) {
                event.preventDefault();
                markAsNew(this);
            });

            $('#new-mark-button').click(function(event) {
                event.preventDefault();
                markAsNew(this);
            });

            $('#new-unmark-button').click(function(event) {
                event.preventDefault();
                markAsNew(this);
            });



            $('.product_media_alt').on('input', function() {
                var altTextValue = $(this).val();
                var altUrl = $(this).data('alt-url');
                var $this = $(this);
                $.ajax({
                    url: altUrl,
                    method: 'POST',
                    data: {
                        alt_text: altTextValue
                    },
                    success: function(response) {
                        $this.closest('.alert-success').html('Промените бяха запазени.').show();
                        $this.closest('.alert-danger').hide();
                    },
                    error: function(error) {
                        $this.closest('.alert-danger').html('Вече съществува такъв Alt текст!').show();
                        $this.closest('.alert-success').hide();
                    }
                });
            });


            $(".submit_close").on("click", function() {
                $("<input>").attr({
                    type: "hidden",
                    name: "save_and_close",
                    value: "1"
                }).appendTo("form");
                $('#kt_ecommerce_add_product_form').submit();
            });


            var productsUrl = "{{ route('admin.getProducts.json') }}";

            $('.js-data-example-ajax').select2({
                ajax: {
                    url: productsUrl,
                    dataType: 'json',
                    delay: 100,
                    data: function(params) {
                        return {
                            q: params.term,
                            page: params.page
                        };
                    },
                    processResults: function(data, params) {
                        var results = $.map(data, function(obj) {
                            return {
                                id: obj.id,
                                text: obj.name
                            };
                        });

                        return {
                            results: results,
                        };
                    },
                    cache: true
                },
                placeholder: 'Изберете продукти',
                minimumInputLength: 3
            });

            $('#date-published').flatpickr()

            tinymce.init({
                // Warning: the selector must match with the id attribute
                selector: 'textarea.wysiwyg',
                height: 300,
                plugins: [
                    'advlist autolink lists link charmap print preview anchor',
                    'searchreplace visualblocks code fullscreen',
                    'insertdatetime media table contextmenu paste code',
                    'textcolor', 'code', 'image', 'lists'
                ],
                toolbar: 'code | undo redo | insert | styleselect | bold italic | alignleft aligncenter alignright alignjustify | bullist numlist outdent indent | forecolor backcolor | fontsizeselect fontselect | image | numlist bullist',
                content_css: '//www.tinymce.com/css/codepen.min.css',
                images_upload_url: "{{ route('admin.wysiwyg-media.store') }}",
                images_upload_handler: function(blobInfo, success, failure) {
                    var xhr, formData;
                    xhr = new XMLHttpRequest();
                    xhr.withCredentials = false;
                    xhr.open('POST', "{{ route('admin.wysiwyg-media.store') }}");
                    xhr.setRequestHeader('X-CSRF-Token', csrfToken);
                    xhr.onload = function() {
                        var json;
                        if (xhr.status !== 200) {
                            failure('HTTP Error: ' + xhr.status);
                            return;
                        }
                        json = JSON.parse(xhr.responseText);
                        if (!json || typeof json.location !== 'string') {
                            failure('Invalid JSON: ' + xhr.responseText);
                            return;
                        }
                        success(json.location);
                    };
                    formData = new FormData();
                    formData.append('file', blobInfo.blob(), blobInfo.filename());
                    xhr.send(formData);
                },
                relative_urls: false,
                remove_script_host: false,
                convert_urls: true
            });
        });
    </script>

    <script src="{{ asset('assets/plugins/global/plugins.bundle.js') }}"></script>
    <script>
        Dropzone.autoDiscover = false; // Disable auto-initialization

        // Initialize Dropzone
        const imageDeleteButtons = document.querySelectorAll(".image-delete-btn");
        imageDeleteButtons.forEach(function(button) {
            button.addEventListener("click", function(e) {
                e.preventDefault();

                const route = button.getAttribute('data-route');
                const divId = button.getAttribute('data-div-id');

                Swal.fire({
                    text: "Сигурни ли сте, че искате да изтриете тази снимка?",
                    icon: "warning",
                    showCancelButton: true,
                    confirmButtonText: "Да",
                    cancelButtonText: "Не",
                    buttonsStyling: false,
                    customClass: {
                        confirmButton: "btn btn-danger",
                        cancelButton: "btn btn-secondary",
                    },
                }).then(result => {
                    if (result.isConfirmed) {
                        fetch(route, {
                            method: 'DELETE',
                            headers: {
                                'X-CSRF-TOKEN': document.querySelector(
                                    'meta[name="csrf-token"]').getAttribute('content')
                            }
                        })
                            .then(response => {
                                if (response.ok) {
                                    Swal.fire({
                                        text: "Снимката е успешно изтрита.",
                                        icon: "success",
                                        buttonsStyling: false,
                                        confirmButtonText: "Добре",
                                        customClass: {
                                            confirmButton: "btn btn-primary",
                                        },
                                    });

                                    const row = document.getElementById(divId);
                                    console.log(row);
                                    if (row) {
                                        row.remove();
                                    }
                                } else {
                                    throw new Error('Грешка при изтриване на снимката.');
                                }
                            })
                            .catch(error => {
                                Swal.fire({
                                    text: "Възникна грешка при изтриването на снимката.",
                                    icon: "error",
                                    buttonsStyling: false,
                                    confirmButtonText: "Добре",
                                    customClass: {
                                        confirmButton: "btn btn-primary",
                                    },
                                });
                            });
                    }
                });
            });
        });
        $(document).ready(function() {

            ////  First date
            $("#kt_daterangepicker_1").daterangepicker({
                singleDatePicker: true,
                autoUpdateInput: false,
                locale: {
                    format: 'DD.MM.YYYY'
                }
            });
            $("#kt_daterangepicker_1").on('apply.daterangepicker', function(ev, picker) {
                $(this).val(picker.startDate.format('DD.MM.YYYY'));
            });
            $("#kt_daterangepicker_1").on('cancel.daterangepicker', function(ev, picker) {
                $(this).val('');
            });

            ////    Second date
            $("#kt_daterangepicker_2").daterangepicker({
                singleDatePicker: true,
                autoUpdateInput: false,
                locale: {
                    format: 'DD.MM.YYYY'
                }
            });
            $("#kt_daterangepicker_2").on('apply.daterangepicker', function(ev, picker) {
                $(this).val(picker.startDate.format('DD.MM.YYYY'));
            });
            $("#kt_daterangepicker_2").on('cancel.daterangepicker', function(ev, picker) {
                $(this).val('');
            });

            ////    Third date
            $("#kt_daterangepicker_3").daterangepicker({
                singleDatePicker: true,
                autoUpdateInput: false,
                locale: {
                    format: 'DD.MM.YYYY'
                }
            });
            $("#kt_daterangepicker_3").on('apply.daterangepicker', function(ev, picker) {
                $(this).val(picker.startDate.format('DD.MM.YYYY'));
            });
            $("#kt_daterangepicker_3").on('cancel.daterangepicker', function(ev, picker) {
                $(this).val('');
            });
            ////    Fourth date
            $("#kt_daterangepicker_4").daterangepicker({
                singleDatePicker: true,
                autoUpdateInput: false,
                locale: {
                    format: 'DD.MM.YYYY'
                }
            });
            $("#kt_daterangepicker_4").on('apply.daterangepicker', function(ev, picker) {
                $(this).val(picker.startDate.format('DD.MM.YYYY'));
            });
            $("#kt_daterangepicker_4").on('cancel.daterangepicker', function(ev, picker) {
                $(this).val('');
            });
        });

        let input1 = document.querySelector("#tags-input");
        new Tagify(input1);
    </script>

    <!-- Dinamicaly add new inputs -->
    <script>
        $(document).ready(function() {
            const deleteBtn = '<button type="button" data-repeater-delete="" class="btn btn-sm btn-icon btn-light-danger"><!--begin::Svg Icon | path: icons/duotune/arrows/arr088.svg--><span class="svg-icon svg-icon-2"><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none">			<rect opacity="0.5" x="7.05025" y="15.5356" width="12" height="2" rx="1" transform="rotate(-45 7.05025 15.5356)" fill="black" />			<rect x="8.46447" y="7.05029" width="12" height="2" rx="1" transform="rotate(45 8.46447 7.05029)" fill="black" />		</svg>	</span>    <!--end::Svg Icon--></button>';
            $('#dynamic-add-color').on('click', function() {
                var colorContainer = document.createElement('div');
                colorContainer.setAttribute('data-repeater-item', 'color');
                colorContainer.className = 'form-group d-flex flex-wrap gap-5';

                // Create Select2 container
                var selectContainer = document.createElement('div');
                selectContainer.className = 'w-80 w-md-120px';
                selectContainer.style.width = '200px';

                var select = document.createElement('select');
                select.className = 'form-select';
                select.setAttribute('name', 'color_id[]');
                select.setAttribute('data-placeholder', 'Изберете цвят');
                select.setAttribute('data-kt-ecommerce-catalog-add-product', 'product_option');
                var option = document.createElement('option');
                select.appendChild(option);

                selectContainer.appendChild(select);
                colorContainer.appendChild(selectContainer);

                // Init Select2
                $(select).select2();

                // Create options
                var colors = <?php echo json_encode(App\Models\ItemVariationType::where('type', 'color')->get()); ?>;
                colors.forEach(function(color) {
                    var option = document.createElement('option');
                    option.value = color.id;
                    option.text = color.name;
                    console.log(color.value);
                    option.dataset.color = color.value;
                    select.appendChild(option);
                });

                selectContainer.appendChild(select);
                colorContainer.appendChild(selectContainer);

                // Create quantity input
                var quantityInput = document.createElement('input');
                quantityInput.type = 'number';
                quantityInput.step = '1';
                quantityInput.className = 'form-control mw-100 w-150px';
                quantityInput.setAttribute('name', 'color_quantity[]');
                quantityInput.setAttribute('placeholder', 'Количество');
                colorContainer.appendChild(quantityInput);

                // Create price input
                var priceInput = document.createElement('input');
                priceInput.type = 'number';
                priceInput.step = '0.01';
                priceInput.className = 'form-control mw-100 w-150px';
                priceInput.setAttribute('name', 'color_price[]');
                priceInput.setAttribute('placeholder', 'Оскъпяване (лв.)');
                colorContainer.appendChild(priceInput);

                // Create sort input
                var sortInput = document.createElement('input');
                sortInput.type = 'number';
                sortInput.step = '1';
                sortInput.className = 'form-control mw-100 w-150px';
                sortInput.setAttribute('name', 'color_sort[]');
                sortInput.setAttribute('placeholder', 'Сортиране');
                colorContainer.appendChild(sortInput);

                // Create color input
                var colorInput = document.createElement('input');
                colorInput.type = 'color';
                colorInput.id = 'favcolor';
                colorInput.setAttribute('name', 'color_code[]');
                // colorInput.setAttribute('disabled', true);
                colorContainer.appendChild(colorInput);
                colorContainer.insertAdjacentHTML('beforeend', deleteBtn);

                $('[data-repeater-list="kt_ecommerce_add_product_color"]').append(colorContainer);

            })

            $(document).on('change', '[name="color_id[]"]', function() {
                var parentElement = this.closest('.form-group');
                var selectedColor = this.options[this.selectedIndex].dataset.color;
                var favcolorInput = parentElement.querySelector('[name="color_code[]"]');
                favcolorInput.value = selectedColor;
            });
            $('#dynamic-add-size').on('click', function() {
                var newItem = $('[data-repeater-item="size"]:first').clone(true);
                newItem.find('input[type="text"]').val('');
                newItem.find('input[type="number"]').val('');
                newItem.css('display', 'block');
                newItem.append(deleteBtn);
                $('[data-repeater-list="kt_ecommerce_add_product_size"]').append(newItem);
            })
            $('#dynamic-add-custom').on('click', function() {
                var newItem = $('[data-repeater-item="custom"]:first').clone(true);
                newItem.find('input[type="text"]').val('');
                newItem.find('input[type="number"]').val('');
                newItem.css('display', 'block');
                newItem.append(deleteBtn);
                $('[data-repeater-list="kt_ecommerce_add_product_custom"]').append(newItem);
            })

            $(document).on('click', '[data-repeater-delete=""]', function() {
                if (confirm('Сигурни ли сте, че искате да изтриете този елемент?')) {
                    var self = this;

                    $(this).closest('[data-repeater-item]').remove();
                }
            });
            $(document).on('click', '[data-delete]', function() {
                if (confirm('Сигурни ли сте, че искате да изтриете този елемент?')) {
                    var self = this;
                    var route = $(this).data('delete');
                    $.ajax({
                        url: route,
                        method: "DELETE",
                        headers: {
                            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                        },
                        success: function(data) {
                            $(self).closest('[data-size=""]').remove();
                        }
                    });

                }
            });
            $(document).on('input', '[data-sort-url]', function() {
                var self = this;
                var route = $(this).data('sort-url');
                $.ajax({
                    url: route,
                    method: "POST",
                    data: {
                        sort: $(this).val()
                    },
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    },
                    success: function(data) {
                        console.log("Промените бяха запазени.");
                    }
                });
            });

            $(document).on('input', '[data-alt-url]', function() {
                var self = this;
                var route = $(this).data('alt-url');
                $.ajax({
                    url: route,
                    method: "POST",
                    data: {
                        alt: $(this).val()
                    },
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    },
                    success: function(data) {
                        console.log("Промените бяха запазени.");
                    }
                });
            });



            $('input[name="new_size_name[]"]').on('input', function() {
                const inputText = $(this).val();
                const select2Input = $(this).siblings('select');

                if (inputText.trim() !== '') {
                    // Задаване на въведения текст като стойност в Select2
                    select2Input.val(inputText).trigger('change');
                    console.log(select2Input.val());
                }
            });


            $('#product_name').change(function(e) {
                if ($('#url').val() == '') {
                    let title = $('#product_name').val();
                    $.ajax({
                        url: "{{ route('admin.getSlug') }}",
                        method: "GET",
                        data: {
                            title: title
                        },
                        success: function(data) {
                            $('#url').val(data.slug);
                        }
                    });
                }
            });

            tinyMCE.triggerSave();

            $('#description').change(function(e) {
                let description = $('#description').val();
                console.log('description');
                $.ajax({
                    url: "{{ route('admin.generateSeoDescription') }}",
                    method: "GET",
                    data: {
                        description: description
                    },
                    success: function(data) {
                        $('#seo_description').val(data.seod);
                    }
                });
            });

            function clearAdditionalFields(parentForm) {
                var additionalFieldsType = parentForm.find('.additional-fields-type');
                var additionalFieldsColor = parentForm.find('.additional-fields-color');

                if (additionalFieldsType.length > 0) {
                    parentForm.find('.additional-fields-type').remove();
                } else if (additionalFieldsColor.length > 0) {
                    parentForm.find('.additional-fields-color').remove();
                }
            }

            function appendDeleteBtn(parentForm) {
                const existingDeleteBtn = parentForm.find('[data-repeater-deletе]');
                if (existingDeleteBtn.length > 0) {
                    parentForm.find('[data-repeater-delete=""]').remove();
                }
                if ($('[data-repeater-list="kt_ecommerce_add_product_color"]').find('[data-repeater-item=""]').length > 1) {
                    const deleteBtn = '<button type="button" data-repeater-delete="" class="btn btn-sm btn-icon btn-light-danger"><!--begin::Svg Icon | path: icons/duotune/arrows/arr088.svg--><span class="svg-icon svg-icon-2"><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none">			<rect opacity="0.5" x="7.05025" y="15.5356" width="12" height="2" rx="1" transform="rotate(-45 7.05025 15.5356)" fill="black" />			<rect x="8.46447" y="7.05029" width="12" height="2" rx="1" transform="rotate(45 8.46447 7.05029)" fill="black" />		</svg>	</span>    <!--end::Svg Icon--></button>';
                    parentForm.append(deleteBtn);
                }
            }
        });
    </script>


@endpush
