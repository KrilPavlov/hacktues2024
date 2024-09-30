<div class="card card-flush py-4">
    <!--begin::Card header-->
    <div class="card-header">
        <div class="card-title">
            <h2>Снимки</h2>
        </div>
    </div>
    <!--end::Card header-->
    <!--begin::Card body-->
    <div class="card-body pt-0">
        <!--begin::Input group-->
        <div class="fv-row mb-2">
            <!--begin::Dropzone-->
            <div class="dropzone" id="product_media" data-route="{{ route('admin.store.dropzone') }}">
                <input type="hidden" name="dropzone_images_folder" value="{{ $dropzone_images_folder }}">
                <!--begin::Message-->
                <div class="dz-message needsclick">
                    <!--begin::Icon-->
                    <i class="bi bi-file-earmark-arrow-up text-primary fs-3x"></i>
                    <!--end::Icon-->
                    <!--begin::Info-->
                    <div class="ms-4">
                        <h3 class="fs-5 fw-bolder text-gray-900 mb-1">Пуснете снимките тук.</h3>
                        <span class="fs-7 fw-bold text-gray-400">Можете да качите до 10 снимки.</span>
                    </div>
                    <!--end::Info-->
                </div>
            </div>
            <!--end::Dropzone-->
        </div>
        <!--end::Input group-->
        <!--begin::Description-->
        <div class="text-muted fs-7">Качете снимки на продукта.</div>
        <!--end::Description-->
    </div>
    <!--end::Card header-->


    @if (isset($item) && $item->media->count() > 0)
        <div class="table-responsive">
            <table class="table table-striped gy-7 gs-7">
                <thead>
                    <tr class="fw-bold fs-6 text-gray-800 border-bottom border-gray-200">
                        <th>Снимка</th>
                        <th>Сортиране</th>
                        <th>Alt текст</th>
                        <th>Действия</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($media as $image)
                        <tr id="image-{{ $image->id }}">
                            <td>
                                <img src="{{ $image->getImagePath('Small') }}" width="100">
                            </td>
                            <td>
                                <input type="number" step="1" class="form-control form-control-sm"
                                    value="{{ $image->sort }}"
                                    data-sort-url="{{ route('admin.setMediaSort', $image) }}" />
                            </td>
                            <td>
                                <input type="text" step="1" class="form-control form-control-sm"
                                    value="{{ $image->alt }}" data-alt-url="{{ route('admin.setAlt', $image) }}" />
                            </td>
                            <td>
                                <button type="button" id="kt_docs_sweetalert_basic_{{ $image->id }}"
                                    class="btn btn-icon btn-sm btn-danger image-delete-btn"
                                    data-route="{{ route('admin.delete.media', $image) }}"
                                    data-div-id="image-{{ $image->id }}">
                                    <!--begin::Svg Icon | path: assets/media/icons/duotune/general/gen027.svg-->
                                    <span class="svg-icon svg-icon-5">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                            viewBox="0 0 24 24" fill="none">
                                            <path
                                                d="M5 9C5 8.44772 5.44772 8 6 8H18C18.5523 8 19 8.44772 19 9V18C19 19.6569 17.6569 21 16 21H8C6.34315 21 5 19.6569 5 18V9Z"
                                                fill="black" />
                                            <path opacity="0.5"
                                                d="M5 5C5 4.44772 5.44772 4 6 4H18C18.5523 4 19 4.44772 19 5V5C19 5.55228 18.5523 6 18 6H6C5.44772 6 5 5.55228 5 5V5Z"
                                                fill="black" />
                                            <path opacity="0.5"
                                                d="M9 4C9 3.44772 9.44772 3 10 3H14C14.5523 3 15 3.44772 15 4V4H9V4Z"
                                                fill="black" />
                                        </svg>
                                    </span>
                                    <!--end::Svg Icon-->
                                </button>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif
</div>


@push('scripts')
    <script src="https://unpkg.com/dropzone@5/dist/min/dropzone.min.js"></script>
    <script>
        let productMediaDropzone = new Dropzone("#product_media", {
            url: document.getElementById("product_media").getAttribute("data-route"),
            maxFiles: 10, // Max number of files
            maxFilesize: 5, // Max file size in MB
            acceptedFiles: "image/*", // Accept only image files
            dictDefaultMessage: "Пуснете снимките тук или кликнете за да изберете",
            dictMaxFilesExceeded: "Можете да качите максимум 10 снимки.",
            addRemoveLinks: true,
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
            },
            init: function() {
                this.on("sending", function(file, xhr, formData) {
                    let folder = document.querySelector('input[name="dropzone_images_folder"]').value;
                    formData.append("dropzone_images_folder", folder);
                });
            }
        });
    </script>
@endpush
