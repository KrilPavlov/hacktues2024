<div class="modal fade" id="create_modal_form" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="modal-title">Създаване на Модел-година</h5>
            </div>
            <form method="POST" id="edit-form" action="{{route('admin.model-year.store')}}">
                @csrf
                @method('POST')
                <div class="modal-body">
                    <div class="form-group row">
                        <div class="col">
                            <label class="col-form-label col-lg-10 col-sm-12">Наименование*:</label>
                            <input name="name" id="title" class="form-control" maxlength="100">{{ old('name') }}</input>
                        </div>
                    </div>
                    <div class="form-group row ">
                        <div class="col">
                            <label class="col-form-label col-lg-10 col-sm-12">URL*:</label>
                            <input name="url" id="url_create" class="form-control count-symbols" maxlength="100">{{ old('url') }}</input>
                        </div>
                    </div>

                    <div class="form-group row pt-3">
                        <label class="form-label">Марка*</label>
                        <select class="form-select mb-2" id="brand_edit" name="brand">
                        </select>
                    </div>
                    <div class="form-group row pt-3">
                        <label class="form-label">Модел*</label>
                        <select class="form-select mb-2" id="model_edit" name="model">
                        </select>
                    </div>
                </div>


                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary modal_close" data-dismiss="modal">Отказ</button>
                    <button type="submit" class="btn btn-primary" id="submit_edit_btn">Създай</button>
                </div>
            </form>
        </div>
    </div>
</div>

@push('scripts')
<script src="https://cdn.tiny.cloud/1/p7cr7vjfknfwa5pxd4nwtw71zmye2skp8r7mao241bfkfzxa/tinymce/5/tinymce.min.js" referrerpolicy="origin"></script>
<script>
    $(document).ready(function() {
        $('.create-new').on('click', function() {
            $('#create_modal_form').modal('show');
            initBrandSelect();
        });

        $('.modal_close').on('click', function() {
            $('#create_modal_form').modal('hide')
        })

        var brandsUrl = "{{ route('admin.getBrands.json') }}";
        var modelsUrl = "{{ route('admin.getModels.json') }}";

        function initBrandSelect() {
            $('#brand_edit').select2({
                dropdownParent: $('#create_modal_form'),
                ajax: {
                    url: brandsUrl,
                    dataType: 'json',
                    delay: 100,
                    data: function(params) {
                        return {
                            q: params.term,
                        };
                    },
                    processResults: function(data, params) {
                        var results = $.map(data, function(obj) {
                            return {
                                id: obj.id,
                                text: obj.name,
                                hasModels: obj.has_models
                            };
                        });

                        return {
                            results: results,
                        };
                    },
                    cache: true
                },
                placeholder: 'Изберете марка',
            });


            $('#model_edit').select2({
                dropdownParent: $('#create_modal_form'),
                ajax: {
                    url: modelsUrl,
                    dataType: 'json',
                    delay: 100,
                    data: function(params) {
                        return {
                            q: params.term,
                            brands: ($('#brand_edit').val())
                        };
                    },
                    processResults: function(data, params) {
                        var results = $.map(data, function(obj) {
                            return {
                                id: obj.id,
                                text: obj.name,
                                hasYears: obj.has_years
                            };
                        });

                        return {
                            results: results,
                        };
                    },
                    cache: true
                },
                placeholder: 'Изберете модел',
            });
        }



        $('#title').change(function(e) {
            let title = $('#title').val();
            $.ajax({
                url: "{{ route('admin.getCategoryUrl') }}",
                method: "GET",
                data: {
                    title: title
                },
                success: function(data) {
                    $('#url_create').val(data.slug);
                }
            });
        });
    })
</script>
@endpush