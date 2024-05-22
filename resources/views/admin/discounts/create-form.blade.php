<div class="modal fade" id="exampleModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="modal-title">Създаване на отстъпка</h5>
            </div>
            <form action="{{ route('admin.discounts.store') }}" method="POST" id="create-form">
                @csrf
                @method('POST')
                <div class="modal-body">

                    <div class="form-group row">
                        <div class="col-lg-6">
                            <label class="col-form-label col-lg-10 col-sm-12">Код*:</label>
                            <input id="input_code" type="text" name="code" class="form-control" value="{{ old('code') }}" placeholder="В случай, че оставите празно, автоматично ще се генерира код" require>
                            <span class="form-text text-muted">Попълва се атоматично или въведете между 5-10 символа</span>

                        </div>
                        <div class="col-lg-6">
                            <label class="col-form-label col-lg-10 col-sm-12">Имейл:</label>
                            <input type="email" name="email" class="form-control" value="{{ old('email') }}">
                            <span class="form-text text-muted">В случай, че остане празно ще бъде валидно за всички.</span>
                        </div>
                    </div>
                    <div class="form-group row">
                        <div class="col-lg-6">
                            <label class="col-form-label col-lg-10 col-sm-12">Тип на отстъпката*:</label>
                            <select class="form-control selectpicker" name="type" require>
                                <option value="1">лв.</option>
                                <option value="0">%</option>
                            </select>
                        </div>
                        <div class="col-lg-6">
                            <label class="col-form-label col-lg-10 col-sm-12">Стойност*:</label>
                            <input type="number" step="0.01" name="code_value" class="form-control" value="{{ old('code_value') }}" require>
                        </div>
                    </div>
                    <div class="form-group row">
                        <div class="col-lg-6">
                            <label class="col-form-label col-lg-10 col-sm-12">Наличен брой:</label>
                            <input type="text" name="available_qty" class="form-control" value="{{ old('available_qty') }}">
                        </div>
                        <div class="col-lg-6">
                            <label class="col-form-label col-lg-10 col-sm-12">Дата на валидност:</label>
                            <input type="text" name="date" class="form-control mb-2 datepicker" value="{{ $item->fdate ?? null}}" id="kt_daterangepicker_1"/>
                        </div>
                    </div>

                </div>
                <div class="modal-footer">
                    <button id="modal_close" type="button" class="btn btn-secondary modal_close" data-dismiss="modal">Отказ</button>
                    <button type="submit" class="btn btn-primary">Създай</button>
                </div>
            </form>
        </div>
    </div>
</div>

@push('scripts')
<script>
    $(document).ready(function() {

        //// First date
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
    })
</script>
@endpush