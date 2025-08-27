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
        @if (isset($manufacturer))
            <div class="image-input image-input-empty image-input-outline mb-3" data-kt-image-input="true"
                style="background-image: url('{{ $manufacturer->getImagePath() }}')">
            @else
                <div class="image-input image-input-empty image-input-outline mb-3" data-kt-image-input="true"
                    style="background-image: url(assets/media/svg/files/blank-image.svg)">
        @endif
        <div class="image-input-wrapper w-150px h-150px" style="background-image: 'none'"></div>
        <!--end::Preview existing avatar-->
        <!--begin::Label-->
        <label class="btn btn-icon btn-circle btn-active-color-primary w-25px h-25px bg-body shadow"
            data-kt-image-input-action="change" data-bs-toggle="tooltip" title="Поставете снимка на поста">
            <!--begin::Icon-->
            <i class="bi bi-pencil-fill fs-7"></i>
            <!--end::Icon-->
            <!--begin::Inputs-->
            <input type="file" name="thumbnail" accept=".png, .jpg, .jpeg, .webp, " /> <!--end::Inputs-->
        </label>
        <!--end::Label-->
        <!--begin::Cancel-->
        <span class="btn btn-icon btn-circle btn-active-color-primary w-25px h-25px bg-body shadow"
            data-kt-image-input-action="cancel" data-bs-toggle="tooltip" title="Cancel avatar">
            <i class="bi bi-x fs-2"></i>
        </span>
        <!--end::Cancel-->
        <!--begin::Remove-->
        <span class="btn btn-icon btn-circle btn-active-color-primary w-25px h-25px bg-body shadow"
            data-kt-image-input-action="remove" data-bs-toggle="tooltip" title="Remove avatar">
            <i class="bi bi-x fs-2"></i>
        </span>
        <!--end::Remove-->
    </div>
    <!--end::Image input-->
    <!--begin::Description-->
    <div class="text-muted fs-7 mb-5">Позволени са снимки с разширения *.png, *.jpg, *.jpeg и *.webp </div>
    <div class="mb-10 fv-row">
        <label class="form-label">ALT текст</label>
        @isset($manufacturer)
            <input type="text" id="image_alt" name="image_alt" class="form-control mb-2"
                value="{{ old('image_alt', optional($manufacturer)->image_alt) }}" />
        @else
            <input type="text" id="image_alt" name="image_alt" class="form-control mb-2"
                value="{{ old('image_alt') }}" />
        @endisset
    </div>
</div>
<!--end::Card body-->

</div>
