@extends('layouts.admin')

@push('styles')
    <link href="{{ asset('assets/plugins/custom/datatables/datatables.bundle.css') }}" rel="stylesheet" type="text/css" />
@endpush

@section('title', 'Пренасочвания')
@section('header_title', 'Пренасочвания')

@section('content')
    <div class="card card-flush">
        <div class="card-header mt-6">
            @include('partials.admin.datatables.search')
            @component('components.admin.create-button', [
                'route' => route('admin.redirects.create'),
                'icon' => getSvgIcon('assets/media/icons/duotune/general/gen035.svg', 'svg-icon svg-icon-3'),
            ])
                Добави пренасочване
            @endcomponent
        </div>
        <!--begin::Card body-->
        <div class="card-body pt-0">
            <!--begin::Table-->
            <table class="table align-middle table-row-dashed fs-6 gy-5 mb-0" id="redirects_datatable"
                data-load-route="{{ route('data.redirects.datatable') }}">
                <!--begin::Table head-->
                <thead>
                    <!--begin::Table row-->
                    <tr class="text-start text-gray-400 fw-bolder fs-7 text-uppercase gs-0">
                        <th>Линк</th>
                        <th>Пренасочване към</th>
                        <th>Код</th>
                        <th>Действия</th>
                    </tr>
                    <!--end::Table row-->
                </thead>
                <!--end::Table head-->
                <!--begin::Table body-->
                <tbody class="fw-bold text-gray-600">

                </tbody>
                <!--end::Table body-->
            </table>
            <!--end::Table-->
        </div>
        <!--end::Card body-->
    </div>
@endsection

@push('scripts')
    <script src="{{ asset('assets/plugins/custom/datatables/datatables.bundle.js') }}"></script>
    <script>
        $(document).ready(function() {
            function fill_datatable() {
                let route = $('#redirects_datatable').data('load-route')

                return $('#redirects_datatable').DataTable({
                    processing: true,
                    serverSide: true,
                    orderable: false,
                    ajax: {
                        url: route,
                        type: 'POST',
                        data: {
                            name: $('#search').val()
                        }
                    },
                    dom: "<'row'<'col-sm-12'ti>><'row'<'col-sm-12 col-md-5'l><'col-sm-12 col-md-7 dataTables_pager'p>>" +
                        "<'row'<'col-sm-12'ti>><'row'<'col-sm-12 col-md-5'l><'col-sm-12 col-md-7 dataTables_pager'p>>",
                    columns: [{
                            data: "old",
                            name: "old",
                        },
                        {
                            data: "new",
                            name: "new",
                        },
                        {
                            data: "code",
                            name: "code",
                        },
                        {
                            data: "action",
                            name: "action",
                            className: "text-end",
                        }
                    ]
                })
            }
            var datatable = fill_datatable();

            // Search at the press of a button
            $('#search_button').on('click', function(e) {
                e.preventDefault();
                $('#redirects_datatable').DataTable().destroy();

                datatable = fill_datatable();
            });

            datatable
                .on('select', function(e, dt, type, indexes) {
                    var rowData = datatable.rows(indexes).data().toArray();
                    var count = datatable.rows({
                        selected: true
                    }).count();

                    console.log(count)
                })
                .on('deselect', function(e, dt, type, indexes) {
                    var rowData = datatable.rows(indexes).data().toArray();
                    var count = datatable.rows({
                        selected: true
                    }).count();
                    console.log(count)
                });

            // Resource delete
            datatable.on("click", ".delete-resource", function(event) {
                event.preventDefault();
                let delete_route = $(this).data("delete-route");

                Swal.fire({
                    title: "Сигурен ли си ?",
                    type: "warning",
                    showCancelButton: true,
                    confirmButtonText: "Изтрий",
                    cancelButtonText: "Назад",
                    customClass: {
                        confirmButton: "btn",
                        cancelButton: "btn btn-light",
                    },
                    confirmButtonColor: "#e3342f",
                    reverseButtons: true,
                }).then((result) => {
                    if (result.value) {
                        $.ajax({
                                url: delete_route,
                                type: "DELETE",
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
                            });
                    }
                });
            });
        })
    </script>
@endpush
