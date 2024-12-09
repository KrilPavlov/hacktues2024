@extends('layouts.admin')

@push('styles')
    <link href="{{ asset('assets/plugins/custom/datatables/datatables.bundle.css') }}" rel="stylesheet" type="text/css" />
@endpush

@section('title', 'Безплатна доставка')
@section('header_title', 'Безплатна доставка')

@section('content')
    <div class="card card-flush">
        <div class="card-header mt-6">
            {{-- @include('partials.admin.datatables.search') --}}
        </div>
        <!--begin::Card body-->
        <div class="card-body pt-0 row">
            <!--begin::Table-->
            <div class="card shadow-sm col me-3">
                <div class="card-header">
                    <h3 class="card-title">По продукти</h3>
                    <div class="card-toolbar">
                        <a href="{{route('admin.free-delivery.products')}}" type="button" class="btn btn-sm btn-light">
                            Виж
                        </a>
                    </div>
                </div>
                <div class="card-body p-0">
                    <div class="card-p mb-10">Тук може да задавате безплатна доставка за конкретни продукти.
                    </div>

                    <div class="text-center px-4">
                        <img class="mw-100 mh-300px card-rounded-bottom" alt="" src="examples.png" />
                    </div>
                </div>
            </div>
            <div class="card shadow-sm col me-3">
                <div class="card-header">
                    <h3 class="card-title">По категории</h3>
                    <div class="card-toolbar">
                        <a href="{{route('admin.free-delivery.categories')}}" type="button" class="btn btn-sm btn-light">
                            Виж
                        </a>
                    </div>
                </div>
                <div class="card-body p-0">
                    <div class="card-p mb-10">Тук може да задавате безплатна доставка по категории. Всички продукти от избраната категория ще бъдат с безплатна доставка.
                    </div>

                    <div class="text-center px-4">
                        <img class="mw-100 mh-300px card-rounded-bottom" alt="" src="examples.png" />
                    </div>
                </div>
            </div>
            <div class="card shadow-sm col me-3">
                <div class="card-header">
                    <h3 class="card-title">По производител</h3>
                    <div class="card-toolbar">
                        <a href="{{route('admin.free-delivery.manufacturers')}}" type="button" class="btn btn-sm btn-light">
                            Виж
                        </a>
                    </div>
                </div>
                <div class="card-body p-0">
                    <div class="card-p mb-10">Тук може да задавате безплатна доставка по производители. Всички продукти от избрания производител ще бъдат с безплатна доставка.
                    </div>

                    <div class="text-center px-4">
                        <img class="mw-100 mh-300px card-rounded-bottom" alt="" src="examples.png" />
                    </div>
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
