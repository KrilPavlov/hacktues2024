@extends('layouts.admin')

@push('styles')
    <link href="{{ asset('assets/plugins/global/plugins.bundle.css') }}" rel="stylesheet" type="text/css" />
@endpush

@section('title', 'Редактиране на статус')
@section('header_title', 'Редактиране на статус')

@section('content')
    <form id="createStatusForm" action="{{ route('admin.statuses.update', $status) }}" method="POST">
        @csrf
        @method('PUT')
        <div class="card card-flush py-4">

            <div class="card-body pt-0">
                <div class="mb-3">
                    <label for="name" class="form-label required">Име</label>
                    <input type="text" class="form-control" name="name" value="{{ $status->name }}" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Badge</label>
                    <div class="dropdown">
                        <button class="btn btn-light dropdown-toggle" type="button" id="badgeDropdown"
                            data-bs-toggle="dropdown" aria-expanded="false">
                            @if ($status->badge)
                                <span class="badge bg-{{ $status->badge }}">
                                    {{ ucfirst($status->badge) }}
                                </span>
                            @else
                                Избери Badge
                            @endif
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
                                        class="badge bg-info">Info</span></a>
                            </li>
                            <li><a class="dropdown-item select-badge" data-value="light"><span
                                        class="badge bg-light text-dark">Light</span></a></li>
                            <li><a class="dropdown-item select-badge" data-value="dark"><span
                                        class="badge bg-dark">Dark</span></a>
                            </li>
                        </ul>
                    </div>
                    <input type="hidden" name="badge" id="badge_value" value="{{ old('badge', $status->badge ?? '') }}">
                </div>
            </div>
            <!--end::Main column-->
            <div class="d-flex justify-content-end">
                <a href="javascript:history.back()" class="btn btn-light me-5">Откажи</a>
                <button type="submit" class="btn btn-primary">Редактирай</button>
            </div>
        </div>
    </form>


@endsection

@push('scripts')
    <script>
        $(document).ready(function() {
            let currentBadge = document.getElementById("badge_value").value;
            if (currentBadge) {
                let selectedItem = document.querySelector(
                    `.select-badge[data-value="${currentBadge}"]`
                );
                if (selectedItem) {
                    document.getElementById("badgeDropdown").innerHTML = selectedItem.innerHTML;
                }
            }

            document.querySelectorAll(".select-badge").forEach(function(item) {
                item.addEventListener("click", function(e) {
                    e.preventDefault();
                    let value = this.getAttribute("data-value");
                    let badgeHtml = this.innerHTML;

                    document.getElementById("badgeDropdown").innerHTML = badgeHtml;
                    document.getElementById("badge_value").value = value;
                });
            });
        });
    </script>
@endpush
