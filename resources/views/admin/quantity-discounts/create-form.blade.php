<div class="modal fade" id="exampleModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel"
    aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="modal-title">Създаване на отстъпка</h5>
            </div>
            <form action="{{ route('admin.quantity-discounts.store') }}" method="POST" id="create-form">
                @csrf
                @method('POST')
                <div class="modal-body">

                    <div class="form-group row mb-7">
                        <div class="col">
                            <label class="col-form-label col-lg-10 col-sm-12">Продукт*:</label>
                            <select class="form-select js-data-models-ajax" name="item_id" aria-label="Select example"
                                required>
                            </select>
                        </div>
                    </div>
                    
                    <div id="kt_docs_repeater_basic">
                        <div class="form-group">
                            <div data-repeater-list="items">
                                <div data-repeater-item class="mb-5">
                                    <div class="form-group row mb-3">
                                        <div class="col-lg-6">
                                            <label class="col-form-label col-lg-10 col-sm-12">Тип на отстъпката*:</label>
                                            <select class="form-control selectpicker" name="is_percent" require>
                                                <option value="0">лв.</option>
                                                <option value="1">%</option>
                                            </select>
                                        </div>
                                        <div class="col-lg-6">
                                            <label class="col-form-label col-lg-10 col-sm-12">Стойност*:</label>
                                            <input type="number" step="0.01" name="value" class="form-control" require>
                                        </div>
                                    </div>

                                    <div class="form-group row">
                                        <div class="col-md-3">
                                            <label class="form-label">От (бр.)</label>
                                            <input type="number" name="from" class="form-control mb-2 mb-md-0" />
                                        </div>
                                        <div class="col-md-3">
                                            <label class="form-label">До (бр.)</label>
                                            <input type="number" name="to" class="form-control mb-2 mb-md-0" />
                                        </div>
                                        <div class="col-md-4">
                                            <a href="javascript:;" data-repeater-delete
                                                class="btn btn-sm btn-light-danger mt-3 mt-md-8">
                                                <i class="la la-trash-o"></i>Delete
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="form-group mt-5">
                            <a href="javascript:;" data-repeater-create class="btn btn-light-primary">
                                <i class="la la-plus"></i> Добави
                            </a>
                        </div>
                    </div>

                </div>
                <div class="modal-footer">
                    <button id="modal_close" type="button" class="btn btn-secondary modal_close"
                        data-dismiss="modal">Отказ</button>
                    <button type="submit" class="btn btn-primary">Създай</button>
                </div>
            </form>
        </div>
    </div>
</div>

@push('scripts')
<script src="assets/plugins/custom/formrepeater/formrepeater.bundle.js"></script>

    <script>
        $(document).ready(function() {

            $('#kt_docs_repeater_basic').repeater({
            initEmpty: false,
            show: function() {
                $(this).slideDown();
            },
            hide: function(deleteElement) {
                $(this).slideUp(400, function() {
                    $(this).remove();
                });
            }
        });

            var modelsUrl = "{{ route('admin.getProducts.json') }}";
            $('.js-data-models-ajax').select2({
                dropdownParent: $('#exampleModal'),
                ajax: {
                    url: modelsUrl,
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
                                text: obj.name
                            };
                        });
                        return {
                            results: results,
                        };
                    },
                    cache: true
                },
                placeholder: 'Изберете модел',
                minimumInputLength: 2
            });

        })
    </script>
@endpush
