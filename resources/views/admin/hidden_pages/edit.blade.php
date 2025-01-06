<div class="modal bg-white fade" id="edit_modal_form" tabindex="-1">
    <div class="modal-dialog modal-fullscreen">
        <div class="modal-content shadow-none">
            <div class="modal-header">
                <h5 class="modal-title" id="modal-title">Редактиранe на страница</h5>
            </div>
            <form method="POST" id="edit-form">
                @csrf
                @method('PUT')
                <div class="modal-body">

                    <div class="form-group row">
                        <label class="col-form-label col-lg-10 col-sm-12">Заглавие:</label>
                        <input type="text" class="form-control" name="title" id="title" value="{{ old('title') }}" />
                    </div>
                    <div class="form-group row">
                        <label class="col-form-label col-lg-10 col-sm-12">URL:</label>
                        <input type="text" class="form-control" name="url" id="url_edit" value="{{ old('url') }}" />
                    </div>
                    <div class="form-group row">
                        <label class="col-form-label col-lg-10 col-sm-12">Текст:</label>
                        <textarea name="content" id="text" class="form-control wysiwyg count-symbols" maxlength="20000">{{ old('content') }}</textarea>
                    </div>

                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary modal_close" data-dismiss="modal">Отказ</button>
                    <button type="submit" class="btn btn-primary" id="submit_edit_btn">Редактирай</button>
                </div>
            </form>
        </div>
    </div>
</div>

@push('scripts')
<script>
    $(document).ready(function() {
        $('#title').change(function(e) {
            let title = $('#title').val();
            $.ajax({
                url: "{{ route('admin.get_page_url') }}",
                method: "GET",
                data: {
                    title: title
                },
                success: function(data) {
                    $('#url_edit').val(data.slug);
                }
            });
        });

        $(document).on('click', '.edit_modal_form_btn', function() {
            var route = $(this).data('route');
            var post = $(this).data('post');
            $.ajax({
                url: route,
                type: 'GET',
                dataType: 'json',
                success: function(data) {
                    console.log('title: ' + data.name);
                    $('#title').val(data.name);
                    $('#text').val(data.content);
                    $('#url_edit').val(data.url);
                    tinymce.activeEditor.setContent(data.content);
                    document.getElementById('modal-title').innerText = 'Редактиране на "' + data.name + '"';

                    document.getElementById('edit-form').action = post;
                },
                error: function(xhr, status, error) {
                    console.error(xhr.responseText);
                }
            });
            $('#edit_modal_form').modal('show');
        });

        $('.modal_close').on('click', function() {
            $('#edit_modal_form').modal('hide')
        })

        tinymce.init({
            // Warning: the selector must match with the id attribute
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
            }
        });
    })
</script>
@endpush