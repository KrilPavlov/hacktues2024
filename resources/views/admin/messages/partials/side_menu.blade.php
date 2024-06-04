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
        @if(isset($message))
        <div class="image-input image-input-empty image-input-outline mb-3" data-kt-image-input="true" style="background-image: url('{{ $message->getImagePath()}}')">
            @else
            <div class="image-input image-input-empty image-input-outline mb-3" data-kt-image-input="true" style="background-image: url(assets/media/svg/files/blank-image.svg)">
                @endif
                <div class="image-input-wrapper w-150px h-150px" style="background-image: 'none'"></div>
                <!--end::Preview existing avatar-->
                <!--begin::Label-->
                <label class="btn btn-icon btn-circle btn-active-color-primary w-25px h-25px bg-body shadow" data-kt-image-input-action="change" data-bs-toggle="tooltip" title="Поставете снимка на съобщението">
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
            <div class="text-muted fs-7 mb-5">Позволени са снимки с разширения *.png, *.jpg, *.jpeg и *.webp </div>
        </div>
        <!--end::Card body-->
    </div>

    <div class="card card-flush py-4">
        <!--begin::Card header-->
        <div class="card-header">
            <!--begin::Card title-->
            <div class="card-title">
                <h2>Период на видимост*</h2>
            </div>
            <!--end::Card title-->
        </div>
        <!--end::Card header-->
        <!--begin::Card body-->
        <div class="card-body text-center pt-0">
            <div class="form-group mb-2">
                <input type="text" name="first_date" class="form-control mb-2 datepicker" id="kt_daterangepicker_1" @if(isset($message) && $message->fdate) value="{{$message->getDate($message->fdate)}}" @endif value="{{ old('date_published') }}">
                <div class="text-muted fs-7 mb-5">Въведете начална дата. </div>
                @error('first_date') <span class="form-text text-danger">{{ $message }}</span> @enderror
            </div>
            <div class="form-group mb-2">
                <input type="text" name="last_date" class="form-control mb-2 datepicker" id="kt_daterangepicker_2" @if(isset($message) && $message->tdate) value="{{$message->getDate($message->tdate)}}" @endif value="{{ old('date_published') }}">
                <div class="text-muted fs-7 mb-5">Въведете крайна дата. </div>
                @error('last_date') <span class="form-text text-danger">{{ $message }}</span> @enderror
            </div>
        </div>
    </div>
    <div class="card card-flush py-4">
        <!--begin::Card header-->
        <div class="card-header">
            <!--begin::Card title-->
            <div class="card-title">
                <h2>Категория*</h2>
            </div>
            <!--end::Card title-->
        </div>
        <!--end::Card header-->
        <!--begin::Card body-->
        <div class="card-body text-center pt-0">
            <select class="form-select mb-2" name="type" data-control="select2" data-placeholder="Изберете категория">
                @isset($message)<option value="{{ $message->type }}">{{ $message->getType->name }}</option>@endisset
                @foreach($types as $type)
                @if(isset($message) && $type->id == $message->type)
                @continue
                @endif
                <option value="{{ $type->id }}">{{ $type->name }}</option>
                @endforeach
            </select>
        </div>
    </div>