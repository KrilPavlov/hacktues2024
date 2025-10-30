@extends('layouts.admin')

@section('title', 'Количествени отстъпки')
@section('header_title', 'Редактиране на количествени отстъпки')

@section('content')
    <form method="POST" action="{{ route('admin.quantity-discounts.update', $item) }}" enctype="multipart/form-data">
        @csrf
        @method('PUT')
        <input type="hidden" id="delete_discount" name="delete_discount">

        <div class="form d-flex flex-column flex-lg-row mb-5">
            <div class="d-flex flex-column flex-row-fluid gap-7 gap-lg-10">
                <div class="card card-flush py-4">
                    <div class="card-header">
                        <div class="card-title">
                            <h2>Основни</h2>
                        </div>
                    </div>
                    <div class="card-body pt-0">
                        <div class="form-group mb-2">
                            <div class="col">
                                <label class="col-form-label">Продукт*:</label>
                                <input type="text" class="form-control" value="{{ $item->name }}" disabled>
                            </div>
                        </div>

                        @foreach ($discounts as $discount)
                            <div id="discount-{{ $discount->id }}" class="form-group mb-4">
                                <div class="form-group row mb-3">
                                    <div class="col-lg-6">
                                        <label class="col-form-label col-lg-10 col-sm-12">Тип на отстъпката*:</label>
                                        <select class="form-control selectpicker" name="old_items[{{$discount->id}}][is_percent]" require>
                                            <option value="0" @if (!$discount->is_percent) selected @endif>лв.
                                            </option>
                                            <option value="1" @if ($discount->is_percent) selected @endif>%
                                            </option>
                                        </select>
                                    </div>
                                    <div class="col-lg-6">
                                        <label class="col-form-label col-lg-10 col-sm-12">Стойност*:</label>
                                        <input type="number" step="0.01" name="old_items[{{$discount->id}}][value]" class="form-control"
                                            value="{{ $discount->value }}" require>
                                    </div>
                                </div>

                                <div class="form-group row">
                                    <div class="col-md-3">
                                        <label class="form-label">От (бр.)</label>
                                        <input type="number" name="old_items[{{$discount->id}}][from]" class="form-control mb-2 mb-md-0"
                                            value="{{ $discount->from }}" />
                                    </div>
                                    <div class="col-md-3">
                                        <label class="form-label">До (бр.)</label>
                                        <input type="number" name="old_items[{{$discount->id}}][to]" class="form-control mb-2 mb-md-0"
                                            value="{{ $discount->to }}" />
                                    </div>
                                    <div class="col-md-4">
                                        <a href="javascript:;" data-id="{{ $discount->id }}"
                                            class="btn btn-sm btn-light-danger mt-3 mt-md-8">
                                            <i class="la la-trash-o"></i>Delete
                                        </a>
                                    </div>
                                </div>
                            </div>
                        @endforeach

                        <div id="kt_docs_repeater_basic" class="mb-8">
                            <div class="form-group mb-2">
                                <div data-repeater-list="items">
                                    <div data-repeater-item class="mb-5">
                                        <div class="form-group row mb-3">
                                            <div class="col-lg-6">
                                                <label class="col-form-label col-lg-10 col-sm-12">Тип на
                                                    отстъпката*:</label>
                                                <select class="form-control selectpicker" name="is_percent" require>
                                                    <option value="0">лв.</option>
                                                    <option value="1">%</option>
                                                </select>
                                            </div>
                                            <div class="col-lg-6">
                                                <label class="col-form-label col-lg-10 col-sm-12">Стойност*:</label>
                                                <input type="number" step="0.01" name="value" class="form-control"
                                                    require>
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

                        <button type="submit" class="btn btn-primary">Запази</button>
                    </div>
                </div>
            </div>
        </div>
    </form>
@endsection

@push('scripts')
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="{{ asset('assets/plugins/custom/formrepeater/formrepeater.bundle.js') }}"></script>
    <script>
        $(document).ready(function() {
            let deleteArray = [];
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

            $('a[data-id]').on('click', function() {
                let discountId = $(this).data('id');
                deleteArray.push(discountId);
                $('#discount-' + discountId).remove();
                $('#delete_discount').val(JSON.stringify(deleteArray));
            });

        });
    </script>
@endpush
