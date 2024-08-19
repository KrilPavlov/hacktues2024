@extends('layouts.admin')

@push('styles')
<link href="{{ asset('assets/plugins/custom/datatables/datatables.bundle.css') }}" rel="stylesheet" type="text/css" />
@endpush

@section('title', 'Заявки за връщане')
@section('header_title', 'Заявки за връщане')

@section('content')
<div class="card card-flush">
    <div class="card-header mt-6">
        @include('partials.admin.datatables.search')
    </div>
    <!--begin::Card body-->
    <div class="card-body pt-0">
        <!--begin::Table-->
        <table class="table align-middle table-row-dashed fs-6 gy-5 mb-0" id="returns_datatable" data-load-route="{{ route('data.returns.datatable') }}">
            <!--begin::Table head-->
            <thead>
                <!--begin::Table row-->
                <tr class="text-start text-gray-400 fw-bolder fs-7 text-uppercase gs-0">
                    <th>#</th>
                    <th>Клиент</th>
                    <th>Причина</th>
                    <th>Тел. номер</th>
                    <th>Дата</th>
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

<div class="modal fade" id="dataModal" tabindex="-1" aria-labelledby="dataModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="dataModalLabel">Данни</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <p><strong>Причина на връщане:</strong> <span id="modal-reason"></span></p>
                <p><strong>Име на клиента:</strong> <span id="modal-name"></span></p>
                <p><strong>E-mail адрес:</strong> <span id="modal-mail"></span></p>
                <p><strong>Дата на поръчка:</strong> <span id="modal-date"></span></p>
                <p><strong>Номер на поръчка:</strong> <span id="modal-number"></span></p>
                <p><strong>Име на продукта:</strong> <span id="modal-item"></span></p>
                <p><strong>Код на продукта:</strong> <span id="modal-codenumber"></span></p>
                <p><strong>Причина за връщане (описание):</strong> <span id="modal-reason-text"></span></p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Затвори</button>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script src="{{ asset('assets/plugins/custom/datatables/datatables.bundle.js') }}"></script>
<script>
    $(document).ready(function() {
        function fill_datatable() {
            let route = $('#returns_datatable').data('load-route')

            return $('#returns_datatable').DataTable({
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
                        data: "id",
                        name: "id",
                    },
                    {
                        data: "name",
                        name: "name",
                    },
                    {
                        data: "reason",
                        name: "reason",
                    },
                    {
                        data: "phone",
                        name: "phone",
                    },
                    {
                        data: "date",
                        name: "date",
                    },
                    {
                        data: "action",
                        name: "action",
                        className: "text-end",
                    }
                ],
                order: [
                    [0, 'desc']
                ]

            })
        }
        var datatable = fill_datatable();

        // Search at the press of a button
        $('#search_button').on('click', function(e) {
            e.preventDefault();
            $('#returns_datatable').DataTable().destroy();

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

            deleteResource(delete_route, row_id)
        })

        $(document).on('click', '.show-data', function(event) {
            event.preventDefault();

            let route = $(this).data('route');
            console.log(route);

            $.ajax({
                url: route,
                method: 'GET',
                success: function(response) {
                    // Попълване на данните в модала
                    $('#modal-reason').text(response.data.reason);
                    $('#modal-name').text(response.data.name);
                    $('#modal-mail').text(response.data.mail);
                    $('#modal-date').text(response.data.date);
                    $('#modal-number').text(response.data.number);
                    $('#modal-item').text(response.data.item);
                    $('#modal-codenumber').text(response.data.code);
                    $('#modal-reason-text').text(response.data.text);

                    // Показване на модала
                    $('#dataModal').modal('show');
                },
                error: function(xhr, status, error) {
                    console.error('Неуспешно зареждане на данни:', error);
                    // Може да покажете съобщение за грешка
                }
            });
        });
    })
</script>

@endpush