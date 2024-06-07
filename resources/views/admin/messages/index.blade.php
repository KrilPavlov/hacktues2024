@extends('layouts.admin')

@section('title', 'Съобщения')
@section('header_title', 'Съобщения')

@section('content')
<div class="card mb-5 mb-xl-8" style="width: 100%;">
    <div class="card-body py-3">
        @component('components.admin.create-button', ['route' => route('admin.messages.create'), 'icon' => getSvgIcon('assets/media/icons/duotune/general/gen035.svg', 'svg-icon svg-icon-3')])
        Добави ново съобщение
        @endcomponent
        <div class="table-responsive">
            <table id="messages" class="table table-row-dashed table-row-gray-300 align-middle gs-0 gy-4">
                <thead>
                    <tr class="fw-bolder text-muted">
                        <!-- <th>Маркирай</th> -->
                        <th>Наименование</th>
                        <th>Категория</th>
                        <th>Валидност</th>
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

        $('#search_input').on('change', function(e) {
            datatable.draw();
        });

        function initDatatable() {
            return $('#messages').DataTable({
                "processing": true,
                "serverSide": true,
                "pageLength": 25,
                "ordering": false,
                "ajax": {
                    "url": "{{ route('data.messages.datatable') }}",
                    "type": "POST",
                    "data": function(d) {
                        d['name'] = $("#search_input").val();
                    },
                },
                "columns": [{
                        "data": "name",
                        "width": "30%"
                    },
                    {
                        "data": "type",
                    },
                    {
                        "data": "period",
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