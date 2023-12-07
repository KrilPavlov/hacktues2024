@extends('layouts.admin')

@section('title', 'Категории')
@section('header_title', 'Категории')

@section('content')

<div class="card mb-5 mb-xl-8">
    <div class="card-header border-0 pt-5">
        <div class="d-flex align-items-end justify-content-end position-relative my-1 me-5">
            <div class="me-5">
                <input type="text" class="form-control form-control-solid w-250px" id="search_input" placeholder="Търсете по код">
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
        <div class="card-toolbar">
            <a href="{{ route('admin.categories.create') }}" class="btn btn-sm btn-light btn-active-primary">
                <span class="svg-icon svg-icon-3">
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none">
                        <rect opacity="0.5" x="11.364" y="20.364" width="16" height="2" rx="1" transform="rotate(-90 11.364 20.364)" fill="black"></rect>
                        <rect x="4.36396" y="11.364" width="16" height="2" rx="1" fill="black"></rect>
                    </svg>
                </span>
                Създай категория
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
        <form action="{{ route('admin.products-mass.remove-promo') }}" method="POST" id="product-promo-form">
            @csrf
            @method('PUT')

            <div class="product-list">

            </div>
        </form>



        <div class="table-responsive">
            <table id="categories_table" class="table table-row-dashed table-row-gray-300 align-middle gs-0 gy-4">
                <thead>
                    <tr class="fw-bolder text-muted">
                        <th>#</th>
                        <th>Име</th>
                        <th>Категория-родител</th>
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

        $('#search_button').on('click', function(e) {
            e.preventDefault();
            datatable.draw();
        });

        function initDatatable() {
            return $('#categories_table').DataTable({
                "processing": true,
                "serverSide": true,
                "pageLength": 10,
                "ajax": {
                    "url": "{{ route('data.categories.datatable') }}",
                    "type": "POST",
                    "data": function(d) {
                        d['name'] = $("#search_input").val();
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
                        orderable: false,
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
                        "data": "DT_RowIndex",
                        "width": "5%"
                    },
                    {
                        "data": "name",
                        "width": "50%",
                        "text-align": "center",
                    },
                    {
                        "data": "parent",
                        "width": "25%"
                    },
                    {
                        "data": "action",
                        "className": "text-center mb-5",
                        "margin-bottom": "5px",
                        "width": "20%",
                    },
                ],
            });
        }

        // datatable.on('click', '.delete-resource', function(event) {
        //     event.preventDefault();

        //     let delete_route = $(this).data('delete-route');

        //     Swal.fire({
        //         title: "Сигурен ли си ?",
        //         type: "warning",
        //         showCancelButton: true,
        //         confirmButtonText: 'Изтрий',
        //         cancelButtonText: 'Назад',
        //         customClass: {
        //             confirmButton: 'btn',
        //             cancelButton: 'btn btn-light'
        //         },
        //         confirmButtonColor: '#e3342f',
        //         reverseButtons: true
        //     }).then((result) => {
        //         if (result.value) {
        //             $.ajax({
        //                     url: delete_route,
        //                     type: 'DELETE',
        //                 })
        //                 .done(function(data) {
        //                     if (data.success) {
        //                         datatable.draw(false);
        //                         Swal.fire(data.msgTitle, data.message, "success");
        //                     } else {
        //                         Swal.fire("Опа", data.message, "error");
        //                     }
        //                 })
        //                 .fail(function(err) {
        //                     Swal.fire("Опа", "Възникна проблем", "error");
        //                 })
        //                 .always(function() {
        //                     // console.log("complete");
        //                 })
        //         }
        //     });
        // });

        datatable
            .on('select', function(e, dt, type, indexes) {
                var rowData = datatable.rows(indexes).data().toArray();
                var count = datatable.rows({
                    selected: true
                }).count();

                $('#products-selected-count').html(count)

                if (count > 0) {
                    $('#mass-action-wrapper').collapse('show');
                } else {
                    $('#mass-action-wrapper').collapse('hide');
                }
            })
            .on('deselect', function(e, dt, type, indexes) {
                var rowData = datatable.rows(indexes).data().toArray();
                var count = datatable.rows({
                    selected: true
                }).count();

                $('#products-selected-count').html(count)

                if (count > 0) {
                    $('#mass-action-wrapper').collapse('show');
                } else {
                    $('#mass-action-wrapper').collapse('hide');
                }
            });

        // Check/uncheck all functionality
        datatable.on('change', '.kt-group-checkable', function() {
            var set = $(this).closest('table').find('td:first-child .kt-checkable');
            var checked = $(this).is(':checked');

            $(set).each(function() {
                if (checked) {
                    $(this).prop('checked', true);
                    datatable.rows($(this).closest('tr')).select();
                } else {
                    $(this).prop('checked', false);
                    datatable.rows($(this).closest('tr')).deselect();
                }
            });
        });
    });
</script>
@endpush