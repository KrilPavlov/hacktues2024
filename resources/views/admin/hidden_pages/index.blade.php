@extends('layouts.admin')

@push('styles')
<link href="{{ asset('assets/plugins/custom/datatables/datatables.bundle.css') }}" rel="stylesheet" type="text/css" />
@endpush

@section('title', 'Скрити страници')
@section('header_title', 'Скрити страници')

@section('content')
@include('admin.hidden_pages.create')
@include('admin.hidden_pages.edit')
<div class="card card-flush">
    <div class="card-header mt-6">
        @include('partials.admin.datatables.search')

        <div class="card-toolbar">
            <a class="btn btn-light-primary create_modal_form_btn">
                {!! getSvgIcon('assets/media/icons/duotune/general/gen035.svg', 'svg-icon svg-icon-3') !!}
                Добави страница
            </a>
        </div>

    </div>
    <!--begin::Card body-->
    <div class="card-body pt-0">
        <!--begin::Table-->
        <table class="table align-middle table-row-dashed fs-6 gy-5 mb-0" id="pages_datatable" data-load-route="{{ route('data.hidden_pages.datatable') }}">
            <!--begin::Table head-->
            <thead>
                <!--begin::Table row-->
                <tr class="text-start text-gray-400 fw-bolder fs-7 text-uppercase gs-0">
                    <th>Относно</th>
                    <th>URL</th>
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
            let route = $('#pages_datatable').data('load-route')

            return $('#pages_datatable').DataTable({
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
                columns: [
                    {
                        data: "title",
                        name: "title",
                        width: 700
                    },
                    {
                        data: "url",
                        name: "url",
                        width: 700
                    },
                    {
                        data: "action",
                        name: "action",
                        className: "text-end",
                        width: 150
                    }
                ]
            })
        }
        var datatable = fill_datatable();

        // Search at the press of a button
        $('#search_button').on('click', function(e) {
            e.preventDefault();
            $('#pages_datatable').DataTable().destroy();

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
        datatable.on('click', '.delete-resource', function(event) {
            event.preventDefault()

            let delete_route = $(this).data('delete-route')
            let row_id = $(this).data('row-id')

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
        })
    })
</script>

@endpush