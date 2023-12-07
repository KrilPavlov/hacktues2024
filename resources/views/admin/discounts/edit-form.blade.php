<div class="modal fade" id="edit_modal_form" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="modal-title">Създаване на отстъпка</h5>
            </div>
            <form method="POST" id="edit-form">
                @csrf
                @method('PUT')
                <div class="modal-body">

                    <div class="form-group row">
                        <div class="col-lg-6">
                            <label class="col-form-label col-lg-10 col-sm-12">Код*:</label>
                            <input id="edit_code" type="text" name="code" class="form-control" value="{{ old('code') }}" placeholder="В случай, че оставите празно, автоматично ще се генерира код" required>
                            <span class="form-text text-muted">Попълва се атоматично или въведете между 5-10 символа</span>

                        </div>
                        <div class="col-lg-6">
                            <label class="col-form-label col-lg-10 col-sm-12">Имейл:</label>
                            <input id="edit_email" type="email" name="email" class="form-control" value="{{ old('email') }}">
                        </div>
                    </div>
                    <div class="form-group row">
                        <div class="col-lg-6">
                            <label class="col-form-label col-lg-10 col-sm-12">Тип на отстъпката*:</label>
                            <select class="form-control selectpicker" name="type" id="edit_type" required>
                                <option value=2>лв.</option>
                                <option value=1>%</option>
                            </select>
                        </div>
                        <div class="col-lg-6">
                            <label class="col-form-label col-lg-10 col-sm-12">Стойност*:</label>
                            <input id="edit_value" type="number" step="0.01" name="code_value" class="form-control" value="{{ old('code_value') }}" required>
                        </div>
                    </div>
                    <div class="form-group row">
                        <div class="col-lg-6">
                            <label class="col-form-label col-lg-10 col-sm-12">Наличен брой:</label>
                            <input id="edit_quantity" type="text" name="available_qty" class="form-control" value="{{ old('available_qty') }}">
                        </div>
                        <div class="col-lg-6">
                            <label class="col-form-label col-lg-10 col-sm-12">Дата на валидност:</label>
                            <input type="text" name="date" class="form-control mb-2 datepicker" value="{{ $item->fdate ?? null}}" id="kt_daterangepicker_2"/>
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
