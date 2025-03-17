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

                    <div class="form-group row">
                        <div class="col">
                            <label class="col-form-label col-lg-10 col-sm-12">Продукт*:</label>
                            <select class="form-select js-data-models-ajax" name="item_id" aria-label="Select example" required>
                            </select>
                        </div>
                    </div>
                    <div class="form-group row">
                        <div class="col-lg-6">
                            <label class="col-form-label col-lg-10 col-sm-12">Тип на отстъпката*:</label>
                            <select class="form-control selectpicker" name="is_percent" require>
                                <option value="0" @selected(old('type') == 0)>лв.</option>
                                <option value="1" @selected(old('type') == 1)>%</option>
                            </select>
                        </div>
                        <div class="col-lg-6">
                            <label class="col-form-label col-lg-10 col-sm-12">Стойност*:</label>
                            <input type="number" step="0.01" name="value" class="form-control"
                                value="{{ old('code_value') }}" require>
                        </div>
                    </div>
                    <div class="form-group row">
                        <div class="col-lg-6">
                            <label class="col-form-label col-lg-10 col-sm-12">От (бр.)</label>
                            <input type="text" name="from" class="form-control"
                                value="{{ old('from') }}">
                        </div>
                        <div class="col-lg-6">
                            <label class="col-form-label col-lg-10 col-sm-12">До (бр.)</label>
                            <input type="text" name="to" class="form-control mb-2"
                                value="{{ old('to') }}" />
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
    <script>
        $(document).ready(function() {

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
