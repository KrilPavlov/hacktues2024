@extends('layouts.admin')

@push('styles')
    <link href="{{ asset('assets/plugins/global/plugins.bundle.css') }}" rel="stylesheet" type="text/css"/>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.13/css/select2.min.css" />

@endpush

@section('title', 'Продукти')
@section('header_title', 'Продукти')

@section('content')
    <!--begin::Form-->
    <form method="POST" action="{{ route('admin.products.update', $item) }}" id="kt_ecommerce_add_product_form" class="form d-flex flex-column flex-lg-row">
        @csrf
        @method('PUT')
        <!--begin::Aside column-->
        <div class="d-flex flex-column gap-7 gap-lg-10 w-100 w-lg-300px mb-7 me-lg-10">
            <!--begin::Status-->
            <div class="card card-flush py-4" >
                <!--begin::Card header-->
                <div class="card-header">
                    <!--begin::Card title-->
                    <div class="card-title">
                        <h2>Статус</h2>
                    </div>
                </div>
                <!--end::Card header-->
                <!--begin::Card body-->
                <div class="card-body pt-0" >
                    <select class="form-select mb-2"  name="status">
                        @foreach($statuses as $key => $value)
                            <option value="{{ $key }}" {{ $item->status == $key ? 'selected' : '' }}>{{ $value }}</option>
                        @endforeach
                    </select>
                </div>
                <!--end::Card body-->
            </div>
            <div class="card card-flush py-4">
                <!--begin::Card header-->
                <div class="card-header">
                    <!--begin::Card title-->
                    <div class="card-title">
                        <h2>Видимост</h2>
                    </div>
                </div>
                <!--end::Card header-->
                <!--begin::Card body-->
                <div class="card-body pt-0">
                    <select class="form-select mb-2" name="visibility">
                        <option value="0" {{$item->visibility == 0 ? 'selected' : ''}}>Всички</option>
                        <option value="1" {{$item->visibility == 1 ? 'selected' : ''}}>MaxAuto24</option>
                        <option value="2" {{$item->visibility == 2 ? 'selected' : ''}}>B2B</option>
                    </select>
                </div>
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
                    <select class="form-select mb-2" name="category[]" data-control="select2" data-placeholder="Select an option" data-allow-clear="true" multiple="multiple" required>
                        <option></option>
                        @foreach($categories as $category)
                            <option value="{{ $category->id }}"  {{ in_array($category->id, $item_categories_id) ? 'selected' : '' }}>{{$category->typeRelation->name}} -> {{ $category->name }}</option>
                        @endforeach
                    </select>
                    <label class="form-label">Производител</label>
                    <select class="form-select mb-2" name="manufacturer" data-control="select2" data-placeholder="Select an option" data-allow-clear="true">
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
                    <input type="hidden" id="productRelated" value="{{$item_related}}">
                    <select class="form-select mb-2 js-data-example-ajax" multiple="multiple" name="connected_items[]">
                        @foreach($item_related as $related)
                            <option value ="{{$related->id}}" selected>{{$related->name}}</option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div class="card card-flush py-4">
                <div class="card-body pt-2">
                    <div class="card-title mb-5">
                        <h2>Други</h2>
                    </div>
                    <div class="form-check form-check-custom form-check-solid mb-2">
                        <input name="published" class="form-check-input" type="checkbox" @if($item->published) checked @endif value="{{$item->published}}" />
                        <label class="form-check-label">Публикуване на продукта</label>
                    </div>
                    <div class="form-check form-check-custom form-check-solid mb-2">
                        <input name="stock_hide" class="form-check-input" type="checkbox" @if($item->hide_price_when_out_of_stock) checked @endif value="{{$item->hide_price_when_out_of_stock}}" />
                        <label class="form-check-label">Скрий цената при изчерпана наличност</label>
                    </div>
                    <div class="form-check form-check-custom form-check-solid mb-2">
                        <input name="delivery_on_request" class="form-check-input" type="checkbox" @if($item->status_delivery_on_request) checked @endif value="{{$item->status_delivery_on_request}}" />
                        <label class="form-check-label">Доставка по заявка</label>
                    </div>
                </div>
            </div>
        </div>
        <!--end::Aside column-->
        <!--begin::Main column-->
        <div class="d-flex flex-column flex-row-fluid gap-7 gap-lg-10">
            <!--begin:::Tabs-->
            <ul class="nav nav-custom nav-tabs nav-line-tabs nav-line-tabs-2x border-0 fs-4 fw-bold mb-n2">
                <!--begin:::Tab item-->
                <li class="nav-item">
                    <a class="nav-link text-active-primary pb-4 active" data-bs-toggle="tab" href="#kt_ecommerce_add_product_general">Основни</a>
                </li>
                <!--end:::Tab item-->
                <!--begin:::Tab item-->
                <li class="nav-item">
                    <a class="nav-link text-active-primary pb-4" data-bs-toggle="tab" href="#kt_ecommerce_add_product_advanced">B2B</a>
                </li>

                <li class="nav-item">
                <a class="nav-link text-active-primary pb-4" data-bs-toggle="tab" href="#kt_ecommerce_add_product_variations">Разновидности</a>
            </li>
                <!--end:::Tab item-->
                <!--begin:::Tab item-->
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
                                    <input type="text" name="product_name" class="form-control mb-2" placeholder="Въведете наименованието на продукта." value="{{ $item->name }}" required/>
                                    <label class="required form-label">URL</label>
                                    <!--end::Label-->
                                    <!--begin::Input-->
                                    <input type="text" name="url" class="form-control mb-2" placeholder="Въведете наименованието на продукта." value="{{ $item->url }}" required/>
                                    <!--end::Input-->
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
                        <!--end::General options-->
                        <!--begin::Media-->
                        <div class="card card-flush py-4">
                            <!--begin::Card header-->
                            <div class="card-header">
                                <div class="card-title">
                                    <h2>Снимки</h2>
                                </div>
                            </div>
                            <!--end::Card header-->
                            <!--begin::Card body-->
                            <div class="card-body pt-0">
                                <!--begin::Input group-->
                                <div class="fv-row mb-2">
                                    <!--begin::Dropzone-->
                                    <div class="dropzone" id="product_media" data-route="{{ route('admin.store.dropzone') }}">
                                        <!--begin::Message-->
                                        <div class="dz-message needsclick">
                                            <!--begin::Icon-->
                                            <i class="bi bi-file-earmark-arrow-up text-primary fs-3x"></i>
                                            <!--end::Icon-->
                                            <!--begin::Info-->
                                            <div class="ms-4">
                                                <h3 class="fs-5 fw-bolder text-gray-900 mb-1">Пуснете снимките тук.</h3>
                                                <span class="fs-7 fw-bold text-gray-400">Можете да качите до 10 снимки.</span>
                                            </div>
                                            <!--end::Info-->
                                        </div>
                                    </div>
                                    <!--end::Dropzone-->
                                </div>
                                <!--end::Input group-->
                                <!--begin::Description-->
                                <div class="text-muted fs-7">Качете снимки на продукта.</div>
                                <!--end::Description-->
                            </div>
                            <!--end::Card header-->
                        </div>
                        <!--end::Media-->

                        @if (isset($item) && $item->media->count())
        <div class="table-responsive">
            <table class="table table-striped gy-7 gs-7">
                <thead>
                    <tr class="fw-bold fs-6 text-gray-800 border-bottom border-gray-200">
                        <th>Снимка</th>
                        <th>Действия</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($item->media as $image)
                        <tr id="image-{{ $image->id }}">
                            <td>
                                <img src="{{ $image->getImagePath() }}" width="100">
                            </td>
                            <td>
                                <button type="button" id="kt_docs_sweetalert_basic_{{ $image->id }}"
                                    class="btn btn-icon btn-sm btn-danger image-delete-btn"
                                    data-route="{{ route('admin.delete.media', $image) }}"
                                    data-div-id="image-{{ $image->id }}">
                                    <!--begin::Svg Icon | path: assets/media/icons/duotune/general/gen027.svg-->
                                    <span class="svg-icon svg-icon-5">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                            viewBox="0 0 24 24" fill="none">
                                            <path
                                                d="M5 9C5 8.44772 5.44772 8 6 8H18C18.5523 8 19 8.44772 19 9V18C19 19.6569 17.6569 21 16 21H8C6.34315 21 5 19.6569 5 18V9Z"
                                                fill="black" />
                                            <path opacity="0.5"
                                                d="M5 5C5 4.44772 5.44772 4 6 4H18C18.5523 4 19 4.44772 19 5V5C19 5.55228 18.5523 6 18 6H6C5.44772 6 5 5.55228 5 5V5Z"
                                                fill="black" />
                                            <path opacity="0.5"
                                                d="M9 4C9 3.44772 9.44772 3 10 3H14C14.5523 3 15 3.44772 15 4V4H9V4Z"
                                                fill="black" />
                                        </svg>
                                    </span>
                                    <!--end::Svg Icon-->
                                </button>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif
                        <!--begin::Pricing-->
                        <div class="card card-flush py-4">
                            <!--begin::Card header-->
                            <div class="card-header">
                                <div class="card-title">
                                    <h2>Цени</h2>
                                </div>
                            </div>
                            <!--end::Card header-->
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
                                        <input type="text" name="price" class="form-control mb-2" placeholder="Product price" value="{{ $item->price }}" />
                                        <!--end::Input-->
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
                                    </div>
                                    <!--end::Input group-->
                                    <!--begin::Input group-->
                                    <div class="fv-row flex-md-root">
                                        <!--begin::Label-->
                                        <label class="form-label">От</label>
                                        <!--end::Label-->
                                        <!--begin::Input-->
                                        <input type="text" name="fdate" class="form-control mb-2 datepicker" value="{{ $item->fdate ?? null}}" id="kt_daterangepicker_1"/>
                                        <!--end::Input-->
                                    </div>
                                    <!--end::Input group-->
                                    <!--begin::Input group-->
                                    <div class="fv-row flex-md-root">
                                        <!--begin::Label-->
                                        <label class="form-label">До</label>
                                        <!--end::Label-->
                                        <!--begin::Input-->
                                        <input type="text" name="tdate" class="form-control mb-2 datepicker" value="{{ $item->tdate ?? null }}" id="kt_daterangepicker_2"/>
                                        <!--end::Input-->
                                    </div>
                                    <!--end::Input group-->
                                </div>
                                <!--end:Tax-->
                            </div>
                            <!--end::Card header-->
                        </div>
                        <!--end::Pricing-->
                        <!--begin::Shipping-->
                        <div class="card card-flush py-4">
                            <!--begin::Card header-->
                            <div class="card-header">
                                <div class="card-title">
                                    <h2>Доставка</h2>
                                </div>
                            </div>
                            <!--end::Card header-->
                            <!--begin::Card body-->
                            <div class="card-body pt-0">
                                <!--begin::Input group-->
                                <!--end::Input group-->
                                <!--begin::Shipping form-->
                                <div id="kt_ecommerce_add_product_shipping" class="mt-10">
                                    <!--begin::Input group-->
                                    <div class=" fv-row">
                                        <!--begin::Label-->
                                        <label class="required form-label">Тегло</label>
                                        <!--end::Label-->
                                        <!--begin::Editor-->
                                        <input type="text" name="weight" class="form-control mb-2" placeholder="Тегло на продукта в кг." value="{{$item->delivery}}" require/>
                                    </div>
                                    <div class="text-muted fs-7 mb-10">Въведете теглото на продукта в кг.</div>
                                    <!--end::Input group-->
                                    <!--begin::Input group-->
                                    {{-- <div class="fv-row">
                                        <!--begin::Label-->
                                        <label class="form-label">Размери</label>
                                        <!--end::Label-->
                                        <!--begin::Input-->
                                        <div class="d-flex flex-wrap flex-sm-nowrap gap-3">
                                            <input type="number" name="length" class="form-control mb-2" placeholder="Дължина (l)" value="{{old('length') ?? $item->length}}" />
                                            <input type="number" name="width" class="form-control mb-2" placeholder="Широчина (w)" value="{{old('width') ?? $item->width}}" />
                                            <input type="number" name="height" class="form-control mb-2" placeholder="Височина (h)" value="{{old('height') ?? $item->height}}" />
                                        </div>
                                        <!--end::Input-->
                                        <!--begin::Description-->
                                        <div class="text-muted fs-7">Въведете размерите на продукта в см.</div>
                                        <!--end::Description-->
                                    </div> --}}
                                    <!--end::Input group-->
                                </div>
                                <!--end::Shipping form-->
                            </div>
                            <!--end::Card header-->
                        </div>
                        <!--end::Shipping-->
                        <!--begin::General options-->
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
                        <!--end::General options-->
                    </div>
                </div>
                <!--end::Tab pane-->
                <!--begin::Tab pane-->
                <div class="tab-pane fade" id="kt_ecommerce_add_product_advanced" role="tab-panel">
                    <div class="d-flex flex-column gap-7 gap-lg-10">
                        <!--begin::Inventory-->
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
                                    @foreach($warehouses as $warehouse)
                                    <div class="d-flex gap-3">
                                        <input type="text" class="form-control mb-2" disabled  value="{{$warehouse->name}}">
                                        <input type="number" name="warehouse[{{$warehouse->name}}]" class="form-control mb-2" placeholder="Количество" value="{{$item_warehouses[$warehouse->name]}}" />
                                    </div>
                                    @endforeach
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
                                        <input type="text" name="b2b_price" class="form-control mb-2" placeholder="Product price" value="{{ $item->price }}" />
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
                                        <!--end::Input-->
                                    </div>
                                    <!--end::Input group-->
                                    <!--begin::Input group-->
                                    <div class="fv-row flex-md-root">
                                        <!--begin::Label-->
                                        <label class="form-label">От</label>
                                        <!--end::Label-->
                                        <!--begin::Input-->
                                        <input type="text" name="sdate" class="form-control mb-2 datepicker" value="{{ $item->fdate ?? null}}" id="kt_daterangepicker_3"/>
                                        <!--end::Input-->
                                    </div>
                                    <!--end::Input group-->
                                    <!--begin::Input group-->
                                    <div class="fv-row flex-md-root">
                                        <!--begin::Label-->
                                        <label class="form-label">До</label>
                                        <!--end::Label-->
                                        <!--begin::Input-->
                                        <input type="text" name="edate" class="form-control mb-2 datepicker" value="{{ $item->tdate ?? null }}" id="kt_daterangepicker_4"/>
                                        <!--end::Input-->
                                    </div>
                                    <!--end::Input group-->
                                </div>
                                <!--end:Tax-->
                            </div>
                            <!--end::Card header-->
                        </div>
                        <!--end::Inventory-->
                        <!--begin::Variations-->
 {{--                       <div class="card card-flush py-4">
                            <!--begin::Card header-->
                            <div class="card-header">
                                <div class="card-title">
                                    <h2>Разновидности</h2>
                                </div>
                            </div>
                            <!--end::Card header-->
                            <!--begin::Card body-->
                            <div class="card-body pt-0">
                                <!--begin::Input group-->
                                <div class="" data-kt-ecommerce-catalog-add-product="auto-options">
                                    <!--begin::Label-->
                                    <label class="form-label">Всички разновидности на продукта</label>
                                    <!--end::Label-->
                                    <!--begin::Repeater-->
                                    <div id="kt_ecommerce_add_product_options" >
                                        <!--begin::Form group-->
                                        <div class="form-group" >
                                            <div data-repeater-list="kt_ecommerce_add_product_options" class="d-flex flex-column gap-3">
                                                <div data-repeater-item="" class="form-group d-flex flex-wrap gap-5">
                                                    <!--begin::Select2-->
                                                    <div class="w-80 w-md-120px">
                                                        <select class="form-select" name="product_option_type[]" data-placeholder="Select a variation" data-kt-ecommerce-catalog-add-product="product_option">
                                                            <option></option>
                                                            <option value="color">Цвят</option>
                                                            <option value="new_type">Нов тип</option>
                                                        </select>
                                                    </div>
                                                    <!--end::Select2-->
                                                    <!--begin::Input-->
                                                    <input type="text" class="form-control mw-100 w-200px" name="product_option_value[]" placeholder="Наименование" />
                                                    <input type="number" step='1' class="form-control mw-100 w-150px" name="product_option_quantity[]" placeholder="Количество"/>
                                                    <input type="number" step='0.01' class="form-control mw-100 w-150px" name="product_option_price[]" placeholder="Оскъпяване (лв.)" />
                                                    <!--end::Input-->  
                                                </div>
                                            </div>
                                            <div class="additional-fields-color" style="display: none;">
                                            <input type="color" id="favcolor" name="product_option_color[]" value="{{old('color') ?? $label['color'] ?? null}}"><br><br>
                                                    </div>

                                                    <div class="additional-fields-type" style="display: none;">
                                                        <div class="form-check form-check-custom form-check-solid">
                                                            <input class="form-check-input" type="checkbox" name="product_option_filter[]" value="" id="flexCheckDefault"/>
                                                            <label class="form-check-label" for="flexCheckDefault">
                                                                Само филтър
                                                            </label>
                                                        </div>
                                                    </div>
                                        </div>
                                        <!--end::Form group-->
                                        <!--begin::Form group-->
                                        <div class="form-group mt-5">
                                            <button type="button" id="dynamic-add" data-repeater-create="" class="btn btn-sm btn-light-primary">
                                                <!--begin::Svg Icon | path: icons/duotune/arrows/arr087.svg-->
                                                <span class="svg-icon svg-icon-2">
													<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none">
														<rect opacity="0.5" x="11" y="18" width="12" height="2" rx="1" transform="rotate(-90 11 18)" fill="black" />
														<rect x="6" y="11" width="12" height="2" rx="1" fill="black" />
													</svg>
												</span>
                                                <!--end::Svg Icon-->Добавете друга разновидност</button>
                                        </div>
                                        <!--end::Form group-->
                                    </div>
                                    <!--end::Repeater-->
                                </div>
                                <!--end::Input group-->
                            </div>
                            <!--end::Card header-->
                        </div>
        --}}
                        <!--end::Variations-->
                        <!--begin::Media-->
                        <div class="card card-flush py-4">
                            <!--begin::Card header-->
                            <div class="card-header">
                                <div class="card-title">
                                    <h2>Снимки</h2>
                                </div>
                            </div>
                            <!--end::Card header-->
                            <!--begin::Card body-->
                            <div class="card-body pt-0">
                                <!--begin::Input group-->
                                <div class="fv-row mb-2">
                                    <!--begin::Dropzone-->
                                    <div class="dropzone" id="kt_ecommerce_add_product_media">
                                        <!--begin::Message-->
                                        <div class="dz-message needsclick">
                                            <!--begin::Icon-->
                                            <i class="bi bi-file-earmark-arrow-up text-primary fs-3x"></i>
                                            <!--end::Icon-->
                                            <!--begin::Info-->
                                            <div class="ms-4">
                                                <h3 class="fs-5 fw-bolder text-gray-900 mb-1">Пуснете снимките тук.</h3>
                                                <span class="fs-7 fw-bold text-gray-400">Можете да качите до 10 снимки.</span>
                                            </div>
                                            <!--end::Info-->
                                        </div>
                                    </div>
                                    <!--end::Dropzone-->
                                </div>
                                <!--end::Input group-->
                                <!--begin::Description-->
                                <div class="text-muted fs-7">Качете снимки на продукта.</div>
                                <!--end::Description-->
                            </div>
                            <!--end::Card header-->
                        </div>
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
                                       <input name="olx" class="form-check-input" type="checkbox" @if($item->olx) checked @endif value="{{$item->olx}}" />
                                        <label class="form-check-label">Публикувай в OLX</label>
                                    </div>
                                    <!--end::Input group-->
                                    <!--begin::Input group-->
                                    <div class="fv-row flex-md-root form-check form-check-custom form-check-solid mb-2">
                                    <input name="emag" class="form-check-input" type="checkbox" @if($item->emag) checked @endif value="{{$item->emag}}" />
                                        <label class="form-check-label">Публикувай в eMag</label>
                                    </div>
                                    <!--end::Input group-->
                                    <!--begin::Input group-->
                                    <div class="fv-row flex-md-root form-check form-check-custom form-check-solid mb-2">
                                    <input name="bazar" class="form-check-input" type="checkbox" @if($item->bazar) checked @endif value="{{$item->bazar}}" />
                                        <label class="form-check-label">Публикувай в Pazaruvaj.com</label>
                                    </div>
                                    <!--end::Input group-->
                                </div>
                                <!--end:Tax-->
                            </div>
                        </div>
                      
                    </div>
                </div>

                <div class="tab-pane fade show active mb-5" id="kt_ecommerce_add_product_variations" role="tab-panel">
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
                                <div data-repeater-list="kt_ecommerce_add_product_color" class="d-flex flex-column gap-3">
                                    <div data-repeater-item="color" class="form-group d-flex flex-wrap gap-5">
                                        <!--begin::Select2-->
                                        <div class="w-80 w-md-120px" style="width: 200px;">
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
                            <div data-repeater-list="kt_ecommerce_add_product_size" class="d-flex flex-column gap-3">
                                <div data-repeater-item="size" class="form-group d-flex flex-wrap gap-5">
                                    <input type="text" class="form-control mw-100 w-150px" name="new_size_name[]" placeholder="Нов размер" />
                                    <input type="number" step='1' class="form-control mw-100 w-150px" name="size_quantity[]" placeholder="Количество" />
                                    <input type="number" step='0.01' class="form-control mw-100 w-150px" name="size_price[]" placeholder="Оскъпяване (лв.)" />
                                    <div class="form-check form-check-custom form-check-solid">
                                        <input class="form-check-input" type="checkbox" name="size_filter[]" value=0 />
                                        <label class="form-check-label" for="flexCheckDefault">
                                            Само филтър
                                        </label>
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
                            <div data-repeater-list="kt_ecommerce_add_product_custom" class="d-flex flex-column gap-3">
                                <div data-repeater-item="custom" class="form-group d-flex flex-wrap gap-5">
                                    <input type="text" class="form-control mw-100 w-150px" name="custom_name[]" placeholder="Наименование" />
                                    <input type="number" step='1' class="form-control mw-100 w-150px" name="custom_quantity[]" placeholder="Количество" />
                                    <input type="number" step='0.01' class="form-control mw-100 w-150px" name="custom_price[]" placeholder="Оскъпяване (лв.)" />
                                    <div class="form-check form-check-custom form-check-solid">
                                        <input class="form-check-input" type="checkbox" name="custom_filter[]" value=0 />
                                        <label class="form-check-label" for="flexCheckDefault">
                                            Само филтър
                                        </label>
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
                <button type="submit" id="kt_ecommerce_add_product_submit" class="btn btn-primary">
                    <span class="indicator-label">Запази</span>
                    <span class="indicator-progress">Please wait...<span class="spinner-border spinner-border-sm align-middle ms-2"></span></span>
                </button>
                <!--end::Button-->
            </div>
        </div>
        <!--end::Main column-->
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
    <script src="https://cdn.tiny.cloud/1/u692bc9bnhbjp96x7k5ix4vsf1fw6nvy9zawe31ommj61dxy/tinymce/5/tinymce.min.js" referrerpolicy="origin"></script>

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


        $(document).ready(function () {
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
            minimumInputLength: 3 // Минимален брой символи преди изпращане на заявка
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
                    'textcolor', 'code', 'image'
                ],
                toolbar: 'code | undo redo | insert | styleselect | bold italic | alignleft aligncenter alignright alignjustify | bullist numlist outdent indent | forecolor backcolor | fontsizeselect fontselect | image',
                content_css: '//www.tinymce.com/css/codepen.min.css',
                images_upload_url: '{{ route('admin.wysiwyg-media.store') }}',
                relative_urls : false,
                remove_script_host : false,
                convert_urls : true
            });
        });
    </script>

    <script src="{{ asset('assets/plugins/global/plugins.bundle.js') }}"></script>
    <script>

Dropzone.autoDiscover = false; // Disable auto-initialization

// Initialize Dropzone
let productMediaDropzone = new Dropzone("#product_media", {
    url: document.getElementById("product_media").getAttribute("data-route"),
    maxFiles: 10, // Max number of files
    maxFilesize: 5, // Max file size in MB
    acceptedFiles: "image/*", // Accept only image files
    dictDefaultMessage: "Пуснете снимките тук или кликнете за да изберете",
    dictMaxFilesExceeded: "Можете да качите максимум 10 снимки.",
    addRemoveLinks: true,
    headers: {
        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
    }
});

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
            $("#kt_daterangepicker_1").on('apply.daterangepicker', function (ev, picker) {
                $(this).val(picker.startDate.format('DD.MM.YYYY'));
            });
            $("#kt_daterangepicker_1").on('cancel.daterangepicker', function (ev, picker) {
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
            $("#kt_daterangepicker_2").on('apply.daterangepicker', function (ev, picker) {
                $(this).val(picker.startDate.format('DD.MM.YYYY'));
            });
            $("#kt_daterangepicker_2").on('cancel.daterangepicker', function (ev, picker) {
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
            $("#kt_daterangepicker_3").on('apply.daterangepicker', function (ev, picker) {
                $(this).val(picker.startDate.format('DD.MM.YYYY'));
            });
            $("#kt_daterangepicker_3").on('cancel.daterangepicker', function (ev, picker) {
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
            $("#kt_daterangepicker_4").on('apply.daterangepicker', function (ev, picker) {
                $(this).val(picker.startDate.format('DD.MM.YYYY'));
            });
            $("#kt_daterangepicker_4").on('cancel.daterangepicker', function (ev, picker) {
                $(this).val('');
            });
        });

        let input1 = document.querySelector("#tags-input");
        new Tagify(input1);
        
    </script>

!-- Dinamicaly add new inputs -->
<script>
    $(document).ready(function() {
        const deleteBtn = '<button type="button" data-repeater-delete="" class="btn btn-sm btn-icon btn-light-danger"><!--begin::Svg Icon | path: icons/duotune/arrows/arr088.svg--><span class="svg-icon svg-icon-2"><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none">			<rect opacity="0.5" x="7.05025" y="15.5356" width="12" height="2" rx="1" transform="rotate(-45 7.05025 15.5356)" fill="black" />			<rect x="8.46447" y="7.05029" width="12" height="2" rx="1" transform="rotate(45 8.46447 7.05029)" fill="black" />		</svg>	</span>    <!--end::Svg Icon--></button>';
        $('#dynamic-add-color').on('click', function() {
            var newItem = $('[data-repeater-item="color"]:first').clone(true);
            newItem.find('input[type="text"]').val('');
            newItem.find('input[type="number"]').val('');
            newItem.find('select').select2();
            newItem.css('display', 'block');
            newItem.append(deleteBtn);
            $('[data-repeater-list="kt_ecommerce_add_product_color"]').append(newItem);
        })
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
                $(this).closest('[data-repeater-item]').remove();
            }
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
            let title = $('#product_name').val();
            $('#seo_title').val(title);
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
