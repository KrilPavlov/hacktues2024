<div class="modal fade" id="edit_modal_form" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="modal-title">Редактиране на отстъпка</h5>
            </div>
            <form method="POST" id="edit-form">
                @csrf
                @method('PUT')
                <div class="modal-body">

                    <div class="form-group row">
                        <div class="col-lg-6">
                            <label class="col-form-label col-lg-10 col-sm-12">Тип на отстъпката*:</label>
                            <select class="form-control selectpicker" name="is_percent" id="edit_type" required>
                                <option value=0>лв.</option>
                                <option value=1>%</option>
                            </select>
                        </div>
                        <div class="col-lg-6">
                            <label class="col-form-label col-lg-10 col-sm-12">Стойност*:</label>
                            <input id="edit_value" type="number" step="0.01" name="value" class="form-control" value="{{ old('code_value') }}" required>
                        </div>
                    </div>
                    <div class="form-group row">
                        <div class="col-lg-6">
                            <label class="col-form-label col-lg-10 col-sm-12">От:</label>
                            <input id="edit_from" type="text" name="from" class="form-control" value="{{ old('from') }}" required>
                        </div>
                        <div class="col-lg-6">
                            <label class="col-form-label col-lg-10 col-sm-12">До:</label>
                            <input type="text" id="edit_to" name="to" class="form-control mb-2 datepicker" value="{{ old('to')}}" required/>
                        </div>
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
