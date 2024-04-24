@extends('layouts.admin')

@push('styles')
<link href="{{ asset('assets/plugins/custom/datatables/datatables.bundle.css') }}" rel="stylesheet" type="text/css" />
@endpush

@section('title', 'Модел-година')
@section('header_title', 'Моделин-година')

@section('content')
@include('admin.model_years.edit')
@include('admin.model_years.create')
<div class="card card-flush">
    <div class="card-header mt-6">
        <div class="card-title">
            <div class="d-flex align-items-center position-relative my-1 me-5">
                <input type="text" class="form-control form-control-solid w-250px" id="search" placeholder="Търси">
            </div>
            <div class="me-5">
                <select class="form-select form-select-solid w-250px" id="brands_search" data-control="select2">
                    <option value="all">Без значение от марка</option>
                </select>
            </div>
            <div class="me-5">
                <select class="form-select form-select-solid w-250px" id="models_search" data-control="select2">
                    <option value="all">Без значение от модел</option>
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

        @component('components.admin.create-button', ['route' => 'javascript:;', 'icon' => getSvgIcon('assets/media/icons/duotune/general/gen035.svg', 'svg-icon svg-icon-3')])
        Добави година
        @endcomponent
    </div>
    <!--begin::Card body-->
    <div class="card-body pt-0">
        <!--begin::Table-->
        <table class="table align-middle table-row-dashed fs-6 gy-5 mb-0" id="faqs_datatable" data-load-route="{{ route('data.model-year.datatable') }}">
            <!--begin::Table head-->
            <thead>
                <!--begin::Table row-->
                <tr class="text-start text-gray-400 fw-bolder fs-7 text-uppercase gs-0">
                    <th>#</th>
                    <th>Година</th>
                    <th>Модел</th>
                    <th>Производител</th>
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

        $('#search').val(localStorage.getItem('admin_search'));
        $('#brands_search').val(localStorage.getItem('admin_brand'));
        $('#brands_search').trigger('change');
        $('#models_search').val(localStorage.getItem('admin_model'));
        $('#models_search').trigger('change');

        function fill_datatable() {
            var brand = $('#brands_search').val();
            var search = $('#search').val();
            var model = $('#models_search').val();
            let route = $('#faqs_datatable').data('load-route')

            localStorage.setItem('admin_search', search);
            localStorage.setItem('admin_brand', brand);
            localStorage.setItem('admin_model', model);

            return $('#faqs_datatable').DataTable({
                processing: true,
                serverSide: true,
                orderable: false,
                ajax: {
                    url: route,
                    type: 'POST',
                    data: {
                        name: $('#search').val(),
                        brand: $('#brands_search').val(),
                        model: $('#models_search').val(),
                    }
                },
                dom: "<'row'<'col-sm-12'ti>><'row'<'col-sm-12 col-md-5'l><'col-sm-12 col-md-7 dataTables_pager'p>>" +
                    "<'row'<'col-sm-12'ti>><'row'<'col-sm-12 col-md-5'l><'col-sm-12 col-md-7 dataTables_pager'p>>",
                columns: [{
                        data: 'DT_RowIndex',
                        name: 'DT_RowIndex',
                        width: '10',
                        orderable: false,
                        searchable: false
                    },
                    {
                        data: "title",
                        name: "title",
                        width: 700,
                        orderable: false,
                    },
                    {
                        data: "model",
                        name: "model",
                        width: 700,
                        orderable: false,
                    },
                    {
                        data: "brand",
                        name: "brand",
                        width: 700,
                        orderable: false,
                    },
                    {
                        data: "action",
                        name: "action",
                        className: "text-end",
                        width: 150,
                        orderable: false,
                    }
                ]
            })
        }
        var datatable = fill_datatable();

        // Search at the press of a button
        $('#search_button').on('click', function(e) {
            e.preventDefault();
            $('#faqs_datatable').DataTable().destroy();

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
        var brandsUrl = "{{ route('admin.getBrands.json') }}";
        var modelsUrl = "{{ route('admin.getModels.json') }}";

        $('#models_search').select2({
            ajax: {
                url: modelsUrl,
                dataType: 'json',
                delay: 100,
                data: function(params) {
                    return {
                        q: params.term,
                        brands: ($('#brands_search').val())
                    };
                },
                processResults: function(data, params) {
                    var results = $.map(data, function(obj) {
                        return {
                            id: obj.id,
                            text: obj.name,
                            hasYears: obj.has_years
                        };
                    });

                    return {
                        results: results,
                    };
                },
                cache: true
            },
            placeholder: 'Изберете модел',
            // minimumInputLength: 2
        });


        $('#brands_search').select2({
            ajax: {
                url: brandsUrl,
                dataType: 'json',
                delay: 100,
                data: function(params) {
                    return {
                        q: params.term,
                    };
                },
                processResults: function(data, params) {
                    var results = $.map(data, function(obj) {
                        return {
                            id: obj.id,
                            text: obj.name,
                            hasModels: obj.has_models
                        };
                    });

                    return {
                        results: results,
                    };
                },
                cache: true
            },
            placeholder: 'Изберете марка',
            // minimumInputLength: 2
            initSelection: function(element, callback) {
                console.log('TEST' + selectedBrandId + '   -   ' + selectedBrandName);
                callback({
                    id: selectedBrandId,
                    text: selectedBrandName,
                });
            }
        }).on('select2:ready', function() {
            // Изпълнява се, когато select2 е напълно готов
            $('#brands_search').val(localStorage.getItem('admin_brand')).trigger('change');
        });

        $('.js-data-brands-ajax').select2({
            ajax: {
                url: brandsUrl,
                dataType: 'json',
                delay: 100,
                data: function(params) {
                    return {
                        q: params.term,
                    };
                },
                processResults: function(data, params) {
                    var results = $.map(data, function(obj) {
                        return {
                            id: obj.id,
                            text: obj.name,
                            hasModels: obj.has_models
                        };
                    });

                    return {
                        results: results,
                    };
                },
                cache: true
            },
            placeholder: 'Изберете модел',
            // minimumInputLength: 2
        });


        datatable.on('draw', function() {
            toggleRemoveFiltersButton();
        });

        $('#remove_filters').on('click', function(e) {
            datatable.destroy();
            e.preventDefault();
            $('#search').val(null);
            $('#brands_search').val('all').trigger('change');
            $('#models_search').val('all').trigger('change');
            datatable = fill_datatable();
        })

        const searchInput = document.getElementById('search');
        const brandsSelects = document.getElementById('brands_search');
        const modelsSelects = document.getElementById('models_search');
        const removeFiltersButton = document.getElementById('remove_filters');

        searchInput.addEventListener('input', toggleRemoveFiltersButton);
        brandsSelects.addEventListener('change', toggleRemoveFiltersButton);
        modelsSelects.addEventListener('change', toggleRemoveFiltersButton);

        function toggleRemoveFiltersButton() {
            const anyFilterApplied = searchInput.value.trim() !== '' ||
                brandsSelects.value !== 'all' || modelsSelects.value !== 'all';
            removeFiltersButton.style.display = anyFilterApplied ? 'inline-block' : 'none';
        }
    })
</script>

@endpush