<div class="card card-flush py-4">
    <div class="card-body pt-2">
        <div class="card-title mb-5">
            <h2>Съвместимост на продукта</h2>
        </div>

        <label class="form-label">Марка</label>
        <select name="compatibility_brands[]" id="compatibility_brands" class="form-select mb-2" multiple="multiple" data-ajax--url="{{ route('data.select2.brands') }}" data-placeholder="Изберете марка">
            @isset($compatible_brands)
                @foreach($compatible_brands as $compatible_brand)
                    <option value="{{ $compatible_brand->id }}" selected>{{ $compatible_brand->name }}</option>
                @endforeach
            @endisset
        </select>

        <label class="form-label">Модел</label>
        <select name="compatibility_models[]" id="compatibility_models" class="form-select mb-2" multiple="multiple" data-ajax--url="{{ route('data.select2.models') }}" data-placeholder="Изберете модел">
            @isset($compatible_models)
                @foreach($compatible_models as $compatible_model)
                    <option value="{{ $compatible_model->id }}" selected>{{ $compatible_model->getTreeName() }}</option>
                @endforeach
            @endisset
        </select>

        <label class="form-label">Година</label>
        <select name="compatibility_years[]" id="compatibility_years" class="form-select mb-2" multiple="multiple" data-ajax--url="{{ route('data.select2.years') }}" data-placeholder="Изберете година">
            @isset($compatible_years)
                @foreach($compatible_years as $compatible_year)
                    <option value="{{ $compatible_year->id }}" selected>{{ $compatible_year->getTreeName() }}</option>
                @endforeach
            @endisset
        </select>
    </div>
</div>
