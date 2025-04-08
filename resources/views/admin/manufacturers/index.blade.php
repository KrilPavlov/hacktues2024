@extends('layouts.admin')

@section('title', 'Производители')
@section('header_title', 'Производители')

@section('content')

    <div class="card mb-5 mb-xl-8">
        <div class="card-header border-0 pt-5">
            <div class="d-flex align-items-end justify-content-end position-relative my-1 me-5">
                <div class="me-5">
                    <input type="text" class="form-control form-control-solid w-250px" id="search_input"
                        placeholder="Търсене по име">
                </div>
                <div class="me-5">
                    <select class="form-select form-select-solid w-250px" id="visibility" data-control="select2"
                        data-placeholder="Тип...">
                        <option value="all">Без значение от типа</option>
                        @foreach ($types as $type)
                            <option value="{{ $type->id }}">{{ $type->name }}</option>
                        @endforeach
                    </select>
                </div>
                <a href="#" class="btn btn-icon btn-primary me-5" id="search_button">
                    <span class="svg-icon svg-icon-1">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24"
                            fill="none">
                            <rect opacity="0.5" x="17.0365" y="15.1223" width="8.15546" height="2" rx="1"
                                transform="rotate(45 17.0365 15.1223)" fill="black"></rect>
                            <path
                                d="M11 19C6.55556 19 3 15.4444 3 11C3 6.55556 6.55556 3 11 3C15.4444 3 19 6.55556 19 11C19 15.4444 15.4444 19 11 19ZM11 5C7.53333 5 5 7.53333 5 11C5 14.4667 7.53333 17 11 17C14.4667 17 17 14.4667 17 11C17 7.53333 14.4667 5 11 5Z"
                                fill="black"></path>
                        </svg>
                    </span>
                </a>
                <a href="#" class="btn btn-danger me-5" id="remove_filters">
                    Изчисти филтрациите
                </a>
            </div>
            <div class="card-toolbar">
                <a href="{{ route('admin.manufacturers.create') }}" class="btn btn-sm btn-light btn-active-primary">
                    <span class="svg-icon svg-icon-3">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24"
                            fill="none">
                            <rect opacity="0.5" x="11.364" y="20.364" width="16" height="2" rx="1"
                                transform="rotate(-90 11.364 20.364)" fill="black"></rect>
                            <rect x="4.36396" y="11.364" width="16" height="2" rx="1" fill="black"></rect>
                        </svg>
                    </span>
                    Създай производител
                </a>
            </div>
        </div>
        <div class="card-body py-3">
            @if ($duplicate_url)
                <div class="alert alert-danger">
                    <h4><a href="#" id="show-duplicated-url" class="mb-1 text-dark">Има {{ $duplicate_url * 2 }} марки с еднакви url-и. Това може
                            да
                            доведе
                            до бъгове. Моля променете ги. </a></h4>
                </div>
            @endif
            <div class="collapse" id="mass-action-wrapper">
                <span class="mt-2 fw-bold fs-6">Избрани <span id="products-selected-count">0</span> производители</span>

                <div class="row mt-5">
                    <div class="col-md-10">
                        <form action="{{ route('admin.manufacturers-mass.remove') }}" method="POST" id="categories-remove"
                            class="mb-2">
                            @csrf
                            @method('PUT')

                            <div class="product-list">
                                <div class="col-md-3">
                                    <button class="btn btn-danger" type="button" id="remove-category-btn">Изтрий
                                        производителите</button>
                                </div>
                            </div>
                        </form>
                        <form action="{{ route('admin.manufacturers-mass.promocode') }}" method="POST"
                            id="categories-promocode-form">
                            @csrf
                            @method('PUT')

                            <div class="product-list">
                                <div class="col-md-3">
                                    <button class="btn btn-primary" type="button" id="add-promocode" data-bs-toggle="modal"
                                        data-bs-target="#kt_modal_1">Добави отстъпка</button>
                                </div>
                            </div>

                            <div class="modal fade" tabindex="-1" id="kt_modal_1">
                                <div class="modal-dialog">
                                    <div class="modal-content">
                                        <div class="modal-header">
                                            <h5 class="modal-title">Добави отстъпка в %</h5>

                                            <!--begin::Close-->
                                            <div class="btn btn-icon btn-sm btn-active-light-primary ms-2"
                                                data-bs-dismiss="modal" aria-label="Close">
                                                <span class="svg-icon svg-icon-2x"></span>
                                            </div>
                                            <!--end::Close-->
                                        </div>

                                        <div class="modal-body">
                                            <input type="text" class="form-control" name="promo_value" />
                                        </div>

                                        <div class="modal-footer">
                                            <button type="button" class="btn btn-light"
                                                data-bs-dismiss="modal">Затвори</button>
                                            <button type="submit" class="btn btn-primary">Запази</button>
                                        </div>
                                    </div>
                                </div>
                            </div>

                        </form>
                    </div>
                </div>
            </div>





            <div class="table-responsive">
                <table id="categories_table" class="table table-row-dashed table-row-gray-300 align-middle gs-0 gy-4">
                    <thead>
                        <tr class="fw-bolder text-muted">
                            <th>#</th>
                            <th>Наименование</th>
                            <th>Тип</th>
                            <th>Отстъпка</th>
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
            let showDuplicatedUrls = false;
            $.ajaxSetup({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                }
            });

            let datatable = initDatatable();
            

            $('#search_button').on('click', function(e) {
                e.preventDefault();
                toggleRemoveFiltersButton()
                datatable.draw();
            });
            $('#show-duplicated-url').on('click', function(e) {
                e.preventDefault();
                toggleRemoveFiltersButton()
                showDuplicatedUrls = true;
                datatable.draw();
            });

            $('#search_input').on('change', function(e) {
                datatable.draw();
            });

            $('#remove_filters').on('click', function(e) {
                datatable.destroy();
                e.preventDefault();
                $('#search_input').val(null);
                $('#visibility').val('all').trigger('change');
                datatable = initDatatable();
            })

            const searchInput = document.getElementById('search_input');
            const visibilitySelect = document.getElementById('visibility');
            const removeFiltersButton = document.getElementById('remove_filters');

            searchInput.addEventListener('input', toggleRemoveFiltersButton);
            visibilitySelect.addEventListener('change', toggleRemoveFiltersButton);

            function toggleRemoveFiltersButton() {
                const anyFilterApplied = searchInput.value.trim() !== '' ||
                    visibilitySelect.value !== 'all';
                removeFiltersButton.style.display = anyFilterApplied ? 'inline-block' : 'none';
            }


            function initDatatable() {
                return $('#categories_table').DataTable({
                    "processing": true,
                    "serverSide": true,
                    "pageLength": 10,
                    "ordering": false,
                    "ajax": {
                        "url": "{{ route('data.manufacturers.datatable') }}",
                        "type": "POST",
                        "data": function(d) {
                            d['name'] = $("#search_input").val();
                            d['type'] = $('#visibility').val();
                            d['show_duplicated_urls'] = showDuplicatedUrls;
                        },
                    },
                    // Selecting rows with checkboxes
                    select: {
                        style: 'multi',
                        selector: 'td:first-child .kt-checkable'
                    },
                    // Make the title of the first column a checkbox
                    headerCallback: function headerCallback(thead, data, start, end, display) {
                        thead.getElementsByTagName('th')[0].innerHTML =
                            "\n                <label class=\"kt-checkbox kt-checkbox--single kt-checkbox--solid kt-checkbox--brand\">\n                    <input type=\"checkbox\" value=\"\" class=\"form-check-input kt-group-checkable\">\n                    <span></span>\n                </label>";
                    },
                    dom: "<'row'<'col-sm-12'ti>><'row'<'col-sm-12 col-md-5'l><'col-sm-12 col-md-7 dataTables_pager'p>>" +
                        "<'row'<'col-sm-12'ti>><'row'<'col-sm-12 col-md-5'l><'col-sm-12 col-md-7 dataTables_pager'p>>",
                    columnDefs: [ // Make the first column a checkbox
                        {
                            targets: 0,
                            orderable: false,
                            ordering: false,
                            width: 20,
                            render: function render(data, type, full, meta) {
                                return "\n                            <label class=\"kt-checkbox kt-checkbox--single kt-checkbox--solid kt-checkbox--brand\">\n                                <input type=\"checkbox\" value=\"" +
                                    data +
                                    "\" class=\"form-check-input kt-checkable\">\n                                <span></span>\n                            </label>";
                            }
                        }
                    ],
                    "columns": [{
                            "data": "DT_RowIndex",
                            "width": "5%"
                        },
                        {
                            "data": "name",
                            "width": "30%",
                            "text-align": "center",
                        },
                        {
                            "data": "type",
                            "width": "25%",
                            "text-align": "center",
                        },
                        {
                            "data": "discount",
                            "width": "25%",
                            "text-align": "center",
                        },
                        {
                            "data": "action",
                            "width": "10px.",
                            "className": "text-right"
                        },
                    ],
                });
            }
            datatable.on('draw', function() {
                toggleRemoveFiltersButton();
            });

            function fill_ids(list_id) {
                // Get the row data of the selected documents
                var rows = datatable.rows({
                    selected: true
                }).data();
                var ids_html = '';
                rows.each(function(row) {
                    ids_html += '<input name="categories[]" type="hidden" value="' + row.id + '">';
                });
                return $(list_id).html(ids_html);
            }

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

            $('#remove-category-btn').click(function(e) {
                Swal.fire({
                    title: "Сигурен ли си, че искаш да изтриеш производителите?",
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
                        fill_ids('.product-list').promise().done(function() {
                            $('#categories-remove').submit();
                        });
                    }
                });

            });

            $('#add-promocode').click(function(e) {
                fill_ids('.product-list').promise().done(function() {
                    // $('#categories-promocode-form').submit();
                });

                $('#add-promocode').click(function(e) {
                    $('#categories-promocode-form').submit();
                });
                // Swal.fire({
                //     title: "Сигурен ли си, че искаш да изтриеш производителите?",
                //     type: "warning",
                //     showCancelButton: true,
                //     confirmButtonText: 'Изтрий',
                //     cancelButtonText: 'Назад',
                //     customClass: {
                //         confirmButton: 'btn',
                //         cancelButton: 'btn btn-light'
                //     },
                //     confirmButtonColor: '#e3342f',
                //     reverseButtons: true
                // }).then((result) => {
                //     if (result.value) {
                //         fill_ids('.product-list').promise().done(function() {
                //             $('#categories-promocode-form').submit();
                //         });
                //     }
                // });

            });
        });
    </script>
@endpush
