@extends('layouts.admin')

@push('styles')
    <link href="{{ asset('assets/plugins/custom/datatables/datatables.bundle.css') }}" rel="stylesheet" type="text/css" />
@endpush

@section('title', 'Клиенти')
@section('header_title', 'Клиенти')

@section('content')
    <div class="card mb-5 mb-xl-8" style="width: 100%;">
        <div class="card-header border-0 pt-5">
            <div class="d-flex align-items-center position-relative my-1 me-5 flex-wrap gap-2">
                <div class="me-5">
                    <input type="text" class="form-control form-control-solid w-250px" id="search_input"
                        placeholder="Име/телефон/имейл">
                </div>
                <div class="me-5">
                    <select id="b2b_filter" class="form-select form-select-solid w-150px">
                        <option value="0">B2C клиенти</option>
                        <option value="1">B2B клиенти</option>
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
            </div>

            <div class="card-toolbar">
                <a href="{{ route('admin.customers.create') }}" class="btn btn-sm btn-light btn-active-primary">
                    <span class="svg-icon svg-icon-3">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24"
                            fill="none">
                            <rect opacity="0.5" x="11.364" y="20.364" width="16" height="2" rx="1"
                                transform="rotate(-90 11.364 20.364)" fill="black"></rect>
                            <rect x="4.36396" y="11.364" width="16" height="2" rx="1" fill="black"></rect>
                        </svg>
                    </span>
                    Създай клиент
                </a>
            </div>
        </div>
        <div class="card-body py-3">
            <div class="table-responsive">

                <!-- <div class="d-flex justify-content-center align-items-center vh-100" style="display: none;" id="loading_spinner">
                        <div class="spinner-border text-primary" role="status">
                            <span class="sr-only">Loading...</span>
                        </div>
                    </div> -->
                <div id="loading_spinner" style="display: none;">Зареждане...</div>

                <table id="customers_users" class="table table-row-dashed table-row-gray-300 align-middle gs-0 gy-4">
                    <thead>
                        <tr class="fw-bolder text-muted">
                            <th>Име и фамилия</th>
                            <th>Телефон</th>
                            <th>E-mail адрес</th>
                            <th>Брой поръчки</th>
                            <th>Действия</th>
                        </tr>
                    </thead>
                    <tbody></tbody>
                </table>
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
                $('#search_input').on('change', function(e) {
                    datatable.draw();
                });
                $('#b2b_filter').on('change', function() {
                    datatable.draw();
                });

                function initDatatable() {
                    return $('#customers_users').DataTable({
                        "processing": true,
                        "serverSide": true,
                        "pageLength": 25,
                        "ordering": true,
                        "columnDefs": [{
                                "orderable": false,
                                "targets": [4, 0, 1, 2]
                            } // например колоната "action"
                        ],
                        "ajax": {
                            "url": "{{ route('data.customers.datatable') }}",
                            "type": "POST",
                            "data": function(d) {
                                d['name'] = $("#search_input").val();
                                d['b2b'] = $("#b2b_filter").val();
                            },
                            "beforeSend": function() {
                                $('#loading_spinner').show();
                            },
                            "complete": function() {
                                $('#loading_spinner').hide();
                            }
                        },

                        "columns": [{
                                "data": "name",
                                "orderable": false
                            },
                            {
                                "data": "phone",
                                "orderable": false
                            },
                            {
                                "data": "email",
                                "orderable": false
                            },
                            {
                                "data": "orders",
                                "name": "orders_count",
                                "orderable": true
                            },
                            {
                                "data": "action",
                                "width": "10px.",
                                "className": "text-right"
                            },
                        ],

                    });
                }

                const searchInput = document.getElementById('search_input');
                const removeFiltersButton = document.getElementById('remove_filters');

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

            });
        </script>
    @endpush
