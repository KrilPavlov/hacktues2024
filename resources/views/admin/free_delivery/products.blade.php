@extends('layouts.admin')

@push('styles')
    <link href="{{ asset('assets/plugins/custom/datatables/datatables.bundle.css') }}" rel="stylesheet" type="text/css" />
@endpush

@section('title', 'Продукти')
@section('header_title', 'Продукти')

@section('content')
    <div class="card card-flush">
        <div class="card-header mt-6">
            <div class="card-toolbar">
                <button class="btn btn-sm btn-light btn-active-primary me-2" data-bs-toggle="modal"
                    data-bs-target="#addProductModal">
                    <span class="svg-icon svg-icon-3">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24"
                            fill="none">
                            <rect opacity="0.5" x="11.364" y="20.364" width="16" height="2" rx="1"
                                transform="rotate(-90 11.364 20.364)" fill="black"></rect>
                            <rect x="4.36396" y="11.364" width="16" height="2" rx="1" fill="black"></rect>
                        </svg>
                    </span>
                    Добави продукт
                </button>
            </div>
        </div>
        <!--begin::Card body-->
        <div class="card-body pt-0">
            <div class="collapse" id="mass-action-wrapper">
                <span class="mt-2 fw-bold fs-6">Избрани <span id="products-selected-count">0</span> продукта</span>

                {{-- <div class="row">
                    <div class="col-md-10">
                        <form action="{{ route('admin.products-mass.update') }}" method="POST" id="product-form">
                            @csrf
                            @method('POST')

                            <div class="row mb-4 mt-5">
                                <button type='button' class="btn btn-warning btn-sm"> Премахни безплатната доставка
                                </button>
                            </div>
                            <div class="product-list">

                            </div>
                        </form>
                    </div>
                </div> --}}
            </div>

            <!--begin::Table-->
            <table class="table align-middle table-row-dashed fs-6 gy-5 mb-0" id="products_datatable"
                data-load-route="{{ route('data.free-delivery.products') }}">
                <!--begin::Table head-->
                <thead>
                    <!--begin::Table row-->
                    <tr class="text-start fw-bolder fs-7 text-uppercase gs-0">
                        <th>ID</th>
                        <th>Продукт</th>
                        <th>Категория</th>
                        <th>Начална дата</th>
                        <th>Крайна дата</th>
                        <th>Производител</th>
                        <th>Действия</th>
                    </tr>
                    <!--end::Table row-->
                </thead>
                <!--end::Table head-->
                <!--begin::Table body-->
                <tbody class="fw-bold">

                </tbody>
                <!--end::Table body-->
            </table>
            <!--end::Table-->
        </div>
        <!--end::Card body-->
    </div>

    <div class="modal fade" id="addProductModal" tabindex="-1" aria-labelledby="addProductModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="addProductModalLabel">Добави продукт</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Затвори"></button>
                </div>
                <div class="modal-body">
                    <!-- Формата или съдържанието за добавяне на продукта -->
                    <form>
                        <div class="mb-3">
                            <label for="productName" class="form-label">Име на продукта</label>
                            <input type="text" class="form-control" id="productName"
                                placeholder="Въведи име на продукта">
                            <div id="suggestions"></div> <!-- Тук ще се показват резултатите -->

                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

@endsection

@push('scripts')
    <script src="{{ asset('assets/plugins/custom/datatables/datatables.bundle.js') }}"></script>
    <script>
        $(document).ready(function() {
            $("#search").val(localStorage.getItem("admin_products_search"));

            function fill_datatable() {
                var route = $("#products_datatable").data("load-route");
                var search = $("#search").val();

                return $("#products_datatable").DataTable({
                    processing: true,
                    serverSide: true,
                    ordering: false,
                    lengthMenu: [
                        [20, 50, 100, -1],
                        [20, 50, 100, "All"],
                    ],
                    ajax: {
                        url: route,
                        type: "POST",
                        data: {
                            search_name: search,
                        },
                        beforeSend: function() {
                            $("#loading_spinner").show();
                        },
                        complete: function() {
                            $("#loading_spinner").hide();
                        },
                    },
                    // Selecting rows with checkboxes
                    select: {
                        style: "multi",
                        selector: "td:first-child .kt-checkable",
                    },
                    // Make the title of the first column a checkbox
                    headerCallback: function headerCallback(
                        thead,
                        data,
                        start,
                        end,
                        display
                    ) {
                        thead.getElementsByTagName("th")[0].innerHTML =
                            '\n                <label class="kt-checkbox kt-checkbox--single kt-checkbox--solid kt-checkbox--brand">\n                    <input type="checkbox" value="" class="form-check-input kt-group-checkable">\n                    <span></span>\n                </label>';
                    },
                    dom: "<'row'<'col-sm-12'ti>><'row'<'col-sm-12 col-md-5'l><'col-sm-12 col-md-7 dataTables_pager'p>>" +
                        "<'row'<'col-sm-12'ti>><'row'<'col-sm-12 col-md-5'l><'col-sm-12 col-md-7 dataTables_pager'p>>",
                    columnDefs: [
                        // Make the first column a checkbox
                        {
                            targets: 0,
                            orderable: false,
                            width: 20,
                            render: function render(data, type, full, meta) {
                                return (
                                    '\n                            <label class="kt-checkbox kt-checkbox--single kt-checkbox--solid kt-checkbox--brand">\n                                <input type="checkbox" value="' +
                                    data +
                                    '" class="form-check-input kt-checkable">\n                                <span></span>\n                            </label>'
                                );
                            },
                        },
                    ],
                    columns: [{
                            data: "id",
                            name: "id",
                            width: 20,
                        },
                        {
                            data: "name",
                            name: "name",
                            width: 400,
                        },
                        {
                            data: "category",
                            name: "category",
                            width: 100,
                        },
                        {
                            data: "from",
                            name: "from",
                            width: 100,
                        },
                        {
                            data: "to",
                            name: "to",
                            width: 100,
                        },
                        {
                            data: "manufacturer",
                            name: "manufacturer",
                            width: 150,
                        },
                        {
                            data: "actions",
                            name: "actions",
                            className: "text-right",
                            width: 100,
                        },
                    ],
                });
            }

            var datatable = fill_datatable(); // Search at the press of a button

            $("#search").on("change", function(e) {
                $("#products_datatable").DataTable().destroy();
                datatable = fill_datatable();
            });

            function removeFilters() {
                $("#products_datatable").DataTable().destroy();
                $("#search").val(null);
                datatable = fill_datatable();
            }
            $("#remove_filters").on("click", function(e) {
                e.preventDefault();
                removeFilters();

            });
            datatable
                .on("select", function(e, dt, type, indexes) {
                    var rowData = datatable.rows(indexes).data().toArray();
                    var count = datatable
                        .rows({
                            selected: true,
                        })
                        .count();
                    $("#products-selected-count").html(count);

                    if (count > 0) {
                        $("#mass-action-wrapper").collapse("show");
                    } else {
                        $("#mass-action-wrapper").collapse("hide");
                    }
                })
                .on("deselect", function(e, dt, type, indexes) {
                    var rowData = datatable.rows(indexes).data().toArray();
                    var count = datatable
                        .rows({
                            selected: true,
                        })
                        .count();
                    $("#products-selected-count").html(count);

                    if (count > 0) {
                        $("#mass-action-wrapper").collapse("show");
                    } else {
                        $("#mass-action-wrapper").collapse("hide");
                    }
                }); // Check/uncheck all functionality

            datatable.on("change", ".kt-group-checkable", function() {
                var set = $(this).closest("table").find("td:first-child .kt-checkable");
                var checked = $(this).is(":checked");
                $(set).each(function() {
                    if (checked) {
                        $(this).prop("checked", true);
                        datatable.rows($(this).closest("tr")).select();
                    } else {
                        $(this).prop("checked", false);
                        datatable.rows($(this).closest("tr")).deselect();
                    }
                });
            });
            // datatable.on("draw", function() {
            //     toggleRemoveFiltersButton();
            // });

            function fill_ids(list_id) {
                // Get the row data of the selected documents
                var rows = datatable
                    .rows({
                        selected: true,
                    })
                    .data();
                var ids_html = "";
                rows.each(function(row) {
                    ids_html +=
                        '<input name="products[]" type="hidden" value="' +
                        row.id +
                        '">';
                });
                return $(list_id).html(ids_html);
            }

            $("#remove-mass-btn").click(function(e) {
                Swal.fire({
                    title: "Сигурен ли си че искаш да изтриеш продуктите?",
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
                        fill_ids(".product-list")
                            .promise()
                            .done(function() {
                                $("#product-remove-form").submit();
                            });
                    }
                });
            });
            const searchInput = document.getElementById("search");


            $('#productName').on('keyup', function() {
                var query = $(this).val();

                if (query.length >= 3) {
                    $.ajax({
                        url: "{{ route('admin.free-delivery.product-search') }}",
                        method: 'POST',
                        data: {
                            search: query
                        },
                        success: function(response) {
                            var suggestions = '';
                            if (response.success && response.products.length > 0) {
                                response.products.forEach(function(product) {
                                    suggestions +=
                                        '<li class="suggestion-item" data-id="' +
                                        product.id + '">' +
                                        '<table class="product-table">' +
                                        '<tr>' +
                                        '<td rowspan="2"><img src="' + product
                                        .image_url + '" alt="' + product.name +
                                        '" class="product-image" /></td>' +
                                        '<td class="product-name">' + product.name +
                                        '</td>' +
                                        '<td class="align-right"><button class="btn btn-primary add-product" data-id="' +
                                        product.id + '">Добави</button></td>'
                                    '</tr>' +
                                    '<tr>' +
                                    '<td class="product-code">(' + product.code +
                                        ')</td>' +
                                        '</tr>' +
                                        '</table>' +
                                        '</li>';
                                });
                                suggestions += '</ul>';
                            } else {
                                suggestions = '<div>Няма намерени продукти</div>';
                            }
                            $('#suggestions').html(suggestions); // Вмъкваме резултатите в div-а
                        }
                    });
                } else {
                    $('#suggestions').html('');
                }

            });
            $(document).on('click', '.add-product', function(event) {
                event.preventDefault();
                var productId = $(this).data('id');

                $.ajax({
                    url: "{{ route('admin.free-delivery.product-add') }}",
                    method: 'POST',
                    data: {
                        _token: "{{ csrf_token() }}",
                        product_id: productId
                    },
                    success: function(response) {
                        if (response.success) {
                            Swal.fire(response.msgTitle, response.message,
                            "success");
                            $('#products_datatable').DataTable().ajax.reload(null,
                                false);
                        } else {
                            Swal.fire("Опа", response.message, "error");
                        }
                    },
                    error: function() {
                        alert('Грешка при изпращане на заявката.');
                    }
                });

            });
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
                                    Swal.fire(data.msgTitle, data.message,
                                        "success");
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

<style>
    .suggestion-item {
        list-style-type: none;
        margin-bottom: 10px;
    }

    .product-table {
        width: 100%;
        border-collapse: collapse;
    }

    .product-table td {
        padding: 5px;
        vertical-align: middle;
    }

    .product-image {
        width: 50px;
        height: 50px;
        object-fit: cover;
    }

    .product-name {
        font-weight: bold;
    }

    .product-code {
        font-size: 0.9em;
        color: grey;
    }
</style>
