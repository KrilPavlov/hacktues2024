<div class="modal fade" id="edit_modal_form" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="modal-title"></h5>
            </div>
            <form method="POST" id="edit-form">
                @csrf
                @method('PUT')
                <div class="modal-body">
                    <div class="form-group row">
                        <div class="col">
                            <label class="col-form-label col-lg-10 col-sm-12">Наименование*:</label>
                            <input name="name" id="name" class="form-control count-symbols" maxlength="100">{{ old('name') }}</input>
                        </div>
                    </div>
                    <div class="form-group row ">
                        <div class="col">
                            <label class="col-form-label col-lg-10 col-sm-12">URL*:</label>
                            <input name="url" id="url" class="form-control count-symbols" maxlength="100">{{ old('url') }}</input>
                        </div>
                    </div>

                    <div class="form-group row pt-3">
                        <label class="form-label">Марка*</label>
                        <select class="form-select mb-2 js-data-brands-ajax" name="brand">
                        </select>
                    </div>
                    <div class="form-group row pt-3">
                        <label class="form-label">Модел*</label>
                        <select class="form-select mb-2 js-data-models-ajax" name="model">
                        </select>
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
        var selectedBrandId = null;
        var selectedBrandName = null;
        $(document).on('click', '.edit_modal_form_btn', function() {
            var route = $(this).data('route');
            var post = $(this).data('post');

            $.ajax({
                url: route,
                type: 'GET',
                dataType: 'json',
                success: function(data) {
                    console.log(data)
                    $('#name').val(data.name);
                    $('#url').val(data.url);
                    $('.js-data-brands-ajax').append('<option value="' + data.brand_id + '" selected>' + data.brand_name + '</option>');
                    $('.js-data-models-ajax').append('<option value="' + data.model_id + '" selected>' + data.model_name + '</option>');
                    document.getElementById('modal-title').innerText = 'Редактиране на "' + data.name + '"';

                    document.getElementById('edit-form').action = post;
                    $('#edit_modal_form').modal('show');

                    selectedBrandId = data.brand_id;
                    selectedBrandName = data.brand_name;
                    console.log(selectedBrandId);
                    initSelect();
                },
                error: function(xhr, status, error) {
                    console.error(xhr.responseText);
                }
            });

        });

        $('.modal_close').on('click', function() {
            $('#edit_modal_form').modal('hide')
        })
        var brandsUrl = "{{ route('admin.getBrands.json') }}";
        var modelsUrl = "{{ route('admin.getModels.json') }}";

        function initSelect() {
            $('.js-data-brands-ajax').select2({
                dropdownParent: $('#edit_modal_form'),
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
                // minimumInputLength: 2
                initSelection: function(element, callback) {
                    console.log('TEST' + selectedBrandId + '   -   ' + selectedBrandName);
                    callback({
                        id: selectedBrandId,
                        text: selectedBrandName,
                    });
                }
            });

            $('.js-data-models-ajax').select2({
                dropdownParent: $('#edit_modal_form'),
                ajax: {
                    url: modelsUrl,
                    dataType: 'json',
                    delay: 100,
                    data: function(params) {
                        return {
                            q: params.term,
                            brands: ($('.js-data-brands-ajax').val())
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


    })
</script>
@endpush
