@extends('layouts.admin')

@section('title', 'Поръчки')
@section('header_title', 'Поръчки')

@section('content')
<div class="card mb-5 mb-xl-8" style="width: 100%;">
    <div class="card-header border-0 pt-5">
        @include('partials.admin.datatables.orders-search')
        <div class="card-toolbar">
            <a href="{{route('admin.orders.create')}}" class="btn btn-sm btn-light btn-active-primary">
                <span class="svg-icon svg-icon-3">
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none">
                        <rect opacity="0.5" x="11.364" y="20.364" width="16" height="2" rx="1" transform="rotate(-90 11.364 20.364)" fill="black"></rect>
                        <rect x="4.36396" y="11.364" width="16" height="2" rx="1" fill="black"></rect>
                    </svg>
                </span>
                Създай поръчка
            </a>
        </div>
    </div>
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
            <table id="orders_table" class="table table-row-dashed table-row-gray-300 align-middle gs-0 gy-4">
                <thead>
                    <tr class="fw-bolder text-muted">
                        <th>Маркирай</th>
                        <th>Текущ статус</th>
                        <th>Номер</th>
                        <th>Крайна сума</th>
                        <th>Име и фамилия</th>
                        <th>E-mail адрес</th>
                        <th>Телефон</th>
                        <th>Товарителница</th>
                        <th>Дата</th>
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
    $(document).ready(function() {
        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });

        let datatable = initDatatable();

        $('#search_input').on('keydown', function(e){
            if($(this).val().length >= 3){
                console.log($(this).val());
                datatable.draw();
            }
        })
        $('#search_button').on('click', function(e) {
            e.preventDefault();
            datatable.draw();
        });

        function initDatatable() {
            return $('#orders_table').DataTable({
                "processing": true,
                "serverSide": true,
                "pageLength": 25,
                "ajax": {
                    "url": "{{ route('data.orders.datatable') }}",
                    "type": "POST",
                    "data": function(d) {
                        d['name'] = $("#search_input").val();
                        d['daterange'] = $("#kt_daterangepicker_4").val();
                        d['status'] = $('#status').val();
                    },
                },
                "select": {
                    "style": 'multi',
                    "selector": 'td:first-child .kt-checkable',
                },
                headerCallback: function(thead, data, start, end, display) {
                    thead.getElementsByTagName('th')[0].innerHTML = `
                <label class="kt-checkbox kt-checkbox--single kt-checkbox--solid kt-checkbox--brand">
                    <input type="checkbox" value="" class="kt-group-checkable">
                    <span></span>
                </label>`;
                },
                dom: "<'row'<'col-sm-12'ti>><'row'<'col-sm-12 col-md-5'l><'col-sm-12 col-md-7 dataTables_pager'p>>" +
                    "<'row'<'col-sm-12'ti>><'row'<'col-sm-12 col-md-5'l><'col-sm-12 col-md-7 dataTables_pager'p>>",
                columnDefs: [
                    // Make the first column a checkbox
                    {
                        targets: 0,
                        orderable: true,
                        visible: true,
                        width: 20,
                        render: function(data, type, full, meta) {
                            return `
                            <label class="kt-checkbox kt-checkbox--single kt-checkbox--solid kt-checkbox--brand">
                                <input type="checkbox" value="` + data + `" class="kt-checkable">
                                <span></span>
                            </label>`;
                        },
                    },
                ],
                "columns": [{
                        "data": "check",
                    },
                    {
                        "data": "status",
                        "className": "text-center"
                    },
                    {
                        "data": "number",
                    },
                    {
                        "data": "final_price",
                    },
                    {
                        "data": "names",
                    },
                    {
                        "data": "email",
                    },
                    {
                        "data": "phone",
                    },
                    {
                        "data": "tracking",
                    },
                    {
                        "data": "date",
                    },
                    {
                        "data": "action",
                        "width": "10px.",
                        "className": "text-right"
                    },
                ],

            });
        }

        datatable.on('click', '.delete-resource', function(event) {
            event.preventDefault();

            let delete_route = $(this).data('delete-route');

            Swal.fire({
                title: "Сигурен ли си ?",
                type: "warning",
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
                            Swal.fire("Опа", "Възникна проблем", "error");
                        })
                        .always(function() {
                            // console.log("complete");
                        })
                }
            });
        });

        //Date range picker
        var start = "";
        var end = "";

        function cb(start, end) {
            if (start != "") {
                $("#kt_daterangepicker_4").html(start.format("DD/MM/YYYY") + " - " + end.format("MMMM D, YYYY"));
            } else {
                $("#kt_daterangepicker_4").val(null);
            }
        }

        $("#kt_daterangepicker_4").daterangepicker({
            startDate: start,
            endDate: end,
            //autoUpdateInput: false,
            ranges: {
                "Всички": ["", ""],
                "Днес": [moment(), moment()],
                "Вчера": [moment().subtract(1, "days"), moment().subtract(1, "days")],
                "Последни 7 дни": [moment().subtract(6, "days"), moment()],
                "Последни 30 дни": [moment().subtract(29, "days"), moment()],
                "Този месец": [moment().startOf("month"), moment().endOf("month")],
                "Миналия месец": [moment().subtract(1, "month").startOf("month"), moment().subtract(1, "month").endOf("month")],

            },
            locale: {
                format: "DD/MM/YYYY"
            }
        }, cb);

        $("#kt_daterangepicker_4").on("apply.daterangepicker", function(ev, picker) {
            if (picker.chosenLabel === "Всички") {
                $("#kt_daterangepicker_4").val(null);
            } else {
                $(this).val(picker.startDate.format("DD/MM/YYYY") + " - " + picker.endDate.format("DD/MM/YYYY"));
            }
        });

        cb(start, end);
    });
</script>
@endpush