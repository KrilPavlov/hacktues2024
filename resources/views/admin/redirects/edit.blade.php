@extends('layouts.admin')

@section('title', 'Блог')
@section('header_title', 'Блог')

@section('content')

    <form method="POST" action="{{ route('admin.redirects.update', $redirect->id) }}" enctype="multipart/form-data" method="POST">
        @csrf
        @method('PUT')
        <div class="form  mb-5">

            <div class="card card-flush py-4 mb-5">
                <div class="card-header">
                    <div class="card-title">
                        <h2>Основни</h2>
                    </div>
                </div>
                <div class="card-body pt-0 mb-5">
                    <div class="form-group mb-2">
                        <label for="old_url" class="col-form-label">Линк</label>
                        <input type="text" name="old_url" value="{{ old('old_url', $redirect->old) }}" id="old_url"
                            class="form-control count-symbols" maxlength="100">
                        @error('old_url')
                            <span class="form-text text-danger">{{ $message }}</span>
                        @enderror
                    </div>
                    <div class="form-group mb-2">
                        <label for="new_url" class="col-form-label">Пренасочване към</label>
                        <input type="text" name="new_url" value="{{ old('new_url', $redirect->new) }}" id="new_url"
                            class="form-control count-symbols" maxlength="100">
                        @error('new_url')
                            <span class="form-text text-danger">{{ $message }}</span>
                        @enderror
                    </div>
                    <div class="form-group mb-2">
                        <label for="title" class="col-form-label">Код</label>
                        <select class="form-select form-select-solid w-250px" id="code" name="code">
                            <option value="301" @if($redirect->code == 301) selected @endif>301</option>
                            <option value="302" @if($redirect->code == 302) selected @endif>302</option>
                            <option value="303" @if($redirect->code == 303) selected @endif>303</option>
                            <option value="307" @if($redirect->code == 307) selected @endif>307</option>
                            <option value="308" @if($redirect->code == 308) selected @endif>308</option>
                            <option value="403" @if($redirect->code == 403) selected @endif>403</option>
                            <option value="404" @if($redirect->code == 404) selected @endif>404</option>
                        </select>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary modal_close" data-dismiss="modal">Отказ</button>
                    <button type="submit" class="btn btn-primary" id="submit_edit_btn">Запази</button>
                </div>
            </div>
        </div>
    </form>
@endsection

@push('scripts')
    <script>
        $(document).ready(function() {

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

            var csrfToken = $('meta[name="csrf-token"]').attr('content');
            let input1 = document.querySelector("#tags-input");
            new Tagify(input1);


            tinymce.init({
                // Warning: the selector must match with the id attribute
                selector: 'textarea.wysiwyg',
                height: 300,
                plugins: [
                    'advlist autolink lists link charmap print preview anchor',
                    'searchreplace visualblocks code fullscreen',
                    'insertdatetime media table contextmenu paste code',
                    'textcolor', 'code', 'image', 'lists', 'table'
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
                }
            });

            $('#title').change(function(e) {
                let title = $('#title').val();
                $('#url').val(title);
                $.ajax({
                    url: "{{ route('admin.getCategoryUrl') }}",
                    method: "GET",
                    data: {
                        title: title
                    },
                    success: function(data) {
                        $('#url').val(data.slug);
                        $('#meta_title').val(data.slug);

                    }
                });
            });
        });
    </script>
@endpush
@push('scripts')
    <script>
        $('.count-symbols').maxlength({
            warningClass: "badge badge-warning",
            limitReachedClass: "badge badge-success"
        });
    </script>
@endpush
