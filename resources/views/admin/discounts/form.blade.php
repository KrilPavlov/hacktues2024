<div class="modal fade" id="add-discount-modal" tabindex="-1" role="dialog" aria-labelledby="modal-title" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="modal-title">Създаване на отстъпка</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    &times;
                </button>
            </div>
            <form action="{{ route('admin.discounts.store') }}" method="POST" id="create-form">
                @csrf
                @method('POST')
                <div class="modal-body">
                    <div class="form-group">
                        <label for="create-name" class="col-form-label">Код<span class="text-danger"></span>:</label>
                        <input type="text" name="code" id="code" class="form-control" value="{{ old('code') }}">
                    </div>
                    <div class="form-group">
                        <label for="create-first-name" class="col-form-label">Име на оферта<span class="text-danger">*</span>:</label>
                        <input type="text" name="name" id="name" class="form-control" value="{{old('name')}}" required>
                        <div id="create-first-name-validate-message" class=""></div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Отказ</button>
                    <button type="submit" class="btn btn-primary">Изпрати</button>
                </div>
            </form>
        </div>
    </div>
</div>