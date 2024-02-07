@extends('layouts.admin')

@section('title', 'Анализ')
@section('header_title', 'Анализ')

@push('styles')
<link href="assets/plugins/global/plugins.bundle.css" rel="stylesheet" type="text/css" />
<link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.11.5/css/jquery.dataTables.css">

@endpush

@section('content')

<!--begin::General options-->

<div class="row mb-5">
    <div class="d-flex gap-7 gap-lg-10">
        <div class="border border-gray-300 border-dashed rounded min-w-125px py-5 px-8 me-6 mb-3">
            <!--begin::Number-->
            <div class="fw-bold">
                <h2>Данни за периода:</h2>
            </div>
            <div class="mb-10">
                <form action="{{route('admin.statistics.setDates')}}" method="POST" id="setDateForm">
                    @method('POST')
                    @csrf
                    <input class="form-control" value="{{$daterange}}" name="datepicker" placeholder="Изберете дата" id="kt_daterangepicker_1" />
                </form>
            </div>
            <div class="row mb-10">
                <div class="fw-bold">
                    <h3>Оборот</h3>
                </div>
                <div class="d-flex align-items-center">
                    <span class="svg-icon svg-icon-3 svg-icon-success me-2">
                        <!--begin::Svg Icon | path: assets/media/icons/duotune/finance/fin010.svg-->
                        <span class="svg-icon svg-icon-muted svg-icon-2hx"><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none">
                                <path opacity="0.3" d="M12.5 22C11.9 22 11.5 21.6 11.5 21V3C11.5 2.4 11.9 2 12.5 2C13.1 2 13.5 2.4 13.5 3V21C13.5 21.6 13.1 22 12.5 22Z" fill="black" />
                                <path d="M17.8 14.7C17.8 15.5 17.6 16.3 17.2 16.9C16.8 17.6 16.2 18.1 15.3 18.4C14.5 18.8 13.5 19 12.4 19C11.1 19 10 18.7 9.10001 18.2C8.50001 17.8 8.00001 17.4 7.60001 16.7C7.20001 16.1 7 15.5 7 14.9C7 14.6 7.09999 14.3 7.29999 14C7.49999 13.8 7.80001 13.6 8.20001 13.6C8.50001 13.6 8.69999 13.7 8.89999 13.9C9.09999 14.1 9.29999 14.4 9.39999 14.7C9.59999 15.1 9.8 15.5 10 15.8C10.2 16.1 10.5 16.3 10.8 16.5C11.2 16.7 11.6 16.8 12.2 16.8C13 16.8 13.7 16.6 14.2 16.2C14.7 15.8 15 15.3 15 14.8C15 14.4 14.9 14 14.6 13.7C14.3 13.4 14 13.2 13.5 13.1C13.1 13 12.5 12.8 11.8 12.6C10.8 12.4 9.99999 12.1 9.39999 11.8C8.69999 11.5 8.19999 11.1 7.79999 10.6C7.39999 10.1 7.20001 9.39998 7.20001 8.59998C7.20001 7.89998 7.39999 7.19998 7.79999 6.59998C8.19999 5.99998 8.80001 5.60005 9.60001 5.30005C10.4 5.00005 11.3 4.80005 12.3 4.80005C13.1 4.80005 13.8 4.89998 14.5 5.09998C15.1 5.29998 15.6 5.60002 16 5.90002C16.4 6.20002 16.7 6.6 16.9 7C17.1 7.4 17.2 7.69998 17.2 8.09998C17.2 8.39998 17.1 8.7 16.9 9C16.7 9.3 16.4 9.40002 16 9.40002C15.7 9.40002 15.4 9.29995 15.3 9.19995C15.2 9.09995 15 8.80002 14.8 8.40002C14.6 7.90002 14.3 7.49995 13.9 7.19995C13.5 6.89995 13 6.80005 12.2 6.80005C11.5 6.80005 10.9 7.00005 10.5 7.30005C10.1 7.60005 9.79999 8.00002 9.79999 8.40002C9.79999 8.70002 9.9 8.89998 10 9.09998C10.1 9.29998 10.4 9.49998 10.6 9.59998C10.8 9.69998 11.1 9.90002 11.4 9.90002C11.7 10 12.1 10.1 12.7 10.3C13.5 10.5 14.2 10.7 14.8 10.9C15.4 11.1 15.9 11.4 16.4 11.7C16.8 12 17.2 12.4 17.4 12.9C17.6 13.4 17.8 14 17.8 14.7Z" fill="black" />
                            </svg></span>
                        <!--end::Svg Icon-->
                    </span>
                    <div class="fs-2 fw-bolder" id="total-amount" data-kt-countup="true" data-kt-countup-value="{{$amount}}" data-kt-countup-suffix=" лв.">0</div>
                </div>
                <!--end::Number-->
            </div>
            <div class="row mb-10">
                <div class="fw-bold">
                    <h3>Брой поръчки</h3>
                </div>
                <div class="d-flex align-items-center">
                    <span class="svg-icon svg-icon-3 svg-icon-success me-2">
                        <!--begin::Svg Icon | path: assets/media/icons/duotune/ecommerce/ecm001.svg-->
                        <span class="svg-icon svg-icon-muted svg-icon-2hx"><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none">
                                <path opacity="0.3" d="M18.041 22.041C18.5932 22.041 19.041 21.5932 19.041 21.041C19.041 20.4887 18.5932 20.041 18.041 20.041C17.4887 20.041 17.041 20.4887 17.041 21.041C17.041 21.5932 17.4887 22.041 18.041 22.041Z" fill="black" />
                                <path opacity="0.3" d="M6.04095 22.041C6.59324 22.041 7.04095 21.5932 7.04095 21.041C7.04095 20.4887 6.59324 20.041 6.04095 20.041C5.48867 20.041 5.04095 20.4887 5.04095 21.041C5.04095 21.5932 5.48867 22.041 6.04095 22.041Z" fill="black" />
                                <path opacity="0.3" d="M7.04095 16.041L19.1409 15.1409C19.7409 15.1409 20.141 14.7409 20.341 14.1409L21.7409 8.34094C21.9409 7.64094 21.4409 7.04095 20.7409 7.04095H5.44095L7.04095 16.041Z" fill="black" />
                                <path d="M19.041 20.041H5.04096C4.74096 20.041 4.34095 19.841 4.14095 19.541C3.94095 19.241 3.94095 18.841 4.14095 18.541L6.04096 14.841L4.14095 4.64095L2.54096 3.84096C2.04096 3.64096 1.84095 3.04097 2.14095 2.54097C2.34095 2.04097 2.94096 1.84095 3.44096 2.14095L5.44096 3.14095C5.74096 3.24095 5.94096 3.54096 5.94096 3.84096L7.94096 14.841C7.94096 15.041 7.94095 15.241 7.84095 15.441L6.54096 18.041H19.041C19.641 18.041 20.041 18.441 20.041 19.041C20.041 19.641 19.641 20.041 19.041 20.041Z" fill="black" />
                            </svg></span>
                        <!--end::Svg Icon-->
                    </span>
                    <div class="fs-2 fw-bolder" data-kt-countup="true" data-kt-countup-value="{{$orders}}" data-kt-countup-suffix=" бр.">0</div>
                </div>
                <!--end::Number-->
            </div>
            <div class="row mb-10">
                <div class="fw-bold">
                    <h3>Нови потребители</h3>
                </div>
                <div class="d-flex align-items-center">
                    <span class="svg-icon svg-icon-3 svg-icon-success me-2">
                        <!--begin::Svg Icon | path: assets/media/icons/duotune/communication/com014.svg-->
                        <span class="svg-icon svg-icon-muted svg-icon-2hx"><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none">
                                <path d="M16.0173 9H15.3945C14.2833 9 13.263 9.61425 12.7431 10.5963L12.154 11.7091C12.0645 11.8781 12.1072 12.0868 12.2559 12.2071L12.6402 12.5183C13.2631 13.0225 13.7556 13.6691 14.0764 14.4035L14.2321 14.7601C14.2957 14.9058 14.4396 15 14.5987 15H18.6747C19.7297 15 20.4057 13.8774 19.912 12.945L18.6686 10.5963C18.1487 9.61425 17.1285 9 16.0173 9Z" fill="black" />
                                <rect opacity="0.3" x="14" y="4" width="4" height="4" rx="2" fill="black" />
                                <path d="M4.65486 14.8559C5.40389 13.1224 7.11161 12 9 12C10.8884 12 12.5961 13.1224 13.3451 14.8559L14.793 18.2067C15.3636 19.5271 14.3955 21 12.9571 21H5.04292C3.60453 21 2.63644 19.5271 3.20698 18.2067L4.65486 14.8559Z" fill="black" />
                                <rect opacity="0.3" x="6" y="5" width="6" height="6" rx="3" fill="black" />
                            </svg></span>
                        <!--end::Svg Icon-->
                    </span>
                    <div class="fs-2 fw-bolder" data-kt-countup="true" data-kt-countup-value="{{$new_users}}">0</div>
                </div>
                <!--end::Number-->
            </div>
        </div>
        <div class="card card-flush py-4 col">
            <!--begin::Card header-->
            <div class="card-header d-flex justify-content-between align-items-center">
                <div class="card-title">
                    <h2>Продажби за периода</h2>
                </div>
                {{-- <div class="card-toolbar">
                    <a href="{{ route('admin.orders.create') }}" class="btn btn-sm btn-light btn-active-primary">
                <span class="svg-icon svg-icon-3">
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none">
                        <rect opacity="0.5" x="11.364" y="20.364" width="16" height="2" rx="1" transform="rotate(-90 11.364 20.364)" fill="black"></rect>
                        <rect x="4.36396" y="11.364" width="16" height="2" rx="1" fill="black"></rect>
                    </svg>
                </span>
                Виж детайли
                </a>
            </div> --}}
        </div>
        <!--end::Card header-->
        <!--begin::Card body-->
        <div class="card-body pt-0">
            <div class="card card-bordered">
                <div class="card-body">
                    <div id="kt_apexcharts_3" style="height: 350px;"></div>
                    <div class="row">
                        <div class="col" id="chartCaption" style="text-align: center; margin-top: 10px;"></div>
                        <div class="col" id="chartCaption2" style="text-align: center; margin-top: 10px;"></div>
                    </div>
                </div>
            </div>
            <div class="text-muted fs-7 mt-2">*В статистиката влизат само поръчки със статус "Доставена"</div>

        </div>
        <!--end::Card header-->
    </div>

</div>
</div>

<div class="row gap-5">
    <div class="card card-flush py-4 col mb-5">
        <!--begin::Card header-->
        <div class="card-header d-flex justify-content-between align-items-center">
            <div class="card-title">
                <h2>Топ продадени продукти</h2>
            </div>
        </div>
        <!--end::Card header-->
        <!--begin::Card body-->
        <div class="card-body pt-0">
            @include('admin.statistics.partials.top_products')
        </div>
        <!--end::Card header-->
    </div>
    <div class=" gap-7 gap-lg-10 col">
        <div class="card card-flush py-4 row mb-5">
            <!--begin::Card header-->
            <div class="card-header d-flex justify-content-between align-items-center">
                <div class="card-title">
                    <h2>Клиенти</h2>
                </div>
            </div>
            <!--end::Card header-->
            <!--begin::Card body-->
            <div class="card-body pt-0">
                <div class="card card-bordered">
                    <div class="card-body">
                        <div id="kt_docs_google_chart_pie"></div>

                    </div>
                </div>
                <div class="text-muted fs-7 mt-2">*В статистиката влизат само поръчки със статус "Доставена"</div>

            </div>
            <!--end::Card header-->
        </div>
        <div class="card card-flush py-4 row">
            <!--begin::Card header-->
            <div class="card-header d-flex justify-content-between align-items-center">
                <div class="card-title">
                    <h2>Продажби по местоположение</h2>
                </div>
            </div>
            <!--end::Card header-->
            <!--begin::Card body-->
            <div class="card-body pt-0">
                @include('admin.statistics.partials.top_locations')
            </div>
            <!--end::Card header-->
        </div>

    </div>

</div>
@endsection

@push('scripts')
<script src="assets/plugins/global/plugins.bundle.js"></script>
<script src="{{ asset('assets/plugins/custom/datatables/datatables.bundle.js') }}"></script>
<script src="//www.google.com/jsapi"></script>



<script>
    $(document).ready(function() {

        // Total sells
        var element = document.getElementById('kt_apexcharts_3');
        var soldAmountArr = 0;
        var datesArr = 0;
        var options = null;
        var options2 = null;

        $.ajax({
            url: "{{route('admin.getSellsData')}}",
            type: 'POST',
            dataType: 'json',
            success: function(response) {
                soldAmountArr = response.amount;
                datesArr = response.dates;
                initOptions();
                var chart = new ApexCharts(element, options);
                chart.render();

                var chartCaptionElement = document.getElementById('chartCaption');
                chartCaptionElement.innerText = 'Общ оборот за периода: ' + response.total_sales + ' лв.';
                chartCaptionElement.style.fontSize = '16px';

                var chartCaptionElement2 = document.getElementById('chartCaption2');
                chartCaptionElement2.innerText = 'Бр. поръчки: ' + response.order_count;
                chartCaptionElement2.style.fontSize = '16px';
            },
            error: function(error) {
                console.log('Грешка при извличане на данни: ', error);
            }
        });

        function initOptions() {

            var height = parseInt(KTUtil.css(element, 'height'));
            var labelColor = KTUtil.getCssVariableValue('--bs-gray-500');
            var borderColor = KTUtil.getCssVariableValue('--bs-gray-200');
            var baseColor = KTUtil.getCssVariableValue('--bs-info');
            var lightColor = KTUtil.getCssVariableValue('--bs-light-info');

            if (!element) {
                return;
            }
            options = {
                series: [{
                    name: 'Оборот',
                    data: soldAmountArr
                }],
                chart: {
                    fontFamily: 'inherit',
                    type: 'area',
                    height: height,
                    toolbar: {
                        show: false
                    }
                },
                plotOptions: {

                },
                legend: {
                    show: false
                },
                dataLabels: {
                    enabled: false
                },
                fill: {
                    type: 'solid',
                    opacity: 1
                },
                stroke: {
                    curve: 'smooth',
                    show: true,
                    width: 3,
                    colors: [baseColor]
                },
                xaxis: {
                    categories: datesArr,
                    axisBorder: {
                        show: false,
                    },
                    axisTicks: {
                        show: false
                    },
                    labels: {
                        style: {
                            colors: labelColor,
                            fontSize: '12px'
                        }
                    },
                    crosshairs: {
                        position: 'front',
                        stroke: {
                            color: baseColor,
                            width: 1,
                            dashArray: 3
                        }
                    },
                    tooltip: {
                        enabled: true,
                        formatter: undefined,
                        offsetY: 0,
                        style: {
                            fontSize: '12px'
                        }
                    }
                },
                yaxis: {
                    labels: {
                        style: {
                            colors: labelColor,
                            fontSize: '12px'
                        }
                    }
                },
                states: {
                    normal: {
                        filter: {
                            type: 'none',
                            value: 0
                        }
                    },
                    hover: {
                        filter: {
                            type: 'none',
                            value: 0
                        }
                    },
                    active: {
                        allowMultipleDataPointsSelection: false,
                        filter: {
                            type: 'none',
                            value: 0
                        }
                    }
                },
                tooltip: {
                    style: {
                        fontSize: '12px'
                    },
                    y: {
                        formatter: function(val) {
                            return val + ' лв.';
                        }
                    }
                },
                colors: [lightColor],
                grid: {
                    borderColor: borderColor,
                    strokeDashArray: 4,
                    yaxis: {
                        lines: {
                            show: true
                        }
                    }
                },
                markers: {
                    strokeColor: baseColor,
                    strokeWidth: 3
                }
            };
        }

        // Top products
        let datatable = initDatatable();

        function initDatatable() {
            let route = $('#top_products').data('load-route')

            return $('#top_products').DataTable({
                processing: true,
                serverSide: true,
                order: [
                    [2, 'desc']
                ],
                ajax: {
                    url: route,
                    type: 'POST',
                    data: {}
                },

                columns: [{
                        data: "item",
                        name: "item",
                        width: 700
                    },
                    {
                        data: "orders",
                        name: "orders",
                        width: 700
                    },
                    {
                        data: "qty",
                        name: "qty",
                        width: 700
                    },
                    {
                        data: "amount",
                        name: "amount",
                        width: 700
                    },
                ]
            });
        }

        // TOP LOCATIONS DATATABLE
        let datatable2 = initDatatable2();

        function initDatatable2() {
            let route = $('#top_locations').data('load-route')

            return $('#top_locations').DataTable({
                processing: true,
                serverSide: true,
                order: [
                    [1, 'desc']
                ],
                ajax: {
                    url: route,
                    type: 'POST',
                    data: {}
                },

                columns: [{
                        data: "location",
                        name: "location",
                        width: 700
                    },
                    {
                        data: "orders_qty",
                        name: "orders_qty",
                        width: 700
                    },
                    {
                        data: "amount",
                        name: "amount",
                        width: 700
                    },
                ]
            });
        }

        // GOOGLE CHARTS INIT

        var new_clients_orders = 0;
        var old_clients_orders = 0;
        var undefined_clients = 0;

        var new_clients_amount = 0;
        var old_clients_amount = 0;
        var undefined_clients_amount = 0;


        $.ajax({
            url: "{{route('admin.old_vs_new_users')}}",
            type: 'POST',
            dataType: 'json',
            success: function(response) {
                new_clients_orders = response.new_users_orders_cnt;
                old_clients_orders = response.old_users_orders_cnt;
                undefined_clients = response.undefined_users_orders_cnt;

                new_clients_amount = response.new_users_amount;
                old_clients_amount = response.old_users_amount;
                undefined_clients_amount = response.undefined_users_amount;


                initUsersPieChart();
            },
            error: function(error) {
                console.log('Грешка при извличане на данни: ', error);
            }
        });


        function initUsersPieChart() {
            google.load('visualization', '1', {
                packages: ['corechart', 'bar', 'line']
            });

            google.setOnLoadCallback(function() {
                var data = google.visualization.arrayToDataTable([
                    ['Клиенти', 'Брой'],
                    ['Нови клиенти: ' + new_clients_amount + ' лв.', new_clients_orders],
                    ['Връщащи се клиенти: ' + old_clients_amount + ' лв.', old_clients_orders],
                    ['Недефинирани клиенти/Админи: ' + undefined_clients_amount + ' лв.', undefined_clients],
                ]);

                var options = {
                    title: 'Поръчки от клиенти',
                    colors: ['#fe3995', '#f6aa33', '#6e4ff5', '#2abe81', '#c7d2e7', '#593ae1']
                };

                var chart3 = new google.visualization.PieChart(document.getElementById('kt_docs_google_chart_pie'));
                chart3.draw(data, options);
            });
        }

        //Datepicker
        $("#kt_daterangepicker_1").daterangepicker({
            locale: {
                format: 'DD/MM/YYYY',
                applyLabel: 'Приложи',
                cancelLabel: 'Отмени',
                fromLabel: 'От',
                toLabel: 'До',
                customRangeLabel: 'Персонализиран',
                weekLabel: 'С',
                daysOfWeek: [
                    'Нд',
                    'Пн',
                    'Вт',
                    'Ср',
                    'Чт',
                    'Пт',
                    'Сб'
                ],
                monthNames: [
                    'Януари',
                    'Февруари',
                    'Март',
                    'Април',
                    'Май',
                    'Юни',
                    'Юли',
                    'Август',
                    'Септември',
                    'Октомври',
                    'Ноември',
                    'Декември'
                ],
                firstDay: 1 // Първият ден от седмицата: 0 - неделя, 1 - понеделник
            },
            startDate: moment().subtract(1, 'months').startOf('day'),
            endDate: moment().endOf('day')
        });

        $("#kt_daterangepicker_1").on('apply.daterangepicker', function(ev, picker) {
            var form = $('#setDateForm');
            form.submit();
        });
    });
</script>
@endpush