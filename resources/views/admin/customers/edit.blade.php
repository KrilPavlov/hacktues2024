@extends('layouts.admin')

@section('title', 'Редактирай клиент')
@section('header_title', 'Редактирай клиент')

@section('content')
    <div class="card shadow-sm mb-5">

        <div class="card-header">
            <h3 class="card-title align-items-start flex-column">
                <span class="card-label fw-bolder fs-3 mb-1">Редактирай клиент</span>
            </h3>
        </div>

        <div class="card-body">
            <div class="row">
                <div class="col-md-6">
                    <div class="form-group mb-2">
                        <label for="name" class="col-form-label">Име &ast;</label>
                        <input type="text" name="name" value="{{ old('name') ?? $customer->name }}" id="name"
                            class="form-control" disabled>
                        @error('name')
                            <span class="form-text text-danger">{{ $message }}</span>
                        @enderror
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="form-group mb-2">
                        <label for="name" class="col-form-label">Фамилия &ast;</label>
                        <input type="text" name="surname" value="{{ old('surname') ?? $customer->surname }}"
                            id="surname" class="form-control" disabled>
                        @error('surname')
                            <span class="form-text text-danger">{{ $message }}</span>
                        @enderror
                    </div>

                </div>
            </div>
            <div class="row mb-5">
                <div class="col-md-6">
                    <div class="form-group mb-2">
                        <label for="email" class="col-form-label">Email &ast;</label>
                        <input type="email" name="email" value="{{ old('email') ?? $customer->email }}" id="email"
                            class="form-control" disabled>
                        @error('email')
                            <span class="form-text text-danger">{{ $message }}</span>
                        @enderror
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="form-group mb-2">
                        <label for="email" class="col-form-label">Тел. номер &ast;</label>
                        <input type="texts" name="phone" value="{{ old('phone') ?? $customer->phone }}" id="phone"
                            class="form-control" disabled>
                        @error('phone')
                            <span class="form-text text-danger">{{ $message }}</span>
                        @enderror
                    </div>
                </div>
            </div>

        </div>
    </div>
    <div class="card card-flush py-4">
        <!--begin::Card header-->
        <div class="card-header">
            <div class="card-title">
                <h2>Отстъпки:</h2>
            </div>
        </div>
        <form method="POST" action="{{ route('admin.customers.update', $customer) }}">
            @csrf
            @method('PUT')
            <div class="card-body pt-0">
                <div class="input-group mb-5">
                    <label for="percentage" class="col-form-label">Отстъпка за всички продукти: </label>
                    <span class="input-group-text" id="basic-addon1">%</span>
                    <input type="number" step="1" class="form-control" placeholder="Въведи отстъпка"
                        aria-describedby="basic-addon1" name="percentage" value="{{ $customer->discount }}" />
                </div>
                <div class="" data-kt-ecommerce-catalog-add-product="auto-options">
                    <div id="kt_ecommerce_add_product_color">
                        <div class="form-group">
                            <div data-repeater-list="kt_ecommerce_add_product_color" class="d-flex flex-column gap-3">
                                <div data-repeater-item="color" class="form-group d-flex flex-wrap gap-5">
                                    @foreach ($customer->brandDiscount as $id => $discount)
                                        <div class="row" data-repeater-item="color">
                                            <div class="col">
                                                <select class="form-select mw-200 w-200px" name="brands[{{$id}}][brand_id]"
                                                    data-placeholder="Изберете производител"
                                                    data-kt-ecommerce-catalog-add-product="product_option">
                                                    <option value={{ $discount->id }}>{{ $discount->name }}</option>
                                                </select>
                                            </div>

                                            <div class='col'>
                                                <input name="brands[{{$id}}][discount]" type="number" step="1"
                                                    class="form-control mw-100 w-150px" placeholder="Отстъпка %"
                                                    value={{ $discount->pivot->discount }}>
                                            </div>
                                            <div class="col">
                                                <button type="button" data-repeater-delete=""
                                                    class="btn btn-sm btn-icon btn-light-danger"><span
                                                        class="svg-icon svg-icon-2"><svg xmlns="http://www.w3.org/2000/svg"
                                                            width="24" height="24" viewBox="0 0 24 24"
                                                            fill="none">
                                                            <rect opacity="0.5" x="7.05025" y="15.5356" width="12"
                                                                height="2" rx="1"
                                                                transform="rotate(-45 7.05025 15.5356)" fill="black" />
                                                            <rect x="8.46447" y="7.05029" width="12" height="2"
                                                                rx="1" transform="rotate(45 8.46447 7.05029)"
                                                                fill="black" />
                                                        </svg></span></button>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        </div>
                        <div class="form-group mt-5">
                            <button type="button" class="btn btn-primary btn-sm" id="dynamic-add-color"
                                data-repeater-create="" class="btn btn-sm btn-light-primary">
                                <span class="svg-icon svg-icon-2">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                        viewBox="0 0 24 24" fill="none">
                                        <rect opacity="0.5" x="11" y="18" width="12" height="2" rx="1"
                                            transform="rotate(-90 11 18)" fill="black" />
                                        <rect x="6" y="11" width="12" height="2" rx="1"
                                            fill="black" />
                                    </svg>
                                </span>
                                Добави отстъпка към производител
                            </button>
                        </div>
                    </div>
                </div>
            </div>

    </div>
    <div class="card-footer">
        <button type="submit" class="btn btn-primary">Запази</button>
    </div>
    </form>

@endsection


@push('scripts')
    <script>
        $(document).ready(function() {
            let count = 0;
            const deleteBtn =
                '<button type="button" data-repeater-delete="" class="btn btn-sm btn-icon btn-light-danger"><span class="svg-icon svg-icon-2"><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none"><rect opacity="0.5" x="7.05025" y="15.5356" width="12" height="2" rx="1" transform="rotate(-45 7.05025 15.5356)" fill="black" /><rect x="8.46447" y="7.05029" width="12" height="2" rx="1" transform="rotate(45 8.46447 7.05029)" fill="black" /></svg></span></button>';

            $('#dynamic-add-color').on('click', function() {
                var colorContainer = document.createElement('div');
                colorContainer.setAttribute('data-repeater-item', 'color');
                colorContainer.className = 'form-group d-flex flex-wrap gap-5';

                count++;

                // Create Select2 container
                var selectContainer = document.createElement('div');
                selectContainer.className = 'w-80 w-md-120px';
                selectContainer.style.width = '200px';

                var select = document.createElement('select');
                select.className = 'form-select';
                select.setAttribute('name', 'brands[' + count + '][brand_id]');
                select.setAttribute('data-placeholder', 'Изберете производител');
                select.setAttribute('data-kt-ecommerce-catalog-add-product', 'product_option');
                var option = document.createElement('option');
                select.appendChild(option);

                selectContainer.appendChild(select);
                colorContainer.appendChild(selectContainer);

                var brands = <?php echo json_encode(App\Models\Brand::all()); ?>;
                brands.forEach(function(brand) {
                    var option = document.createElement('option');
                    option.value = brand.id;
                    option.text = brand.name;
                    select.appendChild(option);
                });

                $('[data-repeater-list="kt_ecommerce_add_product_color"]').append(colorContainer);
                $(select).select2();

                var quantityInput = document.createElement('input');
                quantityInput.type = 'number';
                quantityInput.step = '1';
                quantityInput.className = 'form-control mw-100 w-150px';
                quantityInput.setAttribute('name', 'brands[' + count + '][discount]');
                quantityInput.setAttribute('placeholder', 'Отстъпка %');
                colorContainer.appendChild(quantityInput);

                colorContainer.insertAdjacentHTML('beforeend', deleteBtn);

            });

            $(document).on('click', '[data-repeater-delete=""]', function() {
                    if (confirm('Сигурни ли сте, че искате да изтриете този елемент?')) {
                        $(this).closest('[data-repeater-item]').remove();
                    }
                });
        });
    </script>
@endpush
