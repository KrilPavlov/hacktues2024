@extends('layouts.admin')

@push('styles')
<link href="{{ asset('assets/plugins/global/plugins.bundle.css') }}" rel="stylesheet" type="text/css" />
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.13/css/select2.min.css" />

@endpush

@section('title', 'Редактиране на съобщение')
@section('header_title', 'Редактиране на съобщение')

@section('content')
<!--begin::Form-->
<form method="POST" action="{{ route('admin.messages.update', $message) }}" id="kt_ecommerce_add_product_form" class="form d-flex flex-column flex-lg-row" enctype="multipart/form-data">
    @csrf
    @method('PUT')
    <!--begin::Aside column-->
    <div class="d-flex flex-column gap-7 gap-lg-10 w-100 w-lg-300px mb-7 me-lg-10">
        <!--begin::Status-->
        @include('admin.messages.partials.side_menu')


    </div>
    <div class="d-flex flex-column flex-row-fluid gap-7 gap-lg-10">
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
                                <label class="required form-label">Наименование</label>
                                <!--end::Label-->
                                <!--begin::Input-->
                                <input type="text" name="name" class="form-control mb-2" placeholder="Въведете наименованието съобщението." id="name" value="{{old('name') ?? $message->name}}" required />
                                <!--end::Input-->
                                <label class="required form-label">URL линк</label>
                                <!--end::Label-->
                                <!--begin::Input-->
                                <input type="text" name="url" id="url" class="form-control mb-2" placeholder="Въведете URL линк, към който да води след натискане." value="{{old('url') ?? $message->link}}" required />
                                <!--end::Input-->

                                <div class="d-flex flex-wrap gap-5 ">
                                    <div class=" fv-row me-5 mt-5">
                                        <input class="form-check-input" type="checkbox" name="timer" id="timer" value="timer" @if($message->show_time) checked="checked" @endif/>
                                        <label class="form-check-label" for="flexCheckChecked">
                                            Таймер
                                        </label>
                                    </div>
                                    <div class="fv-row w-100 flex-md-root">
                                        <div class="form-label">
                                            Цвят на фона
                                        </div>
                                        <input type="color" id="head" name="background" value="{{old('background') ?? $colors['background']}}" />
                                    </div>
                                    <div class="fv-row w-100 flex-md-root">
                                        <div class="form-label">
                                            Цвят на текста
                                        </div>
                                        <input type="color" id="head" name="color" value="{{old('color')  ?? $colors['color']}}" />
                                    </div>

                                </div>
                            </div>


                            <!--end::Input group-->
                            <!--begin::Input group-->
                            <div>
                                <!--begin::Label-->
                                <label class="form-label">Текст</label>
                                <!--end::Label-->
                                <!--begin::Editor-->
                                <textarea name="description" id="text" class="form-control wysiwyg">{{old('description') ?? $message->text}}</textarea>
                            </div>

                        </div>
                        <!--end::Card header-->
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
@endsection

@push('scripts')
<script src="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.13/js/select2.min.js"></script>

<script src="{{ asset('assets/js/weband/compatability.js') }}"></script>

<script>


    $(document).ready(function() {
        
    });
</script>

<script src="{{ asset('assets/plugins/global/plugins.bundle.js') }}"></script>
<script>
    
    $(document).ready(function() {

        //wysiwyg
        tinymce.init({
            selector: 'textarea.wysiwyg',
            height: 300,
            plugins: [
                'advlist autolink lists link charmap print preview anchor',
                'searchreplace visualblocks code fullscreen',
                'insertdatetime media table contextmenu paste code',
                'textcolor', 'code', 'image', 'lists',  'table'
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
  
    });
</script>


@endpush