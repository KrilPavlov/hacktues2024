@extends('layouts.admin')

@section('title', 'Статуси')
@section('header_title', 'Статуси')

@section('content')

    <div class="card mb-5 mb-xl-8">
        <div class="card-header border-0 pt-5">
            <div class="d-flex align-items-end justify-content-end position-relative my-1 me-5">
                <div class="me-5">
                    <input type="text" class="form-control form-control-solid w-250px" id="search_input"
                        placeholder="Търсете по име на статус">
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
                <a href="#" class="btn btn-danger me-5" id="remove_filters">
                    Изчисти филтрациите
                </a>
            </div>
            <div class="card-toolbar">
                <a href="#" class="btn btn-sm btn-light btn-active-primary" data-bs-toggle="modal"
                    data-bs-target="#createStatusModal">
                    <span class="svg-icon svg-icon-3">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24"
                            fill="none">
                            <rect opacity="0.5" x="11.364" y="20.364" width="16" height="2" rx="1"
                                transform="rotate(-90 11.364 20.364)" fill="black"></rect>
                            <rect x="4.36396" y="11.364" width="16" height="2" rx="1" fill="black"></rect>
                        </svg>
                    </span>
                    Създай статус
                </a>
            </div>
        </div>
        <div class="card-body py-3">
            <div class="table-responsive">
                <table id="statuses_table" class="table table-row-dashed table-row-gray-300 align-middle gs-0 gy-4">
                    <thead>
                        <tr class="fw-bolder text-muted">
                            <th>#</th>
                            <th>Име</th>
                            <th>Цвят</th>
                            <th>Действия</th>
                        </tr>
                    </thead>
                    <tbody></tbody>
                </table>
            </div>
        </div>
    </div>
    <!-- Modal -->
    <div class="modal fade" id="createStatusModal" tabindex="-1" aria-labelledby="createStatusModalLabel"
        aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="createStatusModalLabel">Създай статус</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Затвори"></button>
                </div>
                <div class="modal-body">
                    {{-- тук можеш да вкараш форма директно --}}
                    <form id="createStatusForm" action="{{ route('admin.statuses.store') }}" method="POST">
                        @csrf
                        <div class="mb-3">
                            <label for="name" class="form-label required">Име</label>
                            <input type="text" class="form-control" name="name" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Badge</label>
                            <div class="dropdown">
                                <button class="btn btn-light dropdown-toggle" type="button" id="badgeDropdown"
                                    data-bs-toggle="dropdown" aria-expanded="false">
                                    Избери Badge
                                </button>
                                <ul class="dropdown-menu" aria-labelledby="badgeDropdown">
                                    <li><a class="dropdown-item select-badge" data-value="primary"><span
                                                class="badge bg-primary">Primary</span></a></li>
                                    <li><a class="dropdown-item select-badge" data-value="secondary"><span
                                                class="badge bg-secondary">Secondary</span></a></li>
                                    <li><a class="dropdown-item select-badge" data-value="success"><span
                                                class="badge bg-success">Success</span></a></li>
                                    <li><a class="dropdown-item select-badge" data-value="danger"><span
                                                class="badge bg-danger">Danger</span></a></li>
                                    <li><a class="dropdown-item select-badge" data-value="warning"><span
                                                class="badge bg-warning text-dark">Warning</span></a></li>
                                    <li><a class="dropdown-item select-badge" data-value="info"><span
                                                class="badge bg-info">Info</span></a></li>
                                    <li><a class="dropdown-item select-badge" data-value="light"><span
                                                class="badge bg-light text-dark">Light</span></a></li>
                                    <li><a class="dropdown-item select-badge" data-value="dark"><span
                                                class="badge bg-dark">Dark</span></a></li>
                                </ul>
                            </div>
                            <input type="hidden" name="badge" id="badge_value"
                                value="{{ old('badge', $status->badge ?? '') }}">
                        </div>
                    </form>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">Затвори</button>
                    <button type="submit" class="btn btn-primary" form="createStatusForm">Запази</button>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script src="{{ asset('assets/plugins/custom/datatables/datatables.bundle.js') }}"></script>
    <script>
        window.routes = {
            statuses_datatable: "{{ route('data.statuses.datatable') }}"
        };
    </script>
    <script src="{{ asset('assets/js/weband/statuses.js') }}"></script>
@endpush
