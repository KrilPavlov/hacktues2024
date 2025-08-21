@extends('layouts.admin')

@section('title', 'LINSONMOTO Категории')
@section('header_title', 'LINSONMOTO Категории')

@section('content')

    <div class="card mb-5 mb-xl-8">
        <div class="card-header border-0 pt-5">
            <div class="d-flex align-items-end justify-content-end position-relative my-1 me-5">
                <div class="me-5">
                    <input type="text" class="form-control form-control-solid w-250px" id="search_input"
                        placeholder="Търсете по име на категория">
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
                <form method="POST" action="{{route('admin.import-linsonmoto-products')}}">
                    @csrf
                    <button class="btn btn-primary me-5" type="submit" onclick="return confirm('Сигурен ли си?')">Синхронизирай продуктите</button>
                </form>
                <a href="#" class="btn btn-danger me-5" id="remove_filters">
                    Изчисти филтрациите
                </a>
            </div>
            <div class="card-toolbar">
                <a href="{{ route('admin.categories.create') }}" class="btn btn-sm btn-light btn-active-primary">
                    <span class="svg-icon svg-icon-3">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24"
                            fill="none">
                            <rect opacity="0.5" x="11.364" y="20.364" width="16" height="2" rx="1"
                                transform="rotate(-90 11.364 20.364)" fill="black"></rect>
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

            </div>

            <div class="table-responsive">
                <table id="categories_table" class="table table-row-dashed table-row-gray-300 align-middle gs-0 gy-4">
                    <thead>
                        <tr class="fw-bolder text-muted">
                            <th>#</th>
                            <th>LINSONMOTO категория</th>
                            <th>MAXAUTO24 категория</th>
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
    <!-- Select2 CSS & JS -->
    {{-- <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script> --}}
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
                datatable = initDatatable();
            })

            const searchInput = document.getElementById('search_input');
            const removeFiltersButton = document.getElementById('remove_filters');

            searchInput.addEventListener('input', toggleRemoveFiltersButton);

            function toggleRemoveFiltersButton() {
                const anyFilterApplied = searchInput.value.trim() !== '';
                removeFiltersButton.style.display = anyFilterApplied ? 'inline-block' : 'none';
            }


            function initDatatable() {
                return $('#categories_table').DataTable({
                    "processing": true,
                    "serverSide": true,
                    "pageLength": 10,
                    "ordering": false,
                    "ajax": {
                        "url": "{{ route('data.linsonmoto-categories.datatable') }}",
                        "type": "POST",
                        "data": function(d) {
                            d['name'] = $("#search_input").val();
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

                    "columns": [{
                            "data": "DT_RowIndex",
                            "width": "5%"
                        },
                        {
                            "data": "linsonmoto_category",
                            "width": "30%",
                            "text-align": "center",
                        },
                        {
                            "data": "maxauto_category",
                            "width": "25%",
                            "sortable": true
                        },
                    ],

                });
            }
            // datatable.on('draw', function() {
            //     toggleRemoveFiltersButton();
            // });
            datatable.on('draw', function() {
                $('.maxauto-select').each(function(index) {
                    const mySelect = $(this).select2({
                        placeholder: "-- Избери --",
                        allowClear: true,
                        width: 'resolve',
                    });
                    $(this).closest('td').on('click', function(e) {
                        e.stopPropagation();
                        mySelect.select2('open');
                    });
                });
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

            datatable.on('change', '.maxauto-select', function() {
                const categoryId = $(this).data('id');
                const selectedValue = $(this).val();

                $.ajax({
                    url: '{{ route('admin.linsonmoto-categories.update') }}',
                    type: 'POST',
                    data: {
                        category_id: categoryId,
                        maxauto_id: selectedValue
                    },
                    success: function(response) {
                        toastr.success('Успешно обновена категорията.');
                    },
                    error: function(xhr) {
                        toastr.error('Грешка при обновяване.');
                    }
                });
            });
        });
    </script>
@endpush
