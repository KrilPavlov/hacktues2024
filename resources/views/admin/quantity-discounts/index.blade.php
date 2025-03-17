@extends('layouts.admin')

@section('title', 'Количествени отстъпки')
@section('header_title', 'Количествени отстъпки')

@section('content')

<div class="card mb-5 mb-xl-8" style="width: 100%;">

    <div class="card-header border-0 pt-5">
        <div class="d-flex align-items-end justify-content-end position-relative my-1 me-5">
            <div class="me-5">
                <input type="text" class="form-control form-control-solid w-250px" id="search_input" placeholder="Търсете по име на продукт">
            </div>
            <a href="#" class="btn btn-icon btn-primary" id="search_button">
                <span class="svg-icon svg-icon-1">
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none">
                        <rect opacity="0.5" x="17.0365" y="15.1223" width="8.15546" height="2" rx="1" transform="rotate(45 17.0365 15.1223)" fill="black"></rect>
                        <path d="M11 19C6.55556 19 3 15.4444 3 11C3 6.55556 6.55556 3 11 3C15.4444 3 19 6.55556 19 11C19 15.4444 15.4444 19 11 19ZM11 5C7.53333 5 5 7.53333 5 11C5 14.4667 7.53333 17 11 17C14.4667 17 17 14.4667 17 11C17 7.53333 14.4667 5 11 5Z" fill="black"></path>
                    </svg>
                </span>
            </a>
        </div>
        <button id="code_form" type="button" class="btn btn-light-primary btn-sm" style="max-height: 40px;"> Създай отстъпка </button>
    </div>

    @include('admin.quantity-discounts.create-form')
    @include('admin.quantity-discounts.edit-form')
    <div class="card-body py-3">
        <div class="collapse" id="mass-action-wrapper">
            <span class="mt-2 fw-bold fs-6">Избрани <span id="products-selected-count">0</span> продукта</span>
            <div class="row">
                <div class="col-md-10">
                    <form action="{{ route('admin.products-mass.update') }}" method="POST" id="product-form">
                        @csrf
                        @method('PUT')

                        <div class="row mb-4">
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label for="price">Фиксирана цена</label>
                                    <input class="form-control" id="price" type="number" step="0.01" name="price">
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label for="quantity">Наличност</label>
                                    <input class="form-control" id="quantity" type="number" name="quantity">
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label for="promo">Отстъпка %</label>
                                    <input class="form-control" id="promo" type="number" name="promo_percent">
                                </div>
                            </div>
                            <div class="col-md-3">
                                <label>Промоции</label>
                                <button class="btn btn-danger" type="button" id="remove-promo-btn">Премахни промоция</button>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-1">
                                <div class="form-group">
                                    <label for="price-change-mode"></label>
                                    <select name="price_change_mode" id="price-change-mode" class="form-control">
                                        <option value="+">+</option>
                                        <option value="-">-</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-2">
                                <div class="form-group">
                                    <label for="price-change-method">Метод</label>
                                    <select name="price_change_method" id="price-change-method" class="form-control">
                                        <option value="percent">Процент</option>
                                        <option value="amount">Цена</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-2">
                                <div class="form-group">
                                    <label for="price-change-amount">Число</label>
                                    <input class="form-control" id="price-change-amount" type="number" step="0.01" name="price_change_amount">
                                </div>
                            </div>
                        </div>

                        <div class="product-list">

                        </div>
                    </form>
                </div>
                <div class="col-md-2">
                    <button class="btn btn-primary" type="button" id="update-products-btn">Запази</button>
                </div>
            </div>
        </div>
        <div class="table-responsive">
            <table id="discount_table" class="table table-row-dashed table-row-gray-300 align-middle gs-0 gy-4 table-hover">
                <thead>
                    <tr class="fw-bolder text-muted">
                        <!-- <th>Маркирай</th> -->
                        <th>Продукт</th>
                        <th>От (бр.)</th>
                        <th>До (бр.)</th>
                        <th>Стойност</th>
                        <th>Цена след отстъпката</th>
                        <th>Действия</th>
                    </tr>
                </thead>
                <tbody></tbody>
            </table>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script src="{{ asset('assets/plugins/custom/datatables/datatables.bundle.js') }}"></script>
<script>
    var post = null;
    $(document).ready(function() {
        $('#code_form').on('click', function(event) {
            event.preventDefault();
            $('#exampleModal').modal('show')

            $('#input_code').val(generateRandomString(10))
        })

        $('.modal_close').on('click', function() {
            $('#exampleModal').modal('hide')
        })

        $(document).on('click', '.edit_modal_form_btn', function() {
            var route = $(this).data('route');
            var post = $(this).data('post');
            $.ajax({
                url: route,
                type: 'GET',
                dataType: 'json',
                success: function(data) {
                    console.log()
                    $('#edit_type').val(data.discount.is_percent);
                    $('#edit_value').val(data.discount.value);
                    $('#edit_from').val(data.discount.from);
                    $('#edit_to').val(data.discount.to);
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


        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });

        function generateRandomString(length) {
            const characters = 'ABCDEFGHIJKLMNOPQRSTUVWXYZabcdefghijklmnopqrstuvwxyz0123456789';
            let result = '';
            for (let i = 0; i < length; i++) {
                result += characters.charAt(Math.floor(Math.random() * characters.length));
            }
            return result;
        }

        let datatable = initDatatable();

        $('#search_button').on('click', function(e) {
            e.preventDefault();
            datatable.draw();
        });

        function initDatatable() {
            return $('#discount_table').DataTable({
                "processing": true,
                "serverSide": true,
                "pageLength": 25,
                'ordering': false,
                "ajax": {
                    "url": "{{ route('data.quantity-discounts.datatable') }}",
                    "type": "POST",
                    "data": function(d) {
                        d['name'] = $("#search_input").val();
                    },
                },
                
                "columns": [
                    {
                        "data": "item",
                        "width": "40%",
                    },
                    {
                        "data": "from",
                    },
                    {
                        "data": "to",
                    },
                    {
                        "data": "value",
                    },
                    {
                        "data": "final_price",
                    },

                    {
                        "data": "action",
                        "width": "10px.",
                        "className": "text-right"
                    },
                ],

            });
        }
        $('#search_input').on('change', function(e) {
            datatable.draw();
        });

        datatable.on('click', '.delete-resource', function(event) {
            event.preventDefault();

            let delete_route = $(this).data('delete-route');

            Swal.fire({
                title: "Сигурен ли си ?",
                icon: "warning",
                showCancelButton: true,
                confirmButtonText: 'Изтрий',
                cancelButtonText: 'Назад',
                customClass: {
                    confirmButton: 'btn',
                    cancelButton: 'btn btn-light'
                },
                confirmButtonColor: '#e3342f',
                reverseButtons: true
            }).then((result) => {
                if (result.value) {
                    $.ajax({
                            url: delete_route,
                            type: 'DELETE',
                        })
                        .done(function(data) {
                            if (data.success) {
                                datatable.draw(false);
                                Swal.fire(data.msgTitle, data.message, "success");
                            } else {
                                Swal.fire("Опа", data.message, "error");
                            }
                        })
                        .fail(function(err) {
                            Swal.fire("Опа", "Възникна грешка!", "error");
                        })
                        .always(function() {
                            // console.log("complete");
                        })
                }
            });
        });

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


        //// Second date
        $("#kt_daterangepicker_2").daterangepicker({
            singleDatePicker: true,
            autoUpdateInput: false,
            locale: {
                format: 'DD.MM.YYYY'
            }
        });
        $("#kt_daterangepicker_2").on('apply.daterangepicker', function(ev, picker) {
            $(this).val(picker.startDate.format('DD.MM.YYYY'));
        });
        $("#kt_daterangepicker_2").on('cancel.daterangepicker', function(ev, picker) {
            $(this).val('');
        });
    });
</script>
@endpush

<style>
    .text-right {
        text-align: right;
    }
</style>