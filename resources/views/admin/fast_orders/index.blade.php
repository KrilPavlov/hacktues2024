@extends('layouts.admin')

@section('title', 'Бързи поръчки')
@section('header_title', 'Бързи поръчки')

@section('content')
<div class="card mb-5 mb-xl-8" style="width: 100%;">
    <div class="card-header border-0 pt-5">
        @include('partials.admin.datatables.fast-orders-search')
    </div>

    <div class="card-body py-3">
        <div class="table-responsive">
            <table id="fast_orders_table" class="table table-row-dashed table-row-gray-300 align-middle gs-0 gy-4">
                <thead>
                    <tr class="fw-bolder text-muted">
                        <th>Маркирай</th>
                        <th>Продукт</th>
                        <th>Кол.</th>
                        <th>Данни за клинета</th>
                        <th>Дата</th>
                        <th>Статус</th>
                        <th>Бележки</th>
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
    function addNote(textarea) {
        var enteredText = textarea.value;
        var route = textarea.getAttribute('data-route');
        
        var data = {
            text: enteredText
        };

        $.post(route, data, function(response) {
            console.log('Отговор от сървъра:', response);
        })
        .fail(function(error) {
            console.error('Възникна грешка при изпращане на заявката:', error);
        });
    }
    $(document).ready(function() {

        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });

        let datatable = initDatatable();

        $('#search_button').on('click', function(e) {
            e.preventDefault();
            datatable.draw();
        });

        function initDatatable() {
            return $('#fast_orders_table').DataTable({
                "processing": true,
                "serverSide": true,
                "pageLength": 25,
                "ajax": {
                    "url": "{{ route('data.fast_orders.datatable') }}",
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
                        "data": "item",
                        "width": "30%"
                    },
                    {
                        "data": "quantity",
                    },
                    {
                        "data": "customer",
                    },
                    {
                        "data": "date",
                    },
                    {
                        "data": "status",
                    },
                    {
                        "data": "note",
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