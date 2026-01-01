@extends('layouts.admin')

@section('title', 'Поръчки')
@section('header_title', 'Поръчки')

@section('content')
    <div class="card mb-5 mb-xl-8" style="width: 100%;">
        <div class="card-header border-0 pt-5">
            @include('partials.admin.datatables.orders-search')
            <div class="card-toolbar">
                <a href="{{ route('admin.orders.create') }}" class="btn btn-sm btn-light btn-active-primary">
                    <span class="svg-icon svg-icon-3">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24"
                            fill="none">
                            <rect opacity="0.5" x="11.364" y="20.364" width="16" height="2" rx="1"
                                transform="rotate(-90 11.364 20.364)" fill="black"></rect>
                            <rect x="4.36396" y="11.364" width="16" height="2" rx="1" fill="black"></rect>
                        </svg>
                    </span>
                    Създай поръчка
                </a>
            </div>
        </div>
        <div class="card-body py-3">
            <div class="collapse" id="mass-action-wrapper">
                <span class="mt-2 fw-bold fs-6">Избрани <span id="products-selected-count">0</span> поръчки</span>

                <div class="row mt-5">
                    <div class="col-md-10">
                        <form action="{{ route('admin.orders-mass.update') }}" method="POST" id="product-form">
                            @csrf
                            @method('PUT')

                            <div class="row mb-4">
                                <div class="col-md-3">
                                    <select name="status" id="status_select" class="form-select" data-control="select2"
                                        data-placeholder="Промени статус">
                                        <option hidden></option>
                                        @foreach ($statuses as $status)
                                            <option value="{{ $status->id }}">{{ $status->name }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-md-2">
                                    <button class="btn btn-primary" type="button" id="update-items-btn">Запази</button>
                                </div>
                                <div class="col-md-3">
                                    <button class="btn btn-danger" type="button" id="remove-mass-btn">Изтрий
                                        поръчка</button>
                                </div>
                                <div class="product-list col-md-3">

                                </div>
                            </div>
                        </form>
                    </div>
                    <form action="{{ route('admin.orders-mass.remove') }}" method="POST" id="product-remove-form">
                        @csrf
                        @method('PUT')

                        <div class="product-list">

                        </div>
                    </form>
                </div>
            </div>
            <div class="table-responsive">

                <!-- <div class="d-flex justify-content-center align-items-center vh-100" style="display: none;" id="loading_spinner">
                        <div class="spinner-border text-primary" role="status">
                            <span class="sr-only">Loading...</span>
                        </div>
                    </div> -->
                <div id="loading_spinner" style="display: none;">Зареждане...</div>

                <table id="orders_table" class="table table-row-dashed table-row-gray-300 align-middle gs-0 gy-4">
                    <thead>
                        <tr class="fw-bolder text-muted">
                            <th>Маркирай</th>
                            <th>Текущ статус</th>
                            <th>Номер</th>
                            <th>Крайна сума</th>
                            <th>Име и фамилия</th>
                            <th>E-mail адрес</th>
                            <th>Телефон</th>
                            <th>Товарителница</th>
                            <th>Дата</th>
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
                datatable.draw();
            });
            $('#status').on('change', function(e) {
                datatable.draw();
            });
            $('#search_input').on('change', function(e) {
                datatable.draw();
            });
            $('#search_product').on('change', function(e) {
                datatable.draw();
            });
            $('#remove_filters').on('click', function(e) {
                datatable.destroy();
                e.preventDefault();
                $('#search_input').val(null);
                $('#search_product').val(null);
                $('#status').val('all').trigger('change');
                $('#kt_daterangepicker_4').val(null);
                datatable = initDatatable();
            })

            function initDatatable() {
                return $('#orders_table').DataTable({
                    "processing": true,
                    "serverSide": true,
                    "pageLength": 25,
                    "ordering": false,
                    "ajax": {
                        "url": "{{ route('data.orders.datatable') }}",
                        "type": "POST",
                        "data": function(d) {
                            d['name'] = $("#search_input").val();
                            d['product'] = $("#search_product").val();
                            d['daterange'] = $("#kt_daterangepicker_4").val();
                            d['status'] = $('#status').val();
                        },
                        "beforeSend": function() {
                            $('#loading_spinner')
                                .show(); // Показване на индикатора за зареждане преди изпращане на заявката
                        },
                        "complete": function() {
                            $('#loading_spinner')
                                .hide(); // Скриване на индикатора за зареждане след приключване на заявката
                        }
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
                    dom: "<'row'<'col-sm-12'ti>><'row'<'col-sm-12 col-md-5'l><'col-sm-12 col-md-7 dataTables_pager'p>>" +
                        "<'row'<'col-sm-12'ti>><'row'<'col-sm-12 col-md-5'l><'col-sm-12 col-md-7 dataTables_pager'p>>",
                    columnDefs: [ // Make the first column a checkbox
                        {
                            targets: 0,
                            orderable: false,
                            width: 20,
                            render: function render(data, type, full, meta) {
                                return "\n                            <label class=\"kt-checkbox kt-checkbox--single kt-checkbox--solid kt-checkbox--brand\">\n                                <input type=\"checkbox\" value=\"" +
                                    data +
                                    "\" class=\"form-check-input kt-checkable\">\n                                <span></span>\n                            </label>";
                            }
                        }
                    ],

                    "columns": [{
                            "data": "check",
                        },
                        {
                            "data": "status",
                            "className": "text-center"
                        },
                        {
                            "data": "number",
                        },
                        {
                            "data": "final_price",
                        },
                        {
                            "data": "names",
                        },
                        {
                            "data": "email",
                        },
                        {
                            "data": "phone",
                        },
                        {
                            "data": "tracking",
                        },
                        {
                            "data": "date",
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

            const searchInput = document.getElementById('search_input');
            const searchProduct = document.getElementById('search_product');
            const statusSelect = document.getElementById('status');
            const datepicker = document.getElementById('kt_daterangepicker_4');
            const removeFiltersButton = document.getElementById('remove_filters');

            searchInput.addEventListener('input', toggleRemoveFiltersButton);
            searchProduct.addEventListener('input', toggleRemoveFiltersButton);
            statusSelect.addEventListener('change', toggleRemoveFiltersButton);
            datepicker.addEventListener('change', toggleRemoveFiltersButton);

            function toggleRemoveFiltersButton() {

                const anyFilterApplied = searchInput.value.trim() !== '' ||
                    searchProduct.value.trim() !== '' ||
                    statusSelect.value !== 'all' || datepicker.value.trim() !== '';
                removeFiltersButton.style.display = anyFilterApplied ? 'inline-block' : 'none';
            }
            toggleRemoveFiltersButton();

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

            //Date range picker
            var start = moment().subtract(29, 'days');
            var end = moment();

            function cb(start, end) {
                if (start != "") {
                    $("#kt_daterangepicker_4").html(start.format("DD/MM/YYYY") + " - " + end.format(
                        "MMMM D, YYYY"));
                } else {
                    $("#kt_daterangepicker_4").val(null);
                }
            }

            $("#kt_daterangepicker_4").daterangepicker({
                startDate: moment('2020-01-01'),
                endDate: moment(),
                //autoUpdateInput: false,
                ranges: {
                    "Всички": [moment('2020-01-01'), moment()],
                    "Днес": [moment(), moment()],
                    "Вчера": [moment().subtract(1, "days"), moment().subtract(1, "days")],
                    "Последни 7 дни": [moment().subtract(6, "days"), moment()],
                    "Последни 30 дни": [moment().subtract(29, "days"), moment()],
                    "Този месец": [moment().startOf("month"), moment().endOf("month")],
                    "Миналия месец": [moment().subtract(1, "month").startOf("month"), moment().subtract(1,
                        "month").endOf("month")],
                },
                locale: {
                    format: "DD/MM/YYYY"
                }
            }, cb);

            $("#kt_daterangepicker_4").on("apply.daterangepicker", function(ev, picker) {
                if (picker.chosenLabel === "Всички") {
                    $("#kt_daterangepicker_4").val(null);
                } else {
                    $(this).val(picker.startDate.format("DD/MM/YYYY") + " - " + picker.endDate.format(
                        "DD/MM/YYYY"));
                }
            });

            cb(start, end);

            datatable.on('select', function(e, dt, type, indexes) {
                var rowData = datatable.rows(indexes).data().toArray();
                var count = datatable.rows({
                    selected: true
                }).count();
                $('#products-selected-count').html(count);

                if (count > 0) {
                    $('#mass-action-wrapper').collapse('show');
                } else {
                    $('#mass-action-wrapper').collapse('hide');
                }
            }).on('deselect', function(e, dt, type, indexes) {
                var rowData = datatable.rows(indexes).data().toArray();
                var count = datatable.rows({
                    selected: true
                }).count();
                $('#products-selected-count').html(count);

                if (count > 0) {
                    $('#mass-action-wrapper').collapse('show');
                } else {
                    $('#mass-action-wrapper').collapse('hide');
                }
            }); // Check/uncheck all functionality

            function fill_ids(list_id) {
                // Get the row data of the selected documents
                var rows = datatable.rows({
                    selected: true
                }).data();
                var ids_html = '';
                rows.each(function(row) {
                    ids_html += '<input name="orders[]" type="hidden" value="' + row.id + '">';
                });
                return $(list_id).html(ids_html);
            }

            $('#remove-mass-btn').click(function(e) {
                Swal.fire({
                    title: "Сигурен ли си че искаш да изтриеш продуктите?",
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
                            $('#product-remove-form').submit();
                        });
                    }
                });

            });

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
            $('#update-items-btn').click(function(e) {

                Swal.fire({
                    title: "Сигурен ли си че искаш да промениш статуса?",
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
                            $('#product-form').submit();
                        });
                    }
                });
            });

        });
    </script>
@endpush

{{-- @if ($fast_order)

    @push('head_scripts')
        <!--Consent Preferences -->
        <script>
            // Define dataLayer and the gtag function.
            window.dataLayer = window.dataLayer || [];

            function gtag() {
                dataLayer.push(arguments);
            }

            // Default ad_storage to 'denied' as a placeholder
            // Determine actual values based on your own requirements
            gtag('consent', 'default', {
                'analytics_storage': 'granted',
                'ad_storage': 'denied'
            });
        </script>

        <!-- Google tag (gtag.js) -->
        <script async src="https://www.googletagmanager.com/gtag/js?id=AW-803551334"></script>
        <script>
            (function(w, d, s, l, i) {

                w[l] = w[l] || [];

                w[l].push({

                    'gtm.start': new Date().getTime(),

                    event: 'gtm.js'

                });

                var f = d.getElementsByTagName(s)[0],

                    j = d.createElement(s),

                    dl = l != 'dataLayer' ? '&l=' + l : '';

                j.async = true;

                j.src =

                    'https://www.googletagmanager.com/gtm.js?id=' + i + dl;

                f.parentNode.insertBefore(j, f);

            })(window, document, 'script', 'dataLayer', 'GTM-NVZLHD4');





            window.dataLayer = window.dataLayer || [];

            function gtag() {
                dataLayer.push(arguments);
            }
            gtag('js', new Date());

            gtag('config', 'AW-803551334');
        </script>

        <!-- Meta Pixel Code -->
        <script>
            ! function(f, b, e, v, n, t, s) {
                if (f.fbq) return;
                n = f.fbq = function() {
                    n.callMethod ?
                        n.callMethod.apply(n, arguments) : n.queue.push(arguments)
                };
                if (!f._fbq) f._fbq = n;
                n.push = n;
                n.loaded = !0;
                n.version = '2.0';
                n.queue = [];
                t = b.createElement(e);
                t.async = !0;
                t.src = v;
                s = b.getElementsByTagName(e)[0];
                s.parentNode.insertBefore(t, s)
            }(window, document, 'script',
                'https://connect.facebook.net/en_US/fbevents.js');
            fbq('init', '872783643158228');
        </script>

        <noscript><img height="1" width="1" style="display:none"
                src="https://www.facebook.com/tr?id=872783643158228&ev=PageView&noscript=1" /></noscript>
        <!-- End Meta Pixel Code -->

        <script>
            /*fbq('track', 'Purchase', {
                    content_ids: [{{ $fast_order->itemsRelation->implode('item', ',') }}],
                    content_type: 'product',
                    value: {{ $fast_order->amount }},
                    currency: 'EUR'
                });*/

            window.dataLayer = window.dataLayer || [];
            window.dataLayer.push({
                'event': 'formSubmission',
                'formType': 'fastOrder',
                'productUrl': "{{ route('items.show', $fast_order->itemsRelation()->first()->itemRelation) }}",
                'productName': "{{ $fast_order->itemsRelation()->first()->itemRelation->name }}",
                'productPrice': "{{ number_format($fast_order->itemsRelation()->first()->price, 2) }}",
            })


            {{-- @if (in_array($fast_order->payment, [1, 2, 3]))
            window.dataLayer = window.dataLayer || [];
        dataLayer.push({
            'ecommerce': {
                'currencyCode': 'EUR',
                'purchase': {
                    'actionField': {
                        'id': '{{ $fast_order->id }}',
                        'revenue': '{{ number_format($fast_order->amount, 2) }}'
                    },
                    'products': [
                            @foreach ($fast_order->itemsRelation as $orderItem)
                            @if ($loop->last)
                        {
                            'name': '{{ $orderItem->getItemName() }}',
                            'id': '{{ $orderItem->itemRelation->code ?? $orderItem->item }}',
                            'price': '{{ number_format($orderItem->price, 2) }}',
                            'category': '{{ $orderItem->itemRelation->getCategoryNames() }}',
                            'quantity': {{ $orderItem->quantity }}
                        }
                            @else
                        {
                            'name': '{{ $orderItem->getItemName() }}',
                            'id': '{{ $orderItem->itemRelation->code ?? $orderItem->item }}',
                            'price': '{{ number_format($orderItem->price, 2) }}',
                            'category': '{{ $orderItem->itemRelation->getCategoryNames() }}',
                            'quantity': {{ $orderItem->quantity }}
                        },
                        @endif
                        @endforeach
                    ]
                }
            },
            'event': 'gtm-ee-event',
            'gtm-ee-event-category': 'Enhanced Ecommerce',
            'gtm-ee-event-action': 'Purchase',
            'gtm-ee-event-non-interaction': 'False'
        });
        @endif

        gtag('event','purchase', {
            'value': {{ $fast_order->getProductsTotal() }},
            'items': [
                    @foreach ($fast_order->itemsRelation as $orderItem)
                    @if ($loop->last)
                {
                    'id': {{ $orderItem->item }},
                    'google_business_vertical': 'custom'
                }
                    @else
                {
                    'id': {{ $orderItem->item }},
                    'google_business_vertical': 'custom'
                },
                @endif
                @endforeach
            ]
        });
        </script>
    @endpush
@endif --}}
