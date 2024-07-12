@extends('layouts.admin')

@section('title', 'Категории')
@section('header_title', 'Категории')

@section('content')

<div class="card mb-5 mb-xl-8">
    <div class="card-header border-0 pt-5">
        <div class="d-flex align-items-end justify-content-end position-relative my-1 me-5">
            <div class="me-5">
                <input type="text" class="form-control form-control-solid w-250px" id="search_input" placeholder="Търсете по име на категория">
            </div>
            <div class="me-5">
                <select class="form-select form-select-solid w-250px" id="visibility" data-control="select2" data-placeholder="Видимост...">
                    <option value="all">Без значение на видимост</option>
                    <option value="0">Всички</option>
                    <option value="1">MaxAuto24</option>
                    <option value="2">B2b</option>
                </select>
            </div>
            <div class="me-5">
                <select class="form-select form-select-solid w-250px" id="type" data-control="select2" data-placeholder="Категория...">
                    <option value="all">Всички категории</option>
                    @foreach ($types as $type)
                    <option value="{{$type->id}}">{{$type->name}}</option>
                    @endforeach
                </select>
            </div>
            <a href="#" class="btn btn-icon btn-primary me-5" id="search_button">
                <span class="svg-icon svg-icon-1">
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none">
                        <rect opacity="0.5" x="17.0365" y="15.1223" width="8.15546" height="2" rx="1" transform="rotate(45 17.0365 15.1223)" fill="black"></rect>
                        <path d="M11 19C6.55556 19 3 15.4444 3 11C3 6.55556 6.55556 3 11 3C15.4444 3 19 6.55556 19 11C19 15.4444 15.4444 19 11 19ZM11 5C7.53333 5 5 7.53333 5 11C5 14.4667 7.53333 17 11 17C14.4667 17 17 14.4667 17 11C17 7.53333 14.4667 5 11 5Z" fill="black"></path>
                    </svg>
                </span>
            </a>
            <a href="#" class="btn btn-danger me-5" id="remove_filters">
                Изчисти филтрациите
            </a>
        </div>
        <div class="card-toolbar">
            <a href="{{ route('admin.categories.sorting') }}" class="btn btn-sm btn-primary btn-active-info">
                <!--begin::Svg Icon | path: assets/media/icons/duotune/arrows/arr032.svg-->
                <span class="svg-icon svg-icon-muted svg-icon-3"><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none">
                <path d="M7 6.59998V20C7 20.6 7.4 21 8 21C8.6 21 9 20.6 9 20V6.59998H7ZM15 17.4V4C15 3.4 15.4 3 16 3C16.6 3 17 3.4 17 4V17.4H15Z" fill="black"/>
                <path opacity="0.3" d="M3 6.59999H13L8.7 2.3C8.3 1.9 7.7 1.9 7.3 2.3L3 6.59999ZM11 17.4H21L16.7 21.7C16.3 22.1 15.7 22.1 15.3 21.7L11 17.4Z" fill="black"/>
                </svg></span>
                <!--end::Svg Icon-->
                Подредба
            </a>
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
            <span class="mt-2 fw-bold fs-6">Избрани <span id="products-selected-count">0</span> категории</span>

            <div class="row mt-5">
                <div class="col-md-10">
                    <form action="{{ route('admin.categories-mass.update') }}" method="POST" id="category-mass-form">
                        @csrf
                        @method('PUT')

                        <div class="row mb-4">
                            <div class="col-md-3">
                                <div class="form-group">
                                    <input class="form-control" id="promo" type="number" name="promo_percent" placeholder="Отстъпка %">
                                </div>
                            </div>
                            <div class="col-md-2">
                                <button class="btn btn-primary" type="button" id="update-products-btn">Запази</button>
                            </div>
                            <div class="col-md-3">
                                <button class="btn btn-danger" type="button" id="remove-promo-btn">Премахни промоция</button>
                            </div>
                            <div class="col-md-3">
                                <button class="btn btn-danger" type="button" id="remove-category-btn">Изтрий категории</button>
                            </div>
                        </div>

                        <div class="product-list">

                        </div>
                    </form>
                </div>
            </div>
        </div>
        <form action="{{ route('admin.categories-mass.promo-remove') }}" method="POST" id="category-promo-remove">
            @csrf
            @method('PUT')

            <div class="product-list">

            </div>
        </form>
        <form action="{{ route('admin.categories-mass.remove') }}" method="POST" id="categories-remove">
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
                        <th>Видимост</th>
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
            toggleRemoveFiltersButton()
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
            $('#type').val('all').trigger('change');
            datatable = initDatatable();
        })

        const searchInput = document.getElementById('search_input');
        const visibilitySelect = document.getElementById('visibility');
        const typeSelect = document.getElementById('type');
        const removeFiltersButton = document.getElementById('remove_filters');

        searchInput.addEventListener('input', toggleRemoveFiltersButton);
        visibilitySelect.addEventListener('change', toggleRemoveFiltersButton);
        typeSelect.addEventListener('change', toggleRemoveFiltersButton);

        function toggleRemoveFiltersButton() {
            const anyFilterApplied = searchInput.value.trim() !== '' ||
                visibilitySelect.value !== 'all' ||
                typeSelect.value !== 'all';
            removeFiltersButton.style.display = anyFilterApplied ? 'inline-block' : 'none';
        }


        function initDatatable() {
            return $('#categories_table').DataTable({
                "processing": true,
                "serverSide": true,
                "pageLength": 10,
                "ordering": false,
                "ajax": {
                    "url": "{{ route('data.categories.datatable') }}",
                    "type": "POST",
                    "data": function(d) {
                        d['name'] = $("#search_input").val();
                        d['visibility'] = $('#visibility').val();
                        d['type'] = $('#type').val();
                    },
                },
                // Selecting rows with checkboxes
                select: {
                    style: 'multi',
                    selector: 'td:first-child .kt-checkable'
                },
                // Make the title of the first column a checkbox
                headerCallback: function headerCallback(thead, data, start, end, display) {
                    thead.getElementsByTagName('th')[0].innerHTML = "\n                <label class=\"kt-checkbox kt-checkbox--single kt-checkbox--solid kt-checkbox--brand\">\n                    <input type=\"checkbox\" value=\"\" class=\"form-check-input kt-group-checkable\">\n                    <span></span>\n                </label>";
                },
                dom: "<'row'<'col-sm-12'ti>><'row'<'col-sm-12 col-md-5'l><'col-sm-12 col-md-7 dataTables_pager'p>>" + "<'row'<'col-sm-12'ti>><'row'<'col-sm-12 col-md-5'l><'col-sm-12 col-md-7 dataTables_pager'p>>",
                columnDefs: [ // Make the first column a checkbox
                    {
                        targets: 0,
                        orderable: false,
                        ordering: false,
                        width: 20,
                        render: function render(data, type, full, meta) {
                            return "\n                            <label class=\"kt-checkbox kt-checkbox--single kt-checkbox--solid kt-checkbox--brand\">\n                                <input type=\"checkbox\" value=\"" + data + "\" class=\"form-check-input kt-checkable\">\n                                <span></span>\n                            </label>";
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
                        "data": "parent",
                        "width": "25%",
                        "sortable": true
                    },
                    {
                        "data": "visibility",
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
                title: "Сигурен ли си че искаш да изтриеш категориите?",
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
                    fill_ids('.product-list').promise().done(function() {
                        $('#categories-remove').submit();
                    });
                }
            });

        });

        $('#remove-promo-btn').click(function(e) {
            Swal.fire({
                title: "Сигурен ли си че искаш да премахнеш промоциите на всички продукти от тази категория?",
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
                    fill_ids('.product-list').promise().done(function() {
                        $('#category-promo-remove').submit();
                    });
                }
            });

        });

        $('#update-products-btn').click(function(e) {

            Swal.fire({
                title: "Сигурен ли си че искаш да сложиш промоция на всички продукти от избраните категории?",
                icon: "warning",
                showCancelButton: true,
                confirmButtonText: 'Да',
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
                        $('#category-mass-form').submit();
                    });
                }
            });
        });

    });
</script>
@endpush
