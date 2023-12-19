@extends('layouts.admin')

@push('styles')
<link href="{{ asset('assets/plugins/global/plugins.bundle.css') }}" rel="stylesheet" type="text/css" />
@endpush

@section('title', 'Категории')
@section('header_title', 'Категории')

@section('content')
<form id="kt_ecommerce_add_category_form" action="{{route('admin.categories.store')}}" method="POST">
    @csrf
    @method('POST')
    <div class="form d-flex flex-column flex-lg-row mb-5">
        <div class="d-flex flex-column gap-7 gap-lg-10 w-100 w-lg-300px mb-7 me-lg-10">
            <div class="card card-flush py-4">
                <!--begin::Card header-->
                <div class="card-header">
                    <!--begin::Card title-->
                    <div class="card-title">
                        <h2>Снимка</h2>
                    </div>
                    <!--end::Card title-->
                </div>
                <!--end::Card header-->
                <!--begin::Card body-->
                <div class="card-body text-center pt-0">
                    <!--begin::Image input-->
                    <div class="image-input image-input-empty image-input-outline mb-3" data-kt-image-input="true" style="background-image: 'none' }}">
                        <!--begin::Preview existing avatar-->
                        <div class="image-input-wrapper w-150px h-150px" style="background-image: 'none'"></div>
                        <!--end::Preview existing avatar-->
                        <!--begin::Label-->
                        <label class="btn btn-icon btn-circle btn-active-color-primary w-25px h-25px bg-body shadow" data-kt-image-input-action="change" data-bs-toggle="tooltip" title="Поставете снимка на категорията">
                            <!--begin::Icon-->
                            <i class="bi bi-pencil-fill fs-7"></i>
                            <!--end::Icon-->
                            <!--begin::Inputs-->
                            <input type="file" name="thumbnail" accept=".png, .jpg, .jpeg, .webp, " /> <!--end::Inputs-->
                        </label>
                        <!--end::Label-->
                        <!--begin::Cancel-->
                        <span class="btn btn-icon btn-circle btn-active-color-primary w-25px h-25px bg-body shadow" data-kt-image-input-action="cancel" data-bs-toggle="tooltip" title="Cancel avatar">
                            <i class="bi bi-x fs-2"></i>
                        </span>
                        <!--end::Cancel-->
                        <!--begin::Remove-->
                        <span class="btn btn-icon btn-circle btn-active-color-primary w-25px h-25px bg-body shadow" data-kt-image-input-action="remove" data-bs-toggle="tooltip" title="Remove avatar">
                            <i class="bi bi-x fs-2"></i>
                        </span>
                        <!--end::Remove-->
                    </div>
                    <!--end::Image input-->
                    <!--begin::Description-->
                    <div class="text-muted fs-7">Позволени са снимки с разширения *.png, *.jpg, *.jpeg и *.webp </div>
                    <!--end::Description-->
                </div>
                <!--end::Card body-->
            </div>
            <div class="card card-flush py-4">
                <!--begin::Card header-->
                <div class="card-header">
                    <!--begin::Card title-->
                    <div class="card-title">
                        <h2>Икона</h2>
                    </div>
                    <!--end::Card title-->
                </div>
                <!--end::Card header-->
                <!--begin::Card body-->
                <div class="card-body text-center pt-0">
                    <!--begin::Image input-->
                    <div class="image-input image-input-empty image-input-outline mb-3" data-kt-image-input="true" style="background-image: 'none' }}">
                        <!--begin::Preview existing avatar-->
                        <div class="image-input-wrapper w-150px h-150px" style="background-image: 'none'"></div>
                        <!--end::Preview existing avatar-->
                        <!--begin::Label-->
                        <label class="btn btn-icon btn-circle btn-active-color-primary w-25px h-25px bg-body shadow" data-kt-image-input-action="change" data-bs-toggle="tooltip" title="Поставете снимка на категорията">
                            <!--begin::Icon-->
                            <i class="bi bi-pencil-fill fs-7"></i>
                            <!--end::Icon-->
                            <!--begin::Inputs-->
                            <input type="file" name="icon" accept=".png, .jpg, .jpeg, .webp, " />
                            <!--end::Inputs-->
                        </label>
                        <!--end::Label-->
                        <!--begin::Cancel-->
                        <span class="btn btn-icon btn-circle btn-active-color-primary w-25px h-25px bg-body shadow" data-kt-image-input-action="cancel" data-bs-toggle="tooltip" title="Cancel avatar">
                            <i class="bi bi-x fs-2"></i>
                        </span>
                        <!--end::Cancel-->
                        <!--begin::Remove-->
                        <span class="btn btn-icon btn-circle btn-active-color-primary w-25px h-25px bg-body shadow" data-kt-image-input-action="remove" data-bs-toggle="tooltip" title="Remove avatar">
                            <i class="bi bi-x fs-2"></i>
                        </span>
                        <!--end::Remove-->
                    </div>
                    <!--end::Image input-->
                    <!--begin::Description-->
                    <div class="text-muted fs-7">Позволени са снимки с разширения *.png, *.jpg, *.jpeg и *.webp </div>
                    <!--end::Description-->
                </div>
                <!--end::Card body-->
            </div>
            <div class="card card-flush py-4">
                <!--begin::Card header-->
                <div class="card-header">
                    <!--begin::Card title-->
                    <div class="card-title">
                        <h2>Header икона</h2>
                    </div>
                    <!--end::Card title-->
                </div>
                <!--end::Card header-->
                <!--begin::Card body-->
                <div class="card-body text-center pt-0">
                    <!--begin::Image input-->
                    <div class="image-input image-input-empty image-input-outline mb-3" data-kt-image-input="true" style="background-image: 'none' }}">
                        <!--begin::Preview existing avatar-->
                        <div class="image-input-wrapper w-150px h-150px" style="background-image: 'none'"></div>
                        <!--end::Preview existing avatar-->
                        <!--begin::Label-->
                        <label class="btn btn-icon btn-circle btn-active-color-primary w-25px h-25px bg-body shadow" data-kt-image-input-action="change" data-bs-toggle="tooltip" title="Поставете снимка на категорията">
                            <!--begin::Icon-->
                            <i class="bi bi-pencil-fill fs-7"></i>
                            <!--end::Icon-->
                            <!--begin::Inputs-->
                            <input type="file" name="header_icon" accept=".png, .jpg, .jpeg, .webp, " />
                            <!--end::Inputs-->
                        </label>
                        <!--end::Label-->
                        <!--begin::Cancel-->
                        <span class="btn btn-icon btn-circle btn-active-color-primary w-25px h-25px bg-body shadow" data-kt-image-input-action="cancel" data-bs-toggle="tooltip" title="Cancel avatar">
                            <i class="bi bi-x fs-2"></i>
                        </span>
                        <!--end::Cancel-->
                        <!--begin::Remove-->
                        <span class="btn btn-icon btn-circle btn-active-color-primary w-25px h-25px bg-body shadow" data-kt-image-input-action="remove" data-bs-toggle="tooltip" title="Remove avatar">
                            <i class="bi bi-x fs-2"></i>
                        </span>
                        <!--end::Remove-->
                    </div>
                    <!--end::Image input-->
                    <!--begin::Description-->
                    <div class="text-muted fs-7">Позволени са снимки с разширения *.png, *.jpg, *.jpeg и *.webp </div>
                    <!--end::Description-->
                </div>
                <!--end::Card body-->
            </div>
            <div class="card card-flush py-4">
                <div class="card-header">
                    <div class="card-title">
                        <h2>Категории*</h2>
                    </div>
                </div>
                <div class="card-body pt-0">
                    <!--begin::Select2-->
                    <select class="form-select" data-control="select2" data-placeholder="Изберете тип категория" name="type">
                        <option></option>
                        @foreach($types as $type)
                        <option value="{{$type->id}}" @if(old('type')==$type->id || (isset($curr_category) && $curr_category->type == $type->id)) selected="selected" @endif>{{$type->name}}</option>
                        @endforeach
                    </select>
                    <div class="text-muted fs-7">Изберете основния тип категории.</div>
                </div>

                <div class="card-body pt-0">
                    <select class="form-select" data-control="select2" data-placeholder="Изберете категория" name="category">
                        <option></option>
                        @foreach($categories as $category)
                        <option value="{{$category->id}}" @if(old('category')==$category->id || (isset($curr_category) && $curr_category->sub == $category->id)) selected="selected" @endif>{{$category->getTypeName()}} > {{$category->name}}</option>
                        @endforeach
                    </select>
                    <div class="text-muted fs-7">Ако новата категория е подкатегория, моля изберете основната категория от тук.</div>
                    <!--end::Description-->
                </div>
            </div>
            <div class="card card-flush py-4">
                <div class="card-header">
                    <div class="card-title">
                        <h2>Видимост*</h2>
                    </div>
                </div>
                <div class="card-body pt-0">
                    <!--begin::Select2-->
                    <select class="form-select" data-placeholder="Изберете дали да се публикува" name="pulished">
                        <option value=1>ДА</option>
                        <option value=0>НЕ</option>
                    </select>
                </div>
            </div>
        </div>

        <!--end::Aside column-->
        <!--begin::Main column-->
        <div class="d-flex flex-column flex-row-fluid gap-7 gap-lg-10">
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
                        <label class="required form-label">Име на категорията</label>
                        <input type="text" id="name" name="name" class="form-control mb-2" placeholder="Име на категорията" value="{{old('name') ?? $curr_category->name ?? null}}" />
                    </div>
                    <div class="mb-10 fv-row">
                        <label class="required form-label">URL на категорията</label>
                        <input type="text" id="url" name="url" class="form-control mb-2" placeholder="URL на продукта" value="{{old('url') ?? $curr_category->url ?? null}}" />
                    </div>
                    <div>
                        <label class="form-label">Description</label>
                        <textarea name="description" class="form-control wysiwyg">{{$curr_category->text ?? null}} </textarea>
                        <div class="text-muted fs-7">Тук опишете категорията.</div>
                    </div>
                    <!--end::Input group-->
                </div>
                <!--end::Card header-->
            </div>
            <!--end::General options-->
            <!--begin::Meta options-->
            <div class="card card-flush py-4">
                <!--begin::Card header-->
                <div class="card-header">
                    <div class="card-title">
                        <h2>SEO настройки</h2>
                    </div>
                </div>

                <div class="card-body pt-0">
                    <div class="mb-10">
                        <label class="form-label">SEO заглавие</label>
                        <input type="text" class="form-control mb-2" name="seo_title" id="seo_title" />
                    </div>
                    <div class="mb-10">
                        <label class="form-label">SEO описание</label>
                        <textarea class="form-control" data-kt-autosize="true" name="seo_description"></textarea>
                    </div>
                    <div>
                        <label class="form-label">SEO ключови думи</label>
                        <input type="text" id="tags-input" name="seo_keys" class="form-control mb-2" value="{{ old('seo_keys') }}" />
                    </div>
                    <!--end::Input group-->
                </div>
                <!--end::Card header-->
            </div>
            <div class="card card-flush py-4">
                <!--begin::Card header-->
                <div class="card-header">
                    <div class="card-title">
                        <h2>Marketplace</h2>
                    </div>
                </div>
                <div class="container">
                    <div class="row">
                        <!-- <div class="card-body pt-0"> -->
                            <div class="col">
                                <label class="form-label">eMAG ID</label>
                                <input type="text" class="form-control mb-2" name="emag_id" />
                            </div>
                            <div class="col">
                                <label class="form-label">eMAG атрибут</label>
                                <input type="text" class="form-control mb-2" name="emag_attribute" />
                            </div>
                            <!--end::Input group-->
                        <!-- </div> -->
                    </div>
                    <div class="row">
                        <!-- <div class="card-body pt-0"> -->
                            <div class="col">
                                <label class="form-label">OLX ID</label>
                                <input type="text" class="form-control mb-2" name="olx_id" />
                            </div>
                            <div class="col">
                                <label class="form-label">OLX атрибут</label>
                                <input type="text" class="form-control mb-2" name="olx_attribute" />
                            </div>
                            <div class="col">
                                <label class="form-label">OLX код</label>
                                <input type="text" class="form-control mb-2" name="olx_code" />
                            </div>
                            <!--end::Input group-->
                        <!-- </div> -->
                    </div>
                    <div class="row">
                        <!-- <div class="card-body pt-0"> -->
                            <div class="col">
                                <label class="form-label">Google ID</label>
                                <input type="text" class="form-control mb-2" name="emag_id" />
                            </div>
                            <!--end::Input group-->
                        <!-- </div> -->
                    </div>
                </div>
                <!--end::Card header-->
            </div>
        </div>
    </div>
    <!--end::Main column-->
    <div class="d-flex justify-content-end">
        <a href="javascript:history.back()" class="btn btn-light me-5">Откажи</a>
        <button type="submit" class="btn btn-primary">Запази</button>
    </div>
</form>


@endsection

@push('scripts')
<script src="https://cdn.tiny.cloud/1/u692bc9bnhbjp96x7k5ix4vsf1fw6nvy9zawe31ommj61dxy/tinymce/5/tinymce.min.js" referrerpolicy="origin"></script>
<script>
    let input1 = document.querySelector("#tags-input");
    new Tagify(input1);

    $(document).ready(function() {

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
            //images_upload_url: '{{ route('admin.wysiwyg-media.store') }}',
            relative_urls: false,
            remove_script_host: false,
            convert_urls: true
        });
    });
</script>
@endpush